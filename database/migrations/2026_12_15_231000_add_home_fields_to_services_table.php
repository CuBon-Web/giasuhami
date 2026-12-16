<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHomeFieldsToServicesTable extends Migration
{
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'home_tag')) {
                $table->string('home_tag')->nullable();
            }
            if (!Schema::hasColumn('services', 'home_icon')) {
                $table->string('home_icon', 64)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'home_icon')) {
                $table->dropColumn('home_icon');
            }
            if (Schema::hasColumn('services', 'home_tag')) {
                $table->dropColumn('home_tag');
            }
        });
    }
}
