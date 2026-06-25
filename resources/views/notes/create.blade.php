@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glass { background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(15px); }
        [contenteditable]:focus { outline: none; border-bottom: 2px solid #1e3a8a; }
    </style>
</head>
<body class="bg-blue-50 p-10 font-sans text-blue-900">

    <div class="max-w-3xl mx-auto">
        <a href="{{ route('beranda') }}" class="font-bold mb-8 block">&larr; Kembali</a>

        <div class="glass p-12 rounded-[40px] shadow-xl min-h-[500px]">
            <h1 contenteditable="true" 
                class="text-4xl font-bold mb-6 italic text-gray-500"
                onfocus="if(this.innerText=='Judul Catatan...') this.innerText=''">
                Judul Catatan...
            </h1>
            
            <div contenteditable="true" 
                 class="text-lg leading-relaxed text-gray-700 outline-none"
                 onfocus="if(this.innerText=='Mulai menulis di sini...') this.innerText=''">
                Mulai menulis di sini...
            </div>
        </div>
        
        <p class="text-center text-sm text-gray-400 mt-6 italic">
            Klik teks untuk mulai menulis. Perubahan akan tersimpan otomatis.
        </p>
    </div>

</body>
</html>
@endsection