#!/usr/bin/env python3
"""Generate per-tool share cards (og:image) from og-generator/template.png.
Only the title and description change; everything else is the template.
Usage: python3 og-generator/gen.py [key ...]   (no args = all cards)"""
import os, sys
from PIL import Image, ImageDraw, ImageFont

ROOT = os.path.dirname(os.path.abspath(__file__))
OUT = os.path.join(ROOT, '..', 'hostinger', 'public_html', 'bum', 'og')
TPL = os.path.join(ROOT, 'template.png')
BALOO = os.path.join(ROOT, 'fonts', 'Baloo_2_wght_800.ttf')
NUNITO = os.path.join(ROOT, 'fonts', 'Nunito_wght_600.ttf')
CREAM = (254, 247, 245)
TITLE_COLOR = (44, 23, 14)
SUB_COLOR = (108, 105, 105)
X, TITLE_W, SUB_W = 47, 715, 670

CARDS = {
    'clips': ("Screen Recorder", "Record your screen, mic, and camera in your browser."),
    'notes': ("Voice Notes to Text", "Talk it out and get a clean transcript in seconds."),
    'cutline': ("Subscription Tracker", "Every subscription and renewal, in one place."),
    'purrsuit': ("Client Follow-Up Tracker", "Never let a warm lead go cold again."),
    'corporate-bum-bum': ("Job Application Tracker", "Track every application without the spreadsheet."),
    'doodle': ("Online Sketchpad", "Sketch ideas fast, right in your browser."),
    'invoice-chaser': ("Invoice Reminder", "Polite chase emails that get you paid."),
    'receipt-reader': ("Receipt Scanner", "Snap receipts, get a tidy spreadsheet."),
    'poster-to-calendar': ("Poster to Calendar", "Turn any event poster into a calendar entry."),
    'meal-scanner': ("Meal Scanner", "Snap your plate, get the nutrition numbers."),
    'gap-scout': ("Resume Gap Checker", "See the skills job posts ask for that you miss."),
    'video-trimmer': ("Video Trimmer", "Keep the good part, snip the rest in seconds."),
    'image-converter': ("Image Converter", "WebP, PNG, and JPG converted in your browser."),
    'pdf-merger': ("Merge PDF", "Stitch all your PDFs into one file in seconds."),
    'pdf-to-image': ("PDF to Image", "Turn PDF pages into clean JPG or PNG images."),
    'image-cropper': ("Image Cropper", "Crop to the part that matters, in seconds."),
    'ghostwriter': ("Voice to Content", "Ramble out loud, get hooks and captions back."),
    'sound-human': ("Make AI Sound Human", "Prompt add-ons that make AI replies sound human."),
    'audiogram': ("Audiogram Maker", "Turn an MP3 into a captioned video for social."),
    'mp3-tag-editor': ("MP3 Tag Editor", "Title, artist, album, and cover, fixed in your browser."),
    'purr-code': ("QR Code Generator", "Cute QR codes for your links, ready to share."),
    'sop-ify': ("SOP Generator", "Turn your messy process into a clean playbook."),
    'hearsay': ("AI Mention Tracker", "See what AI models say about your brand."),
    'video-converter': ("Video Converter", "Convert video to MP4, WebM, or GIF in your browser."),
    'mp4-to-webm': ("MP4 to WebM Converter", "Turn MP4 video into WebM for your website in seconds."),
    'mp4-to-gif': ("MP4 to GIF Converter", "Turn MP4 clips into animated GIFs in seconds."),
    'video-mp3-overlay': ("Video MP3 Overlay", "Pin your soundtrack onto your video."),
    'day-log': ("Day Log", "Five minutes a night to log your day and lessons."),
    'email-signature-generator': ("Email Signature Generator", "A clean, professional signature in minutes."),
    'business-card-maker': ("Business Card Maker", "A sharp card in minutes, print-ready and free."),
    'digital-business-card-maker': ("Digital Business Card Maker", "A tall card for your phone, with a QR code that saves your contact."),
    'background-remover': ("Background Remover", "The background comes off in your browser. Your photo never uploads."),
    'pdf-compressor': ("PDF Compressor", "Same PDF, smaller file, right in your browser."),
    'invoice-generator': ("Invoice Generator", "Build a clean invoice and download the PDF."),
    'heic-to-jpg': ("HEIC to JPG Converter", "Turn HEIC photos into JPGs in seconds."),
    'heic-to-png': ("HEIC to PNG Converter", "Turn HEIC photos into PNGs in seconds."),
    'heic-to-pdf': ("HEIC to PDF Converter", "Turn HEIC photos into one tidy PDF."),
    'jpg-to-pdf': ("JPG to PDF Converter", "Turn your images into one tidy PDF."),
    'image-to-pdf': ("Image to PDF Converter", "Turn your images into one tidy PDF."),
    'zoom-in-on-photo': ("Zoom In On Photo", "Scroll to zoom right where you point."),
    'split-pdf': ("Split PDF", "Pull the pages you need out of any PDF."),
    'png-to-jpg': ("PNG to JPG Converter", "Turn PNGs into smaller JPGs in seconds."),
    'webp-to-png': ("WebP to PNG Converter", "Turn WebP images into PNGs in seconds."),
    'webp-to-jpg': ("WebP to JPG Converter", "Turn WebP images into JPGs in seconds."),
    'png-to-webp': ("PNG to WebP Converter", "Turn PNGs into WebP files in seconds."),
    'jpg-to-webp': ("JPG to WebP Converter", "Turn JPGs into WebP files in seconds."),
    'jpg-to-png': ("JPG to PNG Converter", "Turn JPGs into PNGs in seconds."),
    'pdf-to-jpg': ("PDF to JPG Converter", "Turn PDF pages into JPG images in seconds."),
    'pdf-to-png': ("PDF to PNG Converter", "Turn PDF pages into PNG images in seconds."),
    'png-converter': ("PNG Converter", "Every PNG conversion, in and out, in one place."),
    'jpg-converter': ("JPG Converter", "Every JPG conversion, in and out, in one place."),
    'webp-converter': ("WebP Converter", "Every WebP conversion, in and out, in one place."),
    'heic-converter': ("HEIC Converter", "Turn iPhone HEIC photos into JPG, PNG, or PDF."),
    'pdf-converter': ("PDF Converter", "Turn PDFs into images, merge, split, and shrink."),
    'avif-to-jpg': ("AVIF to JPG", "Turn AVIF images into JPGs in your browser."),
    'avif-to-png': ("AVIF to PNG", "Turn AVIF images into PNGs in your browser."),
    'avif-to-webp': ("AVIF to WebP", "Turn AVIF images into WebPs in your browser."),
    'jpg-to-avif': ("JPG to AVIF", "Turn JPGs into AVIF images in your browser."),
    'png-to-avif': ("PNG to AVIF", "Turn PNGs into AVIF images in your browser."),
    'webp-to-avif': ("WebP to AVIF", "Turn WebPs into AVIF images in your browser."),
    'gif-to-jpg': ("GIF to JPG", "Turn GIFs into JPGs in your browser."),
    'gif-to-png': ("GIF to PNG", "Turn GIFs into PNGs in your browser."),
    'gif-to-webp': ("GIF to WebP", "Turn GIFs into WebPs in your browser."),
    'bmp-to-jpg': ("BMP to JPG", "Turn BMP images into JPGs in your browser."),
    'bmp-to-png': ("BMP to PNG", "Turn BMP images into PNGs in your browser."),
    'bmp-to-webp': ("BMP to WebP", "Turn BMP images into WebPs in your browser."),
    'pdf-to-webp': ("PDF to WebP", "Turn PDF pages into WebP images in your browser."),
    'png-to-pdf': ("PNG to PDF", "Turn PNG images into one PDF in your browser."),
    'webp-to-pdf': ("WebP to PDF", "Turn WebP images into one PDF in your browser."),
    'gif-to-pdf': ("GIF to PDF", "Turn GIF images into one PDF in your browser."),
    'avif-converter': ("AVIF Converter", "Convert AVIF images to and from JPG, PNG, and WebP."),
    'gif-converter': ("GIF Converter", "Convert GIFs to images, PDFs, and MP4 video."),
    'image-compressor': ("Image Compressor", "Shrink JPG, PNG, and WebP files in your browser."),
    'compress-jpg': ("Compress JPG", "Shrink JPG images in your browser."),
    'compress-png': ("Compress PNG", "Shrink PNG images in your browser."),
    'compress-webp': ("Compress WebP", "Shrink WebP images in your browser."),
    'compress-image-to-100kb': ("Compress Image to 100KB", "Shrink an image until it fits 100KB."),
    'compress-image-to-200kb': ("Compress Image to 200KB", "Shrink an image until it fits 200KB."),
    'compress-image-to-500kb': ("Compress Image to 500KB", "Shrink an image until it fits 500KB."),
    'compress-image-to-1mb': ("Compress Image to 1MB", "Shrink an image until it fits 1MB."),
    'resize-image': ("Resize Image", "Change image dimensions in your browser."),
    'resize-image-for-instagram': ("Resize Image for Instagram", "Post, portrait, and story sizes, handled."),
    'resize-image-for-youtube': ("Resize Image for YouTube", "Thumbnail and banner sizes, handled."),
    'rotate-image': ("Rotate Image", "Turn photos 90 or 180 degrees in your browser."),
    'flip-image': ("Flip Image", "Mirror photos horizontally or vertically."),
    'svg-to-png': ("SVG to PNG", "Turn vector files into PNGs at any size."),
    'svg-to-jpg': ("SVG to JPG", "Turn vector files into JPGs at any size."),
    'svg-to-webp': ("SVG to WebP", "Turn vector files into WebPs at any size."),
    'gif-to-mp4': ("GIF to MP4 Converter", "Turn an animated GIF into an MP4 video."),
    'webm-to-mp4': ("WebM to MP4 Converter", "Turn WebM recordings into MP4s."),
    'mov-to-mp4': ("MOV to MP4 Converter", "Turn iPhone MOV videos into MP4s."),
    'webm-to-gif': ("WebM to GIF Converter", "Turn a WebM clip into an animated GIF."),
    'mp4-to-mp3': ("MP4 to MP3 Converter", "Pull the audio out of an MP4 as MP3."),
    'mp4-to-wav': ("MP4 to WAV Converter", "Pull the audio out of an MP4 as WAV."),
    'gif-to-avif': ("GIF to AVIF Converter", "Turn GIF stills into tiny AVIF files."),
    'bmp-to-avif': ("BMP to AVIF Converter", "Turn giant BMPs into tiny AVIF files."),
    'ico-to-png': ("ICO to PNG Converter", "Pull the picture out of an icon file."),
    'png-to-ico': ("PNG to ICO Converter", "Pack a PNG into a proper Windows icon."),
    'jpg-to-ico': ("JPG to ICO Converter", "Pack a JPG into a proper Windows icon."),
    'heic-to-webp': ("HEIC to WebP Converter", "Turn iPhone photos into small WebPs."),
    'avif-to-pdf': ("AVIF to PDF Converter", "Gather AVIF images into one tidy PDF."),
    'bmp-to-pdf': ("BMP to PDF Converter", "Gather BMP images into one tidy PDF."),
    'svg-to-avif': ("SVG to AVIF", "Turn vector files into AVIFs at any size."),
    'pdf-to-avif': ("PDF to AVIF Converter", "Turn PDF pages into tiny AVIF images."),
    'compress-avif': ("Compress AVIF", "Shrink AVIF images in your browser."),
    'compress-image-to-20kb': ("Compress Image to 20KB", "Shrink an image until it fits 20KB."),
    'compress-image-to-50kb': ("Compress Image to 50KB", "Shrink an image until it fits 50KB."),
    'compress-image-to-2mb': ("Compress Image to 2MB", "Shrink an image until it fits 2MB."),
    'resize-image-for-facebook': ("Resize Image for Facebook", "Post, cover, and profile sizes, handled."),
    'resize-image-for-twitter': ("Resize Image for Twitter", "Post, header, and profile sizes, handled."),
    'resize-image-for-linkedin': ("Resize Image for LinkedIn", "Post, banner, and profile sizes, handled."),
    'mkv-to-mp4': ("MKV to MP4 Converter", "Turn MKV videos into MP4s that play everywhere."),
    'avi-to-mp4': ("AVI to MP4 Converter", "Turn old AVI videos into modern MP4s."),
    'mp4-to-mov': ("MP4 to MOV Converter", "Turn MP4 videos into QuickTime MOV files."),
    'mov-to-gif': ("MOV to GIF Converter", "Turn a MOV clip into an animated GIF."),
    'video-compressor': ("Video Compressor", "Shrink big videos into smaller MP4s."),
    'mov-to-mp3': ("MOV to MP3 Converter", "Pull the audio out of a MOV as MP3."),
    'webm-to-mp3': ("WebM to MP3 Converter", "Pull the audio out of a WebM as MP3."),
    'mov-to-wav': ("MOV to WAV Converter", "Pull the audio out of a MOV as WAV."),
    'webm-to-wav': ("WebM to WAV Converter", "Pull the audio out of a WebM as WAV."),
    'mp3-to-wav': ("MP3 to WAV Converter", "Turn MP3 audio into uncompressed WAV."),
    'wav-to-mp3': ("WAV to MP3 Converter", "Turn big WAV recordings into small MP3s."),
    'm4a-to-mp3': ("M4A to MP3 Converter", "Turn voice memos into MP3s that play anywhere."),
    'm4a-to-wav': ("M4A to WAV Converter", "Turn M4A audio into uncompressed WAV."),
    'mp3-to-m4a': ("MP3 to M4A Converter", "Turn MP3 audio into M4A for Apple devices."),
    'ogg-to-mp3': ("OGG to MP3 Converter", "Turn OGG audio into MP3s that play anywhere."),
    'mp3-to-ogg': ("MP3 to OGG Converter", "Turn MP3 audio into open-format OGG."),
    'flac-to-mp3': ("FLAC to MP3 Converter", "Turn lossless FLAC into MP3s for the road."),
    'aac-to-mp3': ("AAC to MP3 Converter", "Turn AAC audio into MP3s that play anywhere."),
    'opus-to-mp3': ("Opus to MP3 Converter", "Turn voice notes into MP3s that play anywhere."),
    'rotate-pdf': ("Rotate PDF", "Turn PDF pages the right way up."),
    'pdf-to-text': ("PDF to Text", "Pull the words out of a PDF."),
    'bmp-converter': ("BMP Converter", "Every BMP conversion in one place."),
    'svg-converter': ("SVG Converter", "Every SVG conversion in one place."),
}

