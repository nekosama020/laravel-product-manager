@extends('layout.master')
@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100 transform transition duration-500 hover:shadow-xl">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-800">Cập Nhật Sản Phẩm</h2>
            <p class="text-gray-500 mt-2">Chỉnh sửa thông tin cho sản phẩm: <strong class="text-indigo-600">{{ $product->name }}</strong></p>
        </div>
        <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-indigo-600 transition"><i class="fas fa-arrow-left mr-1"></i> Quay lại</a>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tên sản phẩm <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200 bg-gray-50 focus:bg-white" required>
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Giá (VNĐ) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="number" name="price" value="{{ old('price', (int)$product->price) }}" class="w-full pl-4 pr-12 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200 bg-gray-50 focus:bg-white" required>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-medium">đ</span>
                    </div>
                </div>
                @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Số lượng <span class="text-red-500">*</span></label>
                <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200 bg-gray-50 focus:bg-white" required>
                @error('quantity') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Danh mục <span class="text-red-500">*</span></label>
            <select name="category_id" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200 bg-gray-50 focus:bg-white" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Ảnh sản phẩm</label>
            
            @if($product->image)
            <div class="mb-4 flex items-center gap-4 p-4 border border-gray-200 rounded-lg bg-gray-50">
                <img src="{{ asset('storage/' . $product->image) }}" alt="Ảnh hiện tại" class="w-24 h-24 object-cover rounded-lg shadow-sm border border-gray-300">
                <p class="text-sm text-gray-600 font-medium">Ảnh hiện tại đang sử dụng.<br><span class="font-normal text-gray-500">(Nếu tải ảnh mới lên, ảnh cũ sẽ bị xóa)</span></p>
            </div>
            @endif

            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-indigo-500 transition duration-300 bg-gray-50 group">
                <div class="space-y-1 text-center">
                    <i class="fas fa-file-image text-4xl text-gray-400 group-hover:text-indigo-500 transition duration-300 mb-3"></i>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <label class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500 px-3 py-1 shadow-sm border border-gray-200">
                            <span>{{ $product->image ? 'Thay đổi ảnh khác' : 'Chọn file ảnh' }}</span>
                            <input type="file" name="image" class="sr-only" accept="image/*">
                        </label>
                    </div>
                </div>
            </div>
            @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
            <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition duration-300 font-medium">
                <i class="fas fa-check-circle mr-2"></i> Lưu Cập Nhật
            </button>
        </div>
    </form>
</div>
@endsection