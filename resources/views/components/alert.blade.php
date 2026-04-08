@if(session('success'))
<div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700 shadow-md transition-all duration-500 transform hover:scale-105" role="alert">
    <span class="font-bold">Thành công!</span> {{ session('success') }} </div>
@endif