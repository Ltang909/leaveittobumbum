<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="format-detection" content="telephone=no,date=no,address=no,email=no"><title>MP3 Tag Editor | Edit MP3 Metadata and Album Art in Your Browser | Leave It to Bum Bum</title>
<meta name="description" content="Free MP3 tag editor that runs in your browser. Set the title, artist, album, genre, year, track number, BPM, comment, and lyrics, add album art, and download the retagged MP3. Your audio never leaves your device.">
<meta property="og:title" content="MP3 Tag Editor | Edit MP3 Metadata and Album Art in Your Browser | Leave It to Bum Bum">
<meta property="og:description" content="Free MP3 tag editor that runs in your browser. Set the title, artist, album, genre, year, track number, BPM, comment, and lyrics, add album art, and download the retagged MP3. Your audio never leaves your device.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://leaveittobumbum.com/tools/mp3-tag-editor/">
<meta property="og:image" content="https://leaveittobumbum.com/bum/og/mp3-tag-editor.jpg">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="MP3 Tag Editor | Edit MP3 Metadata and Album Art in Your Browser | Leave It to Bum Bum">
<meta name="twitter:description" content="Free MP3 tag editor that runs in your browser. Set the title, artist, album, genre, year, track number, BPM, comment, and lyrics, add album art, and download the retagged MP3. Your audio never leaves your device.">
<meta name="twitter:image" content="https://leaveittobumbum.com/bum/og/mp3-tag-editor.jpg">
<link rel="canonical" href="https://leaveittobumbum.com/tools/mp3-tag-editor/">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "MP3 Tag Editor",
  "applicationCategory": "BusinessApplication",
  "operatingSystem": "Web",
  "offers": { "@type": "Offer", "price": "0", "priceCurrency": "USD" },
  "description": "Free MP3 tag editor that runs in your browser. Set the title, artist, album, genre, year, track number, BPM, comment, and lyrics, add album art, and download the retagged MP3. Your audio never leaves your device.",
  "url": "https://leaveittobumbum.com/tools/mp3-tag-editor/"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    { "@type": "Question", "name": "Do I need an account?", "acceptedAnswer": { "@type": "Answer", "text": "No. This editor is free and needs no sign-up. Drop an MP3 in and start tagging." } },
    { "@type": "Question", "name": "Does my MP3 upload anywhere?", "acceptedAnswer": { "@type": "Answer", "text": "No. The tags are read and written right in your browser, on your device. Your audio is never sent to Bum Bum or anyone else." } },
    { "@type": "Question", "name": "Which tags can I edit?", "acceptedAnswer": { "@type": "Answer", "text": "Title, artist, album, genre, year, track number, BPM, comment, lyrics, and the album cover picture. Existing tags are read from your file and filled in for you, so you can fix one field without retyping the rest." } },
    { "@type": "Question", "name": "Does editing tags change the sound?", "acceptedAnswer": { "@type": "Answer", "text": "No. The audio itself is copied through untouched. Only the ID3 tag block at the front of the file is rebuilt, so the sound and quality stay exactly as they were." } },
    { "@type": "Question", "name": "Will the album art show in my music player?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. The cover is embedded in the MP3 as the front cover picture, which is what players and streaming uploads read. JPG and PNG covers both work." } },
    { "@type": "Question", "name": "What happens to tags I do not edit?", "acceptedAnswer": { "@type": "Answer", "text": "Fields shown on this page are written from what you see. If your file carries extra tag types this page does not show, like composer or disc number, they are not carried into the saved file, so use this editor when the fields here are the ones you care about." } }
  ]
}
</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"MP3 Tag Editor | Leave It to Bum Bum","speakable":{"@type":"SpeakableSpecification","cssSelector":["#faq summary","#faq details p"]}}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Toolbox","item":"https://leaveittobumbum.com/tools/"},{"@type":"ListItem","position":2,"name":"MP3 Tag Editor","item":"https://leaveittobumbum.com/tools/mp3-tag-editor/"}]}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"HowTo","name":"How to use MP3 Tag Editor","description":"Edit an MP3's tags and album art in your browser.","step":[{"@type":"HowToStep","position":1,"name":"Drop your MP3 onto the page. Existing tags fill in automatically."},{"@type":"HowToStep","position":2,"name":"Edit the title, artist, album, genre, year, track number, BPM, comment, and lyrics."},{"@type":"HowToStep","position":3,"name":"Add or replace the album cover with a JPG or PNG."},{"@type":"HowToStep","position":4,"name":"Download the retagged MP3. The audio is untouched and the file never leaves your device."}]}</script><link rel="stylesheet" href="/app.css?v=11"><link rel="icon" href="/bum/favicon-cat.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600..900&family=Nunito+Sans:wght@400;700;800;900&display=swap" rel="stylesheet"><?php require dirname(__DIR__, 2) . '/includes/analytics.php'; ?><style>
h1{font-family:Fraunces,Georgia,serif;font-weight:650;line-height:.98;letter-spacing:-.045em;margin:0 0 20px;font-size:clamp(2rem,5.2vw,4.5rem);max-width:none}.lede{max-width:none}
.dropzone{border:2px dashed #d9cdae;border-radius:14px;background:#fffdf8;padding:28px 20px;text-align:center;cursor:pointer;transition:border-color .15s;min-height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center}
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
.tag-form{display:grid;gap:12px;margin-top:14px}
@media(min-width:760px){.tag-form{grid-template-columns:1fr 1fr}.tag-form .wide{grid-column:1/-1}}
.tag-form label{font-weight:700;font-size:14px;display:block}
.tag-form input[type=text],.tag-form textarea{width:100%;padding:10px;border:1px solid #ddd1b8;border-radius:10px;font:inherit;background:#fff;margin-top:4px}
.tag-form input[type=text]:focus,.tag-form textarea:focus{border-color:#b3a37e;box-shadow:0 0 0 3px rgba(179,163,126,.18);outline:none}
.tag-form textarea{min-height:110px;resize:vertical}
.cover-row{display:flex;gap:16px;flex-wrap:wrap;align-items:flex-start;margin-top:14px}
.cover-box{width:180px;height:180px;border:1px solid #e2d7bf;border-radius:12px;background:#fffdf8;display:flex;align-items:center;justify-content:center;overflow:hidden;cursor:pointer;text-align:center}
.cover-box img{width:100%;height:100%;object-fit:cover;display:block}
.cover-box span{font-size:13px;opacity:.7;padding:10px}
.file-line{font-weight:700;margin:0}
.hc-status{font-size:13px;font-weight:700;margin-top:10px;min-height:18px}
audio{width:100%;margin-top:12px}
details{border-top:1px solid var(--line);padding:10px 0}details:last-child{border-bottom:1px solid var(--line)}summary{font-weight:800;cursor:pointer;list-style:none}summary::-webkit-details-marker{display:none}summary::before{content:"+ ";color:var(--accent,#b3541e)}details[open] summary::before{content:"- "}
@media (max-width:860px){main.shell{display:flex;flex-direction:column}main.shell>p.lede.bb-desc{order:40}main.shell>section#faq{order:50}main.shell>section[aria-label="More tiny tools"]{order:60}main.shell>section[aria-label="Guide"]{order:70}}
</style></head><body><?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?><main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>"MP3 Tag Editor"]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?><p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/mp3-tag-editor.png" alt="MP3 Tag Editor"><div><h1>MP3 Tag Editor</h1><p class="lede bb-desc">Fix an MP3's title, artist, album, and cover right in your browser. No uploads, no software to install.</p></div></div>
<section class="panel" id="tagPanel">
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Choose an MP3 file">
<p style="font-size:40px;margin:0">🎵</p>
<p><b>Drop an MP3 here</b>, or pick one below.</p>
<p class="meta" style="font-size:13px;opacity:.75">Existing tags fill in for you. Your audio stays on your device.</p>
</div>
<input type="file" id="fileInput" accept="audio/mpeg,audio/mp3,.mp3" class="hidden">
<input type="file" id="coverInput" accept="image/jpeg,image/png,.jpg,.jpeg,.png" class="hidden">
<div class="btnrow" id="pickRow"><button type="button" class="button secondary" id="btnPick">Choose an MP3</button></div>
<p id="tagError" class="error"></p>
<div id="editor" class="hidden">
<p class="file-line" id="fileLine"></p>
<audio id="player" controls preload="metadata"></audio>
<div class="cover-row">
<div class="cover-box" id="coverBox" role="button" tabindex="0" aria-label="Choose an album cover image"><span id="coverHint">Click to add an album cover</span><img id="coverImg" class="hidden" alt="Album cover preview"></div>
<div>
<p style="margin:0 0 6px"><b>Album cover</b></p>
<p class="meta" style="font-size:13px;opacity:.75;margin:0">JPG or PNG. Square art shows best in players.<br>The cover is embedded in the MP3 as the front cover.</p>
<div class="btnrow"><button type="button" class="mini-btn" id="btnCover">Choose cover</button><button type="button" class="mini-btn hidden" id="btnCoverRemove">Remove cover</button></div>
</div>
</div>
<div class="tag-form">
<div><label>Song name<input type="text" id="fTitle" autocomplete="off"></label></div>
<div><label>Artist<input type="text" id="fArtist" autocomplete="off"></label></div>
<div><label>Album name<input type="text" id="fAlbum" autocomplete="off"></label></div>
<div><label>Genre<input type="text" id="fGenre" autocomplete="off"></label></div>
<div><label>Year<input type="text" id="fYear" inputmode="numeric" autocomplete="off"></label></div>
<div><label>Track number<input type="text" id="fTrack" inputmode="numeric" autocomplete="off"></label></div>
<div><label>BPM<input type="text" id="fBpm" inputmode="numeric" autocomplete="off"></label></div>
<div><label>Comment<input type="text" id="fComment" autocomplete="off"></label></div>
<div class="wide"><label>Lyrics<textarea id="fLyrics"></textarea></label></div>
</div>
<div class="btnrow"><button type="button" class="button" id="btnSave">Download tagged MP3</button><button type="button" class="mini-btn" id="btnNew">New MP3</button></div>
<p class="hc-status" id="statusLine" role="status"></p>
</div>
</section>
<section class="panel" id="faq" aria-label="Frequently asked questions">
<h2 style="margin-top:0">Questions, answered</h2>
<details>
<summary>Do I need an account?</summary>
<p>No. This editor is free and needs no sign-up. Drop an MP3 in and start tagging.</p>
</details>
<details>
<summary>Does my MP3 upload anywhere?</summary>
<p>No. The tags are read and written right in your browser, on your device. Your audio is never sent to Bum Bum or anyone else.</p>
</details>
<details>
<summary>Which tags can I edit?</summary>
<p>Title, artist, album, genre, year, track number, BPM, comment, lyrics, and the album cover picture. Existing tags are read from your file and filled in for you, so you can fix one field without retyping the rest.</p>
</details>
<details>
<summary>Does editing tags change the sound?</summary>
<p>No. The audio itself is copied through untouched. Only the ID3 tag block at the front of the file is rebuilt, so the sound and quality stay exactly as they were.</p>
</details>
<details>
<summary>Will the album art show in my music player?</summary>
<p>Yes. The cover is embedded in the MP3 as the front cover picture, which is what players and streaming uploads read. JPG and PNG covers both work.</p>
</details>
<details>
<summary>What happens to tags I do not edit?</summary>
<p>Fields shown on this page are written from what you see. If your file carries extra tag types this page does not show, like composer or disc number, they are not carried into the saved file, so use this editor when the fields here are the ones you care about.</p>
</details>
</section>
<section class="panel" aria-label="Guide">
<h2 style="margin-top:0">Tagging MP3s, the short guide</h2>
<h3>Why tags matter more than filenames</h3>
<p>Players, car stereos, and streaming uploads read the tags inside the file, not the filename. An MP3 named track-final-v2.mp3 with good tags shows up everywhere as the right song, by the right artist, with its cover. The same file with empty tags shows up as an unknown track by an unknown artist, no matter how tidy the filename is.</p>
<h3>Fill the fields people actually see</h3>
<p>Title, artist, and cover do most of the work. Album and track number keep a set of songs in order. Year, genre, and BPM help libraries and DJ software sort. Lyrics and comments ride along inside the file, handy when the song travels without its release notes.</p>
<h3>Tag before you upload or send</h3>
<p>Tagging takes a minute per song and saves confusion everywhere the file lands next: a distributor, a playlist pitch, a client's folder. Do it once, at the source, and every copy of the file carries the right details with it.</p>
</section>
<?php $bbTool = 'mp3-tag-editor'; require dirname(__DIR__, 2) . '/includes/next-tasks.php'; ?>
</main>
<script>
bbTrack('tool_opened',{tool:'mp3-tag-editor'});
const dropzone=document.querySelector('#dropzone'),fileInput=document.querySelector('#fileInput'),coverInput=document.querySelector('#coverInput'),btnPick=document.querySelector('#btnPick'),pickRow=document.querySelector('#pickRow');
const tagError=document.querySelector('#tagError'),editor=document.querySelector('#editor'),fileLine=document.querySelector('#fileLine'),player=document.querySelector('#player'),statusLine=document.querySelector('#statusLine');
const coverBox=document.querySelector('#coverBox'),coverImg=document.querySelector('#coverImg'),coverHint=document.querySelector('#coverHint'),btnCover=document.querySelector('#btnCover'),btnCoverRemove=document.querySelector('#btnCoverRemove');
const F={title:document.querySelector('#fTitle'),artist:document.querySelector('#fArtist'),album:document.querySelector('#fAlbum'),genre:document.querySelector('#fGenre'),year:document.querySelector('#fYear'),track:document.querySelector('#fTrack'),bpm:document.querySelector('#fBpm'),comment:document.querySelector('#fComment'),lyrics:document.querySelector('#fLyrics')};
let audioBytes=null,audioName='track.mp3',audioUrl=null,coverBytes=null,coverMime='';
function syncsafe(b,o){return ((b[o]&0x7f)<<21)|((b[o+1]&0x7f)<<14)|((b[o+2]&0x7f)<<7)|(b[o+3]&0x7f)}
function decodeText(d){
  if(!d.length)return'';
  const enc=d[0];let bytes=d.subarray(1),label='iso-8859-1';
  try{
    if(enc===1){label=(bytes[0]===0xFF&&bytes[1]===0xFE)?'utf-16le':'utf-16be';if(bytes[0]===0xFF||bytes[0]===0xFE)bytes=bytes.subarray(2)}
    else if(enc===2)label='utf-16be';else if(enc===3)label='utf-8';
    return new TextDecoder(label).decode(bytes).split('\0')[0].trim();
  }catch(_){return''}
}
function decodeComment(d){
  if(d.length<5)return'';
  const enc=d[0];let rest=d.subarray(4),label='iso-8859-1',term=1;
  if(enc===1){label='utf-16le';term=2}else if(enc===2){label='utf-16be';term=2}else if(enc===3)label='utf-8';
  let i=0;
  if(term===1){while(i<rest.length&&rest[i]!==0)i++;i++}
  else{while(i+1<rest.length&&!(rest[i]===0&&rest[i+1]===0))i+=2;i+=2}
  try{return new TextDecoder(label).decode(rest.subarray(i)).split('\0')[0].trim()}catch(_){return''}
}
function parseApic(d){
  if(d.length<4)return null;
  const enc=d[0];let i=1,mime='';
  while(i<d.length&&d[i]!==0){mime+=String.fromCharCode(d[i]);i++}
  i++;i++;
  if(enc===1||enc===2){while(i+1<d.length&&!(d[i]===0&&d[i+1]===0))i+=2;i+=2}
  else{while(i<d.length&&d[i]!==0)i++;i++}
  if(i>=d.length)return null;
  return{mime:mime||'image/jpeg',bytes:d.subarray(i)};
}
function parseTags(buf){
  const out={};
  if(buf.length<10||buf[0]!==0x49||buf[1]!==0x44||buf[2]!==0x33)return out;
  const ver=buf[3],end=Math.min(10+syncsafe(buf,6),buf.length);
  let off=10;
  while(off+10<=end){
    const id=String.fromCharCode(buf[off],buf[off+1],buf[off+2],buf[off+3]);
    if(!/^[A-Z0-9]{4}$/.test(id))break;
    const fs=ver===4?syncsafe(buf,off+4):(((buf[off+4]<<24)|(buf[off+5]<<16)|(buf[off+6]<<8)|buf[off+7])>>>0);
    if(fs<=0||off+10+fs>buf.length)break;
    const d=buf.subarray(off+10,off+10+fs);
    if(id==='TIT2')out.title=decodeText(d);
    else if(id==='TPE1')out.artist=decodeText(d);
    else if(id==='TALB')out.album=decodeText(d);
    else if(id==='TCON')out.genre=decodeText(d);
    else if(id==='TYER'||id==='TDRC')out.year=decodeText(d).slice(0,4);
    else if(id==='TRCK')out.track=decodeText(d);
    else if(id==='TBPM')out.bpm=decodeText(d);
    else if(id==='COMM')out.comment=decodeComment(d);
    else if(id==='USLT')out.lyrics=decodeComment(d);
    else if(id==='APIC'){const a=parseApic(d);if(a&&!out.cover)out.cover=a}
    off+=10+fs;
  }
  return out;
}
function audioStart(buf){
  if(buf.length>=10&&buf[0]===0x49&&buf[1]===0x44&&buf[2]===0x33)return 10+syncsafe(buf,6);
  return 0;
}
function utf16le(str,withBom){
  const out=[];if(withBom)out.push(0xFF,0xFE);
  for(let i=0;i<str.length;i++){const c=str.charCodeAt(i);out.push(c&0xFF,(c>>8)&0xFF)}
  return out;
}
function frame(id,payload){
  const out=[...id].map(c=>c.charCodeAt(0));
  out.push((payload.length>>>24)&0xFF,(payload.length>>>16)&0xFF,(payload.length>>>8)&0xFF,payload.length&0xFF,0,0);
  return out.concat(payload);
}
function textFrame(id,value){return frame(id,[1].concat(utf16le(value,true)))}
function commentFrame(id,value){
  const payload=[1,0x65,0x6E,0x67,0,0].concat(utf16le(value,true));
  return frame(id,payload);
}
function apicFrame(bytes,mime){
  const payload=[0].concat([...mime].map(c=>c.charCodeAt(0)),[0,3,0],Array.from(bytes));
  return frame('APIC',payload);
}
function buildTagged(){
  const frames=[];
  const add=(id,v)=>{if(v&&v.trim())frames.push(textFrame(id,v.trim()))};
  add('TIT2',F.title.value);add('TPE1',F.artist.value);add('TALB',F.album.value);add('TCON',F.genre.value);
  add('TYER',F.year.value);add('TRCK',F.track.value);add('TBPM',F.bpm.value);
  if(F.comment.value.trim())frames.push(commentFrame('COMM',F.comment.value.trim()));
  if(F.lyrics.value.trim())frames.push(commentFrame('USLT',F.lyrics.value.trim()));
  if(coverBytes)frames.push(apicFrame(coverBytes,coverMime));
  let tagLen=0;frames.forEach(f=>tagLen+=f.length);
  const header=[0x49,0x44,0x33,3,0,0,(tagLen>>>21)&0x7F,(tagLen>>>14)&0x7F,(tagLen>>>7)&0x7F,tagLen&0x7F];
  let start=audioStart(audioBytes),end=audioBytes.length;
  if(end>=128&&audioBytes[end-128]===0x54&&audioBytes[end-127]===0x41&&audioBytes[end-126]===0x47)end-=128;
  const audio=audioBytes.subarray(start,end);
  const out=new Uint8Array(header.length+tagLen+audio.length);
  let o=0;out.set(header,o);o+=header.length;
  frames.forEach(f=>{out.set(f,o);o+=f.length});
  out.set(audio,o);
  return new Blob([out],{type:'audio/mpeg'});
}
function showCover(){
  if(coverBytes){
    coverImg.src=URL.createObjectURL(new Blob([coverBytes],{type:coverMime}));
    coverImg.classList.remove('hidden');coverHint.classList.add('hidden');btnCoverRemove.classList.remove('hidden');
  }else{
    coverImg.removeAttribute('src');coverImg.classList.add('hidden');coverHint.classList.remove('hidden');btnCoverRemove.classList.add('hidden');
  }
}
function setCover(f){
  if(!f||!f.type.startsWith('image/')){tagError.textContent='That cover does not look like an image.';return}
  f.arrayBuffer().then(ab=>{coverBytes=new Uint8Array(ab);coverMime=f.type==='image/png'?'image/png':'image/jpeg';tagError.textContent='';showCover()});
}
async function setAudio(f){
  tagError.textContent='';statusLine.textContent='';
  if(!f||!(f.type.startsWith('audio/')||/\.mp3$/i.test(f.name))){tagError.textContent='That does not look like an MP3.';return}
  const ab=await f.arrayBuffer();
  audioBytes=new Uint8Array(ab);audioName=f.name||'track.mp3';
  if(audioUrl)URL.revokeObjectURL(audioUrl);
  audioUrl=URL.createObjectURL(f);player.src=audioUrl;
  const tags=parseTags(audioBytes);
  F.title.value=tags.title||'';F.artist.value=tags.artist||'';F.album.value=tags.album||'';F.genre.value=tags.genre||'';
  F.year.value=tags.year||'';F.track.value=tags.track||'';F.bpm.value=tags.bpm||'';F.comment.value=tags.comment||'';F.lyrics.value=tags.lyrics||'';
  coverBytes=tags.cover?tags.cover.bytes:null;coverMime=tags.cover?tags.cover.mime:'';
  showCover();
  fileLine.textContent=audioName+' ('+(f.size/1048576).toFixed(2)+' MB)';
  dropzone.classList.add('hidden');pickRow.classList.add('hidden');editor.classList.remove('hidden');
  bbTrack('mp3_loaded',{tool:'mp3-tag-editor'});
}
function addFile(list){for(const f of list){setAudio(f);return}tagError.textContent='No MP3 in that.'}
window.__bbCaptureHandoff=function(f){addFile([f]);};
dropzone.addEventListener('click',()=>fileInput.click());
dropzone.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();fileInput.click()}});
['dragover','dragenter'].forEach(ev=>dropzone.addEventListener(ev,e=>{e.preventDefault();dropzone.classList.add('over')}));
['dragleave','drop'].forEach(ev=>dropzone.addEventListener(ev,e=>{e.preventDefault();dropzone.classList.remove('over')}));
dropzone.addEventListener('drop',e=>addFile(e.dataTransfer.files));
document.addEventListener('drop',e=>{if(editor.classList.contains('hidden')&&e.dataTransfer&&e.dataTransfer.files.length)addFile(e.dataTransfer.files)});
btnPick.addEventListener('click',()=>fileInput.click());
fileInput.addEventListener('change',()=>{addFile(fileInput.files);fileInput.value=''});
coverBox.addEventListener('click',()=>coverInput.click());
coverBox.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();coverInput.click()}});
btnCover.addEventListener('click',()=>coverInput.click());
coverInput.addEventListener('change',()=>{if(coverInput.files.length)setCover(coverInput.files[0]);coverInput.value=''});
btnCoverRemove.addEventListener('click',()=>{coverBytes=null;coverMime='';showCover()});
document.querySelector('#btnSave').addEventListener('click',()=>{
  if(!audioBytes)return;
  const blob=buildTagged();
  const artist=F.artist.value.trim(),title=F.title.value.trim();
  let name=audioName;
  if(artist&&title)name=(artist+' - '+title).replace(/[\\/:*?"<>|]/g,'')+'.mp3';
  const a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download=name;a.click();
  setTimeout(()=>URL.revokeObjectURL(a.href),4000);
  statusLine.textContent='Saved as '+name+'. Tags written, audio untouched.';
  bbTrack('mp3_tagged',{tool:'mp3-tag-editor'});
  if(window.BBDropStrip)window.BBDropStrip.show('mp3-tag-editor');
});
document.querySelector('#btnNew').addEventListener('click',()=>{
  audioBytes=null;coverBytes=null;coverMime='';
  if(audioUrl)URL.revokeObjectURL(audioUrl);
  player.removeAttribute('src');editor.classList.add('hidden');
  dropzone.classList.remove('hidden');pickRow.classList.remove('hidden');tagError.textContent='';statusLine.textContent='';
  fileInput.click();
});
</script><script src="/tools/capture-handoff.js?v=20261026r5"></script></main><?php require dirname(__DIR__, 2) . '/includes/site-footer.php'; ?><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
