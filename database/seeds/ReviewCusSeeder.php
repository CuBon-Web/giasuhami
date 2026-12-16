<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewCusSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $json = JSON_UNESCAPED_UNICODE;

        $reviews = [
            [
                'name' => 'Nguyễn Minh Khang',
                'position' => 'Toán · Lớp 11 • Cầu Giấy',
                'content' => 'Trước em mất gốc hình học không gian, lên lớp toán bị dưới. Từ khi có anh gia sư Bách Khoa do Hà Mi giới thiệu kèm 1-1, em hiểu bản chất bài tập hơn và thi giữa kỳ đạt 8.8 điểm.',
                'avatar' => 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Trần Khánh Chi',
                'position' => 'Tiếng Anh · Lớp 9 • Đống Đa',
                'content' => 'Cô dạy rất dễ hiểu và kiên nhẫn, chỗ nào em chưa nhớ cô giảng lại ngay chứ không áp lực như học thêm đông người. Tiếng Anh của em lên 9.0 và tự tin hẳn cho kỳ thi vào 10.',
                'avatar' => 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Lê Gia Bảo',
                'position' => 'Vật lý Online · Lớp 12 • Đống Đa',
                'content' => 'Em học Online 1-1 môn Vật lý với thầy, lịch học linh hoạt nên không bị mệt vì di chuyển. Thầy cho luyện đề sát cấu trúc mới nên điểm thi thử tăng đều lên 8.75 mỗi tuần.',
                'avatar' => 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
            [
                'name' => 'Phạm Thảo Vy',
                'position' => 'Toán · Lớp 7 • Hà Đông',
                'content' => 'Chị gia sư rất tâm lý, hướng dẫn em cách tự tóm tắt công thức và làm bài cẩn thận hơn. Bố mẹ em khen dạo này em tự giác ngồi vào bàn học hơn hẳn trước đây.',
                'avatar' => 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
            ],
        ];

        DB::table('reviewcus')->truncate();

        foreach ($reviews as $review) {
            DB::table('reviewcus')->insert([
                'name' => json_encode([['lang_code' => 'vi', 'content' => $review['name']]], $json),
                'position' => json_encode([['lang_code' => 'vi', 'content' => $review['position']]], $json),
                'content' => json_encode([['lang_code' => 'vi', 'content' => $review['content']]], $json),
                'status' => 1,
                'avatar' => $review['avatar'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
