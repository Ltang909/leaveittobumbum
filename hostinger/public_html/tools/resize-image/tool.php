<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject);
// Shared engine for Resize Image and its preset pages.
// $bbResizeMode: 'resize-image' (custom dimensions), 'instagram'
// (1080-based presets), 'youtube' (thumbnail and banner presets).
// Preset pages resize to fit inside the named box, keeping the whole
// picture; nothing is cropped unless the visitor picks cover.
$bbResizeModes = [
  'resize-image' => [
    'slug' => 'resize-image', 'name' => 'Resize Image',
    'title' => 'Resize Image | Change Image Dimensions in Your Browser | Leave It to Bum Bum',
    'desc' => 'Resize images in your browser. Set exact pixels, scale by percent, or cap the width, and download the new size as JPG, PNG, or WebP. Files never leave your device. Free, no account needed.',
    'h1' => 'Resize Image', 'lede' => 'New dimensions, same picture. Resize images right in your browser.',
    'presets' => [],
    'howtoSteps' => ['Drop an image into the resizer.', 'Type the new width or height, or pick a percent scale. The other side follows when the aspect lock is on.', 'Pick the output format and resize.', 'Download the resized image. Your file never left your device.'],
    'faq' => [
      ['Will resizing make my image blurry?', 'Shrinking stays sharp. Enlarging spreads the same pixels over more space, so big jumps up look soft; this resizer allows it, since sometimes a form demands exact pixels, and tells you the truth about the trade.', 'Will resizing make my image blurry? Shrinking stays sharp. Enlarging spreads the same pixels over more space, so big jumps up look soft.'],
      ['Can I resize a batch?', 'Yes, up to 20 images at a time. Every image gets the same target size.', 'Yes, up to 20 images at a time. Every image gets the same target size.'],
    ],
    'guide' => [
      ['How it works here', 'Your image is redrawn in your browser at the dimensions you set and handed back at the new size. Nothing uploads. Keep the aspect lock on and one number is all you need: type a width and the height follows, so nothing stretches.'],
      ['Fit, cover, exact', 'Fit keeps the whole picture inside the box, the safe default. Cover fills the box and crops the overflow, which suits banners and thumbnails. Exact forces the numbers and can distort, for the rare form that demands it. The platform preset pages, <a href="/tools/resize-image-for-instagram/">Resize Image for Instagram</a> and <a href="/tools/resize-image-for-youtube/">Resize Image for YouTube</a>, load their sizes for you.'],
      ['Resizing and its neighbours', 'Resizing changes dimensions; the <a href="/tools/image-compressor/">Image Compressor</a> changes file weight, and its <a href="/tools/compress-image-to-100kb/">target-size pages</a> hit a named KB limit. Cropping lives in the <a href="/tools/image-cropper/">Image Cropper</a>, and format changes in the <a href="/tools/image-converter/">Image Converter</a>.'],
    ],
  ],
  'instagram' => [
    'slug' => 'resize-image-for-instagram', 'name' => 'Resize Image for Instagram',
    'title' => 'Resize Image for Instagram | Post, Portrait, and Story Sizes | Leave It to Bum Bum',
    'desc' => 'Resize images for Instagram in your browser: 1080 by 1080 square posts, 1080 by 1350 portraits, 1080 by 566 landscapes, and 1080 by 1920 stories and reels covers. Files never leave your device. Free.',
    'h1' => 'Resize Image for Instagram', 'lede' => 'Instagram sizes, handled. Pick the slot and Bum Bum resizes to fit it.',
    'presets' => [['Square post', 1080, 1080], ['Portrait post', 1080, 1350], ['Landscape post', 1080, 566], ['Story and Reels cover', 1080, 1920], ['Profile picture', 320, 320]],
    'howtoSteps' => ['Drop an image into the resizer.', 'Pick the Instagram slot: square post, portrait, landscape, story, or profile picture.', 'Choose fit to keep the whole picture, or cover to fill the slot edge to edge.', 'Download the resized image and post it. Your file never left your device.'],
    'faq' => [
      ['What size is an Instagram post?', 'Square posts are 1080 by 1080. Portrait posts run 1080 by 1350 and take the most feed space. Landscape posts are 1080 by 566. Stories and Reels covers are 1080 by 1920.', 'What size is an Instagram post? Square posts are 1080 by 1080. Portrait posts run 1080 by 1350 and take the most feed space. Landscape posts are 1080 by 566. Stories and Reels covers are 1080 by 1920.'],
      ['Fit or cover for a story?', 'Cover fills the whole 1080 by 1920 frame and crops the sides of a wide photo. Fit keeps everything and pads the gaps. Faces near the edges argue for fit; scenery argues for cover.', 'Fit or cover for a story? Cover fills the whole frame and crops the sides of a wide photo. Fit keeps everything and pads the gaps.'],
      ['Can I resize a batch?', 'Yes, up to 20 images at a time, all to the same slot.', 'Yes, up to 20 images at a time, all to the same slot.'],
    ],
    'guide' => [
      ['How it works here', 'Pick a slot and your image is resized in your browser to Instagram\'s dimensions for it. Fit keeps the whole picture inside the frame; cover fills the frame and crops the overflow, centered. Nothing uploads while any of that happens.'],
      ['Why the sizes matter', 'Instagram crops and compresses uploads that miss its ratios, and the crop it picks is rarely the one you would. Resizing first keeps the composition yours and the file crisp, since the platform receives close to the exact pixels it displays.'],
      ['Neighbours', 'The general <a href="/tools/resize-image/">Resize Image</a> tool takes any dimensions, and <a href="/tools/resize-image-for-youtube/">Resize Image for YouTube</a> covers thumbnails and banners. Heavy files shrink in the <a href="/tools/image-compressor/">Image Compressor</a>, and the <a href="/tools/image-cropper/">Image Cropper</a> trims by hand.'],
    ],
  ],
  'youtube' => [
    'slug' => 'resize-image-for-youtube', 'name' => 'Resize Image for YouTube',
    'title' => 'Resize Image for YouTube | Thumbnail and Banner Sizes | Leave It to Bum Bum',
    'desc' => 'Resize images for YouTube in your browser: 1280 by 720 video thumbnails, 2560 by 1440 channel banners, and 800 by 800 profile pictures. Files never leave your device. Free, no account needed.',
    'h1' => 'Resize Image for YouTube', 'lede' => 'Thumbnails and banners at the right size. Pick the slot and Bum Bum resizes to fit it.',
    'presets' => [['Video thumbnail', 1280, 720], ['Channel banner', 2560, 1440], ['Profile picture', 800, 800]],
    'howtoSteps' => ['Drop an image into the resizer.', 'Pick the YouTube slot: video thumbnail, channel banner, or profile picture.', 'Choose fit to keep the whole picture, or cover to fill the slot edge to edge.', 'Download the resized image and upload it. Your file never left your device.'],
    'faq' => [
      ['What size is a YouTube thumbnail?', '1280 by 720 pixels, a 16:9 frame. YouTube also caps thumbnail files at 2 MB; if yours lands over, the Compress Image to 1MB page brings it down.', 'What size is a YouTube thumbnail? 1280 by 720 pixels, a 16:9 frame. YouTube also caps thumbnail files at 2 MB; if yours lands over, the <a href="/tools/compress-image-to-1mb/">Compress Image to 1MB</a> page brings it down.'],
      ['What size is a YouTube banner?', '2560 by 1440 pixels. TVs show the whole thing; phones and desktops show a center strip of it, so keep text and faces in the middle 1235 by 338 safe area.', 'What size is a YouTube banner? 2560 by 1440 pixels. TVs show the whole thing; phones and desktops show a center strip of it, so keep text and faces in the middle safe area.'],
      ['Can I resize a batch?', 'Yes, up to 20 images at a time, all to the same slot.', 'Yes, up to 20 images at a time, all to the same slot.'],
    ],
    'guide' => [
      ['How it works here', 'Pick a slot and your image is resized in your browser to YouTube\'s dimensions for it. Fit keeps the whole picture inside the frame; cover fills the frame and crops the overflow, centered. Nothing uploads while any of that happens.'],
      ['Thumbnail craft', 'A thumbnail is read at postage-stamp size in a crowded feed. Big shapes, one idea, few words. Resize a bold still to 1280 by 720 here, then check the file weight: over 2 MB, run it through <a href="/tools/compress-image-to-1mb/">Compress Image to 1MB</a>.'],
      ['Neighbours', 'The general <a href="/tools/resize-image/">Resize Image</a> tool takes any dimensions, and <a href="/tools/resize-image-for-instagram/">Resize Image for Instagram</a> covers posts and stories. The <a href="/tools/image-compressor/">Image Compressor</a> shrinks file weight, and the <a href="/tools/image-cropper/">Image Cropper</a> trims by hand.'],
    ],
  ],
  'facebook' => [
    'slug' => 'resize-image-for-facebook', 'name' => 'Resize Image for Facebook',
    'title' => 'Resize Image for Facebook | Post, Cover, and Profile Sizes | Leave It to Bum Bum',
    'desc' => 'Resize images for Facebook in your browser: 1200 by 630 link and post images, 1640 by 924 page covers, 1080 by 1080 square posts, and 720 by 720 profile pictures. Files never leave your device. Free.',
    'h1' => 'Resize Image for Facebook', 'lede' => 'Facebook sizes, handled. Pick the slot and Bum Bum resizes to fit it.',
    'presets' => [['Post and link image', 1200, 630], ['Square post', 1080, 1080], ['Page cover', 1640, 924], ['Profile picture', 720, 720], ['Event cover', 1920, 1005]],
    'howtoSteps' => ['Drop an image into the resizer.', 'Pick the Facebook slot: post image, square post, page cover, profile picture, or event cover.', 'Choose fit to keep the whole picture, or cover to fill the slot edge to edge.', 'Download the resized image and post it. Your file never left your device.'],
    'faq' => [
      ['What size is a Facebook post image?', '1200 by 630 is the reliable workhorse for link shares and post images. Square posts at 1080 by 1080 also hold up well in the feed.', 'What size is a Facebook post image? 1200 by 630 is the reliable workhorse for link shares and post images. Square posts at 1080 by 1080 also hold up well in the feed.'],
      ['What size is a Facebook cover?', 'Page covers display at 1640 by 924 on desktop and crop on mobile, so keep text and faces toward the center. Personal profile covers run smaller, 851 by 315.', 'What size is a Facebook cover? Page covers display at 1640 by 924 on desktop and crop on mobile, so keep text and faces toward the center.'],
      ['Can I resize a batch?', 'Yes, up to 20 images at a time, all to the same slot.', 'Yes, up to 20 images at a time, all to the same slot.'],
    ],
    'guide' => [
      ['How it works here', 'Pick a slot and your image is resized in your browser to Facebook\'s dimensions for it. Fit keeps the whole picture inside the frame; cover fills the frame and crops the overflow, centered. Nothing uploads while any of that happens.'],
      ['Why the sizes matter', 'Facebook crops and recompresses uploads that miss its ratios, and the crop it picks is rarely the one you would. Resizing first keeps the composition yours and the edges where you left them, on desktop and mobile alike.'],
      ['Neighbours', 'The general <a href="/tools/resize-image/">Resize Image</a> tool takes any dimensions, <a href="/tools/resize-image-for-instagram/">Resize Image for Instagram</a> covers posts and stories, and <a href="/tools/resize-image-for-twitter/">Resize Image for Twitter</a> and <a href="/tools/resize-image-for-linkedin/">Resize Image for LinkedIn</a> cover those feeds. Heavy files shrink in the <a href="/tools/image-compressor/">Image Compressor</a>.'],
    ],
  ],
  'twitter' => [
    'slug' => 'resize-image-for-twitter', 'name' => 'Resize Image for Twitter',
    'title' => 'Resize Image for Twitter | Post, Header, and Profile Sizes | Leave It to Bum Bum',
    'desc' => 'Resize images for Twitter (X) in your browser: 1600 by 900 post images, 1500 by 500 headers, and 400 by 400 profile pictures. Files never leave your device. Free, no account needed.',
    'h1' => 'Resize Image for Twitter', 'lede' => 'Twitter sizes, handled. Pick the slot and Bum Bum resizes to fit it.',
    'presets' => [['Post image', 1600, 900], ['Header', 1500, 500], ['Profile picture', 400, 400], ['Card image', 1200, 628]],
    'howtoSteps' => ['Drop an image into the resizer.', 'Pick the Twitter slot: post image, header, profile picture, or card image.', 'Choose fit to keep the whole picture, or cover to fill the slot edge to edge.', 'Download the resized image and post it. Your file never left your device.'],
    'faq' => [
      ['What size is a Twitter post image?', '1600 by 900, a 16:9 frame, shows in full in the timeline. Taller images get center-cropped in the preview, which is how heads get cut off.', 'What size is a Twitter post image? 1600 by 900, a 16:9 frame, shows in full in the timeline. Taller images get center-cropped in the preview.'],
      ['What size is a Twitter header?', '1500 by 500. The profile picture and the interface overlap the bottom corners, so keep anything important in the upper middle stretch.', 'What size is a Twitter header? 1500 by 500. The profile picture and the interface overlap the bottom corners, so keep anything important in the upper middle stretch.'],
      ['Can I resize a batch?', 'Yes, up to 20 images at a time, all to the same slot.', 'Yes, up to 20 images at a time, all to the same slot.'],
    ],
    'guide' => [
      ['How it works here', 'Pick a slot and your image is resized in your browser to Twitter\'s dimensions for it. Fit keeps the whole picture inside the frame; cover fills the frame and crops the overflow, centered. Nothing uploads while any of that happens.'],
      ['Why the sizes matter', 'The timeline preview crops first and asks questions later. An image sized for the slot shows exactly what you composed, and a header built at 1500 by 500 keeps its subject clear of the profile picture overlap.'],
      ['Neighbours', 'The general <a href="/tools/resize-image/">Resize Image</a> tool takes any dimensions, and <a href="/tools/resize-image-for-facebook/">Resize Image for Facebook</a> and <a href="/tools/resize-image-for-linkedin/">Resize Image for LinkedIn</a> cover those feeds. The <a href="/tools/image-compressor/">Image Compressor</a> shrinks file weight, and the <a href="/tools/image-cropper/">Image Cropper</a> trims by hand.'],
    ],
  ],
  'linkedin' => [
    'slug' => 'resize-image-for-linkedin', 'name' => 'Resize Image for LinkedIn',
    'title' => 'Resize Image for LinkedIn | Post, Banner, and Profile Sizes | Leave It to Bum Bum',
    'desc' => 'Resize images for LinkedIn in your browser: 1200 by 627 post images, 1584 by 396 profile banners, 1080 by 1080 square posts, and 400 by 400 profile pictures. Files never leave your device. Free.',
    'h1' => 'Resize Image for LinkedIn', 'lede' => 'LinkedIn sizes, handled. Pick the slot and Bum Bum resizes to fit it.',
    'presets' => [['Post image', 1200, 627], ['Square post', 1080, 1080], ['Profile banner', 1584, 396], ['Profile picture', 400, 400], ['Company page logo', 300, 300]],
    'howtoSteps' => ['Drop an image into the resizer.', 'Pick the LinkedIn slot: post image, square post, profile banner, profile picture, or company logo.', 'Choose fit to keep the whole picture, or cover to fill the slot edge to edge.', 'Download the resized image and post it. Your file never left your device.'],
    'faq' => [
      ['What size is a LinkedIn post image?', '1200 by 627 is the standard for link and article images. Square posts at 1080 by 1080 take more feed height and often earn the extra space.', 'What size is a LinkedIn post image? 1200 by 627 is the standard for link and article images. Square posts at 1080 by 1080 take more feed height.'],
      ['What size is a LinkedIn banner?', '1584 by 396 for personal profiles. The profile picture overlaps the lower left, so keep logos and text toward the right and the middle.', 'What size is a LinkedIn banner? 1584 by 396 for personal profiles. The profile picture overlaps the lower left, so keep logos and text toward the right.'],
      ['Can I resize a batch?', 'Yes, up to 20 images at a time, all to the same slot.', 'Yes, up to 20 images at a time, all to the same slot.'],
    ],
    'guide' => [
      ['How it works here', 'Pick a slot and your image is resized in your browser to LinkedIn\'s dimensions for it. Fit keeps the whole picture inside the frame; cover fills the frame and crops the overflow, centered. Nothing uploads while any of that happens.'],
      ['Why the sizes matter', 'LinkedIn crops post images to its ratios in the feed, and a banner built at the wrong size arrives blurry or beheaded. Resizing first keeps the composition yours and the company page looking deliberate.'],
      ['Neighbours', 'The general <a href="/tools/resize-image/">Resize Image</a> tool takes any dimensions, and <a href="/tools/resize-image-for-facebook/">Resize Image for Facebook</a> and <a href="/tools/resize-image-for-twitter/">Resize Image for Twitter</a> cover those feeds. The <a href="/tools/image-compressor/">Image Compressor</a> shrinks file weight, and the <a href="/tools/image-cropper/">Image Cropper</a> trims by hand.'],
    ],
  ],
];
$bbResizeMode = isset($bbResizeMode) && isset($bbResizeModes[$bbResizeMode]) ? $bbResizeMode : 'resize-image';
$bbM = $bbResizeModes[$bbResizeMode];
$bbSlug = $bbM['slug'];
$bbUrl = 'https://leaveittobumbum.com/tools/' . $bbSlug . '/';
$bbFaqAll = array_merge([
  ['Do I need an account?', 'No. Resize as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Resize as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
  ['Do my images upload anywhere?', 'No. Your files never leave your device. Resizing happens right in your browser.', 'No. Your files never leave your device. Resizing happens right in your browser.'],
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
.dropzone{border:2px dashed #d9cdae;border-radius:14px;background:#fffdf8;padding:28px 20px;text-align:center;cursor:pointer;transition:border-color .15s;min-height:380px;display:flex;flex-direction:column;align-items:center;justify-content:center}
.dropzone:hover,.dropzone.over{border-color:#b3a37e;background:#fff}
.dropzone p{margin:6px 0}
.btnrow{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;align-items:center}
.controls{display:grid;gap:12px;margin-top:14px}
@media(min-width:760px){.controls{grid-template-columns:1fr 1fr}}
.controls label{font-weight:700;font-size:14px;display:block}
.controls select,.controls input[type=number]{width:100%;padding:10px;border:1px solid #ddd1b8;border-radius:10px;font:inherit;background:#fff;margin-top:4px}
.controls input[type=checkbox]{accent-color:#2f2a22;width:18px;height:18px;vertical-align:-3px}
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
<?php if (!$user && !$isGuest): ?><section class="panel"><h2>Sign in to resize images</h2><a class="button" href="/account/?next=<?= urlencode('/tools/' . $bbSlug . '/') ?>">Sign in or create an account</a></section>
<?php else: ?>
<section class="panel" id="uploadPanel">
<h2>Pick an image</h2>
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Choose image files">
<p style="font-size:40px;margin:0">📐</p>
<p><b>Drop images here</b>, or pick them below. Several at once works.</p>
<p class="meta" style="font-size:13px;opacity:.75">JPG, PNG, WebP, GIF, BMP, and AVIF all work. Every image gets the same new size.</p>
</div>
<input type="file" id="fileInput" accept="image/*" multiple class="hidden">
<div class="btnrow"><button type="button" class="button secondary" id="btnPick">Choose images</button><span class="time-hint" id="origDims"></span></div>
<div class="controls">
<?php if ($bbM['presets']): ?><div><label>Size preset<select id="presetSel"><?php foreach ($bbM['presets'] as $bbP): ?><option value="<?= $bbP[1] ?>x<?= $bbP[2] ?>"><?= htmlspecialchars($bbP[0]) ?>: <?= $bbP[1] ?> by <?= $bbP[2] ?></option><?php endforeach; ?></select></label></div>
<div><label>How it fits<select id="fitSel"><option value="fit">Fit: keep the whole picture</option><option value="cover">Cover: fill the frame, crop the overflow</option></select></label></div>
<?php else: ?><div><label>New width (px)<input type="number" id="wInput" min="1" max="12000" placeholder="Width"></label></div>
<div><label>New height (px)<input type="number" id="hInput" min="1" max="12000" placeholder="Height"></label></div>
<div><label>Scale<input type="checkbox" id="lockChk" checked> Keep the aspect ratio</label><label style="margin-top:8px">Percent<select id="pctSel"><option value="">Custom size above</option><option value="25">25%</option><option value="50">50%</option><option value="75">75%</option><option value="150">150%</option><option value="200">200%</option></select></label></div>
<div><label>How it fits<select id="fitSel"><option value="exact">Exact: use the numbers as typed</option><option value="fit">Fit inside: keep the whole picture</option><option value="cover">Cover: fill the frame, crop the overflow</option></select></label><p class="time-hint">With the aspect lock on and Exact picked, typing one side is enough.</p></div>
<?php endif; ?>
<div><label>Save as<select id="formatSel"><option value="">Keep the same format</option><option value="image/jpeg">JPG</option><option value="image/png">PNG</option><option value="image/webp">WebP</option></select></label></div>
</div>
<div class="btnrow"><button type="button" class="button hidden" id="convertBtn">Resize</button><button type="button" class="button secondary hidden" id="clearBtn">Clear</button></div>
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
var PRESET=<?php echo $bbM['presets'] ? 'true' : 'false'; ?>;
var METER_ENDPOINT='/api/tools/image-converter.php';
var files=[], results={}, running=false, firstDims=null;
var dropzone=document.getElementById('dropzone'), fileInput=document.getElementById('fileInput');
var convertBtn=document.getElementById('convertBtn'), clearBtn=document.getElementById('clearBtn');
var convProgress=document.getElementById('convProgress'), barFill=document.getElementById('barFill'), progText=document.getElementById('progText'), convError=document.getElementById('convError'), resultList=document.getElementById('resultList');
var formatSel=document.getElementById('formatSel'), fitSel=document.getElementById('fitSel'), presetSel=document.getElementById('presetSel');
var wInput=document.getElementById('wInput'), hInput=document.getElementById('hInput'), lockChk=document.getElementById('lockChk'), pctSel=document.getElementById('pctSel'), origDims=document.getElementById('origDims');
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
function targetFor(iw,ih){
  if(PRESET){var p=presetSel.value.split('x');return {tw:parseInt(p[0],10),th:parseInt(p[1],10),fit:fitSel.value};}
  var pct=pctSel&&pctSel.value?parseInt(pctSel.value,10):0;
  if(pct)return {tw:Math.max(1,Math.round(iw*pct/100)),th:Math.max(1,Math.round(ih*pct/100)),fit:'exact'};
  var tw=parseInt(wInput.value,10)||0, th=parseInt(hInput.value,10)||0;
  if(lockChk.checked){
    if(tw&&!th)th=Math.round(ih*tw/iw);
    else if(th&&!tw)tw=Math.round(iw*th/ih);
    else if(tw&&th){var s=Math.min(tw/iw,th/ih); if(fitSel.value==='fit'){tw=Math.round(iw*s);th=Math.round(ih*s);} }
  }
  return {tw:tw,th:th,fit:fitSel.value};
}
function drawResized(img,tw,th,fit,mime){
  var iw=img.width||img.naturalWidth, ih=img.height||img.naturalHeight;
  var c=document.createElement('canvas');
  var dx=0,dy=0,dw=tw,dh=th,sx=0,sy=0,sw=iw,sh=ih;
  if(fit==='fit'){
    var s=Math.min(tw/iw,th/ih);dw=Math.round(iw*s);dh=Math.round(ih*s);
    c.width=tw;c.height=th;dx=Math.round((tw-dw)/2);dy=Math.round((th-dh)/2);
  } else if(fit==='cover'){
    var sc=Math.max(tw/iw,th/ih);sw=Math.round(tw/sc);sh=Math.round(th/sc);sx=Math.round((iw-sw)/2);sy=Math.round((ih-sh)/2);
    c.width=tw;c.height=th;dw=tw;dh=th;
  } else { c.width=tw;c.height=th; }
  var ctx=c.getContext('2d');
  if(mime==='image/jpeg'){ctx.fillStyle='#ffffff';ctx.fillRect(0,0,c.width,c.height);}
  if(fit==='cover')ctx.drawImage(img,sx,sy,sw,sh,0,0,tw,th);
  else ctx.drawImage(img,dx,dy,dw,dh);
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
    else if(r&&r.working){right='<span class="meta">Resizing...</span>';}
    else {right='<span class="meta">Waiting to resize</span>';}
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
    if(!/^image\//.test(f.type||'')&&!/\.(jpe?g|png|webp|gif|bmp|avif|svg)$/i.test(f.name))return;
    files.push({file:f});
  });
  if(files.length&&!firstDims){
    loadImg(files[0].file).then(function(img){
      firstDims={w:img.width||img.naturalWidth,h:img.height||img.naturalHeight};
      if(origDims)origDims.textContent='First image: '+firstDims.w+' by '+firstDims.h+' px';
      if(!PRESET&&wInput&&!wInput.value){wInput.placeholder=firstDims.w;hInput.placeholder=firstDims.h;}
    }).catch(function(){});
  }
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
if(clearBtn)clearBtn.addEventListener('click',function(){if(running)return;files=[];results={};firstDims=null;if(origDims)origDims.textContent='';render();convError.textContent='';});
if(!PRESET){
  wInput.addEventListener('input',function(){if(pctSel)pctSel.value='';if(lockChk.checked&&firstDims){var v=parseInt(wInput.value,10);if(v)hInput.value=Math.round(firstDims.h*v/firstDims.w);}});
  hInput.addEventListener('input',function(){if(pctSel)pctSel.value='';if(lockChk.checked&&firstDims){var v=parseInt(hInput.value,10);if(v)wInput.value=Math.round(firstDims.w*v/firstDims.h);}});
}
if(convertBtn)convertBtn.addEventListener('click',async function(){
  if(running||!files.length)return;
  if(!PRESET&&!(pctSel&&pctSel.value)&&!parseInt(wInput.value,10)&&!parseInt(hInput.value,10)){convError.textContent='Type a new width or height, or pick a percent scale, then resize.';return;}
  running=true;convertBtn.disabled=true;convError.textContent='';
  convProgress.classList.remove('hidden');
  var done=0;
  try{await meterOnce();}catch(e){convError.textContent='Could not start. Please try again.';convProgress.classList.add('hidden');running=false;convertBtn.disabled=false;return;}
  for(var i=0;i<files.length;i++){
    results[i]={working:true};render();
    try{
      var img=await loadImg(files[i].file);
      var iw=img.width||img.naturalWidth, ih=img.height||img.naturalHeight;
      var t=targetFor(iw,ih);
      if(!t.tw||!t.th)throw new Error('size');
      var mime=formatSel.value||srcMime(files[i].file);
      var out=await drawResized(img,t.tw,t.th,t.fit,mime);
      if(!out.blob)throw new Error('encode');
      results[i]={blob:out.blob,url:URL.createObjectURL(out.blob),name:baseName(files[i].file.name)+'-'+out.w+'x'+out.h+mimeExt(mime),w:out.w,h:out.h};
    }catch(e){results[i]={error:'That file could not be resized in this browser.'};}
    done++;
    barFill.style.width=Math.round(done/files.length*100)+'%';
    progText.textContent='Resized '+done+' of '+files.length+'...';
    render();
  }
  progText.textContent='All done.';
  running=false;convertBtn.disabled=false;
});
})();
</script><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
