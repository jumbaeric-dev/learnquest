<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RegisterParentRequest;
use App\Http\Resources\Api\ChildResource;
use App\Models\Child;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;
use App\Services\ParentPortal\ParentRegistrationService;

class AuthController extends Controller
{
    public function childLogin(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'pin' => ['required', 'numeric', 'digits:4'],
            'device_name' => ['required', 'string', 'max:100'],
        ]);

        $username = Str::lower(trim($data['username']));
        $key = 'api-child-login:' . hash('sha256', $username . '|' . ($request->ip() ?? 'unknown'));

        if ($response = $this->tooManyAttempts($key, 'child_login')) {
            return $response;
        }

        $child = Child::query()->whereRaw('LOWER(username) = ?', [$username])->first();

        if (
            $child
            && $child->is_active
            && $child->user
            && Hash::check($data['pin'], $child->pin)
        ) {
            RateLimiter::clear($key);

            return $this->issueToken($child->user, 'child', $data['device_name'], [
                'child' => (new ChildResource($child))->resolve(),
            ]);
        }

        RateLimiter::hit($key, $this->decaySeconds('child_login'));

        return response()->json([
            'message' => 'Invalid username or PIN code.',
            'code' => 'invalid_credentials',
        ], 401);
    }

    public function parentLogin(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ]);

        $email = Str::lower(trim($data['email']));
        $key = 'api-parent-login:' . hash('sha256', $email . '|' . ($request->ip() ?? 'unknown'));

        if ($response = $this->tooManyAttempts($key, 'parent_login')) {
            return $response;
        }

        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

        // Only parents may sign in here. Child and staff accounts get the same
        // generic error, so the endpoint never reveals which emails exist.
        if ($user && $user->isParent() && Hash::check($data['password'], $user->password)) {
            RateLimiter::clear($key);

            return $this->issueToken($user, 'parent', $data['device_name'], [
                'user' => $this->parentPayload($user),
            ]);
        }

        RateLimiter::hit($key, $this->decaySeconds('parent_login'));

        return response()->json([
            'message' => 'Invalid email or password.',
            'code' => 'invalid_credentials',
        ], 401);
    }

    public function registerParent(
        RegisterParentRequest $request,
        ParentRegistrationService $registration,
    ): JsonResponse {
        $data = $request->validated();
        $parent = $registration->register($data);

        $response = $this->issueToken($parent, 'parent', $data['device_name'], [
            'user' => $this->parentPayload($parent),
        ]);
        $response->setStatusCode(201);

        return $response;
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->isParent()) {
            return response()->json(['data' => [
                'account_type' => 'parent',
                'user' => $this->parentPayload($user),
            ]]);
        }

        abort_unless($user->child, 403);

        return response()->json(['data' => [
            'account_type' => 'child',
            'child' => (new ChildResource($user->child))->resolve(),
        ]]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['data' => ['logged_out' => true]]);
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function issueToken(User $user, string $type, string $device, array $extra): JsonResponse
    {
        $name = Str::limit($type . ':' . $device, 120, '');

        // One token per device name, so reinstalling the app never piles up tokens.
        $user->tokens()->where('name', $name)->delete();

        $expiresAt = now()->addDays(max(1, (int) config('learnquest.api.token_days', 30)));

        $token = $user->createToken($name, [$type], $expiresAt);

        return response()->json(['data' => array_merge([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt->toIso8601String(),
            'account_type' => $type,
        ], $extra)]);
    }

    /**
     * @return array<string, mixed>
     */
    private function parentPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified' => $user->hasVerifiedEmail(),
            'locale' => $user->locale,
        ];
    }

    private function tooManyAttempts(string $key, string $config): ?JsonResponse
    {
        $max = max(1, (int) config("learnquest.auth.{$config}.max_attempts", 5));

        if (! RateLimiter::tooManyAttempts($key, $max)) {
            return null;
        }

        $seconds = RateLimiter::availableIn($key);

        return response()->json([
            'message' => sprintf('Too many login attempts. Please try again in %d seconds.', $seconds),
            'code' => 'too_many_attempts',
            'retry_after' => $seconds,
        ], 429)->header('Retry-After', (string) $seconds);
    }

    private function decaySeconds(string $config): int
    {
        return max(1, (int) config("learnquest.auth.{$config}.decay_seconds", 60));
    }
}