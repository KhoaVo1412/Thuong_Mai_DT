<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products; // Model cho sản phẩm
use App\Models\Brands;
use App\Models\Categories;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class SitemapController extends Controller
{
    // public function index()
    // {
    //     // Tạo một mảng các đường dẫn trong sitemap
    //     $urls = [];

    //     // Lấy tất cả sản phẩm từ database
    //     $products = Products::all();
    //     foreach ($products as $product) {
    //         $urls[] = [
    //             'loc' => URL::to('/san-pham/' . $product->slug),
    //             'lastmod' => $product->updated_at->tz('UTC')->toAtomString(),
    //             'changefreq' => 'weekly',
    //             'priority' => 0.8,
    //         ];
    //     }

    //     // Lấy tất cả danh mục từ database
    //     $categories = Categories::all();
    //     foreach ($categories as $category) {
    //         $urls[] = [
    //             'loc' => URL::to('/danh-muc/' . $category->slug),
    //             'lastmod' => $category->updated_at->tz('UTC')->toAtomString(),
    //             'changefreq' => 'monthly',
    //             'priority' => 0.7,
    //         ];
    //     }

    //     // Lấy tất cả thương hiệu từ database
    //     $brands = Brands::all();
    //     foreach ($brands as $brand) {
    //         // Giả sử rằng mỗi thương hiệu thuộc về một danh mục và có slug của danh mục
    //         // Đảm bảo có thuộc tính slug cho thương hiệu hoặc cách lấy slug của danh mục liên kết
    //         $urls[] = [
    //             'loc' => URL::to('/danh-muc/' . $brand->category->slug . '/hang/' . $brand->name),
    //             'lastmod' => $brand->updated_at->tz('UTC')->toAtomString(),
    //             'changefreq' => 'monthly',
    //             'priority' => 0.6,
    //         ];
    //     }

    //     // Trả về view với header application/xml
    //     return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    // }
    // app/Http/Controllers/SitemapController.php

    public function index()
    {
        $sitemaps = [
            ['loc' => URL::to('sitemap_product.xml')],
            ['loc' => URL::to('sitemap_category.xml')],
            ['loc' => URL::to('sitemap_brand.xml')],
        ];

        return response()->view('site.sitemap', compact('sitemaps'))
            ->header('Content-Type', 'application/xml');
    }

    public function sitemapProduct()
    {
        // Tạo một mảng các đường dẫn cho tất cả sản phẩm
        $urls = [];

        // Lấy tất cả sản phẩm từ database
        $products = Products::all();

        // Lặp qua từng sản phẩm và thêm vào mảng URLs
        foreach ($products as $product) {
            $urls[] = [
                'loc' => URL::to('/san-pham/' . $product->slug), // Đường dẫn sản phẩm
                'lastmod' => $product->updated_at->tz('UTC')->toAtomString(), // Thời gian cập nhật sản phẩm
                'changefreq' => 'weekly',
                'priority' => 0.8,
            ];
        }

        // Trả về view XML cho sitemap
        return response()->view('site.sitemap_product', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
    public function sitemapCategory()
    {
        $urls = [];
        $categories = Categories::all();

        foreach ($categories as $category) {
            $urls[] = [
                'loc' => URL::to('/danh-muc/' . $category->slug), // Đường dẫn của category
                'lastmod' => $category->updated_at->tz('UTC')->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => 0.8,
            ];
        }

        return response()->view('site.sitemap_category', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
    public function sitemapBrand()
    {
        $urls = [];
        $brands = Brands::all();

        foreach ($brands as $brand) {
            $urls[] = [
                'loc' => URL::to('/danh-muc/' . $brand->category->slug . '/hang/' . $brand->name),
                'lastmod' => $brand->updated_at->tz('UTC')->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => 0.8,
            ];
        }

        return response()->view('site.sitemap_brand', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
