<?php require dirname(__DIR__, 2) . '/api/_bootstrap.php'; $subject = pageSubject(); $user = $subject['kind'] === 'user' ? $subject['user'] : null; $isGuest = $subject['kind'] === 'guest'; $guestId = $isGuest ? $subject['guest_id'] : null; $usage = $subject['kind'] === 'none' ? null : subjectUsage($subject);
// Shared engine for Image Converter and its locked-output pair pages.
// $bbImageMode is the pair slug (webp-to-png, webp-to-jpg, png-to-webp,
// jpg-to-webp, jpg-to-png); unset means the parent tool with its format picker.
$bbModes = [
  'image-converter' => [
    'name' => 'Image Converter',
    'title' => 'Image Converter | Convert WebP, PNG, and JPG in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert images between WebP, PNG, and JPG in your browser. Fast, private, files never leave your device. Free, no account needed.',
    'h1' => 'Image Converter',
    'lede' => 'Whatever to whatever. Convert WebP, PNG, and JPG images right in your browser.',
    'panel' => 'Pick some images',
    'dropBold' => 'Drop images here',
    'dropMeta' => 'PNG, JPG, WebP, GIF and friends. (Phone HEIC photos are not supported by browsers yet.)',
    'howtoName' => 'How to use Image Converter',
    'howtoDesc' => 'WebP to PNG, JPG to WebP, whatever to whatever.',
    'howtoSteps' => ['Drop an image into Image Converter.', 'Pick the format you want: WebP, PNG, or JPG.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the converted image.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Which formats are supported?', 'WebP, PNG, JPG, and AVIF, in any direction. Chrome writes AVIF in the browser; where a browser cannot, the converter says so and WebP is the fallback.', 'WebP, PNG, JPG, and AVIF, in any direction. Chrome writes AVIF in the browser; where a browser cannot, the converter says so and WebP is the fallback.'],
      ['Is there a size limit?', 'If your browser can open it, Image Converter can convert it.', 'If your browser can open it, Image Converter can convert it.'],
    ],
    'guideTitle' => 'Converting images, the short guide',
    'guide' => [
      ['How it works here', 'WebP to PNG, JPG to WebP, PNG to JPG, whatever to whatever, converted right in your browser and handed back in the format you wanted. Your files never leave your device. It is batch friendly: line up several images and convert them all the same way. Picking and previewing are free.'],
      ['The two directions', 'Convert to WebP to shrink images for your website while keeping them sharp. Convert from WebP when some upload form refuses it: a screenshot stuck as a WebP becomes a friendly PNG here, which is the format every other tool and form on the internet accepts.'],
      ['Which format when', 'PNG is the safe default almost everything accepts. JPG suits photos and keeps files small. WebP is the pick for your own website, where the smaller file loads faster and modern browsers all support it.'],
      ['Popular conversions', 'Preset pages for the common directions: <a href="/tools/webp-to-png/">WebP to PNG</a>, <a href="/tools/webp-to-jpg/">WebP to JPG</a>, <a href="/tools/png-to-webp/">PNG to WebP</a>, <a href="/tools/jpg-to-webp/">JPG to WebP</a>, <a href="/tools/jpg-to-png/">JPG to PNG</a>, and <a href="/tools/png-to-jpg/">PNG to JPG</a>. AVIF has its own family too: <a href="/tools/avif-to-jpg/">AVIF to JPG</a>, <a href="/tools/jpg-to-avif/">JPG to AVIF</a>, and the <a href="/tools/avif-converter/">AVIF Converter</a> hub. The <a href="/tools/png-converter/">PNG Converter</a>, <a href="/tools/jpg-converter/">JPG Converter</a>, and <a href="/tools/webp-converter/">WebP Converter</a> pages list every direction for one format on a single page.'],
    ],
  ],
  'webp-to-png' => [
    'name' => 'WebP to PNG Converter',
    'title' => 'WebP to PNG Converter | Convert WebP Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert WebP images to PNG in your browser. The format every form and tool accepts, with every pixel kept. Files never leave your device. Free, no account needed.',
    'h1' => 'WebP to PNG Converter',
    'lede' => 'Forms refuse WebP. Turn WebP images into PNGs every tool accepts, right in your browser.',
    'panel' => 'Pick some WebPs',
    'dropBold' => 'Drop WebP images here',
    'dropMeta' => 'WebPs come in, PNGs go out. Other image types work too and also come out as PNG.',
    'srcName' => 'WebP', 'dstName' => 'PNG', 'mime' => 'image/png', 'ext' => 'png',
    'dstNote' => 'Want JPG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert WebP to PNG',
    'howtoDesc' => 'Turn a WebP image into a PNG in your browser.',
    'howtoSteps' => ['Drop a WebP image into the converter.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the PNG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why would I turn a WebP into a PNG?', 'Some upload forms, editors, and older apps still refuse WebP files. PNG is accepted everywhere, and it keeps the image exactly as it was, pixel for pixel.', 'Some upload forms, editors, and older apps still refuse WebP files. PNG is accepted everywhere, and it keeps the image exactly as it was, pixel for pixel.'],
      ['Will the file get bigger?', 'Usually, yes. PNG keeps every pixel, so the file grows compared to WebP. That is the trade for a format everything accepts.', 'Usually, yes. PNG keeps every pixel, so the file grows compared to WebP. That is the trade for a format everything accepts.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'WebP to PNG, the short guide',
    'guide' => [
      ['Why make the switch', 'WebP is a website format. It loads fast in browsers, and then you try to upload it somewhere and the form says no. PNG is the format everything else on the internet accepts: editors, marketplaces, application forms, office tools. Converting takes seconds and the picture stays exactly the same.'],
      ['What you gain and what it costs', 'PNG keeps every pixel, including see-through areas, so nothing about the image changes. The cost is file size: a PNG usually weighs more than the WebP it came from. Keep the PNG for using and sharing, and keep the WebP if the image is headed back onto a website.'],
      ['The rest of the family', 'More WebP directions live on the <a href="/tools/webp-converter/">WebP Converter</a> page, and every PNG option is on the <a href="/tools/png-converter/">PNG Converter</a> page. The <a href="/tools/image-converter/">Image Converter</a> runs all three formats with a picker, for anything outside the preset pages.'],
    ],
  ],
  'webp-to-jpg' => [
    'name' => 'WebP to JPG Converter',
    'title' => 'WebP to JPG Converter | Convert WebP Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert WebP images to JPG in your browser. Smaller files that open anywhere, with a quality slider to set the size. Files never leave your device. Free, no account needed.',
    'h1' => 'WebP to JPG Converter',
    'lede' => 'Turn WebP images into JPGs that open anywhere, right in your browser. No uploads, ever.',
    'panel' => 'Pick some WebPs',
    'dropBold' => 'Drop WebP images here',
    'dropMeta' => 'WebPs come in, JPGs go out. Other image types work too and also come out as JPG.',
    'srcName' => 'WebP', 'dstName' => 'JPG', 'mime' => 'image/jpeg', 'ext' => 'jpg',
    'dstNote' => 'Want PNG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert WebP to JPG',
    'howtoDesc' => 'Turn a WebP image into a JPG in your browser.',
    'howtoSteps' => ['Drop a WebP image into the converter.', 'Set the quality slider. The default suits most photos and screenshots.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the JPG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['What happens to transparent parts of a WebP?', 'JPG has no transparency, so see-through areas come out white. If you need the transparency kept, convert to PNG instead.', 'JPG has no transparency, so see-through areas come out white. If you need the transparency kept, convert to <a href="/tools/webp-to-png/">PNG</a> instead.'],
      ['How much smaller will the JPG be?', 'Photos and screenshots usually shrink compared to the WebP, and the slider trades size for detail: lower for a smaller file, higher to keep every edge crisp.', 'Photos and screenshots usually shrink compared to the WebP, and the slider trades size for detail: lower for a smaller file, higher to keep every edge crisp.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'WebP to JPG, the short guide',
    'guide' => [
      ['Why make the switch', 'A WebP you saved from a website often will not go back into one: upload forms, editors, and older apps ask for JPG. JPG opens in every app and form on the internet, so converting ends the argument and the file usually stays small.'],
      ['Picking a quality', 'The default 90% suits photos and screenshots: visibly the same picture, a fraction of the size. Drop toward 70% when the file only needs to be looked at once. Push toward 100% for images headed to print or further editing.'],
      ['The rest of the family', 'More WebP directions live on the <a href="/tools/webp-converter/">WebP Converter</a> page, and every JPG option is on the <a href="/tools/jpg-converter/">JPG Converter</a> page. The <a href="/tools/image-converter/">Image Converter</a> runs all three formats with a picker, for anything outside the preset pages.'],
    ],
  ],
  'png-to-webp' => [
    'name' => 'PNG to WebP Converter',
    'title' => 'PNG to WebP Converter | Convert PNG Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert PNG images to WebP in your browser. Much smaller files for your website, with transparency kept. Files never leave your device. Free, no account needed.',
    'h1' => 'PNG to WebP Converter',
    'lede' => 'Shrink PNGs for your website. Turn them into WebP files, right in your browser.',
    'panel' => 'Pick some PNGs',
    'dropBold' => 'Drop PNG images here',
    'dropMeta' => 'PNGs come in, WebPs go out. Other image types work too and also come out as WebP.',
    'srcName' => 'PNG', 'dstName' => 'WebP', 'mime' => 'image/webp', 'ext' => 'webp',
    'dstNote' => 'Want PNG or JPG out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert PNG to WebP',
    'howtoDesc' => 'Turn a PNG image into a WebP in your browser.',
    'howtoSteps' => ['Drop a PNG image into the converter.', 'Set the quality slider. The default keeps images looking the same.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the WebP.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why turn a PNG into a WebP?', 'WebP keeps the picture looking the same at a much smaller file size, which is why websites use it. Smaller images load faster and cost less to store and serve.', 'WebP keeps the picture looking the same at a much smaller file size, which is why websites use it. Smaller images load faster and cost less to store and serve.'],
      ['Does WebP keep transparency?', 'Yes. See-through areas stay see-through in WebP, and the quality slider controls how much detail is kept.', 'Yes. See-through areas stay see-through in WebP, and the quality slider controls how much detail is kept.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'PNG to WebP, the short guide',
    'guide' => [
      ['Why make the switch', 'PNG is a heavy format: it keeps every pixel, and product photos and screenshots can weigh megabytes each. On your own website that weight slows pages down. WebP was built for exactly this job, and the same image usually lands at a third of the size or less, looking the same.'],
      ['What to check after converting', 'Open the WebP next to the PNG once and look at edges and text. At the default quality they should match. If a graphic has fine lines, push the slider up a notch. Keep the PNG as your master copy for editing; publish the WebP.'],
      ['The rest of the family', 'More PNG directions live on the <a href="/tools/png-converter/">PNG Converter</a> page, and every WebP option is on the <a href="/tools/webp-converter/">WebP Converter</a> page. The <a href="/tools/image-converter/">Image Converter</a> runs all three formats with a picker, for anything outside the preset pages.'],
    ],
  ],
  'jpg-to-webp' => [
    'name' => 'JPG to WebP Converter',
    'title' => 'JPG to WebP Converter | Convert JPG Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert JPG images to WebP in your browser. Smaller files for your website at the same visible quality. Files never leave your device. Free, no account needed.',
    'h1' => 'JPG to WebP Converter',
    'lede' => 'Shrink JPGs for your website. Turn them into WebP files, right in your browser.',
    'panel' => 'Pick some JPGs',
    'dropBold' => 'Drop JPG images here',
    'dropMeta' => 'JPGs come in, WebPs go out. Other image types work too and also come out as WebP.',
    'srcName' => 'JPG', 'dstName' => 'WebP', 'mime' => 'image/webp', 'ext' => 'webp',
    'dstNote' => 'Want PNG or JPG out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert JPG to WebP',
    'howtoDesc' => 'Turn a JPG image into a WebP in your browser.',
    'howtoSteps' => ['Drop a JPG image into the converter.', 'Set the quality slider. The default keeps photos looking the same.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the WebP.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why turn a JPG into a WebP?', 'WebP makes a smaller file than JPG at the same visible quality, which is why websites use it. A page of product photos loads faster and costs less to serve.', 'WebP makes a smaller file than JPG at the same visible quality, which is why websites use it. A page of product photos loads faster and costs less to serve.'],
      ['Will my photo look different?', 'At the default quality, no. The slider trades size for detail: lower for a smaller file, higher to keep faces and fine detail crisp.', 'At the default quality, no. The slider trades size for detail: lower for a smaller file, higher to keep faces and fine detail crisp.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'JPG to WebP, the short guide',
    'guide' => [
      ['Why make the switch', 'JPG has been the web photo format for decades, and WebP simply compresses better. The same photo at the same visible quality comes out smaller, so pages load faster and image folders take less room. Every modern browser displays WebP, so there is no compatibility catch for your own site.'],
      ['One honest caution', 'Converting a JPG to WebP shrinks the file; it cannot add back detail the JPG already threw away. Start from the best JPG you have, keep it as the master, and publish the WebP. Converting back and forth repeatedly only loses quality.'],
      ['The rest of the family', 'More JPG directions live on the <a href="/tools/jpg-converter/">JPG Converter</a> page, and every WebP option is on the <a href="/tools/webp-converter/">WebP Converter</a> page. The <a href="/tools/image-converter/">Image Converter</a> runs all three formats with a picker, for anything outside the preset pages.'],
    ],
  ],
  'jpg-to-png' => [
    'name' => 'JPG to PNG Converter',
    'title' => 'JPG to PNG Converter | Convert JPG Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert JPG images to PNG in your browser. The format editors prefer, with every pixel kept from here on. Files never leave your device. Free, no account needed.',
    'h1' => 'JPG to PNG Converter',
    'lede' => 'Turn JPG photos into PNGs that keep every pixel, right in your browser.',
    'panel' => 'Pick some JPGs',
    'dropBold' => 'Drop JPG images here',
    'dropMeta' => 'JPGs come in, PNGs go out. Other image types work too and also come out as PNG.',
    'srcName' => 'JPG', 'dstName' => 'PNG', 'mime' => 'image/png', 'ext' => 'png',
    'dstNote' => 'Want JPG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert JPG to PNG',
    'howtoDesc' => 'Turn a JPG image into a PNG in your browser.',
    'howtoSteps' => ['Drop a JPG image into the converter.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the PNG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why turn a JPG into a PNG?', 'PNG is the format editors and design tools prefer for further work, and from here on nothing more is thrown away when you save. It is also the safer pick for graphics with text or sharp lines.', 'PNG is the format editors and design tools prefer for further work, and from here on nothing more is thrown away when you save. It is also the safer pick for graphics with text or sharp lines.'],
      ['Will the picture get sharper?', 'No, and any tool that promises that is stretching the truth. Converting cannot bring back detail the JPG already compressed away. What PNG does is stop further loss from this point on.', 'No, and any tool that promises that is stretching the truth. Converting cannot bring back detail the JPG already compressed away. What PNG does is stop further loss from this point on.'],
      ['Will the file get bigger?', 'Yes, often several times bigger. PNG keeps every pixel instead of compressing like JPG. That trade is worth it for editing, and the wrong one for emailing.', 'Yes, often several times bigger. PNG keeps every pixel instead of compressing like JPG. That trade is worth it for editing, and the wrong one for emailing.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'JPG to PNG, the short guide',
    'guide' => [
      ['Why make the switch', 'JPG saves space by throwing detail away every time it is saved. That is fine for a finished photo and a poor plan for an image you are about to edit, annotate, or reuse. PNG stops the loss: open it, edit it, save it ten times, and the picture stays put.'],
      ['Set expectations first', 'The PNG will look exactly like the JPG you started with, artefacts and all, and it will weigh a lot more. Convert when the next step is editing or design work. Leave photos as JPG when the next step is sending or uploading them somewhere.'],
      ['The rest of the family', 'More JPG directions live on the <a href="/tools/jpg-converter/">JPG Converter</a> page, and every PNG option is on the <a href="/tools/png-converter/">PNG Converter</a> page. The <a href="/tools/image-converter/">Image Converter</a> runs all three formats with a picker, for anything outside the preset pages.'],
    ],
  ],
  'avif-to-jpg' => [
    'name' => 'AVIF to JPG Converter',
    'title' => 'AVIF to JPG Converter | Convert AVIF Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert AVIF images to JPG in your browser. The format everything opens, from the format plenty of apps still refuse. Files never leave your device. Free, no account needed.',
    'h1' => 'AVIF to JPG Converter',
    'lede' => 'Turn AVIF images into JPGs that open anywhere, right in your browser. No uploads, ever.',
    'panel' => 'Pick some AVIFs',
    'dropBold' => 'Drop AVIF images here',
    'dropMeta' => 'AVIFs come in, JPGs go out. Other image types work too and also come out as JPG.',
    'srcName' => 'AVIF', 'dstName' => 'JPG', 'mime' => 'image/jpeg', 'ext' => 'jpg',
    'dstNote' => 'Want PNG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert AVIF to JPG',
    'howtoDesc' => 'Turn an AVIF image into a JPG in your browser.',
    'howtoSteps' => ['Drop an AVIF image into the converter.', 'Set the quality slider. The default suits most photos and screenshots.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the JPG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why would I turn an AVIF into a JPG?', 'AVIF is a newer format that plenty of apps, upload forms, and older devices still cannot open. JPG opens everywhere, so converting ends the argument.', 'AVIF is a newer format that plenty of apps, upload forms, and older devices still cannot open. JPG opens everywhere, so converting ends the argument.'],
      ['What happens to transparent parts of an AVIF?', 'JPG has no transparency, so see-through areas come out white. If you need the transparency kept, convert to PNG instead.', 'JPG has no transparency, so see-through areas come out white. If you need the transparency kept, convert to <a href="/tools/avif-to-png/">PNG</a> instead.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'AVIF to JPG, the short guide',
    'guide' => [
      ['Why make the switch', 'AVIF squeezes photos smaller than JPG can, which is why newer phones and websites use it. The catch is everything else: editors, forms, marketplaces, and older computers that shrug at the file. JPG is the format the whole internet agrees on, so converting is the fastest way to make the picture usable.'],
      ['Picking a quality', 'The default 90% suits photos and screenshots: visibly the same picture, a fraction of the fuss. Drop toward 70% when the file only needs to be looked at once. Push toward 100% for images headed to print or further editing.'],
      ['More converters', 'The <a href="/tools/avif-converter/">AVIF Converter</a> page lists every AVIF direction. Sibling pages: <a href="/tools/avif-to-png/">AVIF to PNG</a>, <a href="/tools/avif-to-webp/">AVIF to WebP</a>, <a href="/tools/jpg-to-avif/">JPG to AVIF</a>, <a href="/tools/png-to-avif/">PNG to AVIF</a>, <a href="/tools/webp-to-avif/">WebP to AVIF</a>, <a href="/tools/heic-to-jpg/">HEIC to JPG</a>, <a href="/tools/webp-to-jpg/">WebP to JPG</a>, <a href="/tools/png-to-jpg/">PNG to JPG</a>, and the <a href="/tools/jpg-converter/">JPG Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'avif-to-png' => [
    'name' => 'AVIF to PNG Converter',
    'title' => 'AVIF to PNG Converter | Convert AVIF Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert AVIF images to PNG in your browser. Every pixel kept, transparency kept, and a format every editor accepts. Files never leave your device. Free, no account needed.',
    'h1' => 'AVIF to PNG Converter',
    'lede' => 'Turn AVIF images into PNGs that keep every pixel, right in your browser.',
    'panel' => 'Pick some AVIFs',
    'dropBold' => 'Drop AVIF images here',
    'dropMeta' => 'AVIFs come in, PNGs go out. Other image types work too and also come out as PNG.',
    'srcName' => 'AVIF', 'dstName' => 'PNG', 'mime' => 'image/png', 'ext' => 'png',
    'dstNote' => 'Want JPG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert AVIF to PNG',
    'howtoDesc' => 'Turn an AVIF image into a PNG in your browser.',
    'howtoSteps' => ['Drop an AVIF image into the converter.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the PNG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why would I turn an AVIF into a PNG?', 'PNG is the format editors and design tools prefer, and it keeps every pixel plus any see-through areas. AVIF is newer than many apps, so converting makes the image welcome everywhere.', 'PNG is the format editors and design tools prefer, and it keeps every pixel plus any see-through areas. AVIF is newer than many apps, so converting makes the image welcome everywhere.'],
      ['Will the file get bigger?', 'Usually, yes. PNG keeps every pixel, so it weighs more than the AVIF it came from. That is the trade for a format everything accepts and edits cleanly.', 'Usually, yes. PNG keeps every pixel, so it weighs more than the AVIF it came from. That is the trade for a format everything accepts and edits cleanly.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'AVIF to PNG, the short guide',
    'guide' => [
      ['Why make the switch', 'AVIF is efficient and new, and new is exactly the problem when an editor or an upload form refuses it. PNG is the safe working format: every pixel preserved, transparency preserved, and accepted by every tool you will ever open. Convert once and the format argument is over.'],
      ['What to expect', 'The picture looks exactly the same and the file usually grows, because PNG stores more and compresses less. Keep the AVIF as the small archive copy if space matters, and work from the PNG.'],
      ['More converters', 'The <a href="/tools/avif-converter/">AVIF Converter</a> page lists every AVIF direction. Sibling pages: <a href="/tools/avif-to-jpg/">AVIF to JPG</a>, <a href="/tools/avif-to-webp/">AVIF to WebP</a>, <a href="/tools/jpg-to-avif/">JPG to AVIF</a>, <a href="/tools/png-to-avif/">PNG to AVIF</a>, <a href="/tools/webp-to-avif/">WebP to AVIF</a>, <a href="/tools/webp-to-png/">WebP to PNG</a>, <a href="/tools/jpg-to-png/">JPG to PNG</a>, <a href="/tools/heic-to-png/">HEIC to PNG</a>, and the <a href="/tools/png-converter/">PNG Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'avif-to-webp' => [
    'name' => 'AVIF to WebP Converter',
    'title' => 'AVIF to WebP Converter | Convert AVIF Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert AVIF images to WebP in your browser. Small files for your website, in the format every modern browser and most site builders accept. Files never leave your device. Free, no account needed.',
    'h1' => 'AVIF to WebP Converter',
    'lede' => 'Turn AVIF images into WebP files your website stack already accepts, right in your browser.',
    'panel' => 'Pick some AVIFs',
    'dropBold' => 'Drop AVIF images here',
    'dropMeta' => 'AVIFs come in, WebPs go out. Other image types work too and also come out as WebP.',
    'srcName' => 'AVIF', 'dstName' => 'WebP', 'mime' => 'image/webp', 'ext' => 'webp',
    'dstNote' => 'Want JPG or PNG out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert AVIF to WebP',
    'howtoDesc' => 'Turn an AVIF image into a WebP in your browser.',
    'howtoSteps' => ['Drop an AVIF image into the converter.', 'Set the quality slider. The default keeps images looking the same.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the WebP.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why would I turn an AVIF into a WebP?', 'WebP is the website image format every modern browser and nearly every site builder, marketplace, and CMS already accepts. AVIF is newer, and plenty of upload pipelines still refuse it.', 'WebP is the website image format every modern browser and nearly every site builder, marketplace, and CMS already accepts. AVIF is newer, and plenty of upload pipelines still refuse it.'],
      ['Does WebP keep transparency?', 'Yes. See-through areas stay see-through in WebP, and the quality slider controls how much detail is kept.', 'Yes. See-through areas stay see-through in WebP, and the quality slider controls how much detail is kept.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'AVIF to WebP, the short guide',
    'guide' => [
      ['Why make the switch', 'AVIF compresses a touch better than WebP, and then the real world gets a vote: site builders, ad platforms, and content tools that happily take WebP still balk at AVIF. Converting keeps the file small and makes it welcome in the places you actually publish.'],
      ['What to check after converting', 'Open the WebP next to the AVIF once and look at edges and text. At the default quality they should match. If a graphic has fine lines, push the slider up a notch.'],
      ['More converters', 'The <a href="/tools/avif-converter/">AVIF Converter</a> page lists every AVIF direction. Sibling pages: <a href="/tools/avif-to-jpg/">AVIF to JPG</a>, <a href="/tools/avif-to-png/">AVIF to PNG</a>, <a href="/tools/jpg-to-avif/">JPG to AVIF</a>, <a href="/tools/png-to-avif/">PNG to AVIF</a>, <a href="/tools/webp-to-avif/">WebP to AVIF</a>, <a href="/tools/png-to-webp/">PNG to WebP</a>, <a href="/tools/jpg-to-webp/">JPG to WebP</a>, and the <a href="/tools/webp-converter/">WebP Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'jpg-to-avif' => [
    'name' => 'JPG to AVIF Converter',
    'title' => 'JPG to AVIF Converter | Convert JPG Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert JPG images to AVIF in your browser. The smallest files modern browsers can show, for websites that accept AVIF. Files never leave your device. Free, no account needed.',
    'h1' => 'JPG to AVIF Converter',
    'lede' => 'Shrink JPGs hard. Turn them into AVIF files, right in your browser.',
    'panel' => 'Pick some JPGs',
    'dropBold' => 'Drop JPG images here',
    'dropMeta' => 'JPGs come in, AVIFs go out. Other image types work too and also come out as AVIF.',
    'srcName' => 'JPG', 'dstName' => 'AVIF', 'mime' => 'image/avif', 'ext' => 'avif',
    'dstNote' => 'Want JPG, PNG, or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert JPG to AVIF',
    'howtoDesc' => 'Turn a JPG image into an AVIF in your browser.',
    'howtoSteps' => ['Drop a JPG image into the converter.', 'Set the quality slider. The default keeps photos looking the same.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the AVIF.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why turn a JPG into an AVIF?', 'AVIF makes a much smaller file than JPG at the same visible quality, so pages load faster. It is the pick for your own website when your hosting and tools accept AVIF.', 'AVIF makes a much smaller file than JPG at the same visible quality, so pages load faster. It is the pick for your own website when your hosting and tools accept AVIF.'],
      ['Which browsers can make AVIF files?', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so; WebP is the fallback that every browser writes.', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so; <a href="/tools/jpg-to-webp/">WebP</a> is the fallback that every browser writes.'],
      ['Will my photo look different?', 'At the default quality, no. The slider trades size for detail: lower for a smaller file, higher to keep faces and fine detail crisp.', 'At the default quality, no. The slider trades size for detail: lower for a smaller file, higher to keep faces and fine detail crisp.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'JPG to AVIF, the short guide',
    'guide' => [
      ['Why make the switch', 'AVIF is the newest of the web image formats and the stingiest with bytes: the same photo at the same visible quality lands well under the JPG size, and often under WebP too. For a photo-heavy page, that is real loading time back.'],
      ['One honest caution', 'AVIF support is still spreading. Every current browser displays it, but plenty of apps, forms, and older tools refuse it, and some browsers cannot write it yet. Keep the JPG as your master copy, and publish the AVIF where you know it is welcome.'],
      ['More converters', 'The <a href="/tools/avif-converter/">AVIF Converter</a> page lists every AVIF direction. Sibling pages: <a href="/tools/avif-to-jpg/">AVIF to JPG</a>, <a href="/tools/avif-to-png/">AVIF to PNG</a>, <a href="/tools/avif-to-webp/">AVIF to WebP</a>, <a href="/tools/png-to-avif/">PNG to AVIF</a>, <a href="/tools/webp-to-avif/">WebP to AVIF</a>, <a href="/tools/jpg-to-webp/">JPG to WebP</a>, <a href="/tools/jpg-to-png/">JPG to PNG</a>, and the <a href="/tools/jpg-converter/">JPG Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'png-to-avif' => [
    'name' => 'PNG to AVIF Converter',
    'title' => 'PNG to AVIF Converter | Convert PNG Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert PNG images to AVIF in your browser. Heavy PNGs become small AVIF files for websites that accept them, with transparency kept. Files never leave your device. Free, no account needed.',
    'h1' => 'PNG to AVIF Converter',
    'lede' => 'Shrink heavy PNGs. Turn them into AVIF files, right in your browser.',
    'panel' => 'Pick some PNGs',
    'dropBold' => 'Drop PNG images here',
    'dropMeta' => 'PNGs come in, AVIFs go out. Other image types work too and also come out as AVIF.',
    'srcName' => 'PNG', 'dstName' => 'AVIF', 'mime' => 'image/avif', 'ext' => 'avif',
    'dstNote' => 'Want PNG, JPG, or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert PNG to AVIF',
    'howtoDesc' => 'Turn a PNG image into an AVIF in your browser.',
    'howtoSteps' => ['Drop a PNG image into the converter.', 'Set the quality slider. The default keeps images looking the same.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the AVIF.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why turn a PNG into an AVIF?', 'PNG files are heavy, and AVIF carries the same picture at a fraction of the size. For images headed to a website that accepts AVIF, the page loads faster and the folder weighs less.', 'PNG files are heavy, and AVIF carries the same picture at a fraction of the size. For images headed to a website that accepts AVIF, the page loads faster and the folder weighs less.'],
      ['Does AVIF keep transparency?', 'Yes. See-through areas stay see-through in AVIF, and the quality slider controls how much detail is kept.', 'Yes. See-through areas stay see-through in AVIF, and the quality slider controls how much detail is kept.'],
      ['Which browsers can make AVIF files?', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so; WebP is the fallback that every browser writes.', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so; <a href="/tools/png-to-webp/">WebP</a> is the fallback that every browser writes.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'PNG to AVIF, the short guide',
    'guide' => [
      ['Why make the switch', 'PNG keeps every pixel, and product photos and screenshots can weigh megabytes each. AVIF was built to carry that same picture in far fewer bytes, transparency included. On a website that accepts it, the swap is close to free speed.'],
      ['Set expectations first', 'AVIF is still the new kid: browsers display it, but plenty of apps and upload pipelines refuse it, and some browsers cannot write it yet. Keep the PNG as your master for editing, and publish the AVIF.'],
      ['More converters', 'The <a href="/tools/avif-converter/">AVIF Converter</a> page lists every AVIF direction. Sibling pages: <a href="/tools/avif-to-jpg/">AVIF to JPG</a>, <a href="/tools/avif-to-png/">AVIF to PNG</a>, <a href="/tools/avif-to-webp/">AVIF to WebP</a>, <a href="/tools/jpg-to-avif/">JPG to AVIF</a>, <a href="/tools/webp-to-avif/">WebP to AVIF</a>, <a href="/tools/png-to-webp/">PNG to WebP</a>, <a href="/tools/png-to-jpg/">PNG to JPG</a>, and the <a href="/tools/png-converter/">PNG Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'webp-to-avif' => [
    'name' => 'WebP to AVIF Converter',
    'title' => 'WebP to AVIF Converter | Convert WebP Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert WebP images to AVIF in your browser. Even smaller files for websites that accept AVIF, with transparency kept. Files never leave your device. Free, no account needed.',
    'h1' => 'WebP to AVIF Converter',
    'lede' => 'Squeeze WebP files further. Turn them into AVIF files, right in your browser.',
    'panel' => 'Pick some WebPs',
    'dropBold' => 'Drop WebP images here',
    'dropMeta' => 'WebPs come in, AVIFs go out. Other image types work too and also come out as AVIF.',
    'srcName' => 'WebP', 'dstName' => 'AVIF', 'mime' => 'image/avif', 'ext' => 'avif',
    'dstNote' => 'Want WebP, PNG, or JPG out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert WebP to AVIF',
    'howtoDesc' => 'Turn a WebP image into an AVIF in your browser.',
    'howtoSteps' => ['Drop a WebP image into the converter.', 'Set the quality slider. The default keeps images looking the same.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the AVIF.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why turn a WebP into an AVIF?', 'AVIF usually squeezes the same picture smaller than WebP does. If your website stack accepts AVIF, the pages get lighter still.', 'AVIF usually squeezes the same picture smaller than WebP does. If your website stack accepts AVIF, the pages get lighter still.'],
      ['Does AVIF keep transparency?', 'Yes. See-through areas stay see-through in AVIF, and the quality slider controls how much detail is kept.', 'Yes. See-through areas stay see-through in AVIF, and the quality slider controls how much detail is kept.'],
      ['Which browsers can make AVIF files?', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so, and the WebP you started with is already a fine web format.', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so, and the WebP you started with is already a fine web format.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'WebP to AVIF, the short guide',
    'guide' => [
      ['Why make the switch', 'WebP already made your images small; AVIF is the next squeeze. At the same visible quality it usually lands smaller again, which adds up across a photo-heavy site. The trade is reach: WebP is accepted in more places today.'],
      ['One honest caution', 'Converting from one compressed format to another cannot add detail back. Start from the best WebP you have, keep it as the master, and publish the AVIF only where you know it is welcome.'],
      ['More converters', 'The <a href="/tools/avif-converter/">AVIF Converter</a> page lists every AVIF direction. Sibling pages: <a href="/tools/avif-to-jpg/">AVIF to JPG</a>, <a href="/tools/avif-to-png/">AVIF to PNG</a>, <a href="/tools/avif-to-webp/">AVIF to WebP</a>, <a href="/tools/jpg-to-avif/">JPG to AVIF</a>, <a href="/tools/png-to-avif/">PNG to AVIF</a>, <a href="/tools/webp-to-png/">WebP to PNG</a>, <a href="/tools/webp-to-jpg/">WebP to JPG</a>, and the <a href="/tools/webp-converter/">WebP Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'gif-to-jpg' => [
    'name' => 'GIF to JPG Converter',
    'title' => 'GIF to JPG Converter | Convert GIF Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert GIF images to JPG in your browser. A still JPG from any GIF, in the format everything opens. Files never leave your device. Free, no account needed.',
    'h1' => 'GIF to JPG Converter',
    'lede' => 'Turn GIFs into JPG stills that open anywhere, right in your browser.',
    'panel' => 'Pick some GIFs',
    'dropBold' => 'Drop GIF images here',
    'dropMeta' => 'GIFs come in, JPGs go out. Other image types work too and also come out as JPG.',
    'srcName' => 'GIF', 'dstName' => 'JPG', 'mime' => 'image/jpeg', 'ext' => 'jpg',
    'dstNote' => 'Want PNG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert GIF to JPG',
    'howtoDesc' => 'Turn a GIF image into a JPG still in your browser.',
    'howtoSteps' => ['Drop a GIF image into the converter.', 'Set the quality slider. The default suits most images.', 'Bum Bum converts the first frame right in your browser; your file never leaves your device.', 'Download the JPG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['What happens to an animated GIF?', 'You get a JPG of the first frame. JPG is a still format, so the animation stays behind in the GIF. For a moving result, the GIF to MP4 Converter keeps the motion as video.', 'You get a JPG of the first frame. JPG is a still format, so the animation stays behind in the GIF. For a moving result, the <a href="/tools/gif-to-mp4/">GIF to MP4 Converter</a> keeps the motion as video.'],
      ['What happens to transparent parts of a GIF?', 'JPG has no transparency, so see-through areas come out white. If you need the transparency kept, convert to PNG instead.', 'JPG has no transparency, so see-through areas come out white. If you need the transparency kept, convert to <a href="/tools/gif-to-png/">PNG</a> instead.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'GIF to JPG, the short guide',
    'guide' => [
      ['Why make the switch', 'Sometimes the job is a still: a thumbnail, a product shot, a frame for a document or a listing that refuses GIF outright. JPG opens everywhere and stays small, so pulling the first frame into a JPG ends the format argument.'],
      ['Know what you are getting', 'An animated GIF becomes a still of its first frame. If the first frame is a fade-in or a title card, that is the picture you get. When the motion is the point, convert the GIF to MP4 instead and keep every frame.'],
      ['More converters', 'The <a href="/tools/gif-converter/">GIF Converter</a> page lists every GIF direction. Sibling pages: <a href="/tools/gif-to-png/">GIF to PNG</a>, <a href="/tools/gif-to-webp/">GIF to WebP</a>, <a href="/tools/gif-to-mp4/">GIF to MP4</a>, <a href="/tools/mp4-to-gif/">MP4 to GIF</a>, <a href="/tools/webp-to-jpg/">WebP to JPG</a>, <a href="/tools/png-to-jpg/">PNG to JPG</a>, <a href="/tools/avif-to-jpg/">AVIF to JPG</a>, and the <a href="/tools/jpg-converter/">JPG Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'gif-to-png' => [
    'name' => 'GIF to PNG Converter',
    'title' => 'GIF to PNG Converter | Convert GIF Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert GIF images to PNG in your browser. A crisp still with transparency kept, in the format editors prefer. Files never leave your device. Free, no account needed.',
    'h1' => 'GIF to PNG Converter',
    'lede' => 'Turn GIFs into PNG stills that keep every pixel, right in your browser.',
    'panel' => 'Pick some GIFs',
    'dropBold' => 'Drop GIF images here',
    'dropMeta' => 'GIFs come in, PNGs go out. Other image types work too and also come out as PNG.',
    'srcName' => 'GIF', 'dstName' => 'PNG', 'mime' => 'image/png', 'ext' => 'png',
    'dstNote' => 'Want JPG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert GIF to PNG',
    'howtoDesc' => 'Turn a GIF image into a PNG still in your browser.',
    'howtoSteps' => ['Drop a GIF image into the converter.', 'Bum Bum converts the first frame right in your browser; your file never leaves your device.', 'Download the PNG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['What happens to an animated GIF?', 'You get a PNG of the first frame. PNG is a still format, so the animation stays behind in the GIF. For a moving result, the GIF to MP4 Converter keeps the motion as video.', 'You get a PNG of the first frame. PNG is a still format, so the animation stays behind in the GIF. For a moving result, the <a href="/tools/gif-to-mp4/">GIF to MP4 Converter</a> keeps the motion as video.'],
      ['Does PNG keep the GIF transparency?', 'Yes. See-through areas stay see-through in PNG, which is one of the main reasons to pick it over JPG.', 'Yes. See-through areas stay see-through in PNG, which is one of the main reasons to pick it over JPG.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'GIF to PNG, the short guide',
    'guide' => [
      ['Why make the switch', 'GIF is an old format with a small color palette, and plenty of editors and design tools would rather have a PNG. Converting gives you a still that keeps its transparency, edits cleanly, and can be saved again and again with nothing more thrown away.'],
      ['Know what you are getting', 'An animated GIF becomes a still of its first frame. If the first frame is a fade-in or a title card, that is the picture you get. When the motion is the point, convert the GIF to MP4 instead and keep every frame.'],
      ['More converters', 'The <a href="/tools/gif-converter/">GIF Converter</a> page lists every GIF direction. Sibling pages: <a href="/tools/gif-to-jpg/">GIF to JPG</a>, <a href="/tools/gif-to-webp/">GIF to WebP</a>, <a href="/tools/gif-to-mp4/">GIF to MP4</a>, <a href="/tools/mp4-to-gif/">MP4 to GIF</a>, <a href="/tools/webp-to-png/">WebP to PNG</a>, <a href="/tools/jpg-to-png/">JPG to PNG</a>, <a href="/tools/avif-to-png/">AVIF to PNG</a>, and the <a href="/tools/png-converter/">PNG Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'gif-to-webp' => [
    'name' => 'GIF to WebP Converter',
    'title' => 'GIF to WebP Converter | Convert GIF Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert GIF images to WebP in your browser. A much smaller still for your website, with transparency kept. Files never leave your device. Free, no account needed.',
    'h1' => 'GIF to WebP Converter',
    'lede' => 'Turn GIFs into small WebP stills for your website, right in your browser.',
    'panel' => 'Pick some GIFs',
    'dropBold' => 'Drop GIF images here',
    'dropMeta' => 'GIFs come in, WebPs go out. Other image types work too and also come out as WebP.',
    'srcName' => 'GIF', 'dstName' => 'WebP', 'mime' => 'image/webp', 'ext' => 'webp',
    'dstNote' => 'Want JPG or PNG out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert GIF to WebP',
    'howtoDesc' => 'Turn a GIF image into a WebP still in your browser.',
    'howtoSteps' => ['Drop a GIF image into the converter.', 'Set the quality slider. The default keeps images looking the same.', 'Bum Bum converts the first frame right in your browser; your file never leaves your device.', 'Download the WebP.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['What happens to an animated GIF?', 'You get a WebP of the first frame, as a still. This page makes stills; for a moving result, the GIF to MP4 Converter keeps the motion as video.', 'You get a WebP of the first frame, as a still. This page makes stills; for a moving result, the <a href="/tools/gif-to-mp4/">GIF to MP4 Converter</a> keeps the motion as video.'],
      ['Does WebP keep the GIF transparency?', 'Yes. See-through areas stay see-through in WebP, and the quality slider controls how much detail is kept.', 'Yes. See-through areas stay see-through in WebP, and the quality slider controls how much detail is kept.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'GIF to WebP, the short guide',
    'guide' => [
      ['Why make the switch', 'A GIF used as a still image is carrying a heavy old format for a light job. WebP holds the same picture at a fraction of the size, transparency included, which is why websites use it. Same picture, much lighter page.'],
      ['Know what you are getting', 'An animated GIF becomes a still of its first frame on this page. If the first frame is a fade-in or a title card, that is the picture you get. When the motion is the point, convert the GIF to MP4 instead and keep every frame.'],
      ['More converters', 'The <a href="/tools/gif-converter/">GIF Converter</a> page lists every GIF direction. Sibling pages: <a href="/tools/gif-to-jpg/">GIF to JPG</a>, <a href="/tools/gif-to-png/">GIF to PNG</a>, <a href="/tools/gif-to-mp4/">GIF to MP4</a>, <a href="/tools/mp4-to-gif/">MP4 to GIF</a>, <a href="/tools/png-to-webp/">PNG to WebP</a>, <a href="/tools/jpg-to-webp/">JPG to WebP</a>, <a href="/tools/avif-to-webp/">AVIF to WebP</a>, and the <a href="/tools/webp-converter/">WebP Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'bmp-to-jpg' => [
    'name' => 'BMP to JPG Converter',
    'title' => 'BMP to JPG Converter | Convert BMP Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert BMP images to JPG in your browser. Huge old bitmap files become small JPGs that open and send anywhere. Files never leave your device. Free, no account needed.',
    'h1' => 'BMP to JPG Converter',
    'lede' => 'Turn heavy BMP bitmaps into small JPGs, right in your browser.',
    'panel' => 'Pick some BMPs',
    'dropBold' => 'Drop BMP images here',
    'dropMeta' => 'BMPs come in, JPGs go out. Other image types work too and also come out as JPG.',
    'srcName' => 'BMP', 'dstName' => 'JPG', 'mime' => 'image/jpeg', 'ext' => 'jpg',
    'dstNote' => 'Want PNG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert BMP to JPG',
    'howtoDesc' => 'Turn a BMP image into a JPG in your browser.',
    'howtoSteps' => ['Drop a BMP image into the converter.', 'Set the quality slider. The default suits most images.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the JPG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why would I turn a BMP into a JPG?', 'BMP files are enormous, because the format barely compresses anything, and many upload forms refuse them. A JPG carries the same picture at a small fraction of the size and opens everywhere.', 'BMP files are enormous, because the format barely compresses anything, and many upload forms refuse them. A JPG carries the same picture at a small fraction of the size and opens everywhere.'],
      ['How much smaller will the JPG be?', 'A lot. BMP screenshots and scans often shrink to a twentieth of their size or less at the default quality, and they look the same on screen.', 'A lot. BMP screenshots and scans often shrink to a twentieth of their size or less at the default quality, and they look the same on screen.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'BMP to JPG, the short guide',
    'guide' => [
      ['Why make the switch', 'BMP is the bitmap format Windows grew up with: honest pixels and almost no compression, which means a simple screenshot can weigh ten megabytes. Email, forms, and listings all push back on files like that. JPG keeps the picture and drops the weight.'],
      ['Picking a quality', 'The default 90% suits screenshots and scans: visibly the same picture, a fraction of the size. Push toward 100% if the image is headed for further editing, and keep the BMP as the master copy.'],
      ['More converters', 'Sibling pages: <a href="/tools/bmp-to-png/">BMP to PNG</a>, <a href="/tools/bmp-to-webp/">BMP to WebP</a>, <a href="/tools/png-to-jpg/">PNG to JPG</a>, <a href="/tools/webp-to-jpg/">WebP to JPG</a>, <a href="/tools/gif-to-jpg/">GIF to JPG</a>, <a href="/tools/avif-to-jpg/">AVIF to JPG</a>, <a href="/tools/heic-to-jpg/">HEIC to JPG</a>, and the <a href="/tools/jpg-converter/">JPG Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'bmp-to-png' => [
    'name' => 'BMP to PNG Converter',
    'title' => 'BMP to PNG Converter | Convert BMP Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert BMP images to PNG in your browser. Every pixel kept, in the format modern editors and forms accept. Files never leave your device. Free, no account needed.',
    'h1' => 'BMP to PNG Converter',
    'lede' => 'Turn BMP bitmaps into PNGs that keep every pixel, right in your browser.',
    'panel' => 'Pick some BMPs',
    'dropBold' => 'Drop BMP images here',
    'dropMeta' => 'BMPs come in, PNGs go out. Other image types work too and also come out as PNG.',
    'srcName' => 'BMP', 'dstName' => 'PNG', 'mime' => 'image/png', 'ext' => 'png',
    'dstNote' => 'Want JPG or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert BMP to PNG',
    'howtoDesc' => 'Turn a BMP image into a PNG in your browser.',
    'howtoSteps' => ['Drop a BMP image into the converter.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the PNG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why would I turn a BMP into a PNG?', 'PNG is the modern home for pixel-perfect images: editors, forms, and websites accept it, and it compresses honestly, so the file shrinks while every pixel survives. BMP barely compresses and plenty of tools refuse it.', 'PNG is the modern home for pixel-perfect images: editors, forms, and websites accept it, and it compresses honestly, so the file shrinks while every pixel survives. BMP barely compresses and plenty of tools refuse it.'],
      ['Will the picture change?', 'No. Both formats keep every pixel, so the PNG looks exactly like the BMP. It will usually be much smaller, because PNG compresses and BMP mostly does not.', 'No. Both formats keep every pixel, so the PNG looks exactly like the BMP. It will usually be much smaller, because PNG compresses and BMP mostly does not.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'BMP to PNG, the short guide',
    'guide' => [
      ['Why make the switch', 'BMP and PNG both keep every pixel; PNG just stores them far more cleverly and is accepted everywhere modern. Converting is the rare upgrade with no downside: same picture, smaller file, wider welcome.'],
      ['When to pick JPG instead', 'If the image is a photo and the destination is email or an upload form, JPG shrinks it much further and nobody can tell the difference on screen. PNG is the pick when the pixels themselves matter: screenshots with text, diagrams, and anything headed for editing.'],
      ['More converters', 'Sibling pages: <a href="/tools/bmp-to-jpg/">BMP to JPG</a>, <a href="/tools/bmp-to-webp/">BMP to WebP</a>, <a href="/tools/webp-to-png/">WebP to PNG</a>, <a href="/tools/jpg-to-png/">JPG to PNG</a>, <a href="/tools/gif-to-png/">GIF to PNG</a>, <a href="/tools/avif-to-png/">AVIF to PNG</a>, <a href="/tools/heic-to-png/">HEIC to PNG</a>, and the <a href="/tools/png-converter/">PNG Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'bmp-to-webp' => [
    'name' => 'BMP to WebP Converter',
    'title' => 'BMP to WebP Converter | Convert BMP Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert BMP images to WebP in your browser. Giant bitmap files become small WebP images for your website. Files never leave your device. Free, no account needed.',
    'h1' => 'BMP to WebP Converter',
    'lede' => 'Turn giant BMP bitmaps into small WebP files for your website, right in your browser.',
    'panel' => 'Pick some BMPs',
    'dropBold' => 'Drop BMP images here',
    'dropMeta' => 'BMPs come in, WebPs go out. Other image types work too and also come out as WebP.',
    'srcName' => 'BMP', 'dstName' => 'WebP', 'mime' => 'image/webp', 'ext' => 'webp',
    'dstNote' => 'Want JPG or PNG out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert BMP to WebP',
    'howtoDesc' => 'Turn a BMP image into a WebP in your browser.',
    'howtoSteps' => ['Drop a BMP image into the converter.', 'Set the quality slider. The default keeps images looking the same.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the WebP.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['Why would I turn a BMP into a WebP?', 'BMP files are far too heavy for a website. WebP carries the same picture at a small fraction of the size, so pages load faster and image folders stay light.', 'BMP files are far too heavy for a website. WebP carries the same picture at a small fraction of the size, so pages load faster and image folders stay light.'],
      ['How much smaller will the WebP be?', 'Often a tenth of the BMP size or less at the default quality. BMP barely compresses at all, so almost any modern format is a dramatic shrink.', 'Often a tenth of the BMP size or less at the default quality. BMP barely compresses at all, so almost any modern format is a dramatic shrink.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'BMP to WebP, the short guide',
    'guide' => [
      ['Why make the switch', 'A BMP on a website is a brick in the page: megabytes where kilobytes would do. WebP was built for exactly this rescue, holding the picture at a size browsers love. If the BMPs came from an old scanner or an old Windows app, this is the fastest way to make them web-ready.'],
      ['What to check after converting', 'Open the WebP next to the BMP once and look at edges and text. At the default quality they should match. Keep the BMP as the master copy if you ever need the original pixels back.'],
      ['More converters', 'Sibling pages: <a href="/tools/bmp-to-jpg/">BMP to JPG</a>, <a href="/tools/bmp-to-png/">BMP to PNG</a>, <a href="/tools/png-to-webp/">PNG to WebP</a>, <a href="/tools/jpg-to-webp/">JPG to WebP</a>, <a href="/tools/gif-to-webp/">GIF to WebP</a>, <a href="/tools/avif-to-webp/">AVIF to WebP</a>, and the <a href="/tools/webp-converter/">WebP Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'gif-to-avif' => [
    'name' => 'GIF to AVIF Converter',
    'title' => 'GIF to AVIF Converter | Convert GIF Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert GIF images to AVIF in your browser. A still of the first frame at the smallest size going, transparency kept. Files never leave your device. Free, no account needed.',
    'h1' => 'GIF to AVIF Converter',
    'lede' => 'Turn GIFs into tiny AVIF stills for your website, right in your browser.',
    'panel' => 'Pick some GIFs',
    'dropBold' => 'Drop GIF images here',
    'dropMeta' => 'GIFs come in, AVIFs go out. Other image types work too and also come out as AVIF.',
    'srcName' => 'GIF', 'dstName' => 'AVIF', 'mime' => 'image/avif', 'ext' => 'avif',
    'dstNote' => 'Want JPG, PNG, or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert GIF to AVIF',
    'howtoDesc' => 'Turn a GIF image into an AVIF still in your browser.',
    'howtoSteps' => ['Drop a GIF image into the converter.', 'Set the quality slider. The default keeps images looking the same.', 'Bum Bum converts the first frame right in your browser; your file never leaves your device.', 'Download the AVIF.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['What happens to an animated GIF?', 'You get an AVIF of the first frame, as a still. This page makes stills; for a moving result, the GIF to MP4 Converter keeps the motion as video.', 'You get an AVIF of the first frame, as a still. This page makes stills; for a moving result, the <a href="/tools/gif-to-mp4/">GIF to MP4 Converter</a> keeps the motion as video.'],
      ['Which browsers can make AVIF files?', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so; WebP is the fallback that every browser writes.', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so; <a href="/tools/gif-to-webp/">WebP</a> is the fallback that every browser writes.'],
      ['Does AVIF keep the GIF transparency?', 'Yes. See-through areas stay see-through in AVIF, and the quality slider controls how much detail is kept.', 'Yes. See-through areas stay see-through in AVIF, and the quality slider controls how much detail is kept.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'GIF to AVIF, the short guide',
    'guide' => [
      ['Why make the switch', 'A GIF used as a still image is the heaviest way to carry a picture. AVIF holds the same frame at a fraction of the size, transparency included. For a page full of thumbnails or reaction stills, that is real loading time back.'],
      ['Know what you are getting', 'An animated GIF becomes a still of its first frame on this page. If the first frame is a fade-in or a title card, that is the picture you get. When the motion is the point, convert the GIF to MP4 instead and keep every frame.'],
      ['More converters', 'The <a href="/tools/gif-converter/">GIF Converter</a> page lists every GIF direction, and the <a href="/tools/avif-converter/">AVIF Converter</a> lists every AVIF one. Sibling pages: <a href="/tools/gif-to-jpg/">GIF to JPG</a>, <a href="/tools/gif-to-png/">GIF to PNG</a>, <a href="/tools/gif-to-webp/">GIF to WebP</a>, <a href="/tools/gif-to-mp4/">GIF to MP4</a>, <a href="/tools/jpg-to-avif/">JPG to AVIF</a>, and <a href="/tools/png-to-avif/">PNG to AVIF</a>. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'bmp-to-avif' => [
    'name' => 'BMP to AVIF Converter',
    'title' => 'BMP to AVIF Converter | Convert BMP Images in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert BMP images to AVIF in your browser. Giant bitmap files become the smallest images modern browsers can show. Files never leave your device. Free, no account needed.',
    'h1' => 'BMP to AVIF Converter',
    'lede' => 'Turn giant BMP bitmaps into tiny AVIF files for your website, right in your browser.',
    'panel' => 'Pick some BMPs',
    'dropBold' => 'Drop BMP images here',
    'dropMeta' => 'BMPs come in, AVIFs go out. Other image types work too and also come out as AVIF.',
    'srcName' => 'BMP', 'dstName' => 'AVIF', 'mime' => 'image/avif', 'ext' => 'avif',
    'dstNote' => 'Want JPG, PNG, or WebP out instead? The <a href="/tools/image-converter/">Image Converter</a> runs every direction.',
    'howtoName' => 'How to convert BMP to AVIF',
    'howtoDesc' => 'Turn a BMP image into an AVIF in your browser.',
    'howtoSteps' => ['Drop a BMP image into the converter.', 'Set the quality slider. The default keeps images looking the same.', 'Bum Bum converts it right in your browser; your file never leaves your device.', 'Download the AVIF.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['How much smaller will the AVIF be?', 'Often a twentieth of the BMP size or less. BMP barely compresses at all, and AVIF is the stingiest format going, so the shrink is dramatic.', 'Often a twentieth of the BMP size or less. BMP barely compresses at all, and AVIF is the stingiest format going, so the shrink is dramatic.'],
      ['Which browsers can make AVIF files?', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so; WebP is the fallback that every browser writes.', 'Chrome writes AVIF right in the browser, and recent Safari versions can too. If your browser cannot write AVIF, the converter will say so; <a href="/tools/bmp-to-webp/">WebP</a> is the fallback that every browser writes.'],
      ['Will my picture look different?', 'At the default quality, no. The slider trades size for detail: lower for a smaller file, higher to keep fine detail crisp.', 'At the default quality, no. The slider trades size for detail: lower for a smaller file, higher to keep fine detail crisp.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'BMP to AVIF, the short guide',
    'guide' => [
      ['Why make the switch', 'A BMP is a brick: megabytes where kilobytes would do, usually saved by an old scanner or an old Windows app. AVIF is the opposite extreme, the smallest file a modern browser can show. This page takes a picture from one end of that story to the other in seconds.'],
      ['One honest caution', 'AVIF support is still spreading. Every current browser displays it, but plenty of apps, forms, and older tools refuse it. Keep the BMP as your master copy, and publish the AVIF where you know it is welcome. When a destination refuses AVIF, BMP to WebP is the safer shrink.'],
      ['More converters', 'Sibling pages: <a href="/tools/bmp-to-jpg/">BMP to JPG</a>, <a href="/tools/bmp-to-png/">BMP to PNG</a>, <a href="/tools/bmp-to-webp/">BMP to WebP</a>, <a href="/tools/jpg-to-avif/">JPG to AVIF</a>, <a href="/tools/png-to-avif/">PNG to AVIF</a>, <a href="/tools/webp-to-avif/">WebP to AVIF</a>, and the <a href="/tools/avif-converter/">AVIF Converter</a> hub. The <a href="/tools/image-converter/">Image Converter</a> runs every direction with a picker.'],
    ],
  ],
  'ico-to-png' => [
    'name' => 'ICO to PNG Converter',
    'title' => 'ICO to PNG Converter | Convert Icon Files in Your Browser | Leave It to Bum Bum',
    'desc' => 'Convert ICO icon files to PNG in your browser. Pull the picture out of a Windows icon or favicon so any editor can open it. Files never leave your device. Free, no account needed.',
    'h1' => 'ICO to PNG Converter',
    'lede' => 'Got an icon file nothing will open? Turn ICO files into PNGs, right in your browser.',
    'panel' => 'Pick some ICOs',
    'dropBold' => 'Drop ICO files here',
    'dropMeta' => 'ICOs come in, PNGs go out. Other image types work too and also come out as PNG.',
    'srcName' => 'ICO', 'dstName' => 'PNG', 'mime' => 'image/png', 'ext' => 'png',
    'dstNote' => 'Want an ICO instead? The <a href="/tools/png-to-ico/">PNG to ICO Converter</a> runs the trip in reverse.',
    'howtoName' => 'How to convert ICO to PNG',
    'howtoDesc' => 'Turn an ICO icon file into a PNG in your browser.',
    'howtoSteps' => ['Drop an ICO file into the converter.', 'Bum Bum draws the icon at its stored size right in your browser; your file never leaves your device.', 'Download the PNG.'],
    'faq' => [
      ['Do I need an account?', 'No. Convert as a guest. It is free, with no limits. See pricing: https://leaveittobumbum.com/pricing/.', 'No. Convert as a guest. It is free, with no limits. <a href="/pricing/">See pricing</a>.'],
      ['Do my images upload anywhere?', 'No. Your files never leave your device. Conversion happens right in your browser.', 'No. Your files never leave your device. Conversion happens right in your browser.'],
      ['What is an ICO file?', 'ICO is the Windows icon format: the little pictures on shortcuts, apps, and browser tabs (favicons). One ICO can hold the same icon at several sizes, and most editors refuse to open the file at all.', 'ICO is the Windows icon format: the little pictures on shortcuts, apps, and browser tabs (favicons). One ICO can hold the same icon at several sizes, and most editors refuse to open the file at all.'],
      ['Which size comes out?', 'The PNG comes out at the largest size your browser can draw from the icon, up to 256 by 256. Icons are small pictures; a PNG of one will not turn into a poster.', 'The PNG comes out at the largest size your browser can draw from the icon, up to 256 by 256. Icons are small pictures; a PNG of one will not turn into a poster.'],
      ['Can I convert a batch?', 'Yes, up to 20 images at a time.', 'Yes, up to 20 images at a time.'],
    ],
    'guideTitle' => 'ICO to PNG, the short guide',
    'guide' => [
      ['Why make the switch', 'Icons get trapped in ICO files: a logo from an old project, a favicon you want to reuse, an app icon you need on a slide. PNG is the format every editor, slide deck, and design tool accepts, so converting the icon out ends the argument.'],
      ['What to expect on size', 'An ICO holds small pictures, 256 pixels at the very largest. The PNG you get matches that size. It is perfect for reuse as an icon or a small graphic, and it will look soft if you blow it up big, because the pixels were never there.'],
      ['More converters', 'The reverse trip lives at <a href="/tools/png-to-ico/">PNG to ICO</a> and <a href="/tools/jpg-to-ico/">JPG to ICO</a>. More ways out of an icon: the <a href="/tools/image-converter/">Image Converter</a> turns the PNG into JPG, WebP, or AVIF next. Sibling stills: <a href="/tools/png-to-jpg/">PNG to JPG</a> and <a href="/tools/png-to-webp/">PNG to WebP</a>.'],
    ],
  ],
];
$bbSlug = isset($bbImageMode) && isset($bbModes[$bbImageMode]) ? $bbImageMode : 'image-converter';
$bbM = $bbModes[$bbSlug];
$bbLocked = $bbSlug !== 'image-converter';
$bbUrl = 'https://leaveittobumbum.com/tools/' . $bbSlug . '/';
$bbMimeJs = $bbLocked ? $bbM['mime'] : '';
$bbExtJs = $bbLocked ? $bbM['ext'] : '';
$bbFaqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($bbM['faq'] as $bbQa) { $bbFaqLd['mainEntity'][] = ['@type' => 'Question', 'name' => $bbQa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $bbQa[1]]]; }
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
details{border-top:1px solid var(--line);padding:10px 0}details:last-child{border-bottom:1px solid var(--line)}summary{font-weight:800;cursor:pointer;list-style:none}summary::before{content:"+ ";color:var(--accent,#b3541e)}details[open] summary::before{content:"- "}
@media (max-width:860px){main.shell{display:flex;flex-direction:column}main.shell>p.lede.bb-desc{order:40}main.shell>section#faq{order:50}main.shell>section[aria-label="More tiny tools"]{order:60}main.shell>section[aria-label="Guide"]{order:70}}
</style></head><body><?php $showMeter = true; require dirname(__DIR__, 2) . '/includes/site-header.php'; ?><main class="shell"><?php $crumbTrail=[["label"=>"Toolbox","url"=>"/tools/"],["label"=>$bbM['name']]]; require dirname(__DIR__,2)."/includes/breadcrumbs.php"; ?><p class="eyebrow">Bum Bum's toolbox</p><div class="tool-head"><img class="tool-mascot-page" src="/bum/icons/image-converter.png" alt="<?= htmlspecialchars($bbM['name']) ?>"><div><h1><?= htmlspecialchars($bbM['h1']) ?></h1><p class="lede bb-desc"><?= htmlspecialchars($bbM['lede']) ?></p></div></div>
<?php if (!$user && !$isGuest): ?><section class="panel"><h2>Sign in to convert images</h2><a class="button" href="/account/?next=<?= urlencode('/tools/' . $bbSlug . '/') ?>">Sign in or create an account</a></section>
<?php else: ?>

<section class="panel" id="uploadPanel">
<h2><?= htmlspecialchars($bbM['panel']) ?></h2>
<div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Choose image files">
<p style="font-size:40px;margin:0">🖼️</p>
<p><b><?= htmlspecialchars($bbM['dropBold']) ?></b>, or pick them below. Several at once works.</p>
<p class="meta" style="font-size:13px;opacity:.75"><?= htmlspecialchars($bbM['dropMeta']) ?></p>
</div>
<input type="file" id="fileInput" accept="image/*" multiple class="hidden">
<div class="btnrow"><button type="button" class="button secondary" id="btnPick">Choose images</button></div>
<div class="controls">
<?php if (!$bbLocked): ?><div><label>Convert to<select id="formatSel"><option value="image/png">PNG</option><option value="image/jpeg">JPG</option><option value="image/webp">WebP</option><option value="image/avif">AVIF</option></select></label></div>
<div id="qualityWrap"><label>Quality: <span id="qualityVal">90</span>%<input type="range" id="qualityRange" min="10" max="100" step="5" value="90"></label><p class="time-hint">PNG is always lossless, so quality only applies to JPG and WebP.</p></div>
<?php else: ?><div><label>Convert to</label><p style="margin:6px 0 0;font-weight:800"><?= htmlspecialchars($bbM['dstName']) ?></p><p class="time-hint"><?= $bbM['dstNote'] ?></p></div>
<?php if ($bbM['mime'] === 'image/png'): ?><div><label>Quality</label><p class="time-hint" style="margin-top:6px">PNG is lossless, so there is no quality setting. What goes in is what comes out, pixel for pixel.</p></div>
<?php else: ?><div id="qualityWrap"><label>Quality: <span id="qualityVal">90</span>%<input type="range" id="qualityRange" min="10" max="100" step="5" value="90"></label><p class="time-hint">Higher keeps more detail. Lower makes a smaller file.</p></div>
<?php endif; ?>
<?php endif; ?>
</div>
<div class="btnrow"><button type="button" class="button hidden" id="convertBtn">Convert</button><button type="button" class="button secondary hidden" id="clearBtn">Clear</button></div>
<div class="progress-wrap hidden" id="convProgress"><div class="progress-bar"><div id="barFill"></div></div><p id="progText">Working...</p></div>
<p id="convError" class="error"></p>
<div id="resultList"></div>
</section>
<?php endif; ?>
<section class="panel" id="faq" aria-label="Frequently asked questions">
<h2 style="margin-top:0">Questions, answered</h2>
<?php foreach ($bbM['faq'] as $bbQa): ?><details>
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
<script>
const BB_TOOL_KEY='<?= $bbSlug ?>',BB_LOCKED_MIME='<?= $bbMimeJs ?>',BB_LOCKED_EXT='<?= $bbExtJs ?>';
function esc(s){return String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
async function apiCall(payload){const session=await fetch('/api/session.php').then(r=>r.json());const response=await fetch('/api/tools/image-converter.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({...payload,csrf:session.csrf})});let data={};try{data=await response.json()}catch(e){}return{response,data}}
bbTrack('tool_opened',{tool:BB_TOOL_KEY});

const dropzone=document.querySelector('#dropzone'),fileInput=document.querySelector('#fileInput'),convError=document.querySelector('#convError');
const formatSel=document.querySelector('#formatSel'),qualityRange=document.querySelector('#qualityRange'),qualityVal=document.querySelector('#qualityVal'),qualityWrap=document.querySelector('#qualityWrap');
const convertBtn=document.querySelector('#convertBtn'),clearBtn=document.querySelector('#clearBtn'),resultList=document.querySelector('#resultList');
const convProgress=document.querySelector('#convProgress'),barFill=document.querySelector('#barFill'),progText=document.querySelector('#progText');
let files=[],convKey=0;
const EXT={'image/png':'png','image/jpeg':'jpg','image/webp':'webp','image/avif':'avif'};
const LOCKED=BB_LOCKED_MIME?{mime:BB_LOCKED_MIME,ext:BB_LOCKED_EXT}:null;

function refreshButtons(){convertBtn.classList.toggle('hidden',!files.length);clearBtn.classList.toggle('hidden',!files.length && !resultList.children.length);convertBtn.textContent=files.length>1?('Convert '+files.length+' images'):('Convert this image')}
if(qualityRange)qualityRange.addEventListener('input',()=>{qualityVal.textContent=qualityRange.value});
function syncQualityDim(){if(!qualityWrap)return;const m=LOCKED?LOCKED.mime:(formatSel?formatSel.value:'');qualityWrap.style.opacity=m==='image/png'?'0.45':'1'}
if(formatSel)formatSel.addEventListener('change',syncQualityDim);
if(LOCKED)syncQualityDim();

if(dropzone){
  dropzone.addEventListener('click',()=>fileInput.click());
  dropzone.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();fileInput.click()}});
  ['dragover','dragenter'].forEach(ev=>dropzone.addEventListener(ev,e=>{e.preventDefault();dropzone.classList.add('over')}));
  ['dragleave','drop'].forEach(ev=>dropzone.addEventListener(ev,e=>{e.preventDefault();dropzone.classList.remove('over')}));
  dropzone.addEventListener('drop',e=>{addFiles(e.dataTransfer.files)});
  document.querySelector('#btnPick').addEventListener('click',()=>fileInput.click());
  fileInput.addEventListener('change',()=>{addFiles(fileInput.files);fileInput.value=''});
}
function addFiles(list){convError.textContent='';let added=0;for(const f of list){if(!f.type.startsWith('image/'))continue;if(files.length>=20)break;files.push(f);added++}if(added)refreshButtons();else if(!files.length)convError.textContent='No image files in that drop.';else convError.textContent='Up to 20 images at a time.'}
window.__bbCaptureHandoff=function(f){addFiles([f]);};
clearBtn.addEventListener('click',()=>{files=[];resultList.innerHTML='';convError.textContent='';refreshButtons()});

function loadImage(f){return new Promise((res,rej)=>{const url=URL.createObjectURL(f);const img=new Image();img.onload=()=>{URL.revokeObjectURL(url);res(img)};img.onerror=()=>{URL.revokeObjectURL(url);rej(new Error('decode'))};img.src=url})}
function convertOne(img,mime,quality){return new Promise((res,rej)=>{const c=document.createElement('canvas');c.width=img.naturalWidth;c.height=img.naturalHeight;const ctx=c.getContext('2d');if(mime==='image/jpeg'){ctx.fillStyle='#ffffff';ctx.fillRect(0,0,c.width,c.height)}ctx.drawImage(img,0,0);c.toBlob(b=>{if(!b||(b.type&&b.type!==mime))rej(new Error('encode'));else res(b)},mime,quality)})}

convertBtn.addEventListener('click',async()=>{
  if(!files.length)return;
  convError.textContent='';convertBtn.disabled=true;convProgress.classList.remove('hidden');
  const mime=LOCKED?LOCKED.mime:formatSel.value,ext=LOCKED?LOCKED.ext:EXT[mime],quality=qualityRange?qualityRange.value/100:0.92;
  const total=files.length;let done=0,blocked=false,okCount=0;
  for(const f of files){
    done++;barFill.style.width=(done/total*90)+'%';progText.textContent='Converting '+done+' of '+total+'...';
    const row=document.createElement('div');row.className='conv-item';
    try{
      const key='conv-'+Date.now().toString(36)+'-'+(++convKey)+'-'+done;
      const{response,data}=await apiCall({action:'convert',idempotencyKey:key});
      if(response.status===402)throw new Error('actions');
      if(!response.ok)throw new Error(data.error||'metering failed');
      const img=await loadImage(f);
      const blob=await convertOne(img,mime,quality);
      const url=URL.createObjectURL(blob);
      const base=(f.name||'image').replace(/\.[^.]+$/,'');
      row.innerHTML='<a class="thumb" target="_blank" rel="noopener" title="Open full-size preview"><img alt="Converted image preview"></a><div class="grow"><b>'+esc(base+'.'+ext)+'</b><br><span class="meta">'+esc(f.name)+' &rarr; '+(blob.size/1024).toFixed(0)+' KB</span></div>';
      const thumb=row.querySelector('.thumb');thumb.href=url;thumb.querySelector('img').src=url;
      const a=document.createElement('a');a.className='dl';a.href=url;a.download=base+'.'+ext;a.textContent='Download';
      row.appendChild(a);resultList.appendChild(row);
      bbTrack('convert_done',{from:f.type,to:mime});
      okCount++;
    }catch(e){
      if(e.message==='actions'){blocked=true;row.innerHTML='<div class="grow"><b>'+esc(f.name)+'</b><br><span class="meta">Something stopped that job. Try again?</span></div>';resultList.appendChild(row);break}
      row.innerHTML='<div class="grow"><b>'+esc(f.name)+'</b><br><span class="meta">'+(LOCKED&&LOCKED.ext==='avif'?'Your browser cannot write AVIF files. Chrome can, or use the Image Converter and pick WebP instead.':'Bum Bum could not read that file. Try a PNG or JPG?')+'</span></div>';resultList.appendChild(row);
    }
  }
  barFill.style.width='100%';progText.textContent=blocked?'Stopped.':'Done.';
  if(okCount>0&&window.BBDropStrip)window.BBDropStrip.show('image-converter');
  files=[];refreshButtons();convertBtn.disabled=false;
  setTimeout(()=>convProgress.classList.add('hidden'),900);
  resultList.scrollIntoView({behavior:'smooth',block:'center'});
});
</script><script src="/tools/capture-handoff.js?v=20261026r5"></script></main><?php require dirname(__DIR__, 2)."/includes/site-footer.php"; ?><script src="/tools/drop-strip.js?v=20261111r1"></script></body></html>
