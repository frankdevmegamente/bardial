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
<div id="lonaSizeInfo" class="small text-muted mt-2" style="line-height:1.5;background:#f8fafc;border:1px solid #f1f3f5;border-radius:8px;padding:6px 10px;"></div>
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
  flex:0 0 128px;
  height:128px;
  padding:0 64px;
  background:var(--marino);
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:24px;
}
.lona-logo { display:flex; align-items:center; flex:none; }
.lona-logo-img { display:block; height:72px; width:auto; max-width:420px; object-fit:contain; }
.lona-top {
  font-family:'Playfair Display',serif;
  font-size:84px;
  font-weight:500;
  line-height:1;
  letter-spacing:-.035em;
  color:var(--crema);
  white-space:nowrap;
}
.lona-top em { font-style:italic; color:var(--dorado-claro); }
.lona-top.is-long { font-size:64px; }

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
.lona-photo img { width:100%; height:100%; object-fit:cover; display:block; }
.lona-photo-shade { position:absolute; inset:0; background:linear-gradient(0deg,rgba(7,24,39,.35) 0%,rgba(7,24,39,0) 45%,rgba(247,244,237,.05) 100%); }
.lona-photo-placeholder {
  position:absolute; inset:0;
  display:flex; align-items:center; justify-content:center;
  color:var(--arena); font-size:15px; font-weight:600; letter-spacing:.3em;
}
.lona-info {
  position:relative; z-index:1;
  padding:calc(56px * var(--info-scale)) calc(64px * var(--info-scale)) calc(44px * var(--info-scale)) calc(60px * var(--info-scale));
  display:flex; flex-direction:column; gap:calc(26px * var(--info-scale));
  min-width:0; min-height:0; overflow:hidden;
}
.lona-info > * { flex-shrink:0; }
.lona-heading { display:flex; flex-direction:column; gap:calc(18px * var(--info-scale)); min-width:0; }
.lona-eyebrow {
  margin:0; display:flex; align-items:center; gap:calc(14px * var(--info-scale));
  font-size:calc(20px * var(--info-scale)); font-weight:600; letter-spacing:.26em;
  text-transform:uppercase; color:var(--dorado-eyebrow);
}
.lona-eyebrow i { display:block; width:calc(44px * var(--info-scale)); height:2px; background:var(--dorado-linea); flex:none; }
.lona-location {
  margin:0;
  font-family:'Playfair Display',serif;
  font-size:calc(76px * var(--info-scale)); font-weight:500; line-height:.95; letter-spacing:-.04em;
  color:var(--texto);
}
.lona-location em { font-style:italic; color:var(--dorado); }
.lona-location.is-long { font-size:calc(64px * var(--info-scale)); }
.lona-price {
  margin:0;
  font-family:'Playfair Display',serif;
  font-size:calc(44px * var(--info-scale)); font-weight:500; line-height:1; letter-spacing:-.02em;
  color:var(--dorado-eyebrow);
}
.lona-stats { display:grid; border-top:2px solid var(--divisor); border-bottom:2px solid var(--divisor); }
.lona-stats[data-count="1"] { grid-template-columns:1fr; }
.lona-stats[data-count="2"] { grid-template-columns:repeat(2,1fr); }
.lona-stats[data-count="3"] { grid-template-columns:repeat(3,1fr); }
.lona-stat { text-align:center; padding:calc(20px * var(--info-scale)) 0 calc(18px * var(--info-scale)); }
.lona-stat + .lona-stat { border-left:2px solid var(--divisor); }
.lona-stat b { display:block; font-family:'Playfair Display',serif; font-size:calc(62px * var(--info-scale)); font-weight:500; line-height:1; color:var(--texto); }
.lona-stat span { display:block; margin-top:calc(8px * var(--info-scale)); font-size:calc(15px * var(--info-scale)); font-weight:600; letter-spacing:.2em; text-transform:uppercase; color:var(--gris); }
.lona-amenities { display:flex; flex-direction:column; gap:calc(14px * var(--info-scale)); min-height:0; }
.lona-amenities p { margin:0; font-size:calc(15px * var(--info-scale)); font-weight:600; letter-spacing:.26em; color:var(--dorado-eyebrow); }
.lona-amenities ul { list-style:none; margin:0; padding:0; display:flex; flex-wrap:wrap; gap:calc(10px * var(--info-scale)); max-height:none; overflow:hidden; }
.lona-amenities li {
  border:2px solid var(--dorado); border-radius:999px;
  padding:calc(8px * var(--info-scale)) calc(20px * var(--info-scale));
  font-size:calc(19px * var(--info-scale)); font-weight:500;
  color:var(--texto); background:transparent; white-space:nowrap;
}

