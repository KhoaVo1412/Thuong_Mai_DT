<?php

namespace App\Http\Controllers;

use App\Models\MultipleImgs;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class MultipleImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function multiple_image(int $product_id)
    {
        $product = Products::findOrFail($product_id);
        $multiple_img = MultipleImgs::where('product_id', $product_id)->get();
        return view('admin.product.multiple_image', [
            'product' => $product,
            'multiple_img' => $multiple_img,
        ]);
    }

    public function store(Request $request, int $product_id)
    {
        $validator = Validator::make($request->all(), [
            'images.*' => 'required|image|mimes:png,jpg',
        ]);
        if ($validator->fails()) {
            Session::put(['error' => 'Chỉ được tải hình, vui lòng thử lại.']);
            return redirect()->back();
        }

        try {
            $product = Products::findOrFail($product_id);
            $imageData = [];

            if ($files = $request->file('images')) {
                foreach ($files as $key => $file) {
                    $fileContent = file_get_contents($file->getRealPath());
                    $hash = hash('sha256', $fileContent);

                    $check_img = MultipleImgs::where('hash', $hash)->first();
                    if ($check_img) {
                        Session::put('error', 'Hình ảnh đã tồn tại.');
                        return redirect()->back();
                    }

                    // $extension = $key . '-' . $file->getClientOriginalExtension();
                    $extension = $file->getClientOriginalExtension();
                    $fileName = time() . '.' . $extension;
                    // $path = 'public/multiple_image/';
                    $path = public_path('multiple_image/');
                    $file->move($path, $fileName);

                    $imageData[] = [
                        'product_id' => $product->id,
                        'image' => 'multiple_image/' . $fileName,
                        // 'image' => $path . $file,
                        'hash' => $hash,
                    ];
                }
            }

            MultipleImgs::insert($imageData);
            Session::put(['message' => 'ThanhCong']);
            return redirect()->back();
        } catch (\Throwable $th) {
            Session::put(['error' => 'That Bai']);
            return redirect()->back();
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function delete(int $id_img)
    {
        $id_img = MultipleImgs::findOrFail($id_img);
            $imagePath = public_path($id_img->image);

        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
        $id_img->delete();
        // Session::put(['message' => 'Xóa ảnh thành công.']);
        return redirect()->back();
    }
}
