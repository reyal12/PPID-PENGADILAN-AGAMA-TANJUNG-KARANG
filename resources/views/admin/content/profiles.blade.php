@extends('layouts.admin')
@section('title', 'Kelola Profil PPID & Standar Layanan')
@section('breadcrumb', 'Admin PPID / Konten Website / Profil')

@section('content')
<div class="space-y-6">
    @foreach ($profiles as $profile)
        <form method="POST" action="{{ route('admin.content.profiles.update', $profile) }}" class="card-institutional p-6">
            @csrf @method('PUT')
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="font-mono text-[11px] font-semibold text-royal-600">{{ $profile->section_key }}</span>
                    <h2 class="font-heading text-base font-bold text-navy-900">{{ $profile->title }}</h2>
                </div>
                <button type="submit" class="btn-primary py-2 text-xs">Simpan Perubahan</button>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Judul Halaman</label>
                    <input name="title" type="text" value="{{ $profile->title }}" required class="form-control">
                </div>
                <div>
                    <label class="form-label">Subjudul</label>
                    <input name="subtitle" type="text" value="{{ $profile->subtitle }}" class="form-control">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Konten Resmi</label>
                    <textarea name="content" rows="5" required class="form-control">{{ $profile->content }}</textarea>
                </div>
            </div>
        </form>
    @endforeach
</div>
@endsection
