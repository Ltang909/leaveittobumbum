<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject);
// Shared engine for the SVG converter preset pages (SVG to PNG, SVG to JPG,
// SVG to WebP). $bbSvgMode is the output key. SVGs are rasterized on canvas
// at an explicit width, since an SVG on its own has no fixed pixel size.
$bbSvgModes = [
  'png' => ['name' => 'SVG to PNG', 'mime' => 'image/png', 'ext' => 'png',
    'title' => 'SVG to PNG Converter | Turn Vector Files into PNG in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert SVG to PNG in your browser at any width, with transparency kept. Logos and icons come out crisp at exactly the size you pick. Files never leave your device. Free, no account needed.',
    'lede' => 'Your SVG, as a crisp PNG at the size you pick. Converted right in your browser.'],
  'jpg' => ['name' => 'SVG to JPG', 'mime' => 'image/jpeg', 'ext' => 'jpg',
    'title' => 'SVG to JPG Converter | Turn Vector Files into JPG in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert SVG to JPG in your browser at any width, on a clean white background. Handy for previews, documents, and anywhere SVG is not welcome. Files never leave your device. Free.',
    'lede' => 'Your SVG, as a JPG on white at the size you pick. Converted right in your browser.'],
  'webp' => ['name' => 'SVG to WebP', 'mime' => 'image/webp', 'ext' => 'webp',
    'title' => 'SVG to WebP Converter | Turn Vector Files into WebP in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert SVG to WebP in your browser at any width, with transparency kept and a small file at the end. Files never leave your device. Free, no account needed.',
    'lede' => 'Your SVG, as a light WebP at the size you pick. Converted right in your browser.'],
  'avif' => ['name' => 'SVG to AVIF', 'mime' => 'image/avif', 'ext' => 'avif',
    'title' => 'SVG to AVIF Converter | Turn Vector Files into AVIF in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert SVG to AVIF in your browser at any width, with transparency kept and the smallest file of the family. Files never leave your device. Free, no account needed.',
    'lede' => 'Your SVG, as a tiny AVIF at the size you pick. Converted right in your browser.'],
];

