<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicCompanyResource;
use App\Services\PublicCompanyService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicCompanyController extends Controller
{
    public function __construct(
        private readonly PublicCompanyService $publicCompanyService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:100'],
            'active_hiring' => ['sometimes', 'in:true,false,1,0'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $companies = $this->publicCompanyService
            ->getApprovedCompanies($filters);

        return PublicCompanyResource::collection($companies);
    }
    public function show(string $slug): PublicCompanyResource
{
    $company = $this->publicCompanyService
        ->getApprovedCompanyBySlug($slug);

    return new PublicCompanyResource($company);
}
}
