<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Tiket</title>
  <link rel="stylesheet" href="{{ asset('sistem pengaduan/style.css') }}">
</head>
<body>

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

  <main class="container narrow">
    <div class="page-head">
      <div>
        @if (request('from') === 'admin')
          <a class="back-link" href="{{ route('admin.tiket') }}">Kembali ke Halaman Admin</a>
        @else
          <a class="back-link" href="{{ route('riwayat') }}">Kembali ke Riwayat</a>
        @endif
        <h1>{{ $pengaduan ? $pengaduan->jenis : 'Detail Tiket' }}</h1>
      </div>
    </div>

    @if ($pengaduan)
    <div class="card detail-card">
      <table class="detail-table" style="width: 100%; border-collapse: collapse;">
        <tbody>
          <tr>
            <th style="padding: 10px; text-align: left; width: 30%;">ID Tiket</th>
            <td style="padding: 10px;">{{ $pengaduan->nomor_tiket }}</td>
          </tr>
          <tr>
            <th style="padding: 10px; text-align: left;">Status</th>
            <td style="padding: 10px;"><span class="status-badge badge-{{ strtolower($pengaduan->status) }}">{{ $pengaduan->status }}</span></td>
          </tr>
          @if (!empty($pengaduan->alasan_reject))
          <tr>
            <th style="padding: 10px; text-align: left; color: #dc2626;">Alasan Reject</th>
            <td style="padding: 10px; color: #991b1b; background-color: #fef2f2;">{{ $pengaduan->alasan_reject }}</td>
          </tr>
          @endif
          <tr>
            <th style="padding: 10px; text-align: left;">Tipe</th>
            <td style="padding: 10px;">{{ ucfirst($pengaduan->tipe) }}</td>
          </tr>
          <tr>
            <th style="padding: 10px; text-align: left;">Kategori / Masalah</th>
            <td style="padding: 10px;">{{ $pengaduan->jenis }}</td>
          </tr>
          <tr>
            <th style="padding: 10px; text-align: left;">Ruang / Lokasi</th>
            <td style="padding: 10px;">{{ $pengaduan->ruang }}</td>
          </tr>
          <tr>
            <th style="padding: 10px; text-align: left;">Pelapor</th>
            <td style="padding: 10px;">{{ $pengaduan->nama }}</td>
          </tr>
          <tr>
            <th style="padding: 10px; text-align: left;">Unit / Lembaga</th>
            <td style="padding: 10px;">{{ $pengaduan->unit }}</td>
          </tr>
          <tr>
            <th style="padding: 10px; text-align: left;">Tanggal Dibuat</th>
            <td style="padding: 10px;">{{ $pengaduan->created_at->format('d M Y, H:i') }}</td>
          </tr>
          <tr>
            <th style="padding: 10px; text-align: left;">Detail Laporan</th>
            <td style="padding: 10px; white-space: pre-line;">{{ $pengaduan->detail }}</td>
          </tr>
          @if ($pengaduan->bukti)
          <tr>
            <th style="padding: 10px; text-align: left;">Lampiran Bukti</th>
            <td style="padding: 10px;">
            @php($lampiranUrl = route('pengaduan.file', $pengaduan->id))
            @if (in_array(strtolower(pathinfo($pengaduan->bukti, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png']))
              <a href="{{ $lampiranUrl }}" target="_blank" rel="noopener" style="display: inline-block;">
                <img src="{{ $lampiranUrl }}" alt="Foto bukti tiket {{ $pengaduan->nomor_tiket }}" style="display: block; max-width: 100%; max-height: 420px; border-radius: 8px; object-fit: contain;">
              </a>
              <p style="margin: 8px 0 0;"><a href="{{ $lampiranUrl }}" target="_blank" rel="noopener" style="color: #2563eb; text-decoration: underline;">Buka foto ukuran penuh</a></p>
            @else
              <a href="{{ $lampiranUrl }}" target="_blank" rel="noopener" style="color: #2563eb; font-size: 14px; text-decoration: underline;">Buka / Unduh Lampiran</a>
            @endif
            </td>
          </tr>
          @endif
        </tbody>
      </table>
    </div>

    @if (request('from') !== 'admin')
    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('tiket.edit', $pengaduan->nomor_tiket) }}" class="btn" style="background-color: #2656e6ff; color: white; text-decoration: none; padding: 10px 18px; border-radius: 6px;">Edit Tiket</a>
        
        <form action="{{ route('tiket.hapus', $pengaduan->nomor_tiket) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn" style="background-color: #ef4444; color: white; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer;">Hapus Tiket</button>
        </form>
    </div>
    @endif
    @else
    <div class="card detail-card">
      <p class="empty-state" style="padding: 24px; text-align: center; color: #6b7280;">Tiket tidak ditemukan di database.</p>
    </div>
    @endif
  </main>

</body>
</html>
