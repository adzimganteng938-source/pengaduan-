<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengguna & Teknisi - Panel Administrator</title>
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
    <div class="topbar-left"><div class="top-search"><i class="fa-solid fa-magnifying-glass"></i><input type="text" placeholder="Cari admin..."></div></div>
    <div class="topbar-right">
      <details class="admin-profile-dropdown">
        <summary class="admin-pill"><div class="admin-avatar">AD</div><div class="admin-info"><div class="admin-name">{{ Auth::user()->name }}</div><div class="admin-role">Administrator</div></div><span class="admin-arrow">&#9662;</span></summary>
        <div class="admin-profile-menu"><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="admin-logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</button></form></div>
      </details>
    </div>
  </header>

  <div class="admin-wrapper">
    <aside class="admin-sidebar">
      <div class="sidebar-section"><div class="section-title">Menu Utama</div><ul class="sidebar-menu">
        <li class="menu-item"><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-table-cells-large"></i><span>Dashboard</span></a></li>
        <li class="menu-item"><a href="{{ route('admin.tiket') }}"><i class="fa-solid fa-ticket"></i><span>Tiket & Insiden</span></a></li>
      </ul></div>
      <div class="sidebar-section"><div class="section-title">Administrasi</div><ul class="sidebar-menu">
        <li class="menu-item active"><a href="{{ route('admin.pengguna') }}"><i class="fa-solid fa-users"></i><span>Pengguna & Teknisi</span></a></li>
      </ul></div>
    </aside>

    <main class="admin-content">
      <div class="breadcrumb-row"><div><div class="breadcrumb-links"><a href="{{ route('admin.dashboard') }}">Home</a> / Administrasi</div><h1 class="breadcrumb-title">Pengguna & Teknisi</h1></div></div>
      <div class="panel-card">
        <div class="panel-header"><div><div class="panel-title">Daftar Administrator</div><div style="font-size: 12px; color: #64748b; margin-top: 4px;">Klik nama atau divisi untuk mengubahnya.</div></div></div>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Divisi/Lembaga</th></tr></thead>
            <tbody>
              @forelse ($admins as $admin)
                <tr>
                  <td class="editable-cell" data-inline-edit data-field="name" data-value="{{ $admin->name }}" data-url="{{ route('admin.pengguna.update', $admin) }}">{{ $admin->name }}</td>
                  <td>{{ $admin->email }}</td>
                  <td class="editable-cell" data-inline-edit data-field="divisi" data-value="{{ $admin->divisi ?? '' }}" data-placeholder="Belum diisi" data-url="{{ route('admin.pengguna.update', $admin) }}">{{ $admin->divisi ?: 'Belum diisi' }}</td>
                </tr>
              @empty
                <tr><td colspan="3" style="text-align: center; color: #64748b;">Belum ada administrator.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
