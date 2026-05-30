@extends('layouts.app')

@section('title', 'Login Admin - Algebra IIBS')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <a href="{{ route('welcome') }}" class="flex justify-center items-center gap-2">
                <i class="fas fa-graduation-cap text-3xl text-blue-600"></i>
                <span class="text-2xl font-bold text-blue-800">Algebra IIBS</span>
            </a>
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                Login Admin
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                Masuk ke panel administrasi pendaftaran santri
            </p>
        </div>

        <div class="card">
            <div class="card-body">
                <form class="space-y-6" action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <div>
                        <label for="email" class="form-label">
                            Email Address
                        </label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="form-input"
                               value="{{ old('email') }}"
                               placeholder="admin@algebra-iibs.sch.id">
                    </div>

                    <div>
                        <label for="password" class="form-label">
                            Password
                        </label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="form-input"
                               placeholder="•••••••••">
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember-me" name="remember" type="checkbox" 
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="remember-me" class="ml-2 block text-sm text-gray-700">
                                Remember me
                            </label>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary w-full">
                            <i class="fas fa-sign-in-alt"></i>
                            Sign in
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="text-center">
            <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
                <h4 class="font-bold text-blue-800 mb-2">
                    <i class="fas fa-info-circle"></i> Informasi Login
                </h4>
                <div class="text-sm text-gray-700 space-y-1">
                    <p><strong>Email:</strong> admin@algebra-iibs.sch.id</p>
                    <p><strong>Password:</strong> admin123</p>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('welcome') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection