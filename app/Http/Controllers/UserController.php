<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public function user_login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        //dd($credentials);
        if (Auth::attempt($credentials)) {
            // Đăng nhập thành công
            $user = Auth::user();
            // dd($user);
            Session::put('message', 'Đăng nhập thành công');
            return redirect()->route('trang-chu', [
                'user' => $user,
            ]);
        } else {
            // Đăng nhập thất bại
            Session::put('message', 'Đăng nhập thất bại, kiểm tra lại thông tin!!!');
            return redirect()->route('login');
        }
    }
    public function user_logout()
    {
        Auth::logout();
        Session::put('message', 'Đăng xuất thành công.');
        return redirect()->route('login');
    }
    public function all_users(Request $request)
    {
        // $farm = Farm::where('farm_status', 'Hoạt động')->get();

        $data = User::all();
        $user_email = User::select('email')->get();
        $roles = Role::pluck('name', 'name')->all();

        if ($request->has('filter_select') && $request->filter_select != null) {
            $data->where('email', $request->filter_select);
        }
        if ($request->ajax()) {
            return DataTables::of($data)
                ->editColumn('name', function ($row) {
                    return $row->name;
                })
                ->editColumn('email', function ($row) {
                    return $row->email;
                })
                ->editColumn('password', function ($row) {
                    return $row->password;
                })
                ->editColumn('role', function ($row) {
                    $roles = $row->getRoleNames()->map(function ($rolename) {
                        return '<label class="btn btn-info mx-2">' . $rolename . '</label>';
                    })->join(' ');

                    return $roles;
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('edit.users', $row->id);

                    $actionBtn =
                        '<a href="' . $editUrl . '">
                            <button class="btn btn-primary-light btn-icon btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                                <i class="las la-edit"></i>
                            </button>
                        </a>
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
                                    Bạn chắc chắn muốn xóa tài khoản <br>' . $row->name . ' không?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <form action="' . route('delete.users', $row->id) . '" method="POST" style="display: inline;">
                                        ' . csrf_field() . '
                                        ' . method_field('DELETE') . '
                                        <button type="submit" class="btn btn-primary">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    ';
                    return $actionBtn;
                })
                ->rawColumns(['name', 'email', 'password', 'role', 'action'])
                ->make(true);
        }
        return view('admin.role-permission.users.list', [
            'user_email' => $user_email,
            'roles' => $roles,
            // 'farm' => $farm,
        ]);
    }
    public function store(Request $request)
    {
        // Try to create a new user
        $data = $request->all();

        try {
            $check_email = User::where('email', $data['email'])->first();
            if ($check_email) {
                Session::put('error', 'Tài khoản hoặc id_ccount đã tồn tại.');
                return redirect()->back();
            }
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'farm_id' => $request->farm_id,  // Add this line
            ]);
            $user->syncRoles($request->roles);
            Session::put('message', 'Thêm thành công');
            return redirect()->back();
        } catch (\Exception $e) {
            Session::put('error', 'them that bai');
            return redirect()->back();
        }
    }
    public function show(User $users)
    {
        // $farm = Farm::where('farm_status', 'Hoạt động')->get();

        $users = User::where('users.id', $users->id)
            ->join('farm', 'farm.id', '=', 'users.farm_id')
            ->select('users.*', 'farm.farm_name as don_vi_name')
            ->first();
        $roles = Role::pluck('name', 'name')->all();
        // $userRoles = $users->roles->pluck('name', 'name')->all();
        $userRoles = $users ? $users->roles->pluck('name')->toArray() : [];

        return view('admin.role-permission.users.edit', [
            'user' => $users,
            'roles' => $roles,
            'userRoles' => $userRoles,
            // 'farm' => $farm,
        ]);
    }
    public function update(Request $request, User $users)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|max:25',
            'roles' => 'required',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'farm_id' => $request->farm_id,
        ];

        if (!empty($request->password)) {
            $data += [
                'password' => $request->password,
            ];
        }

        $users->update($data);
        $users->syncRoles($request->roles);

        // Trả về phản hồi thành công
        Session::put('message', 'Thêm thành công');
        return redirect()->route('all.users');
    }
    public function delete(Request $request)
    {
        User::find($request->users)->delete();
        Session::put('message', 'Thêm thành công');

        return redirect()->back();
    }
}
