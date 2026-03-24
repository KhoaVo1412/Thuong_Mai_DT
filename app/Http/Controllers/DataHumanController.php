<?php

namespace App\Http\Controllers;

use App\Imports\ImportDataImport;
use App\Models\Duty;
use App\Models\Farm;
use App\Models\ImportData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Log;
use CURLFile;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class DataHumanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.check');
    }
    public function all_data_human(Request $request)
    {
        // Get the current logged-in user
        $user = auth()->user();

        // Start building the query
        $all_human = ImportData::query()
            ->leftJoin('farm', 'farm.id', '=', 'data_cn.don_vi')
            ->leftJoin('duty', 'duty.id', '=', 'data_cn.chuc_vu')
            ->select('data_cn.*', 'farm.farm_name', 'duty.duty_name');
        // dd($all_human);
        // Get distinct 'don_vi' values and duties from ImportData
        $list_id_farm = ImportData::distinct()->pluck('don_vi');
        $list_id_duty = ImportData::distinct()->pluck('chuc_vu');

        // Get farms and duties
        $loc_farm = Farm::whereIn('id', $list_id_farm)->get();
        $loc_duty = Duty::whereIn('id', $list_id_duty)->get();
        $duty = Duty::where('duty_status', 'Hoạt động')->get();
        $farm = Farm::where('farm_status', 'Hoạt động')->get();

        // Apply filters based on request parameters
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

        // Handle AJAX request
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
                            <span class="d-block fw-semibold">' . $row->ma_nhan_vien . '</span>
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
                    return $row->gioi_tinh == 1 ? 'Nam' : 'Nữ';
                })
                ->editColumn('ngay_sinh', function ($row) {
                    return $row->ngay_sinh;
                })
                ->editColumn('face_id', function ($row) {
                    $imgUrl = asset('storage/' . $row->face_id);
                    return '<img src="' . $imgUrl . '" alt="" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">';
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
                    return $row->status == 1 ? '<span class="badge bg-info-transparent">Đã active</span>' : $row->status;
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

        return view('admin.human_resources.all_data_cn', [
            'loc_farm' => $loc_farm,
            'loc_duty' => $loc_duty,
            'duty' => $duty,
            'farm' => $farm,
        ]);
    }

    public function  all_data_human1(Request $request)
    {
        // $nt3 = ImportData::where('don_vi', 9)->whereBetween('id',[537,540])->get();
        // dd($nt3);
        // foreach ($nt3 as $val) {
        //     $val->delete();
        // }
        // $nt2 = ImportData::where('don_vi', 2)
        //     ->whereNull('ngay_sinh') // Sử dụng whereNull để kiểm tra null
        //     ->get();
        // foreach ($nt2 as $val) {
        //     ImportData::where('macn', $val->macn) // Sử dụng $val->macn để lấy giá trị cụ thể của trường 'macn'
        //         ->update(['ngay_sinh' => '2024/02/29']);
        // }
        // $user = Auth::user();

        // $all_data = ImportData::where('don_vi', 9)->get();
        // foreach ($all_data as $val) {
        //     $img = 'nmcb/' . $val->macn . '.jpg';
        //     $val->face_id =  $img;
        //     $val->save();
        // }
        // // dd($all_data);
        // foreach ($all_data as $val) {
        //     $img = 'nt6/to' . $val->so_to . '/' . $val->macn . '.jpg';
        //     $val->face_id =  $img;
        //     $val->save();
        // }

        #add img of data table 
        // $all_data = ImportData::where('don_vi', 11)->get();
        // dd($all_data);
        // foreach ($all_data as $val) {
        //     $img = 'pb/crck/' . $val->macn . '.jpg';
        //     $val->face_id =  $img;
        //     $val->save();
        // }

        #add data_cn witd tt_nv = 1
        // $updatedRows = ImportData::where('status', 1)->get();
        // foreach ($updatedRows as $val) {
        //     $val->tt_nv = 1;
        //     $val->save();
        // }
        // dd($updatedRows);

        $all_human = ImportData::query()
            ->leftjoin('farm', 'farm.id', '=', 'data_cn.don_vi')
            ->leftjoin('duty', 'duty.id', '=', 'data_cn.chuc_vu')
            // ->where('tt_nv', 1)
            ->select('data_cn.*', 'farm.farm_name', 'duty.duty_name');
        // Get distinct 'don_vi' values from ImportData
        $list_id_farm = ImportData::distinct()->pluck('don_vi');
        $list_id_duty = ImportData::distinct()->pluck('chuc_vu');
        // Get farms where 'id' is in the list of 'don_vi' values, and pluck 'id' and 'farm_name'
        $loc_farm = Farm::whereIn('id', $list_id_farm)->get();
        $loc_duty = Duty::whereIn('id', $list_id_duty)->get();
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
        return view('admin.human_resources.all_data_cn', [
            'loc_farm' => $loc_farm,
            'loc_duty' => $loc_duty,
            'duty' => $duty,
            'farm' => $farm,
        ]);
    }


    public function add_human()
    {
        $inf_human = ImportData::where('data_cn.id')
            ->join('duty', 'duty.id', '=', 'data_cn.chuc_vu')
            ->join('farm', 'farm.id', '=', 'data_cn.don_vi')
            ->select('data_cn.*', 'duty.duty_name as chuc_vu_name', 'duty.duty_status', 'farm.farm_name as don_vi_name', 'farm.farm_status')
            ->first();
        $duty = Duty::where('duty_status', 'Hoạt động')->get();
        $farm = Farm::where('farm_status', 'Hoạt động')->get();
        return view('admin.human_resources.add_data_cn', [
            'edit_human' => $inf_human,
            'duty' => $duty,
            'farm' => $farm,
        ]);
    }
    public function save_human(Request $request)
    {
        // Kiểm tra sự tồn tại của 'macn'
        $requestData = $request->all();
        $check_macn = ImportData::where('macn', $requestData['macn'])->first();
        if ($check_macn) {
            Session::put('error', 'Trùng mã công nhân.');
            return redirect()->back();
        }
        // Kiểm tra và xử lý tệp tin tải lên
        if ($request->hasFile('face_id') && $request->file('face_id')->isValid()) {
            $file = $request->file('face_id');
            $fileName = time() . '_' . $file->getClientOriginalName();
            // Store the file and get the path
            $path = $file->storeAs('images', $fileName, 'public');
            if (!$path) {
                Session::put('error', 'Failed to store file.');
                return redirect()->back();
            }
            // Prefix the path with 'storage/'
            $requestData['face_id'] = 'storage/' . $path;
        } else {
            // Handle the case where no valid file is uploaded
            Session::put('error', 'No valid file uploaded.');
            return redirect()->back();
        }
        // Tạo bản ghi HumanResources
        ImportData::create([
            'so_to' => $requestData['so_to'],
            'so_phong' => $requestData['so_phong'],
            'don_vi' => $requestData['don_vi'],
            'chuc_vu' => $requestData['chuc_vu'],
            'ho_ten' => $requestData['ho_ten'],
            'gioi_tinh' => $requestData['gioi_tinh'],
            'ngay_sinh' => $requestData['ngay_sinh'],
            'cmnd' => $requestData['cmnd'],
            'ghi_chu' => $requestData['ghi_chu'],
            'quan_he' => $requestData['quan_he'],
            'thon' => $requestData['thon'],
            'xa' => $requestData['xa'],
            'huyen' => $requestData['huyen'],
            'tinh' => $requestData['tinh'],
            'macn' => $requestData['macn'],
            'face_id' => $requestData['face_id'],
            'maqr' => null,
            'tt_nv' => 1,
            'status' => 0,
        ]);

        $department = Farm::where('id', $requestData['don_vi'])->first();
        if ($department) {
            $save = $this->save_hanet($requestData['ho_ten'], $requestData['macn'], $requestData['face_id'], $requestData['gioi_tinh'], $requestData['ngay_sinh'], $department->departmentID);
        } else {
            Session::flash('error', 'Department ID not found.');
            return redirect()->back();
        }
        if ($save['success']) {
            Session::flash('message', 'Thêm nhân sự và đăng ký Hanet thành công.');
        } else {
            Session::flash('error', 'Đã thêm nhân sự, không đăng ký Hanet vì sai mã công nhân hoặc ảnh.');
            return redirect()->back();
        }
        return redirect()->back();
    }
    public function delete_human($id)
    {
        // Tìm bản ghi trước khi xóa nó
        $human = ImportData::find($id);
        // Kiểm tra xem bản ghi có tồn tại hay không
        if ($human) {
            $aliasID = $human->macn; // Giả sử aliasID là macn
            $placeID = 27061; // Hoặc lấy placeID từ bản ghi nếu cần thiết
            $human->delete();
            // Gọi phương thức delete_hanet với aliasID và placeID
            $delete = $this->delete_hanet($aliasID, $placeID);
            echo $delete;
            Session::put('message', 'Xóa thông tin công nhân và hanet thành công.');
        } else {
            Session::put('error', 'Nhân sự không tồn tại.');
        }
        return redirect()->back();
    }
    public function active_hanet($id)
    {
        $human = ImportData::find($id);
        // Kiểm tra xem bản ghi có tồn tại hay không
        if ($human) {
            $department = Farm::where('id', $human->don_vi)->first();
            // dd($department);

            if ($department) {
                $departmentID = $department->departmentID;
                dd($departmentID);
                // $save = $this->save_hanet($human->ho_ten, $human->macn, $human->face_id, $human->gioi_tinh, $human->ngay_sinh, $departmentID);
                // dd($save);
                if ($save['success']) {
                    Session::put('message', 'Active Hanet thành công.');
                    return redirect()->back();
                } else {
                    Session::put('error', 'Không thể active Hanet, vui lòng kiểm tra thông tin.');
                    return redirect()->back();
                }
            } else {
                Session::put('error', 'Không tìm thấy departmentID.');
                return redirect()->back();
            }
        } else {
            Session::put('error', 'Công nhân không tồn tại.');
            return redirect()->back();
        }
    }

    public function  edit_human($id)
    {

        $edit_human = ImportData::where('data_cn.id', $id)
            ->join('duty', 'duty.id', '=', 'data_cn.chuc_vu')
            ->join('farm', 'farm.id', '=', 'data_cn.don_vi')
            ->select('data_cn.*', 'duty.duty_name as chuc_vu_name', 'duty.duty_status', 'farm.farm_name as don_vi_name', 'farm.farm_status')
            ->first();
        $duty = Duty::where('duty_status', 'Hoạt động')->get();
        $farm = Farm::where('farm_status', 'Hoạt động')->get();
        return view('admin.human_resources.edit_data_cn', [
            'edit_human' => $edit_human,
            'duty' => $duty,
            'farm' => $farm,
        ]);
    }
    public function update_hanet($macn, $placeID, $img)
    {
        $img = 'C:/xampp/htdocs/QuanLyNhanSu/public/' . $img;
        if (!file_exists($img)) {
            echo 'File does not exist: ' . $img;
            return;
        }
        //dd($macn, $placeID, $img);
        $token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6Ijg1NzM3Njk1MTE3MTg3MjYzMzIiLCJlbWFpbCI6ImRldmVsb3BlckBjaHVzZWtydWJiZXIudm4iLCJjbGllbnRfaWQiOiJmMzE5ZmViMzhmNDRmMmU0MzVjYTQyNDgyMDYzMzlmMiIsInR5cGUiOiJhdXRob3JpemF0aW9uX2NvZGUiLCJpYXQiOjE3MTg5MDQ1MTAsImV4cCI6MTc1MDQ0MDUxMH0.QR8zJXoj9UkAJzh5rntMQjLBktRNpOSV72kWRiOk0js';
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://partner.hanet.ai/person/updateByFaceImageByPersonID',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'token' => $token,
                'file[]' => new CURLFILE($img),
                'personID' => $macn,
                'placeID' => $placeID
            ),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: multipart/form-data'
            ),
        ));
        $response = curl_exec($curl);
        // if (curl_errno($curl)) {
        //     echo 'Curl error: ' . curl_error($curl);
        // } else {
        //     $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        //     if ($httpCode != 200) {
        //         echo 'HTTP error code: ' . $httpCode;
        //     }
        // }
        curl_close($curl);
        echo $response;
    }

    public function update_human(Request $request, $id)
    {
        // Check for duplicate 'ma_nhan_vien'
        $requestData = $request->all();
        $humanResource = ImportData::find($id);
        $duplicate = ImportData::where('macn', $requestData['macn'])->where('id', '!=', $id)->exists();
        if ($duplicate) {
            Session::put('error', 'Trùng mã công nhân.');
            return redirect()->back();
        }
        // Check if the file is present and valid
        if ($request->hasFile('face_id') && $request->file('face_id')->isValid()) {
            $file = $request->file('face_id');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('images', $fileName, 'public');
            if (!$path) {
                Session::put('error', 'Failed to store file.');
                return redirect()->back();
            }
            $requestData['face_id'] = 'storage/' . $path;
        } else {
            $requestData['face_id'] = $humanResource->face_id;
        }

        if ($humanResource) {
            $humanResource->update([
                'so_to' => $requestData['so_to'],
                'so_phong' => $requestData['so_phong'],
                'don_vi' => $requestData['don_vi'],
                'chuc_vu' => $requestData['chuc_vu'],
                'ho_ten' => $requestData['ho_ten'],
                'gioi_tinh' => $requestData['gioi_tinh'],
                'ngay_sinh' => $requestData['ngay_sinh'],
                'cmnd' => $requestData['cmnd'],
                'ghi_chu' => $requestData['ghi_chu'],
                'quan_he' => $requestData['quan_he'],
                'thon' => $requestData['thon'],
                'xa' => $requestData['xa'],
                'tt_nv' => $requestData['tt_nv'],
                'huyen' => $requestData['huyen'],
                'tinh' => $requestData['tinh'],
                'macn' => $requestData['macn'],
                'face_id' => $requestData['face_id'],
            ]);

            $placeID = 27061;
            $update = $this->update_hanet($requestData['macn'], $placeID, $requestData['face_id']);
            echo $update;

            Session::put('message', 'Cập nhật nhân sự thành công.');
        } else {
            Session::put('error', 'Nhân sự không tồn tại.');
        }

        return redirect()->back();
    }
}
