@extends('layout.master')
@section('content')

<x-alert /> <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <a href="{{ route('products.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg shadow hover:bg-indigo-700 hover:shadow-lg transition duration-300 font-medium">
        <i class="fas fa-plus mr-2"></i>Thêm Sản Phẩm </a>

    <form method="GET" action="{{ route('products.index') }}" class="flex w-full md:w-auto gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm tên sản phẩm..." class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition"> <select name="sort" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
            <option value="">Sắp xếp giá</option>
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Tăng dần</option> <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Giảm dần</option> </select>
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 transition"><i class="fas fa-search"></i></button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Ảnh</th> <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tên / Danh Mục</th> <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Giá</th> <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Hành động</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($products as $p)
            <tr class="hover:bg-indigo-50 transition duration-150">
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($p->image)
                        <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" class="h-16 w-16 object-cover rounded-lg shadow-sm"> @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-bold text-gray-900">{{ $p->name }}</div>
                    <div class="text-sm text-gray-500 bg-gray-100 inline-block px-2 py-0.5 rounded-full mt-1">{{ $p->category->name }}</div> </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                    {{ number_format($p->price) }} đ
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                    <a href="{{ route('products.edit', $p) }}" class="text-blue-600 hover:text-blue-900 bg-blue-100 p-2 rounded-lg transition hover:bg-blue-200"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('products.destroy', $p) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');"> @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900 bg-red-100 p-2 rounded-lg transition hover:bg-red-200"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        {{ $products->links('pagination::tailwind') }} </div>
</div>
@endsection