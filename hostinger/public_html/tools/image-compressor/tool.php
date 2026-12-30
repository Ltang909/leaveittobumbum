<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject);
// Shared engine for Image Compressor and its preset pages.
// $bbCompressMode is the page slug: 'image-compressor' (picker), the
// format-locked 'compress-jpg' / 'compress-png' / 'compress-webp', or a
// target-size page 'compress-image-to-<n>kb' which binary-searches JPG
// quality (then dimensions) until the file fits the named size.
$bbStdFaq = [
  ['Do I need an account?', 'No. Compress as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Compress as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
  ['Do my images upload anywhere?', 'No. Your files never leave your device. Compression happens right in your browser.', 'No. Your files never leave your device. Compression happens right in your browser.'],
];
$bbModes = [
  'image-compressor' => [
    'name' => 'Image Compressor',
    'title' => 'Image Compressor | Compress JPG, PNG, and WebP in Your Browser | Leave It to Bum Bum',
    'desc' => 'Compress images in your browser. Smaller JPG, PNG, and WebP files with a quality slider and a size cap, and a before-and-after on every file. Files never leave your device. Free, no account needed.',
    'h1' => 'Image Compressor',
    'lede' => 'Big images, smaller files. Compress JPG, PNG, and WebP right in your browser.',
    'panel' => 'Pick some images',
    'dropBold' => 'Drop images here',
    'dropMeta' => 'JPG, PNG, WebP, GIF, BMP, and AVIF all work. Each file shows its size before and after.',
    'lockedMime' => '', 'targetKB' => 0,
    'howtoName' => 'How to use Image Compressor',
    'howtoDesc' => 'Shrink an image file in your browser.',
    'howtoSteps' => ['Drop an image into Image Compressor.', 'Pick the output format and set the quality slider.', 'Bum Bum compresses it right in your browser; your file never leaves your device.', 'Check the before-and-after sizes and download the smaller file.'],
    'faq' => [
      ['Which lever shrinks a file most?', 'Format first: a photo saved as WebP or JPG beats PNG by a mile. Quality second: 80 to 90% is the sweet spot where files shrink a lot and pictures look the same. Dimensions third: an image twice as wide carries roughly four times the pixels.', 'Which lever shrinks a file most? Format first: a photo saved as WebP or JPG beats PNG by a mile. Quality second: 80 to 90% is the sweet spot where files shrink a lot and pictures look the same. Dimensions third: an image twice as wide carries roughly four times the pixels.'],
      ['Can I compress a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'Compressing images, the short guide',
    'guide' => [
      ['How it works here', 'Your image is re-encoded in your browser at the quality you pick, optionally capped at a maximum width, and handed back smaller. Nothing uploads: there is no server copy of your picture, ever. Every result shows the size before and after, so you can see exactly what the trade bought.'],
      ['The honest trade', 'Compression is a trade between bytes and detail. At 85 to 90% quality the file often halves while the picture looks untouched. Push lower only when the destination is small on screen, like a thumbnail or an email inline image. Keep the original as your master; compress fresh copies from it.'],
      ['Preset pages', 'The common jobs have their own pages with the choice already made: <a href="/tools/compress-jpg/">Compress JPG</a>, <a href="/tools/compress-png/">Compress PNG</a>, <a href="/tools/compress-webp/">Compress WebP</a>, and the target-size pages <a href="/tools/compress-image-to-100kb/">Compress Image to 100KB</a>, <a href="/tools/compress-image-to-200kb/">200KB</a>, <a href="/tools/compress-image-to-500kb/">500KB</a>, and <a href="/tools/compress-image-to-1mb/">1MB</a>. Resizing instead? The <a href="/tools/resize-image/">Image Resizer</a> changes dimensions. Converting formats? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.'],
    ],
  ],
  'compress-jpg' => [
    'name' => 'Compress JPG',
    'title' => 'Compress JPG | Shrink JPG Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Compress JPG images in your browser. Set the quality, see the size before and after, and download a smaller JPG. Files never leave your device. Free, no account needed.',
    'h1' => 'Compress JPG',
    'lede' => 'Smaller JPGs, same pictures. Compress them right in your browser.',
    'panel' => 'Pick some JPGs',
    'dropBold' => 'Drop JPG images here',
    'dropMeta' => 'JPGs come in, smaller JPGs go out. Other image types work too and also come out as JPG.',
    'lockedMime' => 'image/jpeg', 'targetKB' => 0,
    'howtoName' => 'How to compress a JPG',
    'howtoDesc' => 'Shrink a JPG file in your browser.',
    'howtoSteps' => ['Drop a JPG image into the compressor.', 'Set the quality slider. Lower means a smaller file.', 'Bum Bum compresses it right in your browser; your file never leaves your device.', 'Check the before-and-after sizes and download the smaller JPG.'],
    'faq' => [
      ['How much smaller will my JPG get?', 'It depends on the starting quality. A JPG saved at maximum quality often halves at 85% and quarters at 70%, looking the same on screen. A JPG that was already compressed hard has less left to give.', 'How much smaller will my JPG get? It depends on the starting quality. A JPG saved at maximum quality often halves at 85% and quarters at 70%, looking the same on screen. A JPG that was already compressed hard has less left to give.'],
      ['Will the picture look worse?', 'At 85 to 90%, no visible change for photos. Text and sharp edges show it first, so screenshots with small text deserve a higher setting.', 'Will the picture look worse? At 85 to 90%, no visible change for photos. Text and sharp edges show it first, so screenshots with small text deserve a higher setting.'],
      ['Can I compress a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'Compressing JPGs, the short guide',
    'guide' => [
      ['How it works here', 'Your JPG is re-encoded in your browser at the quality you pick and handed back smaller. Nothing uploads. Every result shows the size before and after, so the trade is never a guess.'],
      ['Hitting a size limit?', 'Upload forms and email caps name a number, and the target-size pages aim straight at it: <a href="/tools/compress-image-to-100kb/">Compress Image to 100KB</a>, <a href="/tools/compress-image-to-200kb/">200KB</a>, <a href="/tools/compress-image-to-500kb/">500KB</a>, and <a href="/tools/compress-image-to-1mb/">1MB</a>. They adjust quality, and dimensions when needed, until the file fits.'],
      ['The rest of the family', 'The <a href="/tools/image-compressor/">Image Compressor</a> handles any format with a picker. Siblings: <a href="/tools/compress-png/">Compress PNG</a> and <a href="/tools/compress-webp/">Compress WebP</a>. Shrinking dimensions instead? The <a href="/tools/resize-image/">Image Resizer</a> changes the size in pixels, and the <a href="/tools/image-converter/">Image Converter</a> changes the format.'],
    ],
  ],
  'compress-png' => [
    'name' => 'Compress PNG',
    'title' => 'Compress PNG | Shrink PNG Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Compress PNG images in your browser. Trim oversized PNGs by scaling dimensions and re-encoding cleanly, with the size before and after on every file. Files never leave your device. Free, no account needed.',
    'h1' => 'Compress PNG',
    'lede' => 'Heavy PNGs, lighter files. Compress them right in your browser.',
    'panel' => 'Pick some PNGs',
    'dropBold' => 'Drop PNG images here',
    'dropMeta' => 'PNGs come in, smaller PNGs go out. Other image types work too and also come out as PNG.',
    'lockedMime' => 'image/png', 'targetKB' => 0,
    'howtoName' => 'How to compress a PNG',
    'howtoDesc' => 'Shrink a PNG file in your browser.',
    'howtoSteps' => ['Drop a PNG image into the compressor.', 'Pick a dimension scale. Full size keeps every pixel; smaller scales shrink the file a lot.', 'Bum Bum compresses it right in your browser; your file never leaves your device.', 'Check the before-and-after sizes and download the smaller PNG.'],
    'faq' => [
      ['Why is PNG compression different?', 'PNG is lossless: it keeps every pixel, so there is no quality dial to turn. The honest levers are dimensions (a half-width PNG carries a quarter of the pixels) and clean re-encoding. Anyone promising 90% smaller PNGs at full size is selling something.', 'Why is PNG compression different? PNG is lossless: it keeps every pixel, so there is no quality dial to turn. The honest levers are dimensions (a half-width PNG carries a quarter of the pixels) and clean re-encoding. Anyone promising a tiny PNG at full size with every pixel kept is selling something.'],
      ['What if I need a much smaller file?', 'Convert the format. A photo-style PNG usually lands at a tenth of the size as JPG or WebP at 90% quality. The Image Converter makes that trip, and the target-size pages hit a named limit.', 'What if I need a much smaller file? Convert the format. A photo-style PNG usually lands at a tenth of the size as <a href="/tools/png-to-jpg/">JPG</a> or <a href="/tools/png-to-webp/">WebP</a> at 90% quality, and the <a href="/tools/compress-image-to-100kb/">target-size pages</a> hit a named limit.'],
      ['Can I compress a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'Compressing PNGs, the short guide',
    'guide' => [
      ['How it works here', 'Your PNG is re-encoded in your browser at the dimension scale you pick and handed back smaller, pixel-perfect at its new size. Nothing uploads. Every result shows the size before and after.'],
      ['Picking a scale', 'Most PNGs are far bigger than the slot they fill: a 2400-pixel screenshot shown at 800 pixels is carrying nine times the pixels anyone sees. Half scale is the sweet spot for web use; quarter scale suits thumbnails and previews.'],
      ['The rest of the family', 'The <a href="/tools/image-compressor/">Image Compressor</a> handles any format with a picker. Siblings: <a href="/tools/compress-jpg/">Compress JPG</a> and <a href="/tools/compress-webp/">Compress WebP</a>. Target-size pages: <a href="/tools/compress-image-to-100kb/">100KB</a>, <a href="/tools/compress-image-to-200kb/">200KB</a>, <a href="/tools/compress-image-to-500kb/">500KB</a>, <a href="/tools/compress-image-to-1mb/">1MB</a>. Resizing on its own lives in the <a href="/tools/resize-image/">Image Resizer</a>.'],
    ],
  ],
  'compress-webp' => [
    'name' => 'Compress WebP',
    'title' => 'Compress WebP | Shrink WebP Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Compress WebP images in your browser. Set the quality, see the size before and after, and download a smaller WebP for your website. Files never leave your device. Free, no account needed.',
    'h1' => 'Compress WebP',
    'lede' => 'Smaller WebPs for faster pages. Compress them right in your browser.',
    'panel' => 'Pick some WebPs',
    'dropBold' => 'Drop WebP images here',
    'dropMeta' => 'WebPs come in, smaller WebPs go out. Other image types work too and also come out as WebP.',
    'lockedMime' => 'image/webp', 'targetKB' => 0,
    'howtoName' => 'How to compress a WebP',
    'howtoDesc' => 'Shrink a WebP file in your browser.',
    'howtoSteps' => ['Drop a WebP image into the compressor.', 'Set the quality slider. Lower means a smaller file.', 'Bum Bum compresses it right in your browser; your file never leaves your device.', 'Check the before-and-after sizes and download the smaller WebP.'],
    'faq' => [
      ['How much smaller will my WebP get?', 'WebP starts out efficient, so the gains are modest unless the file was saved at maximum quality. Dropping to 80% often trims a quarter to a half, and capping the width helps more on oversized images.', 'How much smaller will my WebP get? WebP starts out efficient, so the gains are modest unless the file was saved at maximum quality. Dropping to 80% often trims a quarter to a half, and capping the width helps more on oversized images.'],
      ['Does WebP keep transparency?', 'Yes. See-through areas stay see-through when a WebP is compressed here.', 'Yes. See-through areas stay see-through when a WebP is compressed here.'],
      ['Can I compress a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'Compressing WebPs, the short guide',
    'guide' => [
      ['How it works here', 'Your WebP is re-encoded in your browser at the quality you pick, optionally capped at a maximum width, and handed back smaller. Nothing uploads. Every result shows the size before and after.'],
      ['Where the real wins are', 'Quality trims the fat; dimensions cut the bone. A hero image saved at 3000 pixels wide and displayed at 1200 is mostly waste, and capping the width to the slot it fills beats any quality setting. The <a href="/tools/resize-image/">Image Resizer</a> does dimensions on their own when you want exact pixels.'],
      ['The rest of the family', 'The <a href="/tools/image-compressor/">Image Compressor</a> handles any format with a picker. Siblings: <a href="/tools/compress-jpg/">Compress JPG</a> and <a href="/tools/compress-png/">Compress PNG</a>. Target-size pages: <a href="/tools/compress-image-to-100kb/">100KB</a>, <a href="/tools/compress-image-to-200kb/">200KB</a>, <a href="/tools/compress-image-to-500kb/">500KB</a>, <a href="/tools/compress-image-to-1mb/">1MB</a>.'],
    ],
  ],
  'compress-avif' => [
    'name' => 'Compress AVIF',
    'title' => 'Compress AVIF | Shrink AVIF Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Compress AVIF images in your browser. Set the quality, see the size before and after, and download a smaller AVIF for your website. Files never leave your device. Free, no account needed.',
    'h1' => 'Compress AVIF',
    'lede' => 'Smaller AVIFs for faster pages. Compress them right in your browser.',
    'panel' => 'Pick some AVIFs',
    'dropBold' => 'Drop AVIF images here',
    'dropMeta' => 'AVIFs come in, smaller AVIFs go out. Other image types work too and also come out as AVIF.',
    'lockedMime' => 'image/avif', 'targetKB' => 0,
    'howtoName' => 'How to compress an AVIF',
    'howtoDesc' => 'Shrink an AVIF file in your browser.',
    'howtoSteps' => ['Drop an AVIF image into the compressor.', 'Set the quality slider. Lower means a smaller file.', 'Bum Bum compresses it right in your browser; your file never leaves your device.', 'Check the before-and-after sizes and download the smaller AVIF.'],
    'faq' => [
      ['How much smaller will my AVIF get?', 'AVIF starts out the most efficient format going, so the gains are modest unless the file was saved at maximum quality. Dropping the quality still trims real bytes, and capping the width helps more on oversized images.', 'How much smaller will my AVIF get? AVIF starts out the most efficient format going, so the gains are modest unless the file was saved at maximum quality. Dropping the quality still trims real bytes, and capping the width helps more on oversized images.'],
      ['Does AVIF keep transparency?', 'Yes. See-through areas stay see-through when an AVIF is compressed here.', 'Yes. See-through areas stay see-through when an AVIF is compressed here.'],
      ['Which browsers can write AVIF?', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the compressor will say so; Compress WebP is the fallback every browser can write.', 'Which browsers can write AVIF? Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the compressor will say so; <a href="/tools/compress-webp/">Compress WebP</a> is the fallback every browser can write.'],
      ['Can I compress a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'Compressing AVIFs, the short guide',
    'guide' => [
      ['How it works here', 'Your AVIF is re-encoded in your browser at the quality you pick, optionally capped at a maximum width, and handed back smaller. Nothing uploads. Every result shows the size before and after.'],
      ['Where the real wins are', 'Quality trims the fat; dimensions cut the bone. A hero image saved at 3000 pixels wide and displayed at 1200 is mostly waste, and capping the width to the slot it fills beats any quality setting. The <a href="/tools/resize-image/">Image Resizer</a> does dimensions on their own when you want exact pixels.'],
      ['The rest of the family', 'The <a href="/tools/image-compressor/">Image Compressor</a> handles any format with a picker. Siblings: <a href="/tools/compress-jpg/">Compress JPG</a>, <a href="/tools/compress-png/">Compress PNG</a>, and <a href="/tools/compress-webp/">Compress WebP</a>. Target-size pages: <a href="/tools/compress-image-to-100kb/">100KB</a>, <a href="/tools/compress-image-to-200kb/">200KB</a>, <a href="/tools/compress-image-to-500kb/">500KB</a>, <a href="/tools/compress-image-to-1mb/">1MB</a>.'],
    ],
  ],

];
foreach ([20, 50, 100, 200, 500, 1024, 2048] as $bbKb) {
  $bbLabel = $bbKb === 1024 ? '1MB' : ($bbKb === 2048 ? '2MB' : $bbKb . 'KB');
  $bbSlugT = 'compress-image-to-' . strtolower($bbLabel);
  $bbModes[$bbSlugT] = [
    'name' => 'Compress Image to ' . $bbLabel,
    'title' => 'Compress Image to ' . $bbLabel . ' | Shrink Images to a Set Size in Your Browser | Leave It to Bum Bum',
    'desc' => 'Compress an image to ' . $bbLabel . ' or under, right in your browser. Bum Bum adjusts quality, and dimensions when needed, until the file fits. Files never leave your device. Free, no account needed.',
    'h1' => 'Compress Image to ' . $bbLabel,
    'lede' => 'Got a form that wants ' . $bbLabel . ' or under? Drop the image in and Bum Bum shrinks it until it fits.',
    'panel' => 'Pick an image',
    'dropBold' => 'Drop images here',
    'dropMeta' => 'JPG, PNG, WebP, and friends come in. Files that fit ' . $bbLabel . ' go out, as JPG.',
    'lockedMime' => 'image/jpeg', 'targetKB' => $bbKb,
    'howtoName' => 'How to compress an image to ' . $bbLabel,
    'howtoDesc' => 'Shrink an image until it fits a ' . $bbLabel . ' limit, in your browser.',
    'howtoSteps' => ['Drop an image into the compressor.', 'Bum Bum tries quality settings, then smaller dimensions, until the file fits ' . $bbLabel . '.', 'All of it happens right in your browser; your file never leaves your device.', 'Download the JPG that fits.'],
    'faq' => [
      ['Why does the output come out as JPG?', 'JPG gives the finest control over file size: small quality steps make small size steps, which is how the compressor lands just under a limit. PNG cannot be tuned that way, and WebP support in upload forms is still patchy.', 'Why does the output come out as JPG? JPG gives the finest control over file size: small quality steps make small size steps, which is how the compressor lands just under a limit. PNG cannot be tuned that way, and WebP support in upload forms is still patchy.'],
      ['What if my image is already under ' . $bbLabel . '?', 'Then it barely changes: the compressor keeps the quality high and hands back a JPG at nearly the same size. No shrinking for shrinking\'s sake.', 'What if my image is already under ' . $bbLabel . '? Then it barely changes: the compressor keeps the quality high and hands back a JPG at nearly the same size.'],
      ['Will the picture look worse?', 'Only as much as the limit demands. The compressor starts at high quality and steps down gently, shrinking dimensions only when quality alone cannot reach ' . $bbLabel . '. Most photos arrive looking the same.', 'Will the picture look worse? Only as much as the limit demands. The compressor starts at high quality and steps down gently, shrinking dimensions only when quality alone cannot reach ' . $bbLabel . '. Most photos arrive looking the same.'],
      ['Can I compress a batch?', 'Yes, up to 20 images at a time. Each one is fitted to the limit on its own.', 'Yes, up to 20 images at a time. Each one is fitted to the limit on its own.'],
    ],
    'guideTitle' => 'Compressing to ' . $bbLabel . ', the short guide',
    'guide' => [
      ['How it works here', 'The compressor encodes your image as JPG at a spread of quality settings, picks the best one that fits ' . $bbLabel . ', and only shrinks the dimensions when quality alone cannot get there. Your file never leaves your device while any of that happens.'],
      ['Why forms set these limits', 'Application portals, marketplaces, and email systems cap uploads to keep their storage and pages fast. The cap is about bytes, and bytes are negotiable: the same photo can weigh 4 MB or 90 KB depending on how it is saved. This page does the negotiating for you.'],
      ['Other sizes and tools', 'Other target sizes: <a href="/tools/compress-image-to-20kb/">20KB</a>, <a href="/tools/compress-image-to-50kb/">50KB</a>, <a href="/tools/compress-image-to-100kb/">100KB</a>, <a href="/tools/compress-image-to-200kb/">200KB</a>, <a href="/tools/compress-image-to-500kb/">500KB</a>, <a href="/tools/compress-image-to-1mb/">1MB</a>, and <a href="/tools/compress-image-to-2mb/">2MB</a>. The <a href="/tools/image-compressor/">Image Compressor</a> gives you the quality slider yourself, and <a href="/tools/compress-jpg/">Compress JPG</a>, <a href="/tools/compress-png/">Compress PNG</a>, and <a href="/tools/compress-webp/">Compress WebP</a> are preset by format. The <a href="/tools/resize-image/">Image Resizer</a> changes dimensions on their own.'],
    ],
  ];
}
$bbSlug = isset($bbCompressMode) && isset($bbModes[$bbCompressMode]) ? $bbCompressMode : 'image-compressor';
$bbM = $bbModes[$bbSlug];
$bbLocked = $bbM['lockedMime'] !== '';
$bbUrl = 'https://leaveittobumbum.com/tools/' . $bbSlug . '/';
$bbFaqAll = array_merge($bbStdFaq, $bbM['faq']);
$bbFaqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($bbFaqAll as $bbQa) { $bbFaqLd['mainEntity'][] = ['@type' => 'Question', 'name' => $bbQa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $bbQa[1]]]; }
$bbHowSteps = [];
foreach ($bbM['howtoSteps'] as $bbI => $bbStep) { $bbHowSteps[] = ['@type' => 'HowToStep', 'position' => $bbI + 1, 'name' => $bbStep]; }
$bbDstName = $bbM['targetKB'] > 0 ? 'JPG under ' . ($bbM['targetKB'] === 1024 ? '1MB' : $bbM['targetKB'] . 'KB') : ($bbM['lockedMime'] === 'image/png' ? 'PNG' : ($bbM['lockedMime'] === 'image/webp' ? 'WebP' : ($bbM['lockedMime'] === 'image/avif' ? 'AVIF' : 'JPG')));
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
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'HowTo', 'name' => $bbM['howtoName'], 'description' => $bbM['howtoDesc'], 'step' => $bbHowSteps], JSON_UNESCAPED_SLASHES) ?></script><link rel="stylesheet" href="/app.css?v=11"><link rel="icon" href="/bum/favicon-cat.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600..900&family=Nunito+Sans:wght@400;700;800;900&display=swap" rel="stylesheet"><?php require dirname(__DIR__, 2) . '/includes/analytics.php'; ?><style>
h1{font-family:Fraunces,Georgia,serif;font-weight:650;line-height:.98;letter-spacing:-.045em;margin:0 0 20px;font-size:clamp(2rem,5.2vw,4.5rem);max-width:none}.lede{max-width:none}
.dropzone{border:2px dashed #d9cdae;border-radius:14px;background:#fffdf8;padding:28px 20px;text-align:center;cursor:pointer;transition:border-color .15s;min-height:500px;display:flex;flex-direction:column;align-items:center;justify-content:center}
@media(max-width:860px){.dropzone{min-height:360px}}
.dropzone:hover,.dropzone.over{border-color:#b3a37e;background:#fff}
.dropzone p{margin:6px 0}
.btnrow{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;align-items:center}
.controls{display:grid;gap:12px;margin-top:14px}
@media(min-width:760px){.controls{grid-template-columns:1fr 1fr}}
.controls label{font-weight:700;font-size:14px;display:block}
.controls select,.controls input[type=text]{width:100%;padding:10px;border:1px solid #ddd1b8;border-radius:10px;font:inherit;background:#fff;margin-top:4px}
.controls select:focus{border-color:#b3a37e;box-shadow:0 0 0 3px rgba(179,163,126,.18);outline:none}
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
@media (max-width:860px){main.shell{display:flex;flex-direction:column}main.shell>p.lede.bb-desc{order:40}main.shell>section#faq{order:50}main.shell>section[aria-label="More tiny tools"]{order:60}main.shell>section[aria-label="Guide"]{order:70}}
</style></head><body><?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?><main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>$bbM['name']]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?><p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/image-converter.png" alt="<?= htmlspecialchars($bbM['name']) ?>"><div><h1><?= htmlspecialchars($bbM['h1']) ?></h1><p class="lede bb-desc"><?= htmlspecialchars($bbM['lede']) ?></p></div></div>
<?php if (!$user && !$isGuest): ?><section class="panel"><h2>Sign in to compress images</h2><a class="button" href="/account/?next=<?= urlencode('/tools/' . $bbSlug . '/') ?>">Sign in or create an account</a></section>
<?php else: ?>

<section class="panel" id="uploadPanel">
<h2><?= htmlspecialchars($bbM['panel']) ?></h2>
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Choose image files">
<p style="font-size:40px;margin:0">🗜️</p>
<p><b><?= htmlspecialchars($bbM['dropBold']) ?></b>, or pick them below. Several at once works.</p>
<p class="meta" style="font-size:13px;opacity:.75"><?= htmlspecialchars($bbM['dropMeta']) ?></p>
</div>
<input type="file" id="fileInput" accept="image/*" multiple class="hidden">
<div class="btnrow"><button type="button" class="button secondary" id="btnPick">Choose images</button></div>
<div class="controls">
<?php if ($bbM['targetKB'] > 0): ?><div><label>Output</label><p style="margin:6px 0 0;font-weight:800"><?= htmlspecialchars($bbDstName) ?></p><p class="time-hint">Bum Bum adjusts quality first, then dimensions, until the file fits. No settings to guess.</p></div>
<div><label>Why JPG?</label><p class="time-hint" style="margin-top:6px">JPG size can be tuned in fine steps, which is how the file lands just under the limit.</p></div>
<?php elseif (!$bbLocked): ?><div><label>Save as<select id="formatSel"><option value="image/jpeg">JPG: smallest for photos</option><option value="image/webp">WebP: smallest for websites</option><option value="image/png">PNG: keeps every pixel</option></select></label></div>
<div id="qualityWrap"><label>Quality: <span id="qualityVal">85</span>%<input type="range" id="qualityRange" min="10" max="100" step="5" value="85"></label><p class="time-hint">PNG ignores quality and stays lossless; use the size cap to shrink a PNG.</p></div>
<?php else: ?><div><label>Save as</label><p style="margin:6px 0 0;font-weight:800"><?= htmlspecialchars($bbDstName) ?></p><p class="time-hint">Preset by this page. The <a href="/tools/image-compressor/">Image Compressor</a> lets you pick any format.</p></div>
<?php if ($bbM['lockedMime'] === 'image/png'): ?><div><label>Dimension scale<select id="scaleSel"><option value="1">Full size: clean re-encode only</option><option value="0.75">75%: a gentle trim</option><option value="0.5" selected>50%: the sweet spot</option><option value="0.25">25%: thumbnails and previews</option></select></label><p class="time-hint">PNG has no quality dial; smaller dimensions are how a PNG gets smaller.</p></div>
<?php else: ?><div id="qualityWrap"><label>Quality: <span id="qualityVal">85</span>%<input type="range" id="qualityRange" min="10" max="100" step="5" value="85"></label><p class="time-hint">Higher keeps more detail. Lower makes a smaller file.</p></div>
<?php endif; ?>
<?php endif; ?>
<?php if ($bbM['targetKB'] === 0): ?><div><label>Max width<select id="widthSel"><option value="0">Keep original width</option><option value="2560">2560 px</option><option value="1920">1920 px</option><option value="1600">1600 px</option><option value="1280">1280 px</option><option value="1024">1024 px</option><option value="800">800 px</option></select></label><p class="time-hint">Capping the width is the biggest shrink of all when the original is oversized.</p></div>
<?php endif; ?>
</div>
<div class="btnrow"><button type="button" class="button hidden" id="convertBtn">Compress</button><button type="button" class="button secondary hidden" id="clearBtn">Clear</button></div>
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
<h2 style="margin-top:0"><?= htmlspecialchars($bbM['guideTitle']) ?></h2>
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
var MODE=<?php echo json_encode(['slug' => $bbSlug, 'lockedMime' => $bbM['lockedMime'], 'targetKB' => (int) $bbM['targetKB']]); ?>;
var METER_ENDPOINT='/api/tools/image-converter.php';
var files=[], results={}, running=false;
var dropzone=document.getElementById('dropzone'), fileInput=document.getElementById('fileInput');
var convertBtn=document.getElementById('convertBtn'), clearBtn=document.getElementById('clearBtn');
var convProgress=document.getElementById('convProgress'), barFill=document.getElementById('barFill'), progText=document.getElementById('progText'), convError=document.getElementById('convError'), resultList=document.getElementById('resultList');
var formatSel=document.getElementById('formatSel'), qualityRange=document.getElementById('qualityRange'), qualityVal=document.getElementById('qualityVal'), qualityWrap=document.getElementById('qualityWrap'), widthSel=document.getElementById('widthSel'), scaleSel=document.getElementById('scaleSel');
function fmtBytes(n){if(n<1024)return n+' B';if(n<1024*1024)return (n/1024).toFixed(1)+' KB';return (n/(1024*1024)).toFixed(2)+' MB';}
function baseName(name){return name.replace(/\.[^.]+$/,'');}
function mimeExt(m){return m==='image/png'?'.png':(m==='image/webp'?'.webp':'.jpg');}
function selectedMime(){if(MODE.lockedMime)return MODE.lockedMime;return formatSel?formatSel.value:'image/jpeg';}
function selectedQuality(){return qualityRange?parseInt(qualityRange.value,10)/100:0.85;}
function syncQualityVisibility(){if(!qualityWrap)return;qualityWrap.style.display=(!MODE.lockedMime&&formatSel&&formatSel.value==='image/png')?'none':'';}
if(formatSel)formatSel.addEventListener('change',syncQualityVisibility);
if(qualityRange)qualityRange.addEventListener('input',function(){if(qualityVal)qualityVal.textContent=qualityRange.value;});
syncQualityVisibility();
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
function encodeAt(img,mime,quality,scale){
  var w=Math.max(1,Math.round((img.width||img.naturalWidth)*scale)), h=Math.max(1,Math.round((img.height||img.naturalHeight)*scale));
  var c=document.createElement('canvas');c.width=w;c.height=h;
  var ctx=c.getContext('2d');
  if(mime==='image/jpeg'){ctx.fillStyle='#ffffff';ctx.fillRect(0,0,w,h);}
  ctx.drawImage(img,0,0,w,h);
  return new Promise(function(res){c.toBlob(function(b){res(b);},mime,quality);});
}
function maxScale(img){
  if(!widthSel)return 1;
  var cap=parseInt(widthSel.value,10)||0;
  var w=img.width||img.naturalWidth;
  return cap>0&&w>cap?cap/w:1;
}
async function fitTarget(img,targetBytes){
  var lo=0.3,hi=0.95,best=null,last=null,i,q,b;
  for(i=0;i<7;i++){q=(lo+hi)/2;b=await encodeAt(img,'image/jpeg',q,1);if(!b)break;last=b;if(b.size<=targetBytes){best=b;lo=q;}else{hi=q;}}
  if(best)return best;
  var scales=[0.8,0.65,0.5,0.4,0.3,0.22,0.15];
  for(var s=0;s<scales.length;s++){
    b=await encodeAt(img,'image/jpeg',0.82,scales[s]);
    if(b&&b.size<=targetBytes){
      lo=0.3;hi=0.82;best=b;
      for(i=0;i<5;i++){q=(lo+hi)/2;var b2=await encodeAt(img,'image/jpeg',q,scales[s]);if(!b2)break;if(b2.size<=targetBytes){best=b2;lo=q;}else{hi=q;}}
      return best;
    }
    if(b)last=b;
  }
  return last;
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
    else if(r&&r.blob){
      var saved=Math.max(0,Math.round((1-r.blob.size/entry.file.size)*100));
      right='<span class="meta">'+fmtBytes(r.blob.size)+' &middot; '+saved+'% smaller</span> <a class="dl" download="'+r.name+'" href="'+r.url+'">Download</a>';
      meta+=' &rarr; '+fmtBytes(r.blob.size)+' &middot; '+r.w+' &times; '+r.h+' px';
    } else if(r&&r.working){right='<span class="meta">Compressing...</span>';}
    else {right='<span class="meta">Waiting to compress</span>';}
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
  running=true;convertBtn.disabled=true;convError.textContent='';
  convProgress.classList.remove('hidden');
  var done=0;
  try{await meterOnce();}catch(e){convError.textContent='Could not start. Please try again.';convProgress.classList.add('hidden');running=false;convertBtn.disabled=false;return;}
  for(var i=0;i<files.length;i++){
    results[i]={working:true};render();
    try{
      var img=await loadImg(files[i].file);
      var blob,w,h;
      if(MODE.targetKB>0){
        blob=await fitTarget(img,MODE.targetKB*1024);
        if(!blob)throw new Error('encode');
        w=Math.round((img.width||img.naturalWidth));h=Math.round((img.height||img.naturalHeight));
        var check=await loadImg(new File([blob],'t.jpg',{type:'image/jpeg'}));w=check.width||check.naturalWidth;h=check.height||check.naturalHeight;
      } else if(MODE.lockedMime==='image/png'){
        var sc=scaleSel?parseFloat(scaleSel.value):1;
        blob=await encodeAt(img,'image/png',undefined,sc);
        if(!blob)throw new Error('encode');
        w=Math.round((img.width||img.naturalWidth)*sc);h=Math.round((img.height||img.naturalHeight)*sc);
      } else {
        var mime=selectedMime();
        var ms=maxScale(img);
        blob=await encodeAt(img,mime,mime==='image/png'?undefined:selectedQuality(),ms);
        if(!blob)throw new Error('encode');
        w=Math.round((img.width||img.naturalWidth)*ms);h=Math.round((img.height||img.naturalHeight)*ms);
      }
      var outMime=MODE.targetKB>0?'image/jpeg':(MODE.lockedMime||selectedMime());
      results[i]={blob:blob,url:URL.createObjectURL(blob),name:baseName(files[i].file.name)+'-compressed'+mimeExt(outMime),w:w,h:h};
    }catch(e){results[i]={error:'That file could not be compressed in this browser.'};}
    done++;
    barFill.style.width=Math.round(done/files.length*100)+'%';
    progText.textContent='Compressed '+done+' of '+files.length+'...';
    render();
  }
  progText.textContent='All done.';
  running=false;convertBtn.disabled=false;
});
})();
</script><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
