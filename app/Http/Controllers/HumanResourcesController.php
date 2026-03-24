<?php

namespace App\Http\Controllers;

use App\Models\HumanResources;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Yajra\DataTables\DataTables;
use App\Models\Duty;
use App\Models\Farm;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use HTTP_Request2;
use App\Http\Controllers\Utils;
use App\Models\ImportData;
use CURLFile;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Promise;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class HumanResourcesController extends Controller
{
    public function __construct()
    {
        // Apply middleware to all controller methods
        $this->middleware('auth.check');
    }
    public function  all_human_resources(Request $request){
        // $user = Auth::user();
        $all_human = HumanResources::query()->leftjoin('duty','duty.id','=','human_resources.chuc_vu')
        ->leftjoin('farm','farm.id','=','human_resources.don_vi')
        ->select('human_resources.*','duty.duty_name','farm.farm_name');

        //dd( $all_human);
        $duty = Duty::where('duty_status','Hoạt động')->get();
        $farm = Farm::where('farm_status','Hoạt động')->get();
        // if($request->has('lay_ao_loc') && $request->lay_ao_loc != null){
        //     $lay_ao->where('ao.ma_ao',$request->lay_ao_loc);
        // }
        // if($request->has('lay_khu_loc') && $request->lay_khu_loc != null){
        //     $lay_ao->where('ao.ma_khu',$request->lay_khu_loc);
        // }
        //dd($lay_ao);
        if($request->ajax()){
            return DataTables::of($all_human)
            ->addColumn('check', function($row){
                $check = '
                    <td class="task-checkbox"><input class="form-check-input" type="checkbox" id="'.$row->id.'" value="" aria-label=""></td>
                ';
                return $check;
            })
            ->addColumn('stt', function(){
                static $stt = 0;
                $stt++;
                return $stt;
            })
            ->addColumn('infor', function($row){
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
                            <span class="d-blockfw-semibold">'.$row->ma_nhan_vien.'</span>
                            <span class="d-block fs-12 text-muted">'.$row->ho_ten.'</span>
                        </div>
                    </div>
                </th>
                ';
                return $infor;
            })
            ->editColumn('ho_ten', function($row){
                return $row->ho_ten;
            })
            ->editColumn('ma_nhan_vien', function($row){
                return $row->ma_nhan_vien;
            })
            ->editColumn('gioi_tinh', function($row){
                return $row->gioi_tinh;
            })
            // ->filterColumn('ten_khu', function($query, $keyword) {
            //     $sql = "CONCAT(khu_nuoi.ten_khu) LIKE ?";
            //     $query->whereRaw($sql, ["%{$keyword}%"]);
            // })
            // ->filterColumn('ten_vu', function($query, $keyword) {
            //     $sql = "CONCAT(vu_nuoi.ten_vu) LIKE ?";
            //     $query->whereRaw($sql, ["%{$keyword}%"]);
            // })
            ->editColumn('chuc_vu', function($row) {
                return  $row->duty_name;
            })
            ->editColumn('face_id', function($row) {
                return '<img src="' . asset($row->face_id) . '" alt=""
                        style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">';
            })
            ->addColumn('don_vi', function($row) {
                return  $row->farm_name;
            })
            ->addColumn('so_phong', function($row) {
                return  $row->so_phong;
            })
            ->addColumn('Action', function($row){
                $action = '';
                $action .='
                <a href="/edit-human-resources/'.$row->id.'">
                    <button class="btn btn-primary-light btn-icon btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                        <i class="fe fe-eye"></i>
                    </button>
                </a>
                <button class="btn btn-sm btn-danger btn-wave" type="button" data-bs-toggle="modal"
                    data-bs-target="#exampleModal'.$row->id.'">
                    <i class="ri-delete-bin-5-line"></i>
                </button>

                        <div class="modal fade" id="exampleModal'.$row->id.'" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel1">Xác nhận</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" style="font-size:14px;text-align:center;">
                                        Bạn chắc chắn muốn xóa <br>'.$row->ma_nhan_vien.' - '.$row->ho_ten.'
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <a href="/delete-human-resources/'.$row->id.'">
                                            <button type="button" class="btn btn-primary">Xóa</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';

               return $action;
            } )->rawColumns(['check','infor','stt','Action','face_id','ho_ten','chuc_vu','don_vi','gioi_tinh','so_phong','ma_nhan_vien'])
            ->make(true);
        }
        return view('admin.human_resources.all_human_resources',[
            'duty' => $duty,
           'farm' => $farm,

        ]);
    }

// public function save_hanet($ho_ten, $macn,$face_id, $sex,$ngay_sinh){
//     // Log::info('save_hanet called with:', ['ho_ten' => $ho_ten, 'macn' => $macn, 'hinh' => $face_id, 'sex' => $sex,'ngay_sinh'=>$ngay_sinh]);

//     // $date = Carbon::createFromFormat('d-m-Y', $ngay_sinh);
//    //dd('C:/Users/Truong Giang/Downloads/'.$face_id);

//     $ngaySinh = Carbon::createFromFormat('Y-m-d', $ngay_sinh);
//     $formattedDate = $ngaySinh->format('d/m/Y');
//      //dd($ho_ten, $macn,'C:/Users/Truong Giang/Downloads/'.$face_id, $sex,$formattedDate);
//     //dd($formattedDate);
//     $curl = curl_init();
//     curl_setopt_array($curl, array(
//         CURLOPT_URL => 'https://partner.hanet.ai/person/register',
//         CURLOPT_RETURNTRANSFER => true,
//         CURLOPT_ENCODING => '',
//         CURLOPT_MAXREDIRS => 10,
//         CURLOPT_TIMEOUT => 60,
//         CURLOPT_FOLLOWLOCATION => true,
//         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//         CURLOPT_CUSTOMREQUEST => 'POST',
//         CURLOPT_POSTFIELDS => array(
//             'token' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6Ijg1NzM3Njk1MTE3MTg3MjYzMzIiLCJlbWFpbCI6ImRldmVsb3BlckBjaHVzZWtydWJiZXIudm4iLCJjbGllbnRfaWQiOiJmMzE5ZmViMzhmNDRmMmU0MzVjYTQyNDgyMDYzMzlmMiIsInR5cGUiOiJhdXRob3JpemF0aW9uX2NvZGUiLCJpYXQiOjE3MTg5MDQ1MTAsImV4cCI6MTc1MDQ0MDUxMH0.QR8zJXoj9UkAJzh5rntMQjLBktRNpOSV72kWRiOk0js',
//             'name' => $ho_ten,
//             'file' => new CURLFile('C:/Users/Truong Giang/Downloads/'.$face_id),
//             'aliasID' => $macn,
//             'placeID' => 27061,
//             'sex' => $sex,
//             'dob' => $formattedDate,
//             'title' => 'Người Lao Động',
//             'departmentID' => 10726,
//         ),
//         // CURLOPT_VERBOSE => true, // Enable verbose output
//     ));
//     $response = curl_exec($curl);
//      //update status sau khi add hanet
//         ImportData::where('macn',$macn)->update([
//             'status' => '1'
//         ]);
//     if (curl_errno($curl)) {
//         $error_msg = curl_error($curl);
//         Log::error('cURL Error:', ['error' => $error_msg]);
//         curl_close($curl);
//         return 'cURL Error: ' . $error_msg;
//     }
//     curl_close($curl);

//     Log::info('cURL Response:', ['response' => $response]);

//     return $response;
// }
public function save_hanet($ho_ten, $macn, $img, $sex, $ngay_sinh) {
    // Log the function call with input parameters for debugging
    Log::info('save_hanet called with:', ['ho_ten' => $ho_ten, 'macn' => $macn, 'face_id' => $img, 'sex' => $sex, 'ngay_sinh' => $ngay_sinh]);
    // Convert the date format
    $ngaySinh = Carbon::createFromFormat('Y-m-d', $ngay_sinh);
    $formattedDate = $ngaySinh->format('d/m/Y');
    $img = 'C:/xampp/htdocs/QuanLyNhanSu/public/storage/' . $img;
    // if (!file_exists($img)) {
    //     Log::error('File does not exist:', ['file' => $img]);
    //     return 'File does not exist: ' . $img;
    // }
    // Initialize cURL session
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://partner.hanet.ai/person/register',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'token' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6Ijg1NzM3Njk1MTE3MTg3MjYzMzIiLCJlbWFpbCI6ImRldmVsb3BlckBjaHVzZWtydWJiZXIudm4iLCJjbGllbnRfaWQiOiJmMzE5ZmViMzhmNDRmMmU0MzVjYTQyNDgyMDYzMzlmMiIsInR5cGUiOiJhdXRob3JpemF0aW9uX2NvZGUiLCJpYXQiOjE3MTg5MDQ1MTAsImV4cCI6MTc1MDQ0MDUxMH0.QR8zJXoj9UkAJzh5rntMQjLBktRNpOSV72kWRiOk0js', // Replace with your actual token
            'name' => $ho_ten,
            'file' => new CURLFile($img),
            'aliasID' => $macn,
            'placeID' => 27061,
            'sex' => $sex,
            'dob' => $formattedDate,
            'title' => 'Người Lao Động',
            'departmentID' => 10726,
        ),
        // Uncomment to enable verbose output for debugging
        // CURLOPT_VERBOSE => true,
    ));
    // Execute cURL request
    $response = curl_exec($curl);
    // Check for cURL errors
    if (curl_errno($curl)) {
        $error_msg = curl_error($curl);
        Log::error('cURL Error:', ['error' => $error_msg]);
        curl_close($curl);
        return 'cURL Error: ' . $error_msg;
    }
    // Close cURL session
    curl_close($curl);
    // Log the response from the server
    Log::info('cURL Response:', ['response' => $response]);
    // Update status in the database after adding to Hanet
    ImportData::where('macn', $macn)->update([
        'status' => '1'
    ]);
    return $response;
}

