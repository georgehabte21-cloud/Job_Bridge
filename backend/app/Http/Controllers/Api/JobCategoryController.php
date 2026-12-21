<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobCategoryRequest;
use App\Http\Requests\UpdateJobCategoryRequest;
use App\Http\Resources\JobCategoryResource;
use App\Models\JobCategory;
use App\Services\JobCategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JobCategoryController extends Controller
{
    public function __construct(
        private readonly JobCategoryService $categoryService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return JobCategoryResource::collection(
            $this->categoryService->getActiveCategories()
        );
    }

    public function adminIndex(Request $request): AnonymousResourceCollection
    {
        return JobCategoryResource::collection(
            $this->categoryService->getAllCategories($request)
        );
    }

    public function show(JobCategory $job_category): JobCategoryResource
    {
        return new JobCategoryResource($job_category);
    }

    public function store(StoreJobCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->create($request->validated());

        return (new JobCategoryResource($category))
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateJobCategoryRequest $request,
        JobCategory $job_category
    ): JobCategoryResource {
        $category = $this->categoryService->update(
            $job_category,
            $request->validated()
        );

        return new JobCategoryResource($category);
    }

    public function destroy(JobCategory $job_category): JsonResponse
    {
        $this->categoryService->delete($job_category);

        return response()->json([
            'message' => 'Job category deleted successfully.',
        ]);
    }

    public function statistics(): JsonResponse
    {
        return response()->json([
            'data' => $this->categoryService->getStatistics(),
        ]);
    }
}
