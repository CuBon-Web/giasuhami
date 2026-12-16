<?php

namespace App\Http\Controllers;

use App\models\blog\Blog;
use App\models\blog\BlogCategory;

class SitemapController extends Controller
{
    public function index()
    {
        $blogLastmod = Blog::max('updated_at');

        $items = [
            [
                'loc' => url('/sitemaps/static.xml'),
                'lastmod' => now()->toAtomString(),
            ],
            [
                'loc' => url('/sitemaps/blog.xml'),
                'lastmod' => $this->toAtomOrNow($blogLastmod),
            ],
        ];

        $xml = view('sitemaps.index', compact('items'))->render();
        return $this->xmlResponse($xml);
    }

    public function staticPages()
    {
        $urls = [
            [
                'loc' => url('/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => route('aboutUs'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('classList'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'loc' => route('allListBlog'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.7',
            ],
            [
                'loc' => route('lienHe'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ],
            [
                'loc' => route('fag'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
        ];

        $blogCateUrls = BlogCategory::where('status', 1)
            ->whereNotNull('slug')
            ->where('slug', '<>', '')
            ->orderBy('id', 'desc')
            ->get(['slug'])
            ->map(function ($cate) {
                return [
                    'loc' => route('listCateBlog', ['slug' => $this->normalizeSlug($cate->slug)]),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            })
            ->all();

        $urls = array_merge($urls, $blogCateUrls);

        $xml = view('sitemaps.urlset', compact('urls'))->render();
        return $this->xmlResponse($xml);
    }

    public function blog()
    {
        $blogs = Blog::where('status', 1)
            ->whereNotNull('slug')
            ->where('slug', '<>', '')
            ->orderBy('updated_at', 'desc')
            ->get(['slug', 'updated_at']);

        $urls = $blogs->map(function ($blog) {
            return [
                'loc' => route('detailBlog', ['slug' => $this->normalizeSlug($blog->slug)]),
                'lastmod' => optional($blog->updated_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        })->values()->all();

        $xml = view('sitemaps.urlset', compact('urls'))->render();
        return $this->xmlResponse($xml);
    }

    public function product()
    {
        return $this->emptyUrlset();
    }

    public function serviceCate()
    {
        return $this->emptyUrlset();
    }

    public function service()
    {
        return $this->emptyUrlset();
    }

    public function projectCate()
    {
        return $this->emptyUrlset();
    }

    public function project()
    {
        return $this->emptyUrlset();
    }

    private function emptyUrlset()
    {
        $urls = [];
        $xml = view('sitemaps.urlset', compact('urls'))->render();
        return $this->xmlResponse($xml);
    }

    private function xmlResponse($xml)
    {
        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function toAtomOrNow($value)
    {
        if (!$value) {
            return now()->toAtomString();
        }
        return date('c', strtotime($value));
    }

    private function normalizeSlug($slug)
    {
        return trim((string) $slug, " \t\n\r\0\x0B/");
    }
}
