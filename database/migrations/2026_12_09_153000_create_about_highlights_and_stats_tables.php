<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAboutHighlightsAndStatsTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('about_highlights')) {
            Schema::create('about_highlights', function (Blueprint $table) {
                $table->id();
                $table->string('title')->default('');
                $table->text('description')->nullable();
                $table->unsignedSmallInteger('sort')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });

            DB::table('about_highlights')->insert([
                [
                    'title' => 'Tư vấn thiết kế xây dựng',
                    'description' => 'Khảo sát hiện trạng và đưa ra giải pháp nhôm kính hiện đại, tối ưu, phù hợp với từng công trình.',
                    'sort' => 1,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Sản xuất gia công tại xưởng',
                    'description' => 'Cải tiến công nghệ, kiểm soát chất lượng sản xuất để đảm bảo độ chính xác, thẩm mỹ và độ bền sản phẩm.',
                    'sort' => 2,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Thi công nhôm kính chuyên nghiệp',
                    'description' => 'Đội ngũ kỹ thuật thi công cửa, vách kính, mặt dựng nhôm kính đúng kỹ thuật và đúng tiến độ.',
                    'sort' => 3,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Đồng hành bền vững',
                    'description' => 'Tận tâm trong dịch vụ, đồng hành cùng chủ đầu tư, doanh nghiệp từ thiết kế đến hoàn thiện và bảo trì công trình.',
                    'sort' => 4,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (!Schema::hasTable('about_stats')) {
            Schema::create('about_stats', function (Blueprint $table) {
                $table->id();
                $table->string('value', 50)->default('');
                $table->string('suffix', 20)->nullable();
                $table->string('label')->default('');
                $table->unsignedSmallInteger('sort')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });

            DB::table('about_stats')->insert([
                [
                    'value' => '2010',
                    'suffix' => '',
                    'label' => 'Năm thành lập',
                    'sort' => 1,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'value' => '16',
                    'suffix' => '+',
                    'label' => 'Năm kinh nghiệm',
                    'sort' => 2,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'value' => '4',
                    'suffix' => '',
                    'label' => 'Nhóm sản phẩm',
                    'sort' => 3,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'value' => '2',
                    'suffix' => '',
                    'label' => 'Cơ sở tại Hà Nội',
                    'sort' => 4,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('about_highlights');
        Schema::dropIfExists('about_stats');
    }
}
