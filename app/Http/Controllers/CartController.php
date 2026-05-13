<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Products;
use App\Models\Custommers;
use App\Models\Orders;
use App\Models\OrderDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function gio_hang()
    {
        $headerCate = Categories::with('brands')->get();
        $cart = session()->get('cart', []);
        
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('layout.cart', [
            'headerCate' => $headerCate,
            'cart' => $cart,
            'total' => $total
        ]);
    }

    public function addToCart(Request $request)
    {
        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;

        $product = Products::find($productId);

        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Sản phẩm không tồn tại'], 404);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                "name" => $product->name,
                "quantity" => $quantity,
                "price" => $product->price_sale > 0 ? $product->price_sale : $product->price,
                "image" => $product->image_main,
                "slug" => $product->slug
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'status' => 'success',
            'message' => 'Đã thêm sản phẩm vào giỏ hàng',
            'cart_count' => count($cart)
        ]);
    }

    public function updateCart(Request $request)
    {
        if ($request->id && $request->quantity) {
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            
            $itemTotal = $cart[$request->id]['price'] * $cart[$request->id]['quantity'];
            $total = 0;
            foreach($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'status' => 'success',
                'item_total' => number_format($itemTotal, 0, ',', '.') . ' đ',
                'total' => number_format($total, 0, ',', '.') . ' đ'
            ]);
        }
    }

    public function removeFromCart(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }

            $total = 0;
            foreach($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Sản phẩm đã được xóa khỏi giỏ hàng',
                'total' => number_format($total, 0, ',', '.') . ' đ',
                'cart_count' => count($cart)
            ]);
        }
    }

    public function getMiniCart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('layout.cart.mini_cart_modal', [
            'cart' => $cart,
            'total' => $total
        ])->render();
    }

    public function send_cart(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $userInfo = $request->user_info;
        
        DB::beginTransaction();
        try {
            // 1. Get or Create Customer
            $customer = Custommers::where('phone', $userInfo['mobile'])->first();
            if (!$customer) {
                $customer = Custommers::create([
                    'name' => $userInfo['name'],
                    'email' => $userInfo['email'],
                    'phone' => $userInfo['mobile'],
                    'address' => $userInfo['address'],
                    'is_registered' => 0,
                    'status' => 1
                ]);
            }

            // 2. Create Order
            $totalAmount = 0;
            foreach ($cart as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            $order = Orders::create([
                'custommer_id' => $customer->id,
                'total_amount' => $totalAmount,
                'shipping_address' => $userInfo['address'],
                'payment_method' => $request->pay_method == 2 ? 'COD' : 'Other',
                'note' => $userInfo['note'] ?? '',
                'status' => 'Chưa Duyệt'
            ]);

            // 3. Create Order Details
            foreach ($cart as $id => $item) {
                OrderDetails::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['price'] * $item['quantity']
                ]);
            }

            DB::commit();

            // 4. Clear Session Cart
            session()->forget('cart');

            return redirect()->route('home')->with('success', 'Đơn hàng của bạn đã được gửi thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