$bbSvgMode = isset($bbSvgMode) && isset($bbSvgModes[$bbSvgMode]) ? $bbSvgMode : 'png';
$bbM = $bbSvgModes[$bbSvgMode];
$bbSlug = 'svg-to-' . $bbSvgMode;
$bbUrl = 'https://leaveittobumbum.com/tools/' . $bbSlug . '/';
$bbFaqAll = [
  ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
  ['Do my files upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
  ['Why do I pick a width?', 'An SVG is a set of drawing instructions with no fixed pixel size, so the converter asks how wide the picture should be. The height follows the artwork\'s own proportions.', 'Why do I pick a width? An SVG is a set of drawing instructions with no fixed pixel size, so the converter asks how wide the picture should be. The height follows the artwork\'s own proportions.'],
  ['Does transparency survive?', $bbSvgMode === 'jpg' ? 'JPG has no transparency, so see-through areas land on white. When transparency matters, SVG to PNG and SVG to WebP both keep it.' : 'Yes. See-through areas stay see-through in the ' . strtoupper($bbSvgMode) . ', which is what logos and icons usually need.', 'Does transparency survive? ' . ($bbSvgMode === 'jpg' ? 'JPG has no transparency, so see-through areas land on white. When transparency matters, <a href="/tools/svg-to-png/">SVG to PNG</a> and <a href="/tools/svg-to-webp/">SVG to WebP</a> both keep it.' : 'Yes. See-through areas stay see-through in the ' . strtoupper($bbSvgMode) . ', which is what logos and icons usually need.')],
  ['Can I convert a batch?', 'Yes, up to 20 SVGs at a time, all at the same width.', 'Yes, up to 20 SVGs at a time, all at the same width.'],
];
$bbFaqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($bbFaqAll as $bbQa) { $bbFaqLd['mainEntity'][] = ['@type' => 'Question', 'name' => $bbQa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $bbQa[1]]]; }
$bbHowSteps = [['@type' => 'HowToStep', 'position' => 1, 'name' => 'Drop an SVG file into the converter.'], ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Pick the output width; the height follows the artwork.'], ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Convert and download the ' . strtoupper($bbSvgMode) . '. Your file never left your device.']];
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
.controls{display:grid;gap:12px;margin-top:14px}
@media(min-width:760px){.controls{grid-template-columns:1fr 1fr}}
.controls label{font-weight:700;font-size:14px;display:block}
.controls select,.controls input[type=number]{width:100%;padding:10px;border:1px solid #ddd1b8;border-radius:10px;font:inherit;background:#fff;margin-top:4px}
.time-hint{font-size:13px;opacity:.7;margin-top:4px}
.progress-wrap{margin-top:14px}
.progress-bar{height:10px;border-radius:999px;background:#f0e8d4;overflow:hidden}
#barFill{height:100%;width:0%;border-radius:999px;background:#2f2a22;transition:width .2s}
#progText{font-size:13px;font-weight:700;margin:8px 0 0;opacity:.75}
.error{color:#b3261e;font-weight:700}
.hidden{display:none!important}
.conv-item{display:flex;gap:12px;align-items:center;border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08);border-radius:12px;background:#fff;padding:10px 12px;margin-top:10px;flex-wrap:wrap}
.conv-item img{width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid #e7dcc3;background:repeating-conic-gradient(#f3eddc 0% 25%, #fffdf6 0% 50%) 0 0/16px 16px}
.conv-item .thumb{display:inline-block;line-height:0;border-radius:8px;cursor:zoom-in}
.conv-item .meta{font-size:13px;opacity:.75}
.conv-item .grow{flex:1;min-width:160px}
.conv-item .dl{border:1px solid #ddd1b8;background:#fff;border-radius:999px;padding:8px 16px;font-weight:700;font-size:13px;cursor:pointer;text-decoration:none;color:inherit;display:inline-block}
.shell .button{box-shadow:0 2px 0 #2f2a22;font-weight:700}
.shell .button:active{box-shadow:none;transform:translateY(2px)}
.shell .button.secondary{box-shadow:none;border:1px solid #ddd1b8}
section.panel{border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08)}
details{border-top:1px solid var(--line);padding:10px 0}details:last-child{border-bottom:1px solid var(--line)}summary{font-weight:800;cursor:pointer;list-style:none}summary::-webkit-details-marker{display:none}summary::before{content:"+ ";color:var(--accent,#b3541e)}details[open] summary::before{content:"- "}
</style></head><body><?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?><main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>$bbM['name']]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?><p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/image-converter.png" alt="<?= htmlspecialchars($bbM['name']) ?>"><div><h1><?= htmlspecialchars($bbM['name']) ?> Converter</h1><p class="lede bb-desc"><?= htmlspecialchars($bbM['lede']) ?></p></div></div>
<?php if (!$user && !$isGuest): ?><section class="panel"><h2>Sign in to convert SVGs</h2><a class="button" href="/account/?next=<?= urlencode('/tools/' . $bbSlug . '/') ?>">Sign in or create an account</a></section>
<?php else: ?>
<section class="panel" id="uploadPanel">
<h2>Pick an SVG</h2>
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Choose SVG files">
<p style="font-size:40px;margin:0">✒️</p>
<p><b>Drop SVG files here</b>, or pick them below. Several at once works.</p>
<p class="meta" style="font-size:13px;opacity:.75">Only .svg files here. Each one comes out as a <?= strtoupper($bbSvgMode) ?> at the width you pick.</p>
</div>
<input type="file" id="fileInput" accept=".svg,image/svg+xml" multiple class="hidden">
<div class="btnrow"><button type="button" class="button secondary" id="btnPick">Choose SVGs</button></div>
<div class="controls">
<div><label>Output width<select id="widthSel"><option value="512">512 px</option><option value="1024" selected>1024 px</option><option value="2048">2048 px</option><option value="4096">4096 px</option><option value="custom">Custom width</option></select></label></div>
<div id="customWrap" class="hidden"><label>Custom width (px)<input type="number" id="customW" min="16" max="8192" value="1024"></label><p class="time-hint">The height follows the artwork's proportions.</p></div>
</div>
<div class="btnrow"><button type="button" class="button hidden" id="convertBtn">Convert to <?= strtoupper($bbSvgMode) ?></button><button type="button" class="button secondary hidden" id="clearBtn">Clear</button></div>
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
<h3>How it works here</h3>
<p>Your SVG is drawn in your browser at the width you pick and handed back as a <?= strtoupper($bbSvgMode) ?>. Because the source is vector, the output stays crisp at any size: a 4096-pixel export of a logo is as sharp as the 512. Nothing uploads while any of that happens.</p>
<h3>Sibling formats</h3>
<p>The same artwork in the other raster formats: <a href="/tools/svg-to-png/">SVG to PNG</a>, <a href="/tools/svg-to-jpg/">SVG to JPG</a>, and <a href="/tools/svg-to-webp/">SVG to WebP</a>. Raster pictures going other directions live in the <a href="/tools/image-converter/">Image Converter</a>, and heavy results shrink in the <a href="/tools/image-compressor/">Image Compressor</a>.</p>
</section>
<?php $bbTool = $bbSlug; require dirname(__DIR__, 2) . '/includes/next-tasks.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/includes/site-footer.php'; ?>
<script>
(function(){
"use strict";
var OUT=<?php echo json_encode(['mime' => $bbM['mime'], 'ext' => $bbM['ext']]); ?>;
var METER_ENDPOINT='/api/tools/image-converter.php';
var files=[], results={}, running=false;
var dropzone=document.getElementById('dropzone'), fileInput=document.getElementById('fileInput');
var convertBtn=document.getElementById('convertBtn'), clearBtn=document.getElementById('clearBtn');
var convProgress=document.getElementById('convProgress'), barFill=document.getElementById('barFill'), progText=document.getElementById('progText'), convError=document.getElementById('convError'), resultList=document.getElementById('resultList');
var widthSel=document.getElementById('widthSel'), customWrap=document.getElementById('customWrap'), customW=document.getElementById('customW');
function fmtBytes(n){if(n<1024)return n+' B';if(n<1024*1024)return (n/1024).toFixed(1)+' KB';return (n/(1024*1024)).toFixed(2)+' MB';}
function baseName(name){return name.replace(/\.[^.]+$/,'');}
function newKey(){if(window.crypto&&crypto.randomUUID)return crypto.randomUUID();return 'k-'+Date.now()+'-'+Math.random().toString(36).slice(2);}
function meterOnce(){
  if(!window.fetch)return Promise.resolve();
  return fetch(METER_ENDPOINT,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'convert',idempotency_key:newKey()})}).then(function(r){
    return r.json().catch(function(){return {};}).then(function(j){if(r.status===401){location.href='/account/?next='+encodeURIComponent(location.pathname);throw new Error('signin');}if(r.status===402||r.status===403||!j.ok){throw new Error(j.error||'limit');}});
  });
}
if(widthSel)widthSel.addEventListener('change',function(){customWrap.classList.toggle('hidden',widthSel.value!=='custom');});
function wantedWidth(){if(widthSel.value==='custom'){var v=parseInt(customW.value,10);return v>=16&&v<=8192?v:1024;}return parseInt(widthSel.value,10);}
function parseDims(text){
  var w=0,h=0;
  var m=text.match(/<svg[^>]*\bwidth=["']?([\d.]+)/i); if(m)w=parseFloat(m[1]);
  m=text.match(/<svg[^>]*\bheight=["']?([\d.]+)/i); if(m)h=parseFloat(m[1]);
  if(!w||!h){var vb=text.match(/viewBox=["']\s*([\d.-]+)[ ,]+([\d.-]+)[ ,]+([\d.]+)[ ,]+([\d.]+)/i);if(vb){w=parseFloat(vb[3]);h=parseFloat(vb[4]);}}
  return {w:w,h:h};
}
function rasterize(file,targetW){
  return file.text().then(function(text){
    var dims=parseDims(text);
    var url=URL.createObjectURL(new Blob([text],{type:'image/svg+xml;charset=utf-8'}));
    return new Promise(function(res,rej){
      var img=new Image();
      img.onload=function(){
        var iw=img.naturalWidth||dims.w||1024, ih=img.naturalHeight||dims.h||0;
        if(!ih&&dims.w&&dims.h)ih=Math.round(targetW*dims.h/dims.w);
        if(!ih)ih=targetW;
        var th=Math.max(1,Math.round(targetW*ih/iw));
        var c=document.createElement('canvas');c.width=targetW;c.height=th;
        var ctx=c.getContext('2d');
        if(OUT.mime==='image/jpeg'){ctx.fillStyle='#ffffff';ctx.fillRect(0,0,c.width,c.height);}
        ctx.drawImage(img,0,0,targetW,th);
        URL.revokeObjectURL(url);
        c.toBlob(function(b){if(b)res({blob:b,w:targetW,h:th});else rej(new Error('encode'));},OUT.mime,0.92);
      };
      img.onerror=function(){URL.revokeObjectURL(url);rej(new Error('load'));};
      img.src=url;
    });
  });
}
function render(){
  resultList.innerHTML='';
  files.forEach(function(entry,i){
    var div=document.createElement('div');div.className='conv-item';
    var url=URL.createObjectURL(entry.file);
    var r=results[i];
    var meta=fmtBytes(entry.file.size)+' &middot; SVG';
    var right='';
    if(r&&r.error){right='<span class="meta" style="color:#b3261e;font-weight:700">'+r.error+'</span>';}
    else if(r&&r.blob){right='<span class="meta">'+fmtBytes(r.blob.size)+'</span> <a class="dl" download="'+r.name+'" href="'+r.url+'">Download</a>';meta+=' &middot; '+r.w+' &times; '+r.h+' px';}
    else if(r&&r.working){right='<span class="meta">Converting...</span>';}
    else {right='<span class="meta">Waiting to convert</span>';}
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
  if(files.length+incoming.length>20){convError.textContent='Up to 20 SVGs at a time.';incoming=incoming.slice(0,Math.max(0,20-files.length));}
  incoming.forEach(function(f){
    if(!/\.svg$/i.test(f.name)&&f.type!=='image/svg+xml')return;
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
  running=true;convertBtn.disabled=true;convError.textContent='';
  convProgress.classList.remove('hidden');
  var done=0, tw=wantedWidth();
  try{await meterOnce();}catch(e){convError.textContent='Could not start. Please try again.';convProgress.classList.add('hidden');running=false;convertBtn.disabled=false;return;}
  for(var i=0;i<files.length;i++){
    results[i]={working:true};render();
    try{
      var out=await rasterize(files[i].file,tw);
      results[i]={blob:out.blob,url:URL.createObjectURL(out.blob),name:baseName(files[i].file.name)+'.'+OUT.ext,w:out.w,h:out.h};
    }catch(e){results[i]={error:'That SVG could not be drawn in this browser. SVGs that pull in outside images or fonts can fail; a self-contained file works.'};}
    done++;
    barFill.style.width=Math.round(done/files.length*100)+'%';
    progText.textContent='Converted '+done+' of '+files.length+'...';
    render();
  }
  progText.textContent='All done.';
  running=false;convertBtn.disabled=false;
});
})();
</script><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
