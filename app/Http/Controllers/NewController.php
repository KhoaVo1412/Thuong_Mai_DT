<?php

namespace App\Http\Controllers;

use App\Models\DanhMucTinTuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class NewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.check');
    }
    public function all_new(Request $request)
    {

        $all_new = TinTuc::query()
            ->join('danh_muc_tin_tucs', 'danh_muc_tin_tucs.id', '=', 'tin_tucs.danh_muc_tin_tuc_id')
            ->orderByDesc('id', 'tin_tucs.id')
            ->select('tin_tucs.*', 'danh_muc_tin_tucs.name as namett');
        $dmTin = DanhMucTinTuc::where('status', 'Hoạt động')->get();
        if ($request->ajax()) {
            return DataTables::of($all_new)
                ->addColumn('stt', function () {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('danh_muc_tin_tuc_id', function ($row) {
                    return $row->namett;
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
                <a href="/edit-new/' . $row->id . '">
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
                                        <a href="/delete-new/' . $row->id . '">
                                            <button type="button" class="btn btn-primary">Xóa</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                    return $action;
                })->rawColumns(['image', 'danh_muc_tin_tuc_id', 'name', 'stt', 'Action', 'status', 'description'])
                ->make(true);
        }
        return view('admin.new.all_new', [
            'dmTin' => $dmTin,
        ]);
    }
    public function add_new()
    {
        $add_new = TinTuc::query()
            ->join('danh_muc_tin_tucs', 'danh_muc_tin_tucs.id', '=', 'tin_tucs.danh_muc_tin_tuc_id')
            ->select('tin_tucs.*', 'danh_muc_tin_tucs.name');
        $dmTin = DanhMucTinTuc::where('status', 'Hoạt động')->get();
        return view('admin.new.add_new', [
            'add_new' => $add_new,
            'dmTin' => $dmTin,
        ]);
    }
    public function save_new(Request $request)
    {
        try {
            $requestData = $request->all();
            // dd($requestData);
            $check_ten = TinTuc::where('name', $requestData['name'])->first();
            if ($check_ten) {
                Session::put('error', 'Trùng tên tin tức.');
                return redirect()->back();
            }
            if ($request->has('image')) {

                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();

                $imageName = time() . '.' . $extension;

                $path = 'news/';
                $file->move($path, $imageName); // Adjust storage path as needed
            }
            $slug = Str::slug($requestData['name']);
            TinTuc::create([
                'name' => $requestData['name'],
                'danh_muc_tin_tuc_id' => $requestData['danh_muc_tin_tuc_id'],
                'description' => $requestData['description'],
                'detail_descriptions' => $requestData['detail_descriptions'],
                'status' => 'Hoạt động',
                'image' => $path . $imageName,
                'slug' => $slug,
            ]);
            Session::put('message', 'Thêm tin tức thành công.');
        } catch (\Exception $e) {
            Session::flash('error', 'Thêm tin tức thất bại.');
        }
        return redirect()->back();
    }
    public function edit_new($id)
    {
        $edit_new = TinTuc::where('tin_tucs.id', $id)
            ->join('danh_muc_tin_tucs', 'danh_muc_tin_tucs.id', '=', 'tin_tucs.danh_muc_tin_tuc_id')
            ->select('tin_tucs.*', 'danh_muc_tin_tucs.name as namett')
            ->first();
        $dmTin = DanhMucTinTuc::where('status', 'Hoạt động')->get();
        return view('admin.new.edit_new', [
            'edit_new' => $edit_new,
            'dmTin' => $dmTin,
        ]);
    }
    public function toggleStatus(Request $request)
    {
        $new = TinTuc::find($request->id);

        if ($new) {
            // Toggle the status
            $new->status = $new->status == 'Hoạt động' ? 'Ngưng hoạt động' : 'Hoạt động';
            $new->save();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }
    public function update_new(Request $request, $id)
    {
        $requestData = $request->all();
        $newRS = TinTuc::find($id);
        $duplicate = TinTuc::where('name', $requestData['name'])->where('id', '!=', $id)->exists();
        if ($duplicate) {
            Session::put('error', 'Trùng tên tin tức.');
            return redirect()->back()->withInput();
        }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->move('news', $fileName, 'public');

            if (!$path) {
                Session::put('error', 'Failed to store file.');
                return redirect()->back()->withInput();
            }

            $requestData['image'] = $path;
        } else {
            $requestData['image'] = $newRS->image;
        }
        if ($newRS) {
            $slug = Str::slug($requestData['name']);
            // dd($newRS);

            $newRS->update([
                'name' => $requestData['name'],
                'description' => $requestData['description'],
                'detail_descriptions' => $requestData['detail_descriptions'],
                'image' => $requestData['image'],
                'slug' => $slug,
                'status' => $requestData['status'],
            ]);
            Session::put('message', 'Cập nhật tin tức thành công.');
        } else {
            Session::put('error', 'tin tức không tồn tại.');
            return redirect()->back()->withInput();
        }

        return redirect()->route('all-new');
    }

    public function delete_new($id)
    {
        TinTuc::where('id', $id)->delete();
        Session::put('message', 'Xóa tin tức thành công.');
        return view('admin.new.all_new');
    }
}
