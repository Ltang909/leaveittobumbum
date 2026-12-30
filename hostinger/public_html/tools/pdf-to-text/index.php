<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="format-detection" content="telephone=no,date=no,address=no,email=no"><title>PDF to Text | Pull the Words out of a PDF in Your Browser | Leave It to Bum Bum</title>
<meta name="description" content="Free PDF to text extractor that runs in your browser. Pull the words out of a PDF into plain text you can copy, search, or save as a .txt file. No sign-up, and your PDF never leaves your device.">
<meta property="og:title" content="PDF to Text | Pull the Words out of a PDF in Your Browser | Leave It to Bum Bum">
<meta property="og:description" content="Free PDF to text extractor that runs in your browser. Pull the words out of a PDF into plain text you can copy, search, or save as a .txt file. No sign-up, and your PDF never leaves your device.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://leaveittobumbum.com/tools/pdf-to-text/">
<meta property="og:image" content="https://leaveittobumbum.com/bum/og/pdf-to-text.jpg">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="PDF to Text | Pull the Words out of a PDF in Your Browser | Leave It to Bum Bum">
<meta name="twitter:description" content="Free PDF to text extractor that runs in your browser. Pull the words out of a PDF into plain text you can copy, search, or save as a .txt file. No sign-up, and your PDF never leaves your device.">
<meta name="twitter:image" content="https://leaveittobumbum.com/bum/og/pdf-to-text.jpg">
<link rel="canonical" href="https://leaveittobumbum.com/tools/pdf-to-text/">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "PDF to Text",
  "applicationCategory": "BusinessApplication",
  "operatingSystem": "Web",
  "offers": { "@type": "Offer", "price": "0", "priceCurrency": "USD" },
  "description": "Free PDF to text extractor that runs in your browser. Pull the words out of a PDF into plain text you can copy, search, or save as a .txt file. No sign-up, and your PDF never leaves your device.",
  "url": "https://leaveittobumbum.com/tools/pdf-to-text/"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    { "@type": "Question", "name": "Do I need an account?", "acceptedAnswer": { "@type": "Answer", "text": "No. This extractor is free and needs no sign-up. Drop your PDF in and copy the text out." } },
    { "@type": "Question", "name": "Does my PDF upload anywhere?", "acceptedAnswer": { "@type": "Answer", "text": "No. Extraction happens right in your browser, on your device. Your PDF is never sent to Bum Bum or anyone else, which matters for contracts, statements, and anything private." } },
    { "@type": "Question", "name": "Why did my scanned PDF come out empty?", "acceptedAnswer": { "@type": "Answer", "text": "A scan is a photograph of a page: it carries no text layer for an extractor to read. Scanned PDFs need OCR (optical character recognition) first, which reads the picture and builds the text. This tool extracts text that is already in the file." } },
    { "@type": "Question", "name": "What happens to the layout?", "acceptedAnswer": { "@type": "Answer", "text": "You get plain text with line breaks where the lines were. Columns, tables, and fancy positioning flatten into reading order, which is what you want for copying, searching, feeding an AI tool, or pasting into a document." } },
    { "@type": "Question", "name": "Can it open a password-protected PDF?", "acceptedAnswer": { "@type": "Answer", "text": "No. A locked PDF has to be unlocked by its owner first. If you know the password, open the file in a PDF reader, print or save it without protection, and extract from that copy." } },
    { "@type": "Question", "name": "Is there a page limit?", "acceptedAnswer": { "@type": "Answer", "text": "No set limit. Long PDFs extract page by page in your browser, so a very long book can take a little while; the text appears when the whole file is done." } }
  ]
}
</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"PDF to Text | Leave It to Bum Bum","speakable":{"@type":"SpeakableSpecification","cssSelector":["#faq summary","#faq details p"]}}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Toolbox","item":"https://leaveittobumbum.com/tools/"},{"@type":"ListItem","position":2,"name":"PDF to Text","item":"https://leaveittobumbum.com/tools/pdf-to-text/"}]}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"HowTo","name":"How to use PDF to Text","description":"Pull the text out of a PDF in your browser.","step":[{"@type":"HowToStep","position":1,"name":"Drop your PDF into the extractor."},{"@type":"HowToStep","position":2,"name":"Bum Bum reads every page right in your browser. Your PDF never leaves your device."},{"@type":"HowToStep","position":3,"name":"Copy the text, or download it as a .txt file."}]}</script><link rel="stylesheet" href="/app.css?v=11"><link rel="icon" href="/bum/favicon-cat.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600..900&family=Nunito+Sans:wght@400;700;800;900&display=swap" rel="stylesheet"><?php require dirname(__DIR__, 2) . '/includes/analytics.php'; ?><style>
h1{font-family:Fraunces,Georgia,serif;font-weight:650;line-height:.98;letter-spacing:-.045em;margin:0 0 20px;font-size:clamp(2rem,5.2vw,4.5rem);max-width:none}.lede{max-width:none}
.dropzone{border:2px dashed #d9cdae;border-radius:14px;background:#fffdf8;padding:28px 20px;text-align:center;cursor:pointer;transition:border-color .15s;min-height:220px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.dropzone:hover,.dropzone.over{border-color:#b3a37e;background:#fff}
.dropzone p{margin:6px 0}
.hidden{display:none!important}
.btnrow{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;align-items:center}
.mini-btn{border:1px solid #ddd1b8;background:#fff;border-radius:999px;padding:6px 12px;font-weight:700;font-size:13px;cursor:pointer;color:inherit}
.mini-btn:disabled{opacity:.45;cursor:default}
.shell .button{box-shadow:0 2px 0 #2f2a22;font-weight:700}
.shell .button:active{box-shadow:none;transform:translateY(2px)}
.file-row{display:flex;gap:10px;align-items:center;border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08);border-radius:12px;background:#fff;padding:10px 12px;margin-top:10px;flex-wrap:wrap}
.file-row .grow{flex:1;min-width:160px}
.file-row .meta{font-size:13px;opacity:.75}
.file-row .st{font-size:13px;font-weight:700}
.hc-status{font-size:13px;font-weight:700;margin-top:10px;min-height:18px}
.hc-status.error{color:#b3261e}
.hc-note{font-size:13px;opacity:.75;margin-top:8px}
#textOut{width:100%;min-height:320px;margin-top:14px;padding:12px;border:1px solid #ddd1b8;border-radius:10px;font:13px/1.55 ui-monospace,Menlo,Consolas,monospace;background:#fff;white-space:pre-wrap;box-sizing:border-box}
section.panel{border:1px solid #e2d7bf;box-shadow:0 2px 10px rgba(90,72,38,.08)}
details{border-top:1px solid var(--line);padding:10px 0}details:last-child{border-bottom:1px solid var(--line)}summary{font-weight:800;cursor:pointer;list-style:none}summary::-webkit-details-marker{display:none}summary::before{content:"+ ";color:var(--accent,#b3541e)}details[open] summary::before{content:"- "}
</style></head>
<body><?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?><main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>"PDF to Text"]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?><p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/pdf-merger.png" alt="PDF to Text"><div><h1>Free PDF to Text Extractor</h1><p class="lede bb-desc">The words, without the wrapper. Pull the text out of a PDF into plain text you can copy, search, or save, right in your browser.</p></div></div>
<section class="panel" id="uploadPanel">
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Add a PDF">
<p style="font-size:2rem;margin:0">🔤</p>
<p><b>Drop your PDF here</b> or click to pick it</p>
<p class="hc-note">One PDF at a time. Bum Bum reads every page and lines the words up below.</p>
<input type="file" id="fileInput" accept="application/pdf,.pdf" hidden>
</div>
<div id="fileList"></div>
<div id="outWrap" class="hidden">
<textarea id="textOut" readonly aria-label="Extracted text"></textarea>
<div class="btnrow">
<button type="button" class="button" id="dlBtn">Download as .txt</button>
<button type="button" class="mini-btn" id="copyBtn">Copy the text</button>
<button type="button" class="mini-btn" id="clearBtn">Clear</button>
</div>
</div>
<p class="hc-status" id="statusLine" role="status"></p>
<p class="hc-note">Extraction runs on your device. A scanned PDF is a photograph of text and comes out empty here; scans need OCR first.</p>
</section>
<section class="panel" id="faq" aria-label="Frequently asked questions">
<h2>Questions, answered</h2>
<details><summary>Do I need an account?</summary><p>No. This extractor is free and needs no sign-up. Drop your PDF in and copy the text out.</p></details>
<details><summary>Does my PDF upload anywhere?</summary><p>No. Extraction happens right in your browser, on your device. Your PDF is never sent to Bum Bum or anyone else, which matters for contracts, statements, and anything private.</p></details>
<details><summary>Why did my scanned PDF come out empty?</summary><p>A scan is a photograph of a page: it carries no text layer for an extractor to read. Scanned PDFs need OCR (optical character recognition) first, which reads the picture and builds the text. This tool extracts text that is already in the file.</p></details>
<details><summary>What happens to the layout?</summary><p>You get plain text with line breaks where the lines were. Columns, tables, and fancy positioning flatten into reading order, which is what you want for copying, searching, feeding an AI tool, or pasting into a document.</p></details>
<details><summary>Can it open a password-protected PDF?</summary><p>No. A locked PDF has to be unlocked by its owner first. If you know the password, open the file in a PDF reader, print or save it without protection, and extract from that copy.</p></details>
<details><summary>Is there a page limit?</summary><p>No set limit. Long PDFs extract page by page in your browser, so a very long book can take a little while; the text appears when the whole file is done.</p></details>
</section>
<section class="panel" aria-label="Guide">
<h2>PDF to Text, the short guide</h2>
<p>PDFs are built for looking, and the words inside them are often locked behind the looking. This extractor opens the file in your browser and lifts the text layer out, page by page, into plain text: the format every other tool on earth accepts. Contracts become searchable, statements become spreadsheet feed, and reports become something you can quote without retyping.</p>
<p>What plain text keeps and drops: the words, the order, and the line breaks survive. Fonts, columns, and table grids do not, because plain text has nowhere to put them. For most jobs, quoting, searching, summarizing, feeding an AI assistant, that trade is exactly right. When the layout itself is the point, the <a href="/tools/pdf-to-image/">PDF to Image</a> converter keeps each page as a picture instead.</p>
<p>Working through this extractor's family: <a href="/tools/rotate-pdf/">Rotate PDF</a> turns pages the right way up, <a href="/tools/split-pdf/">Split PDF</a> pulls pages out, <a href="/tools/pdf-merger/">PDF Merger</a> stitches PDFs together, and <a href="/tools/jpg-to-pdf/">JPG to PDF</a> runs the trip in reverse for pictures. Your files stay on your device in all of them.</p>
</section>
<?php $bbTool = 'pdf-to-text'; require dirname(__DIR__, 2) . '/includes/next-tasks.php'; ?>
</main><?php require dirname(__DIR__, 2) . '/includes/site-footer.php'; ?>
<script src="/tools/pdf-merger/vendor/pdf.min.js"></script>
<script>
(function(){
"use strict";
var $=function(id){return document.getElementById(id);};
var currentName="";
function fmtSize(n){if(n<1024)return n+" B";if(n<1048576)return (n/1024).toFixed(1)+" KB";return (n/1048576).toFixed(2)+" MB";}
function setStatus(msg,isErr){var s=$("statusLine");s.textContent=msg||"";s.className="hc-status"+(isErr?" error":"");}
pdfjsLib.GlobalWorkerOptions.workerSrc='/tools/pdf-merger/vendor/pdf.worker.min.js';
function pageText(tc){
  var lines=[],cur=null,lastY=null;
  tc.items.forEach(function(it){
    var y=Math.round(it.transform[5]);
    if(lastY===null||Math.abs(y-lastY)>2){cur=[];lines.push(cur);lastY=y;}
    cur.push(it.str);
  });
  return lines.map(function(l){return l.join(' ').replace(/\s+/g,' ').trim();}).filter(function(l){return l.length;}).join('\n');
}
async function addFile(file){
  if(!/\.pdf$/i.test(file.name)&&!/pdf/i.test(file.type||"")){setStatus("That is not a PDF. Drop a file ending in .pdf.",true);return;}
  currentName=file.name;
  $("outWrap").classList.add("hidden");$("textOut").value="";
  var list=$("fileList");list.textContent="";
  var row=document.createElement("div");row.className="file-row";
  row.innerHTML='<div class="grow"><div><b></b></div><div class="meta"></div></div><span class="st">Reading...</span>';
  row.querySelector("b").textContent=file.name;
  row.querySelector(".meta").textContent=fmtSize(file.size);
  list.appendChild(row);
  setStatus("Reading your PDF...");
  try{
    var buf=await file.arrayBuffer();
    var doc=await pdfjsLib.getDocument({data:buf}).promise;
    var parts=[];
    for(var p=1;p<=doc.numPages;p++){
      setStatus("Reading page "+p+" of "+doc.numPages+"...");
      var page=await doc.getPage(p);
      var tc=await page.getTextContent();
      var t=pageText(tc);
      parts.push("----- Page "+p+" -----\n"+t);
    }
    var all=parts.join("\n\n");
    var chars=all.replace(/----- Page \d+ -----\n/g,'').trim().length;
    row.querySelector(".st").textContent=doc.numPages+" page"+(doc.numPages===1?"":"s");
    if(chars===0){
      setStatus("That PDF has no text layer to extract. It is most likely a scan, a photograph of text, which needs OCR first.",true);
      return;
    }
    $("textOut").value=all;
    $("outWrap").classList.remove("hidden");
    setStatus("Done. "+doc.numPages+" page"+(doc.numPages===1?"":"s")+", about "+chars.toLocaleString()+" characters of text.");
    if(window.BBDropStrip)window.BBDropStrip.show('pdf-to-text');
  }catch(e){
    row.querySelector(".st").textContent="";
    setStatus("Bum Bum could not read that PDF. It may be password-protected or damaged.",true);
  }
}
window.__bbCaptureHandoff=function(f){addFile(f);};
var dz=$("dropzone"),fi=$("fileInput");
dz.addEventListener("click",function(){fi.click();});
dz.addEventListener("keydown",function(e){if(e.key==="Enter"||e.key===" "){e.preventDefault();fi.click();}});
fi.addEventListener("change",function(){if(fi.files.length)addFile(fi.files[0]);fi.value="";});
["dragover","dragenter"].forEach(function(ev){dz.addEventListener(ev,function(e){e.preventDefault();dz.classList.add("over");});});
["dragleave","drop"].forEach(function(ev){dz.addEventListener(ev,function(e){e.preventDefault();dz.classList.remove("over");});});
dz.addEventListener("drop",function(e){if(e.dataTransfer&&e.dataTransfer.files.length)addFile(e.dataTransfer.files[0]);});
$("dlBtn").addEventListener("click",function(){
  var blob=new Blob([$("textOut").value],{type:"text/plain;charset=utf-8"});
  var a=document.createElement("a");a.href=URL.createObjectURL(blob);a.download=(currentName.replace(/\.pdf$/i,"")||"pdf")+".txt";document.body.appendChild(a);a.click();a.remove();setTimeout(function(){URL.revokeObjectURL(a.href);},4000);
});
$("copyBtn").addEventListener("click",function(){
  var ta=$("textOut");ta.select();
  function done(){setStatus("Copied. The text is on your clipboard.");}
  if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(ta.value).then(done,function(){document.execCommand("copy");done();});}
  else{document.execCommand("copy");done();}
});
$("clearBtn").addEventListener("click",function(){$("fileList").textContent="";$("textOut").value="";$("outWrap").classList.add("hidden");setStatus("");});
})();
</script><script src="/tools/capture-handoff.js?v=20261026r5"></script><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
