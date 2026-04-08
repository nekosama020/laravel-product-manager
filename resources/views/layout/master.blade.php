<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sản phẩm</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">
    <nav class="bg-indigo-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-white text-xl font-bold tracking-wider hover:text-indigo-200 transition">📦 MyStore</a>
                </div>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('dashboard') }}" class="text-white hover:bg-indigo-500 px-3 py-2 rounded-md transition font-medium">Dashboard</a>
                    <a href="{{ route('products.index') }}" class="text-white hover:bg-indigo-500 px-3 py-2 rounded-md transition font-medium">Sản phẩm</a>
    
                    <a href="{{ route('categories.create') }}" class="bg-indigo-500 text-white hover:bg-indigo-400 px-4 py-2 rounded-lg transition font-bold shadow-sm">
                        <i class="fas fa-folder-plus mr-1"></i> Thêm Danh Mục
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>
</body>
</html>