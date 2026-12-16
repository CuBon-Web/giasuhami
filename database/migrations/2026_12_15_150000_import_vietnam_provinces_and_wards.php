<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ImportVietnamProvincesAndWards extends Migration
{
    public function up()
    {
        Schema::create('vn_provinces', function (Blueprint $table) {
            $table->id();
            $table->char('code', 2)->unique();
            $table->string('name', 120);
            $table->string('full_name', 160);
            $table->string('type', 40);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('vn_wards', function (Blueprint $table) {
            $table->id();
            $table->char('code', 5)->unique();
            $table->char('province_code', 2)->index();
            $table->string('name', 160);
            $table->string('type', 40);
            $table->timestamps();
        });

        Schema::table('tutoring_classes', function (Blueprint $table) {
            $table->char('province_code', 2)->nullable()->after('ward');
            $table->char('ward_code', 5)->nullable()->after('province_code');
        });

        $now = now();
        $provinceFile = json_decode(file_get_contents(database_path('data/vn-tinh.json')), true);
        $wardFile = json_decode(file_get_contents(database_path('data/vn-xa.json')), true);

        $provinces = [];
        foreach ($provinceFile['dong'] as $index => $row) {
            $provinces[] = [
                'code' => $row['ma_tinh'],
                'name' => $row['ten'],
                'full_name' => $row['ten_day_du'],
                'type' => $row['loai'],
                'sort' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('vn_provinces')->insert($provinces);

        $wards = [];
        foreach ($wardFile['dong'] as $row) {
            $wards[] = [
                'code' => $row['ma_xa'],
                'province_code' => $row['ma_tinh'],
                'name' => $row['ten'],
                'type' => $row['loai'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if (count($wards) === 400) {
                DB::table('vn_wards')->insert($wards);
                $wards = [];
            }
        }
        if ($wards) {
            DB::table('vn_wards')->insert($wards);
        }

        $byName = [];
        foreach (DB::table('vn_provinces')->get() as $province) {
            $byName[mb_strtolower($province->name)] = $province;
            $byName[mb_strtolower($province->full_name)] = $province;
        }

        foreach (DB::table('tutoring_classes')->get() as $class) {
            $key = mb_strtolower(trim((string) $class->province));
            if (!isset($byName[$key])) {
                continue;
            }
            $province = $byName[$key];
            $ward = DB::table('vn_wards')
                ->where('province_code', $province->code)
                ->where('name', $class->ward)
                ->first();
            DB::table('tutoring_classes')->where('id', $class->id)->update([
                'province_code' => $province->code,
                'province' => $province->full_name,
                'ward_code' => $ward ? $ward->code : null,
                'ward' => $ward ? $ward->name : $class->ward,
            ]);
        }
    }

    public function down()
    {
        Schema::table('tutoring_classes', function (Blueprint $table) {
            $table->dropColumn(['province_code', 'ward_code']);
        });
        Schema::dropIfExists('vn_wards');
        Schema::dropIfExists('vn_provinces');
    }
}
