<?php
// Lona para impresión: vista previa + descarga PNG con el QR de la propiedad.
// Espera en alcance: $properties (array con todas las propiedades).
require_once __DIR__ . '/urls.php';
require_once __DIR__ . '/brand.php';
require_once __DIR__ . '/categories.php';

if (empty($properties)) {
    $properties = [];
}

$lonaProps = [];
foreach ($properties as $lp) {
    $img = $lp['img'] ?? '';
    if (strpos($img, 'uploads/') === 0 || strpos($img, 'assets/') === 0) {
        $img = '../' . $img;
    }
    $svc = array_map('trim', explode(',', $lp['services'] ?? ''));
    $svc = array_values(array_filter($svc));
    $lonaProps[] = [
        'id'        => (int)$lp['id'],
        'operation' => $lp['operation'] ?? '',
        'category'  => bardial_category_for($lp['type'] ?? ''),
        'location'  => $lp['location'] ?? '',
        'price'     => trim((string)($lp['price'] ?? '')),
        'bed'       => (int)($lp['bed'] ?? 0),
        'bath'      => (int)($lp['bath'] ?? 0),
        'sqm'       => (int)($lp['sqm'] ?? 0),
        'services'  => array_slice($svc, 0, 8),
        'img'       => $img,
        'url'       => propertyAbsoluteUrl((int)$lp['id']),
    ];
}

$lonaBrand = [
    'name'     => BARDIAL_BRAND_NAME,
    'subtitle' => BARDIAL_BRAND_SUBTITLE,
    'phone'    => BARDIAL_PHONE,
    'email'    => BARDIAL_EMAIL,
    'slogan'   => BARDIAL_SLOGAN,
];
?>
<link rel="preload" href="../assets/fonts/dm-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="../assets/fonts/playfair-display-500-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="../assets/fonts/playfair-display-500-italic-latin.woff2" as="font" type="font/woff2" crossorigin>

<!-- Lona Modal -->
<div class="modal fade" id="lonaModal" tabindex="-1" aria-labelledby="lonaModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" style="max-width:1360px;">
<div class="modal-content" style="border-radius:var(--radius);overflow:hidden;">
<div class="modal-header" style="border-bottom:1px solid rgba(0,0,0,.04);">
<h5 class="modal-title" id="lonaModalLabel" style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;"><i class="bi bi-aspect-ratio me-2" style="color:var(--gold);"></i>Lona para impresión — medidas exactas</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<!-- Toolbar medidas exactas -->
<div class="lona-toolbar bg-white border-bottom p-3">
<div class="d-flex flex-wrap gap-3 align-items-end">
<div>
<label class="form-label small fw-semibold text-muted mb-1">Preestablecido</label>
<select id="lonaPreset" class="form-select form-select-sm" style="min-width:190px;">
<option value="custom">Personalizado</option>
<option value="300x200" selected>3.00 × 2.00 m — 300 × 200 cm (horizontal)</option>
<option value="250x150">2.50 × 1.50 m — 250 × 150 cm</option>
<option value="200x150">2.00 × 1.50 m — 200 × 150 cm</option>
<option value="200x100">2.00 × 1.00 m — 200 × 100 cm</option>
<option value="150x100">1.50 × 1.00 m — 150 × 100 cm</option>
<option value="120x80">1.20 × 0.80 m — 120 × 80 cm</option>
<option value="100x70">1.00 × 0.70 m — 100 × 70 cm</option>
<option value="80x60">0.80 × 0.60 m — 80 × 60 cm</option>
<option value="80x120">0.80 × 1.20 m — Vertical 80 × 120 cm</option>
<option value="100x200">1.00 × 2.00 m — Vertical 100 × 200 cm</option>
</select>
</div>
<div>
<label class="form-label small fw-semibold text-muted mb-1" for="lonaTopText">Texto superior</label>
<select id="lonaTopText" class="form-select form-select-sm" style="min-width:120px;">
<option value="En Venta">En Venta</option>
<option value="En Renta">En Renta</option>
</select>
</div>
<div>
<label class="form-label small fw-semibold text-muted mb-1" for="lonaTemplate">Plantilla</label>
<select id="lonaTemplate" class="form-select form-select-sm" style="min-width:150px;">
<option value="standard">Estándar</option>
<option value="dark">Dark Luxury</option>
<option value="classic">Classic Sign</option>
</select>
</div>
<div>
<label class="form-label small fw-semibold text-muted mb-1" for="lonaWidth">Ancho</label>
<input id="lonaWidth" type="number" class="form-control form-control-sm" value="300" min="1" max="1000" step="0.1" style="width:96px;">
</div>
<div>
<label class="form-label small fw-semibold text-muted mb-1" for="lonaHeight">Alto</label>
<input id="lonaHeight" type="number" class="form-control form-control-sm" value="200" min="1" max="1000" step="0.1" style="width:96px;">
</div>
<div>
<label class="form-label small fw-semibold text-muted mb-1" for="lonaUnit">Unidad</label>
<select id="lonaUnit" class="form-select form-select-sm" style="width:92px;">
<option value="cm" selected>cm</option>
<option value="m">m</option>
<option value="mm">mm</option>
<option value="inch">pulgadas</option>
<option value="px">px</option>
</select>
</div>
<div class="d-flex flex-column">
<label class="form-label small fw-semibold text-muted mb-1">&nbsp;</label>
<button type="button" id="lonaSwap" class="btn btn-outline-modern btn-sm" title="Intercambiar ancho y alto (girar orientación)"><i class="bi bi-arrow-left-right"></i></button>
</div>
<div>
<label class="form-label small fw-semibold text-muted mb-1" for="lonaDpi">DPI</label>
<select id="lonaDpi" class="form-select form-select-sm" style="width:108px;">
<option value="72">72 (web)</option>
<option value="96">96</option>
<option value="150">150</option>
<option value="200">200</option>
<option value="300" selected>300 (impresión)</option>
</select>
</div>
<div>
<label class="form-label small fw-semibold text-muted mb-1" for="lonaZoom">Zoom vista</label>
<select id="lonaZoom" class="form-select form-select-sm" style="width:118px;">
<option value="fit" selected>Ajustar</option>
<option value="1">100% real (96 DPI)</option>
<option value="0.5">50%</option>
<option value="0.75">75%</option>
</select>
</div>
<div class="ms-auto d-flex flex-column align-items-end" style="min-width:120px;">
<label class="form-label small fw-semibold text-muted mb-1" for="lonaScale">Calidad extra</label>
<select id="lonaScale" class="form-select form-select-sm" style="width:110px;">
<option value="1">×1 (base)</option>
<option value="1.5">×1.5</option>
<option value="2" selected>×2</option>
</select>
</div>
</div>
<div id="lonaSizeInfo" class="small mt-2 lona-size-info" style="line-height:1.5;border-radius:8px;padding:6px 10px;"></div>
</div>

