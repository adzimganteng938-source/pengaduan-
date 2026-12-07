<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaduan tickets</title>
<link rel="stylesheet" href="{{ asset('sistem pengaduan/style.css') }}">
<script src="{{ asset('sistem pengaduan/app.js') }}"></script>
</head>

<body>

  @if (strtolower((string) Auth::user()->role) === 'admin')
  <header class="admin-form-topbar">
    <div class="admin-form-search">Cari tiket, aset, pelapor...</div>
    <nav class="admin-form-nav" aria-label="Menu utama">
      <a href="{{ route('cardpengaduan') }}" aria-current="page">Ajukan tiket</a>
      <a href="{{ route('riwayat') }}">Riwayat</a>
    </nav>
    <div class="admin-form-actions">
      <a href="{{ route('admin.dashboard') }}" class="admin-back-button">Kembali</a>
      <details class="admin-form-profile">
        <summary><span class="admin-form-avatar">AD</span><span><strong>{{ Auth::user()->name }}</strong><small>Super-Admin</small></span><span class="admin-form-arrow">&#9662;</span></summary>
        <div class="admin-form-menu">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
          </form>
        </div>
      </details>
    </div>
  </header>
  @else
  <header class="navbar">
    <div class="navbar-inner">
      <div class="navbar-spacer"></div>

      <nav class="nav" aria-label="Menu utama">
        <a href="{{ route('cardpengaduan') }}" aria-current="page">Ajukan tiket</a>
        <a href="{{ route('riwayat') }}">Riwayat</a>
      </nav>

      <div class="user-profile">
        <details class="profile-dropdown">
          <summary class="profile-trigger">
            <div class="user-avatar">
              <svg viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
              </svg>
            </div>
            <span class="user-name">{{ Auth::user()->name }}</span>
            <span class="user-arrow">&#9662;</span>
          </summary>
          <div class="profile-menu">
            <a href="{{ route('cardpengaduan') }}" class="dropdown-item">Pengaduan Tiket</a>
            <a href="{{ route('profile.edit') }}" class="dropdown-item">Lihat Profil</a>
            <div class="dropdown-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item logout-link">Logout</button>
            </form>
          </div>
        </details>
      </div>
    </div>
  </header>
  @endif

  <main class="container narrow">
    <a href="{{ route('ajukan') }}" class="card-link">
      <div class="service-card">
        <div class="card-content">
          <h3>FORM PENGADUAN DAN PERMINTAAN LAYANAN LPTIK</h3>
        </div>
      </div>
    </a>

    <a href="{{ route('request') }}" class="card-link">
      <div class="service-card">
        <div class="card-content">
          <h3>FORM REQUEST A SERVICE</h3>
        </div>
      </div>
    </a>
  </main>

</body>

</html>
