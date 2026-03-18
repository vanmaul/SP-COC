<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'module',
        'action',
        'description',
    ];

    /**
     * Get the roles that have this permission.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'permission_role');
    }

    /**
     * Check if permission is assigned to any role.
     */
    public function isAssigned()
    {
        return $this->roles()->exists();
    }

    /**
     * Get permissions by module.
     */
    public static function getByModule(string $module)
    {
        return static::where('module', $module)->get();
    }

    /**
     * Get all module names.
     */
    public static function getAllModules()
    {
        return static::distinct()->pluck('module');
    }
}
