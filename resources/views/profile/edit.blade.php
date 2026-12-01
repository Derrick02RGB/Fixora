@extends('layouts.main')

@section('title', 'Pengaturan Profil - FIXORA')

@section('content')
<div class="bg-[#F5F5F7] min-h-screen py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">

        <div>
            <h1 class="text-2xl font-black text-[#1D1D1F] tracking-tight">Pengaturan Akun</h1>
            <p class="text-xs text-[#8E8E93] mt-1">Kelola informasi profil, kata sandi, dan keamanan akun Anda.</p>
        </div>

        <div class="apple-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="apple-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="apple-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</div>
@endsection
