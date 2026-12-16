<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        DB::table('faqs')->truncate();
        DB::table('faqs')->insert([
            [
                'question' => 'VPS cung cấp những sản phẩm nhôm kính nào?',
                'answer' => '<p>VPS tư vấn, gia công và thi công cửa nhôm kính, cửa kính cường lực, vách kính, mặt dựng nhôm kính, lan can cầu thang kính và mái kính giếng trời theo công trình.</p>',
                'sort' => 1,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Làm sao để nhận báo giá?',
                'answer' => '<p>Gửi kích thước, bản vẽ hoặc ảnh hiện trạng qua form liên hệ, Zalo hoặc hotline. VPS khảo sát khi cần và báo giá rõ ràng theo từng hạng mục.</p>',
                'sort' => 2,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Thời gian gia công và thi công khoảng bao lâu?',
                'answer' => '<p>Tùy quy mô công trình. Cửa, vách nhà phố thường hoàn thiện trong vài ngày đến 1–2 tuần sau khi chốt bản vẽ. Mặt dựng và hạng mục lớn có tiến độ riêng trong báo giá.</p>',
                'sort' => 3,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'VPS dùng hệ nhôm và kính nào?',
                'answer' => '<p>Chúng tôi gia công theo hệ nhôm phổ biến như Xingfa, kính cường lực, kính hộp và kính Low-E tùy nhu cầu cách âm, chống nóng và thẩm mỹ mặt tiền.</p>',
                'sort' => 4,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Có hỗ trợ khảo sát và lắp đặt tận nơi không?',
                'answer' => '<p>Có. VPS khảo sát hiện trạng, gia công tại xưởng và thi công lắp đặt tại công trình, bàn giao đúng kỹ thuật kèm hướng dẫn sử dụng, bảo hành.</p>',
                'sort' => 5,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'question' => 'Chính sách bảo hành như thế nào?',
                'answer' => '<p>Sản phẩm được bảo hành theo hạng mục đã thỏa thuận trên hợp đồng/báo giá. VPS hỗ trợ bảo trì, điều chỉnh sau bàn giao khi khách hàng có nhu cầu.</p>',
                'sort' => 6,
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
