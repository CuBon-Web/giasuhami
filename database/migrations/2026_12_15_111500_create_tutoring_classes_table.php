<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTutoringClassesTable extends Migration
{
    public function up()
    {
        Schema::create('tutoring_classes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('subject');
            $table->string('subject_key', 120);
            $table->string('province', 120);
            $table->string('ward', 120);
            $table->string('address');
            $table->string('schedule');
            $table->unsignedInteger('fee')->default(0);
            $table->string('tutor_type', 2);
            $table->unsignedTinyInteger('commission')->default(0);
            $table->string('zalo_url')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->index(['status', 'province']);
            $table->index('subject_key');
        });

        $now = now();
        $rows = [
            ['HM-0124', 'Toán · Lớp 10', 'Toán', 'Hà Nội', 'Cầu Giấy', 'Cầu Giấy, Hà Nội', 'T2 – T4 – T6 · 19:00–21:00', 250000, 'GV', 35],
            ['HM-0125', 'Tiếng Anh · Lớp 9', 'Tiếng Anh', 'Hà Nội', 'Đống Đa', 'Đống Đa, Hà Nội', 'T3 – T5 · 18:00–20:00', 220000, 'SV', 35],
            ['HM-0126', 'Vật lý · Lớp 12', 'Vật lý', 'Online', 'Toàn quốc', 'Online toàn quốc', 'T7 – CN · 08:00–10:00', 280000, 'GV', 35],
            ['HM-0127', 'Hóa học · Lớp 11', 'Hóa', 'Hà Nội', 'Hà Đông', 'Hà Đông, Hà Nội', 'T2 – T5 · 19:30–21:00', 230000, 'SV', 35],
            ['HM-0128', 'Ngữ văn · Lớp 8', 'Ngữ văn', 'Hà Nội', 'Thanh Xuân', 'Thanh Xuân, Hà Nội', 'T4 – T6 · 17:30–19:00', 200000, 'GV', 35],
            ['HM-0129', 'Toán · Lớp 5', 'Toán', 'Hà Nội', 'Long Biên', 'Long Biên, Hà Nội', 'T3 – T7 · 18:00–19:30', 180000, 'SV', 35],
            ['HM-0130', 'Tiếng Anh · IELTS', 'Tiếng Anh', 'Online', 'Toàn quốc', 'Online toàn quốc', 'Tối T2–T6 · linh hoạt', 350000, 'GV', 35],
            ['HM-0131', 'Toán · Luyện thi vào 10', 'Toán', 'Hà Nội', 'Hoàng Mai', 'Hoàng Mai, Hà Nội', 'T7 – CN · 14:00–16:00', 270000, 'GV', 35],
        ];

        foreach ($rows as $row) {
            DB::table('tutoring_classes')->insert([
                'code' => $row[0],
                'subject' => $row[1],
                'subject_key' => $row[2],
                'province' => $row[3],
                'ward' => $row[4],
                'address' => $row[5],
                'schedule' => $row[6],
                'fee' => $row[7],
                'tutor_type' => $row[8],
                'commission' => $row[9],
                'zalo_url' => null,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('tutoring_classes');
    }
}
