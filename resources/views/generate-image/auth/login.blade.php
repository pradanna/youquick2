@extends('generate-image.layouts.app')

@section('title','Login Admin')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
  <div class="bg-white max-w-md w-full rounded-2xl shadow-xl border border-gray-100 p-6 space-y-4">
    <div class="flex items-center gap-2">
      <div class="w-9 h-9 bg-pink-600 rounded-xl flex items-center justify-center text-white">
        <i data-lucide="lock" class="w-5 h-5"></i>
      </div>
      <div>
        <h1 class="text-lg font-bold text-gray-900">Login Admin Titik Baliho</h1>
        <p class="text-xs text-gray-500">Masuk untuk mengelola data titik.</p>
      </div>
    </div>

    @if(session('error'))
      <div class="px-3 py-2 rounded-lg bg-red-50 text-red-700 text-xs">
        {{ session('error') }}
      </div>
    @endif

    <form method="POST" action="{{ route('generate-image.login.post') }}" class="space-y-3 text-sm">
      @csrf
      <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Username</label>
        <input name="username" class="w-full border rounded-lg px-3 py-2 text-sm" required>
      </div>
      <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Password</label>
        <input type="password" name="password" class="w-full border rounded-lg px-3 py-2 text-sm" required>
      </div>
      <p class="text-xs text-gray-500">
        Admin: <b>admin / admin123</b> &nbsp; | &nbsp;
        Super Admin: <b>superadmin / super123</b>
      </p>
      <div class="flex items-center justify-between pt-2 gap-3">
        <a href="{{ route('generate-image.form.public') }}" class="text-xs text-gray-500 hover:text-gray-700">&larr; Kembali ke form</a>
        <button type="submit"
                class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">
          Login
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