<div id="lonaViewport" style="background:#eef0f3;overflow:auto;max-height:62vh;display:flex;justify-content:center;align-items:flex-start;padding:16px;">
<div id="lonaStage" class="lona-stage"><div class="lona" id="lonaCanvas"></div></div>
</div>

<div class="modal-footer justify-content-between flex-wrap gap-2" style="border-top:1px solid rgba(0,0,0,.04);">
<div class="small text-muted"><i class="bi bi-info-circle me-1"></i>El PNG se descarga con las medidas físicas exactas a la DPI seleccionada.</div>
<div class="d-flex gap-2">
<a id="lonaDownload" class="btn btn-gold" href="#"><i class="bi bi-download me-1"></i> Descargar lona (PNG)</a>
<button type="button" class="btn btn-outline-modern" data-bs-dismiss="modal">Cerrar</button>
</div>
</div>
</div>
</div>
</div>

<style>
/* Fuentes locales: la lona nunca se renderiza con una fuente de respaldo. */
@font-face {
  font-family:'DM Sans';
  font-style:normal;
  font-weight:300 600;
  font-display:block;
  src:url('../assets/fonts/dm-sans-latin.woff2') format('woff2');
}
@font-face {
  font-family:'Playfair Display';
  font-style:normal;
  font-weight:500;
  font-display:block;
  src:url('../assets/fonts/playfair-display-500-latin.woff2') format('woff2');
}
@font-face {
  font-family:'Playfair Display';
  font-style:italic;
  font-weight:500;
  font-display:block;
  src:url('../assets/fonts/playfair-display-500-italic-latin.woff2') format('woff2');
}

#lonaViewport { scrollbar-width: thin; }
.lona-stage { position:relative; flex:none; }

.lona {
  --crema:#f7f4ed;
  --marino:#091d30;
  --texto:#10263b;
  --dorado:#b08a47;
  --dorado-claro:#c8a75f;
  --dorado-eyebrow:#8a6a30;
  --dorado-linea:#b89552;
  --arena:#d8c397;
  --divisor:#d8d0c1;
  --gris:#5b6772;
  --info-scale:1;
  position:relative;
  width:1500px;
  height:1000px;
  display:flex;
  flex-direction:column;
  overflow:hidden;
  background:var(--crema);
  color:var(--texto);
  font-family:'DM Sans',system-ui,sans-serif;
  transform-origin:top left;
}
.lona *, .lona *::before, .lona *::after { box-sizing:border-box; }

/* Cabecera */
.lona-head {
  flex:0 0 136px;
  height:136px;
  padding:0 64px;
  background:linear-gradient(180deg, rgba(176,138,71,.18) 0%, rgba(176,138,71,0) 100%), var(--marino);
  display:flex;
  align-items:center;
  justify-content:center;
  gap:24px;
}
.lona-logo { display:flex; align-items:center; flex:none; }
.lona-logo-img { display:block; height:110px; width:auto; max-width:520px; object-fit:contain; }

