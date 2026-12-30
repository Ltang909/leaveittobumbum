<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject);
// Shared engine for the ICO maker preset pages (PNG to ICO, JPG to ICO).
// $bbIcoMode is the source format key. The browser draws the source at the
// standard icon sizes, encodes each size as PNG, and packs the PNGs into a
// single ICO file, which is the layout Windows and favicons expect.
$bbIcoModes = [
  'png' => ['name' => 'PNG to ICO', 'srcName' => 'PNG', 'accept' => '.png,image/png',
    'title' => 'PNG to ICO Converter | Make Windows Icons and Favicons in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert PNG to ICO in your browser. One ICO file with every standard icon size inside, ready for Windows shortcuts and website favicons. Files never leave your device. Free.',
    'lede' => 'Your PNG, packed into a proper ICO with every standard size inside. Built right in your browser.'],
  'jpg' => ['name' => 'JPG to ICO', 'srcName' => 'JPG', 'accept' => '.jpg,.jpeg,image/jpeg',
    'title' => 'JPG to ICO Converter | Make Windows Icons and Favicons in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert JPG to ICO in your browser. One ICO file with every standard icon size inside, ready for Windows shortcuts and website favicons. Files never leave your device. Free.',
    'lede' => 'Your JPG, packed into a proper ICO with every standard size inside. Built right in your browser.'],
];
$bbIcoMode = isset($bbIcoMode) && isset($bbIcoModes[$bbIcoMode]) ? $bbIcoMode : 'png';
$bbM = $bbIcoModes[$bbIcoMode];
$bbSlug = $bbIcoMode . '-to-ico';
$bbUrl = 'https://leaveittobumbum.com/tools/' . $bbSlug . '/';
$bbFaqAll = [
  ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
  ['Do my files upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
  ['What is an ICO file?', 'ICO is the Windows icon format: the little pictures on shortcuts, apps, and browser tabs (favicons). One ICO holds the same icon at several sizes, and Windows picks the size it needs.', 'What is an ICO file? ICO is the Windows icon format: the little pictures on shortcuts, apps, and browser tabs (favicons). One ICO holds the same icon at several sizes, and Windows picks the size it needs.'],
  ['Which sizes go inside?', 'Every standard size your picture can fill: 16, 24, 32, 48, 64, 128, and 256 pixels. A small source tops out at the sizes it can honestly fill, and the small sizes every icon needs are always included.', 'Which sizes go inside? Every standard size your picture can fill: 16, 24, 32, 48, 64, 128, and 256 pixels. A small source tops out at the sizes it can honestly fill, and the small sizes every icon needs are always included.'],
  ['My picture is not square. What happens?', 'It is centered on a transparent square, so nothing gets cropped or stretched. A wide logo keeps its shape with clear space above and below.', 'My picture is not square. What happens? It is centered on a transparent square, so nothing gets cropped or stretched. A wide logo keeps its shape with clear space above and below.'],
  ['Does transparency survive?', $bbIcoMode === 'jpg' ? 'JPG has no transparency to begin with, and the padding around a non-square picture stays clear. For an icon with real see-through areas, start from a PNG.' : 'Yes. See-through areas stay see-through at every size, which is what icons usually need.', 'Does transparency survive? ' . ($bbIcoMode === 'jpg' ? 'JPG has no transparency to begin with, and the padding around a non-square picture stays clear. For an icon with real see-through areas, start from a <a href="/tools/png-to-ico/">PNG</a>.' : 'Yes. See-through areas stay see-through at every size, which is what icons usually need.')],
  ['Can I convert a batch?', 'Yes, up to 20 images at a time, one ICO per image.', 'Yes, up to 20 images at a time, one ICO per image.'],
];
$bbFaqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($bbFaqAll as $bbQa) { $bbFaqLd['mainEntity'][] = ['@type' => 'Question', 'name' => $bbQa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $bbQa[1]]]; }
$bbHowSteps = [['@type' => 'HowToStep', 'position' => 1, 'name' => 'Drop a ' . $bbM['srcName'] . ' file into the converter.'], ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Convert. The icon is drawn at every standard size and packed into one ICO.'], ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Download the ICO. Your file never left your device.']];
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
<?php if (!$user && !$isGuest): ?><section class="panel"><h2>Sign in to make icons</h2><a class="button" href="/account/?next=<?= urlencode('/tools/' . $bbSlug . '/') ?>">Sign in or create an account</a></section>
<?php else: ?>
<section class="panel" id="uploadPanel">
<h2>Pick a <?= $bbM['srcName'] ?></h2>
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Choose <?= $bbM['srcName'] ?> files">
<p style="font-size:40px;margin:0">🔖</p>
<p><b>Drop <?= $bbM['srcName'] ?> files here</b>, or pick them below. Several at once works.</p>
<p class="meta" style="font-size:13px;opacity:.75">Only .<?= strtolower($bbM['srcName']) ?> files here. Each one comes out as an ICO with the standard sizes inside.</p>
</div>
<input type="file" id="fileInput" accept="<?= htmlspecialchars($bbM['accept']) ?>" multiple class="hidden">
<div class="btnrow"><button type="button" class="button secondary" id="btnPick">Choose <?= $bbM['srcName'] ?>s</button></div>
<div class="btnrow"><button type="button" class="button hidden" id="convertBtn">Convert to ICO</button><button type="button" class="button secondary hidden" id="clearBtn">Clear</button></div>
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
<p>Your picture is drawn in your browser at each standard icon size, each size is saved as a PNG, and the set is packed into a single ICO file. That multi-size layout is what Windows and favicons expect: the system picks the size it needs and the icon stays crisp from a tiny tab to a big desktop shortcut. Nothing uploads while any of that happens.</p>
<h3>Getting a good icon</h3>
<p>Start from the biggest, cleanest version of the artwork you have; a 1024-pixel square is ideal, and simple shapes read best at 16 pixels. Busy detail vanishes at favicon size, so bold and plain wins. The reverse trip, pulling the picture back out of an icon, lives at <a href="/tools/ico-to-png/">ICO to PNG</a>.</p>
<h3>Sibling formats</h3>
<p>The other way into an icon is <a href="/tools/jpg-to-ico/">JPG to ICO</a><?php if ($bbIcoMode === 'jpg'): ?> and <a href="/tools/png-to-ico/">PNG to ICO</a><?php endif; ?>. Everyday picture conversions live in the <a href="/tools/image-converter/">Image Converter</a>, and heavy results shrink in the <a href="/tools/image-compressor/">Image Compressor</a>.</p>
</section>
<?php $bbTool = $bbSlug; require dirname(__DIR__, 2) . '/includes/next-tasks.php'; ?>
</main>
<?php require dirname(__DIR__, 2) . '/includes/site-footer.php'; ?>
<script>
(function(){
"use strict";
var SRC_EXT='<?= strtolower($bbM['srcName']) ?>';
var METER_ENDPOINT='/api/tools/image-converter.php';
var files=[], results={}, running=false;
var dropzone=document.getElementById('dropzone'), fileInput=document.getElementById('fileInput');
var convertBtn=document.getElementById('convertBtn'), clearBtn=document.getElementById('clearBtn');
var convProgress=document.getElementById('convProgress'), barFill=document.getElementById('barFill'), progText=document.getElementById('progText'), convError=document.getElementById('convError'), resultList=document.getElementById('resultList');
function fmtBytes(n){if(n<1024)return n+' B';if(n<1024*1024)return (n/1024).toFixed(1)+' KB';return (n/(1024*1024)).toFixed(2)+' MB';}
function baseName(name){return name.replace(/\.[^.]+$/,'');}
function newKey(){if(window.crypto&&crypto.randomUUID)return crypto.randomUUID();return 'k-'+Date.now()+'-'+Math.random().toString(36).slice(2);}
function meterOnce(){
  if(!window.fetch)return Promise.resolve();
  return fetch(METER_ENDPOINT,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'convert',idempotency_key:newKey()})}).then(function(r){
    return r.json().catch(function(){return {};}).then(function(j){if(r.status===401){location.href='/account/?next='+encodeURIComponent(location.pathname);throw new Error('signin');}if(r.status===402||r.status===403||!j.ok){throw new Error(j.error||'limit');}});
  });
}
function loadImage(file){
  return new Promise(function(res,rej){
    var url=URL.createObjectURL(file);
    var img=new Image();
    img.onload=function(){res({img:img,url:url});};
    img.onerror=function(){URL.revokeObjectURL(url);rej(new Error('load'));};
    img.src=url;
  });
}
function canvasPng(img,size){
  var c=document.createElement('canvas');c.width=size;c.height=size;
  var ctx=c.getContext('2d');
  var scale=Math.min(size/img.naturalWidth,size/img.naturalHeight);
  var w=Math.max(1,Math.round(img.naturalWidth*scale)), h=Math.max(1,Math.round(img.naturalHeight*scale));
  ctx.drawImage(img,Math.round((size-w)/2),Math.round((size-h)/2),w,h);
  return new Promise(function(res,rej){c.toBlob(function(b){if(b)b.arrayBuffer().then(res,rej);else rej(new Error('encode'));},'image/png');});
}
async function makeIco(file){
  var loaded=await loadImage(file);
  try{
    var maxDim=Math.max(loaded.img.naturalWidth,loaded.img.naturalHeight);
    var all=[16,24,32,48,64,128,256];
    var sizes=all.filter(function(s){return s<=48||s<=maxDim;});
    var bufs=[];
    for(var i=0;i<sizes.length;i++){bufs.push(await canvasPng(loaded.img,sizes[i]));}
    var header=6+sizes.length*16, offset=header, total=header;
    bufs.forEach(function(b){total+=b.byteLength;});
    var out=new ArrayBuffer(total), dv=new DataView(out), u8=new Uint8Array(out);
    dv.setUint16(0,0,true); dv.setUint16(2,1,true); dv.setUint16(4,sizes.length,true);
    bufs.forEach(function(b,i){
      var e=6+i*16, s=sizes[i];
      dv.setUint8(e,s>=256?0:s); dv.setUint8(e+1,s>=256?0:s);
      dv.setUint8(e+2,0); dv.setUint8(e+3,0);
      dv.setUint16(e+4,1,true); dv.setUint16(e+6,32,true);
      dv.setUint32(e+8,b.byteLength,true); dv.setUint32(e+12,offset,true);
      u8.set(new Uint8Array(b),offset); offset+=b.byteLength;
    });
    return {blob:new Blob([out],{type:'image/x-icon'}),sizes:sizes};
  }finally{URL.revokeObjectURL(loaded.url);}
}
function render(){
  resultList.innerHTML='';
  files.forEach(function(entry,i){
    var div=document.createElement('div');div.className='conv-item';
    var url=URL.createObjectURL(entry.file);
    var r=results[i];
    var meta=fmtBytes(entry.file.size)+' &middot; '+SRC_EXT.toUpperCase();
    var right='';
    if(r&&r.error){right='<span class="meta" style="color:#b3261e;font-weight:700">'+r.error+'</span>';}
    else if(r&&r.blob){right='<span class="meta">'+fmtBytes(r.blob.size)+'</span> <a class="dl" download="'+r.name+'" href="'+r.url+'">Download</a>';meta+=' &middot; sizes '+r.sizes.join(', ');}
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
  if(files.length+incoming.length>20){convError.textContent='Up to 20 images at a time.';incoming=incoming.slice(0,Math.max(0,20-files.length));}
  var re=new RegExp('\\.('+SRC_EXT+'|'+(SRC_EXT==='jpg'?'jpeg':SRC_EXT)+')$','i');
  incoming.forEach(function(f){
    if(!re.test(f.name)&&f.type.indexOf('image/')!==0)return;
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
  var done=0;
  try{await meterOnce();}catch(e){convError.textContent='Could not start. Please try again.';convProgress.classList.add('hidden');running=false;convertBtn.disabled=false;return;}
  for(var i=0;i<files.length;i++){
    results[i]={working:true};render();
    try{
      var out=await makeIco(files[i].file);
      results[i]={blob:out.blob,url:URL.createObjectURL(out.blob),name:baseName(files[i].file.name)+'.ico',sizes:out.sizes};
    }catch(e){results[i]={error:'That image could not be read in this browser.'};}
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
