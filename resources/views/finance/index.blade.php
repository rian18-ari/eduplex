@extends('layouts.app')

@section('title', 'Keuangan - SPP')
@section('header_title', 'Manajemen Tagihan SPP')

@section('content')
<div class="space-y-6">
    <!-- Generate Tagihan Card -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
        <h2 class="text-lg font-semibold text-[#1E1E2D] mb-4">Generate Tagihan SPP Bulanan</h2>
        <form action="{{ route('finance.generateSpp') }}" method="POST" class="flex items-end gap-4">
            @csrf
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kategori SPP</label>
                <select name="tuition_fee_id" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                    @foreach($tuitionFees as $tf)
                        <option value="{{ $tf->id }}">{{ $tf->name }} - Rp {{ number_format($tf->amount, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bulan Tagihan</label>
                <input type="month" name="month" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required value="{{ date('Y-m') }}">
            </div>
            <button type="submit" class="bg-[#1A1C29] text-white px-6 py-2.5 rounded-xl font-medium hover:bg-opacity-90 transition text-sm">
                Generate Tagihan
            </button>
        </form>
    </div>

    <!-- Invoice Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-[#1E1E2D]">Riwayat Tagihan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#1A1C29] text-white">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">No. Invoice</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Bulan</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Nominal</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($invoices as $inv)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-mono text-[#1A1C29]">{{ $inv->number }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-[#1E1E2D]">{{ $inv->student->user->name }}</div>
                            <div class="text-[10px] text-gray-400">NISN: {{ $inv->student->nisn }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $inv->month }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#1E1E2D]">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $inv->status == 'Paid' ? 'bg-[#E5F9E0] text-[#4CAF50]' : 'bg-[#FFE5E5] text-[#F26E6E]' }}">
                                {{ $inv->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400 text-sm italic">Belum ada data tagihan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
