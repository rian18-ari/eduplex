@extends('layouts.auth')

@section('title', 'PPDB Registration')

@section('content')
<div class="w-full max-w-2xl bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100 my-10">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-[#1E1E2D] mb-2">Pendaftaran Siswa Baru</h1>
        <p class="text-gray-500 text-sm">Silakan isi formulir di bawah ini dengan data yang benar.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-[#E5F9E0] border border-[#4CAF50] text-[#4CAF50] rounded-2xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('ppdb.register') }}" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5">Nama Lengkap</label>
                <input type="text" name="full_name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5">Email</label>
                <input type="email" name="email" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5">No. Telepon</label>
                <input type="text" name="phone" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5">NISN</label>
                <input type="text" name="nisn" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5">Jenis Kelamin</label>
                <select name="gender" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5">Tempat Lahir</label>
                <input type="text" name="birth_place" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5">Tanggal Lahir</label>
                <input type="date" name="birth_date" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5">Alamat Lengkap</label>
            <textarea name="address" rows="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C4F069] outline-none text-sm" required></textarea>
        </div>

        <button type="submit" class="w-full bg-[#1A1C29] text-white py-4 rounded-xl font-bold hover:bg-opacity-90 transition shadow-lg shadow-gray-200">
            Kirim Pendaftaran
        </button>
    </form>

    <div class="mt-8 text-center">
        <p class="text-sm text-gray-500">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#1A1C29] hover:underline">Masuk di sini</a></p>
    </div>
</div>
@endsection
