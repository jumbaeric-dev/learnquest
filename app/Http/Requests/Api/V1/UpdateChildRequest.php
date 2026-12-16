<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Child;
use Illuminate\Foundation\Http\FormRequest;

class UpdateChildRequest extends FormRequest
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
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'avatar' => ['required', 'string', 'in:' . implode(',', self::AVATARS)],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $childId = (int) $this->route('child');
                $childExists = Child::query()
                    ->whereKey($childId)
                    ->where('parent_id', $this->user()?->id)
                    ->exists();

                if (! $childExists) {
                    $validator->errors()->add('child', 'The selected child is invalid.');
                }
            },
        ];
    }
}
