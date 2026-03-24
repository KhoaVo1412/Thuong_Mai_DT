<?php

namespace App\Http\Controllers;

use App\Models\Brands;
use App\Models\Categories;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class BrandController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth.check');
    }
    public function all_brand(Request $request)
    {
        $category = Categories::where('status', 'Hoạt động')->get();

        $all_brand = Brands::query()
            ->leftjoin('categories', 'categories.id', 'brands.category_id')
            ->select('brands.*', 'categories.name as name_ct');

        if ($request->ajax()) {
            return DataTables::of($all_brand)
                ->addColumn('check', function ($row) {
                    $check = '
                    <td class="task-checkbox"><input class="form-check-input" type="checkbox" id="' . $row->id . '" value="" aria-label=""></td>
                ';
                    return $check;
                })
                ->addColumn('stt', function () {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('category_id', function ($row) {
                    return $row->name_ct;
                })
                ->editColumn('image', function ($row) {
                    $imgUrl = asset($row->image);
                    return '<img src="' . $imgUrl . '" alt="" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">';
                })
                ->editColumn('description', function ($row) {
                    return $row->description;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Ngưng hoạt động';

                    return '<button class="btn btn-sm btn-' . $statusClass . ' toggle-status" data-id="' . $row->id . '">' . $statusText . '</button>';
                })
                ->addColumn('Action', function ($row) {
                    $action = '';
                    $action .= '
                <a href="/edit-brand/' . $row->id . '">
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
                                        Bạn chắc chắn muốn xóa <br>' . $row->name . '
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <a href="/delete-brand/' . $row->id . '">
                                            <button type="button" class="btn btn-primary">Xóa</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                    return $action;
                })->rawColumns(['check', 'image', 'category_id', 'name', 'stt', 'Action', 'status', 'description'])
                ->make(true);
        }
        Session::flash('message', 'Thêm hãng thành công.');

        return view('admin.brand.all_brand', [
            'category' => $category
        ]);
    }


    public function save_brand(Request $request)
    {
        // 1) Validate: unique theo (category_id, name)
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'name')
                    ->where(function ($q) use ($request) {
                        return $q->where('category_id', $request->input('category_id'));
                    }),
            ],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
        ], [
            'name.unique' => 'Tên thương hiệu đã tồn tại trong danh mục này.',
        ]);


        // 2) Upload ảnh (nếu có). Khuyến nghị dùng storage/public
        $imagePath = null;
        if ($request->hasFile('image')) {
            // Lưu vào storage/app/public/brands
            $stored = $request->file('image')->store('brands', 'public'); // trả về "brands/xxxx.jpg"
            $imagePath = 'storage/' . $stored; // đường dẫn public để hiển thị
        }

        // 3) Tạo slug (nếu muốn unique thêm theo (category_id, slug) thì tương tự rule ở trên)
        $slug = Str::slug($validated['name']);

        // 4) Tạo brand
        Brands::create([
            'name'        => trim($validated['name']),
            'category_id' => $validated['category_id'],
            'description' => $validated['description'] ?? null,
            'title' => $validated['title'] ?? null,
            'status'      => 'Hoạt động',
            'image'       => $imagePath,  // có thể là null nếu không upload
            'slug'        => $slug,
        ]);

        Session::flash('message', 'Thêm hãng thành công.');
        return redirect()->back();
    }

    public function save_brand11(Request $request)
    {
        $requestData = $request->all();
        $check_ten = Brands::where('name', $requestData['name'])->first();
        if ($check_ten) {
            Session::put('error', 'Trùng tên hãng.');
            return redirect()->back();
        }

        if ($request->has('image')) {

            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $imageName = time() . '.' . $extension;

            $path = 'images/';
            $file->move($path, $imageName); // Adjust storage path as needed
        }
        $slug = Str::slug($requestData['name']);
        // dd($requestData);
        Brands::create([
            'name' => $requestData['name'],
            'category_id' => $requestData['category_id'],
            'description' => $requestData['description'],
            'status' => 'Hoạt động',
            'image' => $path . $imageName,
            'slug' => $slug,
        ]);
        Session::put('message', 'Thêm hãng thành công.');
        return redirect()->back();
    }
    public function edit_brand($id)
    {
        $category = Categories::where('status', 'Hoạt động')->get();
        $edit_brand = Brands::where('brands.id', $id)
            ->join('categories', 'categories.id', 'brands.category_id')
            ->select('brands.*', 'categories.name as name_ct')
            ->first();
        return view('admin.brand.edit_brand', [
            'edit_brand' => $edit_brand,
            'category' => $category
        ]);
    }
    public function toggleStatus(Request $request)
    {
        $brand = Brands::find($request->id);

        if ($brand) {
            $brand->status = $brand->status == 'Hoạt động' ? 'Ngưng hoạt động' : 'Hoạt động';
            $brand->save();

            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }
    public function update_brand(Request $request, $id)
    {
        $requestData = $request->all();
        $brandRS = Brands::find($id);
        // $duplicate = Brands::where('name', $requestData['name'])->where('id', '!=', $id)->exists();
        // if ($duplicate) {
        //     Session::put('error', 'Trùng tên hãng.');
        //     return redirect()->back()->withInput();
        // }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->move('images', $fileName, 'public');

            if (!$path) {
                Session::put('error', 'Failed to store file.');
                return redirect()->back()->withInput();
            }

            $requestData['image'] = $path;
        } else {
            $requestData['image'] = $brandRS->image_main;
        }
        if ($brandRS) {
            $slug = Str::slug($requestData['name']);
            // dd($brandRS);

            $brandRS->update([
                'name' => $requestData['name'],
                'title' => $requestData['title'],
                'category_id' => $requestData['category_id'],
                'description' => $requestData['description'],
                'image' => $requestData['image'],
                'slug' => $slug,
                'status' => $requestData['status'],
            ]);
            Session::put('message', 'Cập nhật hãng thành công.');
        } else {
            Session::put('error', 'Hãng không tồn tại.');
            return redirect()->back()->withInput();
        }

        return redirect()->route('all-brand'); // Ensure 'all-brands' matches your route name

    }

    public function delete_brand($id)
    {
        Brands::where('id', $id)->delete();
        Session::put('message', 'Xóa hãng thành công.');
        return view('admin.brand.all_brand');
    }
}
