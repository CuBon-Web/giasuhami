<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddHomeCardFieldsToServicesTable extends Migration
{
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'home_accent')) {
                $table->unsignedTinyInteger('home_accent')->default(0);
            }
            if (!Schema::hasColumn('services', 'home_link')) {
                $table->string('home_link')->nullable();
            }
            if (!Schema::hasColumn('services', 'home_cta')) {
                $table->string('home_cta', 80)->nullable();
            }
        });

        DB::table('services')->where('home_icon', 'bi-laptop')->update(['home_accent' => 1]);
        DB::table('services')
            ->where('status_home', 1)
            ->where(function ($query) {
                $query->whereNull('home_link')->orWhere('home_link', '');
            })
            ->update(['home_link' => '#dang-ky']);
        DB::table('services')
            ->where('status_home', 1)
            ->where(function ($query) {
                $query->whereNull('home_cta')->orWhere('home_cta', '');
            })
            ->update(['home_cta' => 'Đăng ký']);
    }

    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            foreach (['home_cta', 'home_link', 'home_accent'] as $column) {
                if (Schema::hasColumn('services', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
