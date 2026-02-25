<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\UjiKompetensi;
use Illuminate\Auth\Access\HandlesAuthorization;

class UjiKompetensiPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:UjiKompetensi');
    }

    public function view(AuthUser $authUser, UjiKompetensi $ujiKompetensi): bool
    {
        return $authUser->can('View:UjiKompetensi');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:UjiKompetensi');
    }

    public function update(AuthUser $authUser, UjiKompetensi $ujiKompetensi): bool
    {
        return $authUser->can('Update:UjiKompetensi');
    }

    public function delete(AuthUser $authUser, UjiKompetensi $ujiKompetensi): bool
    {
        return $authUser->can('Delete:UjiKompetensi');
    }

    public function restore(AuthUser $authUser, UjiKompetensi $ujiKompetensi): bool
    {
        return $authUser->can('Restore:UjiKompetensi');
    }

    public function forceDelete(AuthUser $authUser, UjiKompetensi $ujiKompetensi): bool
    {
        return $authUser->can('ForceDelete:UjiKompetensi');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:UjiKompetensi');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:UjiKompetensi');
    }

    public function replicate(AuthUser $authUser, UjiKompetensi $ujiKompetensi): bool
    {
        return $authUser->can('Replicate:UjiKompetensi');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:UjiKompetensi');
    }

}