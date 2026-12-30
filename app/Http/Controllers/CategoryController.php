<?php

namespace App\Http\Controllers;

use App\Http\Requests\DestroyCategoryRequest;
use App\Http\Requests\IndexCategoryRequest;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $categoryService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(IndexCategoryRequest $request): AnonymousResourceCollection
    {
        $this->authorize('list', Category::class);

        return $this->categoryService->index($request->validated());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): JsonResponse
    {
        $this->authorize('create', Category::class);

        return $this->responseDataSuccess(['properties' => $this->properties()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $this->authorize('create', Category::class);

        $category = $this->categoryService->create(
            $request->safe()->except(['image', 'remove_image']),
            $request->file('image'),
        );

        return $this->responseStoreSuccess(['record' => new CategoryResource($category)]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): JsonResponse
    {
        $this->authorize('view', $category);

        return $this->responseDataSuccess(['model' => $this->categoryService->get($category)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): JsonResponse
    {
        $this->authorize('edit', $category);

        return $this->responseDataSuccess([
            'model' => $this->categoryService->get($category),
            'properties' => $this->properties($category),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $this->authorize('edit', $category);

        if ($this->categoryService->update(
            $category,
            $request->safe()->except('image'),
            $request->file('image'),
            $request->boolean('remove_image'),
        )) {
            return $this->responseUpdateSuccess([
                'record' => $this->categoryService->get($category->fresh()),
            ]);
        }

        return $this->responseUpdateFail();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DestroyCategoryRequest $request, Category $category): JsonResponse
    {
        $this->authorize('delete', $category);

        if ($category->children()->exists()) {
            return $this->responseFail(
                trans('frontend.categories.validation.has_children'),
                code: 422,
            );
        }

        if ($category->products()->exists()) {
            return $this->responseFail(
                trans('frontend.categories.validation.has_products'),
                code: 422,
            );
        }

        if ($category->products()->onlyTrashed()->exists()) {
            return $this->responseFail(
                trans('frontend.categories.validation.has_deleted_products'),
                code: 422,
            );
        }

        try {
            if ($this->categoryService->delete($category)) {
                return $this->responseDeleteSuccess();
            }
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() === '23000') {
                return $this->responseDeleteFail(code: 422);
            }

            throw $exception;
        }

        return $this->responseDeleteFail();
    }

    /**
     * Get category form properties.
     *
     * @return array{parents: Collection<int, array{id: int, title: string}>}
     */
    private function properties(?Category $category = null): array
    {
        return [
            'parents' => $this->categoryService->parentOptions($category),
        ];
    }
}
