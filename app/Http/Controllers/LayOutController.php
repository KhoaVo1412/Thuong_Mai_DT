<?php

namespace App\Http\Controllers;

use App\Models\Brands;
use App\Models\Categories;
use App\Models\Comments;
use App\Models\DanhMucTinTuc;
use App\Models\ProductAttributes;
use App\Models\Products;
use App\Models\TinTuc;
use Illuminate\Http\Request;

class LayOutController extends Controller
{

    private function getHeaderCategories()
    {
        $headerCate = Categories::with([
            'brands' => function ($q) {
                $q->whereHas('products')
                    ->orderBy('name')
                    ->distinct();
            },
            'brands.products' => function ($q) {
                $q->select('id', 'brand_id', 'name', 'slug');
            }
        ])->where('status', 'Hoạt động')->get();

        foreach ($headerCate as $cate) {
            $relatedIds = $this->getRelatedCategoryIds($cate->slug);
            $cate->load([
                'brands' => function ($q) use ($relatedIds) {
                    $q->whereHas('products', function($pq) use ($relatedIds) {
                        $pq->whereIn('category_id', $relatedIds);
                    })
                    ->orderBy('name')
                    ->distinct();
                },
                'brands.products' => function ($q) use ($relatedIds) {
                    $q->whereIn('category_id', $relatedIds)
                      ->select('id', 'brand_id', 'name', 'slug');
                },
                'products' => function ($q) use ($relatedIds) {
                    $q->whereIn('category_id', $relatedIds)
                      ->with('attributes');
                }
            ]);
        }

        return $headerCate;
    }
 
    public function index()
    {
        $headerCate = $this->getHeaderCategories();

        $homeCategorySlugs = ['may-lanh', 'may-giat', 'may-say', 'may-nuoc-nong'];
        $orderString = "FIELD(slug, '" . implode("','", $homeCategorySlugs) . "')";

        $homeCategories = Categories::whereIn('slug', $homeCategorySlugs)
            ->with(['products' => function ($query) {
                $query->select('id', 'category_id', 'name', 'price', 'price_percent', 'price_sale', 'image_main', 'slug','status')
                    ->orderBy('created_at', 'desc')
                    ->get();
            }])
            ->with(['brands' => function ($query) {
                $query->whereHas('products') // Chỉ lấy hãng có sản phẩm
                    ->distinct()
                    ->get();
            }])
            ->orderByRaw($orderString)
            ->get();

        return view('layout.home', compact('headerCate', 'homeCategories'));
    }
    public function list_cate($slug, Request $request)
    {
        $headerCate = $this->getHeaderCategories();
        $category = Categories::where('slug', $slug)->firstOrFail();
        $relatedIds = $this->getRelatedCategoryIds($slug);

        $brands = Brands::whereHas('products', function ($query) use ($relatedIds) {
            $query->whereIn('category_id', $relatedIds);
        })->get();

        // Khởi tạo query sản phẩm theo danh mục
        $query = Products::whereIn('category_id', $relatedIds);

        // Lọc theo thương hiệu (nếu có: hỗ trợ cả ID và Slug)
        $brandParam = $request->input('brand', null);
        $selectedBrandId = null;
        if ($brandParam) {
            if (is_numeric($brandParam)) {
                $selectedBrandId = $brandParam;
            } else {
                $brandRecord = Brands::where('slug', $brandParam)->first();
                $selectedBrandId = $brandRecord ? $brandRecord->id : null;
            }
        }

        if ($selectedBrandId) {
            $query->where('brand_id', $selectedBrandId);
        }

        // Lọc theo khoảng giá
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        if ($minPrice !== null && $minPrice !== '') {
            $query->where('price_sale', '>=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $query->where('price_sale', '<=', $maxPrice);
        }

        // Sắp xếp
        $sortBy = $request->input('sort_by', 'default');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price_sale', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price_sale', 'desc');
                break;
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                // Sắp xếp mặc định hoặc theo logic hiện tại
                break;
        }

