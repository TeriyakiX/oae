<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Admin;
use App\Models\Agency;
use Illuminate\Auth\Access\HandlesAuthorization;

final class AgencyPolicy
{
    use HandlesAuthorization;

    public final function list(Admin $admin): bool
    {
        return true;
    }

    public final function create(Admin $admin): bool
    {
        return true;
    }

    public final function item(Admin $admin, Agency $agency): bool
    {
        return true;
    }

    public final function update(Admin $admin, Agency $agency): bool
    {
        return true;
    }

    public final function delete(Admin $admin, Agency $agency): bool
    {
        return true;
    }
}
