<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomeProgramServiceSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $cateSlug = 'chuong-trinh-gia-su';
        $cate = DB::table('service_category')->where('slug', $cateSlug)->first();

        if (!$cate) {
            $cateId = DB::table('service_category')->insertGetId([
                'name' => 'Chương trình gia sư',
                'slug' => $cateSlug,
                'content' => 'Các chương trình học tại Gia Sư Hà Mi.',
                'description' => 'Tiểu học, khối tự nhiên, tiếng Anh, ngữ văn, luyện thi và gia sư online.',
                'status' => 1,
                'image' => '[]',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } else {
            $cateId = $cate->id;
        }

        $programs = [
            [
                'name' => 'Tiểu học & Tiền tiểu học',
                'description' => 'Chuẩn bị hành trang vào lớp 1, luyện chữ đẹp, toán tư duy và bảo bài hàng ngày cho học sinh Lớp 1–5.',
                'tag' => 'Gia sư chuyên Tiểu học',
                'icon' => 'bi-pencil-square',
            ],
            [
                'name' => 'Toán, Vật lý & Hóa học',
                'description' => 'Lấy lại kiến thức gốc cho học sinh mất căn bản hoặc bồi dưỡng nâng cao khối THCS & THPT.',
                'tag' => 'Gia sư khối Tự nhiên',
                'icon' => 'bi-calculator',
            ],
            [
                'name' => 'Tiếng Anh & Luyện thi IELTS',
                'description' => 'Rèn phát âm, ngữ pháp phổ thông và luyện chứng chỉ IELTS từ 5.5 đến 7.5+.',
                'tag' => '95 gia sư Tiếng Anh',
                'icon' => 'bi-translate',
            ],
            [
                'name' => 'Ngữ văn & Khoa học Xã hội',
                'description' => 'Hướng dẫn tư duy lập dàn ý, kỹ năng đọc hiểu và viết bài nghị luận đạt điểm cao.',
                'tag' => 'Gia sư Ngữ văn',
                'icon' => 'bi-book',
            ],
            [
                'name' => 'Luyện thi vào 10 & Đại học',
                'description' => 'Lộ trình sát cấu trúc đề thi mới nhất, kiểm tra đánh giá định kỳ hàng tuần.',
                'tag' => 'Giáo viên & Thủ khoa ĐH',
                'icon' => 'bi-mortarboard',
            ],
            [
                'name' => 'Gia sư Online 1-1 Toàn quốc',
                'description' => 'Học tương tác qua bảng điện tử và giáo án số, linh hoạt khung giờ và tiết kiệm 30% học phí.',
                'tag' => 'Hỗ trợ kỹ thuật trọn khóa',
                'icon' => 'bi-laptop',
            ],
        ];

        foreach ($programs as $program) {
            $slug = to_slug($program['name']);
            $payload = [
                'name' => $program['name'],
                'slug' => $slug,
                'description' => json_encode([
                    ['lang_code' => 'vi', 'content' => $program['description']],
                ], JSON_UNESCAPED_UNICODE),
                'content' => json_encode([
                    ['lang_code' => 'vi', 'content' => '<p>' . e($program['description']) . '</p>'],
                ], JSON_UNESCAPED_UNICODE),
                'status' => 1,
                'status_home' => 1,
                'home_tag' => $program['tag'],
                'home_icon' => $program['icon'],
                'home_accent' => $program['icon'] === 'bi-laptop' ? 1 : 0,
                'home_link' => '#dang-ky',
                'home_cta' => 'Đăng ký',
                'image' => '',
                'cate_id' => $cateId,
                'cate_slug' => $cateSlug,
                'updated_at' => $now,
            ];

            $existing = DB::table('services')->where('slug', $slug)->first();
            if ($existing) {
                DB::table('services')->where('id', $existing->id)->update($payload);
            } else {
                $payload['created_at'] = $now;
                DB::table('services')->insert($payload);
            }
        }
    }
}
