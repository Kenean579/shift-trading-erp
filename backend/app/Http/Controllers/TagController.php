<?php

namespace App\Http\Controllers;

use App\Http\Requests\TagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TagController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Tag::class);

        $query = Tag::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(TagResource::collection($items), 'Tag list retrieved successfully');
    }

    public function store(TagRequest $request): JsonResponse
    {
        $this->authorize('create', Tag::class);

        $tag = Tag::create($request->validated());

        return $this->success(new TagResource($tag), 'Tag created successfully', 201);
    }

    public function show(Tag $tag): JsonResponse
    {
        $this->authorize('view', $tag);

        return $this->success(new TagResource($tag), 'Tag retrieved successfully');
    }

    public function update(TagRequest $request, Tag $tag): JsonResponse
    {
        $this->authorize('update', $tag);

        $tag->update($request->validated());

        return $this->success(new TagResource($tag), 'Tag updated successfully');
    }

    public function destroy(Tag $tag): JsonResponse
    {
        $this->authorize('delete', $tag);

        $tag->delete();

        return $this->success(null, 'Tag deleted successfully');
    }
}
