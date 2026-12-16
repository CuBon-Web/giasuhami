<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WhyChooseSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('why_chooses')->truncate();
        DB::table('why_chooses')->insert([
            [
                'title' => 'Mạng lưới giáo viên & sinh viên',
                'description' => 'ĐH Sư phạm, Bách Khoa, Ngoại ngữ',
                'image' => '',
                'link' => '',
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Xác minh bằng cấp, thẻ sinh viên & CCCD',
                'description' => 'trước khi nhận lớp',
                'image' => '',
                'link' => '',
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Kết nối nhanh trong 30 phút',
                'description' => 'đổi gia sư miễn phí trọn khóa',
                'image' => '',
                'link' => '',
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
