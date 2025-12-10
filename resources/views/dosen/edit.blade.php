@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <h2 class="text-2xl font-semibold mb-4">Edit Dosen: {{ $dosen->nama }}</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('dosen.update', $dosen) }}" method="POST" class="bg-white p-6 rounded shadow-md">
        @csrf
        @method('PUT') {{-- Menggunakan method PUT/PATCH untuk update --}}

        <div class="mb-4">
            <label for="nama" class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
            {{-- Menggunakan old() untuk menjaga input jika validasi gagal, fallback ke nilai dari database --}}
            <input type="text" name="nama" id="nama" value="{{ old('nama', $dosen->nama) }}" class="w-full px-3 py-2 border rounded shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="nidn" class="block text-gray-700 font-bold mb-2">NIDN</label>
            <input type="text" name="nidn" id="nidn" value="{{ old('nidn', $dosen->nidn) }}" class="w-full px-3 py-2 border rounded shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $dosen->email) }}" class="w-full px-3 py-2 border rounded shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Dosen</button>
            <a href="{{ route('dosen.index') }}" class="text-gray-600 hover:text-gray-800">Batal</a>
        </div>
    </form>
</div>
@endsection
