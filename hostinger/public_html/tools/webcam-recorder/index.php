<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><meta name="format-detection" content="telephone=no">
<title>Webcam Recorder Online | Record Yourself in the Browser, Free | Leave It to Bum Bum</title>
<meta name="description" content="Record yourself with your webcam right in your browser. Preview, pause, play it back, and download. Nothing uploads, ever. Free, with no usage limits.">
<meta property="og:title" content="Webcam Recorder Online | Record Yourself in the Browser, Free | Leave It to Bum Bum">
<meta property="og:description" content="Record yourself with your webcam right in your browser. Preview, pause, play it back, and download. Nothing uploads, ever. Free, with no usage limits.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://leaveittobumbum.com/tools/webcam-recorder/">
<meta property="og:image" content="https://leaveittobumbum.com/bum/og/webcam-recorder.jpg">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Webcam Recorder Online | Record Yourself in the Browser, Free | Leave It to Bum Bum">
<meta name="twitter:description" content="Record yourself with your webcam right in your browser. Preview, pause, play it back, and download. Nothing uploads, ever. Free, with no usage limits.">
<meta name="twitter:image" content="https://leaveittobumbum.com/bum/og/webcam-recorder.jpg">
<link rel="canonical" href="https://leaveittobumbum.com/tools/webcam-recorder/">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Webcam Recorder Online",
  "applicationCategory": "BusinessApplication",
  "operatingSystem": "Web",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "description": "Record yourself with your webcam right in your browser. Preview, pause, play it back, and download. Nothing uploads, ever. Free, with no usage limits.",
  "url": "https://leaveittobumbum.com/tools/webcam-recorder/"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "How do I record myself with my webcam online?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Open this page, allow camera and microphone access when your browser asks, check the preview, and press Record. Press Stop when you are done, play it back, and download the file. Nothing to install."
      }
    },
    {
      "@type": "Question",
      "name": "Where does my recording go?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Nowhere. Your recording stays in your browser the whole time. Nothing uploads to any server, and Bum Bum keeps no copy. Download it to keep it."
      }
    },
    {
      "@type": "Question",
      "name": "Do I need an account?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "No. Record as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/."
      }
    },
    {
      "@type": "Question",
      "name": "What format does the recording download as?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "MP4 wherever your browser can record it, which covers most people. A few browsers record WebM instead, so the format follows your browser."
      }
    },
    {
      "@type": "Question",
      "name": "Can I pause while recording?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Pause and resume as often as you like. The timer only counts the parts you actually record."
      }
    },
    {
      "@type": "Question",
      "name": "Why is my camera blocked?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Your browser needs permission first. Click the camera icon in the address bar, allow camera and microphone for this site, then reload the page. Also check that no other app is using the camera."
      }
    }
  ]
}
</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"Webcam Recorder Online | Leave It to Bum Bum","speakable":{"@type":"SpeakableSpecification","cssSelector":["#faq summary","#faq details p"]}}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Toolbox","item":"https://leaveittobumbum.com/tools/"},{"@type":"ListItem","position":2,"name":"Webcam Recorder Online","item":"https://leaveittobumbum.com/tools/webcam-recorder/"}]}</script>
<link rel="stylesheet" href="/app.css?v=11"><link rel="icon" href="/bum/favicon-cat.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600..900&family=Nunito+Sans:wght@400;700;800;900&display=swap" rel="stylesheet"><style>h1{font-family:Fraunces,Georgia,serif;font-weight:650;line-height:.98;letter-spacing:-.045em;margin:0 0 20px;font-size:clamp(2rem,5.2vw,4.5rem);max-width:none}.lede{max-width:none}details{border-top:1px solid var(--line);padding:10px 0}details:last-child{border-bottom:1px solid var(--line)}summary{font-weight:800;cursor:pointer;list-style:none}summary::-webkit-details-marker{display:none}summary::before{content:"+ ";color:var(--accent,#b3541e)}details[open] summary::before{content:"- "}
@media (max-width:860px){main.shell{display:flex;flex-direction:column}main.shell>p.lede.bb-desc{order:40}main.shell>section#faq{order:50}main.shell>section[aria-label="More tiny tools"]{order:60}main.shell>section[aria-label="Guide"]{order:70}}
#previewVideo.mirrored{transform:scaleX(-1)}
.rec-dot{display:inline-block;width:12px;height:12px;border-radius:50%;background:#c0392b;margin-right:8px;vertical-align:baseline}
.rec-controls{display:flex;flex-wrap:wrap;align-items:center;gap:10px 14px;margin:0 0 14px}
.rec-controls p{margin:0}
.rec-controls .rec-status{flex:1 1 220px}
.device-row{display:flex;flex-wrap:wrap;align-items:center;gap:8px 18px;flex:1 1 100%}
.device-row.hidden{display:none}
.device-field{display:inline-flex;align-items:center;gap:8px;flex:1 1 260px;min-width:0}
.device-field label{display:inline;margin:0;font-size:14px;white-space:nowrap}
.device-field select{flex:1;min-width:0;appearance:none;-webkit-appearance:none;font:inherit;font-weight:700;font-size:15px;color:var(--ink);background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%23142015' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 14px center;border:2px solid var(--line);border-radius:999px;padding:10px 36px 10px 16px;cursor:pointer;text-overflow:ellipsis}
.device-field select:focus{outline:none;box-shadow:3px 3px 0 var(--line);background-color:var(--cream)}
#previewVideo,#playbackVideo{max-height:72vh;object-fit:contain;background:#000}
</style>
<?php require dirname(__DIR__, 2) . '/includes/analytics.php'; ?>
</head>
<body>
<?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?>
<main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>"Webcam Recorder Online"]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?>
<p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/webcam-recorder.png" alt="Webcam Recorder Online"><div><h1>Webcam Recorder Online</h1><p class="lede bb-desc">Record yourself right in your browser. Just you, your webcam, and a download button. Your recording stays in your browser. Nothing uploads, ever.</p></div></div>
<?php if (!$user && !$isGuest): ?>
<section class="panel"><h2>Sign in to use Webcam Recorder Online</h2><a class="button" href="/account/?next=<?= urlencode('/tools/webcam-recorder/') ?>">Sign in or create an account</a></section>
<?php else: ?>
<section class="panel" id="recorder">
<div id="setupView">
<p class="lede">Allow camera and microphone access, check yourself in the preview, and hit record. Free, with no limits.</p>
<button id="enableBtn">Turn on camera</button>
<p id="setupError" class="error"></p>
</div>
<div id="liveView" class="hidden">
<div class="rec-controls">
<p>
<button id="recordBtn">Record</button>
<button id="pauseBtn" class="secondary hidden">Pause</button>
<button id="stopBtn" class="secondary hidden">Stop</button>
</p>
<p id="recStatus" class="lede rec-status" aria-live="polite">Preview only. Nothing is recording yet.</p>
<p>
<label style="display:inline-flex;align-items:center;gap:10px;cursor:pointer"><input type="checkbox" id="mirrorToggle" checked style="width:auto;margin:0"> Mirror my preview</label>
</p>
<div id="devicePickers" class="device-row hidden">
<span class="device-field"><label for="cameraSelect">Camera</label>
<select id="cameraSelect"></select></span>
<span class="device-field"><label for="micSelect">Microphone</label>
<select id="micSelect"></select></span>
</div>
</div>
<video id="previewVideo" autoplay muted playsinline class="mirrored" style="width:100%;border-radius:12px;background:#000"></video>
<p id="liveError" class="error"></p>
</div>
<div id="doneView" class="hidden">
<div class="rec-controls">
<h2 style="margin:0;flex:1 1 220px">Your recording is ready</h2>
<p><a id="downloadBtn" class="button" href="#" download>Download recording</a> <button id="againBtn" class="secondary">Record again</button></p>
</div>
<video id="playbackVideo" controls playsinline style="width:100%;border-radius:12px"></video>
<p style="font-size:14px;opacity:.75">This file only exists in this tab. Download it before you close the page, or it is gone.</p>
</div>
</section>
<script>
const TOOL_KEY='webcam-recorder';
const $=id=>document.querySelector(id);
const setupView=$('#setupView'),liveView=$('#liveView'),doneView=$('#doneView');
const enableBtn=$('#enableBtn'),setupError=$('#setupError'),liveError=$('#liveError');
const previewVideo=$('#previewVideo'),playbackVideo=$('#playbackVideo');
const mirrorToggle=$('#mirrorToggle'),recStatus=$('#recStatus');
const recordBtn=$('#recordBtn'),pauseBtn=$('#pauseBtn'),stopBtn=$('#stopBtn');
const downloadBtn=$('#downloadBtn'),againBtn=$('#againBtn');
const devicePickers=$('#devicePickers'),cameraSelect=$('#cameraSelect'),micSelect=$('#micSelect');
let stream=null,recorder=null,chunks=[],mime='',blobUrl='';
let startedAt=0,elapsedBefore=0,timerInt=null;
function fmt(ms){const s=Math.floor(ms/1000);const h=Math.floor(s/3600);const m=Math.floor(s%3600/60);const sec=s%60;const p=n=>String(n).padStart(2,'0');return (h?p(h)+':':'')+p(m)+':'+p(sec)}
function pickMime(){const c=['video/mp4;codecs=avc1.42E01E,mp4a.40.2','video/mp4','video/webm;codecs=vp9,opus','video/webm;codecs=vp8,opus','video/webm'];for(const t of c){if(window.MediaRecorder&&MediaRecorder.isTypeSupported(t))return t}return ''}
function track(event,data){if(typeof bbTrack==='function')bbTrack(event,Object.assign({tool:TOOL_KEY},data||{}))}
mirrorToggle.addEventListener('change',()=>{previewVideo.classList.toggle('mirrored',mirrorToggle.checked)});
async function startStream(){
  const videoId=cameraSelect.value||undefined;
  const audioId=micSelect.value||undefined;
  const constraints={
    video:videoId?{deviceId:{exact:videoId}}:{width:{ideal:1280},height:{ideal:720}},
    audio:audioId?{deviceId:{exact:audioId}}:true
  };
  const s=await navigator.mediaDevices.getUserMedia(constraints);
  if(stream)stream.getTracks().forEach(t=>t.stop());
  stream=s;
  previewVideo.srcObject=stream;
  await previewVideo.play().catch(()=>{});
}
async function fillDevices(){
  try{
    const devices=await navigator.mediaDevices.enumerateDevices();
    const cams=devices.filter(d=>d.kind==='videoinput');
    const mics=devices.filter(d=>d.kind==='audioinput');
    if(cams.length<2&&mics.length<2)return;
    const currentVideo=stream&&stream.getVideoTracks()[0]?stream.getVideoTracks()[0].getSettings().deviceId:'';
    const currentAudio=stream&&stream.getAudioTracks()[0]?stream.getAudioTracks()[0].getSettings().deviceId:'';
    cameraSelect.innerHTML=cams.map((d,i)=>'<option value="'+d.deviceId+'">'+(d.label||('Camera '+(i+1)))+'</option>').join('');
    micSelect.innerHTML=mics.map((d,i)=>'<option value="'+d.deviceId+'">'+(d.label||('Microphone '+(i+1)))+'</option>').join('');
    if(currentVideo)cameraSelect.value=currentVideo;
    if(currentAudio)micSelect.value=currentAudio;
    devicePickers.classList.remove('hidden');
  }catch(err){/* pickers are a bonus, never a blocker */}
}
function permissionMessage(err){
  const n=err&&err.name?err.name:'UnknownError';
  if(n==='NotAllowedError'||n==='SecurityError')return 'Camera access was blocked. Click the camera icon in your browser address bar, allow camera and microphone for this site, then reload the page.';
  if(n==='NotFoundError'||n==='OverconstrainedError')return 'No camera or microphone found. Plug one in, then try again.';
  if(n==='NotReadableError')return 'Your camera is busy in another app. Close that app, then try again.';
  return 'Could not start your camera ('+n+'). Try Chrome, Edge, or Safari.';
}
enableBtn.addEventListener('click',async()=>{
  setupError.textContent='';
  if(!navigator.mediaDevices||!navigator.mediaDevices.getUserMedia){
    setupError.textContent='This browser cannot use a webcam here. Try Chrome, Edge, or Safari on a recent device.';
    return;
  }
  enableBtn.disabled=true;
  try{
    await startStream();
    setupView.classList.add('hidden');
    liveView.classList.remove('hidden');
    fillDevices();
    track('camera_enabled');
  }catch(err){
    setupError.textContent=permissionMessage(err);
  }finally{enableBtn.disabled=false}
});
[cameraSelect,micSelect].forEach(sel=>sel.addEventListener('change',async()=>{
  if(recorder&&recorder.state!=='inactive')return;
  liveError.textContent='';
  try{await startStream()}catch(err){liveError.textContent=permissionMessage(err)}
}));
function setRecordingUI(state){
  recordBtn.classList.toggle('hidden',state!=='idle');
  pauseBtn.classList.toggle('hidden',state==='idle');
  stopBtn.classList.toggle('hidden',state==='idle');
  pauseBtn.textContent=state==='paused'?'Resume':'Pause';
  cameraSelect.disabled=state!=='idle';
  micSelect.disabled=state!=='idle';
}
function tick(){
  const ms=elapsedBefore+(recorder&&recorder.state==='recording'?Date.now()-startedAt:0);
  const label=recorder&&recorder.state==='paused'?'Paused':'Recording';
  recStatus.innerHTML='<span class="rec-dot"></span>'+label+' <strong>'+fmt(ms)+'</strong>';
}
recordBtn.addEventListener('click',()=>{
  liveError.textContent='';
  mime=pickMime();
  if(!mime){liveError.textContent='This browser cannot record video. Try Chrome, Edge, or Safari.';return}
  chunks=[];
  try{recorder=new MediaRecorder(stream,{mimeType:mime})}catch(err){liveError.textContent='Recording could not start. Please try again.';return}
  recorder.ondataavailable=e=>{if(e.data&&e.data.size)chunks.push(e.data)};
  recorder.onstop=onStop;
  recorder.start(250);
  startedAt=Date.now();elapsedBefore=0;
  timerInt=setInterval(tick,250);tick();
  setRecordingUI('recording');
  track('recording_started');
});
pauseBtn.addEventListener('click',()=>{
  if(!recorder)return;
  if(recorder.state==='recording'){
    recorder.pause();
    elapsedBefore+=Date.now()-startedAt;
    setRecordingUI('paused');tick();
  }else if(recorder.state==='paused'){
    recorder.resume();
    startedAt=Date.now();
    setRecordingUI('recording');tick();
  }
});
stopBtn.addEventListener('click',()=>{
  if(!recorder||recorder.state==='inactive')return;
  if(recorder.state==='recording')elapsedBefore+=Date.now()-startedAt;
  recorder.stop();
});
function onStop(){
  clearInterval(timerInt);timerInt=null;
  const durMs=elapsedBefore;
  const type=(mime.split(';')[0]||'video/webm');
  const blob=new Blob(chunks,{type});
  if(blobUrl)URL.revokeObjectURL(blobUrl);
  blobUrl=URL.createObjectURL(blob);
  playbackVideo.src=blobUrl;
  const ext=type.indexOf('mp4')>=0?'mp4':'webm';
  const d=new Date(),p=n=>String(n).padStart(2,'0');
  downloadBtn.href=blobUrl;
  downloadBtn.setAttribute('download','bum-bum-webcam-'+d.getFullYear()+p(d.getMonth()+1)+p(d.getDate())+'-'+p(d.getHours())+p(d.getMinutes())+'.'+ext);
  liveView.classList.add('hidden');
  doneView.classList.remove('hidden');
  setRecordingUI('idle');
  track('recording_finished',{duration_seconds:Math.max(1,Math.round(durMs/1000))});
}
againBtn.addEventListener('click',()=>{
  if(blobUrl){URL.revokeObjectURL(blobUrl);blobUrl=''}
  playbackVideo.removeAttribute('src');playbackVideo.load();
  doneView.classList.add('hidden');
  liveView.classList.remove('hidden');
  recStatus.textContent='Preview only. Nothing is recording yet.';
  elapsedBefore=0;
});
window.addEventListener('pagehide',()=>{if(stream)stream.getTracks().forEach(t=>t.stop())});
</script>
<?php endif; ?>
<section class="panel" id="faq" aria-label="Frequently asked questions">
<h2 style="margin-top:0">Questions, answered</h2>
<details>
<summary>How do I record myself with my webcam online?</summary>
<p>Open this page, allow camera and microphone access when your browser asks, check the preview, and press Record. Press Stop when you are done, play it back, and download the file. Nothing to install.</p>
</details>
<details>
<summary>Where does my recording go?</summary>
<p>Nowhere. Your recording stays in your browser the whole time. Nothing uploads to any server, and Bum Bum keeps no copy. Download it to keep it.</p>
</details>
<details>
<summary>Do I need an account?</summary>
<p>No. Record as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.</p>
</details>
<details>
<summary>What format does the recording download as?</summary>
<p>MP4 wherever your browser can record it, which covers most people. A few browsers record WebM instead, so the format follows your browser.</p>
</details>
<details>
<summary>Can I pause while recording?</summary>
<p>Yes. Pause and resume as often as you like. The timer only counts the parts you actually record.</p>
</details>
<details>
<summary>Why is my camera blocked?</summary>
<p>Your browser needs permission first. Click the camera icon in the address bar, allow camera and microphone for this site, then reload the page. Also check that no other app is using the camera.</p>
</details>
</section>
<?php $bbTool = 'webcam-recorder'; require dirname(__DIR__, 2) . '/includes/next-tasks.php'; ?>
<section class="panel" aria-label="Guide"><h2 style="margin-top:0">Recording yourself, the short guide</h2>
<h3>How it works here</h3>
<p>Turn on your camera, check the preview, and record. Pause when you need a breath. When you stop, play the take back and download it. Everything happens in your browser: nothing uploads anywhere, and Bum Bum keeps no copy. The file only exists in this tab until you download it, so grab it before you close the page.</p>
<h3>Look good in thirty seconds</h3>
<p>Face a window or a lamp so the light lands on you, and raise the camera to eye level. A stack of books under the laptop works fine. Then record a five second test and play it back. It saves you from discovering a muted microphone after the real take.</p>
<h3>When a webcam clip beats a meeting</h3>
<p>Introductions, updates, thank-you notes, and practice runs for the big presentation. Record it once, send the file, and everyone watches at their own speed. Want your screen in the shot too? Use the <a href="/tools/clips/">Screen Recorder</a>, which adds your camera as a little bubble in the corner.</p>
</section></main><?php require dirname(__DIR__, 2)."/includes/site-footer.php"; ?>
<script src="/tools/drop-strip.js?v=20261111r1"></script></body>
</html>
