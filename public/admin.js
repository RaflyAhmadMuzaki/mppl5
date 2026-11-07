// ==========================================================================
// SIMPEL - SCRIPT PORTAL RESMI PETUGAS (ADMIN DASHBOARD)
// Khusus meja kerja validasi, pemantauan GIS, statistik, dan ekspor PDF resmi.
// ==========================================================================

const SEED_DATA = [
  {
    id: "LAP-2026-9555",
    type: "PENGADUAN",
    title: "got mampet",
    description: "Saluran air got mampet dan air meluap ke badan jalan saat hujan deras.",
    date: "2026-10-23",
    category: "Sampah",
    district: "Jakarta",
    agency: "Dinas Lingkungan Hidup Kota",
    address: "Jl. Sudirman Kav 21, Jakarta",
    lat: -6.2088,
    lng: 106.8456,
    status: "Menunggu Verifikasi",
    reporterName: "Warga SIMPEL",
    isAnonymous: false,
    isSecret: false,
    officerNote: "Laporan baru diterima sistem. Menunggu pemeriksaan verifikator dinas terkait.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%23991b1b'/><text x='200' y='130' font-family='sans-serif' font-size='16' font-weight='bold' fill='%23fee2e2' text-anchor='middle'>Bukti Got Mampet Jakarta</text></svg>"
  },
  {
    id: "LAP-2026-1002",
    type: "PENGADUAN",
    title: "got mampet",
    description: "Drainase tersumbat sampah plastik dan lumpur tebal.",
    date: "2026-10-28",
    category: "Drainase",
    district: "Sumedang",
    agency: "Dinas Bina Marga dan Penataan Ruang",
    address: "Jl. Prabu Geusan Ulun No. 45, Sumedang",
    lat: -6.8584,
    lng: 107.9266,
    status: "Menunggu Verifikasi",
    reporterName: "Warga SIMPEL",
    isAnonymous: false,
    isSecret: false,
    officerNote: "Menunggu penugasan regu lapangan dinas wilayah Sumedang.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%231e3a8a'/><text x='200' y='130' font-family='sans-serif' font-size='16' font-weight='bold' fill='%23dbeafe' text-anchor='middle'>Bukti Drainase Sumedang</text></svg>"
  },
  {
    id: "LAP-2026-1277",
    type: "PENGADUAN",
    title: "got mampet",
    description: "Genangan air saluran mampet mengganggu pengguna jalan dan pejalan kaki.",
    date: "2026-10-28",
    category: "Drainase",
    district: "Bandung",
    agency: "Dinas Sumber Daya Air dan Bina Marga",
    address: "Jl. Dago No. 120, Coblong Bandung",
    lat: -6.8841,
    lng: 107.6139,
    status: "Menunggu Verifikasi",
    reporterName: "Warga SIMPEL",
    isAnonymous: false,
    isSecret: false,
    officerNote: "Sedang dijadwalkan pengerukan oleh regu pemeliharaan drainase.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%23334155'/><text x='200' y='130' font-family='sans-serif' font-size='16' font-weight='bold' fill='%23f1f5f9' text-anchor='middle'>Bukti Got Mampet Bandung</text></svg>"
  },
  {
    id: "LAP-2026-2967",
    type: "PENGADUAN",
    title: "asep knalpot ganggu",
    description: "Asap pekat dari bengkel uji emisi dan kendaraan berat mencemari udara sekitar pemukiman.",
    date: "2026-10-22",
    category: "Polusi Udara",
    district: "Bandung",
    agency: "Dinas Lingkungan Hidup Kota",
    address: "Jl. Soekarno Hatta No. 400, Batununggal Bandung",
    lat: -6.9452,
    lng: 107.6305,
    status: "Diproses",
    reporterName: "Warga SIMPEL",
    isAnonymous: false,
    isSecret: false,
    officerNote: "Petugas pengawas lingkungan dinas telah memberikan surat teguran.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%23b45309'/><text x='200' y='130' font-family='sans-serif' font-size='16' font-weight='bold' fill='%23fef3c7' text-anchor='middle'>Bukti Emisi Asap</text></svg>"
  },
  {
    id: "LAP-2026-6207",
    type: "ASPIRASI",
    title: "aspirasi",
    description: "Usulan penambahan tempat sampah pilah organik dan anorganik di area publik.",
    date: "2026-10-01",
    category: "Lainnya",
    district: "Sumedang",
    agency: "Dinas Kebersihan & Ruang Terbuka Hijau",
    address: "Alun-alun Sumedang Kota",
    lat: -6.8584,
    lng: 107.9266,
    status: "Diproses",
    reporterName: "Warga SIMPEL",
    isAnonymous: false,
    isSecret: false,
    officerNote: "Usulan diteruskan ke bidang perencanaan sarana prasarana dinas.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%23047857'/><text x='200' y='130' font-family='sans-serif' font-size='16' font-weight='bold' fill='%23ecfdf5' text-anchor='middle'>Aspirasi Sarpras</text></svg>"
  },
  {
    id: "LAP-2026-5193",
    type: "PENGADUAN",
    title: "sampah mampet",
    description: "Tumpukan kantong sampah plastik menutupi mulut saluran pembuangan air.",
    date: "2026-10-17",
    category: "Sampah",
    district: "Bandung",
    agency: "Dinas Lingkungan Hidup Kota",
    address: "Jl. Cihampelas No. 88, Bandung",
    lat: -6.8996,
    lng: 107.6042,
    status: "Diproses",
    reporterName: "Warga SIMPEL",
    isAnonymous: false,
    isSecret: false,
    officerNote: "Truk regu kuning telah diturunkan untuk pengangkutan sampah.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%23475569'/><text x='200' y='130' font-family='sans-serif' font-size='16' font-weight='bold' fill='%23f8fafc' text-anchor='middle'>Bukti Sampah Saluran</text></svg>"
  },
  {
    id: "LAP-2026-0128",
    type: "PENGADUAN",
    title: "Tumpukan Sampah Liar di Pinggir Jalan",
    description: "Tumpukan sampah plastik dan limbah rumah tangga menumpuk dan menimbulkan bau tidak sedap serta lalat.",
    date: "2026-10-10",
    category: "Sampah",
    district: "Sukajadi",
    agency: "Dinas Lingkungan Hidup Kota",
    address: "Jl. Merdeka No. 10, RT 04 / RW 02, Bandung",
    lat: -6.8858,
    lng: 107.5932,
    status: "Menunggu Verifikasi",
    reporterName: "Budi Santoso",
    isAnonymous: false,
    isSecret: false,
    officerNote: "Menunggu penugasan regu pengangkut sampah dinas wilayah Sukajadi.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%23334155'/><text x='200' y='120' font-family='sans-serif' font-size='16' font-weight='bold' fill='%23f1f5f9' text-anchor='middle'>Bukti Aduan Sampah</text><text x='200' y='150' font-family='sans-serif' font-size='12' fill='%2394a3b8' text-anchor='middle'>Lokasi: Jl. Merdeka, Sukajadi Bandung</text></svg>"
  },
  {
    id: "LAP-2026-0129",
    type: "PENGADUAN",
    title: "Pembuangan Limbah Cair Keruh ke Aliran Sungai",
    description: "Aliran air sungai berubah warna keruh kehitaman dan mengeluarkan aroma menyengat, diduga limbah industri kecil.",
    date: "2026-10-09",
    category: "Polusi Air",
    district: "Menteng",
    agency: "Dinas Lingkungan Hidup Kota",
    address: "Bantaran Kali Surabaya, Jembatan Wonokromo",
    lat: -7.3012,
    lng: 112.7378,
    status: "Diproses",
    reporterName: "Siti Rahmawati",
    isAnonymous: false,
    isSecret: false,
    officerNote: "Tim laboratorium lingkungan dinas telah mengambil sampel air untuk uji baku mutu laboratorium.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%230f172a'/><text x='200' y='120' font-family='sans-serif' font-size='16' font-weight='bold' fill='%2338bdf8' text-anchor='middle'>Bukti Pencemaran Air</text><text x='200' y='150' font-family='sans-serif' font-size='12' fill='%2394a3b8' text-anchor='middle'>Lokasi: Kali Wonokromo Surabaya</text></svg>"
  },
  {
    id: "LAP-2026-0131",
    type: "PENGADUAN",
    title: "Asap Tebal Pembakaran Sampah Ilegal di Lahan Kosong",
    description: "Aktivitas pembakaran sampah kabel dan limbah di lahan terbuka menyebabkan polusi udara pekat.",
    date: "2026-10-10",
    category: "Polusi Udara",
    district: "Cibiru",
    agency: "Satuan Polisi Pamong Praja",
    address: "Kawasan Industri Pergudangan Blok C, Cibiru Bandung",
    lat: -6.9248,
    lng: 107.7167,
    status: "Diproses",
    reporterName: "Anonim",
    isAnonymous: true,
    isSecret: false,
    officerNote: "Satpol PP dan petugas dinas mendatangi lokasi dan memberikan sanksi peringatan.",
    photoUrl: "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='400' height='260' viewBox='0 0 400 260'><rect width='400' height='260' fill='%233f3f46'/><text x='200' y='120' font-family='sans-serif' font-size='16' font-weight='bold' fill='%23fbbf24' text-anchor='middle'>Bukti Polusi Asap</text><text x='200' y='150' font-family='sans-serif' font-size='12' fill='%23f4f4f5' text-anchor='middle'>Lokasi: Blok C Cibiru Bandung</text></svg>"
  }
];

