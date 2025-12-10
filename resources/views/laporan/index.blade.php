{{-- Menggunakan komponen layout untuk membungkus seluruh konten --}}
<x-app-layout>
    
    {{-- Mendefinisikan slot 'header' yang ada di app.blade.php --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Daftar Laporan
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman (Ini akan mengisi $slot utama di app.blade.php) --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Tombol Buat Laporan --}}
                <div class="flex items-center justify-between mb-4">
                    <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">Daftar Laporan</h1>
                    <a href="{{ route('laporan.create') }}" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 shadow-md transition duration-150 ease-in-out">
                        + Buat Laporan
                    </a>
                </div>

                {{-- Pastikan Anda memiliki view components/alert-success.blade.php jika menggunakan ini --}}
                <x-alert-success />

                {{-- Form Filter Status --}}
                <div class="mb-4">
                    <form method="GET" action="{{ route('laporan.index') }}" class="flex items-center space-x-3">
                        <label for="status-filter" class="text-gray-600 dark:text-gray-400">Filter Status:</label>
                        <select 
                            name="status" 
                            id="status-filter"
                            class="border border-gray-300 rounded-md px-3 py-2 shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" 
                            onchange="this.form.submit()"
                        >
                            <option value="">Semua Status</option>
                            @foreach (['baru','diproses','selesai'] as $s)
                                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                        @if(request()->filled('status'))
                            <a href="{{ route('laporan.index') }}" class="text-sm text-gray-500 hover:text-gray-700 underline dark:text-gray-400 dark:hover:text-gray-200">Reset Filter</a>
                        @endif
                    </form>
                </div>

                {{-- Tabel Data Laporan --}}
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                    <table class="min-w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                <th class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">#</th>
                                <th class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">Nomor</th>
                                <th class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">Judul</th>
                                <th class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">Pelapor</th>
                                <th class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">Status</th>
                                <th class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($laporans as $index => $laporan)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition duration-150 ease-in-out">
                                    <td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-300">{{ $laporans->firstItem() + $index }}</td>
                                    <td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm font-mono text-gray-700 dark:text-gray-300">{{ $laporan->nomor_laporan }}</td>
                                    <td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-300">{{ $laporan->judul }}</td>
                                    <td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-300">{{ optional($laporan->mahasiswa)->nama }}</td>
                                    <td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm">
                                        @php
                                            $colorClass = $laporan->status === 'selesai' ? 'bg-green-100 text-green-800 border-green-200' : ($laporan->status === 'diproses' ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : 'bg-red-100 text-red-800 border-red-200');
                                            $label = ucfirst($laporan->status);
                                        @endphp
                                        <span class="px-2 py-1 rounded {{ $colorClass }} text-xs font-semibold">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 text-sm flex items-center space-x-3">
                                        <a href="{{ route('laporan.show', $laporan) }}" class="text-blue-600 hover:text-blue-900 transition duration-150 dark:text-blue-400 dark:hover:text-blue-600">Lihat</a>
                                        <a href="{{ route('laporan.edit', $laporan) }}" class="text-yellow-600 hover:text-yellow-900 transition duration-150 dark:text-yellow-400 dark:hover:text-yellow-600">Edit</a>
                                        <form action="{{ route('laporan.destroy', $laporan) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus laporan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 transition duration-150 dark:text-red-400 dark:hover:text-red-600">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">Belum ada laporan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Tautan Pagination --}}
                <div class="mt-4">
                    {{ $laporans->links() }}
                </div>
                
            </div>
        </div>
    </div>
</x-app-layout>
