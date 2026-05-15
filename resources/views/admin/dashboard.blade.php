@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('header_title', 'Admin Dashboard - Statistik Sekolah')

@push('styles')
<style>
    .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    h2 { margin-top: 0; font-weight: 600; margin-bottom: 1rem; color: #1E1E2D; }
</style>
@endpush

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-8">
    <div class="card">
        <h2>Pertumbuhan Siswa</h2>
        <canvas id="growthChart"></canvas>
    </div>
    <div class="card">
        <h2>Rasio Kelulusan</h2>
        <canvas id="graduationChart"></canvas>
    </div>
    <div class="card">
        <h2>Arus Kas (Income vs Expense)</h2>
        <canvas id="cashflowChart"></canvas>
    </div>
    <div class="card">
        <h2>Performa Absensi</h2>
        <canvas id="attendanceChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data from Laravel
    const growthData = @json($growth);
    const graduationData = @json($graduation);
    const cashflowData = @json($cashflow);
    const attendanceData = @json($attendance);

    // Growth Chart
    new Chart(document.getElementById('growthChart'), {
        type: 'line',
        data: {
            labels: growthData.map(d => d.year),
            datasets: [{ label: 'Jumlah Siswa', data: growthData.map(d => d.count), borderColor: '#4285F4', tension: 0.1 }]
        }
    });

    // Graduation Chart
    new Chart(document.getElementById('graduationChart'), {
        type: 'pie',
        data: {
            labels: graduationData.map(d => d.status),
            datasets: [{ data: graduationData.map(d => d.count), backgroundColor: ['#34A853', '#FBBC05', '#EA4335'] }]
        }
    });

    // Cashflow Chart
    new Chart(document.getElementById('cashflowChart'), {
        type: 'bar',
        data: {
            labels: cashflowData.income.map(d => d.month),
            datasets: [
                { label: 'Pendapatan', data: cashflowData.income.map(d => d.total_income), backgroundColor: '#34A853' },
                { label: 'Pengeluaran', data: cashflowData.expenses.map(d => d.total_expense), backgroundColor: '#EA4335' }
            ]
        }
    });

    // Attendance Chart
    new Chart(document.getElementById('attendanceChart'), {
        type: 'doughnut',
        data: {
            labels: attendanceData.students.map(d => d.status),
            datasets: [{ label: 'Siswa', data: attendanceData.students.map(d => d.count), backgroundColor: ['#4285F4', '#46BDC6', '#FBBC05', '#9AA0A6'] }]
        }
    });
</script>
@endpush