const INDONESIA_CITY_COORDS = {
  // Bandung & Jawa Barat
  "bandung": [-6.9175, 107.6191],
  "sukajadi": [-6.8858, 107.5932],
  "cibiru": [-6.9248, 107.7167],
  "coblong": [-6.8841, 107.6139],
  "dago": [-6.8778, 107.6167],
  "buahbatu": [-6.9535, 107.6441],
  "lengkong": [-6.9324, 107.6208],
  "astanaanyar": [-6.9348, 107.6015],
  "regol": [-6.9351, 107.6083],
  "cicendo": [-6.9038, 107.5935],
  "andir": [-6.9122, 107.5815],
  "kiaracondong": [-6.9262, 107.6475],
  "antapani": [-6.9161, 107.6596],
  "arcamanik": [-6.9178, 107.6789],
  "ujungberung": [-6.9118, 107.7012],
  "gedebage": [-6.9542, 107.6897],
  "cibeunying": [-6.8996, 107.6325],
  "batununggal": [-6.9452, 107.6305],
  "cimahi": [-6.8722, 107.5420],
  "sumedang": [-6.8584, 107.9266],
  "jatinangor": [-6.9304, 107.7735],
  "garut": [-7.2278, 107.9087],
  "tasikmalaya": [-7.3274, 108.2207],
  "cirebon": [-6.7320, 108.5523],
  "bogor": [-6.5971, 106.8060],
  "bekasi": [-6.2383, 106.9756],
  "depok": [-6.4025, 106.7942],
  "tangerang": [-6.1783, 106.6319],
  // DKI Jakarta
  "jakarta": [-6.2088, 106.8456],
  "menteng": [-6.1969, 106.8361],
  "gambir": [-6.1754, 106.8272],
  "kemayoran": [-6.1604, 106.8542],
  "senayan": [-6.2235, 106.7997],
  "kebayoran": [-6.2443, 106.7928],
  "tebet": [-6.2335, 106.8528],
  // Surabaya & Jatim
  "surabaya": [-7.2575, 112.7521],
  "wonokromo": [-7.3012, 112.7378],
  "gubeng": [-7.2736, 112.7547],
  "tegalsari": [-7.2694, 112.7388],
  "genteng": [-7.2592, 112.7483],
  "rungkut": [-7.3255, 112.7842],
  "sukolilo": [-7.2882, 112.7933],
  "malang": [-7.9666, 112.6326],
  "sidoarjo": [-7.4478, 112.7183],
  // Jawa Tengah & DIY
  "semarang": [-6.9667, 110.4167],
  "yogyakarta": [-7.7956, 110.3695],
  "jogja": [-7.7956, 110.3695],
  "solo": [-7.5755, 110.8243],
  // Luar Jawa
  "medan": [3.5952, 98.6722],
  "makassar": [-5.1477, 119.4327],
  "denpasar": [-8.6705, 115.2126],
  "bali": [-8.4095, 115.1889]
};

