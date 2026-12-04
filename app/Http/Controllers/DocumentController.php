<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', Rule::in(Document::CATEGORIES)],
            'sort' => ['nullable', Rule::in(['newest', 'oldest', 'title'])],
        ]);
        $base = Document::visibleTo($request->user());

        // Order: permission -> filter -> search -> sort -> paginate
        $query = (clone $base)->with('uploader')
            ->when($filters['category'] ?? null, fn ($q, $c) => $q->where('category', $c))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$s}%")
                ->orWhere('description', 'like', "%{$s}%")
                ->orWhere('original_name', 'like', "%{$s}%")));

        match ($filters['sort'] ?? 'newest') {
            'oldest' => $query->oldest()->orderBy('id'),
            'title' => $query->orderBy('title')->orderBy('id'),
            default => $query->latest()->orderByDesc('id'),
        };

        return view('documents', [
            'documents' => $query->paginate(Setting::perPage())->withQueryString(),
            'filters' => $filters,
            'stats' => [
                'Total Documents' => (clone $base)->count(),
                'Added This Month' => (clone $base)->where('created_at', '>=', now()->startOfMonth())->count(),
                'Categories Used' => (clone $base)->distinct()->count('category'),
                'Storage (MB)' => number_format((clone $base)->sum('file_size') / 1048576, 1),
            ],
        ]);
    }

    

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + [
            'file' => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png'],
        ]);
        $file = $request->file('file');
        unset($data['file']);

        $document = Document::create($data + [
            'uploaded_by' => $request->user()->id,
            'file_path' => $file->store('documents', 'local'), // private disk
            'original_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
        ]);

        ActivityLog::record('Documents', "Uploaded \"{$document->title}\"", $document->visibility);

        return redirect()->route('documents.index')->with('success', 'Document uploaded.');
    }

    public function update(Request $request, Document $document)
    {
        $document->update($request->validate($this->rules()));
        ActivityLog::record('Documents', "Updated \"{$document->title}\"", $document->visibility);

       return redirect()->route('documents.index')->with('success', 'Document updated.');
    }

    public function download(Request $request, Document $document)
    {
        abort_unless(Document::visibleTo($request->user())->whereKey($document->id)->exists(), 403);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Document $document)
    {
        Storage::disk('local')->delete($document->file_path);
        $document->delete();
        ActivityLog::record('Documents', "Deleted \"{$document->title}\"");

        return back()->with('success', 'Document deleted.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', Rule::in(Document::CATEGORIES)],
            'visibility' => ['required', Rule::in(['members', 'officers'])],
        ];
    }

        public function create()
        {
            return view('documents.create');
        }

        public function edit(Document $document)
        {
            return view('documents.edit', compact('document'));
        }
}
