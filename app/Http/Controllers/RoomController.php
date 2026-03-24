<?php

namespace App\Http\Controllers;

use App\Models\Duty;
use App\Models\Farm;
use App\Models\ImportData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class RoomController extends Controller
{
    public function searchRooms(Request $request)
    {
        $query = $request->input('query', '');

        $groupedData = ImportData::where('so_phong', 'LIKE', "%$query%")
            ->orWhere('ho_ten', 'LIKE', "%$query%")
            ->get()
            ->groupBy('so_phong')
            ->map(function ($roomData) {
                return [
                    'total_count' => $roomData->count(),
                    'images' => $roomData->pluck('face_id')->take(3), // Chỉ lấy 3 hình ảnh
                ];
            });

        // Phân trang dữ liệu
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 16; // Số mục trên mỗi trang
        $currentItems = $groupedData->forPage($currentPage, $perPage);
        $paginatedData = new LengthAwarePaginator($currentItems, $groupedData->count(), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);

        return view('admin.rooms.qlphong', [
            'groupedData' => $paginatedData,
        ]);
    }
    public function qlphong(Request $req)
    {
        // Lấy toàn bộ dữ liệu nhóm theo 'so_phong'
        $query = ImportData::select('so_phong', 'face_id', DB::raw('COUNT(*) as so_luong'))
            ->groupBy('so_phong', 'face_id')
            ->orderBy('so_phong')
            ->get();

        // Chuyển đổi dữ liệu thành Collection
        $collection = collect($query);

        // Thay đổi cấu trúc dữ liệu để bao gồm tất cả hình ảnh trong phòng
        $groupedData = $collection->groupBy('so_phong')->map(function ($items) {
            return [
                'total_count' => $items->sum('so_luong'), // Tổng số lượng
                'images' => $items->pluck('face_id') // Tất cả hình ảnh trong phòng
            ];
        });

        // Phân trang dữ liệu
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 16; // Số mục trên mỗi trang
        $currentItems = $groupedData->forPage($currentPage, $perPage);
        $paginatedData = new LengthAwarePaginator($currentItems, $groupedData->count(), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);

        // Hiển thị dữ liệu
        return view('admin.rooms.qlphong', [
            'groupedData' => $paginatedData,
        ]);
    }
    public function details_room(Request $request, $so_phong = null)
    {

        $all_human = ImportData::query()
            ->leftjoin('farm', 'farm.id', '=', 'data_cn.don_vi')
            ->leftjoin('duty', 'duty.id', '=', 'data_cn.chuc_vu')
            ->where('tt_nv', 1)
            ->where('so_phong', $so_phong)
            ->select('data_cn.*', 'farm.farm_name', 'duty.duty_name');
        // Get distinct 'don_vi' values from ImportData
        // Get farms where 'id' is in the list of 'don_vi' values, and pluck 'id' and 'farm_name'
        // dd($loc_farm);
        $duty = Duty::where('duty_status', 'Hoạt động')->get();
        $farm = Farm::where('farm_status', 'Hoạt động')->get();
        //dd( $all_human);
        if ($request->has('nong_truong') && $request->nong_truong != null) {
            $all_human->where('don_vi', $request->nong_truong);
        }
        if ($request->has('hanet') && $request->hanet != null) {
            if ($request->hanet == 1) {
                $all_human->where('status', $request->hanet);
            } else {
                $all_human->where('status', '!=', 1);
            }
        }
        if ($request->ajax()) {
            return DataTables::of($all_human)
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
                ->addColumn('infor', function ($row) {
                    $infor = '';
                    $infor .= '
                <th scope="row">
                    <div class="d-flex align-items-center">
                        <div class="me-2">
                            <span class="avatar avatar-rounded">
                                <img src="' . asset($row->face_id) . '" alt="" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                            </span>
                        </div>
                        <div>
                            <span class="d-blockfw-semibold">' . $row->ma_nhan_vien . '</span>
                            <span class="d-block fs-12 text-muted">' . $row->ho_ten . '</span>
                        </div>
                    </div>
                </th>
                ';
                    return $infor;
                })
                ->editColumn('ho_ten', function ($row) {
                    return $row->ho_ten;
                })
                ->editColumn('chuc_vu', function ($row) {
                    return  $row->duty_name;
                })
                ->filterColumn('chuc_vu', function ($query, $keyword) {
                    $query->whereRaw("duty.duty_name LIKE ?", ["%{$keyword}%"]);
                })
                ->editColumn('macn', function ($row) {
                    return $row->macn;
                })
                ->editColumn('gioi_tinh', function ($row) {
                    if ($row->gioi_tinh == 1) {
                        return 'Nam';
                    } else {
                        return 'Nữ';
                    }
                })
                ->editColumn('ngay_sinh', function ($row) {
                    return $row->ngay_sinh;
                })
                ->editColumn('face_id', function ($row) {
                    $imgUrl = asset($row->face_id);

                    return '<img src="' . $imgUrl . '" alt=""
                        style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">';
                })
                ->addColumn('don_vi', function ($row) {
                    return  $row->farm_name;
                })
                ->filterColumn('don_vi', function ($query, $keyword) {
                    $query->whereRaw("farm.farm_name LIKE ?", ["%{$keyword}%"]);
                })
                ->addColumn('so_phong', function ($row) {
                    return  $row->so_phong;
                })
                ->addColumn('status', function ($row) {
                    if ($row->status == 1) {
                        return '<span class="badge bg-info-transparent">Đã active</span>';
                    } else {
                        return $row->status;
                    }
                })
                ->addColumn('Action', function ($row) {
                    $action = '';
                    if ($row->status != 1) {
                        $action .= '
                        <a href="/active-hanet/' . $row->id . '" class="btn btn-icon btn-wave waves-effect waves-light btn-sm btn-success-light">
                           <i class="bi bi-person-bounding-box"></i>
                        </a>';
                    }
                    $action .= '
                <a href="/edit-human/' . $row->id . '">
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
                                        Bạn chắc chắn muốn xóa <br> ' . $row->ho_ten . '
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <a href="/delete-human/' . $row->id . '">
                                            <button type="button" class="btn btn-primary">Xóa</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                    return $action;
                })->rawColumns(['check', 'infor', 'chuc_vu', 'status', 'ngay_sinh', 'stt', 'Action', 'face_id', 'don_vi', 'ho_ten', 'gioi_tinh', 'so_phong', 'ma_nhan_vien'])
                ->make(true);
        }
        return view('admin.rooms.details_room', [
            'so_phong' => $so_phong,
            'duty' => $duty,
            'farm' => $farm,
        ]);
    }
}
