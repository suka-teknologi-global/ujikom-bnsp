<?php

namespace App\Filament\Pages;

use App\Filament\Pages\EditProfile\Schema\EditProfileForm;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EditProfile extends BaseEditProfile
{
    protected string $view = 'filament.pages.edit-profile';
    public static function getLabel(): string
    {
        return 'Edit Profil';
    }

    public function mount(): void
    {
        $user   = Auth::user();
        $detail = $user->detailUser;

        $this->form->fill([
            'name'           => $user->name,
            'email'          => $user->email,
            'nisn'           => $detail?->nisn,
            'tempat_lahir'   => $detail?->tempat_lahir,
            'tanggal_lahir'  => $detail?->tanggal_lahir?->format('Y-m-d'),
            'agama'          => $detail?->agama,
            'alamat'         => $detail?->alamat,
            'no_hp'          => $detail?->no_hp,
            'jenis_kelamin'  => $detail?->jenis_kelamin,
            'golongan_darah' => $detail?->golongan_darah,
            'file_tanda_tangan'   => $detail?->file_tanda_tangan,
        ]);
    }
    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->url(url()->previous())
                ->color('gray'),
        ];
    }
    public function form(Schema $schema): Schema
    {
        return EditProfileForm::configure($schema);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $user = Auth::user();

        $this->insertUserIdWhenUserNothingInDetailUser($user);
        $this->updateUserAccount($user, $data);
        $this->updateDetailUser($user, $data);

        Notification::make()
            ->title('Profil berhasil diperbarui.')
            ->success()
            ->send();
    }

    private function updateUserAccount(User $user, array $data): void
    {
        $payload = [
            'name'  => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
    }

    private function updateDetailUser(User $user, array $data): void
    {
        $detailPayload = [
            'nisn'           => $data['nisn'] ?? null,
            'tempat_lahir'   => $data['tempat_lahir'] ?? null,
            'tanggal_lahir'  => $data['tanggal_lahir'] ?? null,
            'agama'          => $data['agama'] ?? null,
            'alamat'         => $data['alamat'] ?? null,
            'no_hp'          => $data['no_hp'] ?? null,
            'jenis_kelamin'  => $data['jenis_kelamin'] ?? null,
            'golongan_darah' => $data['golongan_darah'] ?? null,
            'file_tanda_tangan'   => $data['file_tanda_tangan'] ?? null,
        ];

        if ($user->detailUser()->exists()) {
            $user->detailUser()->update($detailPayload);
        }
    }

    private function insertUserIdWhenUserNothingInDetailUser(User $user): void
    {
        if (!$user->detailUser()->exists()) {
            $user->detailUser()->create([
                'user_id'        => $user->id,
            ]);
        }
    }
}