/* Cuerpo */
.lona-body {
  position:relative;
  flex:1 1 auto;
  min-height:0;
  display:grid;
  grid-template-columns:900px minmax(0,1fr);
  grid-template-rows:minmax(0,1fr);
}
.lona-rings { position:absolute; inset:0; pointer-events:none; z-index:0; }
.lona-ring { position:absolute; border:2px solid rgba(193,163,103,.28); border-radius:50%; }
.lona-ring--lg { width:520px; height:520px; right:-150px; bottom:-190px; }
.lona-ring--sm { width:360px; height:360px; right:-70px; bottom:-120px; }
.lona-photo { padding:44px 0 44px 64px; height:100%; min-width:0; min-height:0; }
.lona-photo-inner {
  position:relative;
  width:100%;
  height:100%;
  overflow:hidden;
  border-radius:280px 280px 20px 20px;
  background:linear-gradient(135deg,#27465f 0%,#102a43 55%,#091d30 100%);
}
.lona-photo-inner { background-size:cover; background-position:center center; background-repeat:no-repeat; }
.lona-photo-shade { position:absolute; inset:0; background:linear-gradient(0deg,rgba(7,24,39,.35) 0%,rgba(7,24,39,0) 45%,rgba(247,244,237,.05) 100%); }
.lona-photo-placeholder {
  position:absolute; inset:0;
  display:flex; align-items:center; justify-content:center;
  color:var(--arena); font-size:15px; font-weight:600; letter-spacing:.3em;
}
.lona-info {
  position:relative; z-index:1;
  padding:calc(64px * var(--info-scale)) calc(64px * var(--info-scale)) calc(56px * var(--info-scale)) calc(60px * var(--info-scale));
  display:flex; flex-direction:column; justify-content:center; gap:calc(28px * var(--info-scale));
  min-width:0; min-height:0; overflow:hidden;
}
.lona-info > * { flex-shrink:0; }
.lona-operation {
  margin:0;
  font-family:'Playfair Display',serif;
  font-size:calc(110px * var(--info-scale)); font-weight:500; line-height:.9; letter-spacing:-.04em;
  color:var(--texto);
}
.lona-operation em { font-style:italic; color:var(--dorado); }
.lona-location {
  margin:0;
  font-family:'Playfair Display',serif;
  font-size:calc(56px * var(--info-scale)); font-weight:500; line-height:1; letter-spacing:-.03em;
  color:var(--texto);
}
.lona-location em { font-style:italic; color:var(--dorado); }
.lona-location.is-long { font-size:calc(48px * var(--info-scale)); }

/* Pie */
.lona-foot {
  flex:0 0 170px; height:170px;
  padding:0 64px;
  background:linear-gradient(180deg, rgba(176,138,71,.18) 0%, rgba(176,138,71,0) 100%), var(--marino);
  border-top:2px solid rgba(176,138,71,.35);
  display:flex; align-items:center; justify-content:space-between; gap:32px;
}
.lona-qr-group { display:flex; align-items:center; gap:16px; }
.lona-qr-note { width:200px; font-size:14px; font-weight:600; letter-spacing:.18em; line-height:1.55; color:var(--arena); text-align:right; }
.lona-qr-note--left { text-align:left; }
.lona-qr-box { width:128px; height:128px; padding:10px; background:#ffffff; border-radius:6px; display:flex; align-items:center; justify-content:center; flex:none; }
.lona-qr { width:108px; height:108px; display:block; }
.lona-qr-box--wa { position:relative; }
.lona-wa-badge {
  position:absolute; right:6px; bottom:6px;
  width:34px; height:34px; border-radius:50%;
  background:#fff; display:flex; align-items:center; justify-content:center;
  box-shadow:0 1px 4px rgba(0,0,0,.18);
}
.lona-wa-badge .lona-wa-icon { width:28px; height:28px; display:block; }

/* Plantillas */
.lona--dark { background: var(--marino); }
.lona--dark .lona-body { background: var(--marino); }
.lona--dark .lona-operation { color: var(--dorado-claro); }
.lona--dark .lona-operation em { color: var(--crema); }
.lona--dark .lona-location { color: var(--crema); }
.lona--dark .lona-location em { color: var(--dorado-claro); }
.lona--dark .lona-photo-inner { border-radius: 24px; border: 4px solid rgba(176,138,71,.4); box-shadow: 0 20px 60px rgba(0,0,0,.35); }
.lona--dark .lona-ring { border-color: rgba(193,163,103,.35); }

.lona-photo-fade { position:absolute; inset:0; display:none; pointer-events:none; }
.lona-logo-overlay { display:none; }
.lona--classic .lona-head { display:none; }
.lona--classic .lona-body { display:grid; grid-template-columns:minmax(0,45%) minmax(0,55%); grid-template-rows:minmax(0,1fr); background:#fff; }
.lona--classic .lona-photo { grid-column:2; grid-row:1; padding:0; min-height:0; }
.lona--classic .lona-photo-inner { border-radius:0; }
.lona--classic .lona-photo-shade { display:none; }
.lona--classic .lona-photo-fade { display:none; }
.lona--classic .lona-info--classic { grid-column:1; grid-row:1; z-index:3; padding:calc(56px * var(--info-scale)) 40px calc(56px * var(--info-scale)) 64px; gap:calc(24px * var(--info-scale)); display:flex; flex-direction:column; justify-content:center; overflow:visible; background-color:#fff; background-image:linear-gradient(90deg, rgba(176,138,71,.14) 0%, rgba(176,138,71,0) 40%); }
.lona--classic .lona-logo-overlay { display:flex; position:absolute; top:40px; left:64px; z-index:4; }
.lona--classic .lona-logo-overlay-img { height:110px; width:auto; display:block; }
.lona--classic .lona-operation { color:var(--texto); font-size:calc(96px * var(--info-scale)); line-height:.92; }
.lona--classic .lona-operation em { color:var(--dorado); }
.lona--classic .lona-location { font-size:calc(52px * var(--info-scale)); }
.lona--classic .lona-location.is-long { font-size:calc(44px * var(--info-scale)); }
.lona--classic .lona-rings { z-index:1; pointer-events:none; }
.lona--classic .lona-ring { border-color: rgba(176,138,71,.35); }
.lona-rings--left .lona-ring--lg { right:auto; left:-150px; }
.lona-rings--left .lona-ring--sm { right:auto; left:-70px; }

/* Cuadrada / vertical */
.lona.is-vertical .lona-head { flex:0 0 200px; height:200px; padding:0 80px; }
.lona.is-vertical .lona-logo-img { height:148px; }
.lona.is-vertical .lona-body { grid-template-columns:1fr; grid-template-rows:minmax(0,48fr) minmax(0,52fr); }
.lona.is-vertical .lona-ring--lg { right:-180px; bottom:16%; }
.lona.is-vertical .lona-ring--sm { right:-90px; bottom:8%; }
.lona.is-vertical .lona-photo { padding:48px 96px 32px; }
.lona.is-vertical .lona-photo-inner { border-radius:45% 45% 20px 20px / 45% 45% 20px 20px; }
.lona.is-vertical .lona-info {
  padding:calc(72px * var(--info-scale)) calc(96px * var(--info-scale)) calc(72px * var(--info-scale));
  gap:calc(32px * var(--info-scale));
  justify-content:center;
}
.lona.is-vertical .lona-operation { font-size:calc(140px * var(--info-scale)); }
.lona.is-vertical .lona-location { font-size:calc(72px * var(--info-scale)); }
.lona.is-vertical .lona-location.is-long { font-size:calc(60px * var(--info-scale)); }
.lona.is-vertical .lona-foot { flex:0 0 255px; height:255px; padding:0 80px; gap:36px; }
.lona.is-vertical .lona-qr-group { gap:20px; }
.lona.is-vertical .lona-qr-note { width:240px; font-size:17px; }
.lona.is-vertical .lona-qr-box { width:160px; height:160px; padding:12px; }
.lona.is-vertical .lona-qr { width:136px; height:136px; }
.lona.is-vertical .lona-wa-badge { width:42px; height:42px; right:8px; bottom:8px; }
.lona.is-vertical .lona-wa-badge .lona-wa-icon { width:34px; height:34px; }

/* Classic: ajustes por formato (imagen a la derecha también en vertical) */
.lona--classic.is-vertical .lona-body { grid-template-columns:minmax(0,45%) minmax(0,55%); grid-template-rows:minmax(0,1fr); }
.lona--classic.is-vertical .lona-photo { grid-column:2; grid-row:1; padding:0; }
.lona--classic.is-vertical .lona-photo-inner { border-radius:0; }
.lona--classic.is-vertical .lona-photo-fade { display:none; }
.lona--classic.is-vertical .lona-info--classic { grid-column:1; grid-row:1; padding:calc(56px * var(--info-scale)) 40px calc(56px * var(--info-scale)) 64px; gap:calc(24px * var(--info-scale)); justify-content:center; overflow:visible; background-color:#fff; background-image:linear-gradient(90deg, rgba(176,138,71,.14) 0%, rgba(176,138,71,0) 40%); }
.lona--classic.is-vertical .lona-logo-overlay { top:36px; left:64px; padding:0; background:none; backdrop-filter:none; border-radius:0; }
.lona--classic.is-vertical .lona-logo-overlay-img { height:110px; }
.lona--classic.is-vertical .lona-operation { font-size:calc(96px * var(--info-scale)); }
.lona--classic.is-vertical .lona-location { font-size:calc(52px * var(--info-scale)); }
.lona--classic.is-vertical .lona-location.is-long { font-size:calc(44px * var(--info-scale)); }

/* Dark Luxury vertical: rectángulo */
.lona--dark.is-vertical .lona-photo-inner { border-radius:0; }

/* Info de tamaño de lona */
.lona-size-info {
  background: #f8fafc;
  border: 1px solid #f1f3f5;
  color: #6c757d;
}
:root[data-theme="dark"] .lona-size-info {
  background: #1e293b;
  border-color: #334155;
  color: #e2e8f0;
}
</style>

<script src="../assets/vendor/qrcode.min.js"></script>
<script src="../assets/vendor/html2canvas.min.js"></script>
<script>
var lonaProps = <?php echo json_encode($lonaProps); ?>;
var lonaBrand = <?php echo json_encode($lonaBrand); ?>;
var lonaCurrentId = null;
var lonaTopText = 'En Venta';
var lonaTemplate = 'standard';
var lonaBaseW = 1500;
var lonaBaseH = 1000;

function lonaEscape(s) {
    var d = document.createElement('div');
    d.appendChild(document.createTextNode(s == null ? '' : String(s)));
    return d.innerHTML;
}

function lonaFind(id) {
    for (var i = 0; i < lonaProps.length; i++) { if (lonaProps[i].id === id) return lonaProps[i]; }
    return null;
}

function lonaTemplateKey(id) { return 'bardial-lona-template-' + id; }
function lonaGetTemplate(id) {
    try { var v = localStorage.getItem(lonaTemplateKey(id)); if (v === 'dark' || v === 'classic' || v === 'standard') return v; } catch (e) {}
    return 'standard';
}
function lonaSetTemplate(id, tpl) {
    try { localStorage.setItem(lonaTemplateKey(id), tpl); } catch (e) {}
}

function lonaToCm(val, unit) {
    var v = parseFloat(val);
    if (isNaN(v) || v <= 0) return 0;
    if (unit === 'm') return v * 100;
    if (unit === 'mm') return v / 10;
    if (unit === 'inch') return v * 2.54;
    if (unit === 'px') return v * 2.54 / 96;
    return v; // cm
}
function lonaFromCm(cm, unit) {
    if (unit === 'm') return cm / 100;
    if (unit === 'mm') return cm * 10;
    if (unit === 'inch') return cm / 2.54;
    if (unit === 'px') return cm * 96 / 2.54;
    return cm;
}
function lonaCmToPx(cm, dpi) { return cm * dpi / 2.54; }
function lonaPxToCm(px, dpi) { return px * 2.54 / dpi; }

// El lienzo siempre mide 1500 px de ancho; la altura depende de la proporción.
// La vista se escala con transform, nunca recalculando medidas internas.
function lonaApplyViewport() {
    var canvas = document.getElementById('lonaCanvas');
    var stage = document.getElementById('lonaStage');
    var viewport = document.getElementById('lonaViewport');
    var zoomSel = document.getElementById('lonaZoom');
    if (!canvas || !stage) return;

    var scale;
    if (zoomSel && zoomSel.value !== 'fit') {
        scale = parseFloat(zoomSel.value) || 1;
    } else {
        var availW = viewport ? viewport.clientWidth - 32 : 1400;
        var availH = viewport ? viewport.clientHeight - 32 : 800;
        if (availW <= 0) availW = 1400;
        if (availH <= 0) availH = 800;
        scale = Math.min(availW / lonaBaseW, availH / lonaBaseH, 1);
        if (scale < 0.12) scale = 0.12;
    }

    canvas.style.width = lonaBaseW + 'px';
    canvas.style.height = lonaBaseH + 'px';
    canvas.style.transform = 'scale(' + scale + ')';
    canvas.style.transformOrigin = 'top left';
    stage.style.width = (lonaBaseW * scale) + 'px';
    stage.style.height = (lonaBaseH * scale) + 'px';
}

function lonaApplyZoom() { lonaApplyViewport(); }

function lonaApplySize() {
    var wInput = document.getElementById('lonaWidth');
    var hInput = document.getElementById('lonaHeight');
    var unitSel = document.getElementById('lonaUnit');
    var dpiSel = document.getElementById('lonaDpi');
    var scaleSel = document.getElementById('lonaScale');
    var info = document.getElementById('lonaSizeInfo');
    if (!wInput || !hInput || !unitSel || !dpiSel) return;

    var unit = unitSel.value;
    var dpi = parseInt(dpiSel.value, 10) || 300;
    var extra = scaleSel ? (parseFloat(scaleSel.value) || 1) : 1;
    var wVal = parseFloat(wInput.value);
    var hVal = parseFloat(hInput.value);
    if (!(wVal > 0) || !(hVal > 0)) {
        if (info) info.textContent = 'Introduce ancho y alto válidos.';
        return;
    }
    var wCm = lonaToCm(wVal, unit);
    var hCm = lonaToCm(hVal, unit);
    lonaBaseH = Math.max(1, Math.round(lonaBaseW * hCm / wCm));
    var canvasEl = document.getElementById('lonaCanvas');
    if (canvasEl) {
        var sizeRatio = lonaBaseW / lonaBaseH;
        canvasEl.classList.toggle('is-vertical', sizeRatio < 1.15);
        canvasEl.classList.toggle('is-tall', sizeRatio < 0.9);
    }
    lonaApplyViewport();
    lonaScaleInfo();
    lonaFitAmenities();

    var exportW = Math.round(lonaCmToPx(wCm, dpi) * extra);
    var exportH = Math.round(lonaCmToPx(hCm, dpi) * extra);
    var wCmFixed = wCm.toFixed(2).replace(/\.00$/, '');
    var hCmFixed = hCm.toFixed(2).replace(/\.00$/, '');
    var wM = (wCm / 100).toFixed(2);
    var hM = (hCm / 100).toFixed(2);
    var wIn = (wCm / 2.54).toFixed(1);
    var hIn = (hCm / 2.54).toFixed(1);
    if (info) {
        info.innerHTML = '<strong>Impresión:</strong> ' + wCmFixed + ' × ' + hCmFixed + ' cm'
            + ' &middot; ' + wM + ' × ' + hM + ' m'
            + ' &middot; ' + wIn + ' × ' + hIn + '″'
            + ' &middot; <strong>' + exportW + ' × ' + exportH + ' px</strong> @ ' + dpi + ' DPI'
            + ' &middot; Lienzo base: ' + lonaBaseW + ' × ' + lonaBaseH + ' px';
        if (exportW > 3000 || exportH > 3000) {
            info.innerHTML += ' <span style="color:#b08a47"><i class="bi bi-exclamation-triangle ms-2"></i> Lona grande: la vista se ajustará automáticamente.</span>';
        }
    }
}

function lonaSplitTop(text) {
    var words = String(text || '').trim().split(/\s+/);
    var last = words.length ? words.pop() : '';
    return { rest: words.join(' '), last: last, count: String(text || '').trim().split(/\s+/).length };
}

function lonaRender(p) {
    lonaCurrentId = p.id;
    var c = document.getElementById('lonaCanvas');
    if (!c) return;

    var ratio = lonaBaseW / lonaBaseH;
    c.classList.toggle('is-vertical', ratio < 1.15);
    c.classList.toggle('is-tall', ratio < 0.9);
    c.classList.remove('lona--standard', 'lona--dark', 'lona--classic');
    c.classList.add('lona--' + lonaTemplate);

    var op = lonaSplitTop(lonaTopText);
    var opHtml = (op.rest ? lonaEscape(op.rest) + ' ' : '') + '<em>' + lonaEscape(op.last) + '</em>';

    var loc = String(p.location || '');
    var comma = loc.indexOf(',');
    var locFirst = comma >= 0 ? loc.slice(0, comma + 1).trim() : loc;
    var locSecond = comma >= 0 ? loc.slice(comma + 1).trim() : '';
    var locHtml = lonaEscape(locFirst) + (locSecond ? '<br><em>' + lonaEscape(locSecond) + '</em>' : '');

    var photoHtml = p.img
        ? ''
        : '<span class="lona-photo-placeholder">FOTO DE LA PROPIEDAD</span>';

    var waSvg = '<svg class="lona-wa-icon" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        + '<path d="M16 3C9.373 3 4 8.149 4 14.5c0 2.52.86 4.84 2.31 6.74L4.8 27.5l6.49-1.47A12.4 12.4 0 0 0 16 26c6.627 0 12-5.149 12-11.5S22.627 3 16 3Z" fill="#25D366"/>'
        + '<path d="M12.45 9.8c-.24-.53-.49-.54-.72-.55h-.61c-.21 0-.56.08-.85.39-.29.31-1.11 1.08-1.11 2.64s1.14 3.06 1.3 3.27c.16.21 2.2 3.51 5.43 4.79 2.68 1.06 3.23.85 3.81.8.58-.05 1.87-.76 2.13-1.5.26-.74.26-1.37.18-1.5-.08-.13-.29-.21-.61-.37-.32-.16-1.87-.92-2.16-1.03-.29-.1-.5-.16-.72.16-.21.32-.82 1.03-1.01 1.24-.19.21-.37.24-.69.08-.32-.16-1.34-.49-2.56-1.57-.95-.84-1.59-1.88-1.77-2.19-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.55.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.7-1.74-.98-2.37Z" fill="#fff"/>'
        + '</svg>';

    var qrFooter =
        '<footer class="lona-foot">' +
            '<div class="lona-qr-group">' +
                '<div class="lona-qr-box"><img class="lona-qr" id="lonaQr" src="" alt="Código QR de la propiedad" aria-label="Código QR con los detalles de ' + lonaEscape(p.location) + '" crossorigin="anonymous"></div>' +
                '<div class="lona-qr-note lona-qr-note--left">ESCANEA PARA VER LOS DETALLES DE ESTA PROPIEDAD</div>' +
            '</div>' +
            '<div class="lona-qr-group">' +
                '<div class="lona-qr-note">ESCRÍBENOS POR WHATSAPP</div>' +
                '<div class="lona-qr-box lona-qr-box--wa">' +
                    '<img class="lona-qr" id="lonaQrWa" src="" alt="Código QR de WhatsApp" crossorigin="anonymous">' +
                    '<span class="lona-wa-badge">' + waSvg + '</span>' +
                '</div>' +
            '</div>' +
        '</footer>';

    var header = '<header class="lona-head"><div class="lona-logo"><img class="lona-logo-img" src="../assets/images/logo-curvas-01.png" alt="' + lonaEscape(lonaBrand.name) + '" crossorigin="anonymous"></div></header>';

    var body = '';
    if (lonaTemplate === 'classic') {
        body = '<main class="lona-body">' +
            '<div class="lona-photo"><div class="lona-photo-inner" style="' + (p.img ? 'background-image:url(' + lonaEscape(p.img) + ');' : '') + '">' + photoHtml + '<div class="lona-photo-shade"></div><div class="lona-photo-fade"></div></div></div>' +
            '<div class="lona-logo-overlay"><img class="lona-logo-overlay-img" src="../assets/images/logo.png" alt="' + lonaEscape(lonaBrand.name) + '" crossorigin="anonymous"></div>' +
            '<section class="lona-info lona-info--classic">' +
                '<p class="lona-operation">' + opHtml + '</p>' +
                '<h2 class="lona-location' + (loc.length > 28 ? ' is-long' : '') + '">' + locHtml + '</h2>' +
            '</section>' +
            '<div class="lona-rings lona-rings--left"><i class="lona-ring lona-ring--lg"></i><i class="lona-ring lona-ring--sm"></i></div>' +
        '</main>';
    } else {
        body = '<main class="lona-body">' +
            '<div class="lona-rings"><i class="lona-ring lona-ring--lg"></i><i class="lona-ring lona-ring--sm"></i></div>' +
            '<div class="lona-photo"><div class="lona-photo-inner" style="' + (p.img ? 'background-image:url(' + lonaEscape(p.img) + ');' : '') + '">' + photoHtml + '<div class="lona-photo-shade"></div></div></div>' +
            '<section class="lona-info">' +
                '<p class="lona-operation">' + opHtml + '</p>' +
                '<h2 class="lona-location' + (loc.length > 28 ? ' is-long' : '') + '">' + locHtml + '</h2>' +
            '</section>' +
        '</main>';
    }

    c.innerHTML = header + body + qrFooter;

    var qrImg = document.getElementById('lonaQr');
    if (qrImg && window.QRCode) {
        QRCode.toDataURL(p.url, { width: 324, margin: 2, errorCorrectionLevel: 'H', color: { dark: '#091d30ff', light: '#ffffffff' } }, function (err, url) {
            if (!err && url) qrImg.src = url;
        });
    }
    var qrWa = document.getElementById('lonaQrWa');
    if (qrWa && window.QRCode) {
        var waPhone = String(lonaBrand.phone || '').replace(/\D/g, '');
        var waUrl = waPhone ? 'https://wa.me/' + waPhone : 'https://wa.me/';
        QRCode.toDataURL(waUrl, { width: 324, margin: 2, errorCorrectionLevel: 'H', color: { dark: '#091d30ff', light: '#ffffffff' } }, function (err, url) {
            if (!err && url) qrWa.src = url;
        });
    }

    lonaApplyViewport();
    lonaScaleInfo();
    lonaFitAmenities();
}

// Mide la columna de datos con los estilos actuales.
function lonaMeasureInfo(info) {
    var cs = getComputedStyle(info);
    var padTop = parseFloat(cs.paddingTop) || 0;
    var padBottom = parseFloat(cs.paddingBottom) || 0;
    var gap = parseFloat(cs.rowGap) || 0;
    var children = Array.prototype.slice.call(info.children).filter(function (el) {
        return getComputedStyle(el).display !== 'none';
    });
    var needed = 0;
    children.forEach(function (el, i) {
        needed += el.offsetHeight;
        if (i < children.length - 1) needed += gap;
    });
    return {
        inner: info.clientHeight - padTop - padBottom,
        needed: needed
    };
}

// Escala tipografía, paddings y gaps de la columna de datos al alto disponible.
// Así ningún texto queda cortado por el pie, incluso en formatos bajos.
function lonaScaleInfo() {
    var c = document.getElementById('lonaCanvas');
    if (!c) return;
    var info = c.querySelector('.lona-info');
    if (!info) return;
    var ul = c.querySelector('.lona-amenities ul');
    if (ul) {
        Array.prototype.slice.call(ul.children).forEach(function (li) { li.style.display = ''; });
        ul.style.maxHeight = 'none';
    }

    var minScale = 0.7;
    c.style.setProperty('--info-scale', '1');
    var m = lonaMeasureInfo(info);
    var scale = m.inner > 0 && m.needed > m.inner ? m.inner / m.needed : 1;
    scale = Math.max(minScale, Math.min(1, scale));
    c.style.setProperty('--info-scale', scale.toFixed(4));

    for (var i = 0; i < 4; i++) {
        m = lonaMeasureInfo(info);
        if (m.needed <= m.inner + 1) break;
        var next = scale * (m.inner / m.needed);
        if (next < minScale) next = minScale;
        if (next >= scale - 0.001) break;
        scale = next;
        c.style.setProperty('--info-scale', scale.toFixed(4));
    }
}

// Oculta solo las chips que no caben completas, con un máximo de 3 filas.
function lonaFitAmenities() {
    var c = document.getElementById('lonaCanvas');
    if (!c) return;
    var ul = c.querySelector('.lona-amenities ul');
    if (!ul) return;
    var lis = Array.prototype.slice.call(ul.children);
    if (!lis.length) return;

    lis.forEach(function (li) { li.style.display = ''; });
    ul.style.maxHeight = 'none';

    var info = c.querySelector('.lona-info');
    var am = c.querySelector('.lona-amenities');
    var gap = parseFloat(getComputedStyle(ul).rowGap) || 0;
    var rowH = lis[0].offsetHeight;
    var allowed = 3 * rowH + 2 * gap;
    for (var cap = 0; cap < lis.length && ul.scrollHeight > allowed + 1; cap++) {
        var last = lis.filter(function (el) { return el.style.display !== 'none'; });
        if (!last.length) break;
        last[last.length - 1].style.display = 'none';
    }

    // Si incluso al mínimo escalado no cabe, quitamos chips completas hasta
    // que la columna entera quepa por encima del pie.
    if (info && am) {
        var padBottom = parseFloat(getComputedStyle(info).paddingBottom) || 0;
        var limit = info.clientHeight - padBottom;
        for (var guard = 0; guard < lis.length; guard++) {
            var bottom = am.offsetTop + am.offsetHeight;
            if (bottom <= limit + 1 && info.scrollHeight <= info.clientHeight + 1) break;
            var visible = lis.filter(function (el) { return el.style.display !== 'none'; });
            if (!visible.length) break;
            visible[visible.length - 1].style.display = 'none';
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('lonaModal');
    if (!modal) return;

    var presetSel = document.getElementById('lonaPreset');
    var wInput = document.getElementById('lonaWidth');
    var hInput = document.getElementById('lonaHeight');
    var unitSel = document.getElementById('lonaUnit');
    var dpiSel = document.getElementById('lonaDpi');
    var zoomSel = document.getElementById('lonaZoom');

    function handlePreset() {
        if (!presetSel) return;
        var v = presetSel.value;
        if (v === 'custom') return;
        var parts = v.split('x');
        var wCm = parseFloat(parts[0]);
        var hCm = parseFloat(parts[1]);
        var unit = unitSel ? unitSel.value : 'cm';
        var wDisp = lonaFromCm(wCm, unit);
        var hDisp = lonaFromCm(hCm, unit);
        if (unit === 'm') { wDisp = (wCm / 100); hDisp = (hCm / 100); }
        if (unit === 'px') { wDisp = Math.round(wDisp); hDisp = Math.round(hDisp); }
        else { wDisp = Math.round(wDisp * 10) / 10; hDisp = Math.round(hDisp * 10) / 10; }
        if (wInput) wInput.value = wDisp;
        if (hInput) hInput.value = hDisp;
        lonaApplySize();
    }

    function handleUnitChange() {
        var oldUnit = unitSel.getAttribute('data-prev') || 'cm';
        var newUnit = unitSel.value;
        if (oldUnit !== newUnit && wInput && hInput) {
            var wVal = parseFloat(wInput.value);
            var hVal = parseFloat(hInput.value);
            if (!isNaN(wVal) && !isNaN(hVal)) {
                var wCm = lonaToCm(wVal, oldUnit);
                var hCm = lonaToCm(hVal, oldUnit);
                var wNew = lonaFromCm(wCm, newUnit);
                var hNew = lonaFromCm(hCm, newUnit);
                if (newUnit === 'px') { wNew = Math.round(wNew); hNew = Math.round(hNew); }
                else if (newUnit === 'm') { wNew = Math.round(wNew * 100) / 100; hNew = Math.round(hNew * 100) / 100; }
                else { wNew = Math.round(wNew * 10) / 10; hNew = Math.round(hNew * 10) / 10; }
                wInput.value = wNew;
                hInput.value = hNew;
            }
        }
        unitSel.setAttribute('data-prev', newUnit);
        if (presetSel) presetSel.value = 'custom';
        lonaApplySize();
    }

    if (unitSel) unitSel.setAttribute('data-prev', unitSel.value);
    if (presetSel) presetSel.addEventListener('change', handlePreset);

    var topInput = document.getElementById('lonaTopText');
    if (topInput) {
        topInput.addEventListener('change', function () {
            lonaTopText = topInput.value || 'En Venta';
            if (lonaCurrentId) lonaRender(lonaFind(lonaCurrentId));
        });
    }
    var tplInput = document.getElementById('lonaTemplate');
    if (tplInput) {
        tplInput.addEventListener('change', function () {
            lonaTemplate = tplInput.value || 'standard';
            if (lonaCurrentId) { lonaSetTemplate(lonaCurrentId, lonaTemplate); lonaRender(lonaFind(lonaCurrentId)); }
        });
    }
    if (wInput) wInput.addEventListener('input', function(){ if(presetSel) presetSel.value='custom'; lonaApplySize(); });
    if (hInput) hInput.addEventListener('input', function(){ if(presetSel) presetSel.value='custom'; lonaApplySize(); });
    if (unitSel) unitSel.addEventListener('change', handleUnitChange);
    if (dpiSel) dpiSel.addEventListener('change', lonaApplySize);
    if (zoomSel) zoomSel.addEventListener('change', lonaApplyZoom);

    var scaleSel = document.getElementById('lonaScale');
    if (scaleSel) scaleSel.addEventListener('change', lonaApplySize);

    var swapBtn = document.getElementById('lonaSwap');
    if (swapBtn) {
        swapBtn.addEventListener('click', function(){
            if (!wInput || !hInput) return;
            var tmp = wInput.value;
            wInput.value = hInput.value;
            hInput.value = tmp;
            if (presetSel) presetSel.value = 'custom';
            lonaApplySize();
        });
    }

    function lonaPrepare(p) {
        if (!p) return;
        lonaTopText = p.operation === 'Renta' ? 'En Renta' : 'En Venta';
        var topSel = document.getElementById('lonaTopText');
        if (topSel) topSel.value = lonaTopText;
        lonaTemplate = lonaGetTemplate(p.id);
        var tplSel = document.getElementById('lonaTemplate');
        if (tplSel) tplSel.value = lonaTemplate;
        lonaRender(p);
    }

    document.querySelectorAll('[data-open-lona]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var p = lonaFind(parseInt(btn.getAttribute('data-id'), 10));
            if (!p) return;
            lonaCurrentId = p.id;
            lonaPrepare(p);
            if (!window.bootstrap || !window.bootstrap.Modal) {
                modal.classList.add('show');
                modal.style.display = 'block';
                modal.removeAttribute('aria-hidden');
                document.body.classList.add('modal-open');
            }
        });
    });

    modal.addEventListener('shown.bs.modal', function (e) {
        var btn = e.relatedTarget && e.relatedTarget.getAttribute ? e.relatedTarget : null;
        var id = btn ? parseInt(btn.getAttribute('data-id'), 10) : lonaCurrentId;
        lonaPrepare(lonaFind(id));
    });

    modal.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (window.bootstrap && window.bootstrap.Modal) return;
            modal.classList.remove('show');
            modal.style.display = '';
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-open');
        });
    });

    // La lona no debe aparecer con fuente de respaldo.
    if (document.fonts && document.fonts.load) {
        Promise.all([
            document.fonts.load('500 84px "Playfair Display"'),
            document.fonts.load('italic 500 84px "Playfair Display"'),
            document.fonts.load('600 34px "DM Sans"')
        ]).then(function () {
            if (lonaCurrentId) lonaRender(lonaFind(lonaCurrentId));
        }).catch(function () {});
    }

    lonaApplySize();
    window.addEventListener('resize', function(){ if (zoomSel && zoomSel.value === 'fit') lonaApplyZoom(); lonaScaleInfo(); lonaFitAmenities(); });

    var dl = document.getElementById('lonaDownload');
    if (!dl) return;

    dl.addEventListener('click', function (e) {
        e.preventDefault();
        var p = lonaFind(lonaCurrentId);
        if (!p) return;
        var canvasEl = document.getElementById('lonaCanvas');
        var stage = document.getElementById('lonaStage');
        var dpi = parseInt(document.getElementById('lonaDpi').value, 10) || 300;
        var extra = parseFloat(document.getElementById('lonaScale').value) || 1;
        var unit = document.getElementById('lonaUnit').value;
        var wVal = parseFloat(document.getElementById('lonaWidth').value);
        var hVal = parseFloat(document.getElementById('lonaHeight').value);
        var wCm = lonaToCm(wVal, unit);
        var hCm = lonaToCm(hVal, unit);
        if (!(wCm > 0) || !(hCm > 0)) return;

        // pixelRatio = ancho final en px / ancho del lienzo base.
        var pixelRatio = lonaCmToPx(wCm, dpi) * extra / lonaBaseW;
        var finalW = Math.round(lonaBaseW * pixelRatio);
        var finalH = Math.round(lonaBaseH * pixelRatio);
        var estimatedMP = (finalW * finalH) / 1000000;
        var maxSide = 16000;
        if (estimatedMP > 48 || finalW > maxSide || finalH > maxSide) {
            var scaleDown = Math.min(maxSide / finalW, maxSide / finalH, Math.sqrt(48 / estimatedMP));
            pixelRatio = pixelRatio * scaleDown;
            finalW = Math.round(lonaBaseW * pixelRatio);
            finalH = Math.round(lonaBaseH * pixelRatio);
            alert('La lona resultaría en ' + Math.round(lonaCmToPx(wCm, dpi) * extra) + ' px de ancho, demasiado grande para el navegador. Se descargará con el tamaño máximo seguro: ' + finalW + ' × ' + finalH + ' px. Para medidas exactas, usa menor DPI o menor calidad extra.');
        }

        var prevTransform = canvasEl.style.transform;
        var prevStageW = stage.style.width;
        var prevStageH = stage.style.height;
        canvasEl.style.transform = 'none';
        stage.style.width = lonaBaseW + 'px';
        stage.style.height = lonaBaseH + 'px';

        function tryCapture() {
            var fontsReady = document.fonts ? document.fonts.ready : Promise.resolve();
            fontsReady.then(function () {
                setTimeout(function () {
                    html2canvas(canvasEl, {
                        scale: pixelRatio,
                        useCORS: true,
                        backgroundColor: '#f7f4ed',
                        logging: false
                    }).then(function (c2) {
                        // html2canvas redondea hacia abajo; forzamos las dimensiones exactas calculadas.
                        var out = document.createElement('canvas');
                        out.width = finalW;
                        out.height = finalH;
                        var ctx = out.getContext('2d');
                        ctx.imageSmoothingEnabled = true;
                        ctx.imageSmoothingQuality = 'high';
                        ctx.drawImage(c2, 0, 0, finalW, finalH);
                        var a = document.createElement('a');
                        a.href = out.toDataURL('image/png');
                        var unitLbl = wCm.toFixed(0) + 'x' + hCm.toFixed(0) + 'cm';
                        a.download = 'bardial-lona-prop-' + p.id + '-' + unitLbl + '-' + dpi + 'dpi.png';
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                        restore();
                    }).catch(function (err) {
                        console.error(err);
                        restore();
                    });
                }, 200);
            });
        }
        function restore() {
            canvasEl.style.transform = prevTransform;
            stage.style.width = prevStageW;
            stage.style.height = prevStageH;
        }

        // Esperamos a todas las imágenes del lienzo: logo, foto y QR.
        var imgs = Array.prototype.slice.call(canvasEl.querySelectorAll('img'));
        var pending = imgs.length;
        if (!pending) {
            tryCapture();
        } else {
            imgs.forEach(function (img) {
                if (img.complete) {
                    pending--;
                    if (!pending) tryCapture();
                    return;
                }
                img.onload = img.onerror = function () {
                    img.onload = img.onerror = null;
                    pending--;
                    if (!pending) tryCapture();
                };
            });
        }
    });
});
</script>
