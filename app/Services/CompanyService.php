<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Str;

class CompanyService
{
    public function createCompanyWithOwner(array $companyData, array $userData): User
    {
        $company = Company::create([
            'name'  => $companyData['company_name'],
            'slug'  => Str::slug($companyData['company_name']) . '-' . Str::random(6),
            'email' => $userData['email'],
        ]);

        $user = User::create([
            'company_id' => $company->id,
            'name'       => $userData['name'],
            'email'      => $userData['email'],
            'password'   => bcrypt($userData['password']),
        ]);

        $user->assignRole('owner');

        return $user;
    }
}