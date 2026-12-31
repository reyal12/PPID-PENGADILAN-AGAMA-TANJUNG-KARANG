@extends('layouts.admin')
@section('title', 'Manajemen Pengajuan Keberatan')
@section('breadcrumb', 'Admin PPID / Layanan / Keberatan')

@section('content')
<form method="GET" class="card-institutional mb-5 p-4">
    <div class="grid gap-3 sm:grid-cols-12">
        <div class="sm:col-span-6">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor keberatan, nomor permohonan, atau pemohon..." class="form-control">
        </div>
        <div class="sm:col-span-4">
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="btn-primary w-full">Filter</button>
        </div>
    </div>
</form>

<div class="card-institutional overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-surface-50 text-xs font-semibold text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3.5">No. Keberatan</th>
                    <th class="px-5 py-3.5">No. Permohonan</th>
                    <th class="px-5 py-3.5">Pemohon</th>
                    <th class="px-5 py-3.5">Alasan</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($objections as $obj)
                    <tr class="hover:bg-surface-50">
                        <td class="whitespace-nowrap px-5 py-4 font-mono text-xs font-bold text-navy-900">{{ $obj->registration_number }}</td>
                        <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-slate-600">{{ $obj->related_registration_number }}</td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-900">{{ $obj->applicant_name }}</p>
                            <p class="text-xs text-slate-500">{{ $obj->applicant_email }}</p>
                        </td>
                        <td class="max-w-xs truncate px-5 py-4 text-xs text-slate-700">{{ $obj->reason?->code }} — {{ $obj->reason?->label }}</td>
                        <td class="whitespace-nowrap px-5 py-4"><x-status-badge :status="$obj->status" /></td>
                        <td class="whitespace-nowrap px-5 py-4 text-right">
                            <a href="{{ route('admin.objections.show', $obj) }}" class="btn-outline py-1.5 text-xs">Detail &amp; Proses</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-sm text-slate-500">Belum ada pengajuan keberatan yang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $objections->links() }}</div>
@endsection
