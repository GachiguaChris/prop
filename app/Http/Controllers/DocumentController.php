<?php

namespace App\Http\Controllers;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $documents  = $query->paginate(25)->withQueryString();
        $categories = DocumentCategory::cases();
        return view('documents.index', compact('documents', 'categories'));
    }

    public function create()
    {
        $categories = DocumentCategory::cases();
        return view('documents.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file'     => 'required|file|max:10240', // 10MB
            'category' => 'required|in:lease,kyc,inspection,invoice,correspondence,other',
            'model_type' => 'nullable|string',
            'model_id'   => 'nullable|string',
        ]);

        $file = $request->file('file');
        $path = $file->store('documents/' . $request->category, 'local');

        Document::create([
            'category'      => $request->category,
            'model_type'    => $request->model_type,
            'model_id'      => $request->model_id,
            'original_name' => $file->getClientOriginalName(),
            'storage_path'  => $path,
            'mime_type'     => $file->getMimeType(),
            'size_bytes'    => $file->getSize(),
            'scan_status'   => 'clean',
            'uploaded_by'   => auth()->id(),
        ]);

        return redirect()->route('documents.index')->with('success', 'Document uploaded.');
    }

    public function download(Document $document)
    {
        if (!Storage::disk('local')->exists($document->storage_path)) {
            abort(404, 'File not found.');
        }
        return Storage::disk('local')->download($document->storage_path, $document->original_name);
    }

    public function destroy(Document $document)
    {
        Storage::disk('local')->delete($document->storage_path);
        $document->delete();
        return back()->with('success', 'Document deleted.');
    }
}
