<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Service Desk - Panel Administrator</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('admin-assets/style.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="{{ asset('admin-assets/app.js') }}" defer></script>
</head>
<body>

  <header class="admin-topbar">
    <div class="topbar-left">
      <div class="top-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" placeholder="Cari tiket, aset, pelapor...">
      </div>
    </div>

    <div class="topbar-right">
      <a href="{{ route('ajukan') }}" class="quick-btn">
        <span>Buat Tiket</span>
      </a>

      <details class="admin-profile-dropdown">
        <summary class="admin-pill">
          <div class="admin-avatar">AD</div>
          <div class="admin-info">
            <div class="admin-name">{{ Auth::user()->name ?? 'Administrator' }}</div>
            <div class="admin-role">Super-Admin</div>
          </div>
          <span class="admin-arrow">&#9662;</span>
        </summary>
        <div class="admin-profile-menu">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="admin-logout-btn">
              <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
            </button>
          </form>
        </div>
      </details>
    </div>
  </header>

  <div class="admin-wrapper">
    <aside class="admin-sidebar">
      <div class="sidebar-section">
        <div class="section-title">Menu Utama</div>
        <ul class="sidebar-menu">
          <li class="menu-item active">
            <a href="{{ route('admin.dashboard') }}">
              <i class="fa-solid fa-table-cells-large"></i>
              <span>Dashboard</span>
            </a>
          </li>
          <li class="menu-item">
            <a href="{{ route('admin.tiket') }}">
              <i class="fa-solid fa-ticket"></i>
              <span>Tiket & Insiden</span>
            </a>
          </li>
        </ul>
      </div>

      <div class="sidebar-section">
        <div class="section-title">Administrasi</div>
        <ul class="sidebar-menu">
          <li class="menu-item">
            <a href="{{ route('admin.pengguna') }}">
              <i class="fa-solid fa-users"></i>
              <span>Pengguna & Teknisi</span>
            </a>
          </li>
        </ul>
      </div>
    </aside>

    <main class="admin-content">
      <div class="breadcrumb-row">
        <div>
          <div class="breadcrumb-links"><a href="{{ route('admin.dashboard') }}">Home</a> / Assistance / Tickets</div>
          <h1 class="breadcrumb-title">Manajemen Tiket Layanan</h1>
        </div>
      </div>

      <div class="metrics-grid">
        <div class="metric-card">
          <div class="metric-info">
            <h4>Total Tiket</h4>
            <div class="metric-num">{{ $pengaduans->count() }}</div>
          </div>
        </div>

        <div class="metric-card">
          <div class="metric-info">
            <h4>Tiket Baru</h4>
            <div class="metric-num">{{ $pengaduans->whereIn('status', ['Baru', 'Menunggu'])->count() }}</div>
          </div>
        </div>

        <div class="metric-card">
          <div class="metric-info">
            <h4>Sedang Diproses</h4>
            <div class="metric-num">{{ $pengaduans->whereIn('status', ['Diterima', 'Direncanakan', 'Diproses'])->count() }}</div>
          </div>
        </div>

        <div class="metric-card">
          <div class="metric-info">
            <h4>Selesai / Teratasi</h4>
            <div class="metric-num">{{ $pengaduans->whereIn('status', ['Solved', 'Closed', 'Selesai'])->count() }}</div>
          </div>
        </div>
      </div>

      <div class="panel-card">
        <div class="panel-header">
          <div class="panel-title">
            <span>Daftar Tiket Pengaduan Masuk</span>
          </div>

          <div class="panel-filter-bar">
            <select class="filter-select">
              <option value="">Status: Semua</option>
              <option value="Baru">Baru</option>
              <option value="Diterima">Diterima</option>
              <option value="Direncanakan">Direncanakan</option>
              <option value="Diproses">Diproses</option>
              <option value="Ditunda">Ditunda</option>
              <option value="Solved">Solved</option>
              <option value="Closed">Closed</option>
            </select>

            <select class="filter-select">
              <option value="">Tipe: Semua</option>
              <option value="incident">Incident</option>
              <option value="request">Request</option>
            </select>

            <button class="btn-secondary">Terapkan Filter</button>
            <button type="button" class="btn-danger-bulk" id="btn-bulk-delete" style="display: none;">
              <i class="fa-solid fa-trash"></i> Hapus
            </button>
          </div>
        </div>

        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th style="width: 30px;"><input type="checkbox"></th>
                <th>ID Tiket</th>
                <th>Judul / Masalah</th>
                <th>Tipe</th>
                <th>Urgensi</th>
                <th>Pelapor</th>
                <th>Ruang / Lokasi</th>
                <th>Status</th>
                <th>Waktu Masuk</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($pengaduans as $tiket)
              <tr>
                <td><input type="checkbox" value="{{ $tiket->nomor_tiket }}"></td>
                <td>
                  <span class="ticket-code" style="color: #1e293b; text-decoration: none;">
                    {{ $tiket->nomor_tiket }}
                  </span>
                </td>
                <td>
                  <div style="font-weight: 600; color: #1e293b;">{{ $tiket->jenis }}</div>
                  <div style="font-size: 11px; color: #64748b;">{{ Str::limit($tiket->detail, 45) }}</div>
                </td>
                <td>
                  <span class="badge-type">{{ ucfirst($tiket->tipe) }}</span>
                </td>
                <td>
                  @if ($tiket->tipe !== 'incident')
                    <div class="priority-indicator">
                      <span class="priority-dot dot-med"></span>
                      <span>Normal</span>
                    </div>
                  @endif
                </td>
                <td>
                  <div style="font-weight: 500;">{{ $tiket->nama }}</div>
                  <div style="font-size: 11px; color: #64748b;">{{ $tiket->unit }}</div>
                </td>
                <td>{{ $tiket->ruang }}</td>
                <td>
                  <span class="badge-status badge-{{ strtolower($tiket->status) }}">
                    {{ $tiket->status }}
                  </span>
                </td>
                <td>{{ $tiket->created_at->format('d/m/Y H:i') }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="9" style="text-align: center; padding: 36px; color: #94a3b8;">
                  Tidak ada tiket pengaduan di sistem admin.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="panel-footer">
          <div>Menampilkan <strong>{{ $pengaduans->count() }}</strong> data tiket</div>
        </div>
      </div>
    </main>
  </div>

</body>
</html>