// ==========================================================================
// SIMPEL ADMIN API HELPERS (Sinkronisasi Database MySQL via Laravel)
// ==========================================================================

const SIMPEL_ADMIN_API = (window.location.protocol === 'http:' || window.location.protocol === 'https:')
  ? (window.location.origin + '/api')
  : 'http://simpelkota.page.gd/api';

function getAdminHeaders() {
  const token = localStorage.getItem('token') || localStorage.getItem('simpel_admin_token') || localStorage.getItem('simpel_token');
  return {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
    'X-Admin-Auth': 'true',
    ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
  };
}

async function adminApiGetReports(params = {}) {
  try {
    const qs = new URLSearchParams();
    if (params.category && params.category !== 'ALL') qs.set('category', params.category);
    if (params.status && params.status !== 'ALL') qs.set('status', params.status);
    const url = `${SIMPEL_ADMIN_API}/reports${qs.toString() ? '?' + qs.toString() : ''}`;
    const res = await fetch(url, { headers: getAdminHeaders() });
    if (!res.ok) throw new Error('Fetch failed');
    const data = await res.json();
    return data.data || [];
  } catch (e) {
    console.warn('[AdminAPI] adminApiGetReports error:', e);
    return null;
  }
}

async function adminApiUpdateStatus(ticketId, status, officerNote) {
  try {
    const res = await fetch(`${SIMPEL_ADMIN_API}/reports/${ticketId}/status`, {
      method: 'PUT',
      headers: getAdminHeaders(),
      body: JSON.stringify({ status, officer_note: officerNote }),
    });
    const data = await res.json();
    return data;
  } catch (e) {
    console.warn('[AdminAPI] adminApiUpdateStatus error:', e);
    return { success: false, message: 'Gagal terhubung ke server.' };
  }
}

class AdminState {
  constructor() {
    this.storageKey = "sipelik_lapor_data";
    this.authKey = "sipelik_current_user";
    this.reports = this.loadReports();
    this.currentUser = this.loadCurrentUser();
    this.adminMap = null;
    this.adminMapMarkers = [];
    this.activeFilter = "ALL";
    this.searchQuery = "";
  }

  loadCurrentUser() {
    try {
      const data = localStorage.getItem(this.authKey);
      if (data) {
        const u = JSON.parse(data);
        if (u && (u.role === "admin" || u.role === "officer")) return u;
      }
    } catch (e) {
      console.warn("Auth parse error:", e);
    }
    const defaultAdmin = {
      id: 1,
      name: "Administrator SIMPEL",
      email: "admin@simpel.go.id",
      role: "admin"
    };
    localStorage.setItem(this.authKey, JSON.stringify(defaultAdmin));
    return defaultAdmin;
  }

  filterExpiredCompleted(reportsList) {
    // Retensi permanen: seluruh laporan termasuk 'Selesai' tetap dipertahankan dalam histori
    return reportsList || [];
  }

  purgeExpiredReports() {
    // Tidak menghapus riwayat aduan selesai (No Hard Deletes / Permanent Retention)
  }

  migrateReports(reports) {
    if (!Array.isArray(reports)) return [...SEED_DATA];
    return reports.map((r, i) => {
      if (!r.reporterName) {
        if (r.isAnonymous) {
          r.reporterName = "Anonim";
        } else if (r.id === "LAP-2026-0128") {
          r.reporterName = "Budi Santoso";
        } else if (r.id === "LAP-2026-0129") {
          r.reporterName = "Siti Rahmawati";
        } else {
          r.reporterName = "Warga SIMPEL";
        }
      }

      const locText = `${r.district || ''} ${r.address || ''} ${r.title || ''}`.toLowerCase();
      const isDefaultSurabaya = Math.abs(r.lat - (-7.2575)) < 0.05 && Math.abs(r.lng - 112.7521) < 0.05;

      if (isDefaultSurabaya) {
        for (const [key, coords] of Object.entries(INDONESIA_CITY_COORDS)) {
          if (locText.includes(key)) {
            r.lat = Number((coords[0] + (Math.sin(i + 1) * 0.008)).toFixed(5));
            r.lng = Number((coords[1] + (Math.cos(i + 1) * 0.008)).toFixed(5));
            break;
          }
        }
      }
      return r;
    });
  }

  loadReports() {
    let reports = [];
    try {
      const data = localStorage.getItem(this.storageKey);
      if (data) {
        const parsed = JSON.parse(data);
        if (Array.isArray(parsed) && parsed.length > 0) {
          reports = parsed;
        } else {
          reports = [...SEED_DATA];
        }
      } else {
        reports = [...SEED_DATA];
      }
    } catch (e) {
      console.warn("Storage read error:", e);
      reports = [...SEED_DATA];
    }
    reports = this.migrateReports(reports);
    reports = this.filterExpiredCompleted(reports);
    localStorage.setItem(this.storageKey, JSON.stringify(reports));
    return reports;
  }

  saveReports() {
    try {
      localStorage.setItem(this.storageKey, JSON.stringify(this.reports));
    } catch (e) {
      console.error("Save reports error:", e);
    }
  }

  updateReport(id, status, note) {
    const item = this.reports.find(r => r.id === id);
    if (item) {
      item.status = status;
      if (status === "Selesai") {
        item.completedAt = new Date().toISOString();
      } else {
        delete item.completedAt;
      }
      if (note !== undefined) item.officerNote = note;
      this.saveReports();
      return true;
    }
    return false;
  }

