<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LinkTutoringClassLocations extends Migration
{
    public function up()
    {
        Schema::table('tutoring_classes', function (Blueprint $table) {
            $table->tinyInteger('is_online')->default(0)->after('ward_code');
        });

        DB::table('tutoring_classes')
            ->where(function ($query) {
                $query->where('province', 'Online')
                    ->orWhere('ward', 'Toàn quốc');
            })
            ->update([
                'is_online' => 1,
                'province_code' => null,
                'ward_code' => null,
                'province' => 'Online',
                'ward' => 'Toàn quốc',
            ]);

        $classes = DB::table('tutoring_classes')->where('is_online', 0)->whereNull('ward_code')->get();
        foreach ($classes as $class) {
            if (!$class->province_code || $class->ward === '') {
                continue;
            }
            $officialName = 'Phường ' . $class->ward;
            $ward = DB::table('vn_wards')
                ->where('province_code', $class->province_code)
                ->where('name', $officialName)
                ->first();
            if (!$ward) {
                $ward = DB::table('vn_wards')
                    ->where('province_code', $class->province_code)
                    ->where('name', $class->ward)
                    ->first();
            }
            if (!$ward) {
                continue;
            }
            DB::table('tutoring_classes')->where('id', $class->id)->update([
                'ward_code' => $ward->code,
                'ward' => $ward->name,
            ]);
        }
    }

    public function down()
    {
        Schema::table('tutoring_classes', function (Blueprint $table) {
            $table->dropColumn('is_online');
        });
    }
}
