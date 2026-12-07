<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentDocumentController extends Controller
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

        return view('student.documents', [
            'documents' => $query->paginate(Setting::perPage())->withQueryString(),
            'filters' => $filters,
            'stats' => [
                'Total Documents' => (clone $base)->count(),
                'Added This Month' => (clone $base)->where('created_at', '>=', now()->startOfMonth())->count(),
                'Categories' => (clone $base)->distinct()->count('category'),
                
            ],
        ]);
    }

    public function download(Request $request, Document $document)
    {
        abort_unless(Document::visibleTo($request->user())->whereKey($document->id)->exists(), 403);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}