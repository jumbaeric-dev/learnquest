<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Marketer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use Illuminate\View\View;

class MarketerAuthController extends Controller
{
    public function showRegisterForm(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isMarketer()) {
            return redirect()->route('marketer.dashboard');
        }

        return view('auth.marketer-register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $marketerUser = DB::transaction(function () use ($data): User {
            $user = User::query()->create([
                'name' => trim($data['name']),
                'email' => Str::lower(trim($data['email'])),
                'password' => $data['password'],
            ]);

            Role::query()->firstOrCreate(['name' => 'marketer', 'guard_name' => 'web']);
            $user->assignRole('marketer');

            Marketer::query()->create([
                'user_id' => $user->id,
                'referral_code' => Str::upper(Str::random(12)),
                'status' => Marketer::STATUS_PENDING,
            ]);

            return $user;
        });

        Auth::login($marketerUser);
        $request->session()->regenerate();

        return redirect()->route('marketer.dashboard');
    }

    public function showLoginForm(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isMarketer()) {
            return redirect()->route('marketer.dashboard');
        }

        return view('auth.marketer-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(trim($credentials['email']));
        $key = 'marketer-login:' . hash('sha256', $email . '|' . ($request->ip() ?? 'unknown'));

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()
                ->withErrors(['email' => 'Too many login attempts. Please try again later.'])
                ->onlyInput('email');
        }

        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
        if (!$user || !$user->isMarketer() || !Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        RateLimiter::clear($key);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('marketer.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('marketer.login');
    }
}