  async syncFromServer() {
    const serverReports = await adminApiGetReports();
    if (serverReports !== null) {
      this.reports = serverReports;
      try {
        localStorage.setItem(this.storageKey, JSON.stringify(this.reports));
      } catch (e) {
        console.warn("Storage sync write error:", e);
      }
    }
    return this.reports;
  }
}

const adminState = new AdminState();

// ==========================================================================
// INISIALISASI HALAMAN PORTAL ADMIN
// ==========================================================================
document.addEventListener("DOMContentLoaded", async () => {
  initAdminNavigation();
  initAdminModals();
  initAdminLogout();

  // Sync data dari database server terlebih dahulu
  await adminState.syncFromServer();

  initAdminTable();
  initAdminStatistics();

  // Jalankan retensi dan auto-sync server berkala
  setInterval(async () => {
    adminState.purgeExpiredReports();
    await adminState.syncFromServer();
    renderAdminTable();
    updateKpiCards();
    renderAdminStatistics();
  }, 60000);
});

// 1. Navigasi Tab Internal Admin & Sidebar
function initAdminNavigation() {
  const sidebar = document.getElementById("adminSidebar");
  const backdrop = document.getElementById("adminSidebarBackdrop");
  const toggleBtn = document.getElementById("btnAdminSidebarToggle");
  const closeBtn = document.getElementById("btnAdminSidebarClose");

  const openSidebar = () => {
    sidebar?.classList.add("open");
    backdrop?.classList.add("active");
    document.body.style.overflow = "hidden";
  };

  const closeSidebar = () => {
    sidebar?.classList.remove("open");
    backdrop?.classList.remove("active");
    document.body.style.overflow = "";
  };

  toggleBtn?.addEventListener("click", openSidebar);
  closeBtn?.addEventListener("click", closeSidebar);
  backdrop?.addEventListener("click", closeSidebar);

  // Tab buttons (sidebar items)
  const tabButtons = document.querySelectorAll(".admin-side-btn[data-tab], .admin-nav-tab");
  tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      tabButtons.forEach(t => t.classList.remove("active"));
      btn.classList.add("active");

      const targetId = btn.getAttribute("data-tab");
      document.querySelectorAll(".admin-tab-content").forEach(c => c.classList.remove("active"));
      const targetContent = document.getElementById(targetId);
      if (targetContent) targetContent.classList.add("active");

      // Tutup drawer di mobile jika terbuka
      closeSidebar();

      // Invalidate peta jika beralih ke tab peta
      if (targetId === "tabAdminPeta") {
        setTimeout(() => {
          ensureAdminMapInitialized();
        }, 120);
      }
      if (targetId === "tabAdminStatistik") {
        renderAdminStatistics();
      }
    });
  });

  // Tampilkan nama admin
  const nameEl = document.getElementById("adminDisplayName");
  if (nameEl && adminState.currentUser) {
    nameEl.textContent = adminState.currentUser.name || "Administrator SIMPEL";
  }
}

// 2. Meja Kerja & Tabel Aduan
function initAdminTable() {
  // Filter pills
  const pills = document.querySelectorAll(".tab-filter-pills .tab-pill");
  pills.forEach(pill => {
    pill.addEventListener("click", () => {
      pills.forEach(p => p.classList.remove("active"));
      pill.classList.add("active");
      adminState.activeFilter = pill.getAttribute("data-status");
      renderAdminTable();
    });
  });

  // Search input
  const searchInput = document.getElementById("adminSearchInput");
  searchInput?.addEventListener("input", (e) => {
    adminState.searchQuery = e.target.value.toLowerCase().trim();
    renderAdminTable();
  });

  // Tombol Segarkan Data
  document.getElementById("btnRefreshAdmin")?.addEventListener("click", async () => {
    await adminState.syncFromServer();
    renderAdminTable();
    updateKpiCards();
    renderAdminStatistics();
    showToast("Data aduan berhasil disegarkan dari server.");
  });

  // Tombol Unduh Rekap PDF
  document.getElementById("btnExportAdminPDF")?.addEventListener("click", exportReportsPDF);

  renderAdminTable();
  updateKpiCards();
}

function updateKpiCards() {
  const total = adminState.reports.length;
  const pending = adminState.reports.filter(r => r.status === "pending" || r.status === "Menunggu Verifikasi").length;
  const process = adminState.reports.filter(r => r.status === "proses" || r.status === "Diproses").length;
  const done = adminState.reports.filter(r => r.status === "selesai" || r.status === "Selesai").length;

  const totalEl = document.getElementById("petugasKpiTotal");
  const pendingEl = document.getElementById("petugasKpiPending");
  const processEl = document.getElementById("petugasKpiProcess");
  const doneEl = document.getElementById("petugasKpiDone");
  const sidePendingEl = document.getElementById("sideBadgePending");

  if (totalEl) totalEl.textContent = total;
  if (pendingEl) pendingEl.textContent = pending;
  if (processEl) processEl.textContent = process;
  if (doneEl) doneEl.textContent = done;
  if (sidePendingEl) sidePendingEl.textContent = pending;
}

