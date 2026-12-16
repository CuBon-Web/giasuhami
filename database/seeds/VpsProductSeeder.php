<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\models\product\Category;
use App\models\product\TypeProduct;
use App\models\product\Product;

class VpsProductSeeder extends Seeder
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
        DB::table('variant_sku_value')->truncate();
        DB::table('products')->truncate();
        DB::table('product_type_two')->truncate();
        DB::table('product_type')->truncate();
        DB::table('product_category')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $catalog = [
            [
                'name' => 'Cửa nhôm kính',
                'content' => 'Cửa đi, cửa sổ và cửa lùa nhôm kính gia công theo hệ, phù hợp nhà ở và công trình.',
                'types' => [
                    'Cửa đi nhôm kính',
                    'Cửa sổ nhôm kính',
                    'Cửa lùa nhôm kính',
                ],
                'products' => [
                    [
                        'name' => 'Cửa đi mở quay hệ 55',
                        'type' => 'Cửa đi nhôm kính',
                        'desc' => 'Cửa đi 1 cánh mở quay, khung nhôm hệ 55, kính hộp cách âm, phù hợp nhà phố và biệt thự.',
                        'thickness' => '1.4mm',
                        'home' => 1,
                    ],
                    [
                        'name' => 'Cửa đi 2 cánh Xingfa',
                        'type' => 'Cửa đi nhôm kính',
                        'desc' => 'Cửa đi 2 cánh nhôm Xingfa, gioăng EPDM, phụ kiện đồng bộ, thi công theo kích thước công trình.',
                        'thickness' => '1.8mm',
                        'home' => 1,
                    ],
                    [
                        'name' => 'Cửa sổ mở hất hệ 55',
                        'type' => 'Cửa sổ nhôm kính',
                        'desc' => 'Cửa sổ mở hất nhôm kính, thoát nước tốt, lấy sáng và thông gió cho phòng ngủ, phòng bếp.',
                        'thickness' => '1.4mm',
                        'home' => 0,
                    ],
                    [
                        'name' => 'Cửa lùa 2 cánh hệ 93',
                        'type' => 'Cửa lùa nhôm kính',
                        'desc' => 'Cửa lùa nhôm hệ 93, ray trượt êm, tiết kiệm không gian cho ban công và phòng khách.',
                        'thickness' => '2.0mm',
                        'home' => 1,
                    ],
                ],
            ],
            [
                'name' => 'Cửa kính cường lực',
                'content' => 'Cửa kính temper thủy lực, bản lề sàn và cửa lùa ray treo cho showroom, văn phòng, nhà ở.',
                'types' => [
                    'Cửa kính thủy lực',
                    'Cửa kính bản lề sàn',
                    'Cửa kính lùa',
                ],
                'products' => [
                    [
                        'name' => 'Cửa kính cường lực 12mm thủy lực',
                        'type' => 'Cửa kính thủy lực',
                        'desc' => 'Cửa kính temper 12mm, bản lề thủy lực, kẹp inox 304, phù hợp sảnh và cửa chính.',
                        'thickness' => '12mm',
                        'home' => 1,
                    ],
                    [
                        'name' => 'Cửa kính bản lề sàn 10mm',
                        'type' => 'Cửa kính bản lề sàn',
                        'desc' => 'Cửa kính cường lực 10mm, bản lề sàn chịu lực, thi công shop, nhà hàng, văn phòng.',
                        'thickness' => '10mm',
                        'home' => 0,
                    ],
                    [
                        'name' => 'Cửa kính lùa ray treo',
                        'type' => 'Cửa kính lùa',
                        'desc' => 'Cửa kính lùa ray treo inox, vận hành êm, tối ưu không gian lối đi hẹp.',
                        'thickness' => '10mm',
                        'home' => 1,
                    ],
                ],
            ],
            [
                'name' => 'Vách kính nhôm',
                'content' => 'Vách ngăn kính văn phòng, vách nhôm kính mặt tiền và vách kính trang trí theo thiết kế.',
                'types' => [
                    'Vách kính văn phòng',
                    'Vách kính mặt tiền',
                    'Vách nhôm kính ngăn phòng',
                ],
                'products' => [
                    [
                        'name' => 'Vách kính văn phòng 10mm',
                        'type' => 'Vách kính văn phòng',
                        'desc' => 'Vách kính cường lực khung nhôm, kính mờ hoặc trong, tạo không gian làm việc hiện đại.',
                        'thickness' => '10mm',
                        'home' => 1,
                    ],
                    [
                        'name' => 'Vách nhôm kính ngăn phòng',
                        'type' => 'Vách nhôm kính ngăn phòng',
                        'desc' => 'Vách ngăn nhôm kính tháo lắp, cách âm cơ bản, phù hợp văn phòng cho thuê và nhà ở.',
                        'thickness' => '8mm',
                        'home' => 0,
                    ],
                    [
                        'name' => 'Vách kính mặt tiền shop',
                        'type' => 'Vách kính mặt tiền',
                        'desc' => 'Vách kính mặt tiền khung nhôm, lấy sáng tối đa, thi công showroom và cửa hàng.',
                        'thickness' => '10mm',
                        'home' => 1,
                    ],
                ],
            ],
            [
                'name' => 'Mặt dựng nhôm kính',
                'content' => 'Mặt dựng stick, semi-unitized và kính Low-E cho tòa nhà, showroom và công trình cao tầng.',
                'types' => [
                    'Mặt dựng Stick',
                    'Mặt dựng Semi-unitized',
                    'Mặt dựng kính Low-E',
                ],
                'products' => [
                    [
                        'name' => 'Mặt dựng nhôm kính Stick',
                        'type' => 'Mặt dựng Stick',
                        'desc' => 'Hệ mặt dựng stick gia công tại xưởng, thi công theo bản vẽ, kiểm soát kín khít và thoát nước.',
                        'thickness' => '2.0mm',
                        'home' => 1,
                    ],
                    [
                        'name' => 'Mặt dựng Semi-unitized',
                        'type' => 'Mặt dựng Semi-unitized',
                        'desc' => 'Mặt dựng bán unitized, lắp đặt nhanh, phù hợp tòa nhà văn phòng và trung tâm thương mại.',
                        'thickness' => '2.5mm',
                        'home' => 0,
                    ],
                    [
                        'name' => 'Mặt dựng kính Low-E',
                        'type' => 'Mặt dựng kính Low-E',
                        'desc' => 'Mặt dựng kính Low-E cách nhiệt, giảm hấp thụ nhiệt, tối ưu công trình xanh.',
                        'thickness' => '12mm',
                        'home' => 1,
                    ],
                ],
            ],
            [
                'name' => 'Lan can & cầu thang kính',
                'content' => 'Lan can kính cường lực, trụ inox và cầu thang kính an toàn cho nhà ở, khách sạn, biệt thự.',
                'types' => [
                    'Lan can kính trụ inox',
                    'Lan can kính không trụ',
                    'Cầu thang kính',
                ],
                'products' => [
                    [
                        'name' => 'Lan can kính cường lực trụ inox',
                        'type' => 'Lan can kính trụ inox',
                        'desc' => 'Lan can kính 10–12mm, trụ inox 304, tay vịn inox hoặc gỗ, thi công ban công và cầu thang.',
                        'thickness' => '12mm',
                        'home' => 1,
                    ],
                    [
                        'name' => 'Lan can kính không trụ',
                        'type' => 'Lan can kính không trụ',
                        'desc' => 'Lan can kính kẹp spigot, tầm nhìn thoáng, phù hợp biệt thự và hồ bơi.',
                        'thickness' => '12mm',
                        'home' => 0,
                    ],
                    [
                        'name' => 'Cầu thang kính cường lực',
                        'type' => 'Cầu thang kính',
                        'desc' => 'Cầu thang kính temper kết hợp inox hoặc gỗ, gia công theo thiết kế kiến trúc.',
                        'thickness' => '12mm',
                        'home' => 0,
                    ],
                ],
            ],
            [
                'name' => 'Mái kính giếng trời',
                'content' => 'Mái kính giếng trời, mái sảnh và cabin phòng tắm kính gia công theo kích thước thực tế.',
                'types' => [
                    'Mái kính giếng trời',
                    'Mái sảnh kính',
                    'Cabin phòng tắm kính',
                ],
                'products' => [
                    [
                        'name' => 'Mái kính giếng trời',
                        'type' => 'Mái kính giếng trời',
                        'desc' => 'Mái kính khung nhôm, kính an toàn, thoát nước và chống thấm cho giếng trời nhà phố.',
                        'thickness' => '8mm',
                        'home' => 1,
                    ],
                    [
                        'name' => 'Mái sảnh kính cường lực',
                        'type' => 'Mái sảnh kính',
                        'desc' => 'Mái sảnh kính khung inox hoặc nhôm, lấy sáng lối vào công trình và nhà hàng.',
                        'thickness' => '10mm',
                        'home' => 0,
                    ],
                    [
                        'name' => 'Mái kính khung nhôm',
                        'type' => 'Mái kính giếng trời',
                        'desc' => 'Mái kính nhôm hệ, kính cường lực hoặc kính hộp, thi công sân thượng và hành lang.',
                        'thickness' => '8mm',
                        'home' => 0,
                    ],
                    [
                        'name' => 'Cabin phòng tắm kính 90 độ',
                        'type' => 'Cabin phòng tắm kính',
                        'desc' => 'Cabin kính cường lực 8–10mm, bản lề thép mạ, gioăng chống nước, cắt theo kích thước phòng.',
                        'thickness' => '8mm',
                        'home' => 0,
                    ],
                ],
            ],
        ];

        $imgIndex = 0;
        $skuIndex = 1;

        foreach ($catalog as $sort => $cateData) {
            $cate = new Category();
            $cate->quiz_id = 0;
            $cate->language = 0;
            $cate->name = $this->lang($cateData['name']);
            $cate->slug = to_slug($cateData['name']);
            $cate->content = $cateData['content'];
            $cate->status = 1;
            $cate->sort = $sort + 1;
            $cate->avatar = $images[$sort % count($images)];
            $cate->imagehome = json_encode([$images[($sort + 3) % count($images)]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $cate->created_at = $now;
            $cate->updated_at = $now;
            $cate->save();

            $typesByName = [];
            foreach ($cateData['types'] as $typeName) {
                $type = new TypeProduct();
                $type->quiz_id = 0;
                $type->language = 0;
                $type->name = $this->lang($typeName);
                $type->slug = to_slug($typeName);
                $type->content = $typeName;
                $type->cate_id = $cate->id;
                $type->cate_slug = $cate->slug;
                $type->avatar = $cate->avatar;
                $type->status = 1;
                $type->created_at = $now;
                $type->updated_at = $now;
                $type->save();
                $typesByName[$typeName] = $type;
            }
            $fallbackType = reset($typesByName);

            foreach ($cateData['products'] as $item) {
                $type = $typesByName[$item['type'] ?? ''] ?? $fallbackType;
                $img1 = $images[$imgIndex % count($images)];
                $img2 = $images[($imgIndex + 1) % count($images)];
                $imgIndex += 2;

                $product = new Product();
                $product->sku = 'VPS-' . str_pad((string) $skuIndex, 3, '0', STR_PAD_LEFT);
                $product->name = $item['name'];
                $product->seo_title = $item['name'] . ' | VPS Nhôm kính';
                $product->slug = to_slug($item['name']);
                $product->meta_description = $item['desc'];
                $product->focus_keyword = $item['name'];
                $product->price = 0;
                $product->discount = 0;
                $product->images = json_encode([$img1, $img2], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                $product->description = $this->lang($item['desc']);
                $product->content = $this->lang(
                    '<p>' . e($item['desc']) . '</p><p>Sản phẩm được Công ty TNHH Công nghệ và Sản xuất VPS tư vấn, gia công và thi công theo bản vẽ, phù hợp từng công trình.</p>'
                );
                $product->category = $cate->id;
                $product->cate_slug = $cate->slug;
                $product->type_cate = $type->id;
                $product->type_slug = $type->slug;
                $product->type_two = null;
                $product->type_two_slug = '';
                $product->origin = 'Việt Nam';
                $product->thickness = $item['thickness'];
                $product->status_variant = 0;
                $product->status = 1;
                $product->qty = 50;
                $product->discountStatus = 0;
                $product->home_status = $item['home'] ? 1 : 0;
                $product->tags = json_encode(['nhôm kính', 'VPS'], JSON_UNESCAPED_UNICODE);
                $product->size = json_encode([]);
                $product->variant = json_encode([]);
                $product->preserve = json_encode([]);
                $product->created_at = $now;
                $product->updated_at = $now;
                $product->save();
                $skuIndex++;
            }
        }
    }

    private function lang($text)
    {
        return json_encode([
            ['lang_code' => 'vi', 'content' => $text],
        ], JSON_UNESCAPED_UNICODE);
    }
}
