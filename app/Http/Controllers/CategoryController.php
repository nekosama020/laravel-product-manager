<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Hiển thị form thêm danh mục
    public function create()
    {
        return view('categories.create');
    }

    // Lưu danh mục vào database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:255'
        ], [
            'name.required' => 'Vui lòng nhập tên danh mục',
            'name.unique' => 'Tên danh mục này đã tồn tại'
        ]);

        Category::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Đã thêm danh mục mới thành công!');
    }
}
