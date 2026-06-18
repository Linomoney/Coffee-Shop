<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Meja;
use Illuminate\Auth\Access\HandlesAuthorization;

class MejaPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Meja');
    }

    public function view(AuthUser $authUser, Meja $meja): bool
    {
        return $authUser->can('View:Meja');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Meja');
    }

    public function update(AuthUser $authUser, Meja $meja): bool
    {
        return $authUser->can('Update:Meja');
    }

    public function delete(AuthUser $authUser, Meja $meja): bool
    {
        return $authUser->can('Delete:Meja');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Meja');
    }

    public function restore(AuthUser $authUser, Meja $meja): bool
    {
        return $authUser->can('Restore:Meja');
    }

    public function forceDelete(AuthUser $authUser, Meja $meja): bool
    {
        return $authUser->can('ForceDelete:Meja');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Meja');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Meja');
    }

    public function replicate(AuthUser $authUser, Meja $meja): bool
    {
        return $authUser->can('Replicate:Meja');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Meja');
    }

}