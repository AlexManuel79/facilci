<?php

namespace App\Models;

use CodeIgniter\Model;

class UserPermissionModel extends Model
{
    protected $table         = 'user_permissions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $protectFields = true;
    protected $allowedFields = ['user_id', 'permission_id'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public function userHasPermission(int $userId, string $permissionName): bool
    {
        return $this->select('user_permissions.id')
            ->join('permissions', 'permissions.id = user_permissions.permission_id')
            ->where('user_permissions.user_id', $userId)
            ->where('permissions.name', $permissionName)
            ->first() !== null;
    }
}
