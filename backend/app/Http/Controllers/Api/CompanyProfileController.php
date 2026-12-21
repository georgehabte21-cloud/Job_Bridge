<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCompanyProfileRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Services\CompanyProfileService;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService
    ) {}

    public function show(
        Request $request,
        Company $company
    ): CompanyResource {
        $company = $this->companyProfileService->getManagedCompany(
            $request->user(),
            $company
        );

        return new CompanyResource($company);
    }

    public function update(
        UpdateCompanyProfileRequest $request,
        Company $company
    ): CompanyResource {
        $company = $this->companyProfileService->update(
            $request->user(),
            $company,
            $request->validated()
        );

        return new CompanyResource($company);
    }
    
public function resubmit(
    Request $request,
    Company $company
): CompanyResource {
    $company = $this->companyProfileService->resubmit(
        $request->user(),
        $company
    );

    return new CompanyResource($company);
}

}
