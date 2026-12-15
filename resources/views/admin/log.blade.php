@extends('layouts.admin')

@section('title', 'Log Aktivitas Admin — Bintang Rental')
@section('page_title', 'Log Aktivitas Admin')
@section('page_subtitle', 'Rekam jejak seluruh aktivitas login, tambah, edit, ubah status, dan hapus pada tabel admin_logs')

@section('content')
  <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant overflow-hidden">
    <div class="p-5 border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="font-headline font-bold text-base">Riwayat Aktivitas ({{ $logs->count() }} Terbaru)</h2>
        <p class="text-xs text-light-on-surface-variant">Tabel: <code class="font-mono">admin_logs</code></p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        @foreach(['all' => 'Semua', 'Login' => 'Login', 'Logout' => 'Logout', 'Tambah' => 'Tambah', 'Edit' => 'Edit', 'Status' => 'Status', 'Hapus' => 'Hapus'] as $key => $label)
          <a href="{{ route('admin.log', ['action' => $key]) }}" class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $actionFilter === $key ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant hover:text-light-on-surface' }}">
            {{ $label }}
          </a>
        @endforeach
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-sm">
        <thead>
          <tr class="bg-light-surface-container-low border-b border-light-outline-variant text-xs font-semibold text-light-on-surface-variant uppercase">
            <th class="p-4">Waktu</th>
            <th class="p-4">Admin</th>
            <th class="p-4">Aksi</th>
            <th class="p-4">Modul</th>
            <th class="p-4">Keterangan Aktivitas</th>
            <th class="p-4">IP Address</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant">
          @forelse($logs as $log)
            @php
              $badgeClass = match ($log->action) {
                'Tambah' => 'bg-success-container text-on-success-container',
                'Edit', 'Status' => 'bg-warning-container text-on-warning-container',
                'Hapus' => 'bg-light-error-container text-light-on-error-container',
                default => 'bg-light-surface-container text-light-on-surface',
              };
            @endphp
            <tr class="hover:bg-light-surface-container-low/40">
              <td class="p-4 font-mono text-xs whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
              <td class="p-4 font-semibold text-xs whitespace-nowrap">{{ $log->admin_name }}</td>
              <td class="p-4">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                  {{ $log->action }}
                </span>
              </td>
              <td class="p-4 text-xs font-semibold text-light-on-surface-variant whitespace-nowrap">{{ $log->module }}</td>
              <td class="p-4 text-xs text-light-on-surface">{{ $log->description }}</td>
              <td class="p-4 font-mono text-xs text-light-on-surface-variant whitespace-nowrap">{{ $log->ip_address ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="p-8 text-center text-sm text-light-on-surface-variant">Belum ada aktivitas admin yang tercatat.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
