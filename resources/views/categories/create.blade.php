@extends('layout.master')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100 mt-10">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800">Thêm Danh Mục Mới</h2>
            <p class="text-gray-500 mt-2">Tạo phân loại mới cho sản phẩm của bạn.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-indigo-600 transition"><i class="fas fa-arrow-left mr-1"></i> Quay lại</a>
    </div>

    <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tên danh mục <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200 bg-gray-50 focus:bg-white" placeholder="VD: Điện thoại di động, Laptop..." required>
            @error('name') <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end pt-4 border-t border-gray-100">
            <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow-md transform hover:-translate-y-0.5 transition duration-300 font-medium">
                <i class="fas fa-save mr-2"></i> Lưu Danh Mục
            </button>
        </div>
    </form>
</div>
@endsection