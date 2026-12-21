<?php

namespace App\Services;

use App\Models\Company;
use App\Models\CompanyMember;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RecruiterRegistrationService
{
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $role = Role::where('slug', 'recruiter')->first();

            if (! $role) {
                throw ValidationException::withMessages([
                    'role' => 'Recruiter registration is currently unavailable.',
                ]);
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'status' => 'active',
            ]);

            $user->roles()->attach($role->id);

            $companyName = trim($data['company_name']);
            $baseSlug = Str::slug($companyName);

            if ($baseSlug === '') {
                $baseSlug = 'company';
            }

            $slug = $baseSlug;
            $counter = 2;

            while (Company::where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$counter;
                $counter++;
            }

            $company = Company::create([
                'user_id' => $user->id,
                'name' => $companyName,
                'slug' => $slug,
                'description' => $data['company_description'] ?? null,
                'website' => $data['company_website'] ?? null,
                'industry' => $data['industry'] ?? null,
                'approval_status' => 'pending',
            ]);

            CompanyMember::create([
                'company_id' => $company->id,
                'user_id' => $user->id,
                'added_by' => null,
                'status' => 'active',
            ]);

            $token = $user->createToken('careerbridge-api')->plainTextToken;

            return [
                'user' => $user,
                'company' => $company,
                'token' => $token,
            ];
        });
    }
}
