<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\DetailUser;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateDataUsing(function (array $data) {
                    $data['has_email_authentication'] = true;
                    return $data;
                })
                ->after(function (User $record) {
                    $userId = $record->id;
                    DetailUser::create([
                        'user_id' => $userId,
                    ]);
                }),
        ];
    }
}
