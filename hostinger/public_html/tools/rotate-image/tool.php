<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject);
// Shared engine for Rotate Image and Flip Image.
// $bbSpinMode: 'rotate' (quarter turns plus a fine tilt) or 'flip'
// (horizontal and vertical mirrors). Both run on canvas in the browser.
$bbSpinModes = [
  'rotate' => [
    'slug' => 'rotate-image', 'name' => 'Rotate Image',
    'title' => 'Rotate Image | Turn Photos 90 or 180 Degrees in Your Browser | Leave It to Bum Bum',
    'desc' => 'Rotate images in your browser. Turn a photo 90 degrees left or right, flip it 180, or straighten it with a fine tilt slider. Files never leave your device. Free, no account needed.',
    'h1' => 'Rotate Image', 'lede' => 'Sideways photo? Turn it around right in your browser.',
    'howtoSteps' => ['Drop an image into the rotator.', 'Tap the turn buttons for 90-degree steps, or use the tilt slider to straighten by a few degrees.', 'Pick the output format and apply.', 'Download the rotated image. Your file never left your device.'],
    'faq' => [
      ['Why did my phone photo come out sideways?', 'Phones store the picture one way and record the intended direction in a note attached to the file. Some apps ignore the note. Rotating here bakes the direction into the pixels, so it looks right everywhere.', 'Why did my phone photo come out sideways? Phones store the picture one way and record the intended direction in a note attached to the file. Some apps ignore the note. Rotating here bakes the direction into the pixels, so it looks right everywhere.'],
      ['Can I straighten a slightly crooked photo?', 'Yes. The tilt slider turns by a fraction of a degree at a time, up to 45 degrees either way. A degree or two fixes most horizons.', 'Yes. The tilt slider turns by a fraction of a degree at a time, up to 45 degrees either way. A degree or two fixes most horizons.'],
      ['Can I rotate a batch?', 'Yes, up to 20 images at a time. Every image gets the same turn.', 'Yes, up to 20 images at a time. Every image gets the same turn.'],
    ],
    'guide' => [
      ['How it works here', 'Your image is redrawn on a tilted canvas in your browser and handed back turned. Quarter turns swap the width and height; fine tilts grow the canvas a little so no corner gets cut, and the corners fill with the background you pick. Nothing uploads.'],
      ['Turning and its neighbours', 'Mirroring lives in <a href="/tools/flip-image/">Flip Image</a>. Crooked edges beyond a tilt belong to the <a href="/tools/image-cropper/">Image Cropper</a>, dimensions to <a href="/tools/resize-image/">Resize Image</a>, and format changes to the <a href="/tools/image-converter/">Image Converter</a>.'],
    ],
  ],
  'flip' => [
    'slug' => 'flip-image', 'name' => 'Flip Image',
    'title' => 'Flip Image | Mirror Photos Horizontally or Vertically | Leave It to Bum Bum',
    'desc' => 'Flip images in your browser. Mirror a photo horizontally or vertically and download the flipped copy. Files never leave your device. Free, no account needed.',
    'h1' => 'Flip Image', 'lede' => 'Mirror a photo left to right or top to bottom, right in your browser.',
    'panel' => 'Pick an image',
    'howtoSteps' => ['Drop an image into the flipper.', 'Choose flip horizontally, flip vertically, or both.', 'Pick the output format and apply.', 'Download the flipped image. Your file never left your device.'],
    'faq' => [
      ['What is the difference between flip and rotate?', 'Flipping mirrors the image, like looking in a mirror: left and right swap. Rotating turns it, like spinning a printed photo on a table. Text gives it away: flipped text reads backwards, rotated text just sits at an angle.', 'What is the difference between flip and rotate? Flipping mirrors the image, like looking in a mirror: left and right swap. Rotating turns it, like spinning a printed photo on a table. Text gives it away: flipped text reads backwards, rotated text just sits at an angle.'],
      ['Why flip a selfie?', 'Front cameras preview a mirror image and save the unmirrored one, so the saved selfie can look subtly off from what you saw. One horizontal flip restores the face you recognize.', 'Why flip a selfie? Front cameras preview a mirror image and save the unmirrored one, so the saved selfie can look subtly off from what you saw. One horizontal flip restores the face you recognize.'],
      ['Can I flip a batch?', 'Yes, up to 20 images at a time. Every image gets the same flip.', 'Yes, up to 20 images at a time. Every image gets the same flip.'],
    ],
    'guide' => [
      ['How it works here', 'Your image is redrawn mirrored in your browser and handed back flipped. Horizontal mirrors left and right; vertical mirrors top and bottom; both together equal a 180-degree turn with mirroring. Nothing uploads.'],
      ['Flipping and its neighbours', 'Turning lives in <a href="/tools/rotate-image/">Rotate Image</a>. The <a href="/tools/image-cropper/">Image Cropper</a> trims edges, <a href="/tools/resize-image/">Resize Image</a> changes dimensions, and the <a href="/tools/image-converter/">Image Converter</a> changes formats.'],
    ],
  ],
];
$bbSpinMode = isset($bbSpinMode) && isset($bbSpinModes[$bbSpinMode]) ? $bbSpinMode : 'rotate';
$bbM = $bbSpinModes[$bbSpinMode];
$bbSlug = $bbM['slug'];
$bbUrl = 'https://leaveittobumbum.com/tools/' . $bbSlug . '/';
$bbFaqAll = array_merge([
  ['Do I need an account?', 'No. Use it as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Use it as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
  ['Do my images upload anywhere?', 'No. Your files never leave your device. Everything happens right in your browser.', 'No. Your files never leave your device. Everything happens right in your browser.'],
], $bbM['faq']);
$bbFaqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($bbFaqAll as $bbQa) { $bbFaqLd['mainEntity'][] = ['@type' => 'Question', 'name' => $bbQa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $bbQa[1]]]; }
$bbHowSteps = [];
foreach ($bbM['howtoSteps'] as $bbI => $bbStep) { $bbHowSteps[] = ['@type' => 'HowToStep', 'position' => $bbI + 1, 'name' => $bbStep]; }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="format-detection" content="telephone=no,date=no,address=no,email=no"><title><?= htmlspecialchars($bbM['title']) ?></title>
<meta name="description" content="<?= htmlspecialchars($bbM['desc']) ?>">
<meta property="og:title" content="<?= htmlspecialchars($bbM['title']) ?>">
<meta property="og:description" content="<?= htmlspecialchars($bbM['desc']) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= $bbUrl ?>">
<meta property="og:image" content="https://leaveittobumbum.com/bum/og/<?= $bbSlug ?>.jpg">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?= htmlspecialchars($bbM['title']) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($bbM['desc']) ?>">
<meta name="twitter:image" content="https://leaveittobumbum.com/bum/og/<?= $bbSlug ?>.jpg">
<link rel="canonical" href="<?= $bbUrl ?>">
<script type="application/ld+json">
<?= json_encode(['@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => $bbM['name'], 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web', 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $bbM['desc'], 'url' => $bbUrl], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?>
</script>
<script type="application/ld+json">
<?= json_encode($bbFaqLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?>
</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"<?= htmlspecialchars($bbM['name']) ?> | Leave It to Bum Bum","speakable":{"@type":"SpeakableSpecification","cssSelector":["#faq summary","#faq details p"]}}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Toolbox","item":"https://leaveittobumbum.com/tools/"},{"@type":"ListItem","position":2,"name":"<?= htmlspecialchars($bbM['name']) ?>","item":"<?= $bbUrl ?>"}]}</script>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'HowTo', 'name' => 'How to use ' . $bbM['name'], 'description' => $bbM['desc'], 'step' => $bbHowSteps], JSON_UNESCAPED_SLASHES) ?></script><link rel="stylesheet" href="/app.css?v=11"><link rel="icon" href="/bum/favicon-cat.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600..900&family=Nunito+Sans:wght@400;700;800;900&display=swap" rel="stylesheet"><?php require dirname(__DIR__, 2) . '/includes/analytics.php'; ?><style>
h1{font-family:Fraunces,Georgia,serif;font-weight:650;line-height:.98;letter-spacing:-.045em;margin:0 0 20px;font-size:clamp(2rem,5.2vw,4.5rem);max-width:none}.lede{max-width:none}
.dropzone{border:2px dashed #d9cdae;border-radius:14px;background:#fffdf8;padding:28px 20px;text-align:center;cursor:pointer;transition:border-color .15s;min-height:340px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.dropzone:hover,.dropzone.over{border-color:#b3a37e;background:#fff}
.dropzone p{margin:6px 0}
.btnrow{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;align-items:center}
.tbtn{border:1px solid #ddd1b8;background:#fff;border-radius:999px;padding:10px 18px;font-weight:800;font-size:14px;cursor:pointer;color:inherit}
.tbtn.on{background:#2f2a22;color:#fff;border-color:#2f2a22}
.controls{display:grid;gap:12px;margin-top:14px}
@media(min-width:760px){.controls{grid-template-columns:1fr 1fr}}
.controls label{font-weight:700;font-size:14px;display:block}
.controls select{width:100%;padding:10px;border:1px solid #ddd1b8;border-radius:10px;font:inherit;background:#fff;margin-top:4px}
.controls input[type=range]{width:100%;margin-top:8px;accent-color:#2f2a22}
.time-hint{font-size:13px;opacity:.7;margin-top:4px}
.progress-wrap{margin-top:14px}
.progress-bar{height:10px;border-radius:999px;background:#f0e8d4;overflow:hidden}
#barFill{height:100%;width:0%;border-radius:999px;background:#2f2a22;transition:width .2s}
#progText{font-size:13px;font-weight:700;margin:8px 0 0;opacity:.75}
.error{color:#b3261e;font-weight:700}
.hidden{display:none!important}
.conv-item{display:flex;gap:12px;align-items:center;border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08);border-radius:12px;background:#fff;padding:10px 12px;margin-top:10px;flex-wrap:wrap}
.conv-item img{width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid #e7dcc3;background:#f7f2e7}
.conv-item .thumb{display:inline-block;line-height:0;border-radius:8px;cursor:zoom-in}
.conv-item .meta{font-size:13px;opacity:.75}
.conv-item .grow{flex:1;min-width:160px}
.conv-item .dl{border:1px solid #ddd1b8;background:#fff;border-radius:999px;padding:8px 16px;font-weight:700;font-size:13px;cursor:pointer;text-decoration:none;color:inherit;display:inline-block}
.shell .button{box-shadow:0 2px 0 #2f2a22;font-weight:700}
.shell .button:active{box-shadow:none;transform:translateY(2px)}
.shell .button.secondary{box-shadow:none;border:1px solid #ddd1b8}
section.panel{border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08)}
details{border-top:1px solid var(--line);padding:10px 0}details:last-child{border-bottom:1px solid var(--line)}summary{font-weight:800;cursor:pointer;list-style:none}summary::-webkit-details-marker{display:none}summary::before{content:"+ ";color:var(--accent,#b3541e)}details[open] summary::before{content:"- "}
</style></head><body><?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?><main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>$bbM['name']]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?><p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/image-converter.png" alt="<?= htmlspecialchars($bbM['name']) ?>"><div><h1><?= htmlspecialchars($bbM['h1']) ?></h1><p class="lede bb-desc"><?= htmlspecialchars($bbM['lede']) ?></p></div></div>
<?php if (!$user && !$isGuest): ?><section class="panel"><h2>Sign in to use <?= htmlspecialchars($bbM['name']) ?></h2><a class="button" href="/account/?next=<?= urlencode('/tools/' . $bbSlug . '/') ?>">Sign in or create an account</a></section>
<?php else: ?>
<section class="panel" id="uploadPanel">
<h2>Pick an image</h2>
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Choose image files">
<p style="font-size:40px;margin:0"><?= $bbSpinMode === 'rotate' ? '🔄' : '🪞' ?></p>
<p><b>Drop images here</b>, or pick them below. Several at once works.</p>
<p class="meta" style="font-size:13px;opacity:.75">JPG, PNG, WebP, GIF, BMP, and AVIF all work. Every image gets the same treatment.</p>
</div>
<input type="file" id="fileInput" accept="image/*" multiple class="hidden">
<div class="btnrow"><button type="button" class="button secondary" id="btnPick">Choose images</button></div>
<?php if ($bbSpinMode === 'rotate'): ?><div class="btnrow" role="group" aria-label="Turn buttons">
<button type="button" class="tbtn" id="turnL">⟲ Turn left 90°</button>
<button type="button" class="tbtn" id="turnR">⟳ Turn right 90°</button>
<button type="button" class="tbtn" id="turn180">Flip 180°</button>
<button type="button" class="tbtn" id="turnReset">Reset</button>
</div>
<p class="time-hint" id="turnState">Current turn: none yet.</p>
<div class="controls">
<div><label>Fine tilt: <span id="tiltVal">0</span>°<input type="range" id="tiltRange" min="-45" max="45" step="0.5" value="0"></label><p class="time-hint">A degree or two straightens most horizons.</p></div>
<div><label>Corner fill<select id="bgSel"><option value="#ffffff">White</option><option value="#000000">Black</option><option value="">Transparent (PNG and WebP only)</option></select></label></div>
</div>
<?php else: ?><div class="btnrow" role="group" aria-label="Flip buttons">
<button type="button" class="tbtn" id="flipH">↔ Flip horizontally</button>
<button type="button" class="tbtn" id="flipV">↕ Flip vertically</button>
<button type="button" class="tbtn" id="flipReset">Reset</button>
</div>
<p class="time-hint" id="turnState">Current flip: none yet.</p>
<?php endif; ?>
<div class="controls">
<div><label>Save as<select id="formatSel"><option value="">Keep the same format</option><option value="image/jpeg">JPG</option><option value="image/png">PNG</option><option value="image/webp">WebP</option></select></label></div>
</div>
<div class="btnrow"><button type="button" class="button hidden" id="convertBtn">Apply</button><button type="button" class="button secondary hidden" id="clearBtn">Clear</button></div>
<div class="progress-wrap hidden" id="convProgress"><div class="progress-bar"><div id="barFill"></div></div><p id="progText">Working...</p></div>
<p id="convError" class="error"></p>
<div id="resultList"></div>
</section>
<?php endif; ?>
<section class="panel" id="faq" aria-label="Frequently asked questions">
<h2 style="margin-top:0">Questions, answered</h2>
<?php foreach ($bbFaqAll as $bbQa): ?><details>
<summary><?= htmlspecialchars($bbQa[0]) ?></summary>
<p><?= $bbQa[2] ?></p>
</details>
<?php endforeach; ?>
</section>
<section class="panel" aria-label="Guide">
<h2 style="margin-top:0"><?= htmlspecialchars($bbM['name']) ?>, the short guide</h2>
<?php foreach ($bbM['guide'] as $bbG): ?><h3><?= htmlspecialchars($bbG[0]) ?></h3>
<p><?= $bbG[1] ?></p>
<?php endforeach; ?>
</section>
<?php $bbTool = $bbSlug; require dirname(__DIR__, 2) . '/includes/next-tasks.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/includes/site-footer.php'; ?>
<script>
(function(){
"use strict";
var SPIN=<?php echo json_encode($bbSpinMode); ?>;
var METER_ENDPOINT='/api/tools/image-converter.php';
var files=[], results={}, running=false;
var quarter=0, tilt=0, flipH=false, flipV=false;
var dropzone=document.getElementById('dropzone'), fileInput=document.getElementById('fileInput');
var convertBtn=document.getElementById('convertBtn'), clearBtn=document.getElementById('clearBtn');
var convProgress=document.getElementById('convProgress'), barFill=document.getElementById('barFill'), progText=document.getElementById('progText'), convError=document.getElementById('convError'), resultList=document.getElementById('resultList');
var formatSel=document.getElementById('formatSel'), bgSel=document.getElementById('bgSel'), tiltRange=document.getElementById('tiltRange'), tiltVal=document.getElementById('tiltVal'), turnState=document.getElementById('turnState');
function fmtBytes(n){if(n<1024)return n+' B';if(n<1024*1024)return (n/1024).toFixed(1)+' KB';return (n/(1024*1024)).toFixed(2)+' MB';}
function baseName(name){return name.replace(/\.[^.]+$/,'');}
function mimeExt(m){return m==='image/png'?'.png':(m==='image/webp'?'.webp':'.jpg');}
function srcMime(f){var t=(f.type||'').toLowerCase();if(t==='image/png'||t==='image/webp'||t==='image/jpeg')return t;if(/\.png$/i.test(f.name))return 'image/png';if(/\.webp$/i.test(f.name))return 'image/webp';return 'image/jpeg';}
function newKey(){if(window.crypto&&crypto.randomUUID)return crypto.randomUUID();return 'k-'+Date.now()+'-'+Math.random().toString(36).slice(2);}
function meterOnce(){
  if(!window.fetch)return Promise.resolve();
  return fetch(METER_ENDPOINT,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'convert',idempotency_key:newKey()})}).then(function(r){
    return r.json().catch(function(){return {};}).then(function(j){if(r.status===401){location.href='/account/?next='+encodeURIComponent(location.pathname);throw new Error('signin');}if(r.status===402||r.status===403||!j.ok){throw new Error(j.error||'limit');}});
  });
}
function loadImg(file){
  if(window.createImageBitmap)return createImageBitmap(file);
  return new Promise(function(res,rej){var url=URL.createObjectURL(file);var img=new Image();img.onload=function(){URL.revokeObjectURL(url);res(img);};img.onerror=function(){URL.revokeObjectURL(url);rej(new Error('load'));};img.src=url;});
}
function stateText(){
  if(SPIN==='rotate'){
    var deg=((quarter*90)%360+360)%360;
    turnState.textContent='Current turn: '+(deg===0&&tilt===0?'none yet.':deg+'°'+(tilt?' plus a '+tilt+'° tilt.':'.'));
  } else {
    turnState.textContent='Current flip: '+(!flipH&&!flipV?'none yet.':(flipH&&flipV?'horizontal and vertical.':(flipH?'horizontal.':'vertical.')));
    var bh=document.getElementById('flipH'), bv=document.getElementById('flipV');
    if(bh)bh.classList.toggle('on',flipH); if(bv)bv.classList.toggle('on',flipV);
  }
}
if(SPIN==='rotate'){
  document.getElementById('turnL').addEventListener('click',function(){quarter=(quarter+3)%4;stateText();});
  document.getElementById('turnR').addEventListener('click',function(){quarter=(quarter+1)%4;stateText();});
  document.getElementById('turn180').addEventListener('click',function(){quarter=(quarter+2)%4;stateText();});
  document.getElementById('turnReset').addEventListener('click',function(){quarter=0;tilt=0;tiltRange.value=0;tiltVal.textContent='0';stateText();});
  tiltRange.addEventListener('input',function(){tilt=parseFloat(tiltRange.value);tiltVal.textContent=tiltRange.value;stateText();});
} else {
  document.getElementById('flipH').addEventListener('click',function(){flipH=!flipH;stateText();});
  document.getElementById('flipV').addEventListener('click',function(){flipV=!flipV;stateText();});
  document.getElementById('flipReset').addEventListener('click',function(){flipH=false;flipV=false;stateText();});
}
stateText();
function transform(img,mime){
  var iw=img.width||img.naturalWidth, ih=img.height||img.naturalHeight;
  var c=document.createElement('canvas'), ctx;
  if(SPIN==='flip'){
    c.width=iw;c.height=ih;ctx=c.getContext('2d');
    if(mime==='image/jpeg'){ctx.fillStyle='#ffffff';ctx.fillRect(0,0,iw,ih);}
    ctx.translate(flipH?iw:0,flipV?ih:0);
    ctx.scale(flipH?-1:1,flipV?-1:1);
    ctx.drawImage(img,0,0);
  } else {
    var total=(quarter*90+tilt)*Math.PI/180;
    var cos=Math.abs(Math.cos(total)), sin=Math.abs(Math.sin(total));
    c.width=Math.max(1,Math.round(iw*cos+ih*sin));
    c.height=Math.max(1,Math.round(iw*sin+ih*cos));
    ctx=c.getContext('2d');
    var bg=bgSel?bgSel.value:'';
    if(mime==='image/jpeg'&&!bg)bg='#ffffff';
    if(bg){ctx.fillStyle=bg;ctx.fillRect(0,0,c.width,c.height);}
    ctx.translate(c.width/2,c.height/2);
    ctx.rotate(total);
    ctx.drawImage(img,-iw/2,-ih/2);
  }
  return new Promise(function(res){c.toBlob(function(b){res({blob:b,w:c.width,h:c.height});},mime,0.92);});
}
function render(){
  resultList.innerHTML='';
  files.forEach(function(entry,i){
    var div=document.createElement('div');div.className='conv-item';
    var url=URL.createObjectURL(entry.file);
    var r=results[i];
    var meta=fmtBytes(entry.file.size);
    var right='';
    if(r&&r.error){right='<span class="meta" style="color:#b3261e;font-weight:700">'+r.error+'</span>';}
    else if(r&&r.blob){right='<span class="meta">'+fmtBytes(r.blob.size)+'</span> <a class="dl" download="'+r.name+'" href="'+r.url+'">Download</a>';meta+=' &middot; '+r.w+' &times; '+r.h+' px';}
    else if(r&&r.working){right='<span class="meta">Working...</span>';}
    else {right='<span class="meta">Waiting</span>';}
    div.innerHTML='<a class="thumb" href="'+url+'" target="_blank" rel="noopener"><img alt="" src="'+url+'"></a><div class="grow"><div><strong></strong></div><div class="meta">'+meta+'</div></div><div>'+right+'</div>';
    div.querySelector('strong').textContent=entry.file.name;
    resultList.appendChild(div);
  });
  var has=files.length>0;
  convertBtn.classList.toggle('hidden',!has);
  clearBtn.classList.toggle('hidden',!has);
}
function addFiles(list){
  convError.textContent='';
  var incoming=Array.prototype.slice.call(list||[]);
  if(files.length+incoming.length>20){convError.textContent='Up to 20 images at a time.';incoming=incoming.slice(0,Math.max(0,20-files.length));}
  incoming.forEach(function(f){
    if(!/^image\//.test(f.type||'')&&!/\.(jpe?g|png|webp|gif|bmp|avif)$/i.test(f.name))return;
    files.push({file:f});
  });
  render();
}
if(dropzone){
  dropzone.addEventListener('click',function(){fileInput.click();});
  dropzone.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();fileInput.click();}});
  ['dragover','dragenter'].forEach(function(ev){dropzone.addEventListener(ev,function(e){e.preventDefault();dropzone.classList.add('over');});});
  ['dragleave','drop'].forEach(function(ev){dropzone.addEventListener(ev,function(e){e.preventDefault();dropzone.classList.remove('over');});});
  dropzone.addEventListener('drop',function(e){addFiles(e.dataTransfer?e.dataTransfer.files:[]);});
}
var btnPick=document.getElementById('btnPick');if(btnPick)btnPick.addEventListener('click',function(){fileInput.click();});
fileInput.addEventListener('change',function(){addFiles(fileInput.files);fileInput.value='';});
if(clearBtn)clearBtn.addEventListener('click',function(){if(running)return;files=[];results={};render();convError.textContent='';});
if(convertBtn)convertBtn.addEventListener('click',async function(){
  if(running||!files.length)return;
  if(SPIN==='rotate'&&quarter===0&&tilt===0){convError.textContent='Pick a turn or a tilt first, then apply.';return;}
  if(SPIN==='flip'&&!flipH&&!flipV){convError.textContent='Pick a flip direction first, then apply.';return;}
  running=true;convertBtn.disabled=true;convError.textContent='';
  convProgress.classList.remove('hidden');
  var done=0;
  try{await meterOnce();}catch(e){convError.textContent='Could not start. Please try again.';convProgress.classList.add('hidden');running=false;convertBtn.disabled=false;return;}
  for(var i=0;i<files.length;i++){
    results[i]={working:true};render();
    try{
      var img=await loadImg(files[i].file);
      var mime=formatSel.value||srcMime(files[i].file);
      var out=await transform(img,mime);
      if(!out.blob)throw new Error('encode');
      var tag=SPIN==='rotate'?'rotated':'flipped';
      results[i]={blob:out.blob,url:URL.createObjectURL(out.blob),name:baseName(files[i].file.name)+'-'+tag+mimeExt(mime),w:out.w,h:out.h};
    }catch(e){results[i]={error:'That file could not be processed in this browser.'};}
    done++;
    barFill.style.width=Math.round(done/files.length*100)+'%';
    progText.textContent='Done '+done+' of '+files.length+'...';
    render();
  }
  progText.textContent='All done.';
  running=false;convertBtn.disabled=false;
});
})();
</script><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
