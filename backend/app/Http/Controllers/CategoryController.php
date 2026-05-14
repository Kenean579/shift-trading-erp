<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryTreeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Category::class);

        $query = Category::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(CategoryResource::collection($items), 'Category list retrieved successfully');
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $this->authorize('create', Category::class);

        $service = new CategoryTreeService;
        $category = $service->addNode($request->input('parent_id'), $request->validated());

        return $this->success(new CategoryResource($category), 'Category created successfully', 201);
    }

    public function show(Category $category): JsonResponse
    {
        $this->authorize('view', $category);

        return $this->success(new CategoryResource($category), 'Category retrieved successfully');
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $this->authorize('update', $category);

        $category->update($request->validated());

        return $this->success(new CategoryResource($category), 'Category updated successfully');
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        return $this->success(null, 'Category deleted successfully');
    }

    public function tree(Request $request, $type = null): JsonResponse
    {
        $this->authorize('viewAny', Category::class);
        $service = new CategoryTreeService;
        $tree = $service->getTree($type);

        return $this->success($tree, 'Category tree retrieved');
    }

    public function move(Request $request): JsonResponse
    {
        $this->authorize('update', Category::class); // using class since it's an overarching action

        $validated = $request->validate([
            'node_id' => 'required|exists:categories,id',
            'new_parent_id' => 'nullable|exists:categories,id',
        ]);

        $service = new CategoryTreeService;
        $service->moveNode($validated['node_id'], $validated['new_parent_id'] ?? null);

        return $this->success(null, 'Category moved successfully');
    }
}
