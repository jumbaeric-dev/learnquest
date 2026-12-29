<?php

namespace App\Filament\Resources\Parents\Pages;

use App\Filament\Resources\Parents\ParentResource;
use App\Models\User;
use Filament\Resources\Pages\EditRecord;

class EditParent extends EditRecord
{
    protected static string $resource = ParentResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var User $parent */
        $parent = $this->record;

        if (strcasecmp(trim($data['email']), trim($parent->email)) !== 0) {
            $parent->email_verified_at = null;
        }

        return $data;
    }
}
