<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\NotificationCenter;
use Illuminate\Auth\Access\HandlesAuthorization;

class NotificationCenterPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:NotificationCenter');
    }

    public function view(AuthUser $authUser, NotificationCenter $notificationCenter): bool
    {
        return $authUser->can('View:NotificationCenter');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:NotificationCenter');
    }

    public function update(AuthUser $authUser, NotificationCenter $notificationCenter): bool
    {
        return $authUser->can('Update:NotificationCenter');
    }

    public function delete(AuthUser $authUser, NotificationCenter $notificationCenter): bool
    {
        return $authUser->can('Delete:NotificationCenter');
    }

    public function restore(AuthUser $authUser, NotificationCenter $notificationCenter): bool
    {
        return $authUser->can('Restore:NotificationCenter');
    }

    public function forceDelete(AuthUser $authUser, NotificationCenter $notificationCenter): bool
    {
        return $authUser->can('ForceDelete:NotificationCenter');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:NotificationCenter');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:NotificationCenter');
    }

    public function replicate(AuthUser $authUser, NotificationCenter $notificationCenter): bool
    {
        return $authUser->can('Replicate:NotificationCenter');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:NotificationCenter');
    }

}