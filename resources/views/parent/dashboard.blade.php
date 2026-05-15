@extends('layouts.app')

@section('title', 'Parent Dashboard')
@section('header_title', 'Monitoring Akademik Anak')

@section('content')
<div class="space-y-8">
    @foreach($summaries as $summary)
    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-3xl overflow-hidden border-4 border-white shadow-md">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($summary['student']->user->name) }}&background=random" class="w-full h-full object-cover" alt="">
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-[#1E1E2D]">{{ $summary['student']->user->name }}</h2>
                    <p class="text-sm text-gray-400">NISN: {{ $summary['student']->nisn }} • Kelas: {{ $summary['student']->class->name }}</p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('messages') }}" class="px-5 py-2.5 bg-[#1A1C29] text-white rounded-xl text-xs font-bold hover:bg-opacity-90 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    Hubungi Wali Kelas
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Stats Column -->
            <div class="space-y-6">
                <h3 class="font-bold text-[#1E1E2D] flex items-center gap-2">
                    <span class="w-1.5 h-4 bg-[#C4F069] rounded-full"></span>
                    Statistik Kehadiran
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    @php
                        $attendance = $summary['attendance_stats'];
                        $stats = [
                            ['label' => 'Hadir', 'val' => $attendance['Hadir'] ?? 0, 'bg' => '#E5F9E0', 'text' => '#4CAF50'],
                            ['label' => 'Izin', 'val' => $attendance['Izin'] ?? 0, 'bg' => '#EAE6FF', 'text' => '#7C3AED'],
                            ['label' => 'Sakit', 'val' => $attendance['Sakit'] ?? 0, 'bg' => '#FFF0E5', 'text' => '#FF8A4C'],
                            ['label' => 'Alfa', 'val' => $attendance['Alfa'] ?? 0, 'bg' => '#FFE5E5', 'text' => '#F26E6E'],
                        ];
                    @endphp
                    @foreach($stats as $s)
                    <div class="p-4 rounded-2xl border border-gray-100 flex flex-col items-center justify-center text-center" style="background-color: {{ $s['bg'] }}10">
                        <span class="text-2xl font-black" style="color: {{ $s['text'] }}">{{ $s['val'] }}</span>
                        <span class="text-[10px] uppercase font-bold text-gray-400 mt-1">{{ $s['label'] }}</span>
                    </div>
                    @endforeach
                </div>

                <h3 class="font-bold text-[#1E1E2D] flex items-center gap-2 mt-8">
                    <span class="w-1.5 h-4 bg-[#FF8A4C] rounded-full"></span>
                    Tagihan SPP Belum Lunas
                </h3>
                <div class="space-y-3">
                    @forelse($summary['unpaid_invoices'] as $inv)
                    <div class="p-4 rounded-2xl border border-dashed border-[#F26E6E] bg-[#FFE5E5]05 flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-[#1E1E2D]">{{ $inv->month }}</p>
                            <p class="text-[10px] text-gray-400 uppercase">{{ $inv->tuitionFee->name }}</p>
                        </div>
                        <span class="text-sm font-black text-[#F26E6E]">Rp {{ number_format($inv->amount, 0, ',', '.') }}</span>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 italic">Semua tagihan sudah lunas. ✨</p>
                    @endforelse
                </div>
            </div>

            <!-- Grades Column -->
            <div class="lg:col-span-2">
                <h3 class="font-bold text-[#1E1E2D] flex items-center gap-2 mb-6">
                    <span class="w-1.5 h-4 bg-[#7C3AED] rounded-full"></span>
                    Riwayat Nilai Terbaru
                </h3>
                <div class="bg-gray-50/50 rounded-3xl overflow-hidden border border-gray-100">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                <th class="px-6 py-4">Mata Pelajaran</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4 text-right">Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($summary['grades'] as $grade)
                            <tr class="text-sm hover:bg-white transition-colors">
                                <td class="px-6 py-4 font-bold text-[#1E1E2D]">{{ $grade->subject->name }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500 capitalize">{{ $grade->type ?? 'Tugas' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <span class="px-3 py-1 rounded-lg font-black {{ $grade->score >= 75 ? 'text-[#4CAF50] bg-[#E5F9E0]' : 'text-[#F26E6E] bg-[#FFE5E5]' }}">
                                        {{ $grade->score }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-xs text-gray-400 italic">Belum ada data nilai yang diinput.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
