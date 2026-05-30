<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'login' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9_.-]+$/', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $login = Str::lower($request->string('login')->toString());
        $studentRole = Role::query()->firstOrCreate(
            ['name' => Role::STUDENT],
            ['label' => 'Talaba'],
        );

        $user = User::create([
            'name' => $request->name,
            'login' => $login,
            'email' => $this->emailFromLogin($login),
            'password' => Hash::make($request->password),
            'role_id' => $studentRole->id,
            'status' => 'active',
        ]);

        $user->roles()->attach($studentRole);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    private function emailFromLogin(string $login): string
    {
        return $login.'@dasturlab.local';
    }
}
