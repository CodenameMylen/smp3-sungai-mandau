<?php

namespace App\Policies;

use App\Models\SchoolClass;
use App\Models\User;

class SchoolClassPolicy
{
    public function before(User $user): bool|null
    {
        return $user->role?->slug === 'administrasi' ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, SchoolClass $schoolClass): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, SchoolClass $schoolClass): bool
    {
        return false;
    }

    public function delete(User $user, SchoolClass $schoolClass): bool
    {
        return false;
    }

    public function restore(User $user, SchoolClass $schoolClass): bool
    {
        return false;
    }

    public function forceDelete(User $user, SchoolClass $schoolClass): bool
    {
        return false;
    }
}