def wrap(d, text, font, maxw):
    words, lines, cur = text.split(), [], ''
    for w in words:
        t = (cur + ' ' + w).strip()
        if d.textlength(t, font=font) <= maxw or not cur:
            cur = t
        else:
            lines.append(cur); cur = w
    if cur: lines.append(cur)
    return lines

def render(title, sub, out):
    im = Image.open(TPL).convert('RGB')
    d = ImageDraw.Draw(im)
    d.rectangle([30, 285, 862, 455], fill=CREAM)
    d.rectangle([30, 455, 792, 568], fill=CREAM)
    d.rectangle([30, 600, 736, 768], fill=CREAM)
    size = 124
    while size > 58:
        f = ImageFont.truetype(BALOO, size)
        lines = wrap(d, title, f, TITLE_W)
        if len(lines) <= 2 and all(d.textlength(l, font=f) <= TITLE_W for l in lines):
            break
        size -= 4
    y = 267
    for l in lines:
        d.text((X, y), l, font=f, fill=TITLE_COLOR)
        y += int(size * 1.04)
    fs = ImageFont.truetype(NUNITO, 47)
    y = 638
    for l in wrap(d, sub, fs, SUB_W)[:2]:
        d.text((X, y), l, font=fs, fill=SUB_COLOR)
        y += 59
    im.save(out, quality=90)
    return size, lines

if __name__ == '__main__':
    keys = sys.argv[1:] or list(CARDS)
    os.makedirs(OUT, exist_ok=True)
    for k in keys:
        title, sub = CARDS[k]
        size, lines = render(title, sub, os.path.join(OUT, k + '.jpg'))
        print(f'{k}: size {size}, lines {lines}')
