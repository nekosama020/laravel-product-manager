@extends('layout.master') @section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6 transform hover:-translate-y-1 transition duration-300 border-l-4 border-indigo-500">
        <h3 class="text-gray-500 text-lg font-semibold">Tổng Sản Phẩm</h3>
        <p class="text-4xl font-bold text-indigo-600 mt-2">{{ $totalProducts }}</p> </div>
    <div class="bg-white rounded-xl shadow-md p-6 transform hover:-translate-y-1 transition duration-300 border-l-4 border-green-500">
        <h3 class="text-gray-500 text-lg font-semibold">Tổng Danh Mục</h3>
        <p class="text-4xl font-bold text-green-600 mt-2">{{ $totalCategories }}</p> </div>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
        <h3 class="text-lg font-bold text-gray-800">5 Sản Phẩm Mới Nhất</h3> </div>
    <ul class="divide-y divide-gray-200">
        @foreach($latestProducts as $item)
        <li class="px-6 py-4 hover:bg-gray-50 transition duration-150 flex items-center justify-between">
            <div class="flex items-center">
                @if($item->image)
                    <img src="{{ asset('storage/'.$item->image) }}" class="h-10 w-10 rounded-full object-cover border">
                @endif
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-900">{{ $item->name }}</p>
                    <p class="text-sm text-gray-500">{{ $item->category->name }}</p> </div>
            </div>
            <span class="text-indigo-600 font-semibold">{{ number_format($item->price) }} đ</span>
        </li>
        @endforeach
    </ul>
</div>
@endsection