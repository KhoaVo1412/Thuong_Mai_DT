<?php

namespace App\Http\Controllers;

use App\Models\Comments;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class CommentController extends Controller
{
    public function __construct()
    {
        // Apply middleware to all controller methods
        $this->middleware('auth.check');
    }
    public function all_comment(Request $request)
    {
        $all_comment = Comments::select('comments.*')
            ->leftJoin('products', 'products.id', '=', 'comments.product_id')
            ->orderBy('comments.id', 'DESC')
            ->select('comments.*', 'products.name as name_prd')
            ->get();
        if ($request->ajax()) {
            return DataTables::of($all_comment)
                ->addColumn('stt', function () {
                    static $stt = 0;
                    $stt++;
                    return $stt;
                })
                ->editColumn('product_id', function ($row) {
                    return $row->name_prd;
                })
                ->editColumn('user_name', function ($row) {
                    return  $row->user_name;
                })
                ->editColumn('created_at', function ($row) {
                    return  $row->created_at;
                })
                ->editColumn('content', function ($row) {
                    return $row->content;
                })
                ->editColumn('status', function ($row) {
                    $statusClass = $row->status == 'Hoạt động' ? 'success' : 'danger';
                    $statusText = $row->status == 'Hoạt động' ? 'Hoạt động' : 'Chưa duyệt';

                    return '
                    <form method="POST" action="' . route('toggle-comment-status') . '" style="display:inline;">
                        ' . csrf_field() . '
                        <input type="hidden" name="id" value="' . $row->id . '">
                        <button type="submit" class="btn btn-sm btn-' . $statusClass . '">' . $statusText . '</button>
                    </form>';
                })
                ->addColumn('Action', function ($row) {
                    $action = '';

                    $action .= '
                <a href="/edit-comment/' . $row->id . '">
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
                                        Bạn chắc chắn muốn xóa  bình luận của <br> ' . $row->user_name . '
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <a href="/delete-comment/' . $row->id . '">
                                            <button type="button" class="btn btn-primary">Xóa</button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                    return $action;
                })->rawColumns(['status', 'product_id', 'stt', 'Action', 'user_name', 'content', 'created_at'])
                ->make(true);
        }
        return view('admin.comment.all_comment');
    }
    public function toggleStatus(Request $request)
    {
        $comment = Comments::find($request->id);

        if ($comment) {
            // Toggle the status
            $comment->status = $comment->status == 'Hoạt động' ? 'Ngưng hoạt động' : 'Hoạt động';
            $comment->save();

            Session::flash('message', 'Thay đổi trạng thái thành công');
        } else {
            Session::flash('error', 'Thay đổi trạng thái thất bại');
        }

        return redirect()->back();
    }
    public function delete_comment($comment_id)
    {
        $find = Comments::findOrfail($comment_id);
        if ($find) {
            $find->delete();
            Session::flash('message', 'Xóa thành công');
        }
        Session::flash('error', 'Xóa thất bại');

        return redirect()->back();
    }
}
