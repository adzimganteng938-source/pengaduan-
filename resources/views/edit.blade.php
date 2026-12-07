<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Tiket - {{ $pengaduan->nomor_tiket }}</title>
  <link rel="stylesheet" href="{{ asset('sistem pengaduan/style.css') }}">
</head>
<body>

  <header class="navbar">
    <div class="navbar-inner">
      <div class="navbar-spacer"></div>

      <nav class="nav">
        <a href="{{ route('cardpengaduan') }}">Ajukan tiket</a>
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

  <main class="container narrow">
    <div class="page-head">
      <div>
        <h1>Edit Tiket: {{ $pengaduan->nomor_tiket }}</h1>
        <p class="sub">Perbarui informasi laporan pengaduan Anda.</p>
      </div>
    </div>

    <form class="card form" action="{{ route('tiket.update', $pengaduan->nomor_tiket) }}" method="POST">
      @csrf
      @method('PUT')

      <label>
        <span>Ruang / Lokasi</span>
        <input class="field" type="text" name="ruang" value="{{ old('ruang', $pengaduan->ruang) }}" required>
      </label>

      <label>
        <span>Detail Laporan</span>
        <textarea class="field" name="detail" rows="5" required>{{ old('detail', $pengaduan->detail) }}</textarea>
      </label>

      <div class="row" style="margin-top: 20px;">
        <a class="btn ghost" href="{{ route('riwayat') }}">Batal</a>
        <button class="btn" type="submit">Simpan Perubahan</button>
      </div>
    </form>
  </main>

</body>
</html>