<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengaduan tickets</title>
 <link rel="stylesheet" href="{{ asset('sistem pengaduan/style.css') }}">
<script src="{{ asset('sistem pengaduan/app.js') }}"></script>
</head>
<body>

  @if (strtolower((string) Auth::user()->role) === 'admin')
  <header class="admin-form-topbar">
    <div class="admin-form-search">Cari tiket, aset, pelapor...</div>
    <nav class="admin-form-nav" aria-label="Menu utama">
      <a href="{{ route('cardpengaduan') }}">Ajukan tiket</a>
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
  @endif

  <main class="container narrow">
    <div class="page-head">
      <div>
        <h1>FORM PENGADUAN DAN PERMINTAAN LAYANAN LPTIK</h1>
        <p class="sub">Data di bawah ini. Wajib diisi.</p>
      </div>
    </div>

    <form class="card form" id="form-tiket" action="{{ route('ajukan.store') }}" method="POST" enctype="multipart/form-data" data-redirect-url="{{ route('riwayat')}}">
    @csrf

      <div class="form-row">
        <label>
          <span>Nama </span>
          <input class="field" type="text" name="nama" required autocomplete="name" placeholder="Nama lengkap pelapor">
        </label>

        <label>
          <span>Lembaga / Program studi </span>
          <input class="field" type="text" name="unit" list="daftar-unit" required placeholder="Pilih atau ketik">
          <datalist id="daftar-unit">
            <option value="LPTIK">
            <option value="Fakultas Kesehatan">
            <option value="Fakultas Ekonomi dan Bisnis">
            <option value="Biro Administrasi Umum">
            <option value="Perpustakaan">
          </datalist>
        </label>
      </div>

      <fieldset>
        <legend>Tipe laporan </legend>
        <div class="choice">
          <input type="radio" id="tipe-incident" name="tipe" value="incident" checked>
          <label for="tipe-incident">Incident (ada yang rusak/error)</label>

          <input type="radio" id="tipe-request" name="tipe" value="request">
          <label for="tipe-request">Request (butuh perbaikan)</label>
        </div>
      </fieldset>

      <div class="form-row">
        <label>
          <span>Jenis incident <span class="req"></span></span>
          <select class="field" name="jenis" required>
            <option value="" selected disabled>Pilih jenis</option>
            <option>Jaringan / Wi-Fi</option>
            <option>Komputer / laptop</option>
            <option>Printer / scanner</option>
            <option>Proyektor / peralatan kelas</option>
            <option>Aplikasi / sistem informasi</option>
            <option>Akun &amp; kata sandi</option>
            <option>Lainnya</option>
          </select>
        </label>

        <label>
          <span>Nama ruang </span>
          <input class="field" type="text" name="ruang" required placeholder="Contoh: Lab Komputer 2">
        </label>
      </div>

      <label>
        <span>Detail laporan </span>
        <textarea class="field" name="detail" required placeholder="Jelaskan apa yang terjadi"></textarea>
      </label>

      <label>
        <span>Bukti laporan</span>
        <input class="field" type="file" name="bukti" accept="image/jpeg,image/png,application/pdf">
        @error('bukti') <small style="color: #dc2626;">{{ $message }}</small> @enderror
      </label>

      <div class="row">
        <a class="btn ghost" href="{{ route('riwayat') }}">Batal</a>
        <button class="btn" type="submit">Kirim tiket</button>
      </div>
    </form>
  </main>

</body>
</html>