function getAdminReportUrgency(item) {
  if (item && item.urgency && item.urgency.label) {
    return item.urgency;
  }
  const cat = (item.category || '').toLowerCase();
  const text = `${item.title || ''} ${item.description || ''}`.toLowerCase();
  const upvotes = item.upvote_count || item.upvotes || 0;

  let score = 2;
  if (cat.includes('b3') || cat.includes('berbahaya') || cat.includes('bencana')) score = 6;
  else if (cat.includes('udara') || cat.includes('air')) score = 5;
  else if (cat.includes('drainase') || cat.includes('sungai')) score = 4;
  else if (cat.includes('sampah')) score = 3;

  if (/darurat|korban|kebakaran|meledak|racun|limbah b3|longsor|banjir bandang/.test(text)) score += 3;
  else if (/banjir|bau busuk|sesak|tersumbat total|pencemaran|asap pekat/.test(text)) score += 2;
  else if (/bau|asap|mampet|rusak|kotor|meluap/.test(text)) score += 1;

  score += Math.min(Math.floor(upvotes / 5), 2);
  score = Math.max(1, Math.min(10, score));

  if (score >= 8) return { score, level: 'critical', label: 'DARURAT', color: '#991b1b', bg: '#fee2e2', border: '#fca5a5' };
  if (score >= 6) return { score, level: 'high', label: 'TINGGI', color: '#c2410c', bg: '#ffedd5', border: '#fdba74' };
  if (score >= 4) return { score, level: 'medium', label: 'SEDANG', color: '#b45309', bg: '#fef3c7', border: '#fde68a' };
  return { score, level: 'low', label: 'RENDAH', color: '#15803d', bg: '#dcfce7', border: '#86efac' };
}

