<?php

namespace App\Http\Controllers;

use App\Models\Brands;
use App\Models\Categories;
use App\Models\Comments;
use App\Models\MultipleImgs;
use App\Models\ProductAttributes;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth.check');
    }
    public function all_product(Request $request)
    {

        // Start building the query
        $all_product = Products::query()
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
            // ->where('products.status', 'Còn Hàng')
            ->orderBy('products.id', 'DESC')
            ->select('products.*', 'categories.name as name_cate', 'brands.name as name_brand');
        // dd($all_product);
        $list_id_danhmuc = Products::distinct()->pluck('category_id');
        $list_id_hang = Products::distinct()->pluck('brand_id');

        // Get categoriess and duties
        $loc_danhmuc = Categories::whereIn('id', $list_id_danhmuc)->get();
        $loc_hang = Brands::whereIn('id', $list_id_hang)->get();
        $categories = categories::where('status', 'Hoạt động')->get();
        $brands = Brands::where('status', 'Hoạt động')->get();

        // Apply filters based on request parameters
        if ($request->has('ten_danh_muc') && $request->ten_danh_muc != null) {
            $all_product->where('category_id', $request->ten_danh_muc);
        }
        if ($request->has('ten_hang') && $request->ten_hang != null) {
            $all_product->where('brand_id', $request->ten_hang);
        }

        // Handle AJAX request
        if ($request->ajax()) {
            return DataTables::of($all_product)
                ->addColumn('stt', function () {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('slug', function ($row) {
                    return $row->slug;
                })
                ->editColumn('image_main', function ($row) {
                    $imgUrl = asset('public/' . $row->image_main);
                    return '<img src="' . $imgUrl . '" alt="" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">';
                })
                ->editColumn('category_id', function ($row) {
                    return  $row->name_cate;
                })
                ->filterColumn('category_id', function ($query, $keyword) {
                    $query->whereRaw("categories.name LIKE ?", ["%{$keyword}%"]);
                })
                ->editColumn('brand_id', function ($row) {
                    return $row->name_brand;
                })
                ->filterColumn('brand_id', function ($query, $keyword) {
                    $query->whereRaw("brands.name LIKE ?", ["%{$keyword}%"]);
                })
                ->editColumn('price', function ($row) {
                    return $row->price;
                })
                ->editColumn('price_sale', function ($row) {
                    return $row->price_sale;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Còn Hàng' ? 'success' : 'danger';
                    $statusText = $row->status == 'Còn Hàng' ? 'Còn Hàng' : 'Hết Hàng';

                    return '
                    <form method="POST" action="' . route('toggle-product-status') . '" style="display:inline;">
                        ' . csrf_field() . '
                        <input type="hidden" name="id" value="' . $row->id . '">
                        <button type="submit" class="btn btn-sm btn-' . $statusClass . '">' . $statusText . '</button>
                    </form>';
                })
                ->addColumn('Action', function ($row) {
                    $imageUrl = route('multiple_image.product', $row->id);
                    $action = '';

                    $action .= '
                     <a aria-label="anchor" href="' . $imageUrl . '" class="btn btn-icon btn-wave waves-effect waves-light btn-sm btn-success-light">
                            <i class="bi bi-images"></i>
                        </a>
                    <a href="/edit-product/' . $row->id . '">
                        <button class="btn btn-primary-light btn-icon btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                            <i class="fe fe-eye"></i>
                        </button>
                    </a>
                    <button class="btn btn-sm btn-danger btn-wave" type="button" data-bs-toggle="modal"
                        data-bs-target="#exampleModal' . $row->id . '">
                        <i class="ri-delete-bin-5-line"></i>
                    </button>

                    <div class="modal fade" id="exampleModal' . $row->id . '" tabindex="-1"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel1">Xác nhận</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body" style="font-size:14px;text-align:center;">
                                    Bạn chắc chắn muốn xóa <br> ' . $row->name . '
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <a href="/delete-product/' . $row->id . '">
                                        <button type="button" class="btn btn-primary">Xóa</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    ';
                    return $action;
                })->rawColumns(['status', 'stt', 'Action', 'brand_id', 'category_id', 'name', 'slug', 'image_main', 'price_sale', 'price'])
                ->make(true);
        }

        return view('admin.product.all_product', [
            'loc_danhmuc' => $loc_danhmuc,
            'loc_hang' => $loc_hang,
            'brands' => $brands,
            'categories' => $categories,
        ]);
    }
    public function brandsByCategory(Request $request)
    {
        $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $categoryIds = [$request->category_id];
        if ($request->category_id == 1) {
            $categoryIds[] = 10;
        } elseif ($request->category_id == 10) {
            $categoryIds[] = 1;
        }

        $brands = Brands::with('category')
            ->where('status', 'Hoạt động')
            ->whereIn('category_id', $categoryIds)
            ->orderBy('name')
            ->get();

        $formattedBrands = $brands->map(function ($brand) {
            return [
                'id' => $brand->id,
                'name' => $brand->name,
                'category_name' => $brand->category ? $brand->category->name : 'N/A'
            ];
        });

        return response()->json($formattedBrands);
    }
    public function add_product()
    {
        $add_product = Products::query()
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->select('products.*', 'categories.name as name_cate', 'brands.name as name_brand');
        // dd($all_product);
        $categories = categories::where('status', 'Hoạt động')->get();
        $brands = Brands::where('status', 'Hoạt động')->get();
        return view('admin.product.add_product', [
            'add_product' => $add_product,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }
    public function save_product(Request $request)
    {
        try {
            $requestData = $request->all();
            // dd($requestData);
            $check_name = Products::where('name', $requestData['name'])->first();

            if ($check_name) {
                Session::put('error', 'Trùng tên sản phẩm.');
                return redirect()->back();
            }

            // Handle image upload
            if ($request->hasFile('image_main')) {
                $file = $request->file('image_main');
                $extension = $file->getClientOriginalExtension();
                $imageName = time() . '.' . $extension;
                $path = 'products/';
                $file->move(public_path($path), $imageName); // Move to the public path
            }

            $videoPath = null;
            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $videoName = time() . '.' . $video->getClientOriginalExtension();
                $videoPath = 'videos/' . $videoName;
                $video->move(public_path('videos'), $videoName); // Move video to the public path
            }

            $slug = Str::slug($requestData['name']);

            // Create the product record
            $product = Products::create([
                'name' => $requestData['name'],
                'slug' => $slug, // Include the slug
                'category_id' => $requestData['category_id'],
                'model' => $requestData['model'],
                'brand_id' => $requestData['brand_id'],
                'image_main' => $path . $imageName,
                'video' => $videoPath,
                'quantity' => 100,
                'price' => $requestData['price'],
                'price_percent' => $requestData['price_percent'],
                'price_amount' => $requestData['price_amount'],
                'price_sale' => $requestData['price_sale'],
                'description' => $requestData['description'],
                'desc' => $requestData['desc'],
                'status' => 'Còn Hàng',
            ]);

            $imageData = [];
            if ($files = $request->file('images')) {
                foreach ($files as $key => $file) {
                    $fileContent = file_get_contents($file->getRealPath());
                    $hash = hash('sha256', $fileContent);

                    $check_img = MultipleImgs::where('hash', $hash)->first();
                    if ($check_img) {
                        Session::put('error', 'Hình ảnh đã tồn tại, vui lòng thêm ảnh mô tả sau.');
                        return redirect()->back();
                    }

                    $extension = $file->getClientOriginalExtension();
                    $fileName = time() . '-' . $key . '.' . $extension;
                    $path = 'multiple_image/';
                    $file->move(public_path('multiple_image'), $fileName);

                    $imageData[] = [
                        'product_id' => $product->id,
                        'image' => $path . $fileName,
                        'hash' => $hash,
                    ];
                }
            }
            MultipleImgs::insert($imageData);

            $attributes = $requestData['attributes'] ?? []; // Mảng các thuộc tính
            foreach ($attributes as $attribute) {
                if (!empty($attribute['value'])) {
                    ProductAttributes::create([
                        'product_id' => $product->id,
                        'attribute_name' => $attribute['name'],
                        'attribute_value' => $attribute['value'],
                    ]);
                }
            }

            Session::flash('message', 'Thêm sản phẩm thành công.');
        } catch (\Exception $e) {
            Session::flash('error', 'Có lỗi xảy ra trong quá trình thêm sản phẩm: ' . $e->getMessage());
        }

        return redirect()->back();
    }
    public function edit_product($id)
    {

        $edit_product = Products::where('products.id', $id)
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->select('products.*', 'categories.name as name_cate', 'brands.name as name_brand')
            ->first();
        $categories = categories::where('status', 'Hoạt động')->get();
        $brands = Brands::where('status', 'Hoạt động')->get();
        $attributes = ProductAttributes::where('product_id', $id)->get();

        return view('admin.product.edit_product', [
            'edit_product' => $edit_product,
            'categories' => $categories,
            'brands' => $brands,
            'attributes' => $attributes,  // Add attributes to the view
        ]);
    }
    public function update_product(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'brand_id' => 'required|integer',
            'price' => 'required|numeric',
            'price_sale' => 'nullable|numeric',
            'description' => 'nullable|string',
            'desc' => 'nullable|string',
            'status' => 'required|string',
            'image_main' => 'nullable|image|max:2048',
            'attributes' => 'nullable|array',

        ]);

        $productRS = Products::find($id);

        if (!$productRS) {
            Session::put('error', 'Sản phẩm không tồn tại.');
            return redirect()->back();
        }

        $requestData = $request->all();
        $duplicate = Products::where('name', $requestData['name'])->where('id', '!=', $id)->exists();

        if ($duplicate) {
            Session::put('error', 'Trùng tên sản phẩm.');
            return redirect()->back();
        }

        // Begin transaction
        DB::beginTransaction();

        try {
            if ($request->hasFile('image_main')) {
                $file = $request->file('image_main');
                $fileName = time() . '_' . $file->getClientOriginalName();

                // Xóa ảnh cũ nếu tồn tại
                if ($productRS->image_main && file_exists(public_path($productRS->image_main))) {
                    unlink(public_path($productRS->image_main));
                }

                $file->move(public_path('products'), $fileName);
                $requestData['image_main'] = 'products/' . $fileName;
            } else {
                $requestData['image_main'] = $productRS->image_main;
            }


            $videoPath = $productRS->video;
            // dd($videoPath);
            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $videoName = time() . '.' . $video->getClientOriginalExtension();
                $videoPath = 'videos/' . $videoName;
                $video->move(public_path('videos'), $videoName);
            }
            $slug = Str::slug($requestData['name']);

            $productRS->update([
                'name' => $requestData['name'],
                'image_main' => $requestData['image_main'],
                'model' => $requestData['model'],
                'video' => $videoPath,
                'slug' => $slug,
                'category_id' => $requestData['category_id'],
                'brand_id' => $requestData['brand_id'],
                'price' => $requestData['price'],
                'price_sale' => $requestData['price_sale'],
                'price_amount' => $requestData['price_amount'],
                'price_percent' => $requestData['price_percent'],
                'description' => $requestData['description'],
                'desc' => $requestData['desc'],
                'status' => $requestData['status'],
            ]);

            // Update product attributes
            $attributes = $requestData['attributes'] ?? [];
            $existingAttributes = ProductAttributes::where('product_id', $productRS->id)->get();

            foreach ($attributes as $attribute) {
                if (!empty($attribute['value'])) {
                    // Check if the attribute exists
                    $existingAttribute = $existingAttributes->where('attribute_name', $attribute['name'])->first();

                    if ($existingAttribute) {
                        // Update the existing attribute
                        $existingAttribute->update([
                            'attribute_value' => $attribute['value'],
                        ]);
                    } else {
                        // Create a new attribute
                        ProductAttributes::create([
                            'product_id' => $productRS->id,
                            'attribute_name' => $attribute['name'],
                            'attribute_value' => $attribute['value'],
                        ]);
                    }
                }
            }

            // Optionally, delete attributes that were not included in the update
            $attributeNames = array_column($attributes, 'name');
            ProductAttributes::where('product_id', $productRS->id)
                ->whereNotIn('attribute_name', $attributeNames)
                ->delete();
            DB::commit(); // Commit the transaction
            Session::put('message', 'Cập nhật sản phẩm thành công.');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction
            Session::put('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }

        return redirect()->back();
    }

    public function delete_product($id)
    {
        // Tìm bản ghi trước khi xóa nó
        $product = Products::find($id);
        // Kiểm tra xem bản ghi có tồn tại hay không
        if ($product) {

            $product->delete();
            Session::put('message', 'Xóa sản phẩm thành công.');
        } else {
            Session::put('error', 'Sản phẩm không tồn tại.');
        }
        return redirect()->back();
    }
    public function toggleStatus(Request $request)
    {
        $product = Products::find($request->id);

        if ($product) {
            // Toggle the status
            $product->status = $product->status == 'Còn Hàng' ? 'Hết Hàng' : 'Còn Hàng';
            $product->save();

            Session::flash('message', 'Thay đổi trạng thái thành công');
        } else {
            Session::flash('error', 'Thay đổi trạng thái thất bại');
        }

        return redirect()->back();
    }

    public function view_comment(Request $req, $product_id)
    {
        $product = Products::where('status', 'Còn Hàng')
            ->with(['comments' => function ($query) {
                $query->where('status', 'Hoạt Động'); // Lọc bình luận theo trạng thái
            }])
            ->findOrFail($product_id);
        $video = $product->video;
        return view('layout.comment', [
            'product' => $product,
            'video' => $video,
        ]);
    }
    public function save_comment(Request $request, $product_id)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|string',
        ]);

        Comments::create([
            'product_id' => $product_id,
            'user_name' => $request->user_name,
            'content' => $request->content,
            'status' => 'Chưa Duyệt',
        ]);

        Session::flash('message', 'Bạn đã bình luận thành công, Admin sẽ kiểm duyệt nội dung ');
        // Return the view with the product and comments
        return redirect()->back();
    }
    public function showRating()
    {
        $products = Products::all();
        return view('admin.product.all_productex', compact('products'));
    }
}
