<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class CategoryController extends Controller
{
    public function __construct()
    {
        // Apply middleware to all controller methods
        $this->middleware('auth.check');
    }
    public function all_category(Request $request)
    {
        $all_category = Categories::all();
        // dd($all_category);
        if ($request->ajax()) {
            return DataTables::of($all_category)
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
                ->editColumn('slug', function ($row) {
                    return $row->slug;
                })
                ->editColumn('description', function ($row) {
                    return $row->description;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Ngưng hoạt động';

                    return '
                    <form method="POST" action="' . route('toggle-category-status') . '" style="display:inline;">
                        ' . csrf_field() . '
                        <input type="hidden" name="id" value="' . $row->id . '">
                        <button type="submit" class="btn btn-sm btn-' . $statusClass . '">' . $statusText . '</button>
                    </form>';
                })
                ->addColumn('Action', function ($row) {
                    $action = '';
                    $action .= '
                <a href="/edit-category/' . $row->id . '">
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
                                        <a href="/delete-category/' . $row->id . '">
                                            <button type="button" class="btn btn-primary">Xóa</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                    return $action;
                })->rawColumns(['check', 'slug', 'name', 'id', 'stt', 'description', 'Action', 'status'])
                ->make(true);
        }
        return view('admin.category.all_category');
    }
    public function toggleStatus(Request $request)
    {
        $category = Categories::find($request->id);

        if ($category) {
            // Toggle the status
            $category->status = $category->status == 'Hoạt động' ? 'Ngưng hoạt động' : 'Hoạt động';
            $category->save();

            Session::flash('message', 'Thay đổi trạng thái thành công');
        } else {
            Session::flash('error', 'Thay đổi trạng thái thất bại');
        }

        return redirect()->back();
    }

    public function save_category(Request $request)
    {
        $requestData = $request->all();
        $check_ten = Categories::where('name', $requestData['name'])->first();
        if ($check_ten) {
            Session::put('error', 'Trùng tên danh mục.');
            return redirect()->back();
        }
        $slug = Str::slug($request->name);
        $slugCount = Categories::where('slug', $slug)->count();

        if ($slugCount > 0) {
            $slug = $slug . '-' . ($slugCount + 1);
        }
        Categories::create([
            'name' => $requestData['name'],
            'slug' => $slug,
            'description' => $requestData['description'],
            'status' => $requestData['status'],
        ]);
        // Set success message
        Session::put('message', 'Thêm danh mục thành công.');
        return redirect()->back();
    }
    public function edit_category($id)
    {
        $edit_category = Categories::where('id', $id)->first();
        return view('admin.category.edit_category', [
            'edit_category' => $edit_category
        ]);
    }
    public function update_category(Request $request, $id)
    {
        // Check for duplicate 'name'
        $requestData = $request->all();
        $duplicate = Categories::where('name', $requestData['name'])->where('id', '!=', $id)->exists();
        // if ($duplicate) {
        //     Session::put('error', 'Trùng tên danh mục.');
        //     return view('admin.category.all_category');
        // }
        $categoryResource = Categories::find($id);
        if ($categoryResource) {
            // Create an array of attributes to update
            $updateData = [
                'name' => $requestData['name'],
                'description' => $requestData['description'],
                'slug' => Str::slug($requestData['name'])
            ];

            $categoryResource->update($updateData);
            Session::put('message', 'Cập nhật danh mục thành công.');
        } else {
            Session::put('error', 'Danh mục không tồn tại.');
        }
        return redirect('/all-category');
    }
    public function delete_category($id)
    {
        Categories::where('id', $id)->delete();
        Session::put('message', 'Xóa danh mục thành công.');
        return view('admin.category.all_category');
    }
}
