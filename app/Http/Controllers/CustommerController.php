<?php

namespace App\Http\Controllers;

use App\Models\Custommers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class CustommerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.check');
    }
    public function all_custommer(Request $request)
    {
        $all_custommer = Custommers::select('*')->orderBy('id', 'DESC');
        if ($request->ajax()) {
            return DataTables::of($all_custommer)
                ->addColumn('stt', function () {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('image', function ($row) {
                    $imgUrl = asset($row->image);
                    return '<img src="' . $imgUrl . '" alt="" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">';
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('email', function ($row) {
                    return $row->email;
                })
                ->editColumn('phone', function ($row) {
                    return $row->phone;
                })
                ->editColumn('address', function ($row) {
                    return $row->address;
                })
                ->editColumn('city', function ($row) {
                    return $row->city;
                })
                ->editColumn('is_registered', function ($row) {
                    return $row->is_registered ? 'Đã đăng ký' : 'Vãng Lai';
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Ngưng hoạt động';

                    return '
                    <form method="POST" action="' . route('toggle-custommer-status') . '" style="display:inline;">
                        ' . csrf_field() . '
                        <input type="hidden" name="id" value="' . $row->id . '">
                        <button type="submit" class="btn btn-sm btn-' . $statusClass . '">' . $statusText . '</button>
                    </form>';
                })
                ->addColumn('Action', function ($row) {
                    $action = '';
                    $action .= '
                <a href="/edit-custommer/' . $row->id . '">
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
                                        <a href="/delete-custommer/' . $row->id . '">
                                            <button type="button" class="btn btn-primary">Xóa</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                    return $action;
                })->rawColumns(['image', 'email', 'name', 'stt', 'Action', 'status', 'phone', 'address', 'city', 'is_registered'])
                ->make(true);
        }
        return view('admin.custommer.all_custommer');
    }
    public function toggleStatus(Request $request)
    {
        $custommer = Custommers::find($request->id);

        if ($custommer) {
            // Toggle the status
            $custommer->status = $custommer->status == 'Hoạt động' ? 'Ngưng hoạt động' : 'Hoạt động';
            $custommer->save();

            Session::flash('message', 'Thay đổi trạng thái thành công');
        } else {
            Session::flash('error', 'Thay đổi trạng thái thất bại');
        }

        return redirect()->back();
    }
}