/* Pie */
.lona-foot {
  flex:0 0 170px; height:170px;
  padding:0 64px;
  background:var(--marino);
  border-top:2px solid rgba(176,138,71,.35);
  display:flex; align-items:center; justify-content:space-between; gap:26px;
}
.lona-foot-left { display:flex; flex-direction:column; gap:12px; min-width:0; }
.lona-foot-logo { display:block; height:40px; width:auto; max-width:260px; object-fit:contain; }
.lona-foot-slogan { font-family:'Playfair Display',serif; font-style:italic; font-size:38px; font-weight:500; line-height:1.1; letter-spacing:-.02em; color:var(--crema); }
.lona-foot-contact { font-size:22px; font-weight:400; color:#e9edf0; }
.lona-foot-right { display:flex; align-items:center; gap:26px; flex:none; }
.lona-qr-note { width:230px; font-size:15px; font-weight:600; letter-spacing:.18em; line-height:1.55; color:var(--arena); text-align:right; }
.lona-qr-box { width:128px; height:128px; padding:10px; background:#ffffff; border-radius:6px; display:flex; align-items:center; justify-content:center; }
.lona-qr { width:108px; height:108px; display:block; }

/* Cuadrada / vertical */
.lona.is-vertical .lona-body { grid-template-columns:1fr; grid-template-rows:minmax(0,48fr) minmax(0,52fr); }
.lona.is-vertical .lona-ring--lg { right:-180px; bottom:16%; }
.lona.is-vertical .lona-ring--sm { right:-90px; bottom:8%; }
.lona.is-vertical .lona-photo { padding:40px 96px 24px; }
.lona.is-vertical .lona-photo-inner { border-radius:45% 45% 20px 20px / 45% 45% 20px 20px; }
.lona.is-vertical .lona-info {
  padding:calc(56px * var(--info-scale)) calc(96px * var(--info-scale)) calc(60px * var(--info-scale));
  gap:calc(18px * var(--info-scale));
  justify-content:space-between;
}
.lona.is-vertical .lona-heading { gap:calc(14px * var(--info-scale)); }
.lona.is-vertical .lona-location { font-size:calc(72px * var(--info-scale)); }
.lona.is-vertical .lona-location.is-long { font-size:calc(64px * var(--info-scale)); }
.lona.is-vertical .lona-stat b { font-size:calc(56px * var(--info-scale)); }
.lona.is-vertical .lona-amenities p { font-size:calc(17px * var(--info-scale)); }
.lona.is-vertical .lona-amenities li { font-size:calc(23px * var(--info-scale)); padding:calc(9px * var(--info-scale)) calc(24px * var(--info-scale)); }
.lona.is-tall .lona-amenities p { font-size:calc(19px * var(--info-scale)); }
.lona.is-tall .lona-amenities li { font-size:calc(28px * var(--info-scale)); padding:calc(11px * var(--info-scale)) calc(28px * var(--info-scale)); }
/* El pie cabe en una sola fila a 1500 px: se conservan las medidas base. */
.lona.is-vertical .lona-foot { padding:0 64px; gap:26px; }
</style>

<script src="../assets/vendor/qrcode.min.js"></script>
<script src="../assets/vendor/html2canvas.min.js"></script>
<script>
var lonaProps = <?php echo json_encode($lonaProps); ?>;
var lonaBrand = <?php echo json_encode($lonaBrand); ?>;
var lonaCurrentId = null;
var lonaTopText = 'En Venta';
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
            info.innerHTML += ' <span class="text-warning"><i class="bi bi-exclamation-triangle ms-2"></i> Lona grande: la vista se ajustará automáticamente.</span>';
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

    var top = lonaSplitTop(lonaTopText);
    var topHtml = (top.rest ? lonaEscape(top.rest) + ' ' : '') + '<em>' + lonaEscape(top.last) + '</em>';

    var loc = String(p.location || '');
    var comma = loc.indexOf(',');
    var locFirst = comma >= 0 ? loc.slice(0, comma + 1).trim() : loc;
    var locSecond = comma >= 0 ? loc.slice(comma + 1).trim() : '';
    var locHtml = lonaEscape(locFirst) + (locSecond ? '<br><em>' + lonaEscape(locSecond) + '</em>' : '');

    var stats = [];
    if (p.bed > 0) stats.push({ num: p.bed, label: 'Recámaras' });
    if (p.bath > 0) stats.push({ num: p.bath, label: 'Baños' });
    if (p.sqm > 0) stats.push({ num: p.sqm, label: 'm²' });
    var statsHtml = '';
    if (stats.length) {
        statsHtml = '<div class="lona-stats" data-count="' + stats.length + '">';
        for (var si = 0; si < stats.length; si++) {
            statsHtml += '<div class="lona-stat"><b>' + lonaEscape(stats[si].num) + '</b><span>' + lonaEscape(stats[si].label) + '</span></div>';
        }
        statsHtml += '</div>';
    }

    var amenities = (p.services || []).slice(0, 8);
    var amenitiesHtml = '';
    if (amenities.length) {
        amenitiesHtml = '<div class="lona-amenities"><p>Amenidades</p><ul>';
        for (var ai = 0; ai < amenities.length; ai++) {
            amenitiesHtml += '<li>' + lonaEscape(amenities[ai]) + '</li>';
        }
        amenitiesHtml += '</ul></div>';
    }

    var photoHtml = p.img
        ? '<img src="' + lonaEscape(p.img) + '" alt="' + lonaEscape('Foto de la propiedad en ' + p.location) + '" crossorigin="anonymous">'
        : '<span class="lona-photo-placeholder">FOTO DE LA PROPIEDAD</span>';

    c.innerHTML =
        '<header class="lona-head">' +
            '<div class="lona-logo">' +
                '<img class="lona-logo-img" src="../assets/images/logo-curvas-01.png" alt="' + lonaEscape(lonaBrand.name) + '" crossorigin="anonymous">' +
            '</div>' +
            '<div class="lona-top' + (top.count > 2 ? ' is-long' : '') + '">' + topHtml + '</div>' +
        '</header>' +
        '<main class="lona-body">' +
            '<div class="lona-rings"><i class="lona-ring lona-ring--lg"></i><i class="lona-ring lona-ring--sm"></i></div>' +
            '<div class="lona-photo"><div class="lona-photo-inner">' + photoHtml + '<div class="lona-photo-shade"></div></div></div>' +
            '<section class="lona-info">' +
                '<div class="lona-heading"><p class="lona-eyebrow"><i></i>' + lonaEscape(p.category) + '</p>' +
                '<h2 class="lona-location' + (loc.length > 28 ? ' is-long' : '') + '">' + locHtml + '</h2></div>' +
                (p.price ? '<p class="lona-price">' + lonaEscape(p.price) + '</p>' : '') +
                statsHtml + amenitiesHtml +
            '</section>' +
        '</main>' +
        '<footer class="lona-foot">' +
            '<div class="lona-foot-left">' +
                '<img class="lona-foot-logo" src="../assets/images/logo-curvas-01.png" alt="' + lonaEscape(lonaBrand.name) + ' Inmobiliaria" crossorigin="anonymous">' +
                '<div class="lona-foot-slogan">' + lonaEscape(lonaBrand.slogan) + '</div>' +
                '<div class="lona-foot-contact">' + lonaEscape(lonaBrand.phone) + ' &middot; ' + lonaEscape(lonaBrand.email) + '</div>' +
            '</div>' +
            '<div class="lona-foot-right">' +
                '<div class="lona-qr-note">ESCANEA PARA VER LOS DETALLES DE ESTA PROPIEDAD</div>' +
                '<div class="lona-qr-box"><img class="lona-qr" id="lonaQr" src="" alt="Código QR de la propiedad" aria-label="Código QR con los detalles de ' + lonaEscape(p.location) + '" crossorigin="anonymous"></div>' +
            '</div>' +
        '</footer>';

    var qrImg = document.getElementById('lonaQr');
    if (qrImg && window.QRCode) {
        QRCode.toDataURL(p.url, {
            width: 324,
            margin: 2,
            errorCorrectionLevel: 'H',
            color: { dark: '#091d30ff', light: '#ffffffff' }
        }, function (err, url) {
            if (!err && url) qrImg.src = url;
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
    var ul = c.querySelector('.lona-amenities ul');
    if (!info || !ul) return;
    Array.prototype.slice.call(ul.children).forEach(function (li) { li.style.display = ''; });
    ul.style.maxHeight = 'none';

    var minScale = 0.7;
    c.style.setProperty('--info-scale', '1');
    var m = lonaMeasureInfo(info);
    var scale = m.inner > 0 && m.needed > m.inner ? m.inner / m.needed : 1;
    scale = Math.max(minScale, Math.min(1, scale));
    c.style.setProperty('--info-scale', scale.toFixed(4));

    // El wrap de las chips puede cambiar al reducir la fuente: reajustamos.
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
