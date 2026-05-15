@extends('layouts.app')

@section('title', 'My Classes')
@section('header_title', 'Management Classes & Schedules')

@section('content')
<div class="space-y-6">
    <!-- Forms Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Add Subject Form -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-lg font-semibold text-[#1E1E2D] mb-4">Add New Subject</h2>
            <form action="{{ route('classes.storeSubject') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subject Name</label>
                    <input type="text" name="name" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" placeholder="e.g. Mathematics" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subject Code</label>
                    <input type="text" name="code" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" placeholder="e.g. MAT101" required>
                </div>
                <button type="submit" class="w-full bg-[#1A1C29] text-white py-2.5 rounded-xl font-medium hover:bg-opacity-90 transition text-sm">
                    Save Subject
                </button>
            </form>
        </div>

        <!-- Add Schedule Form -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-lg font-semibold text-[#1E1E2D] mb-4">Add New Schedule</h2>
            <form action="{{ route('classes.storeSchedule') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Class</label>
                        <select name="class_id" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <select name="subject_id" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }} ({{ $subject->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Day</label>
                    <select name="day" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Time</label>
                        <input type="time" name="start_time" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
                        <input type="time" name="end_time" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                    </div>
                </div>
                <button type="submit" class="w-full bg-[#C4F069] text-[#1A1C29] py-2.5 rounded-xl font-bold hover:bg-opacity-90 transition text-sm">
                    Save Schedule
                </button>
            </form>
        </div>
    </div>

    <!-- Schedules Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-[#1E1E2D]">My Schedules</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#1A1C29] text-white">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Class</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Day</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider">Time</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($schedules as $schedule)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-[#1E1E2D]">{{ $schedule->class->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <span class="font-semibold text-[#1A1C29]">{{ $schedule->subject->name }}</span>
                            <span class="text-xs block text-gray-400">{{ $schedule->subject->code }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $schedule->day }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('classes.attendance', $schedule->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#C4F069] text-[#1A1C29] rounded-xl text-xs font-bold hover:bg-opacity-90 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                Attendance
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400 text-sm italic">No schedules found. Start by adding one above.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