public function test_save(){
    //dd(count(ImportData::get()));
    // $all_human = ImportData::whereBetween('id',[537,540])->get();
    $all_human = ImportData::where('id',1514)->get();
    //$all_human = ImportData::where('status','!=',1)->get();
    // $all_human = ImportData::where('status',null)->take(5)->get();
   //dd($all_human);
    if($all_human){
        foreach($all_human as $index=> $val){
            $save = $this->save_hanet($val['ho_ten'], $val['macn'], $val['face_id'],$val['gioi_tinh'],$val['ngay_sinh']);
            echo $index++;
            echo '<br>';
            echo $save;
            echo '<br>';
            echo '<br>';
        }
    }else{
        Session::put('error','Không có nhân viên.');
        return redirect()->back();
    }
}
public function save_human_resources(Request $request)
{
    // Check for duplicate 'ma_nhan_vien'
    $requestData = $request->all();
    $check_ma_nhan_vien = HumanResources::where('ma_nhan_vien', $requestData['ma_nhan_vien'])->first();
    if ($check_ma_nhan_vien) {
        Session::put('error', 'Trùng mã nhân viên.');
        return redirect()->back();
    }

    // Check if the file is present and valid
    if ($request->hasFile('face_id') && $request->file('face_id')->isValid()) {
        $file = $request->file('face_id');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('images', $fileName, 'public');
        $requestData['face_id'] = asset('storage/' . ltrim($path, '/'));
    } else {
        // Handle the case where no file is uploaded or the file is invalid
        Session::put('error', 'No valid file uploaded.');
        return redirect()->back();
    }

    // Create the HumanResources entry
    HumanResources::create([
        'so_to' => $requestData['so_to'],
        'so_phong'=> $requestData['so_phong'],
        'don_vi'=> $requestData['don_vi'],
        // 'chuc_vu'=> $requestData['chuc_vu'],
        'ho_ten'=> $requestData['ho_ten'],
        'gioi_tinh'=> $requestData['gioi_tinh'],
        'ngay_sinh'=> $requestData['ngay_sinh'],
        'cmnd' => $requestData['cmnd'],
        'ghi_chu'=> $requestData['ghi_chu'],
        'quan_he'=> $requestData['quan_he'],
        'thon'=> $requestData['thon'],
        'xa'=> $requestData['xa'],
        'huyen'=> $requestData['huyen'],
        'tinh'=> $requestData['tinh'],
        'macn' => $requestData['macn'],
        'face_id' => $requestData['face_id'],
        'maqr'=> $requestData['maqr'],
        'status' => 0,
    ]);

    Session::put('message', 'Thêm nhân sự thành công.');
    return redirect()->back();
}

    // public function save_human_resources(Request $request){
    //     // Check for duplicate 'ma_nhan_vien'
    //     $requestData = $request->all();
    //     $check_ma_nhan_vien = HumanResources::where('ma_nhan_vien', $requestData['ma_nhan_vien'])->first();
    //     if ($check_ma_nhan_vien) {
    //         Session::put('error', 'Trùng mã nhân viên.');
    //         return redirect()->back();
    //     }

    //     // Check if the file is present and valid
    //     if ($request->hasFile('face_id') && $request->file('face_id')->isValid()) {
    //         $file = $request->file('face_id');
    //         $fileName = time() . '_' . $file->getClientOriginalName();
    //         $path = $file->storeAs('images', $fileName, 'public');
    //         $requestData['face_id'] = asset('storage/' . ltrim($path, '/'));
    //         //dd($requestData['face_id']);
    //     } else {
    //         // Handle the case where no file is uploaded or the file is invalid
    //         Session::put('error', 'No valid file uploaded.');
    //         return redirect()->back();
    //     }
    //         // Gọi API của Hanet để đăng ký khuôn mặt
    //         $hanetResponse = $this->registerFaceWithHanet($path, $requestData['ho_ten']);
    //         if (!$hanetResponse['success']) {
    //             Session::put('error', 'Failed to register face with Hanet.');
    //             return redirect()->back();
    //         }

    //     // Create the HumanResources entry
    //     HumanResources::create([
    //         'ma_nhan_vien' => $requestData['ma_nhan_vien'],
    //         'face_id' => $requestData['face_id'],
    //         'so_phong'=> $requestData['so_phong'],
    //         'don_vi'=> $requestData['don_vi'],
    //         'chuc_vu'=> $requestData['chuc_vu'],
    //         'ho_ten'=> $requestData['ho_ten'],
    //         'gioi_tinh'=> $requestData['gioi_tinh'],
    //         'ngay_sinh'=> $requestData['ngay_sinh'],
    //         'cmnd' => $requestData['cmnd'],
    //         'quan_he'=> $requestData['quan_he'],
    //         'thon'=> $requestData['thon'],
    //         'xa'=> $requestData['xa'],
    //         'huyen'=> $requestData['huyen'],
    //         'tinh'=> $requestData['tinh'],
    //         'macn'=> $requestData['macn'],
    //         'ghi_chu'=> $requestData['ghi_chu'],
    //     ]);

    //     Session::put('message', 'Thêm nhân sự thành công.');
    //     return redirect()->back();
    // }

    public function  edit_human_resources($id){
        // $this->authorize('edit.ao');
        // $user = Auth::user();
        $edit_human = HumanResources::where('human_resources.id', $id)
        ->join('duty', 'duty.id', '=', 'human_resources.chuc_vu')
        ->join('farm', 'farm.id', '=', 'human_resources.don_vi')
        ->select('human_resources.*', 'duty.duty_name as chuc_vu_name', 'duty.duty_status', 'farm.farm_name as don_vi_name', 'farm.farm_status')
        ->first();
        $duty = Duty::where('duty_status','Hoạt động')->get();
        $farm = Farm::where('farm_status','Hoạt động')->get();        //dd( $edit_human);
        return view('admin.human_resources.edit_human_resources',[
            'edit_human' => $edit_human,
            'duty' => $duty,
            'farm' => $farm,
        ]);
    }
    public function update_human_resources(Request $request, $id){
    // Check for duplicate 'ma_nhan_vien'
    $requestData = $request->all();
    //dd($requestData);
    $duplicate = HumanResources::where('ma_nhan_vien', $requestData['ma_nhan_vien'])->where('id', '!=', $id)->exists();
    if ($duplicate) {
        Session::put('error', 'Trùng mã nhân viên.');
        return redirect()->back();
    }
    // Check if the file is present and valid
    if ($request->hasFile('face_id') && $request->file('face_id')->isValid()) {
        $file = $request->file('face_id');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('images', $fileName, 'public');
        $requestData['face_id'] = asset('storage/' . ltrim($path, '/'));
    }
    // Find the specific HumanResources entry
    $humanResource = HumanResources::find($id);

    if ($humanResource) {
        // Update the HumanResources entry
        $humanResource->update($requestData);
        // $humanResource->update([
        //     'ma_nhan_vien' => $requestData['ma_nhan_vien'],
        //     'face_id' => $requestData['face_id'],
        //     'so_phong' => $requestData['so_phong'],
        //     'don_vi' => $requestData['don_vi'],
        //     'chuc_vu' => $requestData['chuc_vu'],
        //     'ho_ten' => $requestData['ho_ten'],
        //     'gioi_tinh' => $requestData['gioi_tinh'],
        //     'ngay_sinh' => $requestData['ngay_sinh'],
        //     'cmnd' => $requestData['cmnd'],
        //     'quan_he' => $requestData['quan_he'],
        //     'thon' => $requestData['thon'],
        //     'xa' => $requestData['xa'],
        //     'huyen' => $requestData['huyen'],
        //     'tinh' => $requestData['tinh'],
        //     'macn' => $requestData['macn'],
        //     'ghi_chu' => $requestData['ghi_chu'],
        // ]);

        // Set success message
        Session::put('message', 'Cập nhật nhân sự thành công.');
    } else {
        // Handle the case where the HumanResources entry does not exist
        Session::put('error', 'Nhân sự không tồn tại.');
    }
    return redirect()->back();
    }
    public function delete_human_resources($id) {
        HumanResources::where('id',$id)->delete();
        Session::put('message','Xóa nhân sự thành công.');
        return redirect()->back();

    }

}
