<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Child;
use Illuminate\Foundation\Http\FormRequest;

class StoreChildRequest extends FormRequest
{
    private const AVATARS = ['🚀', '🧑‍🚀', '🦊', '🐼', '🦁', '🐸', '🐯', '🐻', '🦄', '🐬', '🐢', '🐙'];

    public function authorize(): bool
    {
        return $this->user()?->isParent() === true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'min:1', 'max:50'],
            'last_name' => ['nullable', 'string', 'max:50'],
            'username' => ['nullable', 'string', 'min:3', 'max:30', 'alpha_dash'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'avatar' => ['required', 'string', 'in:' . implode(',', self::AVATARS)],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $username = mb_strtolower(trim((string) $this->input('username')));

                if ($username !== '' && Child::query()->whereRaw('LOWER(username) = ?', [$username])->exists()) {
                    $validator->errors()->add('username', 'The username has already been taken.');
                }
            },
        ];
    }
}
