<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutHighlightSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $intro = 'Gia Sư Hà Mi là đơn vị kết nối gia sư chất lượng cao, mang đến giải pháp học tập 1-1 dành cho học sinh từ lớp 1 đến luyện thi Đại học. Với mong muốn giúp mỗi học sinh phát huy tối đa năng lực và đạt được kết quả học tập tốt nhất, Gia Sư Hà Mi chú trọng xây dựng đội ngũ giáo viên, sinh viên ưu tú đến từ các trường đại học uy tín như Đại học Sư phạm, Đại học Bách Khoa, Đại học Ngoại ngữ.';
        $approach = 'Chúng tôi hiểu rằng mỗi học sinh đều có năng lực, phương pháp tiếp thu và mục tiêu học tập khác nhau. Vì vậy, Gia Sư Hà Mi luôn đề cao việc kết nối đúng gia sư, đúng nhu cầu và đúng định hướng, giúp học sinh có được lộ trình học tập phù hợp và hiệu quả.';

        DB::table('about_highlights')->truncate();
        DB::table('about_highlights')->insert([
            [
                'title' => 'Kết nối gia sư chất lượng cao',
                'description' => $intro,
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Đúng gia sư, đúng nhu cầu',
                'description' => $approach,
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('page_contents')->where('slug', 'gioi-thieu')->update([
            'title' => 'Kết nối gia sư chất lượng cao',
            'description' => $intro . "\n\n" . $approach,
            'content' => '<p>' . e($intro) . '</p><p>' . e($approach) . '</p>',
            'updated_at' => $now,
        ]);
    }
}
