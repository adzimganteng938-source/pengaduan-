<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengaduan tickets</title>
  <link rel="stylesheet" href="{{ asset('sistem pengaduan/style.css') }}">
<script src="{{ asset('sistem pengaduan/app.js') }}"></script>
</head>
<body class="request-page">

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

  <main class="request-container">
    <h1>Request a service</h1>

    <form class="request-form" id="form-tiket" action="{{ route('request.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
      <label>
        <span>Urgency</span>
        <select class="field" name="urgency" required>
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
          <option value="critical">Critical</option>
        </select>
      </label>

      <label>
        <span>Category</span>
        <select class="field" name="category" required>
          <option>Jaringan / Wi-Fi</option>
          <option>Komputer / laptop</option>
          <option>Printer / scanner</option>
          <option>Aplikasi / sistem informasi</option>
          <option>Akun & kata sandi</option>
          <option>Lainnya</option>
        </select>
      </label>

      <label>
        <span>User devices</span>
        <select class="field" name="device" required>
          <option>Laptop</option>
          <option>Desktop computer</option>
          <option>Printer</option>
        </select>
      </label>

      <label>
        <span>Nama</span>
        <input class="field" type="text" name="nama" placeholder="nama">
      </label>

      <label>
        <span>Location</span>
        <select class="field" name="location" required>
          <option>Lantai 1</option>
          <option>Lantai 2</option>
          <option>Lantai 3</option>
          <option>Lantai 4</option>
          <option>Lantai 5</option>
        </select>
      </label>

      <label class="request-wide-field">
        <span>masalah</span>
        <input class="field" type="text" name="masalah" required>
      </label>

      <label class="request-wide-field">
        <span>deskripsi</span>
        <textarea class="field request-description" name="description" required></textarea>
      </label>

      <label class="request-wide-field">
        <span>Attachments</span>
        <span class="attachment-box">
          <strong>File(s) (10 MB max)</strong>
          <small>Drag & drop your file here, or</small>
          <input type="file" name="attachments" accept="image/jpeg,image/png,application/pdf">
        </span>
        @error('attachments') <small style="color: #dc2626;">{{ $message }}</small> @enderror
      </label>

      <div class="request-actions">
        <button class="request-submit" type="submit">&#10003; <span>Submit</span></button>
      </div>
    </form>
  </main>

</body>
</html>
