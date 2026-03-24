<?php

namespace App\Http\Controllers;

use App\Models\DanhMucTinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class NewCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.check');
    }
    public function all_danhmuc(Request $request)
    {
        $all_danhmuc = DanhMucTinTuc::all();
        // dd($all_danhmuc);
        if ($request->ajax()) {
            return DataTables::of($all_danhmuc)
                ->addColumn('stt', function () {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Ngưng hoạt động';

                    return '<button class="btn btn-sm btn-' . $statusClass . ' toggle-status" data-id="' . $row->id . '">' . $statusText . '</button>';
                })
                ->addColumn('Action', function ($row) {
                    $action = '';
                    $action .= '
                <a href="/edit-danhmuc/' . $row->id . '">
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
                                        <a href="/delete-danhmuc/' . $row->id . '">
                                            <button type="button" class="btn btn-primary">Xóa</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                    return $action;
                })->rawColumns(['name', 'stt', 'Action', 'status'])
                ->make(true);
        }
        return view('admin.category_new.all_newcate');
    }
    public function save_danhmuc(Request $request)
    {
        $requestData = $request->all();
        $check_ten = DanhMucTinTuc::where('name', $requestData['name'])->first();
        if ($check_ten) {
            Session::put('error', 'Trùng tên danh mục.');
            return redirect()->back();
        }
        // dd($requestData);
        DanhMucTinTuc::create([
            'name' => $requestData['name'],
            'status' => 'Hoạt động',
        ]);
        // Set success message
        Session::put('message', 'Thêm danh mục thành công.');
        return redirect()->back();
    }
    public function edit_danhmuc($id)
    {
        $edit_danhmuc = DanhMucTinTuc::where('id', $id)->first();
        return view('admin.category_new.edit_newcate', [
            'edit_danhmuc' => $edit_danhmuc,
        ]);
    }

    public function update_danhmuc(Request $request, $id)
    {
        $requestData = $request->all();
        $danhmucRS = DanhMucTinTuc::find($id);
        $duplicate = DanhMucTinTuc::where('name', $requestData['name'])->where('id', '!=', $id)->exists();
        if ($duplicate) {
            Session::put('error', 'Trùng tên danh mục.');
            return redirect()->back()->withInput();
        }
        if ($danhmucRS) {
            $danhmucRS->update([
                'name' => $requestData['name'],
                'status' => $requestData['status'],
            ]);
            Session::put('message', 'Cập nhật danh mục thành công.');
        } else {
            Session::put('error', 'danh mục không tồn tại.');
            return redirect()->back()->withInput();
        }

        return redirect()->route('all-danhmuc'); // Ensure 'all-DanhMucTinTuc' matches your route name

    }

    public function delete_danhmuc($id)
    {
        DanhMucTinTuc::where('id', $id)->delete();
        Session::put('message', 'Xóa danh mục thành công.');
        return view('admin.category_new.all_newcate');
    }
    public function toggleStatus(Request $request)
    {
        $danhmuc = DanhMucTinTuc::find($request->id);

        if ($danhmuc) {
            // Toggle the status
            $danhmuc->status = $danhmuc->status == 'Hoạt động' ? 'Ngưng hoạt động' : 'Hoạt động';
            $danhmuc->save();

            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }
}
