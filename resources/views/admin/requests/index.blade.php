@extends('layouts.admin')
@section('title', 'Manajemen Permohonan Informasi')
@section('breadcrumb', 'Admin PPID / Layanan / Permohonan')

@section('content')
<form method="GET" class="card-institutional mb-5 p-4">
    <div class="grid gap-3 sm:grid-cols-12">
        <div class="sm:col-span-6">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor registrasi, nama pemohon, email, atau subjek..." class="form-control">
        </div>
        <div class="sm:col-span-4">
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2 sm:col-span-2">
            <button type="submit" class="btn-primary flex-1">Filter</button>
            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.requests.index') }}" class="btn-outline px-3">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="card-institutional overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-surface-50 text-xs font-semibold text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3.5">No. Registrasi</th>
                    <th class="px-5 py-3.5">Pemohon</th>
                    <th class="px-5 py-3.5">Subjek Informasi</th>
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($requests as $item)
                    <tr class="hover:bg-surface-50">
                        <td class="whitespace-nowrap px-5 py-4 font-mono text-xs font-bold text-navy-900">{{ $item->registration_number }}</td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-900">{{ $item->applicant?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $item->applicant?->email }} &bull; {{ $item->applicant?->phone }}</p>
                        </td>
                        <td class="max-w-xs px-5 py-4 text-xs text-slate-700">{{ $item->request_subject }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="whitespace-nowrap px-5 py-4"><x-status-badge :status="$item->status" /></td>
                        <td class="whitespace-nowrap px-5 py-4 text-right">
                            <a href="{{ route('admin.requests.show', $item) }}" class="btn-outline py-1.5 text-xs">Detail &amp; Proses</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-sm text-slate-500">Belum ada permohonan informasi yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $requests->links() }}</div>
@endsection