function renderAdminTable() {
  const tbody = document.getElementById("adminReportsTableBody");
  if (!tbody) return;

  const filtered = adminState.reports.filter(r => {
    let matchFilter = adminState.activeFilter === "ALL";
    if (!matchFilter) {
      const active = (adminState.activeFilter || "").toLowerCase();
      const st = (r.status || "").toLowerCase();
      if (active === "pending" || active === "menunggu verifikasi") {
        matchFilter = st === "pending" || st === "menunggu verifikasi";
      } else if (active === "proses" || active === "diproses" || active === "sedang diproses") {
        matchFilter = st === "proses" || st === "diproses" || st === "sedang diproses";
      } else if (active === "selesai") {
        matchFilter = st === "selesai";
      } else {
        matchFilter = st === active;
      }
    }
    const matchSearch = r.id.toLowerCase().includes(adminState.searchQuery) ||
      r.title.toLowerCase().includes(adminState.searchQuery) ||
      (r.district || "").toLowerCase().includes(adminState.searchQuery) ||
      (r.category || "").toLowerCase().includes(adminState.searchQuery);
    return matchFilter && matchSearch;
  });

  if (filtered.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="8" style="text-align:center; padding:2rem; color:var(--text-muted);">
          Tidak ditemukan laporan aduan yang sesuai dengan kriteria filter saat ini.
        </td>
      </tr>
    `;
    return;
  }

  tbody.innerHTML = filtered.map(item => {
    const urgency = getAdminReportUrgency(item);
    const upvotes = item.upvote_count || item.upvotes || 0;

    return `
    <tr>
      <td><strong>${escapeHtml(item.id)}</strong></td>
      <td>${item.date}</td>
      <td>
        <strong>${escapeHtml(item.category)}</strong><br>
        <small style="color:var(--text-muted);">${escapeHtml(item.district || "-")}</small>
      </td>
      <td style="text-align:center;">
        <span class="urgency-pill urgency-pill-${urgency.level}" style="font-size:10px; padding:3px 7px; white-space:nowrap;">
          ⚡ ${escapeHtml(urgency.label)} (${urgency.score}/10)
        </span>
        <div style="font-size:10px; color:var(--text-muted); margin-top:3px;">
          👍 ${upvotes} Dukungan
        </div>
      </td>
      <td><strong>${escapeHtml(item.title)}</strong></td>
      <td><img src="${item.photoUrl}" alt="Bukti" class="table-photo-thumb" style="width:48px;height:36px;object-fit:cover;border-radius:4px;border:1px solid #cbd5e1;"></td>
      <td><span class="status-tag ${getStatusClass(item.status)}">${escapeHtml(item.status)}</span></td>
      <td>
        <button type="button" class="btn-outline-red btn-sm" onclick="openActionModal('${item.id}')">
          Tindak Lanjut
        </button>
      </td>
    </tr>
    `;
  }).join("");
}

// 3. Modal Tindak Lanjut Petugas
window.openActionModal = function (id) {
  const report = adminState.reports.find(r => r.id === id);
  if (!report) return;

  const modal = document.getElementById("modalActionPetugas");
  const body = document.getElementById("modalActionBody");
  const urgency = getAdminReportUrgency(report);
  const upvotes = report.upvote_count || report.upvotes || 0;

  body.innerHTML = `
    <div style="display:flex; flex-direction:column; gap:1rem;">
      <div style="background:var(--surface-subtle); padding:1rem; border-radius:var(--radius-sm); border:1px solid var(--border-medium);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:0.4rem;">
          <span style="font-size:11px; font-weight:800; color:#c1121f;">${escapeHtml(report.id)}</span>
          <div style="display:flex; align-items:center; gap:0.4rem;">
            <span class="urgency-pill urgency-pill-${urgency.level}" style="font-size:10px; padding:2px 7px;">
              ⚡ ${escapeHtml(urgency.label)} (${urgency.score}/10)
            </span>
            <span style="font-size:11px; font-weight:700; color:#475569;">👍 ${upvotes} Dukungan Warga</span>
          </div>
        </div>
        <h4 style="font-size:14px; font-weight:800; margin:3px 0;">${escapeHtml(report.title)}</h4>
        <p style="font-size:12px; color:var(--text-body);">${escapeHtml(report.description)}</p>
        <p style="font-size:11px; color:var(--text-muted); margin-top:4px;">
          Lokasi: ${escapeHtml(report.address || "-")} (${escapeHtml(report.district || "-")})
        </p>
      </div>

      <div class="form-field">
        <label class="field-label">Perbarui Status Penanganan:</label>
        <select id="modalNewStatus" class="field-select">
          <option value="Menunggu Verifikasi" ${report.status === "Menunggu Verifikasi" || report.status === "pending" ? "selected" : ""}>Menunggu Verifikasi (Pending)</option>
          <option value="Diproses" ${report.status === "Diproses" || report.status === "proses" ? "selected" : ""}>Verifikasi &amp; Mulai Diproses</option>
          <option value="Selesai" ${report.status === "Selesai" || report.status === "selesai" ? "selected" : ""}>Tandai Selesai Ditangani</option>
          <option value="Ditolak" ${report.status === "Ditolak" ? "selected" : ""}>Tolak Aduan</option>
        </select>
      </div>

      <div class="form-field">
        <label class="field-label">Catatan Resmi Petugas / Tindakan Lapangan:</label>
        <textarea id="modalOfficerNote" class="field-textarea" rows="3" placeholder="Tuliskan tindakan yang telah dilakukan petugas lapangan...">${escapeHtml(report.officerNote || "")}</textarea>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:0.5rem; margin-top:0.5rem;">
        <button type="button" class="btn-outline-red btn-sm" onclick="closeActionModal()">Batal</button>
        <button type="button" class="btn-lapor-submit btn-sm" onclick="saveActionModal('${report.id}')">Simpan Tindak Lanjut</button>
      </div>
    </div>
  `;

  modal.classList.remove("hidden");
};

window.closeActionModal = function () {
  document.getElementById("modalActionPetugas")?.classList.add("hidden");
};

window.saveActionModal = async function (id) {
  const status = document.getElementById("modalNewStatus").value;
  const note = document.getElementById("modalOfficerNote").value.trim();

  // Optimistic update di UI
  adminState.updateReport(id, status, note);
  window.closeActionModal();
  renderAdminTable();
  updateKpiCards();
  renderAdminMapMarkers();

  showToast(`Menyimpan perubahan laporan ${id} ke server...`);

  // Kirim ke backend Laravel API
  const res = await adminApiUpdateStatus(id, status, note);
  if (res && res.success) {
    showToast(`Status laporan ${id} berhasil tersimpan di database.`);
    await adminState.syncFromServer();
    renderAdminTable();
    updateKpiCards();
    renderAdminMapMarkers();
  } else {
    showToast(`Peringatan: Gagal sync ke server, tersimpan di cache lokal.`);
  }
};

function initAdminModals() {
  document.getElementById("btnCloseModalAction")?.addEventListener("click", window.closeActionModal);

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      document.querySelectorAll(".lapor-modal-backdrop").forEach(m => m.classList.add("hidden"));
    }
  });

  document.querySelectorAll(".lapor-modal-backdrop").forEach(b => {
    b.addEventListener("click", (e) => {
      if (e.target === b) b.classList.add("hidden");
    });
  });
}

// 4. Peta Pantau Wilayah (GIS Monitoring Petugas - Identik dengan Peta Warga)
function ensureAdminMapInitialized() {
  if (typeof L === "undefined") {
    setTimeout(ensureAdminMapInitialized, 150);
    return;
  }
  if (!adminState.adminMap) {
    initAdminMap();
  } else {
    adminState.adminMap.invalidateSize(true);
    renderAdminMapMarkers();
  }
}

function initAdminMap() {
  const mapEl = document.getElementById("adminLeafletMap");
  if (!mapEl || typeof L === "undefined") return;

  if (adminState.adminMap) {
    adminState.adminMap.invalidateSize(true);
    renderAdminMapMarkers();
    return;
  }

  // Set default view Bandung (matches society view)
  adminState.adminMap = L.map("adminLeafletMap", {
    zoomControl: true,
    scrollWheelZoom: true
  }).setView([-6.9175, 107.6191], 12);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 18,
    attribution: "&copy; OpenStreetMap"
  }).addTo(adminState.adminMap);

  document.getElementById("filterAdminMapStatus")?.addEventListener("change", renderAdminMapMarkers);
  document.getElementById("filterAdminMapCategory")?.addEventListener("change", renderAdminMapMarkers);
  document.getElementById("btnAdminMapResetBounds")?.addEventListener("click", () => {
    fitAdminMapBounds();
    showToast("Peta berhasil dipusatkan pada seluruh titik laporan.");
  });

  renderAdminMapMarkers();

  setTimeout(() => {
    adminState.adminMap?.invalidateSize(true);
    fitAdminMapBounds();
  }, 200);
}

function fitAdminMapBounds() {
  if (!adminState.adminMap) return;
  const validLatLngs = [];
  adminState.reports.forEach(r => {
    if (r.lat && r.lng) validLatLngs.push([Number(r.lat), Number(r.lng)]);
  });
  adminState.adminMap.invalidateSize(true);
  if (validLatLngs.length > 0) {
    const bounds = L.latLngBounds(validLatLngs);
    adminState.adminMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 14 });
  } else {
    adminState.adminMap.setView([-6.9175, 107.6191], 12);
  }
}

function renderAdminMapMarkers() {
  if (!adminState.adminMap) return;

  adminState.adminMapMarkers.forEach(m => adminState.adminMap.removeLayer(m));
  adminState.adminMapMarkers = [];

  const filterStatus = document.getElementById("filterAdminMapStatus")?.value || "ALL";
  const filterCat = document.getElementById("filterAdminMapCategory")?.value || "ALL";

  const list = adminState.reports.filter(r => {
    if (!r.lat || !r.lng) return false;
    const matchStatus = filterStatus === "ALL" || r.status === filterStatus;
    const matchCat = filterCat === "ALL" || r.category === filterCat;
    return matchStatus && matchCat;
  });

  const usedCoords = {};
  const latLngs = [];

  list.forEach(r => {
    let lat = Number(r.lat);
    let lng = Number(r.lng);

    // Jitter jika koordinat sama persis
    const coordKey = `${lat.toFixed(3)},${lng.toFixed(3)}`;
    if (usedCoords[coordKey]) {
      const step = usedCoords[coordKey];
      const angle = step * (Math.PI / 3);
      const radius = 0.003 * Math.ceil(step / 6);
      lat += Math.sin(angle) * radius;
      lng += Math.cos(angle) * radius;
      usedCoords[coordKey]++;
    } else {
      usedCoords[coordKey] = 1;
    }

    latLngs.push([lat, lng]);

    let pinColor = "#f59e0b"; // Menunggu
    if (r.status === "Diproses") pinColor = "#0284c7";
    if (r.status === "Selesai") pinColor = "#059669";
    if (r.status === "Ditolak") pinColor = "#e11d48";

    const customIcon = L.divIcon({
      className: "lapor-pin",
      html: `<div style="background-color:${pinColor}; width:20px; height:20px; border-radius:50%; border:2.5px solid white; box-shadow:0 2px 6px rgba(0,0,0,0.45);"></div>`,
      iconSize: [20, 20],
      iconAnchor: [10, 10]
    });

    const isAnon = r.isAnonymous || r.reporterName === "Anonim";
    const authorName = escapeHtml(r.reporterName || (isAnon ? "Anonim" : "Warga SIMPEL"));

    const marker = L.marker([lat, lng], { icon: customIcon }).addTo(adminState.adminMap);
    marker.bindPopup(`
      <div style="font-family:'Plus Jakarta Sans',sans-serif; min-width:220px; padding:3px;">
        <span style="font-size:10px; font-weight:800; color:#c1121f;">${escapeHtml(r.type || "PENGADUAN")} - ${escapeHtml(r.id)}</span>
        <h4 style="font-size:13px; font-weight:800; margin:3px 0 4px;">${escapeHtml(r.title)}</h4>
        <p style="font-size:11px; color:#475569; margin-bottom:4px;">Pelapor: <strong>${authorName}</strong> ${isAnon ? '<span style="font-size:9px; background:#f1f5f9; padding:1px 4px; border-radius:3px;">Anonim</span>' : ''}</p>
        <p style="font-size:11px; color:#64748b; margin-bottom:6px;">Lokasi: ${escapeHtml(r.address)} (${escapeHtml(r.district || "-")})</p>
        <div style="font-size:11px; margin-bottom:8px;">Status: <span class="status-tag ${getStatusClass(r.status)}" style="padding:2px 6px; font-size:10px;">${escapeHtml(r.status)}</span></div>
        <button type="button" class="btn-outline-red btn-sm" style="width:100%; margin-top:4px; font-weight:700;" onclick="openActionModal('${r.id}')">
          Tindak Lanjut &rarr;
        </button>
      </div>
    `);

    adminState.adminMapMarkers.push(marker);
  });

  const mapContainer = adminState.adminMap.getContainer();
  if (latLngs.length > 0 && mapContainer && mapContainer.offsetWidth > 0 && mapContainer.offsetHeight > 0) {
    adminState.adminMap.invalidateSize(true);
    const bounds = L.latLngBounds(latLngs);
    adminState.adminMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 14 });
  }
}

// 5. Statistik & Analitik Kinerja Admin
function initAdminStatistics() {
  renderAdminStatistics();
}

function renderAdminStatistics() {
  const total = adminState.reports.length;
  if (total === 0) return;

  // Donut Klasifikasi
  const typeCounts = { PENGADUAN: 0, ASPIRASI: 0, "PERMINTAAN INFORMASI": 0 };
  adminState.reports.forEach(r => {
    typeCounts[r.type] = (typeCounts[r.type] || 0) + 1;
  });

  const chartKlas = document.getElementById("chartKlasifikasi");
  if (chartKlas) {
    chartKlas.innerHTML = `
      <div style="display:flex; align-items:center; gap:1.5rem;">
        <svg width="120" height="120" viewBox="0 0 36 36">
          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#e2e8f0" stroke-width="5"/>
          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#c1121f" stroke-width="5" stroke-dasharray="${(typeCounts.PENGADUAN / total) * 100}, 100"/>
        </svg>
        <div style="font-size:12px; display:flex; flex-direction:column; gap:4px;">
          <div><strong style="color:#c1121f;">Pengaduan:</strong> ${typeCounts.PENGADUAN} laporan</div>
          <div><strong style="color:#0284c7;">Aspirasi:</strong> ${typeCounts.ASPIRASI} laporan</div>
          <div><strong style="color:#059669;">Permintaan Info:</strong> ${typeCounts["PERMINTAAN INFORMASI"]} laporan</div>
        </div>
      </div>
    `;
  }

  // Status Pie
  const chartStatPie = document.getElementById("chartStatusPie");
  if (chartStatPie) {
    const pendingCount = adminState.reports.filter(r => r.status === "pending" || r.status === "Menunggu Verifikasi").length;
    const processCount = adminState.reports.filter(r => r.status === "proses" || r.status === "Diproses").length;
    const completed = adminState.reports.filter(r => r.status === "selesai" || r.status === "Selesai").length;

    chartStatPie.innerHTML = `
      <div style="display:flex; align-items:center; gap:1.5rem;">
        <svg width="120" height="120" viewBox="0 0 36 36">
          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#e2e8f0" stroke-width="5"/>
          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#059669" stroke-width="5" stroke-dasharray="${(completed / total) * 100}, 100"/>
        </svg>
        <div style="font-size:12px; display:flex; flex-direction:column; gap:4px;">
          <div><strong style="color:#f59e0b;">Menunggu:</strong> ${pendingCount} aduan</div>
          <div><strong style="color:#0284c7;">Diproses:</strong> ${processCount} aduan</div>
          <div><strong style="color:#059669;">Selesai:</strong> ${completed} aduan</div>
        </div>
      </div>
    `;
  }

  // Baris Bar Kategori
  const catBars = document.getElementById("chartCategoryBars");
  if (catBars) {
    const catCounts = {};
    adminState.reports.forEach(r => catCounts[r.category] = (catCounts[r.category] || 0) + 1);

    catBars.innerHTML = Object.entries(catCounts).map(([cat, c]) => {
      const pct = Math.round((c / total) * 100);
      return `
        <div class="stacked-bar-item">
          <div class="bar-labels-row">
            <span>${escapeHtml(cat)}</span>
            <span>${c} aduan (${pct}%)</span>
          </div>
          <div class="bar-track">
            <div class="bar-progress-red" style="width: ${pct}%;"></div>
          </div>
        </div>
      `;
    }).join("");
  }

  // Baris Bar Wilayah
  const distBars = document.getElementById("chartDistrictBars");
  if (distBars) {
    const distCounts = {};
    adminState.reports.forEach(r => distCounts[r.district || "Lainnya"] = (distCounts[r.district || "Lainnya"] || 0) + 1);

    distBars.innerHTML = Object.entries(distCounts).map(([dist, c]) => {
      const pct = Math.round((c / total) * 100);
      return `
        <div class="stacked-bar-item">
          <div class="bar-labels-row">
            <span>${escapeHtml(dist)}</span>
            <span>${c} aduan (${pct}%)</span>
          </div>
          <div class="bar-track">
            <div class="bar-progress-red" style="width: ${pct}%;"></div>
          </div>
        </div>
      `;
    }).join("");
  }
}

// 6. Ekspor Rekapitulasi PDF Resmi Petugas
function exportReportsPDF() {
  if (typeof window.jspdf === 'undefined' || typeof window.jspdf.jsPDF === 'undefined') {
    showToast("Memuat komponen PDF, silakan coba sesaat lagi...");
    return;
  }

  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });

  // Header Banner Merah Khas SIMPEL
  doc.setFillColor(193, 18, 31);
  doc.rect(0, 0, 297, 8, 'F');

  // Kop Resmi Dinas
  doc.setFont('helvetica', 'bold');
  doc.setFontSize(15);
  doc.setTextColor(30, 41, 59);
  doc.text("PEMERINTAH KOTA — DINAS LINGKUNGAN HIDUP & KEBERSIHAN", 14, 18);

  doc.setFontSize(11);
  doc.setTextColor(193, 18, 31);
  doc.text("REKAPITULASI RESMI PENGADUAN & ASPIRASI MASYARAKAT (SIMPEL)", 14, 24);

  // Metadata Cetak
  doc.setFont('helvetica', 'normal');
  doc.setFontSize(8.5);
  doc.setTextColor(100, 116, 139);
  const nowFormatted = new Date().toLocaleString('id-ID', {
    weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
    hour: '2-digit', minute: '2-digit', second: '2-digit'
  });
  doc.text(`Dicetak pada: ${nowFormatted} | Total Aduan: ${adminState.reports.length} Laporan | Petugas: ${adminState.currentUser ? adminState.currentUser.name : 'Administrator SIMPEL'}`, 14, 30);

  // Garis Pemisah Tipis
  doc.setDrawColor(226, 232, 240);
  doc.setLineWidth(0.5);
  doc.line(14, 33, 283, 33);

  // Data Tabel
  const tableData = adminState.reports.map(r => [
    r.id,
    r.date,
    r.type,
    r.category,
    r.district || '-',
    r.title,
    r.address || '-',
    r.status,
    r.officerNote || '-'
  ]);

  doc.autoTable({
    startY: 36,
    head: [["No. Tiket", "Tanggal", "Tipe", "Kategori", "Wilayah", "Judul Aduan", "Alamat Lokasi", "Status", "Catatan Petugas"]],
    body: tableData,
    theme: 'grid',
    styles: {
      fontSize: 8,
      cellPadding: 2.5,
      valign: 'middle'
    },
    headStyles: {
      fillColor: [193, 18, 31],
      textColor: [255, 255, 255],
      fontStyle: 'bold',
      halign: 'center'
    },
    columnStyles: {
      0: { cellWidth: 26, fontStyle: 'bold' },
      1: { cellWidth: 20 },
      2: { cellWidth: 20, halign: 'center' },
      3: { cellWidth: 24 },
      4: { cellWidth: 25 },
      5: { cellWidth: 48 },
      6: { cellWidth: 45 },
      7: { cellWidth: 28, fontStyle: 'bold', halign: 'center' },
      8: { cellWidth: 'auto' }
    },
    didParseCell: function (data) {
      if (data.section === 'body' && data.column.index === 7) {
        const val = data.cell.raw;
        if (val === "Selesai") {
          data.cell.styles.textColor = [5, 150, 105];
        } else if (val === "Diproses") {
          data.cell.styles.textColor = [2, 132, 199];
        } else if (val === "Ditolak") {
          data.cell.styles.textColor = [220, 38, 38];
        } else {
          data.cell.styles.textColor = [217, 119, 6];
        }
      }
    },
    foot: [["", "", "", "", "", "", "", "", `Halaman ${doc.internal.getNumberOfPages()}`]],
    footStyles: {
      fillColor: [248, 250, 252],
      textColor: [148, 163, 184],
      fontSize: 7,
      halign: 'right'
    }
  });

  const timestamp = Date.now();
  doc.save(`Rekap_Aduan_SIMPEL_${timestamp}.pdf`);
  showToast("File Rekapitulasi PDF resmi berhasil diunduh.");
}

// 7. Logout Petugas
function initAdminLogout() {
  document.getElementById("btnAdminLogout")?.addEventListener("click", () => {
    localStorage.removeItem("sipelik_current_user");
    localStorage.removeItem("token");
    localStorage.removeItem("simpel_token");
    localStorage.removeItem("simpel_admin_token");
    showToast("Anda telah keluar dari Portal Petugas.");
    setTimeout(() => {
      window.location.href = "/";
    }, 400);
  });
}

// 8. Utilities
function getStatusClass(status) {
  if (status === "Diproses") return "process";
  if (status === "Selesai") return "completed";
  if (status === "Ditolak") return "rejected";
  return "pending";
}

function showToast(msg) {
  const container = document.getElementById("laporToastContainer");
  if (!container) return;

  const toast = document.createElement("div");
  toast.className = "toast-msg";
  toast.textContent = msg;
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = "0";
    toast.style.transform = "translateY(6px)";
    toast.style.transition = "all 0.2s ease";
    setTimeout(() => toast.remove(), 200);
  }, 2500);
}

function escapeHtml(str) {
  if (!str) return "";
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}
