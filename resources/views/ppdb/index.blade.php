@extends('layouts.app')

@section('title', 'PPDB Admin')
@section('header_title', 'Manajemen Pendaftaran Siswa Baru')

@section('content')
<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-[#1E1E2D]">Daftar Pendaftar</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-[#1A1C29] text-white">
                <tr>
                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">NISN</th>
                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Email/HP</th>
                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($registrations as $reg)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-[#1E1E2D]">{{ $reg->full_name }}</div>
                        <div class="text-[10px] text-gray-400">{{ $reg->birth_place }}, {{ $reg->birth_date }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $reg->nisn }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-600">{{ $reg->email }}</div>
                        <div class="text-[10px] text-gray-400">{{ $reg->phone }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $reg->status == 'Accepted' ? 'bg-[#E5F9E0] text-[#4CAF50]' : ($reg->status == 'Pending' ? 'bg-[#FFF0E5] text-[#FF8A4C]' : 'bg-[#FFE5E5] text-[#F26E6E]') }}">
                            {{ $reg->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($reg->status == 'Pending')
                        <form action="{{ route('ppdb.accept', $reg->id) }}" method="POST" class="flex items-center gap-2 justify-center">
                            @csrf
                            <select name="class_id" class="text-xs bg-gray-50 border border-gray-200 rounded-lg px-2 py-1 outline-none" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-[#C4F069] text-[#1A1C29] px-3 py-1 rounded-lg text-xs font-bold hover:bg-opacity-90 transition">
                                Terima
                            </button>
                        </form>
                        @else
                        <span class="text-xs text-gray-400 italic">Selesai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 text-sm italic">Belum ada pendaftaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
