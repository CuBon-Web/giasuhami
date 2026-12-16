<?php

namespace App\Http\Controllers;

class RobotsController extends Controller
{
    public function index()
    {
        $base = rtrim(url('/'), '/');
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /crm',
            'Disallow: /admin',
            'Disallow: /api/',
            'Disallow: /clear-cache',
            'Disallow: /auth/',
            'Disallow: /account/',
            'Disallow: /payos/',
            'Disallow: /quickview/',
            'Disallow: /gio-hang',
            'Disallow: /thanh-toan',
            'Disallow: /dang-nhap',
            'Disallow: /dang-ky',
            'Disallow: /dat-hang-thanh-cong',
            'Disallow: /ket-qua-tim-kiem',
            'Disallow: /filter.html',
            'Disallow: /san-pham/so-sanh-san-pham',
            'Disallow: /tat-ca-san-pham',
            'Disallow: /san-pham-noi-bat',
            'Disallow: /build-pc',
            'Disallow: /khuyen-mai',
            'Disallow: /nhan-bao-gia',
            'Disallow: /dat-ban',
            'Disallow: /price-list',
            'Disallow: /list-project',
            'Disallow: /project-category',
            'Disallow: /project-detail',
            'Disallow: /video-review',
            'Disallow: /cong-nghe',
            'Disallow: /giai-phap',
            'Disallow: /dich-vu',
            'Disallow: /trang-noi-dung',
            'Disallow: /tag/',
            '',
            'Sitemap: ' . $base . '/sitemap.xml',
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
