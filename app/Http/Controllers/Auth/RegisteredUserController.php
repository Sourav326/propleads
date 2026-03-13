<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\CompanyService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(
        protected CompanyService $companyService
    ) {}

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'     => ['required', 'confirmed', 'min:8'],
        ]);

        $user = $this->companyService->createCompanyWithOwner(
            ['company_name' => $request->company_name],
            [
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => $request->password,
            ]
        );

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}