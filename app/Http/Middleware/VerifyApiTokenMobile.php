<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;


class VerifyApiTokenMobile
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle(Request $request, Closure $next): Response
    // {
    //     // Kiểm tra token trong header "Authorization" đầu tiên
    //     $token = $request->header('Authorization');

    //     // Nếu không có token trong header, kiểm tra cookie
    //     if (!$token) {
    //         $token = $request->cookie('token');
    //     }

    //     if (!$token) {
    //         return response()->json(['error' => 'Bạn chưa đăng nhập, vui lòng đăng nhập.'], 401);
    //     }

    //     // Xác thực người dùng bằng token
    //     try {
    //         $token = str_replace('Bearer ', '', $token); // Xóa "Bearer " nếu có
    //         JWTAuth::setToken($token);
    //         $user = JWTAuth::parseToken()->authenticate();
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Token có thể đã hết hạn, không hợp lệ hoặc đã thay đổi.'], 401);
    //     }

    //     // Cho phép request tiếp tục nếu token hợp lệ và người dùng đã được xác thực
    //     return $next($request);
    // }
    public function handle(Request $request, Closure $next): Response
    {
        // Lấy token từ header Authorization
        $token = $request->header('token');
        if (!$token) {
            return response()->json(['error' => 'Bạn chưa đăng nhập, vui lòng đăng nhập.'], 401);
        }

        // Xác thực người dùng bằng token từ header
        try {
            $user = JWTAuth::setToken(str_replace('Bearer ', '', $token))->authenticate();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Token có thể đã hết hạn, không hợp lệ hoặc đã thay đổi.'], 401);
        }

        // Cho phép request tiếp tục nếu token hợp lệ và người dùng đã được xác thực
        return $next($request);
    }
}
