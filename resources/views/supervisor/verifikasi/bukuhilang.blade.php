@extends('layouts.supervisor')

@section('title', 'Verifikasi Buku Hilang')
@section('header_title')
Selamat Datang, {{ $user->name }}!
@endsection
@section('header_subtitle', 'Verifikasi pengajuan buku tabungan baru.')

@section('content')
<div class="fade-in flex flex-1 flex-col justify-start">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-5 px-1 gap-4">
        <h3 class="text-[20px] sm:text-[24px] font-bold text-gray-800">Verifikasi Buku Hilang</h3>
        <div class="flex bg-gray-100 p-1 rounded-xl w-full sm:w-[440px]">
            <a href="{{ route('supervisor.verifikasi.login') }}" class="flex-1 px-2 sm:px-4 py-2 text-gray-500 font-medium text-xs sm:text-[13px] text-center hover:text-brand-blue transition-colors">Login</a>
            <a href="{{ route('supervisor.verifikasi.registrasi') }}" class="flex-1 px-2 sm:px-4 py-2 text-gray-500 font-medium text-xs sm:text-[13px] text-center hover:text-brand-blue transition-colors">Registrasi</a>
            <a href="{{ route('supervisor.verifikasi') }}" class="flex-1 px-2 sm:px-4 py-2 text-gray-500 font-medium text-xs sm:text-[13px] text-center hover:text-brand-blue transition-colors">Transfer</a>
            <a href="/supervisor/verifikasi/buku-hilang" class="flex-1 px-2 sm:px-4 py-2 bg-white rounded-lg shadow-sm text-brand-blue font-bold text-xs sm:text-[13px] text-center transition-all">Buku</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl sm:rounded-[20px] shadow-card p-4 sm:p-6 w-full">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="py-4 px-2 text-[#a3a3a3] font-medium text-[13px] w-12 border-b border-gray-100">No</th>
                        <th class="py-4 px-2 text-[#a3a3a3] font-medium text-[13px] border-b border-gray-100">Nama Nasabah</th>
                        <th class="py-4 px-2 text-[#a3a3a3] font-medium text-[13px] border-b border-gray-100">No. Rekening</th>
                        <th class="py-4 px-2 text-[#a3a3a3] font-medium text-[13px] border-b border-gray-100">Petugas (Teller)</th>
                        <th class="py-4 px-2 text-[#a3a3a3] font-medium text-[13px] border-b border-gray-100">Waktu Pengajuan</th>
                        <th class="py-4 px-2 text-[#a3a3a3] font-medium text-[13px] border-b border-gray-100">Status</th>
                        <th class="py-4 px-2 text-[#a3a3a3] font-medium text-[13px] text-center border-b border-gray-100">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-gray-800 font-medium">
                    @forelse($pengajuanBukuHilang ?? [] as $index => $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-2 border-b border-gray-50 text-gray-600 pl-4">{{ $index + 1 }}</td>
                        <td class="py-4 px-2 border-b border-gray-50">{{ $item->nama_nasabah ?? '-' }}</td>
                        <td class="py-4 px-2 border-b border-gray-50">{{ $item->no_rekening ?? '-' }}</td>
                        <td class="py-4 px-2 border-b border-gray-50">{{ $item->nama_petugas ?? '-' }}</td>
                        <td class="py-4 px-2 border-b border-gray-50">{{ $item->waktu_pengajuan ?? '-' }}</td>
                        <td class="py-4 px-2 border-b border-gray-50">
                            @if(($item->status ?? '') === 'pending')
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs"><i class="ph ph-clock"></i> Pending</span>
                            @elseif(($item->status ?? '') === 'disetujui')
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs"><i class="ph ph-check-circle"></i> Disetujui</span>
                            @elseif(($item->status ?? '') === 'ditolak')
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs"><i class="ph ph-x-circle"></i> Ditolak</span>
                            @else
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-2 border-b border-gray-50">
                            @if(($item->status ?? '') === 'pending')
                            <div class="flex items-center justify-center gap-2">
                                <form action="/supervisor/verifikasi/buku-hilang/{{ $item->id }}/setujui" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-green-100 text-green-700 hover:bg-green-200 text-xs font-bold transition-colors">Setujui</button>
                                </form>
                                <form action="/supervisor/verifikasi/buku-hilang/{{ $item->id }}/tolak" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 text-xs font-bold transition-colors">Tolak</button>
                                </form>
                            </div>
                            @else
                            <span class="block text-center text-xs text-gray-400"><i class="ph ph-lock"></i> Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-500">Tidak ada pengajuan buku hilang</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
