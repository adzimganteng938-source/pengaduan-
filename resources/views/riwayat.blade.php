<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Riwayat Pengaduan</title>
  <link rel="stylesheet" href="{{ asset('sistem pengaduan/style.css') }}">
</head>
<body>

  @if (strtolower((string) Auth::user()->role) === 'admin')
  <header class="admin-form-topbar">
    <div class="admin-form-search">Cari tiket, aset, pelapor...</div>
    <nav class="admin-form-nav" aria-label="Menu utama">
      <a href="{{ route('cardpengaduan') }}">Ajukan tiket</a>
      <a href="{{ route('riwayat') }}" aria-current="page">Riwayat</a>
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
        <a href="{{ route('riwayat') }}" aria-current="page">Riwayat</a>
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

  <main class="container">
    <div class="page-head">
      <div>
        <h1>Riwayat</h1>
        <p class="sub">Semua pengaduan yang pernah Anda ajukan. Klik satu tiket untuk melihat detailnya.</p>
      </div>
      <a class="btn" href="{{ route('cardpengaduan') }}">Ajukan tiket</a>
    </div>

    @if (session('success'))
      <div style="padding: 12px 16px; background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 8px; margin-bottom: 20px;">
        {{ session('success') }}
      </div>
    @endif

    <div class="card">
      <div class="tiket-head" aria-hidden="true">
        <span>ID</span>
        <span>Laporan</span>
        <span>Tipe</span>
        <span>Ruang</span>
        <span>Status</span>
        <span>Waktu</span>
      </div>

      @forelse ($pengaduans as $item)
        <article class="ticket-row">
          <div class="ticket-id">{{ $item->nomor_tiket }}</div>
          <div class="ticket-title">
            <a href="{{ route('detail', ['id' => $item->nomor_tiket]) }}" style="color: #2563eb; font-weight: 500; text-decoration: underline;">
              {{ $item->jenis }}
            </a>
          </div>
          <div class="ticket-type">{{ ucfirst($item->tipe) }}</div>
          <div class="ticket-location">{{ $item->ruang }}</div>
          <div class="ticket-status">
            <div class="user-status-container" id="status-container-{{ $item->nomor_tiket }}">
              <div style="display: flex; align-items: center; gap: 8px;">
                <span class="status-badge badge-{{ strtolower($item->status) }}" id="badge-{{ $item->nomor_tiket }}">
                  {{ $item->status }}
                </span>

                <select class="user-approval-select" id="select-{{ $item->nomor_tiket }}" onchange="handleApprovalSelect(this, '{{ $item->nomor_tiket }}')">
                  <option value="" selected disabled>Pilih Aksi</option>
                  <option value="approve">Approve</option>
                  <option value="reject">Reject</option>
                </select>
              </div>

              <div class="reject-box-simple" id="reject-box-{{ $item->nomor_tiket }}" style="display: none;">
                <input type="text" class="reject-input-simple" id="reject-textarea-{{ $item->nomor_tiket }}" placeholder="Alasan reject...">
                <button type="button" class="btn-simple-submit" onclick="submitReject('{{ $item->nomor_tiket }}')">Kirim</button>
                <button type="button" class="btn-simple-cancel" onclick="cancelReject('{{ $item->nomor_tiket }}')">Batal</button>
              </div>

              <div class="reject-note-simple" id="reject-note-{{ $item->nomor_tiket }}" style="{{ $item->status === 'Ditunda' && !empty($item->alasan_reject) ? '' : 'display: none;' }}">
                <small>Alasan: <span id="reject-text-{{ $item->nomor_tiket }}">{{ $item->alasan_reject }}</span></small>
              </div>
            </div>
          </div>
          <div class="ticket-date">{{ $item->created_at->format('d M Y, H:i') }}</div>
        </article>
      @empty
        <p class="empty-state" style="padding: 24px; text-align: center; color: #6b7280;">
          Belum ada tiket di database. Silakan klik "Ajukan tiket".
        </p>
      @endforelse
    </div>
  </main>

  <script>
    function handleApprovalSelect(selectElem, ticketId) {
      const value = selectElem.value;
      const rejectBox = document.getElementById('reject-box-' + ticketId);
      const rejectTextarea = document.getElementById('reject-textarea-' + ticketId);

      if (value === 'approve') {
        if (rejectBox) {
          rejectBox.style.display = 'none';
          if (rejectTextarea) rejectTextarea.value = '';
        }
        submitApproval(ticketId, 'approve', '');
      } else if (value === 'reject') {
        if (rejectBox) {
          rejectBox.style.display = 'block';
          if (rejectTextarea) rejectTextarea.focus();
        }
      } else {
        if (rejectBox) {
          rejectBox.style.display = 'none';
        }
      }
    }

    function cancelReject(ticketId) {
      const selectElem = document.getElementById('select-' + ticketId);
      const rejectBox = document.getElementById('reject-box-' + ticketId);
      const rejectTextarea = document.getElementById('reject-textarea-' + ticketId);

      if (rejectBox) rejectBox.style.display = 'none';
      if (rejectTextarea) rejectTextarea.value = '';
      if (selectElem) selectElem.value = '';
    }

    function submitReject(ticketId) {
      const rejectTextarea = document.getElementById('reject-textarea-' + ticketId);
      const komentar = rejectTextarea ? rejectTextarea.value.trim() : '';

      if (!komentar) {
        alert('Mohon tuliskan alasan kenapa tiket direject.');
        if (rejectTextarea) rejectTextarea.focus();
        return;
      }

      submitApproval(ticketId, 'reject', komentar);
    }

    function submitApproval(ticketId, action, komentar) {
      const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      const badgeElem = document.getElementById('badge-' + ticketId);
      const selectElem = document.getElementById('select-' + ticketId);
      const rejectBox = document.getElementById('reject-box-' + ticketId);
      const rejectNote = document.getElementById('reject-note-' + ticketId);
      const rejectText = document.getElementById('reject-text-' + ticketId);

      fetch('/tiket/' + ticketId + '/approval', {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          action: action,
          komentar: komentar
        })
      })
      .then(function(res) {
        return res.json();
      })
      .then(function(data) {
        if (data.success) {
          if (badgeElem) {
            badgeElem.textContent = data.status;
            badgeElem.className = 'status-badge badge-' + data.status.toLowerCase();
          }
          if (action === 'approve') {
            if (rejectBox) rejectBox.style.display = 'none';
            if (rejectNote) rejectNote.style.display = 'none';
            if (selectElem) selectElem.value = '';
          } else if (action === 'reject') {
            if (rejectBox) rejectBox.style.display = 'none';
            if (rejectNote && rejectText) {
              rejectText.textContent = data.alasan || komentar;
              rejectNote.style.display = 'block';
            }
            if (selectElem) selectElem.value = '';
          }
        } else {
          alert(data.message || 'Gagal memperbarui status tiket.');
        }
      })
      .catch(function(err) {
        alert('Terjadi kesalahan saat memproses permintaan.');
      });
    }
  </script>

</body>
</html>
