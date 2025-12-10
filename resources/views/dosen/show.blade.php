@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto">
    <h2 class="text-2xl font-semibold mb-4">Detail Dosen</h2>

    <div class="bg-white p-6 rounded shadow-md">
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nama:</label>
            <p class="text-gray-800">{{ $dosen->nama }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">NIDN:</label>
            <p class="text-gray-800">{{ $dosen->nidn }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Email:</label>
            <p class="text-gray-800">{{ $dosen->email }}</p>
        </div>
        
        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('dosen.edit', $dosen) }}" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Edit Dosen</a>
            <a href="{{ route('dosen.index') }}" class="text-gray-600 hover:text-gray-800">Kembali ke Daftar</a>
        </div>
    </div>
</div>
@endsection
