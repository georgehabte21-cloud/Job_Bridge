<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanyMember;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Throwable;

class CompanyProfileService
{
    public function getManagedCompany(User $user, Company $company): Company
    {
        $this->ensureMembership($user, $company);

        return $company;
    }

    public function update(
        User $user,
        Company $company,
        array $data
    ): Company {
        $this->ensureMembership($user, $company);

        $logo = $data['logo'] ?? null;
        unset($data['logo']);

        if (isset($data['name']) && $data['name'] !== $company->name) {
            $data['slug'] = $this->generateSlug(
                $data['name'],
                $company->id
            );
        }

        $newLogoPath = null;
        $oldLogoPath = $company->logo_path;

        if ($logo instanceof UploadedFile) {
            $newLogoPath = $logo->storePublicly(
                'company-logos/'.$company->id,
                'public'
            );

            $data['logo_path'] = $newLogoPath;
        }

        try {
            $company->update($data);
        } catch (Throwable $exception) {
            if ($newLogoPath) {
                Storage::disk('public')->delete($newLogoPath);
            }

            throw $exception;
        }

        // Delete the previous logo only after the new one is saved.
        if (
            $newLogoPath &&
            $oldLogoPath &&
            $oldLogoPath !== $newLogoPath
        ) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return $company->refresh();
    }

    public function resubmit(User $user, Company $company): Company
    {
        $this->ensureMembership($user, $company);

        if ($company->approval_status !== 'rejected') {
            throw ValidationException::withMessages([
                'company' => 'Only rejected companies can be resubmitted.',
            ]);
        }

        $company->update([
            'approval_status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
            'rejection_reason' => null,
        ]);

        return $company->refresh();
    }

    private function ensureMembership(
        User $user,
        Company $company
    ): void {
        $isMember = CompanyMember::query()
            ->where('company_id', $company->id)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();

        abort_unless(
            $isMember,
            403,
            'You are not authorized to manage this company.'
        );
    }

    private function generateSlug(string $name, int $companyId): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'company';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Company::query()
                ->where('slug', $slug)
                ->where('id', '!=', $companyId)
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