        // Tùy chỉnh các thuộc tính theo slug của danh mục
        $attributeFilter = [];
        if ($slug === 'may-lanh') {
            $attributeFilter = ['Công suất', 'Loại máy', 'Xuất xứ'];
        } elseif ($slug === 'ti-vi') {
            $attributeFilter = ['Inch', 'Kiểu máy', 'Xuất xứ'];
        } elseif ($slug === 'tu-lanh') {
            $attributeFilter = ['Số cánh', 'Kiểu tủ', 'Xuất xứ', 'Tính năng'];
        } elseif ($slug === 'may-giat') {
            $attributeFilter = ['Dung tích', 'Khối lượng giặt', 'Kiểu tủ', 'Xuất xứ', 'Tính năng'];
        } elseif ($slug === 'may-say') {
            $attributeFilter = ['Công nghệ sấy', 'Khối lượng sấy', 'Xuất xứ'];
        } elseif ($slug === 'may-loc-nuoc') {
            $attributeFilter = ['Công nghệ lọc', 'Chức năng', 'Kiểu lắp đặt', 'Xuất xứ'];
        } elseif ($slug === 'tu-dong') {
            $attributeFilter = ['Kiểu tủ', 'Dung tích', 'Số ngăn', 'Loại tủ', 'Dàn lạnh', 'Xuất xứ'];
        } elseif ($slug === 'tu-mat') {
            $attributeFilter = ['Kiểu tủ', 'Dung tích', 'Số ngăn', 'Loại tủ', 'Dàn lạnh', 'Xuất xứ'];
        } 
        // elseif ($slug === 'may-lanh-am-tran') {
        //     $attributeFilter = ['Công suất', 'Loại máy', 'Xuất xứ'];
        // } 
        elseif ($slug === 'loa') {
            $attributeFilter = ['Hệ thống loa', 'Loại loa', 'Công suất loa', 'Xuất xứ'];
        }
        // Lọc theo các thuộc tính nếu có
        $selectedAttributes = $request->input('attribute', []);
        if (is_array($selectedAttributes)) {
            foreach ($selectedAttributes as $key => $value) {
                if (!is_array($value)) {
                    $selectedAttributes[$key] = [$value];
                }
            }
        }

        if (!empty($selectedAttributes)) {
            $query->whereHas('attributes', function ($q) use ($selectedAttributes) {
                foreach ($selectedAttributes as $attributeName => $attributeValues) {
                    $q->where('attribute_name', $attributeName)
                        ->whereIn('attribute_value', $attributeValues);
                }
            });
        }
        // Phân trang sản phẩm
        $products = $query->paginate(20)->appends($request->query());
        if ($request->ajax()) {
            $view = view('layout.product.product_items', compact('products'))->render();

            return response()->json([
                'html' => $view,
                'next_page' => $products->nextPageUrl()
            ]);
        }
        // Lấy các thuộc tính để hiển thị bộ lọc theo danh mục
        $attributes = ProductAttributes::whereHas('products', function ($q) use ($relatedIds) {
            $q->whereIn('category_id', $relatedIds);
        })
            ->whereIn('attribute_name', $attributeFilter)
            ->distinct()
            ->get(['attribute_name', 'attribute_value']);

        // --- START Cassette AC ADDITION ---
        $cassetteProducts = collect();
        if ($slug === 'may-lanh') {
            $cassetteQuery = Products::where('category_id', 10);
            // Apply brand filter to cassette products too if selected
            if ($selectedBrandId) {
                $cassetteQuery->where('brand_id', $selectedBrandId);
            }
            $cassetteProducts = $cassetteQuery->get();
        }
        // --- END Cassette AC ADDITION ---

