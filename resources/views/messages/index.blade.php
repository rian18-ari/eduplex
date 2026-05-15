@extends('layouts.app')

@section('title', 'Messages')
@section('header_title', 'Eduplex Messenger')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-[calc(100vh-12rem)]">
    <!-- Contacts Sidebar -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 flex flex-col">
        <div class="p-6 border-b border-gray-100">
            <h2 class="font-bold text-[#1E1E2D]">Kontak</h2>
        </div>
        <div class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar">
            @forelse($contacts as $contact)
            <button onclick="document.getElementById('receiver_id').value = '{{ $contact->id }}'; document.getElementById('chat_with').innerText = '{{ $contact->name }}';" class="w-full flex items-center gap-3 p-3 rounded-2xl hover:bg-gray-50 transition-colors text-left group">
                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white shadow-sm">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($contact->name) }}&background=random" alt="">
                </div>
                <div>
                    <p class="text-sm font-bold text-[#1E1E2D] group-hover:text-[#1A1C29]">{{ $contact->name }}</p>
                    <p class="text-[10px] text-gray-400 capitalize">{{ $contact->role }}</p>
                </div>
            </button>
            @empty
            <p class="text-xs text-gray-400 text-center py-10 italic">Belum ada kontak tersedia.</p>
            @endforelse
        </div>
    </div>

    <!-- Chat Area -->
    <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 flex flex-col overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
            <div>
                <span class="text-xs text-gray-400 block uppercase tracking-wider">Chat with</span>
                <h2 id="chat_with" class="font-bold text-[#1E1E2D]">Pilih kontak untuk memulai chat</h2>
            </div>
        </div>

        <!-- Messages History -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4 custom-scrollbar bg-[#F6F7FA]/30">
            @forelse($messages as $msg)
            <div class="flex {{ $msg->sender_id == auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%] {{ $msg->sender_id == auth()->id() ? 'bg-[#1A1C29] text-white rounded-t-2xl rounded-bl-2xl' : 'bg-white border border-gray-100 text-[#1E1E2D] rounded-t-2xl rounded-br-2xl' }} p-4 shadow-sm">
                    <p class="text-sm">{{ $msg->content }}</p>
                    <span class="text-[10px] {{ $msg->sender_id == auth()->id() ? 'text-gray-400' : 'text-gray-400' }} block mt-2 text-right">
                        {{ $msg->created_at->format('H:i') }} • {{ $msg->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
            @empty
            <div class="h-full flex items-center justify-center">
                <p class="text-sm text-gray-400 italic">Riwayat pesan akan muncul di sini.</p>
            </div>
            @endforelse
        </div>

        <!-- Message Input -->
        <div class="p-6 border-t border-gray-100">
            <form action="{{ route('messages.store') }}" method="POST" class="flex gap-4">
                @csrf
                <input type="hidden" name="receiver_id" id="receiver_id">
                <input type="text" name="content" class="flex-1 px-6 py-3 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" placeholder="Tulis pesan..." required>
                <button type="submit" class="bg-[#C4F069] text-[#1A1C29] px-6 py-3 rounded-2xl font-bold hover:bg-opacity-90 transition shadow-sm">
                    Kirim
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
