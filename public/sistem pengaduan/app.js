const STORAGE_KEY = "riwayat-tiket";

function getTickets() {
  try {
    const tickets = JSON.parse(localStorage.getItem(STORAGE_KEY) || "[]");
    return Array.isArray(tickets) ? tickets : [];
  } catch (error) {
    return [];
  }
}

function saveTickets(tickets) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(tickets));
}

function formatDate(date) {
  return new Intl.DateTimeFormat("id-ID", {
    dateStyle: "medium",
    timeStyle: "short"
  }).format(new Date(date));
}

function getFileDetails(files) {
  return Array.from(files || []).map((file) => ({
    name: file.name,
    size: file.size
  }));
}

function makeTicketId() {
  const datePart = new Date().toISOString().slice(0, 10).replaceAll("-", "");
  const randomPart = Math.floor(1000 + Math.random() * 9000);
  return `TKT-${datePart}-${randomPart}`;
}

function handleFormSubmit(form) {
  form.addEventListener("submit", (event) => {
    // event.preventDefault();

    const data = new FormData(form);
    const isRequest = form.classList.contains("request-form");
    const title = isRequest ? data.get("title") : data.get("jenis");
    const detail = isRequest ? data.get("description") : data.get("detail");
    const location = isRequest ? data.get("location") : data.get("ruang");
    const files = getFileDetails(data.getAll(isRequest ? "attachments" : "bukti"));
    const ticket = {
      id: makeTicketId(),
      title: title || "Tanpa judul",
      detail: detail || "",
      type: isRequest ? "Request" : (data.get("tipe") === "request" ? "Request" : "Incident"),
      location: location || "-",
      reporter: data.get("nama") || data.get("observers") || "-",
      category: isRequest ? data.get("category") : data.get("jenis"),
      createdAt: new Date().toISOString(),
      status: "Menunggu",
      files
    };

    saveTickets([ticket, ...getTickets()]);
    // window.location.href = form.dataset.redirectUrl || '/riwayat';
  });
}

function createCell(text, className) {
  const cell = document.createElement("div");
  cell.className = className;
  cell.textContent = text;
  return cell;
}

function createLinkCell(text, className, href) {
  const cell = document.createElement("div");
  cell.className = className;
  const link = document.createElement("a");
  link.href = href;
  link.textContent = text;
  cell.append(link);
  return cell;
}

function renderHistory() {
  const history = document.querySelector("[data-ticket-history]");
  if (!history) return;

  const tickets = getTickets();
  const header = history.querySelector(".tiket-head");

  history.querySelectorAll(".ticket-row, .empty-state").forEach(el => el.remove());

  if (tickets.length === 0) {
    const empty = document.createElement("p");
    empty.className = "empty-state";
    empty.textContent = 'Belum ada tiket. Klik "Ajukan tiket" untuk membuat pengaduan pertama.';
    history.append(empty);
    return;
  }

  tickets.forEach((ticket) => {
    const row = document.createElement("article");
    row.className = "ticket-row";
    row.append(
      createCell(ticket.id, "ticket-id"),
      createLinkCell(ticket.title, "ticket-title", "/detail?id=" + encodeURIComponent(ticket.id)),
      createCell(ticket.type, "ticket-type"),
      createCell(ticket.location, "ticket-location"),
      createCell(ticket.status, "ticket-status"),
      createCell(formatDate(ticket.createdAt), "ticket-date")
    );

    const details = document.createElement("details");
    details.className = "ticket-details";
    const summary = document.createElement("summary");
    summary.textContent = "Detail";
    const description = document.createElement("p");
    description.textContent = ticket.detail;
    const meta = document.createElement("small");
    meta.textContent = `Pelapor: ${ticket.reporter} | Kategori: ${ticket.category || "-"}`;
    details.append(summary, description, meta);
    row.append(details);
    history.append(row);
  });
}

function renderDetail() {
  const container = document.querySelector("[data-ticket-detail]");
  if (!container) return;

  const params = new URLSearchParams(window.location.search);
  const ticketId = params.get("id");
  const tickets = getTickets();
  const ticket = tickets.find(t => t.id === ticketId);

  if (!ticket) return;

  const titleEl = document.querySelector("[data-detail-title]");
  if (titleEl) titleEl.textContent = ticket.title;

  const rows = [
    ["ID Tiket", ticket.id],
    ["Status", ticket.status],
    ["Tipe", ticket.type],
    ["Kategori", ticket.category || "-"],
    ["Ruang / Lokasi", ticket.location],
    ["Pelapor", ticket.reporter],
    ["Tanggal Dibuat", formatDate(ticket.createdAt)],
    ["Detail Laporan", ticket.detail || "-"]
  ];

  const table = document.createElement("table");
  table.className = "detail-table";
  const tbody = document.createElement("tbody");

  rows.forEach(([label, value]) => {
    const tr = document.createElement("tr");
    const th = document.createElement("th");
    th.textContent = label;
    const td = document.createElement("td");

    if (label === "Status") {
      const badge = document.createElement("span");
      badge.className = "status-badge";
      badge.textContent = value;
      td.append(badge);
    } else if (label === "Detail Laporan") {
      td.className = "detail-description";
      td.textContent = value;
    } else {
      td.textContent = value;
    }

    tr.append(th, td);
    tbody.append(tr);
  });

  table.append(tbody);
  container.replaceChildren(table);
}

document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("#form-tiket");
  if (form) handleFormSubmit(form);
  renderHistory();
  renderDetail();

  document.addEventListener("click", (e) => {
    document.querySelectorAll("details.profile-dropdown").forEach((dropdown) => {
      if (!dropdown.contains(e.target)) {
        dropdown.removeAttribute("open");
      }
    });
  });
});
