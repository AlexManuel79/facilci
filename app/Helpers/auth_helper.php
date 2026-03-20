<?php

use App\Models\UserModel;

if (! function_exists('current_user')) {
    function current_user(): ?array
    {
        static $cached = null;

        if ($cached !== null) {
            return $cached;
        }

        $id = session('user_id');
        if (! $id) {
            return null;
        }

        $model = new UserModel();
        $user  = $model->find((int) $id);

        if (! $user || ! (bool) $user['is_active']) {
            session()->remove('user_id');
            return null;
        }

        $cached = $user;

        return $cached;
    }
}

if (! function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return current_user() !== null;
    }
}

if (! function_exists('has_permission')) {
    function has_permission(string $permission): bool
    {
        $user = current_user();

        if (! $user) {
            return false;
        }

        if ((bool) $user['is_superuser']) {
            return true;
        }

        return model('UserPermissionModel')->userHasPermission((int) $user['id'], $permission);
    }
}
