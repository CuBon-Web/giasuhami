<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FounderSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('founders')->truncate();
        DB::table('founders')->insert([
            [
                'name' => 'Nguyễn Văn Hùng',
                'position' => 'Giám đốc',
                'image' => 'https://images.pexels.com/photos/26336874/pexels-photo-26336874.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Trần Thu Hà',
                'position' => 'Trưởng phòng kinh doanh',
                'image' => 'https://images.pexels.com/photos/26425549/pexels-photo-26425549.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Hoàng Đức Long',
                'position' => 'Kỹ sư thiết kế nhôm kính',
                'image' => 'https://images.pexels.com/photos/26524772/pexels-photo-26524772.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Phạm Thị Lan',
                'position' => 'Kinh doanh cửa và mặt dựng',
                'image' => 'https://images.pexels.com/photos/26425564/pexels-photo-26425564.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Đỗ Quang Huy',
                'position' => 'Chỉ huy trưởng thi công',
                'image' => 'https://images.pexels.com/photos/5646547/pexels-photo-5646547.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Ngô Đức Thắng',
                'position' => 'Quản đốc xưởng gia công',
                'image' => 'https://images.pexels.com/photos/25884720/pexels-photo-25884720.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Vũ Mai Chi',
                'position' => 'Chăm sóc khách hàng',
                'image' => 'https://images.pexels.com/photos/26953810/pexels-photo-26953810.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Bùi Anh Dũng',
                'position' => 'Kỹ thuật bảo hành',
                'image' => 'https://images.pexels.com/photos/25884444/pexels-photo-25884444.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop',
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
