<?php

namespace App\Http\Controllers;

use App\Http\Requests\FileRequest;
use App\Http\Resources\FileResource;
use App\Models\File;
use App\Services\DocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FileController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', File::class);

        $query = File::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(FileResource::collection($items), 'File list retrieved successfully');
    }

    public function store(Request $request, DocumentService $documentService): JsonResponse
    {
        $this->authorize('create', File::class);

        $request->validate([
            'file' => 'required|file',
            'folder_id' => 'nullable|exists:folders,id',
        ]);

        $file = $documentService->uploadFile($request->file('file'), $request->user()->id, $request->input('folder_id'));

        return $this->success(new FileResource($file), 'File uploaded successfully', 201);
    }

    public function show(File $file): JsonResponse
    {
        $this->authorize('view', $file);

        return $this->success(new FileResource($file), 'File retrieved successfully');
    }

    public function update(FileRequest $request, File $file): JsonResponse
    {
        $this->authorize('update', $file);

        $file->update($request->validated());

        return $this->success(new FileResource($file), 'File updated successfully');
    }

    public function destroy(File $file): JsonResponse
    {
        $this->authorize('delete', $file);

        $file->delete();

        return $this->success(null, 'File deleted successfully');
    }

    public function linkToTransaction(Request $request, File $file, DocumentService $documentService): JsonResponse
    {
        $this->authorize('update', $file);

        $validated = $request->validate([
            'transaction_type' => 'required|string',
            'transaction_id' => 'required|integer',
            'link_description' => 'nullable|string',
        ]);

        $doc = $documentService->linkToTransaction($file->id, $validated['transaction_type'], $validated['transaction_id'], $validated['link_description'] ?? null);

        return $this->success($doc, 'File linked successfully');
    }

    public function search(Request $request): JsonResponse
    {
        $this->authorize('viewAny', File::class);

        $query = $request->input('query', $request->input('q'));

        $files = File::where('original_name', 'like', "%{$query}%")
            ->orWhere('ocr_text', 'like', "%{$query}%")
            ->get();

        return $this->success(FileResource::collection($files), 'Files searched successfully');
    }
}
