<style>
html body .sidebar{position:fixed !important;top:0;left:0;bottom:0;width:270px !important;height:auto !important;transform:translateX(-100%);transition:transform .25s;z-index:1050 !important;overflow-y:auto}
body.wms-open .sidebar{transform:none}
html body .main-wrap{margin:0 auto !important;max-width:1200px !important;padding:64px 20px 40px !important}
.wms-burger{position:fixed;top:14px;left:16px;z-index:1040;width:40px;height:40px;border:0;border-radius:12px;background:#064e3b;color:#fff;font-size:22px;cursor:pointer;box-shadow:0 4px 12px rgba(6,78,59,.3)}
.wms-ov{position:fixed;inset:0;background:rgba(2,44,34,.5);opacity:0;pointer-events:none;transition:opacity .2s;z-index:1045}
body.wms-open .wms-ov{opacity:1;pointer-events:auto}
/* banner hijau seperti foto kedua */
html body .main-wrap > div:first-child{background:linear-gradient(120deg,#10b981,#059669);border-radius:6px;padding:28px 32px;min-height:140px;align-items:center !important}
html body .main-wrap > div:first-child h2,html body .main-wrap > div:first-child p{color:#fff !important}
/* menu aktif & kotak profil terbaca jelas */
html body .sidebar .nav-menu a.active,html body .sidebar .nav-menu a.active i{color:#fff !important}
html body .sidebar > div:last-child{background:rgba(236,253,245,.1) !important;border:1px solid rgba(110,231,183,.25) !important}
html body .sidebar > div:last-child *{color:#ecfdf5 !important}
/* judul form, kotak, dan tombol seragam hijau */
html body .glass-panel{background:#fff !important;border:1px solid #d8e8df !important;border-radius:20px !important;box-shadow:0 10px 30px rgba(6,78,59,.06) !important}
html body .glass-panel h6{color:#064e3b !important;font-family:inherit !important;text-transform:none !important;font-size:1.05rem !important}
html body .glass-panel .text-info,html body .glass-panel .text-warning{color:#064e3b !important}
html body .mono{font-family:inherit !important}
html body .btn-info,html body .btn-success{background:linear-gradient(90deg,#10b981,#059669) !important;color:#fff !important;border:0 !important;border-radius:999px !important}
html body .btn-warning{border-radius:999px !important;color:#fff !important}
</style>
<div class="wms-ov" id="wmsOv"></div>
<button class="wms-burger" id="wmsBg" type="button" aria-label="Menu">&#9776;</button>
<script>
(function(){var b=document.body;function f(){b.classList.toggle('wms-open')}
document.getElementById('wmsBg').onclick=f;document.getElementById('wmsOv').onclick=f;
document.addEventListener('keydown',function(e){if(e.key==='Escape')b.classList.remove('wms-open')});})();
</script>
