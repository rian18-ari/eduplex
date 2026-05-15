@extends('layouts.app')

@section('title', 'Manajemen Asrama')
@section('header_title', 'Sistem Informasi Asrama')

@section('content')
<div class="space-y-8">
    <!-- Action Forms -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Violation Form -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-[#1E1E2D] mb-4 flex items-center gap-2">
                <span class="w-2 h-6 bg-[#F26E6E] rounded-full"></span>
                Catat Pelanggaran
            </h2>
            <form action="{{ route('dormitory.storeViolation') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Siswa</label>
                    <select name="student_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#F26E6E] outline-none text-sm" required>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->user->name }} ({{ $student->nisn }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Poin</label>
                        <input type="number" name="point" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#F26E6E] outline-none text-sm" placeholder="Contoh: 10" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tanggal</label>
                        <input type="date" name="date" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#F26E6E] outline-none text-sm" required value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Alasan Pelanggaran</label>
                    <textarea name="reason" rows="2" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#F26E6E] outline-none text-sm" placeholder="Jelaskan jenis pelanggaran..." required></textarea>
                </div>
                <button type="submit" class="w-full bg-[#1A1C29] text-white py-3 rounded-xl font-bold hover:bg-opacity-90 transition text-sm shadow-lg shadow-gray-200">
                    Simpan Pelanggaran
                </button>
            </form>
        </div>

        <!-- Permit Form -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-[#1E1E2D] mb-4 flex items-center gap-2">
                <span class="w-2 h-6 bg-[#C4F069] rounded-full"></span>
                Izin Keluar Asrama
            </h2>
            <form action="{{ route('dormitory.storePermit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Siswa</label>
                    <select name="student_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->user->name }} ({{ $student->nisn }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Waktu Keluar</label>
                    <input type="datetime-local" name="out_time" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required value="{{ date('Y-m-d\TH:i') }}">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Keperluan</label>
                    <textarea name="reason" rows="2" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" placeholder="Alasan izin keluar..." required></textarea>
                </div>
                <button type="submit" class="w-full bg-[#C4F069] text-[#1A1C29] py-3 rounded-xl font-bold hover:bg-opacity-90 transition text-sm shadow-lg shadow-gray-200">
                    Ajukan Izin
                </button>
            </form>
        </div>
    </div>

    <!-- Data Tables -->
    <div class="grid grid-cols-1 gap-8">
        <!-- Permits Table -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-[#1E1E2D]">Daftar Izin Aktif</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#1A1C29] text-white">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Siswa</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Waktu Keluar</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($permits as $permit)
                        <tr class="hover:bg-gray-50 transition-colors text-sm">
                            <td class="px-6 py-4 font-bold text-[#1E1E2D]">{{ $permit->student->user->name }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ \Carbon\Carbon::parse($permit->out_time)->format('d M, H:i') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $permit->status == 'Approved' ? 'bg-[#E5F9E0] text-[#4CAF50]' : 'bg-[#FFF0E5] text-[#FF8A4C]' }}">
                                    {{ $permit->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($permit->status == 'Pending')
                                <form action="{{ route('dormitory.approvePermit', $permit->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-[#C4F069] text-[#1A1C29] px-4 py-1.5 rounded-lg text-xs font-bold hover:bg-opacity-90 transition">Setujui</button>
                                </form>
                                @else
                                <span class="text-xs text-gray-400 italic">Oleh: {{ $permit->approvedBy->name ?? '-' }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Tidak ada data izin.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Violations Table -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-[#1E1E2D]">Riwayat Pelanggaran</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#1A1C29] text-white">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Siswa</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Poin</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Alasan</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($violations as $v)
                        <tr class="hover:bg-gray-50 transition-colors text-sm">
                            <td class="px-6 py-4 font-bold text-[#1E1E2D]">{{ $v->student->user->name }}</td>
                            <td class="px-6 py-4 text-[#F26E6E] font-black">{{ $v->point }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $v->reason }}</td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ $v->date }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Belum ada pelanggaran tercatat. ✨</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
