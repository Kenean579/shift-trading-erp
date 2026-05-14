<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategoryTreeService
{
    /**
     * Add a new category node to the tree.
     */
    public function addNode(?int $parentId, array $data): Category
    {
        return DB::transaction(function () use ($parentId, $data) {
            $category = Category::create($data);

            // Self reference with depth 0
            DB::table('category_closure')->insert([
                'ancestor_id' => $category->id,
                'descendant_id' => $category->id,
                'depth' => 0,
            ]);

            if ($parentId) {
                // Insert paths from all ancestors of the parent to the new node
                $ancestors = DB::table('category_closure')
                    ->where('descendant_id', $parentId)
                    ->get();

                $inserts = [];
                foreach ($ancestors as $ancestor) {
                    $inserts[] = [
                        'ancestor_id' => $ancestor->ancestor_id,
                        'descendant_id' => $category->id,
                        'depth' => $ancestor->depth + 1,
                    ];
                }
                DB::table('category_closure')->insert($inserts);
            }

            return $category;
        });
    }

    /**
     * Move a node and its descendants to a new parent.
     */
    public function moveNode(int $nodeId, ?int $newParentId): void
    {
        DB::transaction(function () use ($nodeId, $newParentId) {
            // First, disconnect the node from all its ancestors (except itself and its descendants)
            // To do this, we find all ancestors of the node (excluding itself)
            // and remove all links between those ancestors and the node's descendants (including the node itself)

            $descendants = DB::table('category_closure')->where('ancestor_id', $nodeId)->pluck('descendant_id');
            $ancestors = DB::table('category_closure')->where('descendant_id', $nodeId)->where('ancestor_id', '!=', $nodeId)->pluck('ancestor_id');

            if ($ancestors->isNotEmpty() && $descendants->isNotEmpty()) {
                DB::table('category_closure')
                    ->whereIn('ancestor_id', $ancestors)
                    ->whereIn('descendant_id', $descendants)
                    ->delete();
            }

            if ($newParentId) {
                // Now, attach the node (and its descendants) to the new ancestors
                // The new ancestors are the new parent and all its ancestors
                $newAncestors = DB::table('category_closure')->where('descendant_id', $newParentId)->get();
                $nodeDescendants = DB::table('category_closure')->where('ancestor_id', $nodeId)->get();

                $inserts = [];
                foreach ($newAncestors as $ancestor) {
                    foreach ($nodeDescendants as $descendant) {
                        $inserts[] = [
                            'ancestor_id' => $ancestor->ancestor_id,
                            'descendant_id' => $descendant->descendant_id,
                            'depth' => $ancestor->depth + $descendant->depth + 1,
                        ];
                    }
                }

                if (! empty($inserts)) {
                    DB::table('category_closure')->insert($inserts);
                }
            }
        });
    }

    /**
     * Delete a node and all its descendants.
     */
    public function deleteNode(int $nodeId): void
    {
        DB::transaction(function () use ($nodeId) {
            $descendants = DB::table('category_closure')
                ->where('ancestor_id', $nodeId)
                ->pluck('descendant_id');

            // Delete from categories table (which will cascade to closure if FKs are set up,
            // but we do it manually to be safe)
            Category::whereIn('id', $descendants)->delete();
            DB::table('category_closure')->whereIn('descendant_id', $descendants)->delete();
        });
    }

    /**
     * Get the tree structure.
     */
    public function getTree(?string $type = null)
    {
        $query = Category::query();
        if ($type) {
            $query->where('type', $type);
        }

        $allCategories = $query->get()->keyBy('id');

        $closures = DB::table('category_closure')
            ->where('depth', 1)
            ->get();

        $childrenMap = [];
        foreach ($closures as $closure) {
            if (! isset($childrenMap[$closure->ancestor_id])) {
                $childrenMap[$closure->ancestor_id] = [];
            }
            $childrenMap[$closure->ancestor_id][] = $closure->descendant_id;
        }

        $roots = DB::table('category_closure')
            ->select('descendant_id')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('category_closure as cc2')
                    ->whereColumn('cc2.descendant_id', 'category_closure.descendant_id')
                    ->where('cc2.depth', '>', 0);
            })
            ->distinct()
            ->pluck('descendant_id');

        return $this->buildTree($roots, $allCategories, $childrenMap);
    }

    private function buildTree($nodeIds, $allCategories, $childrenMap)
    {
        $result = [];
        foreach ($nodeIds as $id) {
            if (! isset($allCategories[$id])) {
                continue;
            }

            $node = $allCategories[$id]->toArray();
            $childrenIds = $childrenMap[$id] ?? [];
            if (! empty($childrenIds)) {
                $node['children'] = $this->buildTree($childrenIds, $allCategories, $childrenMap);
            } else {
                $node['children'] = [];
            }
            $result[] = $node;
        }

        return $result;
    }
}
