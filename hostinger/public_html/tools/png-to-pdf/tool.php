<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject);
// Shared engine for the image-to-PDF preset pages (PNG to PDF, WebP to PDF,
// GIF to PDF). $bbImgPdfMode is the source format key; JPG to PDF keeps its
// own long-standing page. Images pdf-lib cannot embed directly (WebP, GIF,
// AVIF, BMP) are decoded in the browser and placed losslessly as PNG.
$bbImgPdfModes = [
  'png' => [
    'name' => 'PNG to PDF',
    'title' => 'PNG to PDF Converter | Turn PNG Images into One PDF in Your Browser | Leave It to Bum Bum',
    'desc' => 'Free PNG to PDF converter that runs in your browser. Drop in PNG images, set the order, pick a page size, and download one PDF. PNGs are placed losslessly, and your images never leave your device.',
    'h1' => 'Free PNG to PDF Converter',
    'lede' => 'Your PNGs, gathered into one PDF. Bum Bum builds it right in your browser. Free, no sign-up needed.',
    'dropBold' => 'Drop your PNG images here',
    'accept' => 'image/png,image/jpeg,image/webp,.png,.jpg,.jpeg,.webp',
    'faq' => [
      ['Which image types can I use?', 'PNG first of all. JPG and WebP images work too and are placed in the same PDF. iPhone HEIC photos need the <a href="/tools/heic-to-jpg/">HEIC to JPG converter</a> first, since browsers cannot open HEIC on their own.'],
      ['Will my PNGs lose quality?', 'No. PNGs go into the PDF losslessly, pixel for pixel, with no second round of compression. The file you download holds the same pixels you dropped in.'],
    ],
    'guide' => [
      'Screenshots, scans, and exported graphics pile up as separate PNG files, and then a form, a client, or an application asks for one PDF. This converter gathers the pile into a single file, in the order you set, without sending any of it to a server.',
      'Picking a page size: choose Fit to image when the PDF is headed for a screen, since every page matches its picture and nothing gets padded. Choose A4 or Letter when the file will be printed or attached to a form, since uniform pages print cleanly and wide images turn sideways instead of shrinking into a corner.',
      'Working through this converter\'s family: <a href="/tools/jpg-to-pdf/">JPG to PDF</a> and <a href="/tools/webp-to-pdf/">WebP to PDF</a> are the same tool preset for other formats, <a href="/tools/image-to-pdf/">Image to PDF</a> takes any mix, and <a href="/tools/pdf-to-image/">PDF to Image</a> runs the trip in reverse. Your files stay on your device in all of them.',
    ],
  ],
  'webp' => [
    'name' => 'WebP to PDF',
    'title' => 'WebP to PDF Converter | Turn WebP Images into One PDF in Your Browser | Leave It to Bum Bum',
    'desc' => 'Free WebP to PDF converter that runs in your browser. Drop in WebP images, set the order, pick a page size, and download one PDF. No sign-up, and your images never leave your device.',
    'h1' => 'Free WebP to PDF Converter',
    'lede' => 'Your WebP images, gathered into one PDF. Bum Bum builds it right in your browser. Free, no sign-up needed.',
    'dropBold' => 'Drop your WebP images here',
    'accept' => 'image/webp,image/png,image/jpeg,.webp,.png,.jpg,.jpeg',
    'faq' => [
      ['Which image types can I use?', 'WebP first of all. PNG and JPG images work too and are placed in the same PDF. iPhone HEIC photos need the <a href="/tools/heic-to-jpg/">HEIC to JPG converter</a> first, since browsers cannot open HEIC on their own.'],
      ['How are WebP images placed in the PDF?', 'PDF cannot hold WebP data directly, so each WebP is decoded in your browser and placed losslessly, pixel for pixel, at full quality. The PDF looks exactly like the images you dropped in.'],
    ],
    'guide' => [
      'WebP images saved from websites pile up fast, and then a form or a client asks for one PDF, a format plenty of tools will not build from WebP at all. This converter gathers the pile into a single file, in the order you set, without sending any of it to a server.',
      'Picking a page size: choose Fit to image when the PDF is headed for a screen, since every page matches its picture and nothing gets padded. Choose A4 or Letter when the file will be printed or attached to a form, since uniform pages print cleanly and wide images turn sideways instead of shrinking into a corner.',
      'Working through this converter\'s family: <a href="/tools/jpg-to-pdf/">JPG to PDF</a> and <a href="/tools/png-to-pdf/">PNG to PDF</a> are the same tool preset for other formats, <a href="/tools/image-to-pdf/">Image to PDF</a> takes any mix, and <a href="/tools/pdf-to-image/">PDF to Image</a> runs the trip in reverse. Your files stay on your device in all of them.',
    ],
  ],
  'gif' => [
    'name' => 'GIF to PDF',
    'title' => 'GIF to PDF Converter | Turn GIF Images into One PDF in Your Browser | Leave It to Bum Bum',
    'desc' => 'Free GIF to PDF converter that runs in your browser. Drop in GIF images, set the order, pick a page size, and download one PDF. No sign-up, and your images never leave your device.',
    'h1' => 'Free GIF to PDF Converter',
    'lede' => 'Your GIFs, gathered into one PDF. Bum Bum builds it right in your browser. Free, no sign-up needed.',
    'dropBold' => 'Drop your GIF images here',
    'accept' => 'image/gif,image/png,image/jpeg,.gif,.png,.jpg,.jpeg',
    'faq' => [
      ['Which image types can I use?', 'GIF first of all. PNG and JPG images work too and are placed in the same PDF. iPhone HEIC photos need the <a href="/tools/heic-to-jpg/">HEIC to JPG converter</a> first, since browsers cannot open HEIC on their own.'],
      ['What happens to an animated GIF?', 'Each GIF becomes one still page showing its first frame, since PDF pages do not animate. When the motion is the point, the <a href="/tools/gif-to-mp4/">GIF to MP4 converter</a> keeps it moving as a video.'],
    ],
    'guide' => [
      'GIFs saved from chats, tickets, and old web pages pile up, and then someone asks for one tidy PDF. This converter gathers the pile into a single file, in the order you set, without sending any of it to a server. Animated GIFs land as a still of their first frame, since PDF pages hold stills.',
      'Picking a page size: choose Fit to image when the PDF is headed for a screen, since every page matches its picture and nothing gets padded. Choose A4 or Letter when the file will be printed or attached to a form, since uniform pages print cleanly and wide images turn sideways instead of shrinking into a corner.',
      'Working through this converter\'s family: <a href="/tools/jpg-to-pdf/">JPG to PDF</a> and <a href="/tools/png-to-pdf/">PNG to PDF</a> are the same tool preset for other formats, <a href="/tools/image-to-pdf/">Image to PDF</a> takes any mix, and <a href="/tools/pdf-to-image/">PDF to Image</a> runs the trip in reverse. Your files stay on your device in all of them.',
    ],
  ],
  'avif' => [
    'name' => 'AVIF to PDF',
    'title' => 'AVIF to PDF Converter | Turn AVIF Images into One PDF in Your Browser | Leave It to Bum Bum',
    'desc' => 'Free AVIF to PDF converter that runs in your browser. Drop in AVIF images, set the order, pick a page size, and download one PDF. No sign-up, and your images never leave your device.',
    'h1' => 'Free AVIF to PDF Converter',
    'lede' => 'Your AVIF images, gathered into one PDF. Bum Bum builds it right in your browser. Free, no sign-up needed.',
    'dropBold' => 'Drop your AVIF images here',
    'accept' => 'image/avif,image/png,image/jpeg,.avif,.png,.jpg,.jpeg',
    'faq' => [
      ['Which image types can I use?', 'AVIF first of all. PNG and JPG images work too and are placed in the same PDF. iPhone HEIC photos need the <a href="/tools/heic-to-jpg/">HEIC to JPG converter</a> first, since browsers cannot open HEIC on their own.'],
      ['How are AVIF images placed in the PDF?', 'PDF cannot hold AVIF data directly, so each AVIF is decoded in your browser and placed losslessly, pixel for pixel, at full quality. The PDF looks exactly like the images you dropped in.'],
    ],
    'guide' => [
      'AVIF is the newest image format going, and plenty of forms, clients, and older tools still refuse it outright. When the ask is one PDF, this converter gathers your AVIF images into a single file, in the order you set, without sending any of it to a server.',
      'Picking a page size: choose Fit to image when the PDF is headed for a screen, since every page matches its picture and nothing gets padded. Choose A4 or Letter when the file will be printed or attached to a form, since uniform pages print cleanly and wide images turn sideways instead of shrinking into a corner.',
      'Working through this converter\'s family: <a href="/tools/jpg-to-pdf/">JPG to PDF</a> and <a href="/tools/png-to-pdf/">PNG to PDF</a> are the same tool preset for other formats, <a href="/tools/image-to-pdf/">Image to PDF</a> takes any mix, and <a href="/tools/pdf-to-image/">PDF to Image</a> runs the trip in reverse. Your files stay on your device in all of them.',
    ],
  ],
  'bmp' => [
    'name' => 'BMP to PDF',
    'title' => 'BMP to PDF Converter | Turn BMP Images into One PDF in Your Browser | Leave It to Bum Bum',
    'desc' => 'Free BMP to PDF converter that runs in your browser. Drop in BMP images, set the order, pick a page size, and download one PDF. No sign-up, and your images never leave your device.',
    'h1' => 'Free BMP to PDF Converter',
    'lede' => 'Your BMP images, gathered into one PDF. Bum Bum builds it right in your browser. Free, no sign-up needed.',
    'dropBold' => 'Drop your BMP images here',
    'accept' => 'image/bmp,image/x-ms-bmp,image/png,image/jpeg,.bmp,.png,.jpg,.jpeg',
    'faq' => [
      ['Which image types can I use?', 'BMP first of all. PNG and JPG images work too and are placed in the same PDF. iPhone HEIC photos need the <a href="/tools/heic-to-jpg/">HEIC to JPG converter</a> first, since browsers cannot open HEIC on their own.'],
      ['How are BMP images placed in the PDF?', 'PDF cannot hold BMP data directly, so each BMP is decoded in your browser and placed losslessly, pixel for pixel, at full quality. The PDF looks exactly like the images you dropped in, and usually weighs far less than the BMPs did.'],
    ],
    'guide' => [
      'BMP files pile up from scanners, screenshots, and older Windows apps, and each one weighs a ton. When a form, a client, or an application asks for one PDF, this converter gathers the pile into a single file, in the order you set, without sending any of it to a server.',
      'Picking a page size: choose Fit to image when the PDF is headed for a screen, since every page matches its picture and nothing gets padded. Choose A4 or Letter when the file will be printed or attached to a form, since uniform pages print cleanly and wide images turn sideways instead of shrinking into a corner.',
      'Working through this converter\'s family: <a href="/tools/jpg-to-pdf/">JPG to PDF</a> and <a href="/tools/png-to-pdf/">PNG to PDF</a> are the same tool preset for other formats, <a href="/tools/image-to-pdf/">Image to PDF</a> takes any mix, and <a href="/tools/pdf-to-image/">PDF to Image</a> runs the trip in reverse. Your files stay on your device in all of them.',
    ],
  ],
];
$bbImgPdfMode = isset($bbImgPdfMode) && isset($bbImgPdfModes[$bbImgPdfMode]) ? $bbImgPdfMode : 'png';
$bbM = $bbImgPdfModes[$bbImgPdfMode];
$bbSlug = $bbImgPdfMode . '-to-pdf';
$bbName = $bbM['name'];
$bbFaqAll = [
  ['Do I need an account?', 'No. This converter is free and needs no sign-up. Drop your images in and download the PDF.'],
  ['Do my images upload anywhere?', 'No. The PDF is built right in your browser, on your device. Your images are never sent to Bum Bum or anyone else.'],
  $bbM['faq'][0],
  ['Can I change the page order?', 'Yes. Every image in the list has up and down buttons. The PDF follows the order you see, first image on page one.'],
  ['What page size should I pick?', 'Fit to image makes each page the size of its picture, which suits photos and scans. A4 and Letter make uniform pages for printing and forms, turning sideways for wide images so nothing gets cropped.'],
  $bbM['faq'][1],
];
$bbFaqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($bbFaqAll as $bbQa) { $bbFaqLd['mainEntity'][] = ['@type' => 'Question', 'name' => $bbQa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => preg_replace('/<[^>]+>/', '', $bbQa[1])]]; }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="format-detection" content="telephone=no,date=no,address=no,email=no"><title><?= htmlspecialchars($bbM['title']) ?></title>
<meta name="description" content="<?= htmlspecialchars($bbM['desc']) ?>">
<meta property="og:title" content="<?= htmlspecialchars($bbM['title']) ?>">
<meta property="og:description" content="<?= htmlspecialchars($bbM['desc']) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="https://leaveittobumbum.com/tools/<?= $bbSlug ?>/">
<meta property="og:image" content="https://leaveittobumbum.com/bum/og/<?= $bbSlug ?>.jpg">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="<?= htmlspecialchars($bbM['title']) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($bbM['desc']) ?>">
<meta name="twitter:image" content="https://leaveittobumbum.com/bum/og/<?= $bbSlug ?>.jpg">
<link rel="canonical" href="https://leaveittobumbum.com/tools/<?= $bbSlug ?>/">
<script type="application/ld+json">
<?= json_encode(['@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => $bbName, 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web', 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $bbM['desc'], 'url' => 'https://leaveittobumbum.com/tools/' . $bbSlug . '/'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?>
</script>
<script type="application/ld+json">
<?= json_encode($bbFaqLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) ?>
</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"<?= htmlspecialchars($bbName) ?> | Leave It to Bum Bum","speakable":{"@type":"SpeakableSpecification","cssSelector":["#faq summary","#faq details p"]}}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Toolbox","item":"https://leaveittobumbum.com/tools/"},{"@type":"ListItem","position":2,"name":"<?= htmlspecialchars($bbName) ?>","item":"https://leaveittobumbum.com/tools/<?= $bbSlug ?>/"}]}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"HowTo","name":"How to use <?= htmlspecialchars($bbName) ?>","description":"Turn images into one PDF in your browser.","step":[{"@type":"HowToStep","position":1,"name":"Drop your images into the converter."},{"@type":"HowToStep","position":2,"name":"Put the images in order with the up and down buttons."},{"@type":"HowToStep","position":3,"name":"Pick a page size: fit to image, A4, or Letter."},{"@type":"HowToStep","position":4,"name":"Build the PDF and download it. Your images never leave your device."}]}</script><link rel="stylesheet" href="/app.css?v=11"><link rel="icon" href="/bum/favicon-cat.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600..900&family=Nunito+Sans:wght@400;700;800;900&display=swap" rel="stylesheet"><?php require dirname(__DIR__, 2) . '/includes/analytics.php'; ?><style>
h1{font-family:Fraunces,Georgia,serif;font-weight:650;line-height:.98;letter-spacing:-.045em;margin:0 0 20px;font-size:clamp(2rem,5.2vw,4.5rem);max-width:none}.lede{max-width:none}
.dropzone{border:2px dashed #d9cdae;border-radius:14px;background:#fffdf8;padding:28px 20px;text-align:center;cursor:pointer;transition:border-color .15s;min-height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.dropzone:hover,.dropzone.over{border-color:#b3a37e;background:#fff}
.dropzone p{margin:6px 0}
.controls{display:flex;gap:14px;flex-wrap:wrap;margin-top:14px;align-items:end}
.controls label{font-weight:700;font-size:14px;display:block}
.controls select{padding:10px;border:1px solid #ddd1b8;border-radius:10px;font:inherit;background:#fff;margin-top:4px}
.btnrow{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;align-items:center}
.mini-btn{border:1px solid #ddd1b8;background:#fff;border-radius:999px;padding:6px 12px;font-weight:700;font-size:13px;cursor:pointer;color:inherit}
.mini-btn:disabled{opacity:.45;cursor:default}
.shell .button{box-shadow:0 2px 0 #2f2a22;font-weight:700}
.shell .button:active{transform:translateY(2px)}
.file-row{display:flex;gap:10px;align-items:center;border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08);border-radius:12px;background:#fff;padding:10px 12px;margin-top:10px;flex-wrap:wrap}
.file-row img.thumb{width:52px;height:52px;object-fit:cover;border-radius:8px;border:1px solid #e2d7bf}
.file-row .grow{flex:1;min-width:160px}
.file-row .meta{font-size:13px;opacity:.75}
.file-row .st{font-size:13px;font-weight:700}
.hc-status{font-size:13px;font-weight:700;margin-top:10px;min-height:18px}
.hc-status.error{color:#b3261e}
.hc-note{font-size:13px;opacity:.75;margin-top:8px}
section.panel{border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08)}
details{border-top:1px solid var(--line);padding:10px 0}details:last-child{border-bottom:1px solid var(--line)}summary{font-weight:800;cursor:pointer;list-style:none}summary::-webkit-details-marker{display:none}summary::before{content:"+ ";color:var(--accent,#b3541e)}details[open] summary::before{content:"- "}
</style></head>
<body><?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?><main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>$bbName]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?><p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/jpg-to-pdf.png" alt="<?= htmlspecialchars($bbName) ?>"><div><h1><?= htmlspecialchars($bbM['h1']) ?></h1><p class="lede bb-desc"><?= htmlspecialchars($bbM['lede']) ?></p></div></div>
<section class="panel" id="uploadPanel">
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Add images">
<p style="font-size:2rem;margin:0">🖼️</p>
<p><b><?= htmlspecialchars($bbM['dropBold']) ?></b> or click to pick them</p>
<p class="hc-note">As many as you like. Page one is the first image in the list.</p>
<input type="file" id="fileInput" accept="<?= htmlspecialchars($bbM['accept']) ?>" multiple hidden>
</div>
<div class="controls">
<div><label for="sizeSel">Page size</label><select id="sizeSel">
<option value="fit">Fit to image</option>
<option value="a4">A4 pages</option>
<option value="letter">Letter pages</option>
</select></div>
<div id="marginWrap" style="display:none"><label for="marginSel">Margin</label><select id="marginSel">
<option value="36">Small</option>
<option value="72">Comfortable</option>
<option value="0">None, fill the page</option>
</select></div>
</div>
<div id="fileList"></div>
<div class="btnrow">
<button type="button" class="button" id="buildBtn" disabled>Build my PDF</button>
<button type="button" class="mini-btn" id="clearBtn">Clear the list</button>
</div>
<p class="hc-status" id="statusLine" role="status"></p>
<p class="hc-note">Building runs on your device. A long list of big images can take a moment; the status line keeps you posted.</p>
</section>
<section class="panel" id="faq" aria-label="Frequently asked questions">
<h2>Questions, answered</h2>
<?php foreach ($bbFaqAll as $bbQa): ?><details><summary><?= htmlspecialchars($bbQa[0]) ?></summary><p><?= $bbQa[1] ?></p></details>
<?php endforeach; ?>
</section>
<section class="panel" aria-label="Guide">
<h2><?= htmlspecialchars($bbName) ?>, the short guide</h2>
<?php foreach ($bbM['guide'] as $bbP): ?><p><?= $bbP ?></p>
<?php endforeach; ?>
</section>
<?php $bbTool = $bbSlug; require dirname(__DIR__, 2) . '/includes/next-tasks.php'; ?>
</main><?php require dirname(__DIR__, 2) . '/includes/site-footer.php'; ?>
<script src="/tools/pdf-merger/vendor/pdf-lib.min.js"></script>
<script>
(function(){
"use strict";
var $=function(id){return document.getElementById(id);};
var items=[];
function fmtSize(n){if(n<1024)return n+" B";if(n<1048576)return (n/1024).toFixed(1)+" KB";return (n/1048576).toFixed(2)+" MB";}
function setStatus(msg,isErr){var s=$("statusLine");s.textContent=msg||"";s.className="hc-status"+(isErr?" error":"");}
function refresh(){$("buildBtn").disabled=!items.length;$("marginWrap").style.display=$("sizeSel").value==="fit"?"none":"";}
function render(){
  var list=$("fileList");list.textContent="";
  items.forEach(function(item,idx){
    var row=document.createElement("div");row.className="file-row";
    row.innerHTML='<img class="thumb" alt=""><div class="grow"><div><b></b></div><div class="meta"></div></div><span class="st"></span>';
    row.querySelector("b").textContent=item.name;
    row.querySelector(".meta").textContent=fmtSize(item.file.size);
    row.querySelector(".st").textContent="Page "+(idx+1);
    if(item.url)row.querySelector(".thumb").src=item.url;
    var up=document.createElement("button");up.type="button";up.className="mini-btn";up.textContent="↑";up.title="Move up";up.disabled=idx===0;
    var dn=document.createElement("button");dn.type="button";dn.className="mini-btn";dn.textContent="↓";dn.title="Move down";dn.disabled=idx===items.length-1;
    var rm=document.createElement("button");rm.type="button";rm.className="mini-btn";rm.textContent="Remove";
    up.addEventListener("click",function(){var t=items[idx-1];items[idx-1]=items[idx];items[idx]=t;render();});
    dn.addEventListener("click",function(){var t=items[idx+1];items[idx+1]=items[idx];items[idx]=t;render();});
    rm.addEventListener("click",function(){if(items[idx].url)URL.revokeObjectURL(items[idx].url);items.splice(idx,1);render();refresh();});
    row.appendChild(up);row.appendChild(dn);row.appendChild(rm);
    list.appendChild(row);
  });
}
function addFiles(list){
  var skipped=0;
  Array.prototype.forEach.call(list,function(file){
    if(!/^image\//i.test(file.type||"")&&!/\.(jpe?g|png|webp|gif|bmp|avif)$/i.test(file.name)){skipped++;return;}
    items.push({file:file,name:file.name,url:URL.createObjectURL(file)});
  });
  if(skipped)setStatus(skipped+" file"+(skipped>1?"s were":" was")+" skipped: only image files work here.",true);
  else if(list.length)setStatus("");
  render();refresh();
}
window.__bbCaptureHandoff=function(f){addFiles([f]);};
var dz=$("dropzone"),fi=$("fileInput");
dz.addEventListener("click",function(){fi.click();});
dz.addEventListener("keydown",function(e){if(e.key==="Enter"||e.key===" "){e.preventDefault();fi.click();}});
fi.addEventListener("change",function(){addFiles(fi.files);fi.value="";});
["dragover","dragenter"].forEach(function(ev){dz.addEventListener(ev,function(e){e.preventDefault();dz.classList.add("over");});});
["dragleave","drop"].forEach(function(ev){dz.addEventListener(ev,function(e){e.preventDefault();dz.classList.remove("over");});});
dz.addEventListener("drop",function(e){if(e.dataTransfer&&e.dataTransfer.files)addFiles(e.dataTransfer.files);});
$("sizeSel").addEventListener("change",refresh);
$("clearBtn").addEventListener("click",function(){
  items.forEach(function(i){if(i.url)URL.revokeObjectURL(i.url);});
  items=[];render();refresh();setStatus("");
});
async function embedFor(doc,file){
  var bytes=await file.arrayBuffer();
  var t=(file.type||"").toLowerCase();
  if(t==="image/png"||/\.png$/i.test(file.name)){try{return await doc.embedPng(bytes);}catch(e){}}
  if(t==="image/jpeg"||/\.jpe?g$/i.test(file.name)){try{return await doc.embedJpg(bytes);}catch(e){}}
  var bmp=await createImageBitmap(file);
  var c=document.createElement("canvas");c.width=bmp.width;c.height=bmp.height;
  c.getContext("2d").drawImage(bmp,0,0);
  var blob=await new Promise(function(r){c.toBlob(r,"image/png");});
  if(!blob)throw new Error("decode");
  return await doc.embedPng(await blob.arrayBuffer());
}
$("buildBtn").addEventListener("click",async function(){
  if(!items.length)return;
  var btn=$("buildBtn");btn.disabled=true;var old=btn.textContent;btn.textContent="Building...";
  try{
    var PDFLib=window.PDFLib;
    var doc=await PDFLib.PDFDocument.create();
    var mode=$("sizeSel").value;
    var margin=parseInt($("marginSel").value,10)||0;
    for(var k=0;k<items.length;k++){
      setStatus("Adding image "+(k+1)+" of "+items.length+"...");
      var img=await embedFor(doc,items[k].file);
      var page;
      if(mode==="fit"){
        var scale=Math.min(1,1200/Math.max(img.width,img.height));
        var w=img.width*scale,h=img.height*scale;
        page=doc.addPage([w,h]);
        page.drawImage(img,{x:0,y:0,width:w,height:h});
      }else{
        var dims=mode==="a4"?[595.28,841.89]:[612,792];
        var pw=dims[0],ph=dims[1];
        if(img.width>img.height){pw=dims[1];ph=dims[0];}
        page=doc.addPage([pw,ph]);
        var availW=pw-margin*2,availH=ph-margin*2;
        var s=Math.min(availW/img.width,availH/img.height);
        var dw=img.width*s,dh=img.height*s;
        page.drawImage(img,{x:(pw-dw)/2,y:(ph-dh)/2,width:dw,height:dh});
      }
    }
    var pdfBytes=await doc.save();
    var outName=items.length===1?items[0].name.replace(/\.[^.]+$/,"")+".pdf":"images.pdf";
    saveBlob(new Blob([pdfBytes],{type:"application/pdf"}),outName);
    setStatus("Your PDF is downloading: "+items.length+" image"+(items.length>1?"s":"")+", one per page.");
    if(window.BBDropStrip)window.BBDropStrip.show('jpg-to-pdf');
  }catch(e){setStatus("Building the PDF failed. One of the images may be damaged or in a format your browser cannot open; try removing it and building again.",true);}
  btn.disabled=false;btn.textContent=old;
});
function saveBlob(blob,name){var a=document.createElement("a");a.href=URL.createObjectURL(blob);a.download=name;document.body.appendChild(a);a.click();a.remove();setTimeout(function(){URL.revokeObjectURL(a.href);},4000);}
refresh();
})();
</script><script src="/tools/capture-handoff.js?v=20261026r5"></script><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
