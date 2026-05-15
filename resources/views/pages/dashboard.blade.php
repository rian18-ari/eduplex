@extends('layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Welcome back ' . auth()->user()->name . ' 👋')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <!-- Left Column (Span 2) -->
    <div class="xl:col-span-2 space-y-6">
        
        <!-- New Courses Section -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-[#1E1E2D]">New Courses</h2>
                <a href="#" class="text-sm text-gray-400 hover:text-gray-600 underline">View All</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @php
                    $colors = [
                        ['bg' => '#FFF0E5', 'text' => '#FF8A4C', 'icon' => '<span class="text-[#FF8A4C] text-lg font-bold">@</span>'],
                        ['bg' => '#E5F9E0', 'text' => '#4CAF50', 'icon' => '<svg class="w-5 h-5 text-[#4CAF50]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>'],
                        ['bg' => '#EAE6FF', 'text' => '#7C3AED', 'icon' => '<svg class="w-5 h-5 text-[#7C3AED]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>']
                    ];
                @endphp
                @forelse($subjects ?? [] as $index => $subject)
                <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 flex flex-col justify-between h-40">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0" style="background-color: {{ $colors[$index % 3]['bg'] }}">
                            {!! $colors[$index % 3]['icon'] !!}
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#1E1E2D] text-sm">{{ $subject->name }}</h3>
                            <p class="text-xs text-gray-400 mt-1">{{ $subject->code }}</p>
                        </div>
                    </div>
                    <div class="flex justify-between items-end mt-4">
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider mb-1">Rate</p>
                            <p class="text-xs font-semibold flex items-center gap-1"><span class="text-yellow-400">★</span> 4.8</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider mb-1">Type</p>
                            <p class="text-xs font-semibold">Course</p>
                        </div>
                    </div>
                </div>
                @empty
                    <p class="text-gray-400 text-sm">No courses available.</p>
                @endforelse
            </div>
        </div>

        <!-- Middle Section: Hours Activity & Daily Schedule -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Hours Activity -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col h-72 relative">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-lg font-semibold text-[#1E1E2D] mb-1">Hours Activity</h2>
                        <p class="text-xs text-gray-400 flex items-center gap-1"><svg class="w-3 h-3 text-[#C4F069]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> <span class="text-[#4CAF50] font-semibold">+3%</span> Increase than last week</p>
                    </div>
                    <select class="bg-gray-50 border-none text-xs rounded-full py-1.5 px-3 outline-none text-gray-500 appearance-none">
                        <option>Weekly</option>
                    </select>
                </div>
                
                <div class="flex-1 flex items-end justify-between px-2 pt-4 relative">
                    <!-- Y Axis Labels -->
                    <div class="absolute left-0 top-0 bottom-6 flex flex-col justify-between text-[10px] text-gray-400 h-full">
                        <span>8h</span>
                        <span>6h</span>
                        <span>4h</span>
                        <span>2h</span>
                        <span>1h</span>
                    </div>
                    
                    <div class="ml-6 flex-1 flex justify-between items-end h-full w-full pb-6">
                        <!-- Bars -->
                        <div class="w-1.5 bg-[#1A1C29] rounded-full h-[60%] relative group">
                            <span class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 text-[10px] text-gray-400">Su</span>
                        </div>
                        <div class="w-1.5 bg-[#1A1C29] rounded-full h-[40%] relative group">
                            <span class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 text-[10px] text-gray-400">Mo</span>
                        </div>
                        <div class="w-1.5 bg-[#1A1C29] rounded-full h-[80%] relative group">
                            <span class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 text-[10px] text-gray-400">Tu</span>
                        </div>
                        <!-- Active Bar -->
                        <div class="w-2 bg-[#C4F069] rounded-full h-[95%] relative group">
                            <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-[#1A1C29] text-white text-[10px] py-1 px-2 rounded-lg whitespace-nowrap shadow-lg flex items-center gap-2">
                                <div>
                                    <p class="font-semibold text-white">6h 45 min</p>
                                    <p class="text-gray-400 text-[8px]">5 Jan 2023</p>
                                </div>
                            </div>
                            <span class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 text-[10px] text-[#1E1E2D] font-semibold">We</span>
                        </div>
                        <div class="w-1.5 bg-[#1A1C29] rounded-full h-[50%] relative group">
                            <span class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 text-[10px] text-gray-400">Th</span>
                        </div>
                        <div class="w-1.5 bg-[#1A1C29] rounded-full h-[30%] relative group">
                            <span class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 text-[10px] text-gray-400">Fr</span>
                        </div>
                        <div class="w-1.5 bg-[#1A1C29] rounded-full h-[60%] relative group">
                            <span class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 text-[10px] text-gray-400">Sa</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daily Schedule -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex flex-col h-72">
                <h2 class="text-lg font-semibold text-[#1E1E2D] mb-4">Daily Schedule</h2>
                <div class="flex-1 overflow-y-auto space-y-4 custom-scrollbar pr-2">
                    @forelse($schedules ?? [] as $index => $schedule)
                    <div class="flex items-center justify-between hover:bg-gray-50 p-2 -mx-2 rounded-xl cursor-pointer transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background-color: {{ $colors[$index % 3]['bg'] ?? '#E8F0FE' }}">
                                {!! $colors[$index % 3]['icon'] ?? '<span class="text-[#4285F4] text-lg font-bold font-serif">A</span>' !!}
                            </div>
                            <div>
                                <h3 class="font-semibold text-[#1E1E2D] text-sm">{{ $schedule->subject->name ?? 'Subject' }}</h3>
                                <p class="text-xs text-gray-400">{{ $schedule->day }} • {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                    @empty
                        <p class="text-gray-400 text-xs">No daily schedule found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Course You're Taking -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-[#1E1E2D]">Course You're Taking</h2>
                <div class="flex items-center gap-3">
                    <select class="bg-transparent border-none text-xs outline-none text-gray-500">
                        <option>Active</option>
                    </select>
                    <button class="w-6 h-6 rounded-full bg-[#C4F069] flex items-center justify-center shadow-sm">
                        <svg class="w-3 h-3 text-[#1A1C29]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($subjects ?? [] as $index => $subject)
                <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center" style="background-color: {{ $colors[$index % 3]['bg'] ?? '#EAE6FF' }}; color: {{ $colors[$index % 3]['text'] ?? '#7C3AED' }}">
                            {!! $colors[$index % 3]['icon'] ?? '' !!}
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#1E1E2D] text-sm">{{ $subject->name }}</h3>
                            <div class="flex items-center gap-2 mt-1">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($subject->name) }}&background=random" class="w-4 h-4 rounded-full" alt="{{ $subject->name }}">
                                <p class="text-[11px] text-gray-400">Teacher Name</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-gray-400 mb-1">Remaining</p>
                        <p class="text-xs font-semibold">{{ rand(1, 20) }}h {{ rand(10, 59) }} min</p>
                    </div>
                    <div class="w-12 h-12">
                        @php $progress = rand(30, 90); @endphp
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-gray-100" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-[#C4F069]" stroke-dasharray="{{ $progress }}, 100" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <text x="18" y="22" font-family="Outfit" font-size="10" font-weight="600" text-anchor="middle" fill="#1E1E2D">{{ $progress }}%</text>
                        </svg>
                    </div>
                </div>
                @empty
                    <p class="text-gray-400 text-xs">You are not taking any courses right now.</p>
                @endforelse
            </div>
        </div>

        @if(auth()->user()->role == 'siswa')
        <!-- Financial Status -->
        <div class="mt-8">
            <h2 class="text-lg font-semibold text-[#1E1E2D] mb-4">Status Pembayaran SPP</h2>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Bulan</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Nominal</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($invoices ?? [] as $inv)
                        <tr>
                            <td class="px-6 py-4 text-xs font-medium text-[#1E1E2D]">{{ $inv->month }}</td>
                            <td class="px-6 py-4 text-xs font-bold text-[#1E1E2D]">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $inv->status == 'Paid' ? 'bg-[#E5F9E0] text-[#4CAF50]' : 'bg-[#FFE5E5] text-[#F26E6E]' }}">
                                    {{ $inv->status == 'Paid' ? 'Lunas' : 'Tunggakan' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-xs text-gray-400">Belum ada tagihan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
        
    </div>

    <!-- Right Column (Span 1) -->
    <div class="space-y-6">
        
        <!-- Go Premium Card -->
        <div class="bg-[#1A1C29] p-6 rounded-3xl relative overflow-hidden text-white flex flex-col justify-between h-52">
            <div class="relative z-10 w-2/3">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                    <span class="text-sm font-semibold tracking-wide">Eduplex</span>
                </div>
                <h2 class="text-xl font-bold mb-2">Go Premium</h2>
                <p class="text-xs text-gray-400 mb-4 leading-relaxed">Explore 25k+ courses with lifetime membership</p>
                <button class="bg-[#C4F069] text-[#1A1C29] text-xs font-semibold py-2.5 px-4 rounded-full shadow-md hover:bg-opacity-90 transition">
                    Get Access
                </button>
            </div>
            
            <!-- Abstract shapes / illustration -->
            <div class="absolute right-0 bottom-0 w-32 h-40 opacity-80 z-0">
                <div class="w-16 h-24 bg-[#7C3AED] rounded-tl-full rounded-tr-full absolute bottom-4 right-8"></div>
                <div class="w-12 h-12 bg-white rounded-full absolute bottom-16 right-4 blur-sm opacity-20"></div>
                <div class="w-8 h-20 bg-[#F26E6E] absolute bottom-2 right-6 rounded-full transform rotate-12"></div>
                <div class="w-10 h-10 bg-[#FF8A4C] rounded-full absolute bottom-10 right-20"></div>
            </div>
        </div>

        <!-- Calendar -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-sm text-[#1E1E2D]">Jadwal Ujian & Acara</h3>
                <span class="text-[10px] text-gray-400 font-bold uppercase">{{ now()->format('F, Y') }}</span>
            </div>
            
            <div class="space-y-4">
                @forelse($exams ?? [] as $exam)
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-10 h-10 rounded-2xl bg-[#FFE5E5] text-[#F26E6E] flex flex-col items-center justify-center flex-shrink-0 group-hover:bg-[#F26E6E] group-hover:text-white transition-colors">
                        <span class="text-xs font-black">{{ \Carbon\Carbon::parse($exam->start_time)->format('d') }}</span>
                        <span class="text-[8px] font-bold uppercase">{{ \Carbon\Carbon::parse($exam->start_time)->format('M') }}</span>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-[#1E1E2D]">{{ $exam->title }}</h4>
                        <p class="text-[10px] text-gray-400">{{ $exam->subject->name }} • {{ \Carbon\Carbon::parse($exam->start_time)->format('H:i') }}</p>
                    </div>
                </div>
                @empty
                <div class="py-4 text-center">
                    <p class="text-[10px] text-gray-400 italic">Tidak ada jadwal ujian terdekat.</p>
                </div>
                @endforelse
            </div>
            
            <button class="w-full mt-6 py-3 bg-gray-50 border border-gray-100 rounded-2xl text-[10px] font-bold text-gray-400 hover:bg-[#C4F069] hover:text-[#1A1C29] hover:border-[#C4F069] transition-all uppercase tracking-widest">
                Lihat Kalender Lengkap
            </button>
        </div>

        <!-- Assignments -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-[#1E1E2D]">Assignments</h2>
                <button class="w-6 h-6 rounded-full bg-[#C4F069] flex items-center justify-center shadow-sm">
                    <svg class="w-3 h-3 text-[#1A1C29]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </button>
            </div>

            <div class="space-y-3">
                @forelse($assignments ?? [] as $index => $assignment)
                <div class="bg-white p-4 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background-color: {{ $colors[$index % 3]['bg'] ?? '#EAE6FF' }}; color: {{ $colors[$index % 3]['text'] ?? '#7C3AED' }}">
                            {!! $colors[$index % 3]['icon'] ?? '' !!}
                        </div>
                        <div>
                            <h3 class="font-semibold text-[#1E1E2D] text-xs">{{ $assignment->title }}</h3>
                            <p class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($assignment->deadline)->format('d F, h:i A') }}</p>
                        </div>
                    </div>
                    @php
                        $isPast = \Carbon\Carbon::parse($assignment->deadline)->isPast();
                        $status = $isPast ? 'Completed' : 'In progress';
                        $statusClass = $isPast ? 'bg-[#E5F9E0] text-[#4CAF50]' : 'bg-[#EAE6FF] text-[#7C3AED]';
                    @endphp
                    <span class="{{ $statusClass }} text-[10px] font-semibold px-2.5 py-1 rounded-full">{{ $status }}</span>
                </div>
                @empty
                    <p class="text-gray-400 text-xs">No assignments found.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
