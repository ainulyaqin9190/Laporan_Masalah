@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold text-gray-800">Detail Laporan</h1>
        <a href="{{ route('laporan.index') }}" class="text-gray-600 hover:text-gray-800 text-sm">Kembali</a>
    </div>

    <x-alert-success />

    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="mb-4 pb-4 border-b">
            <h2 class="text-xl font-bold text-gray-800">{{ $laporan->judul }}</h2>
        </div>

        <div class="space-y-4">
            {{-- Nomor Tiket dengan tombol salin --}}
            <div>
                <span class="font-semibold text-gray-700 block mb-1">Nomor Tiket:</span> 
                <div class="flex items-center justify-between bg-gray-50 p-3 rounded-md border">
                    <span id="nomor-laporan-text" class="font-mono text-gray-800">{{ $laporan->nomor_laporan }}</span>
                    <button 
                        onclick="copyTicketNumber()" 
                        class="ml-4 px-3 py-1 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition duration-150 ease-in-out text-sm shadow-sm"
                        title="Salin nomor tiket ke clipboard"
                    >
                        Salin
                    </button>
                </div>
            </div>

            <div>
                <span class="font-semibold text-gray-700 block mb-1">Pelapor:</span> 
                <p class="text-gray-800 bg-gray-50 p-3 rounded-md border">
                    {{ optional($laporan->mahasiswa)->nama }} ({{ optional($laporan->mahasiswa)->nim }})
                </p>
            </div>

            <div>
                <span class="font-semibold text-gray-700 block mb-1">Status:</span> 
                @php
                    $color = $laporan->status === 'selesai' ? 'green' : ($laporan->status === 'diproses' ? 'yellow' : 'red');
                    $label = ucfirst($laporan->status);
                @endphp
                <span class="px-3 py-1 rounded bg-{{ $color }}-100 text-{{ $color }}-800 border border-{{ $color }}-200 text-sm font-semibold inline-block">
                    {{ $label }}
                </span>
            </div>
            
            <div>
                <span class="font-semibold text-gray-700 block mb-1">Deskripsi:</span>
                <div class="mt-1 p-3 bg-gray-50 border rounded-md text-gray-800 leading-relaxed">
                    {{ $laporan->deskripsi }}
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 mt-6 pt-4 border-t">
            <a href="{{ route('laporan.edit', $laporan) }}" class="px-4 py-2 rounded bg-yellow-600 text-white hover:bg-yellow-700 shadow-md transition duration-150">Edit Laporan</a>
            <a href="{{ route('laporan.index') }}" class="px-4 py-2 rounded border bg-gray-100 hover:bg-gray-200 text-gray-700 transition duration-150">Kembali</a>
        </div>
    </div>
</div>

{{-- Skrip JavaScript untuk menyalin ke clipboard (Membutuhkan @stack('scripts') di layouts.app) --}}
@push('scripts')
<script>
    function copyTicketNumber() {
        const ticketText = document.getElementById('nomor-laporan-text').textContent;
        
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(ticketText).then(() => {
                alert('Nomor tiket berhasil disalin: ' + ticketText);
            }).catch(err => {
                console.error('Gagal menyalin teks: ', err);
                alert('Gagal menyalin nomor tiket.');
            });
        }
    }
</script>
@endpush
@endsection
