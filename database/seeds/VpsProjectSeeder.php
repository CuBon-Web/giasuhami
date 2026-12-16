<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VpsProjectSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        $images = [
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/cd288e7f-aa8e-46e2-fa2e-fc3936959200/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/0bfc2f25-fcbe-42f9-2e07-e9cce7701100/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/efe311d7-d62c-43c2-41ac-3d45a087a400/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/b4ac4ed2-bc57-4620-9ccf-402f3968c400/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/6a64bd8b-aec6-4a99-1214-787aabd48200/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/b67bff80-1dfd-4485-52c4-0d8610b05200/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/5781d3b2-18c4-4397-d4ac-6e1bbc80e800/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/156366ae-affd-495d-d439-5beb7ee06b00/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/d7f90d6b-e8b7-40b2-1968-cae88f101e00/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/2ff15f14-bde1-4ae7-ac0c-8a4a73671700/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/76239765-bdea-4c64-7122-3e8eeccd7c00/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/5ff63df5-9972-40e0-ff0c-62f9c2623200/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/f61e5523-0ee9-43ed-3b05-76cdfdb23b00/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/037920fd-56ea-4962-6d1d-44728c17e200/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/64d4d4d6-7d3e-41bf-3627-22d3ccf86c00/public',
            'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/3f27f4d1-a9e2-42fa-9747-c6cd43041f00/public',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('projects')->truncate();
        DB::table('project_categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $catalog = [
            [
                'name' => 'Nhà phố & biệt thự',
                'description' => 'Cửa nhôm kính, lan can, mái kính gia công theo nhà ở.',
                'projects' => [
                    [
                        'name' => 'Cửa nhôm Xingfa nhà phố Tân Bình',
                        'location' => 'Quận Tân Bình, TP. Hồ Chí Minh',
                        'scale' => 'Nhà phố 1 trệt 2 lầu',
                        'operate' => '2024',
                        'desc' => 'Thi công bộ cửa đi, cửa sổ nhôm Xingfa hệ 55 cho nhà phố, kính hộp cách âm, phụ kiện đồng bộ.',
                        'content' => '<p>VPS khảo sát hiện trạng, gia công cửa đi 2 cánh và cửa sổ mở hất theo kích thước thực tế. Khung nhôm Xingfa, kính hộp, gioăng EPDM, thi công đúng kỹ thuật và bàn giao đúng tiến độ.</p>',
                    ],
                    [
                        'name' => 'Lan can kính biệt thự Thủ Đức',
                        'location' => 'TP. Thủ Đức, TP. Hồ Chí Minh',
                        'scale' => 'Biệt thự 3 tầng',
                        'operate' => '2025',
                        'desc' => 'Lan can kính cường lực trụ inox cho ban công và cầu thang, tối ưu lấy sáng, an toàn sử dụng.',
                        'content' => '<p>Hệ lan can kính 10–12mm, trụ inox 304, kẹp kính đồng bộ. VPS gia công tại xưởng và lắp đặt tại công trình, đảm bảo độ cứng vững và thẩm mỹ mặt tiền biệt thự.</p>',
                    ],
                ],
            ],
            [
                'name' => 'Văn phòng',
                'description' => 'Vách kính, cửa kính cường lực cho không gian làm việc.',
                'projects' => [
                    [
                        'name' => 'Vách kính văn phòng quận 7',
                        'location' => 'Quận 7, TP. Hồ Chí Minh',
                        'scale' => 'Sàn văn phòng 400m²',
                        'operate' => '2024',
                        'desc' => 'Vách kính nhôm ngăn phòng họp, phòng làm việc, kết hợp cửa kính thủy lực.',
                        'content' => '<p>VPS thiết kế layout vách kính 10mm, nẹp nhôm, cửa kính bản lề sàn cho các phòng họp. Thi công gọn, hạn chế ảnh hưởng hoạt động văn phòng.</p>',
                    ],
                    [
                        'name' => 'Cửa kính cường lực tòa nhà',
                        'location' => 'Quận Hai Bà Trưng, Hà Nội',
                        'scale' => 'Sảnh tòa nhà 8 tầng',
                        'operate' => '2025',
                        'desc' => 'Cửa kính cường lực 12mm thủy lực cho sảnh chính, phụ kiện bản lề sàn chịu tải.',
                        'content' => '<p>Cửa đi 2 cánh kính cường lực 12mm, bản lề sàn, kẹp kính inox. Đội ngũ VPS lắp đặt, căn chỉnh lực đóng mở và bàn giao vận hành.</p>',
                    ],
                ],
            ],
            [
                'name' => 'Thương mại',
                'description' => 'Mặt tiền shop, showroom, cửa kính lùa cho không gian kinh doanh.',
                'projects' => [
                    [
                        'name' => 'Vách kính mặt tiền shop',
                        'location' => 'Quận 3, TP. Hồ Chí Minh',
                        'scale' => 'Mặt tiền 8m',
                        'operate' => '2024',
                        'desc' => 'Vách kính mặt tiền shop house, tối ưu trưng bày và lấy sáng tự nhiên.',
                        'content' => '<p>Hệ vách kính khung nhôm, kính an toàn, cửa lùa ray treo. VPS gia công theo mặt tiền thực tế, thi công nhanh, thẩm mỹ đồng bộ với biển hiệu.</p>',
                    ],
                    [
                        'name' => 'Cửa kính lùa showroom',
                        'location' => 'Quận Cầu Giấy, Hà Nội',
                        'scale' => 'Showroom 2 tầng',
                        'operate' => '2025',
                        'desc' => 'Cửa kính lùa ray treo cho showroom, mở rộng không gian trưng bày.',
                        'content' => '<p>Cửa lùa kính cường lực ray treo, bánh xe êm, khóa chốt an toàn. VPS khảo sát tải trần, gia công ray và lắp đặt hoàn thiện.</p>',
                    ],
                ],
            ],
            [
                'name' => 'Mặt dựng & mái kính',
                'description' => 'Mặt dựng Stick, kính Low-E và mái kính giếng trời.',
                'projects' => [
                    [
                        'name' => 'Mặt dựng nhôm kính Stick',
                        'location' => 'Quận Đống Đa, Hà Nội',
                        'scale' => 'Mặt dựng 5 tầng',
                        'operate' => '2025',
                        'desc' => 'Mặt dựng nhôm kính hệ Stick, kính Low-E, chống nóng và lấy sáng cho tòa nhà.',
                        'content' => '<p>VPS tư vấn hệ Stick, gia công thanh nhôm, lắp kính Low-E, keo kết cấu. Thi công theo bản vẽ, kiểm soát độ phẳng và chống thấm mặt dựng.</p>',
                    ],
                    [
                        'name' => 'Mái kính giếng trời nhà phố',
                        'location' => 'Quận Gò Vấp, TP. Hồ Chí Minh',
                        'scale' => 'Giếng trời 12m²',
                        'operate' => '2024',
                        'desc' => 'Mái kính giếng trời khung nhôm, kính an toàn, thoát nước và chống dột.',
                        'content' => '<p>Khung nhôm, kính cường lực, gioăng EPDM, máng thoát nước. VPS gia công tại xưởng, lắp đặt tại công trình và bàn giao chống thấm.</p>',
                    ],
                ],
            ],
        ];

        $cateIds = [];
        foreach ($catalog as $i => $cate) {
            $cateId = DB::table('project_categories')->insertGetId([
                'name' => $cate['name'],
                'slug' => to_slug($cate['name']),
                'description' => $cate['description'],
                'content' => '',
                'image' => json_encode([$images[$i % count($images)]]),
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $cateIds[$cate['name']] = $cateId;
        }

        $offset = 0;
        foreach ($catalog as $cate) {
            foreach ($cate['projects'] as $project) {
                $gallery = [
                    $images[$offset % count($images)],
                    $images[($offset + 1) % count($images)],
                    $images[($offset + 2) % count($images)],
                ];
                $offset += 2;

                DB::table('projects')->insert([
                    'project_cate_id' => $cateIds[$cate['name']],
                    'name' => $project['name'],
                    'cate_id' => null,
                    'slug' => to_slug($project['name']),
                    'description' => json_encode([
                        ['lang_code' => 'vi', 'content' => $project['desc']],
                    ], JSON_UNESCAPED_UNICODE),
                    'content' => json_encode([
                        ['lang_code' => 'vi', 'content' => $project['content']],
                    ], JSON_UNESCAPED_UNICODE),
                    'location' => $project['location'],
                    'scale' => $project['scale'],
                    'operate' => $project['operate'],
                    'images' => json_encode($gallery),
                    'status' => 1,
                    'show_home' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
