<style>
:root{--teal:#0d9488;--teal-tua:#0f766e;--blue:#0284c7;--ink:#0f172a;--muted:#64748b;--garis:#e2e8f0;--bg:#f4f7fb;--side:#0c2d3f}
*{box-sizing:border-box}
body{margin:0;font-family:Poppins,"Segoe UI",Arial,sans-serif;background:var(--bg);color:var(--ink);line-height:1.5;-webkit-text-size-adjust:100%}

/* ===== TOPBAR ===== */
header{position:sticky;top:0;z-index:20;background:#fff;border-bottom:1px solid var(--garis);padding:12px 28px}
header>div{display:flex;align-items:center;justify-content:flex-start;gap:12px}
header b{font-size:1.05rem}
header small{color:var(--muted)}
.logout{margin-left:auto;color:#334155;background:#fff;border:1px solid #cbd5e1;padding:8px 16px;border-radius:10px;text-decoration:none;font-weight:600;font-size:.9rem;white-space:nowrap}
.logout:hover{background:#f1f5f9}
.menu-btn{display:none;width:42px;height:42px;padding:0;font-size:1.3rem;background:#f1f5f9;color:#0f172a;border-radius:10px}

/* ===== KERANGKA ===== */
.wrap{max-width:1180px;margin:24px auto;padding:0 16px}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(96px,1fr));gap:14px;margin-bottom:20px}
.card{background:#fff;border:1px solid var(--garis);border-radius:16px;padding:18px;box-shadow:0 1px 3px rgba(15,23,42,.06)}
.stats .card{text-align:left;padding:16px 18px;font-size:.85rem;color:var(--muted);border-left:4px solid var(--teal)}
.stats .card:nth-child(2){border-left-color:var(--blue)}
.stats .card:nth-child(3){border-left-color:#16a34a}
.number{font-size:1.9rem;font-weight:800;color:var(--ink);line-height:1.2}
.panel{background:#fff;border-radius:16px;border:1px solid var(--garis);overflow:hidden;box-shadow:0 1px 3px rgba(15,23,42,.06)}
.panel h2{margin:0;padding:16px 20px;font-size:1.05rem;border-bottom:1px solid var(--garis)}
.card h3{margin:0 0 4px;font-size:1.05rem}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px}
.grid>*{min-width:0}
.grid>.panel{grid-column:1/-1}
.alert{margin-bottom:14px;padding:12px 14px;border-radius:10px}
.success{background:#dcfce7;color:#166534}
.error{background:#fee2e2;color:#991b1b}
.kosong{text-align:center;color:var(--muted);padding:28px 12px}

/* ===== TOMBOL ===== */
.btn,button{border:0;border-radius:10px;background:var(--teal);color:#fff;padding:9px 14px;min-height:38px;font:inherit;font-weight:600;font-size:.88rem;text-decoration:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px}
.btn:hover,button:hover{filter:brightness(1.08)}
.btn:focus-visible,button:focus-visible,a:focus-visible{outline:3px solid rgba(2,132,199,.45);outline-offset:2px}

/* ===== TABEL ===== */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.92rem}
th,td{padding:12px 16px;border-bottom:1px solid #eef2f7;text-align:left;vertical-align:middle}
th{background:#f8fafc;color:#475569;font-weight:600;font-size:.82rem;white-space:nowrap;border-bottom:1px solid var(--garis)}
td{white-space:nowrap}
td.panjang,td:has(textarea){white-space:normal;min-width:200px}
.aksi{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
table .btn,table button{min-height:34px;padding:6px 12px;font-size:.85rem}
table select,table input{min-height:34px;padding:6px 10px;font-size:.88rem}
table input{width:150px}
table input[type="password"]{width:160px}
table select{width:auto;min-width:120px}
table select[name="role"]{min-width:180px}
.aksi form.inline{flex-wrap:nowrap}
.aksi .btn{margin-left:0 !important}
table a.btn:not([style]){background:#fff;color:var(--teal-tua);border:1px solid #99f6e4}
table a.btn:not([style]):hover{background:#f0fdfa;filter:none}
tbody tr:hover{background:#f8fafc}
tbody tr:last-child td{border-bottom:0}
.badge{display:inline-block;padding:3px 11px;border-radius:999px;font-size:.78rem;font-weight:700}
.menunggu{background:#fef3c7;color:#92400e}
.diperiksa{background:#e0f2fe;color:#075985}
.selesai{background:#dcfce7;color:#166534}

/* ===== FORM ===== */
form.inline{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
select,input,textarea{font:inherit;font-size:.92rem;border:1px solid #cbd5e1;border-radius:10px;padding:8px 10px;max-width:100%;background:#fff}
select:focus,input:focus,textarea:focus{outline:none;border-color:var(--teal);box-shadow:0 0 0 3px rgba(13,148,136,.18)}
textarea{width:100%;min-height:78px;resize:vertical}
label{display:block;font-size:.85rem;font-weight:600;color:#334155;margin-top:8px}

/* ===== SIDEBAR (hanya halaman yang punya menu, yaitu admin) ===== */
body:has(nav.wrap){display:grid;grid-template-columns:252px minmax(0,1fr);grid-template-rows:auto 1fr;min-height:100vh}
body:has(nav.wrap) header{grid-column:2;grid-row:1}
body:has(nav.wrap)>div.wrap{grid-column:2;grid-row:2;width:100%;max-width:none;margin:0;padding:24px 28px}
nav.wrap{grid-column:1;grid-row:1/3;position:sticky;top:0;height:100vh;overflow-y:auto;margin:0;max-width:none;padding:0;background:var(--side)}
nav.wrap .card{display:flex !important;flex-direction:column !important;flex-wrap:nowrap !important;gap:2px !important;padding:16px 12px !important;background:transparent;border:0;border-radius:0;box-shadow:none}
.brand{display:flex;align-items:center;gap:10px;padding:6px 10px 18px;color:#fff;font-weight:700;font-size:1.05rem}
.brand i{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,#14b8a6,#0284c7);display:grid;place-items:center;font-style:normal;font-size:1.2rem}
.grup{padding:14px 12px 6px;color:#7dd3c8;font-size:.78rem;font-weight:600}

/* Penyesuaian Link Sidebar dengan Icon */
nav.wrap .btn{display:flex;align-items:center;justify-content:flex-start;gap:10px;background:transparent;color:#cbd5e1;font-weight:500;padding:10px 12px;border-radius:10px;white-space:nowrap;position:relative}
nav.wrap .btn i{font-size:1.1rem;width:20px;text-align:center}
nav.wrap .btn:hover{background:rgba(255,255,255,.08);color:#fff;filter:none}
nav.wrap .btn.aktif{background:rgba(45,212,191,.16);color:#fff;font-weight:600}
nav.wrap .btn.aktif::before{content:"";position:absolute;left:-12px;top:8px;bottom:8px;width:4px;border-radius:0 4px 4px 0;background:#2dd4bf}
.scrim{display:none}

/* ===== TOOLBAR HALAMAN, BADGE ROLE, TOMBOL ===== */
.toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:24px}
.toolbar h2{margin:0;font-size:1.25rem}
.toolbar p{margin:4px 0 0;color:var(--muted);font-size:.88rem}
.role{display:inline-block;padding:3px 11px;border-radius:999px;font-size:.78rem;font-weight:700;background:#e2e8f0;color:#334155}
.role-administrator{background:#ede9fe;color:#5b21b6}
.role-dokter{background:#e0f2fe;color:#075985}
.role-asisten{background:#ccfbf1;color:#115e59}
.role-apoteker{background:#fef3c7;color:#92400e}
.btn-garis{background:#fff;color:#334155;border:1px solid #cbd5e1}
.btn-garis:hover{background:#f1f5f9;filter:none}
.btn-bahaya,table a.btn.btn-bahaya{background:#dc2626;color:#fff;border:0}
.hint{font-size:.78rem;color:var(--muted);margin:4px 0 0}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}

/* ===== MODAL ===== */
dialog.modal{border:0;padding:0;border-radius:18px;width:min(520px,calc(100vw - 32px));max-height:calc(100vh - 32px);color:var(--ink);box-shadow:0 25px 60px rgba(15,23,42,.35);overflow:hidden}
dialog.modal.kecil{width:min(420px,calc(100vw - 32px))}
dialog.modal[open]{display:flex;flex-direction:column;animation:modalMasuk .22s ease}
dialog.modal::backdrop{background:rgba(15,23,42,.55);backdrop-filter:blur(2px)}
@keyframes modalMasuk{from{opacity:0;transform:translateY(14px) scale(.98)}to{opacity:1;transform:none}}
.modal-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 22px;border-bottom:1px solid var(--garis)}
.modal-head h3{margin:0;font-size:1.1rem}
.modal-x{width:36px;height:36px;min-height:36px;padding:0;background:#f1f5f9;color:#475569;font-size:1.4rem;line-height:1}
.modal-x:hover{background:#e2e8f0;filter:none}
.modal-form{display:flex;flex-direction:column;min-height:0;margin:0}
.modal-body{padding:18px 22px;overflow-y:auto}
.modal-body label:first-child{margin-top:0}
.modal-body input,.modal-body select,.modal-body textarea{width:100%;margin-top:6px}
.modal-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 22px;background:#f8fafc;border-top:1px solid var(--garis)}
@media(prefers-reduced-motion:reduce){dialog.modal[open]{animation:none}}

/* ===== SCROLLBAR ===== */
html{scroll-behavior:smooth}
::-webkit-scrollbar{width:12px;height:12px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-corner{background:transparent}
::-webkit-scrollbar-thumb{background:#cbd5e1;border:3px solid transparent;border-radius:999px;background-clip:content-box;transition:background .2s}
::-webkit-scrollbar-thumb:hover{background:#0d9488;background-clip:content-box;border:3px solid transparent}
nav.wrap::-webkit-scrollbar{width:10px}
nav.wrap::-webkit-scrollbar-thumb{background:rgba(255,255,255,.22);background-clip:content-box}
nav.wrap::-webkit-scrollbar-thumb:hover{background:#2dd4bf;background-clip:content-box}
@supports not selector(::-webkit-scrollbar){
  *{scrollbar-width:thin;scrollbar-color:#cbd5e1 transparent}
  nav.wrap{scrollbar-color:rgba(255,255,255,.3) transparent}
}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}

/* ===== TABLET / HP ===== */
@media(max-width:900px){
  body:has(nav.wrap){grid-template-columns:minmax(0,1fr)}
  body:has(nav.wrap) header,body:has(nav.wrap)>div.wrap{grid-column:1}
  body:has(nav.wrap)>div.wrap{padding:16px}
  nav.wrap{position:fixed;left:0;top:0;bottom:0;width:264px;z-index:50;transform:translateX(-100%);transition:transform .3s}
  body.nav-open nav.wrap{transform:none}
  .scrim{position:fixed;inset:0;z-index:40;background:rgba(15,23,42,.5)}
  body.nav-open .scrim{display:block}
  body.nav-open{overflow:hidden}
  .menu-btn{display:inline-flex}
}
@media(max-width:700px){
  header{padding:10px 14px}
  .wrap{margin:14px auto}

  /* tabel berubah jadi kartu per baris */
  table,thead,tbody,tr,td{display:block;width:100%}
  thead{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)}
  tbody tr{padding:6px 14px;border-bottom:8px solid var(--bg)}
  td{display:grid;grid-template-columns:34% 1fr;gap:10px;padding:9px 0;border-bottom:1px solid #f1f5f9}
  td:last-child{border-bottom:0}
  td::before{content:attr(data-label);font-size:.78rem;font-weight:700;color:var(--muted)}
  td.kosong{display:block}td.kosong::before{content:none}

  form.inline{flex-direction:column;align-items:stretch}
  form.inline select,form.inline input,form.inline button{width:100%}
  td{white-space:normal}
  dialog.modal,dialog.modal.kecil{width:100vw;max-width:100vw;margin:auto 0 0;border-radius:18px 18px 0 0}
  .row2{grid-template-columns:1fr}
  .modal-foot{flex-direction:column-reverse}
  .modal-foot .btn,.modal-foot button{width:100%}
  table form.inline input,table form.inline select,table form.inline button{width:100% !important;min-width:0}
  .aksi{flex-direction:column;align-items:stretch}
  td .btn{margin:0 !important;width:100%}
  table .btn,table button,table select,table input{min-height:44px;font-size:16px;padding:8px 12px}

  .btn,button{min-height:44px}
  select,input,textarea{font-size:16px;min-height:44px}
  textarea{min-height:90px}
}
@media(prefers-reduced-motion:reduce){*{transition:none !important}}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 1. Tabel: beri label tiap sel (untuk tampilan kartu di HP) dan pesan kalau data kosong
    document.querySelectorAll('table').forEach(function (tabel) {
        var judul = [].map.call(tabel.querySelectorAll('thead th'), function (th) { return th.textContent.trim(); });
        var isi = tabel.querySelector('tbody');
        if (isi && !isi.querySelector('tr')) {
            isi.innerHTML = '<tr><td class="kosong" colspan="' + judul.length + '">Belum ada data</td></tr>';
        }
        tabel.querySelectorAll('tbody tr').forEach(function (baris) {
            var akhir = baris.lastElementChild;
            if (akhir && akhir.querySelector('form, a.btn') && !akhir.querySelector('.aksi')) {
                var wadah = document.createElement('div');
                wadah.className = 'aksi';
                while (akhir.firstChild) { wadah.appendChild(akhir.firstChild); }
                akhir.appendChild(wadah);
            }
            [].forEach.call(baris.children, function (sel, i) {
                if (!sel.querySelector('form, textarea') && sel.textContent.trim().length > 28) { sel.classList.add('panjang'); }
                if (judul[i]) { sel.setAttribute('data-label', judul[i]); }
            });
        });
    });

    // 2. Sidebar: susun menu admin jadi kelompok, tandai halaman aktif, tombol menu untuk HP
    var kotak = document.querySelector('nav.wrap .card');
    if (!kotak) { return; }

    var links = [].slice.call(kotak.querySelectorAll('a'));
    var logout = document.querySelector('.logout');
    var ada = function (nama) { return links.some(function (a) { return a.textContent.trim() === nama; }); };

    if (logout && !ada('Dashboard')) {
        var d = document.createElement('a');
        d.className = 'btn';
        d.textContent = 'Dashboard';
        d.href = logout.href.replace(/logout\/?$/, 'dashboard');
        links.push(d);
    }

    // Daftar Icon Bootstrap
    var iconMap = {
        'Dashboard': 'bi-speedometer2',
        'Ringkasan': 'bi-pie-chart',
        'Pasien': 'bi-person',
        'Penugasan': 'bi-clipboard-check',
        'Pemeriksaan': 'bi-heart-pulse',
        'Hasil': 'bi-file-earmark-medical',
        'Resep': 'bi-capsule',
        'Semua Petugas': 'bi-people',
        'Dokter': 'bi-person-badge',
        'Asisten': 'bi-person-badge-fill',
        'Karyawan': 'bi-person-workspace',
        'Apoteker': 'bi-capsule-pill',
        'Administrator': 'bi-shield-lock'
    };

    var kelompok = [
        ['Utama',   ['Dashboard', 'Ringkasan']],
        ['Pasien',  ['Pasien', 'Penugasan', 'Pemeriksaan', 'Hasil', 'Resep']],
        ['Petugas', ['Semua Petugas', 'Dokter', 'Asisten', 'Karyawan', 'Apoteker', 'Administrator']]
    ];

    kotak.innerHTML = '<div class="brand"><i class="bi bi-hospital"></i>Rumah Sakit</div>';
    var terpakai = [];

    kelompok.forEach(function (k) {
        var item = k[1].map(function (n) {
            return links.filter(function (a) { return a.textContent.trim() === n; })[0];
        }).filter(Boolean);
        if (!item.length) { return; }
        var label = document.createElement('div');
        label.className = 'grup';
        label.textContent = k[0];
        kotak.appendChild(label);
        item.forEach(function (a) { 
            var name = a.textContent.trim();
            var icon = iconMap[name] ? '<i class="bi ' + iconMap[name] + '"></i>' : '<i class="bi bi-circle"></i>';
            a.innerHTML = icon + '<span>' + name + '</span>';
            kotak.appendChild(a); 
        });
        terpakai = terpakai.concat(item);
    });
    
    links.forEach(function (a) { 
        if (terpakai.indexOf(a) < 0) { 
            var name = a.textContent.trim();
            var icon = iconMap[name] ? '<i class="bi ' + iconMap[name] + '"></i>' : '<i class="bi bi-circle"></i>';
            a.innerHTML = icon + '<span>' + name + '</span>';
            kotak.appendChild(a); 
        } 
    });

    var sini = location.pathname.replace(/\/$/, '');
    links.forEach(function (a) {
        if (new URL(a.href, location.href).pathname.replace(/\/$/, '') === sini) { a.classList.add('aktif'); }
    });

    var tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.className = 'menu-btn';
    tombol.setAttribute('aria-label', 'Buka menu');
    tombol.innerHTML = '&#9776;';
    var bar = document.querySelector('header>div');
    if (bar) { bar.insertBefore(tombol, bar.firstChild); }

    var tirai = document.createElement('div');
    tirai.className = 'scrim';
    document.body.appendChild(tirai);

    var tutup = function () { document.body.classList.remove('nav-open'); };
    tombol.addEventListener('click', function () { document.body.classList.toggle('nav-open'); });
    tirai.addEventListener('click', tutup);
    links.forEach(function (a) { a.addEventListener('click', tutup); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { tutup(); } });
});
</script>
<script>
// Modal: tombol dengan data-modal membuka <dialog>, data-isi (JSON) mengisi form di dalamnya
(function () {
    function konfirmasi(teks, href) {
        var d = document.getElementById('dlg-konfirmasi');
        if (!d) {
            d = document.createElement('dialog');
            d.id = 'dlg-konfirmasi';
            d.className = 'modal kecil';
            d.innerHTML = '<div class="modal-head"><h3>Konfirmasi</h3><button type="button" class="modal-x" data-tutup aria-label="Tutup">&times;</button></div>' +
                '<div class="modal-body"><p class="pesan" style="margin:0"></p></div>' +
                '<div class="modal-foot"><button type="button" class="btn-garis" data-tutup>Batal</button><a class="btn btn-bahaya" id="ya-hapus" href="#">Ya, hapus</a></div>';
            document.body.appendChild(d);
        }
        d.querySelector('.pesan').textContent = teks;
        d.querySelector('#ya-hapus').href = href;
        d.showModal();
    }

    document.addEventListener('click', function (e) {
        var buka = e.target.closest('[data-modal]');
        if (buka) {
            e.preventDefault();
            var d = document.getElementById(buka.getAttribute('data-modal'));
            if (!d) { return; }
            var data = {};
            try { data = JSON.parse(buka.getAttribute('data-isi') || '{}'); } catch (x) {}
            var form = d.querySelector('form');
            Object.keys(data).forEach(function (k) {
                if (k === '_action') { if (form) { form.action = data[k]; } }
                else if (k === '_judul') { var t = d.querySelector('.modal-head h3'); if (t) { t.textContent = data[k]; } }
                else { var el = d.querySelector('[name="' + k + '"]'); if (el) { el.value = (data[k] === null ? '' : data[k]); } }
            });
            d.showModal();
            var awal = d.querySelector('input:not([type=hidden]), select, textarea');
            if (awal) { awal.focus(); }
            return;
        }

        var hapus = e.target.closest('[data-konfirmasi]');
        if (hapus) { e.preventDefault(); konfirmasi(hapus.getAttribute('data-konfirmasi'), hapus.href); return; }

        var tutup = e.target.closest('[data-tutup]');
        if (tutup) { var dlg = tutup.closest('dialog'); if (dlg) { dlg.close(); } return; }

        if (e.target.tagName === 'DIALOG') { e.target.close(); }   // klik di luar kotak
    });
})();
</script>