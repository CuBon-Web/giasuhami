<?php

use App\Support\RbacPermissions;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddTutoringClassPermissions extends Migration
{
    public function up()
    {
        $now = now();
        $catalog = RbacPermissions::all();

        foreach ($catalog as $slug => $name) {
            if (strpos($slug, 'tutoringclass.') !== 0) {
                continue;
            }
            $exists = DB::table('permissions')->where('slug', $slug)->first();
            if ($exists) {
                DB::table('permissions')->where('id', $exists->id)->update([
                    'name' => $name,
                    'updated_at' => $now,
                ]);
                continue;
            }
            DB::table('permissions')->insert([
                'name' => $name,
                'slug' => $slug,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $permissionIds = DB::table('permissions')
            ->where('slug', 'like', 'tutoringclass.%')
            ->pluck('id');

        $superRole = DB::table('roles')->where('slug', 'super-admin')->first();
        if (!$superRole || $permissionIds->isEmpty()) {
            return;
        }

        foreach ($permissionIds as $permissionId) {
            $linked = DB::table('role_permission')
                ->where('role_id', $superRole->id)
                ->where('permission_id', $permissionId)
                ->first();
            if ($linked) {
                continue;
            }
            DB::table('role_permission')->insert([
                'role_id' => $superRole->id,
                'permission_id' => $permissionId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        $permissionIds = DB::table('permissions')
            ->where('slug', 'like', 'tutoringclass.%')
            ->pluck('id');

        if ($permissionIds->isEmpty()) {
            return;
        }

        DB::table('role_permission')->whereIn('permission_id', $permissionIds)->delete();
        DB::table('permissions')->whereIn('id', $permissionIds)->delete();
    }
}
