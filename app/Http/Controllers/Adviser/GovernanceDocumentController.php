<?php

namespace App\Http\Controllers\Adviser;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\GovernanceDocument;
use App\Models\GovernanceDocumentVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * FR-043 / FR-044: constitution and bylaws with version history.
 * index() and download() are open to every signed-in user; everything else is adviser-only (see routes).
 */
class GovernanceDocumentController extends Controller
{
    private const FILE_RULES = ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx'];

    public function index(Request $request)
    {
        $isAdviser = Gate::allows('adviser');

        // Order: constitution, bylaws, then others (alphabetical)
        $documents = GovernanceDocument::query()
            ->with(['latestVersion.uploader'])
            ->when($isAdviser, fn ($q) => $q->with(['versions.uploader']))
            ->withCount('versions')
            ->orderByRaw("CASE type WHEN 'constitution' THEN 1 WHEN 'bylaws' THEN 2 ELSE 3 END")
            ->orderBy('title')
            ->get();

        return view('adviser.governance', [
            'documents' => $documents,
            'isAdviser' => $isAdviser,
            'stats' => [
                'Documents' => $documents->count(),
                'Versions' => (int) $documents->sum('versions_count'),
                'Last Updated' => optional($documents->map->latestVersion->filter()->max('created_at'))->format('M d, Y') ?? '—',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(GovernanceDocument::TYPES))],
            'description' => ['nullable', 'string', 'max:2000'],
            'change_notes' => ['nullable', 'string', 'max:500'],
            'effective_on' => ['nullable', 'date'],
            'file' => self::FILE_RULES,
        ]);

        // Only one constitution and one set of bylaws; new wording goes in as a new version.
        if ($data['type'] !== 'other' && GovernanceDocument::where('type', $data['type'])->exists()) {
            throw ValidationException::withMessages([
                'type' => 'There is already a ' . GovernanceDocument::TYPES[$data['type']] . '. Upload the new wording as a new version instead.',
            ]);
        }

        $document = DB::transaction(function () use ($request, $data) {
            $document = GovernanceDocument::create([
                'title' => $data['title'],
                'type' => $data['type'],
                'description' => $data['description'] ?? null,
                'created_by' => $request->user()->id,
            ]);
            $this->addVersion($request, $document, $data);

            return $document;
        });

        ActivityLog::record('Governance', "Uploaded \"{$document->title}\" (version 1)", 'members');

        return back()->with('success', 'Document uploaded as version 1.');
    }

    public function storeVersion(Request $request, GovernanceDocument $document)
    {
        $data = $request->validate([
            'change_notes' => ['nullable', 'string', 'max:500'],
            'effective_on' => ['nullable', 'date'],
            'file' => self::FILE_RULES,
        ]);

        $version = DB::transaction(fn () => $this->addVersion($request, $document, $data));

        ActivityLog::record('Governance', "Updated \"{$document->title}\" to version {$version->version_no}", 'members');

        return back()->with('success', "Version {$version->version_no} uploaded.");
    }

    public function download(GovernanceDocumentVersion $version)
    {
        // Members get the current version only; the adviser can open any older version.
        $isCurrent = $version->version_no === $version->document->versions()->max('version_no');
        abort_unless($isCurrent || Gate::allows('adviser'), 403);
        abort_unless(Storage::disk('local')->exists($version->file_path), 404);

        return Storage::disk('local')->download($version->file_path, $version->original_name);
    }

    public function destroy(GovernanceDocument $document)
    {
        $files = $document->versions()->pluck('file_path');
        $title = $document->title;

        $document->delete(); // versions cascade
        Storage::disk('local')->delete($files->all());
        ActivityLog::record('Governance', "Deleted \"{$title}\" and its version history");

        return back()->with('success', 'Document and all its versions deleted.');
    }

    private function addVersion(Request $request, GovernanceDocument $document, array $data): GovernanceDocumentVersion
    {
        $file = $request->file('file');
        $next = ((int) $document->versions()->max('version_no')) + 1;

        return $document->versions()->create([
            'version_no' => $next,
            'file_path' => $file->store('governance', 'local'),
            'original_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'change_notes' => $data['change_notes'] ?? null,
            'effective_on' => $data['effective_on'] ?? null,
            'uploaded_by' => $request->user()->id,
        ]);
    }
}
