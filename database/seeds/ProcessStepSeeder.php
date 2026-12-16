<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProcessStepSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('process_steps')->truncate();
        DB::table('process_steps')->insert([
            [
                'title' => 'Khảo sát & tư vấn',
                'description' => 'Khảo sát hiện trạng, tư vấn hệ nhôm kính phù hợp nhà phố, biệt thự và công trình.',
                'image' => '/frontend/images/quytrinh/gui-ma.svg',
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Thiết kế & báo giá',
                'description' => 'Lên phương án, bản vẽ gia công và báo giá rõ ràng theo kích thước thực tế.',
                'image' => '/frontend/images/quytrinh/bao-gia.svg',
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Gia công tại xưởng',
                'description' => 'Sản xuất cửa, vách kính, mặt dựng theo bản vẽ, kiểm soát chất lượng từng công đoạn.',
                'image' => '/frontend/images/quytrinh/giao-hang.svg',
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Thi công & bàn giao',
                'description' => 'Lắp đặt tại công trình đúng kỹ thuật, bàn giao và hỗ trợ bảo hành, bảo trì.',
                'image' => '/frontend/images/quytrinh/ban-giao.svg',
                'sort' => 4,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