        // Trả về view với các thông tin cần thiết
        return view('layout.product.product_category', [
            'headerCate' => $headerCate,
            'products' => $products,
            'category' => $category,
            'brands' => $brands,
            'attributes' => $attributes,
            'selectedBrand' => $brandParam, // Pass the original param (id or slug)
            'selectedAttributes' => $selectedAttributes,
            'cassetteProducts' => $cassetteProducts, // Pass it to view
        ]);
    }

    private function getRelatedCategoryIds($slug)
    {
        if ($slug === 'may-lanh') return [1]; // Main list stays category 1
        $category = Categories::where('slug', $slug)->first();
        return $category ? [$category->id] : [];
    }

    private function getRelatedCategorySlugs($slug)
    {
        if ($slug === 'may-lanh') return ['may-lanh'];
        return [$slug];
    }

    public function list_brand_prd($slug, $brandSlug, Request $request)
    {
        $headerCate = $this->getHeaderCategories();
        $category = Categories::where('slug', $slug)->firstOrFail();
        $relatedIds = $this->getRelatedCategoryIds($slug);

        $defaultBrand = Brands::where('slug', $brandSlug)
            ->whereHas('products', function ($q) use ($relatedIds) {
                $q->whereIn('category_id', $relatedIds);
            })
            ->first();

        if (!$defaultBrand) {
            abort(404, 'Brand not found in this category');
        }

        $brandParam = $request->input('brand', null);
        $selectedBrandId = $defaultBrand->id;
        $selectedBrandModel = $defaultBrand;

        if ($brandParam) {
            if (is_numeric($brandParam)) {
                $selectedBrandId = $brandParam;
                $selectedBrandModel = Brands::find($selectedBrandId);
            } else {
                $brandBySlug = Brands::where('slug', $brandParam)->first();
                if ($brandBySlug) {
                    $selectedBrandId = $brandBySlug->id;
                    $selectedBrandModel = $brandBySlug;
                }
            }
        }

        if (!$selectedBrandModel) {
            abort(404, 'Selected brand not found');
        }

        if ($slug === 'may-lanh') {
            $query = Products::where('category_id', 1)
                ->where('brand_id', $selectedBrandId);
        } else {
            $query = Products::whereIn('category_id', $relatedIds)
                ->where('brand_id', $selectedBrandId);
        }

        $brands = Brands::whereHas('products', function ($q) use ($relatedIds) {
            $q->whereIn('category_id', $relatedIds);
        })->get();

        $attributeFilter = $this->getAttributeFilterForCategory($slug);

        $selectedAttributes = $request->input('attribute', []);
        if (is_array($selectedAttributes)) {
            foreach ($selectedAttributes as $key => $value) {
                if (!is_array($value)) {
                    $selectedAttributes[$key] = [$value];
                }
            }
        }

        if (!empty($selectedAttributes)) {
            $query->whereHas('attributes', function ($q) use ($selectedAttributes) {
                foreach ($selectedAttributes as $attributeName => $attributeValues) {
                    $q->where('attribute_name', $attributeName)
                        ->whereIn('attribute_value', $attributeValues);
                }
            });
        }

        // Filter by price range
        if ($request->has('min_price') && $request->input('min_price') !== '') {
            $query->where('price_sale', '>=', $request->input('min_price'));
        }
        if ($request->has('max_price') && $request->input('max_price') !== '') {
            $query->where('price_sale', '<=', $request->input('max_price'));
        }

        // Sort by
        $sortBy = $request->input('sort_by', 'default');
        if ($sortBy == 'price_asc') {
            $query->orderBy('price_sale', 'asc');
        } elseif ($sortBy == 'price_desc') {
            $query->orderBy('price_sale', 'desc');
        } elseif ($sortBy == 'latest') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('id', 'desc'); // Default sorting
        }

        $products = $query->paginate(20)->appends($request->query());

        $cassetteProducts = collect();
        if ($slug === 'may-lanh') {
            $cassetteProducts = Products::where('category_id', 10)
                ->where('brand_id', $selectedBrandId)
                ->get();
        }

        if ($request->ajax()) {
            $view = view('layout.product.product_items', compact('products'))->render();

            return response()->json([
                'html' => $view,
                'next_page' => $products->nextPageUrl()
            ]);
        }

        $attributes = ProductAttributes::whereIn('attribute_name', $attributeFilter)
            ->whereHas('products', function ($q) use ($relatedIds) {
                $q->whereIn('category_id', $relatedIds);
            })
            ->distinct()
            ->get(['attribute_name', 'attribute_value']);

        return view('layout.product.product_category_brand', [
            'headerCate' => $headerCate,
            'products' => $products,
            'category' => $category,
            'brand' => $selectedBrandModel,
            'brands' => $brands,
            'attributes' => $attributes,
            'selectedBrand' => $brandParam ?: $defaultBrand->slug, // Pass slug for UI mapping
            'selectedAttributes' => $selectedAttributes,
            'cassetteProducts' => $cassetteProducts,
        ]);
    }
    public function csbm()
    {

        $headerCate = $this->getHeaderCategories();
        return view('policy.policy_privacy', [
            'headerCate' => $headerCate,
        ]);
    }
    public function csbh()
    {

        $headerCate = $this->getHeaderCategories();
        return view('policy.policy', [
            'headerCate' => $headerCate,
        ]);
    }
    public function csdt()
    {

        $headerCate = $this->getHeaderCategories();
        return view('policy.policy_return', [
            'headerCate' => $headerCate,
        ]);
    }
    public function cstd()
    {

        $headerCate = $this->getHeaderCategories();
        return view('policy.policy_td', [
            'headerCate' => $headerCate,
        ]);
    }
    public function csvc()
    {

        $headerCate = $this->getHeaderCategories();
        return view('policy.policy_shipping', [
            'headerCate' => $headerCate,
        ]);
    }

    private function getAttributeFilterForCategory($slug)
    {
        $attributeFilter = [];

        switch ($slug) {
            case 'may-lanh':
                $attributeFilter = ['Công suất', 'Loại máy', 'Xuất xứ'];
                break;
            case 'ti-vi':
                $attributeFilter = ['Inch', 'Kiểu máy', 'Xuất xứ'];
                break;
            case 'tu-lanh':
                $attributeFilter = ['Số cánh', 'Kiểu tủ', 'Xuất xứ', 'Tính năng'];
                break;
            case 'may-giat':
                $attributeFilter = ['Dung tích', 'Khối lượng giặt', 'Kiểu tủ', 'Xuất xứ', 'Tính năng'];
                break;
            case 'may-say':
                $attributeFilter = ['Công nghệ sấy', 'Khối lượng sấy', 'Xuất xứ'];
                break;
            case 'may-loc-nuoc':
                $attributeFilter = ['Công nghệ lọc', 'Chức năng', 'Kiểu lắp đặt', 'Xuất xứ'];
                break;
            case 'tu-dong':
                $attributeFilter = ['Kiểu tủ', 'Dung tích', 'Số ngăn', 'Loại tủ', 'Dàn lạnh', 'Xuất xứ'];
                break;
            case 'tu-mat':
                $attributeFilter = ['Kiểu tủ', 'Dung tích', 'Số ngăn', 'Loại tủ', 'Dàn lạnh', 'Xuất xứ'];
                break;
            case 'loa':
                $attributeFilter = ['Hệ thống loa', 'Loại loa', 'Công suất loa', 'Xuất xứ'];
                break;
            // case 'may-lanh-am-tran':
            //     $attributeFilter = ['Công suất', 'Loại máy', 'Xuất xứ'];
            //     break;
        }

        return $attributeFilter;
    }
    public function details_product($slug)
    {
        $headerCate = $this->getHeaderCategories();

        $product_dt = Products::with(['images', 'category', 'brands', 'attributes'])
            ->where('slug', $slug)
            ->firstOrFail();

        $comments = $product_dt->comments()
            ->where('status', 'Hoạt động')
            ->paginate(10);

        $video = $product_dt->video;

        $relatedCategoryIds = $this->getRelatedCategoryIds($product_dt->category->slug);

        $relatedProducts = Products::whereIn('category_id', $relatedCategoryIds)
            ->where('brand_id', $product_dt->brand_id)
            ->where('id', '!=', $product_dt->id)
            ->limit(8)
            ->get();

        return view('layout.product.product_details', [
            'headerCate' => $headerCate,
            'product_dt' => $product_dt,
            'video' => $video,
            'comments' => $comments,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function search(Request $request)
    {

        $headerCate = $this->getHeaderCategories();
        $query = trim($request->input('q'));

        $productSearch = Products::with(['category', 'brands'])
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhereHas('category', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('brands', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->paginate(20);

        if ($request->ajax()) {
            return view('layout.product.search_rs', [
                'productSearch' => $productSearch
            ])->render();
        }
        return view('layout.search', [
            'productSearch' => $productSearch,
            'headerCate' => $headerCate,
            'query' => $query,
        ]);
    }
    public function search_mobile(Request $request)
    {

        $headerCate = $this->getHeaderCategories();
        $query = trim($request->input('query_mb'));

        $productSearch = Products::with(['category', 'brands'])
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhereHas('category', function ($query_mb) use ($query) {
                $query_mb->where('name', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('brands', function ($query_mb) use ($query) {
                $query_mb->where('name', 'LIKE', "%{$query}%");
            })
            ->paginate(20);

        if ($request->ajax()) {
            // Return a partial view with the search results
            return view('layout.product.search_rs', [
                'productSearch' => $productSearch
            ])->render();
        }
        return view('layout.search', [
            'productSearch' => $productSearch,
            'headerCate' => $headerCate,
            'query' => $query,
        ]);
    }
    public function save_comment(Request $request, $product_id)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($request->has('image')) {

            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $imageName = time() . '.' . $extension;

            $path = 'comments/';
            $file->move($path, $imageName);
        }

        Comments::create([
            'product_id' => $product_id,
            'user_name' => $request->user_name,
            'user_mail' => $request->user_mail,
            'rating' => $request->rating,
            'content' => $request->content,
            'image' => isset($imageName) ? $path . $imageName : null,
            'status' => 'Chưa Duyệt',  // Default status is pending approval
        ]);

        return redirect()->back()->with('success', 'Bình luận của bạn đang chờ duyệt.');
    }
    public function load_comments($product_id)
    {
        $product = Products::findOrFail($product_id);

        $comments = $product->comments()
            ->where('status', 'Hoạt động')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('layout.comment_list', ['comments' => $comments]);
    }

    public function tin_tuc($danh_muc_tin_tuc_id = null)
    {

        $headerCate = $this->getHeaderCategories();
        $loaitinTuc = DanhMucTinTuc::select('name', 'status', 'id')->get();

        if ($danh_muc_tin_tuc_id) {
            $tinTuc = TinTuc::where('status', 'Hoạt động')
                ->where('danh_muc_tin_tuc_id', $danh_muc_tin_tuc_id)  // Assuming danh_muc_tin_tuc_id exists in TinTuc table
                ->orderByDesc('id')
                ->paginate(15);
        } else {
            $tinTuc = TinTuc::where('status', 'Hoạt động')
                ->orderByDesc('id')
                ->paginate(15);
        }

        return view('layout.new.tin_tuc', [
            'headerCate' => $headerCate,
            'loaitinTuc' => $loaitinTuc,
            'tinTuc' => $tinTuc,
        ]);
    }
    public function chi_tiet_tin_tuc($id)
    {

        $headerCate = $this->getHeaderCategories();
        $loaitinTuc = DanhMucTinTuc::select('name', 'status', 'id')->get();

        $tinTucChiTiet = TinTuc::where('status', 'Hoạt động')->findOrFail($id);

        $relatedArticles = TinTuc::where('status', 'Hoạt động')
            ->where('id', '!=', $id)
            // ->limit()
            ->orderByDesc('id', $id)
            ->get();

        return view('layout.new.tin_tuc_chi_tiet', [
            'headerCate' => $headerCate,
            'loaitinTuc' => $loaitinTuc,
            'tinTucChiTiet' => $tinTucChiTiet,
            'relatedArticles' => $relatedArticles
        ]);
    }
    public function filterProducts(Request $request, $slug)
    {

        $headerCate = $this->getHeaderCategories();
        $category = Categories::where('slug', $slug)->firstOrFail();
        $relatedIds = $this->getRelatedCategoryIds($slug);

        $brands = Brands::whereHas('products', function ($query) use ($relatedIds) {
            $query->whereIn('category_id', $relatedIds);
        })->get();

        $capacity = $request->input('capacity');
        $origin = $request->input('origin');
        $loaimay = $request->input('loaimay');

        $products = Products::whereIn('category_id', $relatedIds);
        $query = Products::whereIn('category_id', $relatedIds);

        $selectedBrand = $request->input('brand', null);

        if ($selectedBrand) {
            $query->where('brand_id', $selectedBrand);
        }

        $attributeFilter = [];
        if ($slug === 'may-lanh') {
            $attributeFilter = ['Công suất', 'Loại máy', 'Xuất xứ'];
        } elseif ($slug === 'tivi') {
            $attributeFilter = ['Inch', 'Kiểu máy', 'Xuất xứ'];
        }
        $selectedAttributes = $request->input('attribute', []);
        if (is_array($selectedAttributes)) {
            foreach ($selectedAttributes as $key => $value) {
                if (!is_array($value)) {
                    $selectedAttributes[$key] = [$value];
                }
            }
        }

        if (!empty($selectedAttributes)) {
            $query->whereHas('attributes', function ($q) use ($selectedAttributes) {
                foreach ($selectedAttributes as $attributeName => $attributeValues) {
                    $q->where('attribute_name', $attributeName)
                        ->whereIn('attribute_value', $attributeValues);
                }
            });
        }
        //may lanh
        if ($capacity) {
            $products->whereHas('attributes', function ($query) use ($capacity) {
                $query->where('attribute_name', 'Công suất')
                    ->where('attribute_value', $capacity);
            });
        }
        if ($origin) {
            $products->whereHas('attributes', function ($query) use ($origin) {
                $query->where('attribute_name', 'Xuất xứ')
                    ->where('attribute_value', $origin);
            });
        }
        if ($loaimay) {
            $products->whereHas('attributes', function ($query) use ($loaimay) {
                $query->where('attribute_name', 'Loại máy')
                    ->where('attribute_value', $loaimay);
            });
        }

        //ti-vi
        $inch = $request->input('inch');
        $Loai_tv = $request->input('Loai_tv');
        $Do_pg = $request->input('Do_pg');
        $Xuatxu_tv = $request->input('Xuatxu_tv');
        if ($inch) {
            $products->whereHas('attributes', function ($query) use ($inch) {
                $query->where('attribute_name', 'Kích cỡ màn hình')
                    ->where('attribute_value', $inch);
            });
        }
        if ($Loai_tv) {
            $products->whereHas('attributes', function ($query) use ($Loai_tv) {
                $query->where('attribute_name', 'Loại Tivi')
                    ->where('attribute_value', $Loai_tv);
            });
        }
        if ($Do_pg) {
            $products->whereHas('attributes', function ($query) use ($Do_pg) {
                $query->where('attribute_name', 'Độ phân giải')
                    ->where('attribute_value', $Do_pg);
            });
        }
        if ($Xuatxu_tv) {
            $products->whereHas('attributes', function ($query) use ($Xuatxu_tv) {
                $query->where('attribute_name', 'Xuất xứ')
                    ->where('attribute_value', $Xuatxu_tv);
            });
        }

        //tu-lanh
        $socanh = $request->input('socanh');
        $kieu_tl = $request->input('kieu_tl');
        $tinhNang = $request->input('tinhNang');
        $Xuatxu_tl = $request->input('Xuatxu_tl');
        if ($kieu_tl) {
            $products->whereHas('attributes', function ($query) use ($kieu_tl) {
                $query->where('attribute_name', 'Kiểu tủ')
                    ->where('attribute_value', $kieu_tl);
            });
        }
        if ($socanh) {
            $products->whereHas('attributes', function ($query) use ($socanh) {
                $query->where('attribute_name', 'Số cánh')
                    ->where('attribute_value', $socanh);
            });
        }
        if ($tinhNang) {
            $products->whereHas('attributes', function ($query) use ($tinhNang) {
                $query->where('attribute_name', 'Tính năng')
                    ->where('attribute_value', $tinhNang);
            });
        }
        if ($Xuatxu_tl) {
            $products->whereHas('attributes', function ($query) use ($Xuatxu_tl) {
                $query->where('attribute_name', 'Xuất xứ')
                    ->where('attribute_value', $Xuatxu_tl);
            });
        }
        //may-giat
        $khoiluong_mg = $request->input('khoiluong_mg');
        $loai_mg = $request->input('loai_mg');
        $tinhnang_mg = $request->input('tinhnang_mg');
        $congnghe_mg = $request->input('congnghe_mg');
        $Xuatxu_mg = $request->input('Xuatxu_mg');
        if ($khoiluong_mg) {
            $products->whereHas('attributes', function ($query) use ($khoiluong_mg) {
                $query->where('attribute_name', 'Khối lượng giặt')
                    ->where('attribute_value', $khoiluong_mg);
            });
        }
        if ($loai_mg) {
            $products->whereHas('attributes', function ($query) use ($loai_mg) {
                $query->where('attribute_name', 'Loại máy')
                    ->where('attribute_value', $loai_mg);
            });
        }
        if ($tinhnang_mg) {
            $products->whereHas('attributes', function ($query) use ($tinhnang_mg) {
                $query->where('attribute_name', 'Tính năng')
                    ->where('attribute_value', $tinhnang_mg);
            });
        }
        if ($congnghe_mg) {
            $products->whereHas('attributes', function ($query) use ($congnghe_mg) {
                $query->where('attribute_name', 'Công nghệ')
                    ->where('attribute_value', $congnghe_mg);
            });
        }
        if ($Xuatxu_mg) {
            $products->whereHas('attributes', function ($query) use ($Xuatxu_mg) {
                $query->where('attribute_name', 'Xuất xứ')
                    ->where('attribute_value', $Xuatxu_mg);
            });
        }
        //may-say
        $khoiluong_ms = $request->input('khoiluong_ms');
        $loai_ms = $request->input('loai_ms');
        $congnghe_ms = $request->input('congnghe_mg');
        $Xuatxu_ms = $request->input('Xuatxu_ms');
        if ($khoiluong_ms) {
            $products->whereHas('attributes', function ($query) use ($khoiluong_ms) {
                $query->where('attribute_name', 'Khối lượng sấy')
                    ->where('attribute_value', $khoiluong_ms);
            });
        }
        if ($loai_ms) {
            $products->whereHas('attributes', function ($query) use ($loai_ms) {
                $query->where('attribute_name', 'Loại máy')
                    ->where('attribute_value', $loai_ms);
            });
        }
        if ($congnghe_ms) {
            $products->whereHas('attributes', function ($query) use ($congnghe_ms) {
                $query->where('attribute_name', 'Công nghệ sấy')
                    ->where('attribute_value', $congnghe_ms);
            });
        }
        if ($Xuatxu_ms) {
            $products->whereHas('attributes', function ($query) use ($Xuatxu_ms) {
                $query->where('attribute_name', 'Xuất xứ')
                    ->where('attribute_value', $Xuatxu_ms);
            });
        }

        //tu-dong
        $kieu_td = $request->input('kieu_td');
        $dungtich_td = $request->input('dungtich_td');
        $loai_td = $request->input('loai_td');
        $danlanh_td = $request->input('danlanh_td');
        $songan_td = $request->input('congnghe_mg');
        $Xuatxu_td = $request->input('Xuatxu_td');
        if ($dungtich_td) {
            $products->whereHas('attributes', function ($query) use ($dungtich_td) {
                $query->where('attribute_name', 'Dung tích')
                    ->where('attribute_value', $dungtich_td);
            });
        }
        if ($kieu_td) {
            $products->whereHas('attributes', function ($query) use ($kieu_td) {
                $query->where('attribute_name', 'Kiểu tủ')
                    ->where('attribute_value', $kieu_td);
            });
        }
        if ($loai_td) {
            $products->whereHas('attributes', function ($query) use ($loai_td) {
                $query->where('attribute_name', 'Loại tủ')
                    ->where('attribute_value', $loai_td);
            });
        }
        if ($danlanh_td) {
            $products->whereHas('attributes', function ($query) use ($danlanh_td) {
                $query->where('attribute_name', 'Dàn lạnh')
                    ->where('attribute_value', $danlanh_td);
            });
        }
        if ($songan_td) {
            $products->whereHas('attributes', function ($query) use ($songan_td) {
                $query->where('attribute_name', 'Số ngăn')
                    ->where('attribute_value', $songan_td);
            });
        }
        if ($Xuatxu_td) {
            $products->whereHas('attributes', function ($query) use ($Xuatxu_td) {
                $query->where('attribute_name', 'Xuất xứ')
                    ->where('attribute_value', $Xuatxu_td);
            });
        }

        //tu-mat
        $kieu_tm = $request->input('kieu_td');
        $dungtich_tm = $request->input('dungtich_td');
        $loai_tm = $request->input('loai_td');
        $danlanh_tm = $request->input('danlanh_td');
        $songan_tm = $request->input('congnghe_mg');
        $Xuatxu_tm = $request->input('Xuatxu_td');
        if ($dungtich_tm) {
            $products->whereHas('attributes', function ($query) use ($dungtich_tm) {
                $query->where('attribute_name', 'Dung tích')
                    ->where('attribute_value', $dungtich_tm);
            });
        }
        if ($kieu_tm) {
            $products->whereHas('attributes', function ($query) use ($kieu_tm) {
                $query->where('attribute_name', 'Kiểu tủ')
                    ->where('attribute_value', $kieu_tm);
            });
        }
        if ($loai_tm) {
            $products->whereHas('attributes', function ($query) use ($loai_tm) {
                $query->where('attribute_name', 'Loại tủ')
                    ->where('attribute_value', $loai_tm);
            });
        }
        if ($danlanh_tm) {
            $products->whereHas('attributes', function ($query) use ($danlanh_tm) {
                $query->where('attribute_name', 'Dàn lạnh')
                    ->where('attribute_value', $danlanh_tm);
            });
        }
        if ($songan_tm) {
            $products->whereHas('attributes', function ($query) use ($songan_tm) {
                $query->where('attribute_name', 'Số ngăn')
                    ->where('attribute_value', $songan_tm);
            });
        }
        if ($Xuatxu_tm) {
            $products->whereHas('attributes', function ($query) use ($Xuatxu_tm) {
                $query->where('attribute_name', 'Xuất xứ')
                    ->where('attribute_value', $Xuatxu_tm);
            });
        }

        //loa
        $hethong_l = $request->input('hethong_l');
        $loai_l = $request->input('loai_l');
        $congsuat_l = $request->input('congsuat_l');
        $Xuatxu_l = $request->input('Xuatxu_l');
        if ($hethong_l) {
            $products->whereHas('attributes', function ($query) use ($hethong_l) {
                $query->where('attribute_name', 'Hệ thống loa')
                    ->where('attribute_value', $hethong_l);
            });
        }
        if ($loai_l) {
            $products->whereHas('attributes', function ($query) use ($loai_l) {
                $query->where('attribute_name', 'Loại loa')
                    ->where('attribute_value', $loai_l);
            });
        }
        if ($congsuat_l) {
            $products->whereHas('attributes', function ($query) use ($congsuat_l) {
                $query->where('attribute_name', 'Công suất loa')
                    ->where('attribute_value', $congsuat_l);
            });
        }
        if ($Xuatxu_l) {
            $products->whereHas('attributes', function ($query) use ($Xuatxu_l) {
                $query->where('attribute_name', 'Xuất xứ')
                    ->where('attribute_value', $Xuatxu_l);
            });
        }
        $products = $products->paginate(20);
        $attributes = ProductAttributes::whereHas('products', function ($q) use ($relatedIds) {
            $q->whereIn('category_id', $relatedIds);
        })
            ->whereIn('attribute_name', $attributeFilter)
            ->distinct()
            ->get(['attribute_name', 'attribute_value']);

        return view('layout.filter', compact(
            'headerCate',
            'category',
            'brands',
            'products',
            'capacity',
            'origin',
            'attributes',
            'selectedBrand',
            'selectedAttributes'
        ));
    }
}
