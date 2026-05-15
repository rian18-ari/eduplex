@extends('layouts.app')

@section('title', 'My Courses')
@section('header_title', 'Learning Materials & Resources')

@section('content')
<div class="space-y-8">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#EAE6FF] flex items-center justify-center text-[#7C3AED]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Total Courses</p>
                <p class="text-xl font-bold text-[#1E1E2D]">{{ $schedules->pluck('subject_id')->unique()->count() }} Subjects</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#E5F9E0] flex items-center justify-center text-[#4CAF50]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Materials Available</p>
                <p class="text-xl font-bold text-[#1E1E2D]">{{ $materials->count() }} Files</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[#FFF0E5] flex items-center justify-center text-[#FF8A4C]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Academic Year</p>
                <p class="text-xl font-bold text-[#1E1E2D]">2023/2024</p>
            </div>
        </div>
    </div>

    <!-- Materials Section -->
    <div class="space-y-4">
        <h2 class="text-lg font-semibold text-[#1E1E2D]">Recent Materials</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($materials as $material)
            <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 flex items-start gap-4 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-2xl bg-[#1A1C29] flex items-center justify-center flex-shrink-0 text-white font-bold text-xl uppercase">
                    {{ substr($material->subject->name, 0, 1) }}
                </div>
                <div class="flex-1">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-[#1E1E2D]">{{ $material->title }}</h3>
                            <p class="text-xs text-[#7C3AED] font-semibold">{{ $material->subject->name }}</p>
                        </div>
                        <span class="text-[10px] text-gray-400 uppercase tracking-tighter">{{ $material->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2 line-clamp-2">{{ $material->description }}</p>
                    <div class="mt-4 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($material->teacher->user->name) }}&background=random" class="w-5 h-5 rounded-full" alt="">
                            <span class="text-[11px] text-gray-400">{{ $material->teacher->user->name }}</span>
                        </div>
                        <a href="#" class="text-xs font-bold text-[#1A1C29] flex items-center gap-1 hover:underline">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Download
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-gray-50 py-12 rounded-3xl border-2 border-dashed border-gray-200 text-center">
                <p class="text-gray-400 text-sm">No learning materials have been uploaded for your courses yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Subjects Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-[#1E1E2D]">My Subject Schedules</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#1A1C29] text-white">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Teacher</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Day</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($schedules as $schedule)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-[#1E1E2D]">{{ $schedule->subject->name }}</span>
                                <span class="text-xs text-gray-400">{{ $schedule->subject->code }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($schedule->teacher->user->name) }}&background=random" class="w-8 h-8 rounded-full" alt="">
                                <span class="text-sm text-gray-600 font-medium">{{ $schedule->teacher->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 font-semibold">{{ $schedule->day }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
