document.addEventListener('DOMContentLoaded', function () {
  var searchInput = document.querySelector('.top-search input');
  var statusSelect = document.querySelectorAll('.filter-select')[0];
  var typeSelect = document.querySelectorAll('.filter-select')[1];
  var filterBtn = document.querySelector('.panel-filter-bar .btn-secondary');
  var selectAll = document.querySelector('.admin-table thead input[type="checkbox"]');
  var rowCheckboxes = document.querySelectorAll('.admin-table tbody input[type="checkbox"]');
  var tableRows = document.querySelectorAll('.admin-table tbody tr');
  var counterElement = document.querySelector('.panel-footer div');
  var bulkDeleteBtn = document.getElementById('btn-bulk-delete');

  document.querySelectorAll('[data-inline-edit]').forEach(function (cell) {
    cell.addEventListener('click', function () {
      if (cell.querySelector('input')) {
        return;
      }

      var originalValue = cell.getAttribute('data-value') || '';
      var input = document.createElement('input');
      input.type = 'text';
      input.value = originalValue;
      input.className = 'inline-edit';
      cell.textContent = '';
      cell.appendChild(input);
      input.focus();
      input.select();

      var finished = false;
      var save = function (cancel) {
        if (finished) {
          return;
        }
        finished = true;

        if (cancel) {
          cell.textContent = originalValue || cell.getAttribute('data-placeholder') || '-';
          return;
        }

        var tokenElement = document.querySelector('meta[name="csrf-token"]');
        fetch(cell.getAttribute('data-url'), {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': tokenElement ? tokenElement.getAttribute('content') : '',
            'Accept': 'application/json'
          },
          body: JSON.stringify({ field: cell.getAttribute('data-field'), value: input.value })
        })
        .then(function (response) {
          if (!response.ok) {
            return response.json().then(function (data) {
              throw new Error(data.message || 'Gagal menyimpan perubahan.');
            });
          }
          return response.json();
        })
        .then(function (data) {
          cell.setAttribute('data-value', data.value || '');
          cell.textContent = data.value || cell.getAttribute('data-placeholder') || '-';
          cell.style.color = '#16a34a';
          setTimeout(function () { cell.style.color = ''; }, 1200);
        })
        .catch(function (error) {
          cell.textContent = originalValue || cell.getAttribute('data-placeholder') || '-';
          alert(error.message);
        });
      };

      input.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
          save(false);
        }
        if (event.key === 'Escape') {
          save(true);
        }
      });
      input.addEventListener('blur', function () { save(false); });
    });
  });

  function updateBulkDeleteVisibility() {
    var checkedBoxes = document.querySelectorAll('.admin-table tbody input[type="checkbox"]:checked');
    if (bulkDeleteBtn) {
      if (checkedBoxes.length > 0) {
        bulkDeleteBtn.style.display = 'inline-flex';
        bulkDeleteBtn.innerHTML = '<i class="fa-solid fa-trash"></i> Hapus (' + checkedBoxes.length + ')';
      } else {
        bulkDeleteBtn.style.display = 'none';
      }
    }
  }

  if (selectAll) {
    selectAll.addEventListener('change', function () {
      rowCheckboxes.forEach(function (cb) {
        cb.checked = selectAll.checked;
      });
      updateBulkDeleteVisibility();
    });
  }

  rowCheckboxes.forEach(function (cb) {
    cb.addEventListener('change', function () {
      if (!cb.checked && selectAll) {
        selectAll.checked = false;
      }
      updateBulkDeleteVisibility();
    });
  });

  if (bulkDeleteBtn) {
    bulkDeleteBtn.addEventListener('click', function () {
      var checkedBoxes = document.querySelectorAll('.admin-table tbody input[type="checkbox"]:checked');
      var ids = [];
      checkedBoxes.forEach(function (cb) {
        if (cb.value) {
          ids.push(cb.value);
        }
      });

      if (ids.length === 0) {
        return;
      }

      if (!confirm('Apakah Anda yakin ingin menghapus ' + ids.length + ' tiket yang dipilih?')) {
        return;
      }

      var csrfToken = document.querySelector('meta[name="csrf-token"]');
      var token = csrfToken ? csrfToken.getAttribute('content') : '';

      fetch('/admin/tiket/bulk-delete', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ ids: ids })
      })
      .then(function (res) {
        if (!res.ok) {
          throw new Error('Gagal menghapus tiket');
        }
        return res.json();
      })
      .then(function (data) {
        if (data.success) {
          location.reload();
        } else {
          alert(data.message || 'Gagal menghapus tiket.');
        }
      })
      .catch(function () {
        alert('Terjadi kesalahan saat menghapus tiket.');
      });
    });
  }

  function applyFilters() {
    var query = searchInput ? searchInput.value.toLowerCase().trim() : '';
    var selectedStatus = statusSelect ? statusSelect.value.toLowerCase().trim() : '';
    var selectedType = typeSelect ? typeSelect.value.toLowerCase().trim() : '';

    var visibleCount = 0;

    tableRows.forEach(function (row) {
      if (row.cells.length <= 1) {
        return;
      }

      var text = row.textContent.toLowerCase();
      var statusBadge = row.querySelector('.badge-status');
      var statusDropdown = row.querySelector('.status-select');
      var typeBadge = row.querySelector('.badge-type');

      var statusText = '';
      if (statusBadge) {
        statusText = statusBadge.textContent.toLowerCase().trim();
      } else if (statusDropdown) {
        statusText = statusDropdown.value.toLowerCase().trim();
      }
      var typeText = typeBadge ? typeBadge.textContent.toLowerCase().trim() : '';

      var matchQuery = !query || text.includes(query);
      var matchStatus = !selectedStatus || statusText === selectedStatus;
      var matchType = !selectedType || typeText === selectedType;

      if (matchQuery && matchStatus && matchType) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    if (counterElement) {
      counterElement.innerHTML = 'Menampilkan <strong>' + visibleCount + '</strong> data tiket';
    }
  }

  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }

  if (statusSelect) {
    statusSelect.addEventListener('change', applyFilters);
  }

  if (typeSelect) {
    typeSelect.addEventListener('change', applyFilters);
  }

  if (filterBtn) {
    filterBtn.addEventListener('click', applyFilters);
  }

  var statusMap = {
    'baru': 'status-baru',
    'diterima': 'status-diterima',
    'direncanakan': 'status-direncanakan',
    'diproses': 'status-diproses',
    'ditunda': 'status-ditunda',
    'solved': 'status-solved',
    'closed': 'status-closed'
  };

  function applyStatusColor(selectEl) {
    selectEl.className = 'status-select';
    var key = selectEl.value.toLowerCase();
    if (statusMap[key]) {
      selectEl.classList.add(statusMap[key]);
    }
  }

  var statusSelects = document.querySelectorAll('.status-select');
  statusSelects.forEach(function (sel) {
    applyStatusColor(sel);

    sel.addEventListener('change', function () {
      var tiketId = sel.getAttribute('data-tiket');
      var newStatus = sel.value;
      var csrfToken = document.querySelector('meta[name="csrf-token"]');
      var token = csrfToken ? csrfToken.getAttribute('content') : '';

      applyStatusColor(sel);

      fetch('/admin/tiket/' + encodeURIComponent(tiketId) + '/status', {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token,
          'Accept': 'application/json'
        },
        body: JSON.stringify({ status: newStatus })
      })
      .then(function (response) {
        if (!response.ok) {
          throw new Error('Gagal mengubah status');
        }
        return response.json();
      })
      .then(function () {
        sel.setAttribute('data-original', newStatus);
        sel.style.outline = '2px solid #22c55e';
        setTimeout(function () {
          sel.style.outline = '';
        }, 1500);
      })
      .catch(function () {
        sel.value = sel.getAttribute('data-original');
        applyStatusColor(sel);
        alert('Gagal mengubah status tiket. Silakan coba lagi.');
      });
    });
  });
});
