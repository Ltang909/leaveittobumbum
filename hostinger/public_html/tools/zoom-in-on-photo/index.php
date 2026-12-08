<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="format-detection" content="telephone=no,date=no,address=no,email=no"><title>Zoom In On Photo | Zoom Into a Photo in Your Browser | Leave It to Bum Bum</title>
<meta name="description" content="Free photo zoom viewer that runs in your browser. Paste or drop a photo, scroll to zoom in right where your cursor sits, drag to look around, go full screen. Your photo never leaves your device.">
<meta property="og:title" content="Zoom In On Photo | Zoom Into a Photo in Your Browser | Leave It to Bum Bum">
<meta property="og:description" content="Free photo zoom viewer that runs in your browser. Paste or drop a photo, scroll to zoom in right where your cursor sits, drag to look around, go full screen. Your photo never leaves your device.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://leaveittobumbum.com/tools/zoom-in-on-photo/">
<meta property="og:image" content="https://leaveittobumbum.com/bum/og/zoom-in-on-photo.jpg">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Zoom In On Photo | Zoom Into a Photo in Your Browser | Leave It to Bum Bum">
<meta name="twitter:description" content="Free photo zoom viewer that runs in your browser. Paste or drop a photo, scroll to zoom in right where your cursor sits, drag to look around, go full screen. Your photo never leaves your device.">
<meta name="twitter:image" content="https://leaveittobumbum.com/bum/og/zoom-in-on-photo.jpg">
<link rel="canonical" href="https://leaveittobumbum.com/tools/zoom-in-on-photo/">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Zoom In On Photo",
  "applicationCategory": "BusinessApplication",
  "operatingSystem": "Web",
  "offers": { "@type": "Offer", "price": "0", "priceCurrency": "USD" },
  "description": "Free photo zoom viewer that runs in your browser. Paste or drop a photo, scroll to zoom in right where your cursor sits, drag to look around, go full screen. Your photo never leaves your device.",
  "url": "https://leaveittobumbum.com/tools/zoom-in-on-photo/"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    { "@type": "Question", "name": "Do I need an account?", "acceptedAnswer": { "@type": "Answer", "text": "No. This viewer is free and needs no sign-up. Paste a photo in and start zooming." } },
    { "@type": "Question", "name": "Do my photos upload anywhere?", "acceptedAnswer": { "@type": "Answer", "text": "No. Viewing happens right in your browser, on your device. Your photo is never sent to Bum Bum or anyone else." } },
    { "@type": "Question", "name": "How do I zoom in on one spot?", "acceptedAnswer": { "@type": "Answer", "text": "Put your cursor over the spot and scroll. The zoom centres on your cursor, so the detail you pointed at stays under your mouse. Drag to move around, and double-click to jump between the full photo and full size." } },
    { "@type": "Question", "name": "Can I view the photo full screen?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. The Full screen button fills your monitor with the photo. Scroll zoom and dragging work the same in full screen, and Esc brings you back." } },
    { "@type": "Question", "name": "Can I keep the part I zoomed into?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Copy view puts the part of the photo on screen onto your clipboard as a PNG, and Download view saves it as a file, at the photo's full resolution." } },
    { "@type": "Question", "name": "Which photo formats work?", "acceptedAnswer": { "@type": "Answer", "text": "Anything your browser can open, including JPG, PNG, WebP, and GIF. iPhone HEIC photos need the HEIC to JPG converter first, since browsers cannot open HEIC on their own." } }
  ]
}
</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"Zoom In On Photo | Leave It to Bum Bum","speakable":{"@type":"SpeakableSpecification","cssSelector":["#faq summary","#faq details p"]}}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Toolbox","item":"https://leaveittobumbum.com/tools/"},{"@type":"ListItem","position":2,"name":"Zoom In On Photo","item":"https://leaveittobumbum.com/tools/zoom-in-on-photo/"}]}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"HowTo","name":"How to use Zoom In On Photo","description":"Zoom into a photo in your browser, right where your cursor sits.","step":[{"@type":"HowToStep","position":1,"name":"Paste a photo with Ctrl+V or Cmd+V, or drop one onto the page."},{"@type":"HowToStep","position":2,"name":"Put your cursor over the detail and scroll to zoom in on it."},{"@type":"HowToStep","position":3,"name":"Drag to look around. Double-click to jump between the full photo and full size."},{"@type":"HowToStep","position":4,"name":"Go full screen for a closer look, or copy and download the view to keep it."}]}</script><link rel="stylesheet" href="/app.css?v=11"><link rel="icon" href="/bum/favicon-cat.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600..900&family=Nunito+Sans:wght@400;700;800;900&display=swap" rel="stylesheet"><?php require dirname(__DIR__, 2) . '/includes/analytics.php'; ?><style>
h1{font-family:Fraunces,Georgia,serif;font-weight:650;line-height:.98;letter-spacing:-.045em;margin:0 0 20px;font-size:clamp(2rem,5.2vw,4.5rem);max-width:none}.lede{max-width:none}
.dropzone{border:2px dashed #d9cdae;border-radius:14px;background:#fffdf8;padding:28px 20px;text-align:center;cursor:pointer;transition:border-color .15s;min-height:320px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.dropzone:hover,.dropzone.over{border-color:#b3a37e;background:#fff}
.dropzone p{margin:6px 0}
.btnrow{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;align-items:center}
.mini-btn{border:1px solid #ddd1b8;background:#fff;border-radius:999px;padding:6px 12px;font-weight:700;font-size:13px;cursor:pointer;color:inherit;font-family:inherit}
.mini-btn:disabled{opacity:.45;cursor:default}
.shell .button{box-shadow:0 2px 0 #2f2a22;font-weight:700}
.shell .button:active{box-shadow:none;transform:translateY(2px)}
.shell .button.secondary{box-shadow:none;border:1px solid #ddd1b8}
section.panel{border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08)}
.error{color:#b3261e;font-weight:700}
.hidden{display:none!important}
.viewer-wrap{display:flex;flex-direction:column;gap:10px}
.viewer-bar{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.zoom-read{font-weight:800;font-size:13px;min-width:52px;text-align:center}
.zoom-ctl{display:flex;align-items:center;gap:4px}
.zoom-step{width:30px;height:30px;padding:0;font-size:16px;line-height:1;display:flex;align-items:center;justify-content:center}
.zoom-input-wrap{display:flex;align-items:center;gap:2px;border:1px solid #ddd1b8;background:#fff;border-radius:999px;padding:4px 10px}
.zoom-input{width:52px;border:none;background:transparent;font:inherit;font-weight:800;font-size:13px;text-align:right;color:inherit;outline:none;padding:0;-moz-appearance:textfield;appearance:textfield}
.zoom-input::-webkit-outer-spin-button,.zoom-input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}
.zoom-pct{font-weight:800;font-size:13px}
.viewer-note{font-size:13px;opacity:.7;margin:0}
.stage{position:relative;overflow:hidden;border-radius:12px;background:#211d18;height:min(64vh,640px);touch-action:none;user-select:none;-webkit-user-select:none;cursor:grab}
.stage.dragging{cursor:grabbing}
.stage img{position:absolute;left:0;top:0;transform-origin:0 0;pointer-events:none;max-width:none}
.viewer-wrap:fullscreen{background:#14120f;padding:14px;border-radius:0}
.viewer-wrap:fullscreen .stage{flex:1;height:auto}
.viewer-wrap:fullscreen .viewer-note{color:#cfc6ae}
details{border-top:1px solid var(--line);padding:10px 0}details:last-child{border-bottom:1px solid var(--line)}summary{font-weight:800;cursor:pointer;list-style:none}summary::-webkit-details-marker{display:none}summary::before{content:"+ ";color:var(--accent,#b3541e)}details[open] summary::before{content:"- "}
@media (max-width:860px){main.shell{display:flex;flex-direction:column}main.shell>p.lede.bb-desc{order:40}main.shell>section#faq{order:50}main.shell>section[aria-label="More tiny tools"]{order:60}main.shell>section[aria-label="Guide"]{order:70}}
</style></head><body><?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?><main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>"Zoom In On Photo"]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?><p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/zoom-in-on-photo.png" alt="Zoom In On Photo"><div><h1>Zoom In On Photo</h1><p class="lede bb-desc">Paste a photo, scroll to zoom in where your cursor sits, and drag to look around. Just like on a PC.</p></div></div>
<section class="panel" id="viewerPanel">
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Choose a photo">
<p style="font-size:40px;margin:0">🔍</p>
<p><b>Paste a photo here</b> with Ctrl+V or Cmd+V, drop one in, or pick one below.</p>
<p class="meta" style="font-size:13px;opacity:.75">JPG, PNG, WebP, GIF and friends. Your photo stays on your device.</p>
</div>
<input type="file" id="fileInput" accept="image/*" class="hidden">
<div class="btnrow" id="pickRow"><button type="button" class="button secondary" id="btnPick">Choose a photo</button></div>
<p id="viewError" class="error"></p>
<div class="viewer-wrap hidden" id="viewerWrap">
<div class="viewer-bar">
<button type="button" class="mini-btn" id="btnFit">Fit</button>
<button type="button" class="mini-btn" id="btnActual">100%</button>
<span class="zoom-ctl">
<button type="button" class="mini-btn zoom-step" id="btnZoomOut" aria-label="Zoom out">−</button>
<span class="zoom-input-wrap"><input class="zoom-input" id="zoomInput" type="number" inputmode="numeric" min="1" max="4000" step="1" value="100" aria-label="Zoom percent"><span class="zoom-pct">%</span></span>
<button type="button" class="mini-btn zoom-step" id="btnZoomIn" aria-label="Zoom in">+</button>
</span>
<button type="button" class="mini-btn" id="btnFull">Full screen</button>
<button type="button" class="mini-btn" id="btnCopy">Copy view</button>
<button type="button" class="mini-btn" id="btnSave">Download view</button>
<button type="button" class="mini-btn" id="btnNew">New photo</button>
</div>
<div class="stage" id="stage"><img id="viewImg" alt="Your photo, ready to zoom"></div>
<p class="viewer-note" id="viewerNote">Scroll to zoom in where your cursor sits. Drag to look around. Double-click jumps between the full photo and full size. You can also type a percent up top, or use the + and − buttons.</p>
</div>
</section>
<section class="panel" id="faq" aria-label="Frequently asked questions">
<h2 style="margin-top:0">Questions, answered</h2>
<details>
<summary>Do I need an account?</summary>
<p>No. This viewer is free and needs no sign-up. Paste a photo in and start zooming.</p>
</details>
<details>
<summary>Do my photos upload anywhere?</summary>
<p>No. Viewing happens right in your browser, on your device. Your photo is never sent to Bum Bum or anyone else.</p>
</details>
<details>
<summary>How do I zoom in on one spot?</summary>
<p>Put your cursor over the spot and scroll. The zoom centres on your cursor, so the detail you pointed at stays under your mouse. Drag to move around, and double-click to jump between the full photo and full size.</p>
</details>
<details>
<summary>Can I view the photo full screen?</summary>
<p>Yes. The Full screen button fills your monitor with the photo. Scroll zoom and dragging work the same in full screen, and Esc brings you back.</p>
</details>
<details>
<summary>Can I keep the part I zoomed into?</summary>
<p>Yes. Copy view puts the part of the photo on screen onto your clipboard as a PNG, and Download view saves it as a file, at the photo's full resolution.</p>
</details>
<details>
<summary>Which photo formats work?</summary>
<p>Anything your browser can open, including JPG, PNG, WebP, and GIF. iPhone HEIC photos need the <a href="/tools/heic-to-jpg/">HEIC to JPG converter</a> first, since browsers cannot open HEIC on their own.</p>
</details>
</section>
<section class="panel" aria-label="Guide">
<h2 style="margin-top:0">Looking at photos up close, the short guide</h2>
<h3>Zoom the way you did on a PC</h3>
<p>Mac Preview zooms to the middle of the photo, so the corner you care about slides away and you go hunting for it. Here the zoom follows your cursor. Point at the label, the serial number, or the total on the receipt, scroll, and that exact spot grows under your mouse.</p>
<h3>Check the small stuff before you send</h3>
<p>Product photos, scans, and screenshots all hide their problems at full size: a blurry edge, a typo on a label, a price tag left in shot. A thirty second zoom pass catches them while they are still cheap to fix.</p>
<h3>Take the close-up with you</h3>
<p>When the detail is the whole point, Copy view and Download view save exactly what is on screen at full resolution. Paste it into an email or a listing and the other person sees the stitching, the signature, or the fine print, not a whole photo they have to squint at.</p>
</section>
<?php $bbTool = 'zoom-in-on-photo'; require dirname(__DIR__, 2) . '/includes/next-tasks.php'; ?>
</main>
<script>
bbTrack('tool_opened',{tool:'zoom-in-on-photo'});
const dropzone=document.querySelector('#dropzone'),fileInput=document.querySelector('#fileInput'),btnPick=document.querySelector('#btnPick'),pickRow=document.querySelector('#pickRow');
const viewError=document.querySelector('#viewError'),viewerWrap=document.querySelector('#viewerWrap'),stage=document.querySelector('#stage'),vimg=document.querySelector('#viewImg');
const zoomInput=document.querySelector('#zoomInput'),viewerNote=document.querySelector('#viewerNote');
const btnFit=document.querySelector('#btnFit'),btnActual=document.querySelector('#btnActual'),btnFull=document.querySelector('#btnFull'),btnCopy=document.querySelector('#btnCopy'),btnSave=document.querySelector('#btnSave'),btnNew=document.querySelector('#btnNew');
const btnZoomIn=document.querySelector('#btnZoomIn'),btnZoomOut=document.querySelector('#btnZoomOut');
let zoomEditing=false;
let NW=0,NH=0,S=1,TX=0,TY=0,imgUrl=null,imgName='photo';
const clamp=(v,a,b)=>Math.min(b,Math.max(a,v));
function fitScale(){return Math.min(stage.clientWidth/NW,stage.clientHeight/NH)}
function apply(){vimg.style.transform='translate('+TX+'px,'+TY+'px) scale('+S+')';if(!zoomEditing)zoomInput.value=Math.round(S*100)}
function clampPan(){
  const vw=stage.clientWidth,vh=stage.clientHeight,w=NW*S,h=NH*S,m=48;
  TX=w<=vw?(vw-w)/2:clamp(TX,vw-w-m,m);
  TY=h<=vh?(vh-h)/2:clamp(TY,vh-h-m,m);
}
function fit(){S=fitScale();TX=(stage.clientWidth-NW*S)/2;TY=(stage.clientHeight-NH*S)/2;apply()}
function zoomAt(cx,cy,factor){
  const fs=fitScale(),ns=clamp(S*factor,fs*0.5,40);
  if(ns===S)return;
  TX=cx-(cx-TX)*(ns/S);TY=cy-(cy-TY)*(ns/S);S=ns;clampPan();apply();
}
stage.addEventListener('wheel',e=>{
  if(!NW)return;
  e.preventDefault();
  const r=stage.getBoundingClientRect();
  let d=e.deltaY;if(e.deltaMode===1)d*=16;if(e.deltaMode===2)d*=stage.clientHeight;
  zoomAt(e.clientX-r.left,e.clientY-r.top,Math.exp(-d*0.0016));
},{passive:false});
const pointers=new Map();let dragLast=null,pinchD=0;
stage.addEventListener('pointerdown',e=>{
  if(!NW)return;
  try{stage.setPointerCapture(e.pointerId)}catch(_){}
  pointers.set(e.pointerId,{x:e.clientX,y:e.clientY});
  if(pointers.size===1){dragLast={x:e.clientX,y:e.clientY};stage.classList.add('dragging')}
  if(pointers.size===2){const p=[...pointers.values()];pinchD=Math.hypot(p[0].x-p[1].x,p[0].y-p[1].y)}
  e.preventDefault();
});
stage.addEventListener('pointermove',e=>{
  if(!pointers.has(e.pointerId))return;
  pointers.set(e.pointerId,{x:e.clientX,y:e.clientY});
  if(pointers.size===1&&dragLast){
    TX+=e.clientX-dragLast.x;TY+=e.clientY-dragLast.y;dragLast={x:e.clientX,y:e.clientY};clampPan();apply();
  }else if(pointers.size===2){
    const p=[...pointers.values()],r=stage.getBoundingClientRect();
    const d=Math.hypot(p[0].x-p[1].x,p[0].y-p[1].y);
    if(pinchD>0&&d>0)zoomAt((p[0].x+p[1].x)/2-r.left,(p[0].y+p[1].y)/2-r.top,d/pinchD);
    pinchD=d;
  }
});
function endPointer(e){pointers.delete(e.pointerId);if(pointers.size<2)pinchD=0;if(pointers.size===0){dragLast=null;stage.classList.remove('dragging')}else{const p=[...pointers.values()][0];dragLast={x:p.x,y:p.y}}}
stage.addEventListener('pointerup',endPointer);
stage.addEventListener('pointercancel',endPointer);
stage.addEventListener('dblclick',e=>{
  if(!NW)return;
  const r=stage.getBoundingClientRect(),cx=e.clientX-r.left,cy=e.clientY-r.top;
  if(S>fitScale()*1.05){fit()}else{const target=Math.max(1,fitScale()*2);zoomAt(cx,cy,target/S)}
});
function zoomToPercent(p){
  if(!NW)return;
  const target=clamp(p/100,fitScale()*0.5,40);
  zoomAt(stage.clientWidth/2,stage.clientHeight/2,target/S);
  zoomInput.value=Math.round(S*100);
}
zoomInput.addEventListener('focus',()=>{zoomEditing=true;zoomInput.select()});
zoomInput.addEventListener('blur',()=>{zoomEditing=false;apply()});
zoomInput.addEventListener('keydown',e=>{
  if(e.key==='Enter'){e.preventDefault();zoomInput.blur()}
  if(e.key==='Escape'){zoomEditing=false;zoomInput.value=Math.round(S*100);zoomInput.blur()}
});
zoomInput.addEventListener('change',()=>{
  const p=parseFloat(zoomInput.value);
  if(isFinite(p)&&p>0){zoomEditing=false;zoomToPercent(p)}
  else{zoomInput.value=Math.round(S*100)}
});
btnZoomIn.addEventListener('click',()=>{if(NW)zoomAt(stage.clientWidth/2,stage.clientHeight/2,1.25)});
btnZoomOut.addEventListener('click',()=>{if(NW)zoomAt(stage.clientWidth/2,stage.clientHeight/2,1/1.25)});
btnFit.addEventListener('click',()=>{if(NW)fit()});
btnActual.addEventListener('click',()=>{if(NW)zoomAt(stage.clientWidth/2,stage.clientHeight/2,1/S)});
btnFull.addEventListener('click',()=>{
  if(document.fullscreenElement){document.exitFullscreen()}
  else if(viewerWrap.requestFullscreen){viewerWrap.requestFullscreen()}
});
document.addEventListener('fullscreenchange',()=>{setTimeout(()=>{if(NW)fit()},60)});
window.addEventListener('resize',()=>{if(NW){clampPan();apply()}});
function viewCanvas(){
  const vw=stage.clientWidth,vh=stage.clientHeight;
  const x0=clamp(-TX/S,0,NW),y0=clamp(-TY/S,0,NH),x1=clamp((vw-TX)/S,0,NW),y1=clamp((vh-TY)/S,0,NH);
  const w=Math.max(1,Math.round(x1-x0)),h=Math.max(1,Math.round(y1-y0));
  const c=document.createElement('canvas');c.width=w;c.height=h;
  c.getContext('2d').drawImage(vimg,x0,y0,x1-x0,y1-y0,0,0,w,h);
  return c;
}
btnCopy.addEventListener('click',()=>{
  if(!NW)return;
  viewCanvas().toBlob(async b=>{
    try{
      await navigator.clipboard.write([new ClipboardItem({'image/png':b})]);
      viewerNote.textContent='Copied. The view on screen is on your clipboard as a PNG.';
    }catch(_){
      viewerNote.textContent='Your browser would not hand over the clipboard. Download view below saves the same picture.';
    }
  },'image/png');
});
btnSave.addEventListener('click',()=>{
  if(!NW)return;
  viewCanvas().toBlob(b=>{
    const a=document.createElement('a');a.href=URL.createObjectURL(b);a.download='zoomed-'+imgName+'.png';a.click();
    setTimeout(()=>URL.revokeObjectURL(a.href),4000);
  },'image/png');
});
function setImage(f){
  viewError.textContent='';
  if(!f||!f.type||!f.type.startsWith('image/')){viewError.textContent='That does not look like an image.';return}
  if(imgUrl)URL.revokeObjectURL(imgUrl);
  imgUrl=URL.createObjectURL(f);
  const probe=new Image();
  probe.onload=()=>{
    NW=probe.naturalWidth;NH=probe.naturalHeight;imgName=(f.name||'photo').replace(/\.[^.]+$/,'');
    vimg.src=imgUrl;vimg.style.width=NW+'px';vimg.style.height=NH+'px';
    dropzone.classList.add('hidden');pickRow.classList.add('hidden');viewerWrap.classList.remove('hidden');
    requestAnimationFrame(()=>fit());
    bbTrack('photo_loaded',{tool:'zoom-in-on-photo'});
  };
  probe.onerror=()=>{viewError.textContent='Bum Bum could not read that file. Try a PNG or JPG?'};
  probe.src=imgUrl;
}
function addFile(list){for(const f of list){if(f.type&&f.type.startsWith('image/')){setImage(f);return}}viewError.textContent='No image in that. Paste or drop a photo file.'}
window.__bbCaptureHandoff=function(f){addFile([f]);};
window.addEventListener('paste',e=>{
  const items=(e.clipboardData||{}).items||[];
  for(const it of items){if(it.type&&it.type.startsWith('image/')){setImage(it.getAsFile());e.preventDefault();return}}
});
dropzone.addEventListener('click',()=>fileInput.click());
dropzone.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();fileInput.click()}});
['dragover','dragenter'].forEach(ev=>document.addEventListener(ev,e=>{e.preventDefault();dropzone.classList.add('over')}));
['dragleave','drop'].forEach(ev=>document.addEventListener(ev,e=>{e.preventDefault();dropzone.classList.remove('over')}));
document.addEventListener('drop',e=>{if(e.dataTransfer&&e.dataTransfer.files.length)addFile(e.dataTransfer.files)});
btnPick.addEventListener('click',()=>fileInput.click());
fileInput.addEventListener('change',()=>{addFile(fileInput.files);fileInput.value=''});
btnNew.addEventListener('click',()=>{
  if(imgUrl)URL.revokeObjectURL(imgUrl);
  imgUrl=null;NW=0;NH=0;pointers.clear();
  vimg.removeAttribute('src');viewerWrap.classList.add('hidden');
  dropzone.classList.remove('hidden');pickRow.classList.remove('hidden');viewError.textContent='';
  fileInput.click();
});
</script><script src="/tools/capture-handoff.js?v=20261026r5"></script></main><?php require dirname(__DIR__, 2) . '/includes/site-footer.php'; ?><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
