@extends('layouts.app')

@section('title', 'Layanan UKS')
@section('header_title', 'Unit Kesehatan Sekolah')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Health Record Form -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-[#1E1E2D] mb-4 flex items-center gap-2">
                <span class="w-2 h-6 bg-[#4285F4] rounded-full"></span>
                Data Kesehatan Siswa
            </h2>
            <form action="{{ route('uks.storeRecord') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Siswa</label>
                    <select name="student_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4285F4] outline-none text-sm" required>
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Gol. Darah</label>
                        <input type="text" name="blood_type" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4285F4] outline-none text-sm" placeholder="A/B/O/AB">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tinggi (cm)</label>
                        <input type="number" step="0.1" name="height" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4285F4] outline-none text-sm" placeholder="170">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Berat (kg)</label>
                        <input type="number" step="0.1" name="weight" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#4285F4] outline-none text-sm" placeholder="60">
                    </div>
                </div>
                <button type="submit" class="w-full bg-[#1A1C29] text-white py-3 rounded-xl font-bold hover:bg-opacity-90 transition text-sm shadow-lg shadow-gray-200">
                    Simpan Data Master
                </button>
            </form>
        </div>

        <!-- Visit Form -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
            <h2 class="text-lg font-bold text-[#1E1E2D] mb-4 flex items-center gap-2">
                <span class="w-2 h-6 bg-[#C4F069] rounded-full"></span>
                Catat Kunjungan Sakit
            </h2>
            <form action="{{ route('uks.storeVisit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Siswa</label>
                    <select name="student_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Keluhan</label>
                        <input type="text" name="complaint" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" placeholder="Contoh: Pusing, Demam" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tindakan/Obat</label>
                        <input type="text" name="treatment" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" placeholder="Contoh: Paracetamol" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Waktu</label>
                        <input type="datetime-local" name="visit_time" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required value="{{ date('Y-m-d\TH:i') }}">
                    </div>
                </div>
                <button type="submit" class="w-full bg-[#C4F069] text-[#1A1C29] py-3 rounded-xl font-bold hover:bg-opacity-90 transition text-sm shadow-lg shadow-gray-200">
                    Catat Kunjungan
                </button>
            </form>
        </div>
    </div>

    <!-- Visit History -->
    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-bold text-[#1E1E2D]">Riwayat Kunjungan UKS</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[#1A1C29] text-white">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Keluhan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Tindakan</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-right">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($visits as $visit)
                    <tr class="hover:bg-gray-50 transition-colors text-sm">
                        <td class="px-6 py-4 font-bold text-[#1E1E2D]">{{ $visit->student->user->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $visit->complaint }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 rounded text-[10px] text-gray-500 font-medium">{{ $visit->treatment }}</span>
                        </td>
                        <td class="px-6 py-4 text-right text-gray-400 text-xs">
                            {{ \Carbon\Carbon::parse($visit->visit_time)->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Belum ada riwayat kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
