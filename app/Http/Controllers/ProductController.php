<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Dashboard [cite: 51, 52]
    public function dashboard()
    {
        $totalProducts = Product::count(); // Tổng sản phẩm [cite: 53]
        $totalCategories = Category::count(); // Tổng danh mục [cite: 54]
        $latestProducts = Product::with('category')->latest()->take(5)->get(); // 5 sp mới nhất, tránh N+1 [cite: 55, 67, 68, 69]

        return view('dashboard', compact('totalProducts', 'totalCategories', 'latestProducts'));
    }

    // Hiển thị danh sách [cite: 23, 24]
    public function index(Request $request)
    {
        $query = Product::with('category'); // Tối ưu N+1 query [cite: 68, 69]

        // Tìm kiếm theo tên [cite: 57, 58]
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sắp xếp theo giá [cite: 59, 60]
        if ($request->has('sort')) {
            $sortOrder = $request->sort == 'desc' ? 'desc' : 'asc'; // Tăng/Giảm dần [cite: 61, 62]
            $query->orderBy('price', $sortOrder);
        } else {
            $query->latest();
        }

        $products = $query->paginate(5); // Phân trang [cite: 29]
        return view('products.index', compact('products'));
    }

    // Form thêm sản phẩm [cite: 16, 79]
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    // Lưu sản phẩm
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public'); // Lưu ảnh [cite: 63, 64]
        }

        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    // Form cập nhật [cite: 30, 31, 80]
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // Xử lý cập nhật
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // Xóa sản phẩm [cite: 32]
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Đã xóa sản phẩm!');
    }
}