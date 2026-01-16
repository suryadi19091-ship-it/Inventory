@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
<div class="max-w-4xl">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Profile Information -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900 flex items-center">
                    <i class="bi bi-person text-indigo-600 mr-2"></i>Informasi Profil
                </h5>
            </div>
            <div class="p-5 sm:p-6">
                <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-500 @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="bi bi-clock-history mr-2"></i>
                            <span>Terdaftar sejak: {{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-medium transition-colors flex items-center justify-center">
                        <i class="bi bi-check-lg mr-2"></i>Simpan Profil
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Change Password -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900 flex items-center">
                    <i class="bi bi-shield-lock text-indigo-600 mr-2"></i>Ubah Password
                </h5>
            </div>
            <div class="p-5 sm:p-6">
                <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini <span class="text-red-500">*</span></label>
                        <input type="password" name="current_password" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('current_password') border-red-500 @enderror" required>
                        @error('current_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('password') border-red-500 @enderror" required>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter, kombinasi huruf besar, kecil, dan angka</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>
                    
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                        <div class="flex items-start text-sm text-amber-800">
                            <i class="bi bi-exclamation-triangle mr-2 mt-0.5"></i>
                            <span>Setelah mengubah password, Anda akan tetap login. Pastikan mengingat password baru Anda.</span>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-medium transition-colors flex items-center justify-center">
                        <i class="bi bi-key mr-2"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Security Info -->
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 sm:px-6 py-4 border-b border-gray-100">
            <h5 class="font-semibold text-gray-900 flex items-center">
                <i class="bi bi-shield-check text-emerald-600 mr-2"></i>Keamanan Akun
            </h5>
        </div>
        <div class="p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 bg-gray-50 rounded-xl">
                    <div class="flex items-center mb-2">
                        <i class="bi bi-check-circle-fill text-emerald-500 mr-2"></i>
                        <span class="font-medium text-gray-900">Email Verified</span>
                    </div>
                    <p class="text-sm text-gray-500">Akun Anda sudah terverifikasi</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <div class="flex items-center mb-2">
                        <i class="bi bi-clock text-indigo-500 mr-2"></i>
                        <span class="font-medium text-gray-900">Session Timeout</span>
                    </div>
                    <p class="text-sm text-gray-500">2 jam tidak aktif = logout otomatis</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-xl">
                    <div class="flex items-center mb-2">
                        <i class="bi bi-shield-lock text-indigo-500 mr-2"></i>
                        <span class="font-medium text-gray-900">Password Encrypted</span>
                    </div>
                    <p class="text-sm text-gray-500">Password di-hash dengan bcrypt</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
