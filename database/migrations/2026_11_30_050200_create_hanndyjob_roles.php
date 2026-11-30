<?php

use App\Support\Roles;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Role;

/**
 * Crea los roles de HanndyJob en las tablas de Spatie Laravel Permission.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (Roles::TODOS as $rol) {
            Role::findOrCreate($rol, 'web');
        }
    }

    public function down(): void
    {
        Role::whereIn('name', Roles::TODOS)->where('guard_name', 'web')->delete();
    }
};
