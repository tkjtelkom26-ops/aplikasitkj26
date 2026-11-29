<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$halamanAktif = basename($_SERVER['PHP_SELF']);
function menuAktif($halaman, $halamanAktif) {
    return $halaman === $halamanAktif ? 'active' : '';
}
?>
<style>
*{box-sizing:border-box}
html body{margin:0 !important;padding:0 !important;background-color:#f2f7f4 !important;background-image:radial-gradient(circle at top right,#dcfce7 0%,transparent 50%),radial-gradient(circle at bottom left,#d1fae5 0%,transparent 45%) !important;background-attachment:fixed !important;color:#0f2922;font-family:"Segoe UI",system-ui,sans-serif !important}
/* topbar + drawer */
.wms-topbar{display:flex;align-items:center;justify-content:space-between;max-width:1100px;margin:0 auto;padding:14px 20px}
.wms-burger{width:34px;height:28px;display:grid;gap:5px;align-content:center;cursor:pointer}
.wms-burger i{display:block;height:3px;background:#064e3b;border-radius:2px}
.wms-burger i:nth-child(2){width:70%}
.wms-brand{font-weight:800;font-size:20px;color:#064e3b}
.wms-brand b{color:#059669}
.wms-user{display:flex;align-items:center;gap:8px;background:#064e3b;color:#ecfdf5;border-radius:999px;padding:5px 14px 5px 5px;font-size:13px;font-weight:700}
.wms-user i{width:26px;height:26px;border-radius:50%;background:#10b981;display:grid;place-items:center;font-style:normal;font-size:14px}
.wms-overlay{position:fixed;inset:0;background:rgba(2,44,34,.5);opacity:0;pointer-events:none;transition:opacity .2s;z-index:1000}
.wms-drawer{position:fixed;top:0;left:0;bottom:0;width:260px;background:linear-gradient(180deg,#064e3b 0%,#022c22 100%);padding:22px 16px;transform:translateX(-100%);transition:transform .25s;z-index:1001;overflow-y:auto;box-shadow:6px 0 24px rgba(6,78,59,.2)}
body.wms-open .wms-overlay{opacity:1;pointer-events:auto}
body.wms-open .wms-drawer{transform:none}
.wms-logo{font-size:20px;font-weight:800;color:#ecfdf5}
.wms-logo b{color:#34d399}
.wms-sub{font-size:12px;color:#a7f3d0;margin-top:2px}
.wms-grp{margin:22px 0 8px;font-size:11px;font-weight:700;letter-spacing:1.5px;color:#6ee7b7}
html body .wms-drawer a{display:block;padding:11px 14px;border-radius:12px;font-size:14px;font-weight:600;margin-bottom:4px;color:#d1fae5 !important;background:transparent !important;text-decoration:none;box-shadow:none !important;transform:none !important}
html body .wms-drawer a:hover{background:rgba(52,211,153,.18) !important;color:#fff !important}
html body .wms-drawer a.active{background:linear-gradient(135deg,#10b981,#059669) !important;color:#fff !important;box-shadow:0 4px 14px rgba(16,185,129,.35) !important}
html body .wms-drawer a.portal{background:rgba(2,44,34,.65) !important;border:1px solid rgba(110,231,183,.3)}
html body .wms-drawer a.logout{color:#fca5a5 !important}
/* gaya bersama halaman baru */
.wms-wrap{max-width:1100px;margin:0 auto;padding:0 20px 40px}
.wms-hero{background:linear-gradient(120deg,#10b981,#059669);color:#fff;border-radius:6px;padding:32px 36px;display:flex;align-items:center;justify-content:space-between;min-height:150px}
.wms-hero h1{margin:0;font-size:30px;font-weight:600;letter-spacing:.5px;color:#fff}
.wms-hero p{margin:10px 0 0;font-size:15px;color:#fff}
.wms-hero p b{display:block;font-size:16px}
.wms-hero .art{font-size:88px;line-height:1;padding-right:16px}
.wms-short{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:24px 0 22px;text-align:center}
.wms-short a{display:flex;flex-direction:column;align-items:center;gap:8px;font-size:12px;font-weight:600;color:#064e3b;text-decoration:none}
.wms-short i{width:56px;height:56px;border-radius:50%;background:#064e3b;color:#fff;border:3px solid #fff;box-shadow:0 4px 12px rgba(6,78,59,.25);display:grid;place-items:center;font-size:24px;font-style:normal}
.wms-short a.on i{background:linear-gradient(135deg,#10b981,#059669)}
.wms-box{background:#fff;border:1px solid #d8e8df;border-radius:20px;box-shadow:0 10px 30px rgba(6,78,59,.06);padding:24px 26px}
/* rapikan halaman lama (Data Barang, Riwayat, Laporan, dll) */
html body .main{max-width:1100px !important;margin:0 auto !important;padding:0 20px 40px !important}
html body .container{max-width:1100px !important;margin:10px auto 40px !important}
html body a[href*="tambah"]{background:linear-gradient(90deg,#10b981,#059669) !important;color:#fff !important;border-radius:999px !important}
html body td .status,html body td span.status{background:#d1fae5 !important;color:#065f46 !important;padding:5px 14px !important;border-radius:999px !important;font-size:12px !important;font-weight:700 !important}
html body td .status.rusak{background:#fee2e2 !important;color:#b91c1c !important}
@media (max-width:720px){.wms-user b{display:none}.wms-user{padding:5px}.wms-hero{padding:22px 20px}.wms-hero h1{font-size:24px}.wms-hero .art{font-size:60px;padding-right:0}.wms-box{padding:18px 16px}}
</style>

<div class="wms-overlay" id="wmsOverlay"></div>

<aside class="wms-drawer">
    <div class="wms-logo">WAREHOUSE <b>TKJ</b></div>
    <div class="wms-sub">Inventory Management System</div>

    <div class="wms-grp">MENU UTAMA</div>
    <a class="portal" href="../index.php">← Portal Utama</a>
    <a class="<?= menuAktif('dashboard.php', $halamanAktif) ?>" href="dashboard.php">▦ Dashboard</a>
    <a class="<?= menuAktif('index.php', $halamanAktif) ?>" href="index.php">▤ Data Barang</a>

    <div class="wms-grp">MANAJEMEN</div>
    <a class="<?= menuAktif('barang_masuk.php', $halamanAktif) ?>" href="barang_masuk.php">＋ Barang Masuk</a>
    <a class="<?= menuAktif('barang_keluar.php', $halamanAktif) ?>" href="barang_keluar.php">－ Barang Keluar</a>
    <a class="<?= menuAktif('barang_rusak.php', $halamanAktif) ?>" href="barang_rusak.php">⚠ Barang Rusak</a>
    <a class="<?= menuAktif('stock_opname.php', $halamanAktif) ?>" href="stock_opname.php">▣ Stock Opname</a>

    <a class="<?= menuAktif('riwayat.php', $halamanAktif) ?>" href="riwayat.php">▤ Riwayat Transaksi</a>
    <a class="<?= menuAktif('laporan.php', $halamanAktif) ?>" href="laporan.php">▥ Laporan</a>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a class="<?= menuAktif('manajemen_pengguna.php', $halamanAktif) ?>" href="manajemen_pengguna.php">♙ Manajemen Pengguna</a>
    <?php endif; ?>
    <a class="logout" href="logout.php">↪ Logout</a>
</aside>

<header class="wms-topbar">
    <div class="wms-burger" id="wmsBurger" role="button" tabindex="0" aria-label="Buka menu"><i></i><i></i><i></i></div>
    <div class="wms-brand">WAREHOUSE <b>TKJ</b></div>
    <div class="wms-user"><i>♙</i><b>Administrator</b></div>
</header>

<script>
(function(){
  var b=document.body,o=document.getElementById('wmsOverlay'),t=document.getElementById('wmsBurger');
  function f(){b.classList.toggle('wms-open')}
  t.addEventListener('click',f);
  t.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();f()}});
  o.addEventListener('click',f);
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&b.classList.contains('wms-open'))f()});
})();
</script>
