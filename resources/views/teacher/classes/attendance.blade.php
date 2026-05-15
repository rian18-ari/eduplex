@extends('layouts.app')

@section('title', 'Class Attendance')
@section('header_title', 'Input Attendance - ' . $schedule->subject->name)

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-[#1E1E2D]">{{ $schedule->class->name }}</h2>
            <p class="text-sm text-gray-400">{{ $schedule->subject->name }} ({{ $schedule->subject->code }}) • {{ $date }}</p>
        </div>
        <a href="{{ route('classes') }}" class="text-sm text-gray-500 hover:text-[#1A1C29] flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Classes
        </a>
    </div>

    <form action="{{ route('classes.storeAttendance', $schedule->id) }}" method="POST">
        @csrf
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#1A1C29] text-white">
                        <tr>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Student Name</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($schedule->class->students as $student)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($student->user->name) }}&background=random" class="w-8 h-8 rounded-full" alt="">
                                    <span class="text-sm font-medium text-[#1E1E2D]">{{ $student->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    @php
                                        $status = $existingAttendances[$student->id]->status ?? 'Hadir';
                                    @endphp
                                    @foreach(['Hadir', 'Izin', 'Sakit', 'Alfa'] as $st)
                                    <label class="flex items-center gap-1.5 cursor-pointer">
                                        <input type="radio" name="attendances[{{ $student->id }}][status]" value="{{ $st }}" class="w-4 h-4 text-[#C4F069] focus:ring-[#C4F069]" {{ $status == $st ? 'checked' : '' }}>
                                        <span class="text-xs font-medium text-gray-600">{{ $st }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <input type="text" name="attendances[{{ $student->id }}][notes]" value="{{ $existingAttendances[$student->id]->notes ?? '' }}" class="w-full px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg focus:ring-1 focus:ring-[#C4F069] outline-none text-xs" placeholder="Optional notes...">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-[#1A1C29] text-white px-8 py-3 rounded-xl font-bold hover:bg-opacity-90 transition shadow-lg shadow-gray-200">
                    Submit Attendance
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
