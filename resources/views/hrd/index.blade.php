@extends('layouts.app')

@section('title', 'Manajemen SDM (HRD)')
@section('header_title', 'Payroll & Data Pegawai')

@section('content')
<div class="space-y-8">
    <!-- Payroll Generation -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100">
        <h2 class="text-lg font-bold text-[#1E1E2D] mb-4 flex items-center gap-2">
            <span class="w-2 h-6 bg-[#7C3AED] rounded-full"></span>
            Generate Payroll Bulanan
        </h2>
        <form action="{{ route('hrd.generatePayroll') }}" method="POST" class="flex items-end gap-4">
            @csrf
            <div class="flex-1">
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Bulan Gaji</label>
                <input type="month" name="month" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#7C3AED] outline-none text-sm" required value="{{ date('Y-m') }}">
            </div>
            <button type="submit" class="bg-[#1A1C29] text-white px-8 py-2.5 rounded-xl font-bold hover:bg-opacity-90 transition text-sm">
                Proses Payroll
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Master Salary Form -->
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 h-fit">
            <h2 class="text-lg font-bold text-[#1E1E2D] mb-4">Set Gaji Pokok</h2>
            <form action="{{ route('hrd.storeSalary') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Pegawai (Guru)</label>
                    <select name="salaryable_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#7C3AED] outline-none text-sm" required>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->user->name ?? 'GURU TANPA USER (ID: '.$teacher->id.')' }}</option>
                        @endforeach
                    </select>
                    <input type="hidden" name="salaryable_type" value="App\Models\Teacher">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Gaji Pokok</label>
                    <input type="number" name="basic_salary" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#7C3AED] outline-none text-sm" placeholder="4000000" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Tunjangan</label>
                    <input type="number" name="allowance" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#7C3AED] outline-none text-sm" placeholder="500000" required>
                </div>
                <button type="submit" class="w-full bg-[#C4F069] text-[#1A1C29] py-3 rounded-xl font-bold hover:bg-opacity-90 transition text-sm">
                    Simpan Master Gaji
                </button>
            </form>
        </div>

        <!-- Payroll History -->
        <div class="lg:col-span-2 bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-[#1E1E2D]">Riwayat Slip Gaji</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#1A1C29] text-white">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Nama Pegawai</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Bulan</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Total Bersih</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($payrolls as $p)
                        <tr class="hover:bg-gray-50 transition-colors text-sm">
                            <td class="px-6 py-4">
                                <div class="font-bold text-[#1E1E2D]">{{ $p->payrollable->user->name ?? 'Pegawai' }}</div>
                                <div class="text-[10px] text-gray-400 uppercase">{{ str_replace('App\\Models\\', '', $p->payrollable_type) }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-500 font-medium">{{ $p->month }}</td>
                            <td class="px-6 py-4 font-black text-[#1E1E2D]">Rp {{ number_format($p->net_salary, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $p->status == 'Paid' ? 'bg-[#E5F9E0] text-[#4CAF50]' : 'bg-[#FFF0E5] text-[#FF8A4C]' }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">Belum ada data payroll.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
