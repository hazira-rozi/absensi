@extends('layouts.admin')

@section('title', 'Dashboard Presensi')

@section('content')
<div class="container-fluid px-4">
  <h1 class="mt-4">📊 Rekap Presensi Hari Ini</h1>
  <p class="text-muted">Tanggal: {{ $today->format('d M Y') }}</p>

  <!-- Summary Cards -->
  <div class="row mb-4">
    <div class="col-xl-3 col-md-6">
      <div class="card bg-primary text-white mb-4">
        <div class="card-body">Total Kehadiran</div>
        <div class="card-footer d-flex align-items-center justify-content-between">
          <h4 class="m-0">{{ $total }}</h4>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-md-6">
      <div class="card bg-success text-white mb-4">
        <div class="card-body">Sudah Datang</div>
        <div class="card-footer d-flex align-items-center justify-content-between">
          <h4 class="m-0">{{ $arrived }}</h4>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-md-6">
      <div class="card bg-warning text-white mb-4">
        <div class="card-body">Sudah Pulang</div>
        <div class="card-footer d-flex align-items-center justify-content-between">
          <h4 class="m-0">{{ $left }}</h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Attendance Table -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header bg-secondary text-white">
      <i class="fas fa-users me-1"></i>
      Daftar Kehadiran
    </div>
    <div class="card-body">
      <table class="table table-striped table-bordered text-center align-middle">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Peran</th>
            <th>Device ID</th>
            <th>Jam Datang</th>
            <th>Jam Pulang</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($presences as $i => $p)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td>{{ $p->user->name }}</td>
              <td>{{ ucfirst($p->user->role ?? '-') }}</td>
              <td>{{ $p->device_id ?? '-' }}</td>
              <td>{{ $p->arrived_at ?? '-' }}</td>
              <td>{{ $p->left_at ?? '-' }}</td>
              <td>
                @if ($p->left_at)
                  <span class="badge bg-success">Selesai</span>
                @elseif ($p->arrived_at)
                  <span class="badge bg-warning text-dark">Hadir</span>
                @else
                  <span class="badge bg-secondary">Belum Hadir</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-muted">Belum ada data presensi hari ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
