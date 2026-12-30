// Tool documentation content. One entry per tool, in toolbox order.
// CADENCE RULE: a new tool does not ship without its entry here, in the
// same change. The docs sidebar, docs home, sitemap entries, and the
// tool's own docs page are all generated from this file.
export interface ToolDoc {
  key: string;
  name: string;
  href: string;
  icon: string;
  summary: string;
  steps: string[];
  goodToKnow: string[];
  data: string;
  tips: string[];
  faq?: Array<[string, string]>;
  updated: string;
}

const U = "October 27, 2026";

export const TOOL_DOCS: ToolDoc[] = [
  {
    key: "clips",
    name: "Screen Recorder",
    href: "/tools/clips/",
    icon: "/bum/icons/clips.png",
    summary:
      "Screen Recorder records your screen right in your browser. Pick a tab, a window, or your whole screen, add your microphone and a small camera bubble if you want to be in it, then trim the result and tweak the playback speed before you download.",
    steps: [
      "Open Screen Recorder and press record.",
      "In your browser's picker, choose the tab, window, or screen to capture.",
      "Turn on your mic or camera bubble if you want narration or your face in the corner.",
      "Record, then stop when you are done.",
      "Trim the ends, adjust the playback speed if you like, and download your clip.",
    ],
    goodToKnow: [
      "Works on a desktop browser; mobile browsers do not offer screen capture.",
      "Recording, previewing, and the finished recording are all free.",
      "Your video is rendered on your device, so long recordings are limited by your computer, not by us.",
    ],
    data: "Nothing uploads anywhere. Your recording never leaves your computer, and Bum Bum keeps no copy.",
    tips: [
      "Close unrelated tabs before you record a single tab; the picker shows everything.",
      "A short test recording first saves you from discovering a muted mic at minute nine.",
    ],
    faq: [
      ["Do I need an account to record my screen?", "You can record as a guest, free with no limits. A free account keeps your finished recordings and everything else under one roof."],
      ["Can I include my webcam?", "Yes. Turn on the camera bubble and it sits in the corner of your recording."],
      ["What format does my recording download as?", "MP4 wherever your browser can record it, which covers most people. A few browsers (Firefox among them) record WebM instead, so the format follows your browser."],
      ["Why doesn't the floating bubble follow me into other tabs and windows?", "The floating bubble is a small mirror that lives on this page, and websites are not allowed to draw inside other tabs or apps, so it cannot travel with you. Tools that seem to do it use a browser extension, which has permissions a website does not. Your finished recording still includes your camera in the corner either way, because it is blended into the video as you record. To see yourself while you work in another window, share your entire screen and keep the bubble up."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "webcam-recorder",
    name: "Webcam Recorder Online",
    href: "/tools/webcam-recorder/",
    icon: "/bum/icons/webcam-recorder.png",
    summary:
      "Webcam Recorder Online records you with your webcam right in your browser. Check the preview, record, pause if you need a breath, play the take back, and download the file.",
    steps: [
      "Open Webcam Recorder Online and press Turn on camera.",
      "Allow camera and microphone access when your browser asks.",
      "Check the preview. Pick a different camera or microphone if you have more than one.",
      "Press Record, and Pause whenever you need a moment.",
      "Press Stop, play it back, and download your recording.",
    ],
    goodToKnow: [
      "Free, with no limits, and no account needed.",
      "Your recording is made on your device, so long recordings are limited by your computer, not by us.",
      "The file only exists in the tab until you download it. Download before you close the page.",
    ],
    data: "Nothing uploads anywhere. Your recording stays in your browser, and Bum Bum keeps no copy.",
    tips: [
      "Face a window or a lamp so the light lands on you, and raise the camera to eye level.",
      "A five second test recording first saves you from discovering a muted microphone after the real take.",
    ],
    faq: [
      ["Do I need an account?", "No. Record as a guest, free with no limits."],
      ["Where does my recording go?", "Nowhere. It stays in your browser. Download it to keep it."],
      ["What format does my recording download as?", "MP4 wherever your browser can record it, which covers most people. A few browsers record WebM instead, so the format follows your browser."],
      ["Why is my camera blocked?", "Your browser needs permission first. Click the camera icon in the address bar, allow camera and microphone for this site, then reload the page."],
    ],
    updated: "December 13, 2026",
  },
  {
    key: "notes",
    name: "Voice Notes to Text",
    href: "/tools/notes/",
    icon: "/bum/icons/notes.png",
    summary:
      "Voice Notes to Text turns talking into a transcript as you speak. Hit record, talk it out, and your words appear live. When you stop, the transcript is saved to your private library, ready to copy or download.",
    steps: [
      "Open Voice Notes to Text and press record.",
      "Talk. Your words appear on screen as you say them.",
      "Stop when you are done. The transcript lands in your library.",
      "Copy it, download it, or play the recording back first to check a part.",
    ],
    goodToKnow: [
      "Your recording stays in your browser, so you can listen back right away or download the audio to keep it.",
      "On iPhone, live transcription is not available in the browser, so your audio is sent to our server to be transcribed instead.",
      "Finished notes are free, and so is recording them.",
    ],
    data: "Recordings live in your browser and are never saved to our servers. Transcripts are saved to your account library so you can come back to them.",
    tips: [
      "Short notes beat one rambling one. Your future self reads three tidy transcripts faster than one saga.",
      "Say the punctuation you care about out loud, like headings, and tidy up after. The transcript is a draft that is 95% done.",
    ],
    faq: [
      ["Where does my recording go?", "Nowhere, on desktop. It stays in your browser. On iPhone it is sent to our server for transcription because iPhone browsers cannot transcribe live."],
      ["Can I download my transcripts?", "Yes, any note in your library can be copied or downloaded as text, and the audio downloads as an MP3, converted in your browser."],
    ],
    updated: "December 3, 2026",
  },
  {
    key: "cutline",
    name: "Subscription Tracker",
    href: "/tools/cutline/",
    icon: "/bum/icons/cutline.png",
    summary:
      "Subscription Tracker keeps every subscription you forgot about in one place, with what it costs and when it renews. Renewals show up in the Monday note, Bum Bum's weekly email for account holders, for the week they fall in.",
    steps: [
      "Open Subscription Tracker and add a subscription: name, price, how often it bills, and the next renewal date.",
      "Glance at the list whenever. Anything whose renewal date has passed rolls forward to its next cycle automatically, because a recurring subscription is assumed to have renewed.",
      "Watch your Monday note. Anything renewing that week is rounded up for you.",
      "Cancel the keepers' dead weight with the service itself, then delete the entry here.",
    ],
    goodToKnow: [
      "Adding a subscription is free. Editing, deleting, and the list itself are free.",
      "Cadences: weekly, monthly, quarterly, every six months, and yearly.",
      "Free trials count too. Add one with its trial end date and it shows up in the Monday note for that week.",
    ],
    data: "Your subscription list is stored in your account so it is there on every device. Bum Bum cannot see your bank, your cards, or the subscriptions themselves, only what you type in.",
    tips: [
      "Add the free trial the day you start it, not the day you mean to decide. The Monday note only helps if the trial is in the list.",
      "Sort by renewal date before a cash-tight month and cancel in order of soonest charge.",
    ],
    faq: [
      ["How do renewal reminders work?", "There are no per-renewal reminder emails. Renewals ride along in the Monday note, the weekly email that rounds up everything coming due that week, Monday through Sunday."],
      ["Can Subscription Tracker cancel a subscription for me?", "No. Cancelling happens with the service itself. The tracker makes sure you remember in time, and shows you the total of what is about to renew."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "purrsuit",
    name: "Client Follow-Up Tracker",
    href: "/tools/purrsuit/",
    icon: "/bum/icons/purrsuit.png",
    summary:
      "Client Follow-Up Tracker is a tiny CRM for people who hate CRMs. Add the humans, move them down the pipeline, and every morning it tells you exactly who to follow up with and what to say.",
    steps: [
      "Add a person: name, company if they have one, and where things stand.",
      "Set a follow-up date whenever a ball is in their court.",
      "Check the Follow up today list each morning and work it top to bottom.",
      "Move people along the pipeline as conversations progress, and log the follow-ups into the Monday note automatically.",
    ],
    goodToKnow: [
      "Adding a contact is free. Everything else, moving, editing, checking the list, is free.",
      "You can import contacts from a CSV instead of typing them one by one.",
      "Follow-ups that come due show up in the Monday note for that week.",
    ],
    data: "Your contacts live in your account. Bum Bum does not email your clients from this tool, and your list is never shared.",
    tips: [
      "Set the follow-up date before you close the tab after every call. Two days is a good default for a warm conversation.",
      "Keep the pipeline honest. Someone who has gone quiet for a month belongs in a later stage, not in today's list forever.",
    ],
    faq: [
      ["How is this different from a big CRM?", "It skips deal-pipeline setup, required fields, and admin settings. It tracks who the contact is, where things stand, and who needs a nudge today."],
      ["Can I import my contacts?", "Yes, there is a CSV import on the page. Name and company are enough to start."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "corporate-bum-bum",
    name: "Job Application Tracker",
    href: "/tools/corporate-bum-bum/",
    icon: "/bum/icons/corporate-bum-bum.png",
    summary:
      "Job Application Tracker tracks your applications without the spreadsheet dread. Add the roles, move them down the pipeline, and every morning it tells you exactly who to follow up with and what to say.",
    steps: [
      "Add an application: company, role, and where it stands.",
      "Set a follow-up date when you apply or after an interview.",
      "Check Follow up today each morning and send the nudges it suggests.",
      "Move applications along as stages change, from applied to interview to offer, or close them out honestly.",
    ],
    goodToKnow: [
      "Adding an application is free. Everything else is free.",
      "You can import applications from a CSV.",
      "Applications with a follow-up due show up in the Monday note for that week.",
    ],
    data: "Your applications live in your account, visible only to you. The tracker never contacts an employer on your behalf.",
    tips: [
      "Log the application the minute you submit it, while the posting link is still in front of you.",
      "A follow-up five business days after applying is polite, expected, and often the thing that resurfaces your name.",
    ],
    faq: [
      ["How is this different from a spreadsheet?", "This tracker tells you who to follow up with today and drafts what to say. A spreadsheet holds the list but never reminds you."],
      ["Can I import my applications?", "Yes, CSV import is on the page."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "doodle",
    name: "Online Sketchpad",
    href: "/tools/doodle/",
    icon: "/bum/icons/doodle.png",
    summary:
      "Online Sketchpad is a pocket sketchpad for signatures, diagrams, and masterpieces. Draw with a finger, stylus, or mouse, right in your browser.",
    steps: [
      "Open Online Sketchpad and start drawing.",
      "Pick your pen, colors, and canvas size as you go.",
      "Save or copy your doodle when it looks right, or download it as a PNG or SVG.",
    ],
    goodToKnow: [
      "Drawing is free and unlimited. Saving or copying a doodle is free.",
      "Exports come out as PNG or SVG.",
      "Works with touch, stylus, and mouse.",
    ],
    data: "Nothing leaves your browser while you draw. Your sketch only goes anywhere when you choose to save, copy, or download it.",
    tips: [
      "Signing a document? Draw big, then shrink. Big signatures export cleaner than small careful ones.",
      "SVG export keeps lines crisp at any size, which is the one to pick for anything printed.",
    ],
    faq: [
      ["Does my drawing leave my browser?", "Not while you draw. Only when you save, copy, or download it, and then only where you send it."],
      ["Can I use a stylus?", "Yes, anything your device can draw with works, finger included."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "invoice-chaser",
    name: "Invoice Reminder",
    href: "/tools/invoice-chaser/",
    icon: "/bum/icons/invoice-chaser.png",
    summary:
      "Invoice Reminder tracks who owes you what. Bum Bum writes the chase email in the right tone, sends it as your billing assistant in one tap, and learns how each client actually pays so it knows when to nudge and when to sit tight.",
    steps: [
      "Add an invoice: client, amount, invoice number if you have one, and the due date.",
      "When one needs chasing, open it and read the draft Bum Bum wrote.",
      "Adjust the tone if you like, then send it in one tap. It goes out as your billing assistant.",
      "Mark invoices paid as money lands. Overdue and due-this-week invoices show up in your Monday note.",
    ],
    goodToKnow: [
      "Adding an invoice or sending a chase is free. Everything else is free.",
      "The chaser learns each client's usual payment timing, so a client who always pays on day 20 does not get nudged on day 2.",
      "You always see and approve the email before anything sends.",
      "The tool page itself carries the copy-paste templates (first send, polite reminder, firm reminder, final notice) plus a filled example, for invoices you would rather send by hand.",
    ],
    data: "Your invoice list lives in your account. Chase emails are sent from Bum Bum's mail as your billing assistant, with your details in the signature you set.",
    tips: [
      "Chase the day after the due date, politely. Treat the first nudge as a simple reminder, since most late invoices are just sitting unread in a busy inbox.",
      "Add the invoice the day you send it. The learning only works with the real dates, so entries added later, once an invoice is already overdue, skew it.",
    ],
    faq: [
      ["Does it actually send the emails?", "Yes, with your approval each time. Nothing sends itself; you read the draft and tap send."],
      ["Will it annoy my clients?", "The drafts start friendly and firm up gradually, and the timing adapts to when each client usually pays. You can edit every word before sending."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "receipt-reader",
    name: "Receipt Scanner",
    href: "/tools/receipt-reader/",
    icon: "/bum/icons/receipt-reader.png",
    summary:
      "Receipt Scanner turns photos of receipts into clean, editable tables. Snap up to 10 receipts at once; Bum Bum reads them right in your browser and pulls out the vendor, date, line items, tax, and total.",
    steps: [
      "Open Receipt Scanner and drop in receipt photos, or pick them from your gallery or camera.",
      "Press Read. The reading happens in your browser, and each receipt becomes its own editable card.",
      "Fix anything it misread. Every field can be edited.",
      "Save cards to your receipt log, download one as a CSV, or download the whole log as one CSV whenever you like.",
      "No receipt handy? Use the sample receipt on the page and watch a full read happen for free.",
    ],
    goodToKnow: [
      "Up to 10 receipts in one batch, every read free.",
      "Reading works best with the receipt flat, well lit, and filling the frame.",
      "Saving to your log and CSV exports are free.",
      "If a photo holds no receipt at all, Bum Bum says so and skips it, instead of handing back a blank card.",
    ],
    data: "Your photos never leave your device. The reading happens in your browser, and only the typed-up numbers are saved, in your account, when you save a card to your log.",
    tips: [
      "Creased receipt? Smooth it flat and shoot from directly above. Shadows across the total are the top cause of a misread.",
      "The raw text Bum Bum read is on every card, so you can check a doubtful number against exactly what it saw.",
    ],
    faq: [
      ["Do my receipt photos upload anywhere?", "No. The reader runs in your browser. Photos stay on your device; only the extracted numbers are saved when you save to your log."],
      ["How many receipts can I scan at once?", "Ten at a time. Queue more after the batch finishes."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "poster-to-calendar",
    name: "Poster to Calendar",
    href: "/tools/poster-to-calendar/",
    icon: "/bum/icons/poster-to-calendar.png",
    summary:
      "Poster to Calendar turns a photo of an event poster, flyer, or screenshot into a ready-to-save calendar event, with the title, date, time, and place filled in.",
    steps: [
      "Open Poster to Calendar and snap or upload the poster.",
      "Bum Bum reads it and builds the event, or several, if the poster lists a lineup.",
      "Check every detail and fix anything it misread.",
      "Save with one tap as a calendar file, or add it straight to Google Calendar.",
    ],
    goodToKnow: [
      "One poster read covers however many events it holds, up to six.",
      "Screenshots of digital posters work just as well as photos of paper ones.",
      "Relative dates get resolved for you: a poster that says Friday means the coming Friday.",
      "No poster handy? The sample poster on the page drops three editable events in for free, so you can see the whole flow first.",
      "If a photo holds no event at all (a pet, a selfie, a menu), Bum Bum says so instead of guessing. It only reads posters and flyers.",
    ],
    data: "Your photo is sent to the reader, read, and discarded. It is never stored.",
    tips: [
      "Crooked photo, straighten it first with Image Cropper, or just retake it square-on. Dates read far more reliably head-on.",
      "Always eyeball the year on New Year's-adjacent posters. Humans get that wrong too.",
    ],
    faq: [
      ["What if the poster lists more than one event?", "You get an event card for each one, up to six, and you can save them individually or all at once."],
      ["Which calendars does it work with?", "The download is a standard calendar file that works with Apple Calendar, Outlook, and everything else, plus there is a direct Add to Google Calendar option."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "meal-scanner",
    name: "Meal Scanner",
    href: "/tools/meal-scanner/",
    icon: "/bum/icons/meal-scanner.png",
    summary:
      "Meal Scanner estimates the calories, protein, carbs, and fat in a meal from one photo. You skip the database searching, barcode scanning, and weighing, and every estimate comes as an honest range instead of a fake-exact number.",
    steps: [
      "Open Meal Scanner and snap or upload a photo of your plate.",
      "Bum Bum identifies the items and estimates each one, with a low-to-high range.",
      "Adjust portion sizes or edit any item that was misread.",
      "The day total keeps running on the page as you add meals.",
    ],
    goodToKnow: [
      "Photo reads are free.",
      "Vision estimates of portions typically run 20 to 40 percent off in either direction. The range is the honest answer, because it reflects that spread.",
      "Your running day total is kept in your browser only.",
      "No meal photo handy? The sample meal on the page shows the full result for free, every number editable.",
    ],
    data: "Your photo is read and discarded, never stored. The day total lives in your browser's local storage, not in your account.",
    tips: [
      "Include something for scale, like cutlery or your hand at the edge of the frame. Portion guesses get better fast.",
      "Sauce-heavy plate? Edit the item after the read and note the sauce. Hidden calories mostly live there.",
    ],
    faq: [
      ["How accurate is it?", "It is an estimate with a stated range, good for staying aware without tracker-app friction. It is not a medical measurement."],
      ["Where does my photo go?", "To the reader and nowhere else. It is read and discarded, never stored."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "gap-scout",
    name: "Resume Gap Checker",
    href: "/tools/gap-scout/",
    icon: "/bum/icons/gap-scout.png",
    summary:
      "Resume Gap Checker compares your resume against up to five job descriptions and shows you the skills they keep asking for that your resume never mentions, with the exact line from each posting as proof.",
    steps: [
      "Open Resume Gap Checker and drop in your resume.",
      "Add up to five job descriptions. Paste the text, or paste a link and Bum Bum fetches it.",
      "Read the gap list: each missing skill, how many postings asked for it, and the line that proves it.",
      "Decide what is a real gap worth closing and what is keyword noise, then update your resume where it counts.",
    ],
    goodToKnow: [
      "Compare against up to five job descriptions at once.",
      "Everything happens in your browser.",
      "Finished checks are free.",
    ],
    data: "Your resume never leaves your device. The comparison runs in your browser, and nothing is uploaded or stored.",
    tips: [
      "Compare against postings for the same kind of role. Mixing five unrelated jobs produces a gap list for a job that does not exist.",
      "A skill in four of five postings is a pattern. A skill in one is that hiring manager's hobby. Spend your effort in that order.",
    ],
    faq: [
      ["How many job descriptions can I compare?", "Up to five at once, which is enough to see the pattern for a role without drowning in it."],
      ["Does my resume leave my device?", "No. The whole comparison happens in your browser."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "video-trimmer",
    name: "Video Trimmer",
    href: "/tools/video-trimmer/",
    icon: "/bum/icons/video-trimmer.png",
    summary:
      "Video Trimmer snips the good part out of a video, right in your browser. Drop in a video, mark where the good part starts and ends, and download the cut.",
    steps: [
      "Open Video Trimmer and drop in your video.",
      "Play it and mark the start and end of the part you want to keep.",
      "Trim it, preview the cut, and download.",
    ],
    goodToKnow: [
      "Trimming is free. Marking and previewing are free.",
      "Common video formats work; if your browser can play it, the trimmer can usually cut it.",
      "Rendering happens on your device, so very large files take a while and a strong sneeze of patience.",
    ],
    data: "Your video never leaves your device. The trim happens in your browser and Bum Bum keeps no copy.",
    tips: [
      "Mark a little wide, then tighten. You can trim away an extra second of dead air, but a word clipped at the start cannot be put back.",
      "For a clip headed to social, trim to the moment itself and leave any background or context for the caption.",
    ],
    faq: [
      ["Does my video upload anywhere?", "No. Everything happens in your browser."],
      ["What video formats work?", "The common ones your browser can play, like MP4 and WebM."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "image-converter",
    name: "Image Converter",
    href: "/tools/image-converter/",
    icon: "/bum/icons/image-converter.png",
    summary:
      "Image Converter changes image formats right in your browser: WebP to PNG, JPG to WebP, PNG to JPG, whatever to whatever, and hands the files back in the format you actually wanted.",
    steps: [
      "Open Image Converter and pick your images.",
      "Choose the format you want them in.",
      "Convert, then download each file or grab them together.",
    ],
    goodToKnow: [
      "Every image converted is free. Picking and previewing are free.",
      "Supports the everyday web formats: PNG, JPG, and WebP.",
      "Batch friendly: line up several images and convert them the same way.",
    ],
    data: "Your files never leave your device. Conversion happens in your browser.",
    tips: [
      "A screenshot stuck as a WebP becomes a friendly PNG here, which is the format every other tool and form on the internet accepts.",
      "Converting to WebP shrinks images for your website while keeping them sharp. Converting from WebP is for when some upload form refuses it.",
    ],
    faq: [
      ["Do my images upload anywhere?", "No. The conversion runs in your browser."],
      ["Is there a size limit?", "Only what your device can comfortably hold in memory. Ordinary photos and screenshots are no problem."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "image-cropper",
    name: "Image Cropper",
    href: "/tools/image-cropper/",
    icon: "/bum/icons/image-cropper.png",
    summary:
      "Image Cropper cuts an image down to the part you actually want. Drag a box around the good part, with aspect presets for profile pics and posts, right in your browser.",
    steps: [
      "Open Image Cropper and pick an image.",
      "Drag the crop box around what matters, or pick an aspect preset and adjust.",
      "Crop it and download the result.",
    ],
    goodToKnow: [
      "Cropping is free.",
      "Aspect presets cover the common profile and post shapes, and freeform cropping is always there.",
      "You can set an exact crop area, not just eyeball it.",
    ],
    data: "Your files never leave your device. Cropping happens in your browser.",
    tips: [
      "Cropping a poster photo square-on before Poster to Calendar makes its read noticeably more reliable.",
      "Leave a little breathing room around faces. Platforms crop previews their own way and foreheads pay the price.",
    ],
    faq: [
      ["Do my images upload anywhere?", "No, cropping is fully in your browser."],
      ["Which formats work?", "The everyday image formats your browser can open: PNG, JPG, WebP, and friends."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "pdf-merger",
    name: "PDF Merger",
    href: "/tools/pdf-merger/",
    icon: "/bum/icons/pdf-merger.png",
    summary:
      "PDF Merger stitches several PDFs into one, right in your browser, in the order you choose: the contract, the signed page, and the appendix become a single file.",
    steps: [
      "Open PDF Merger and pick your PDFs.",
      "Arrange the files in the order you want with the up and down buttons.",
      "Merge, then download the combined PDF.",
    ],
    goodToKnow: [
      "Merging is free. Adding, reordering, and checking page counts are free.",
      "Pages are copied exactly as they are: no re-compression and no quality loss.",
      "Password-protected PDFs need to be unlocked first, then merged.",
    ],
    data: "Your files never leave your device. Merging happens in your browser.",
    tips: [
      "Put the signed page last and the contract first, the way a reader expects, and nobody has to shuffle loose pages again.",
      "Merging the attachments from a client email thread into one PDF before you send them on saves the next person the same shuffle.",
    ],
    faq: [
      ["Do my PDFs upload anywhere?", "No. The merge runs in your browser."],
      ["Is there a size limit?", "Only what your device can comfortably hold in memory. Ordinary contracts and reports are no problem."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "pdf-to-image",
    name: "PDF to Image",
    href: "/tools/pdf-to-image/",
    icon: "/bum/icons/pdf-to-image.png",
    summary:
      "PDF to Image turns every page of a PDF into a clean image, right in your browser, for the forms, platforms, and clients that insist on pictures instead of documents. Pick JPG, PNG, or WebP.",
    steps: [
      "Open PDF to Image and pick a PDF.",
      "Choose a format, resolution, and quality.",
      "Convert, then download each page on its own or grab them all in a zip.",
    ],
    goodToKnow: [
      "Converting a PDF is free, however many pages it has.",
      "JPG is accepted everywhere, PNG keeps text crispest, and WebP makes the smallest files.",
      "Three resolutions: Standard for forms and uploads, High for reading and printing, Extra high for small print.",
      "Password-protected PDFs need to be unlocked first, then converted.",
    ],
    data: "Your files never leave your device. Conversion happens in your browser.",
    tips: [
      "High resolution is the right default for anything a person will read closely. Standard keeps files small for upload forms with tight size caps.",
      "Need just one page as an image? Convert the PDF, then keep the page you wanted and delete the rest.",
    ],
    faq: [
      ["Do my PDFs upload anywhere?", "No, conversion is fully in your browser."],
      ["What do I get from a multi-page PDF?", "One image per page, in order and in the format you picked, plus a zip with all of them together."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "pdf-compressor",
    name: "PDF Compressor",
    href: "/tools/pdf-compressor/",
    icon: "/bum/icons/pdf-compressor.png",
    summary:
      "PDF Compressor shrinks a PDF in your browser until it fits the email or upload limit that waved the original away. Pick a level, download the leaner file, and send that one.",
    steps: [
      "Open PDF Compressor and pick a PDF.",
      "Choose a level: Smaller, Balanced, or High quality.",
      "Compress, check the before and after sizes, then download the smaller PDF.",
    ],
    goodToKnow: [
      "Free for every PDF. If the compressed file does not shrink, there is nothing to download.",
      "Pages are rebuilt as pictures, so text in the compressed copy is not selectable or searchable, and links and form fields do not carry over.",
      "Three levels: Smaller for strict size caps, Balanced for everyday sending, High quality for pages read closely or printed.",
      "Password-protected PDFs need to be unlocked first, then compressed.",
    ],
    data: "Your files never leave your device. Compression happens in your browser.",
    tips: [
      "Send the compressed copy and keep the original as your editable master. Next month's edit will thank you.",
      "Still over the cap? Run the compressed copy through once more at the next level down.",
    ],
    faq: [
      ["Do my PDFs upload anywhere?", "No, compression is fully in your browser."],
      ["What if my PDF does not get smaller?", "Bum Bum says so, there is nothing to download. Some PDFs are already lean."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "ghostwriter",
    name: "Voice to Content",
    href: "/tools/ghostwriter/",
    icon: "/bum/icons/ghostwriter.png",
    summary:
      "Voice to Content turns a minute of talking into a content pack: three hooks, each testing a different angle, a 60-second script, and a caption ready to post.",
    steps: [
      "Open Voice to Content and hit record, or paste in text if you already have it written down.",
      "Ramble for about a minute about your day, your work, whatever is on your mind.",
      "Get your pack: three hooks, the script, and the caption.",
      "Pick the angle you like, tweak the words so they sound like you on a good day, and post.",
    ],
    goodToKnow: [
      "Finished packs are free.",
      "Your packs are saved in your account, so a good hook from Tuesday is still there on Friday.",
      "Talking works better than writing here. The tool is built for the ramble.",
    ],
    data: "Your audio is raw material only. It is transcribed, used to build the pack, and never kept.",
    tips: [
      "Start mid-thought. The reason it is interesting is a better hook than a polished introduction.",
      "Generate the pack while the thought is warm, then edit later with fresh eyes. Capturing and polishing are different jobs.",
    ],
    faq: [
      ["What do I get in a content pack?", "Three hooks testing different angles, a script that runs about 60 seconds spoken, and a caption ready to paste."],
      ["What happens to my audio?", "It is transcribed and discarded. Only the resulting pack is saved."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "sound-human",
    name: "Sound Human",
    href: "/tools/sound-human/",
    icon: "/bum/icons/sound-human.png",
    summary:
      "Sound Human is a set of short instructions you paste at the end of a prompt. They tell an AI to write in plain, human sentences: direct points, concrete words, varied rhythm, no filler.",
    steps: [
      "Open Sound Human and paste your draft prompt into the combiner, or scroll to the add-ons and copy one on its own.",
      "Tick the add-ons you want. The combined block updates as you type.",
      "Copy the whole block and paste it into ChatGPT, Claude, or your AI of choice as one message.",
      "Compare the reply with what the same prompt gave you before.",
    ],
    goodToKnow: [
      "Sound Human is free.",
      "Everything runs in your browser. Your prompt text is never sent anywhere.",
      "Add-ons work with any AI that follows written instructions.",
    ],
    data: "The combiner runs entirely on the page. Nothing you type is stored or sent to Bum Bum.",
    tips: [
      "Start with Skip the contrast formula and Cut the AI filler. Those two remove the most common AI habits.",
      "Save a combined block that works for you in your notes app, and reuse it instead of rebuilding it each time.",
    ],
    faq: [
      ["Will this beat an AI detector?", "That is the wrong target. Detectors are unreliable. These add-ons aim at writing a reader can get through comfortably."],
      ["Can I edit an add-on?", "Yes. Copy one, paste it into your notes, and change the wording to suit you. They are plain text."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "invoice-generator",
    name: "Invoice Generator",
    href: "/tools/invoice-generator/",
    icon: "/bum/icons/invoice-generator.png",
    summary:
      "The Invoice Generator builds a clean invoice PDF right in your browser. Fill in your details and your client's, add items with quantities and rates, set tax or a discount if you use them, and download the finished PDF.",
    steps: [
      "Fill in your business details and your client's details.",
      "Add your items with quantities and rates. Totals update as you type.",
      "Set tax or a discount if you use them, and pick a due date.",
      "Download the PDF and email it to your client.",
    ],
    goodToKnow: [
      "The Invoice Generator is free.",
      "Everything runs in your browser. Nothing you type is sent to Bum Bum.",
      "The discount comes off the subtotal first, then tax applies to what is left.",
    ],
    data: "The generator runs entirely on the page. Your business details save in your browser, on your device only. Client details and items are never saved or sent anywhere.",
    tips: [
      "Fill in your business details once and they are waiting for you next visit.",
      "Pair it with the Invoice Reminder: this tool makes the invoice, that one chases it when it goes unpaid.",
    ],
    faq: [
      ["Do I need an account?", "No. The Invoice Generator is free and needs no sign-up."],
      ["Can I add my logo?", "Not yet. Your business name sits large at the top. Logo support is first on the list if people ask for it."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "heic-to-jpg",
    name: "HEIC to JPG",
    href: "/tools/heic-to-jpg/",
    icon: "/bum/icons/heic-to-jpg.png",
    summary:
      "HEIC to JPG turns iPhone HEIC photos into files everything else accepts. Drop in a batch, pick JPG, PNG, or a single PDF, and download the converted photos. It runs entirely in your browser, and the same tool answers to HEIC to PNG and HEIC to PDF.",
    steps: [
      "Drop your HEIC photos into the converter, or click to pick them.",
      "Pick your output: JPG, PNG, or PDF. Conversions start on their own.",
      "Watch each photo finish in the list, with a preview and its new file size.",
      "Download each photo on its own, all of them in one ZIP, or the whole set as one PDF.",
    ],
    goodToKnow: [
      "This converter is free.",
      "Everything runs in your browser. Your photos are never uploaded or sent anywhere.",
      "PNG keeps every pixel. JPG lets you trade a little quality for a smaller file, using the slider.",
    ],
    data: "Your photos are decoded and re-encoded on your device. Nothing is stored or sent to Bum Bum.",
    tips: [
      "Sending a stack of receipts or site photos? Pick PDF and the whole set arrives as one tidy file.",
      "Live Photos convert as stills only. The short video part stays a separate file on your phone.",
    ],
    faq: [
      ["Why do my iPhone photos end in .heic?", "HEIC is the format iPhones have saved in since iOS 11. It keeps files small on the phone, but many websites, forms, and Windows PCs still cannot open it."],
      ["Can I convert a batch?", "Yes. Drop in as many as you like, then take them one by one, in a ZIP, or as a single PDF."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "jpg-to-pdf",
    name: "JPG to PDF",
    href: "/tools/jpg-to-pdf/",
    icon: "/bum/icons/jpg-to-pdf.png",
    summary:
      "JPG to PDF gathers JPG and PNG images into a single PDF, one image per page, in the order you set. Pick a page size, fit to image or a uniform A4 or Letter, and download the finished file. It runs entirely in your browser.",
    steps: [
      "Drop your JPG or PNG images into the converter, or click to pick them.",
      "Put the images in order with the up and down buttons. The first image becomes page one.",
      "Pick a page size: fit to image, A4, or Letter.",
      "Build the PDF and download it.",
    ],
    goodToKnow: [
      "JPG to PDF is free.",
      "Everything runs in your browser. Your images are never uploaded or sent anywhere.",
      "JPGs are embedded exactly as they are, with no second round of compression, and PNGs stay lossless.",
    ],
    data: "Your images are read and assembled into a PDF on your device. Nothing is stored or sent to Bum Bum.",
    tips: [
      "Choose A4 or Letter when the PDF will be printed or attached to a form; wide images turn sideways so nothing gets cropped.",
      "Need the reverse trip later? PDF to Image turns a PDF back into pictures, page by page.",
    ],
    faq: [
      ["Which image types can I use?", "JPG and PNG. Photos, scans, and screenshots all work. iPhone HEIC photos go through HEIC to JPG first, since browsers cannot open HEIC on their own."],
      ["Can I change the page order?", "Yes. Every image in the list has up and down buttons, and the PDF follows the order you see."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "image-to-pdf",
    name: "Image to PDF",
    href: "/tools/image-to-pdf/",
    icon: "/bum/icons/image-to-pdf.png",
    summary:
      "Image to PDF gathers JPG, PNG, WebP, GIF, and BMP images into a single PDF, one image per page, in the order you set. Pick a page size, fit to image or a uniform A4 or Letter, and download the finished file. It runs entirely in your browser.",
    steps: [
      "Drop your images into the converter, or click to pick them.",
      "Put the images in order with the up and down buttons. The first image becomes page one.",
      "Pick a page size: fit to image, A4, or Letter.",
      "Build the PDF and download it.",
    ],
    goodToKnow: [
      "Image to PDF is free.",
      "Everything runs in your browser. Your images are never uploaded or sent anywhere.",
      "JPGs are embedded exactly as they are, with no second round of compression, and PNGs stay lossless. WebP, GIF, and BMP images are decoded in your browser and rebuilt without squeezing them.",
      "An animated GIF lands in the PDF as its first frame.",
    ],
    data: "Your images are read and assembled into a PDF on your device. Nothing is stored or sent to Bum Bum.",
    tips: [
      "Choose A4 or Letter when the PDF will be printed or attached to a form; wide images turn sideways so nothing gets cropped.",
      "Working with JPG and PNG only? JPG to PDF does the same job for those two. iPhone photos go through HEIC to PDF or HEIC to JPG first.",
      "Need the reverse trip later? PDF to Image turns a PDF back into pictures, page by page.",
    ],
    faq: [
      ["Which image types can I use?", "JPG, PNG, WebP, GIF, and BMP. Photos, scans, screenshots, and images saved from websites all work. iPhone HEIC photos go through HEIC to JPG first, since browsers cannot open HEIC on their own."],
      ["Can I change the page order?", "Yes. Every image in the list has up and down buttons, and the PDF follows the order you see."],
    ],
    updated: "November 18, 2026",
  },
  {
    key: "zoom-in-on-photo",
    name: "Zoom In On Photo",
    href: "/tools/zoom-in-on-photo/",
    icon: "/bum/icons/zoom-in-on-photo.png",
    summary:
      "Zoom In On Photo shows one photo big in your browser and zooms the way PC preview does: put your cursor over the detail and scroll, and that exact spot grows under your mouse. Drag to look around, double-click to jump between the full photo and full size, and go full screen when you want the whole monitor. It runs entirely in your browser.",
    steps: [
      "Paste a photo with Ctrl+V or Cmd+V, drop one onto the page, or pick a file.",
      "Put your cursor over the part you want to inspect and scroll to zoom in on it.",
      "Or set the zoom exactly: type a percent in the box up top and press Enter, or tap the + and − buttons to step in and out.",
      "Drag to look around. Double-click jumps between the full photo and full size.",
      "Use Full screen for the biggest view, or Copy view and Download view to keep the part on screen as a PNG.",
    ],
    goodToKnow: [
      "Zoom In On Photo is free, with no sign-up.",
      "Everything runs in your browser. Your photo is never uploaded or sent anywhere.",
      "The zoom follows your cursor instead of the middle of the photo, so the corner you pointed at stays put.",
      "Copy view and Download view save the visible part of the photo at its full resolution, not a shrunken screenshot.",
    ],
    data: "Your photo is read and displayed on your device only. Nothing is stored or sent to Bum Bum.",
    tips: [
      "Check labels, serial numbers, receipt totals, and fine print by pointing straight at them and scrolling.",
      "On a trackpad, a two-finger scroll zooms the same way, and a two-finger pinch works on touch screens.",
      "Zoom in before you crop: the Image Cropper is an easier place to work once you know which part of the photo matters.",
    ],
    faq: [
      ["How do I zoom in on one spot?", "Put your cursor over the spot and scroll. The zoom centres on your cursor, so the detail you pointed at stays under your mouse. Drag to move around, and double-click to jump between the full photo and full size."],
      ["Can I type an exact zoom level?", "Yes. Click the percent box in the toolbar, type the level you want, like 250, and press Enter. The view zooms to that percent around the middle of the photo. The + and − buttons beside the box step the zoom in and out."],
      ["Which photo formats work?", "Anything your browser can open, including JPG, PNG, WebP, and GIF. iPhone HEIC photos go through HEIC to JPG first, since browsers cannot open HEIC on their own."],
    ],
    updated: "December 8, 2026",
  },
  {
    key: "split-pdf",
    name: "Split PDF",
    href: "/tools/split-pdf/",
    icon: "/bum/icons/split-pdf.png",
    summary:
      "Split PDF pulls pages out of a PDF in your browser. Type pages in groups and each group becomes its own PDF, or split every page into its own file and download the set as a ZIP.",
    steps: [
      "Drop your PDF into the splitter. Bum Bum reads its page count.",
      "Choose your page groups, like 1-2, 3, or split every page into its own file.",
      "Split the PDF.",
      "Download the new PDF, or the ZIP of single pages.",
    ],
    goodToKnow: [
      "Split PDF is free.",
      "Everything runs in your browser. Your PDF is never uploaded or sent anywhere.",
      "Pages are copied exactly as they are. Nothing is re-rendered or compressed.",
    ],
    data: "Your PDF is opened and split on your device. Nothing is stored or sent to Bum Bum.",
    tips: [
      "Sending one section of a long document? A range keeps just that section, in order, as a single tidy file.",
      "Password-protected PDFs cannot be opened here. Unlock the file as its owner first, then split the copy.",
    ],
    faq: [
      ["How do page ranges work?", "Each group you type becomes its own PDF. Typing 1-2, 3 gives you two files: one with pages 1 and 2, one with page 3. When there is more than one group, the files arrive together in a ZIP."],
      ["What does splitting every page give me?", "One PDF per page, gathered into a single ZIP download, named by page number."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "audiogram",
    name: "Audiogram Maker",
    href: "/tools/audiogram/",
    icon: "/bum/icons/audiogram.png",
    summary:
      "Audiogram Maker turns an MP3 into a captioned video ready for the feed. Upload your audio and a background image, pick a caption style, and download the MP4.",
    steps: [
      "Open Audiogram Maker and add your MP3 and a background image.",
      "Choose captions: Bum Bum can transcribe your audio, or pick No captions to skip them entirely.",
      "Pick a caption style and a video size for the platform you are posting to.",
      "Preview, render, and download the MP4.",
    ],
    goodToKnow: [
      "Setting up, previewing, and the finished video are all free.",
      "Caption lines break where the singer pauses, and one section of the song shows at a time: a verse stays on screen as a block, with the line being sung lit up, and clears before the next section starts.",
      "After a quiet break of a few seconds, a 3, 2, 1 countdown leads back into the singing, and the caption size stays the same from the first line to the last.",
      "Caption styles and sizes cover the usual feed formats, square and vertical included.",
      "The transcription is automatic when you want captions, and your audio is never kept after.",
      "If the transcription stretches a word across a quiet intro, the timing is repaired before the captions are built, so the first line lands where the singing actually starts.",
      "If an upload gets refused before it reaches the tool, the tool retries a few times on its own before asking you to try again.",
    ],
    data: "Your audio is transcribed to make the captions and nothing more. It is never stored, and the finished video is yours to download.",
    tips: [
      "Vertical for Reels and TikTok, square for feeds. Choosing the wrong shape means rendering the video again.",
      "A background with a calm middle keeps captions readable. Animated captions over a busy photo are hard to follow.",
      "Heard a word wrong? Open Edit lyrics after transcription and fix any line before you render. Words you leave alone keep their timing; only the words you change get fitted in.",
      "Drag the seek bar under Play to check any part of the song before you render. It works while paused too.",
      "In Chrome and Edge the frames are encoded directly, so even a full song renders far faster than its playing time. Older browsers record the render as it plays, which takes as long as the song.",
    ],
    faq: [
      ["What happens to my audio?", "It is transcribed for captions, if you want them, and never kept."],
      ["Why did my transcription fail?", "Sometimes the host's security check refuses the caption upload before it reaches the tool. The tool retries a few times on its own. If it keeps refusing, switch networks and try again: a phone hotspot changes the connection the check sees, and that usually clears it."],
      ["What video sizes can I make?", "The standard feed shapes, including square and vertical. Pick the one your platform rewards."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "mp3-tag-editor",
    name: "MP3 Tag Editor",
    href: "/tools/mp3-tag-editor/",
    icon: "/bum/icons/mp3-tag-editor.png",
    summary:
      "MP3 Tag Editor edits the ID3 tags inside an MP3: title, artist, album, genre, year, track number, BPM, comment, lyrics, and the album cover picture. Drop a file in and any tags it already carries fill the form, so fixing one field takes seconds. The retagged MP3 downloads straight from your browser.",
    steps: [
      "Drop your MP3 onto the page, or click to pick it. Existing tags fill in automatically.",
      "Edit any of the fields: song name, artist, album name, genre, year, track number, BPM, comment, and lyrics.",
      "Add an album cover, or replace the one the file already has, with a JPG or PNG.",
      "Download the tagged MP3. If artist and title are set, the file is named after them.",
    ],
    goodToKnow: [
      "MP3 Tag Editor is free, with no sign-up.",
      "Everything runs in your browser. Your audio is never uploaded or sent anywhere.",
      "The audio itself is copied through untouched. Only the tag block is rebuilt, so sound and quality do not change.",
      "The cover is embedded as the front cover picture, which is what music players and streaming uploads read.",
    ],
    data: "Your MP3 is read and rewritten on your device only. Nothing is stored or sent to Bum Bum.",
    tips: [
      "Tag songs before you upload them anywhere. Players and platforms read the tags inside the file, not the filename.",
      "Square cover art at 1000 pixels or larger stays sharp in players. A small cover looks fine on a phone and fuzzy on a TV.",
      "Fields this page does not show, like composer or disc number, are not carried into the saved file. The FAQ on the tool page says the same, plainly.",
    ],
    faq: [
      ["Does editing tags change the sound?", "No. The audio is copied through exactly as it was. Only the ID3 tag block at the front of the file changes."],
      ["Which tags can I edit?", "Title, artist, album, genre, year, track number, BPM, comment, lyrics, and the album cover picture."],
    ],
    updated: "November 29, 2026",
  },
  {
    key: "purr-code",
    name: "QR Code Generator",
    href: "/tools/purr-code/",
    icon: "/bum/icons/purr-code.png",
    summary:
      "QR Code Generator makes branded QR codes: your link, soft dots, pretty colors, and a cat in the middle, ready to print.",
    steps: [
      "Open QR Code Generator and paste your link.",
      "Dress it up: colors, dot style, and the cat in the middle.",
      "Preview as much as you like, then export the finished code.",
      "Turn on tracking if you want to see how many times it gets scanned.",
    ],
    goodToKnow: [
      "Previewing and exporting a code are free.",
      "Codes do not expire. A printed code keeps working as long as the link does.",
      "Tracking is optional and shows scan counts, so a poster or a menu can prove it is working.",
    ],
    data: "The code encodes your link and nothing else. If you turn on tracking, scan counts are recorded against the code so you can see them.",
    tips: [
      "Test the printed size, not the screen size. Print one, stick it where it will live, and scan it from a customer's distance.",
      "Keep contrast strong between the dots and the background. Pretty colors that are too close together make a code that looks great and scans never.",
    ],
    faq: [
      ["Do the QR codes expire?", "No. The code points at your link for as long as the link lives."],
      ["Can I track how many times my code is scanned?", "Yes, turn tracking on when you make the code and its scan count shows in your account."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "sop-ify",
    name: "SOP Generator",
    href: "/tools/sop-ify/",
    icon: "/bum/icons/sop-ify.png",
    summary:
      "SOP Generator turns a messy brain-dump of how you do a thing into a clean, step-by-step playbook a brand-new helper could follow with zero prior context.",
    steps: [
      "Open SOP Generator and dump how you do the thing: type it, or talk instead of typing.",
      "Ramble freely. The tool handles the order, polish, and completeness, so you do not have to.",
      "Get back a structured playbook: steps in order, with the details a newcomer needs.",
      "Skim it, fix anything only you would know, and hand it over.",
    ],
    goodToKnow: [
      "Finished playbooks are free.",
      "You do not need to organize the input first. Sorting it out is the job you are delegating to the tool.",
      "You can talk instead of typing if the process lives in your head better than on a keyboard.",
    ],
    data: "Your dump is used to build the playbook and your playbooks are saved in your account. Nothing is shared.",
    tips: [
      "Include the annoying parts: the login that lives in a spreadsheet, the step everyone forgets. Playbooks fail on the steps nobody wrote down.",
      "Do one for the task you dread handing over. That usually means the steps are undocumented and live only in your head, and the SOP gets them written down for the next person.",
    ],
    faq: [
      ["How detailed is the playbook?", "Step by step, written for someone with zero context, because that is who usually reads it at 9 AM on their first day."],
      ["Can I talk instead of typing?", "Yes. Dictate the whole mess and let the tool sort it out."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "hearsay",
    name: "AI Mention Tracker",
    href: "/tools/hearsay/",
    icon: "/bum/icons/hearsay.png",
    summary:
      "AI Mention Tracker finds out what AI models say about your brand. It asks three AI models the questions your customers ask, and reports back your mention rate, the sentiment, direct quotes, and which competitors get cited instead of you.",
    steps: [
      "Open AI Mention Tracker and type your brand name.",
      "Add the questions your customers actually ask AI, the ones where you want to be the answer.",
      "Run the scan. Each question goes to three AI models.",
      "Read the verdict, then go question by question to see the quotes and who got cited instead.",
    ],
    goodToKnow: [
      "Finished scans are free.",
      "Your scans are saved, so you can rerun the same questions next month and see whether you are gaining or losing ground.",
      "Results are a snapshot of real answers, not a simulation, and answers vary run to run the way real AI answers do.",
    ],
    data: "The scan sends your brand name and your questions to the AI models it checks. That is the whole point of the tool, and nothing else about your account goes along.",
    tips: [
      "Write the questions the way customers type them, not the way your marketing page phrases them. The gap between those two is usually the finding.",
      "A competitor cited on a question you should own is a content assignment. Write the page that answers it.",
    ],
    faq: [
      ["Which AI models does it ask?", "Three of the major ones your customers are most likely to be asking. The scan shows which model said what, per question."],
      ["How accurate are the results?", "They are real answers collected at scan time. AI answers shift over time, which is why rerunning the same scan monthly is the honest way to track it."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "video-converter",
    name: "Video Converter",
    href: "/tools/video-converter/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "Video Converter converts video to MP4, WebM, or animated GIF, right in your browser. Your video never leaves your device.",
    steps: [
      "Open Video Converter and drop in your video.",
      "Pick the format you need: MP4, WebM, or animated GIF.",
      "Convert, preview, and download.",
    ],
    goodToKnow: [
      "Finished conversions are free.",
      "Animated GIFs are capped at 15 seconds, because a GIF longer than that is a video wearing a costume.",
      "Rendering happens on your device, so long videos convert at the speed of your computer.",
      "If your video is already in the format you pick, the converter repacks it without re-encoding, which is much faster.",
      "Videos taller than 720 pixels are converted at 720 tall. Big recordings are where browser conversion goes to die, and 720 is plenty for posting and sharing.",
      "Changed your mind mid-conversion? Cancel it. Cancelling costs nothing.",
      "Two trips have their own preset pages: MP4 to WebM for web embeds, and MP4 to GIF for animated GIFs. Same engine, output already set.",
    ],
    data: "Your video never leaves your device. Conversion happens entirely in your browser.",
    tips: [
      "Making a GIF? Trim the moment first with Video Trimmer, then convert. A tight 4-second GIF beats a wandering 15-second one.",
      "MP4 is the safe choice when the destination is unknown. Everything plays MP4.",
    ],
    faq: [
      ["Does my video get uploaded anywhere?", "No. The whole conversion happens in your browser."],
      ["Why is my GIF only 15 seconds?", "GIFs balloon in size fast. Fifteen seconds keeps the file shareable; for anything longer, convert to MP4 instead."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "mp4-to-webm",
    name: "MP4 to WebM Converter",
    href: "/tools/mp4-to-webm/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MP4 to WebM Converter turns an MP4 into a WebM for your website, right in your browser. The output is already set to WebM; your video never leaves your device.",
    steps: [
      "Open MP4 to WebM Converter and drop in your MP4.",
      "Convert; the output is WebM, with nothing to pick.",
      "Preview and download your WebM.",
    ],
    goodToKnow: [
      "Finished conversions are free, and a cancelled conversion costs nothing.",
      "The encoder writes VP9, the current WebM standard. If your video is already VP9 or VP8 with Opus or Vorbis sound, the converter repacks it without re-encoding, which is much faster and loses nothing.",
      "Videos taller than 720 pixels are converted at 720 tall, which is plenty for web embeds.",
      "WebM is not a guaranteed diet: a tightly compressed MP4 can come out about the same size or larger. The tool page publishes measured examples.",
    ],
    data: "Your video never leaves your device. Conversion happens entirely in your browser.",
    tips: [
      "Embed with the WebM listed first in your video element and the MP4 second; browsers play the first source they understand, so older Safari falls back to the MP4.",
      "Convert one representative clip and compare the two file sizes before converting a whole library.",
    ],
    faq: [
      ["Does my video get uploaded anywhere?", "No. The whole conversion happens in your browser."],
      ["Does WebM play in Safari?", "Safari on the Mac has played WebM since 14.1, and recent iPhones handle it too. Keep the MP4 as a fallback source for older holdouts."],
      ["Can I turn a WebM back into an MP4?", "Yes, in the Video Converter: drop the WebM in and pick MP4."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "mp4-to-gif",
    name: "MP4 to GIF Converter",
    href: "/tools/mp4-to-gif/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MP4 to GIF Converter turns an MP4 clip into an animated GIF, right in your browser: the first 15 seconds at 480 pixels wide. Your video never leaves your device.",
    steps: [
      "Open MP4 to GIF Converter and drop in your MP4. Trim the moment first with Video Trimmer if it is not at the start.",
      "Convert; the output is an animated GIF, with nothing to pick.",
      "Preview and download your GIF.",
    ],
    goodToKnow: [
      "Finished conversions are free, and a cancelled conversion costs nothing.",
      "GIFs are capped at the first 15 seconds, at 480 pixels wide and 12 frames per second, because GIF files get heavy fast.",
      "The converter builds a colour palette from your footage in two passes, which keeps gradients from banding. A GIF frame still holds at most 256 colours.",
      "Detail and motion cost more than duration: a calm clip runs about 1 MB per 5 seconds, detailed footage about 5 MB per 5 seconds.",
    ],
    data: "Your video never leaves your device. Conversion happens entirely in your browser.",
    tips: [
      "A tight 4-second GIF beats a wandering 15-second one. Trim first, then convert.",
      "If the sound matters, keep the clip as an MP4 or WebM. GIF has no sound.",
    ],
    faq: [
      ["Does my video get uploaded anywhere?", "No. The whole conversion happens in your browser."],
      ["Why is my GIF only 15 seconds?", "GIFs balloon in size fast. Fifteen seconds keeps the file shareable; for anything longer, convert to MP4 instead."],
      ["Will my GIF have sound?", "No. GIF is a picture format that happens to move."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "video-mp3-overlay",
    name: "Video MP3 Overlay",
    href: "/tools/video-mp3-overlay/",
    icon: "/bum/icons/video-mp3-overlay.png",
    summary:
      "Video MP3 Overlay mixes music into a video, in your browser. Drop in a video and an MP3, snip the good bits of the song, pin each one where it should play, set how loud everything sits, and download the mix.",
    steps: [
      "Open Video MP3 Overlay and add your video and your MP3.",
      "Snip the parts of the song you want; you can use the same part more than once.",
      "Pin each snippet where it should play in the video.",
      "Set the mix: how loud the song sits against the video's own sound.",
      "Render and download your mixed video.",
    ],
    goodToKnow: [
      "Placing snippets, previewing the mix, and the finished mix are all free.",
      "Snippets can repeat, overlap the original audio, and each source has its own volume.",
      "Nothing gets uploaded; the render happens in your browser.",
      "A video with no sound of its own still mixes fine. Your snippets play over silence where its track would be.",
    ],
    data: "Your video and MP3 never leave your device. The mix is rendered in your browser and Bum Bum keeps no copy of either file.",
    tips: [
      "Pull the song down further than feels right under dialogue. If you are noticing the music while someone talks, it is too loud.",
      "Pin a snippet a breath before the moment it is for. Music that lands exactly on the action feels late.",
    ],
    faq: [
      ["Do my video and MP3 get uploaded anywhere?", "No. Everything happens in your browser."],
      ["Can I use the same part of the MP3 more than once?", "Yes. Snip it once, pin it as many times as the video needs."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "day-log",
    name: "Day Log",
    href: "/tools/day-log/",
    icon: "/bum/icons/day-log-sticker.png",
    summary:
      "Day Log closes your day in a few minutes of talking. Two tabs at the top offer two ways in: talk through your day, or note a mid day learning. Talking covers what got done and what got in the way, what you learned, and what tomorrow needs, with yesterday's commitments listed above the prompts so they can be scored. Bum Bum turns your ramble into clean jot notes, scores yesterday's top list against what you actually did, files the day in your account, and recaps it by email the next morning with tomorrow's priorities on top. When a stretch of days piles up, week and month summaries pull out the accomplishments, learnings, and growth.",
    steps: [
      "Open Day Log at the end of your day and stay on Talk through your day. Tap the mic and talk through the three prompt chips in one go, in any order, or tap Type instead and write. Yesterday's commitments sit above the chips.",
      "If yesterday had a list, it sits above the box. Say honestly what landed and what did not.",
      "Press File my day. Bum Bum structures your words into jot notes and scores yesterday's list.",
      "Read the filed day on screen. The same jot notes land in your inbox the next morning with tomorrow's top list.",
      "Come back tomorrow. Today's list becomes the scorecard.",
      "Any time, open Look back and summarize your week or month into highlights.",
    ],
    goodToKnow: [
      "Filing a day is free. Re-filing the same day replaces the earlier version, also free.",
      "Learnings can be jotted the moment they land, all day, free and as often as you like. They are appended to the filed day's learnings in your own words, and one jotted after filing still joins that day's record.",
      "Filed a day and spotted a mistake? Open it in Recent logs and edit any jot note, including the scorecard marks. Saving is free, and your Notion page updates to match. Delete this day removes a log entirely and archives its Notion page.",
      "Recap emails go out every morning, and only once you have filed a log. Miss a day and you get a single nudge; after that, no emails until you log again.",
      "Optional: connect Google Calendar from Advanced settings on the Day Log page, and your top list also lands as an all-day event on recap mornings. Disconnect any time; the emails keep coming either way.",
      "Week and month summaries are free, freshly generated or re-opened.",
      "Advanced settings can file each day as its own Notion page inside a page or database you pick, using your own Notion integration token. Bum Bum stays the source of truth; re-filing a day rewrites its Notion page.",
      "Day Log needs a free account: the scorecard only works if yesterday's list is filed under you.",
      "Transcription tries your browser's live transcription first. On browsers without it, your recording is transcribed by Whisper and then discarded. While that runs, the page shows Bum Bum finishing up your writing; your words land in the box when it is done.",
      "Skip any prompt that does not fit the day. One answered prompt is enough to file.",
    ],
    data: "Only the text of your log is stored, in your account, and it is never shared. Recordings are transcribed and discarded. Recap emails go only to your own account address.",
    tips: [
      "Write tomorrow's items so they can be checked off. 'Send the proposal' is easy to score the next day; 'work on business stuff' is too vague to mark.",
      "Do the brain-dump prompt out loud and unfiltered. The structure step is good at finding the plan inside a ramble.",
      "File before you plan tomorrow anywhere else. The log's list is the one that gets scored.",
      "Jot learnings when they land, not at 9 PM. The evening ramble carries the story of the day; the jot box keeps the lessons exact.",
    ],
    faq: [
      ["Where does my voice go?", "Recordings are transcribed and discarded. Only the text of your log is kept, in your account."],
      ["Can I capture a learning before I file?", "Yes. Jot it into Day Log as it happens, free and as often as you like. When you file that evening, jottings are appended to the day's learnings in your own words. Jot one after filing and it still joins the day's record."],
      ["What if I skip a day?", "Nothing breaks. The scorecard compares against your most recent filed day, whenever that was."],
      ["How does the scorecard work?", "When you file today, Bum Bum takes the tomorrow list from your most recent filed day and checks each item against what you said in today's log: done, partial, or not mentioned. It only ever uses your own words, and it never marks something done from the plan alone."],
      ["Can I fix a day after filing it?", "Yes. Open the day in Recent logs to edit any jot note, flip a scorecard mark, or delete the day entirely; editing and deleting are free. Filing again the same day also replaces the earlier version , free."],
      ["Can I type instead of talking?", "Yes. The one big box takes typing too, and you can mix talking and typing in the same log."],
      ["Can my top list go on my calendar?", "Yes. Connect Google Calendar in Advanced settings and, on the mornings your recap email goes out, your top list also lands as an all-day event. It is optional, and disconnecting stops the events, not the emails."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "email-signature-generator",
    name: "Email Signature Maker",
    href: "/tools/email-signature-generator/",
    icon: "/bum/icons/email-signature-generator-sticker.png",
    summary:
      "Email Signature Maker builds a professional email signature in your browser. Fill in your name, title, company, and contact details, pick from four layouts and an accent color, and watch the preview update as you type. Copy the finished signature formatted, straight into Gmail, Outlook, or Apple Mail settings, or download it as an HTML file. There is no signature subscription and nothing to install.",
    steps: [
      "Fill in your name, job title, and company, then your email, phone, and website.",
      "Optionally add a photo or logo link and any social profile links.",
      "Pick a layout: Classic, Compact, Sidebar, or Photo, and an accent color.",
      "Check the live preview. It updates with every keystroke.",
      "Press Copy signature and paste it into your mail app's signature settings. The page carries the exact steps for Gmail, Outlook, and Apple Mail.",
      "Or download the signature as an HTML file, or copy the raw HTML code for apps that ask for it.",
    ],
    goodToKnow: [
      "Designing, previewing, copying, and downloading are all free, as many times in a visit as you like.",
      "Everything runs in your browser. Your details are never uploaded or stored, and the form remembers them on this device for your next visit.",
      "The photo is optional and needs a public link: email apps cannot carry image files inside a pasted signature, so the signature points at the image address instead.",
      "Social links are optional and render as small linked icons, hosted on Leave It To Bum Bum so they show up in every mail app.",
      "The signature is table-based HTML with inline styles, the format Gmail, Outlook, and Apple Mail all expect.",
    ],
    data: "Your details are typed into your browser and stay there. The signature is built on your device; Bum Bum never receives or stores your contact details. A photo loads from the link you provide.",
    tips: [
      "Keep it short: name, title, one phone number, and one website beat a wall of links.",
      "Use your brand color as the accent so the sign-off matches everything else you send.",
      "Set the signature up on a computer. The Gmail app on your phone uses the signature you saved on desktop.",
    ],
    faq: [
      ["Do I need an account?", "No. Designing is free, and so are copying and downloading."],
      ["Why does the photo need a link?", "Email apps cannot carry image files inside a pasted signature. Your photo has to already live at a public web address, and the signature points at it."],
      ["Will it work in Gmail and Outlook?", "Yes. The signature is plain table-based HTML, and the copy button pastes it in formatted, ready to save."],
      ["Can I change it later?", "Any time. The form remembers your details on this device, so an update takes seconds."],
    ],
    updated: "November 17, 2026",
  },
  {
    key: "business-card-maker",
    name: "Business Card Maker",
    href: "/tools/business-card-maker/",
    icon: "/bum/icons/business-card-maker.png",
    summary:
      "Business Card Maker designs a standard 3.5 by 2 inch business card in your browser. Type your name, title, business, and contact details, add a logo if you have one, pick from six templates and an accent color, then design the back with a logo and tagline, a QR code, or your business name in big type. Download a print-ready PDF or PNGs at 300 DPI. It is free, with no sign-up and no watermark.",
    steps: [
      "Type your name, job title, and business name, then your phone, email, and website.",
      "Add a logo if you have one. It is read on your device and placed on the card.",
      "Pick a template and an accent color. The preview updates as you type.",
      "Switch to the Back side to add a logo and tagline, a QR code, or your business name in big type, or leave the back blank.",
      "Download the print-ready PDF for a print shop, or the PNGs for sharing online.",
    ],
    goodToKnow: [
      "Business Card Maker is free. Designing and downloading cost nothing, as many times as you like.",
      "Everything runs in your browser. Your details and logo are never uploaded or sent anywhere.",
      "The PDF page is exactly 3.5 by 2 inches and the artwork renders at 300 DPI (1050 by 600 pixels), the size and sharpness print shops ask for.",
      "Design a back and the PDF comes out as two pages, front then back, each exactly 3.5 by 2 inches. Leave the back blank and the PDF stays one page.",
      "The back uses the same template and accent color as the front on its own, so the two sides match without extra work.",
      "The QR code back is drawn in your browser from the link you give it. The link field starts filled in with your website; change it to point anywhere you like.",
      "Fields you leave blank print as soft gray sample text, so the preview always shows the full layout. Fill a field to replace its sample.",
      "The form remembers your text entries on this device, so fixing a phone number later takes seconds. Your logo file is never kept.",
    ],
    data: "Your details are typed into your browser and drawn onto the card on your device. Nothing is stored or sent to Bum Bum. The form remembers your text entries on this device only; your logo file is never kept.",
    tips: [
      "Keep the card short: name, what you do, one phone number, and one web address. A card people can read at a glance gets kept.",
      "Match the accent color to your logo and your email signature, so everything you hand out looks like one business. The Email Signature Maker uses the same colors.",
      "Give the back one job. A QR code back works well at markets and on counters, where people can scan instead of typing your address.",
      "Send the PDF to the print shop and keep the PNGs on your phone for texting your details to new contacts.",
    ],
    faq: [
      ["What size are the cards?", "Standard business card size, 3.5 by 2 inches. The PDF page is exactly that size and the artwork renders at 300 DPI."],
      ["Can I design the back of the card?", "Yes. Switch to the Back side to add your logo with a tagline, a QR code that points at your site, or your business name in big type. Leave it blank if you prefer a plain back."],
      ["Can I add my logo?", "Yes. Pick any image file and it is placed on the card. The file is read on your device and never uploaded."],
      ["Do I need an account?", "No. The maker is free and needs no sign-up, and downloads carry no watermark."],
      ["What if a printer asks for bleed?", "These cards are drawn at exact trim size with no bleed area. Most online printers accept that; if yours insists on bleed, a white-background template hides the trim line best."],
    ],
    updated: "November 19, 2026",
  },
  {
    key: "digital-business-card-maker",
    name: "Digital Business Card Maker",
    href: "/tools/digital-business-card-maker/",
    icon: "/bum/icons/digital-business-card-maker.png",
    summary:
      "Digital Business Card Maker designs a tall business card for a phone screen in your browser. Type your name, title, business, tagline, and contact details, add a logo if you have one, and pick from five templates, a font, and an accent color. Every design carries a QR code that holds your contact card, so anyone who scans it, off your screen or off the image you send, can save you to their phone. Download the card as a PNG, JPG, or PDF, or download the contact file (.vcf) on its own. It is free, with no sign-up and no watermark.",
    steps: [
      "Type your name, job title, and business name, then your tagline, phone, email, website, and LinkedIn profile.",
      "Add a logo if you have one. It is read on your device and placed on the card.",
      "Pick a template, a font, and an accent color. The preview updates as you type, QR code included.",
      "Download the card as a PNG, JPG, or PDF, download the contact file (.vcf) on its own, or tap Share to send the card to your phone or by email.",
      "Show the card on your phone or send the image. Anyone who scans the QR code saves your contact.",
    ],
    goodToKnow: [
      "Digital Business Card Maker is free. Designing and downloading cost nothing, as many times as you like.",
      "Everything runs in your browser. Your details and logo are never uploaded or sent anywhere.",
      "The card renders at 1080 by 1920 pixels, the tall shape of a phone screen. The PDF is a single page in the same shape.",
      "The QR code is a vCard, the standard contact format phones read. It is rebuilt from your details every time you type, so it always matches the card.",
      "Downloads unlock once the card has your name on it. Everything else can stay blank; blank fields simply stay off the card and out of the code.",
      "The form remembers your text entries on this device, so fixing a phone number later takes seconds. Your logo file is never kept.",
      "Downloads carry your real details only. The soft gray sample text in the preview never reaches a download.",
    ],
    data: "Your details are typed into your browser and drawn onto the card on your device. Nothing is stored or sent to Bum Bum. The form remembers your text entries on this device only; your logo file is never kept.",
    tips: [
      "Keep the card short: name, what you do, one phone number, and one web address. That is also all the QR code needs to be useful.",
      "Save the PNG to your photos, or set it as your lock screen at an event, so your card is one glance away.",
      "Send the JPG in your follow-up message after meeting someone. They can scan the code right off the thread and save you properly.",
      "Match the accent color and template to your paper card from the Business Card Maker, so both cards look like one business.",
    ],
    faq: [
      ["What does the QR code do?", "It carries a contact card (a vCard) built from your details. A phone that scans it offers to save you as a contact with your name, title, business, phone, email, website, LinkedIn, and tagline."],
      ["What size is the card?", "1080 by 1920 pixels, the tall shape of a phone screen. The PDF is one page in the same tall shape."],
      ["What is the contact (.vcf) download?", "Your contact card as a small file. Send it by text, email, or message and the person who opens it adds you to their contacts in one tap."],
      ["Can I add my logo?", "Yes. Pick any image file and it is placed on the card. The file is read on your device and never uploaded."],
      ["Can I print this card?", "You can, but it is drawn tall for screens. For paper, the Business Card Maker designs a standard 3.5 by 2 inch card, front and back, as a print-ready PDF."],
      ["Do I need an account?", "No. The maker is free and needs no sign-up, and downloads carry no watermark."],
    ],
    updated: "November 20, 2026",
  },
  {
    key: "background-remover",
    name: "Background Remover",
    href: "/tools/background-remover/",
    icon: "/bum/icons/background-remover.png",
    summary:
      "Background Remover takes the background off a photo right in your browser and hands back a transparent PNG at the full size of the original. Drop in a JPG, PNG, or WebP, check the before and after, and download the cutout. The removal model runs on your device, so the photo itself is never uploaded anywhere. It is free, with no sign-up and no watermark.",
    steps: [
      "Drop in a JPG, PNG, or WebP photo, or tap the drop area to pick one.",
      "On your first visit, the removal model downloads once (about 44 MB). It runs on your device, not on a server.",
      "Check the before and after. The after view sits on a checkerboard so you can see exactly which parts are transparent.",
      "Download the transparent PNG, or start over with another photo.",
    ],
    goodToKnow: [
      "Background Remover is free. Removing backgrounds costs nothing, as many times as you like, and downloads carry no watermark.",
      "Everything runs in your browser. Your photo is never uploaded, stored, or sent to Bum Bum or anyone else.",
      "The first visit downloads the removal model once, about 44 MB. After that, photos are processed right away, and most browsers keep the model cached for the next visit.",
      "The download is a transparent PNG at the same size as the photo you put in, ready for listings, designs, and documents.",
      "Photos with a clear subject and some contrast against the background give the cleanest edges: product shots, portraits, pets, and logos.",
      "Fur and hair come out well. Fine flyaway strands against a busy background are the hardest case for any remover, this one included.",
    ],
    data: "Your photo is opened in your browser and processed on your device by a model the page downloads on your first visit. The photo is never uploaded or sent anywhere, and nothing about it is stored by Bum Bum.",
    tips: [
      "Shoot products against a plain, contrasting background and the cutout edge comes out clean enough to drop straight onto a white listing.",
      "Trim the empty space around a cutout with the Image Cropper so the subject fills the frame.",
      "Need a JPG on white for a marketplace instead of a transparent PNG? Run the cutout through the Image Converter.",
      "Pets make great stickers: cut one out, print it on sticker paper, and the transparent edge does the hard part.",
    ],
    faq: [
      ["Does my photo upload anywhere?", "No. The background is removed in your browser, on your device. The only download is the removal model itself, on your first visit."],
      ["Why did my first photo take longer?", "The removal model is about 44 MB and downloads once, on your first visit. After that, photos are processed right away."],
      ["What format comes out?", "A transparent PNG at the same size as the photo you put in."],
      ["What photos work best?", "A clear subject with some contrast against its background: product shots, portraits, pets, and logos."],
      ["Do I need an account?", "No. The remover is free and needs no sign-up, and downloads carry no watermark."],
    ],
    updated: "November 21, 2026",
  },
  {
    key: "image-compressor",
    name: "Image Compressor",
    href: "/tools/image-compressor/",
    icon: "/bum/icons/image-converter.png",
    summary:
      "Image Compressor shrinks JPG, PNG, and WebP files right in your browser. Set a quality slider, cap the width, or use the preset pages that compress to a named size like 100KB or 1MB for upload forms.",
    steps: [
      "Open Image Compressor and drop in your images.",
      "Pick the output format and set the quality slider.",
      "Optionally cap the width for oversized images.",
      "Compress, check the before-and-after size on each file, and download."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "PNG has no quality dial; its size comes down through dimensions and clean re-encoding, and the Compress PNG page says so plainly.",
      "The target-size pages adjust quality first and dimensions second, and land just under the named limit."
    ],
    data: "Nothing uploads anywhere. Compression happens on your device, and Bum Bum keeps no copy of your images.",
    tips: [
      "Keep the original as your master and compress fresh copies from it.",
      "For photos, 85 percent quality is the sweet spot: about half the file, no visible change."
    ],
    faq: [
      ["Do my images upload anywhere?", "No. Compression happens right in your browser and your files never leave your device."],
      ["How do the target-size pages work?", "They try quality settings, then smaller dimensions, until the file fits the named size, and hand back a JPG just under the limit."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "resize-image",
    name: "Resize Image",
    href: "/tools/resize-image/",
    icon: "/bum/icons/image-converter.png",
    summary:
      "Resize Image changes image dimensions in your browser: exact pixels, a percent scale, or platform presets through the Instagram and YouTube sibling pages. Fit keeps the whole picture, cover fills the frame, and nothing uploads.",
    steps: [
      "Open Resize Image and drop in your images.",
      "Type the new width or height, or pick a percent scale.",
      "Choose fit, cover, or exact, and pick the output format.",
      "Resize and download."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "The aspect lock is on by default, so one number is enough and nothing stretches.",
      "Enlarging spreads the same pixels thinner and looks soft; the guide on the page says so."
    ],
    data: "Nothing uploads anywhere. Resizing happens on your device, and Bum Bum keeps no copy of your images.",
    tips: [
      "Resize to the slot the image will actually fill; extra pixels are pure weight.",
      "Shrink heavy results further with Image Compressor."
    ],
    faq: [
      ["What sizes does Instagram use?", "Square posts are 1080 by 1080, portraits 1080 by 1350, landscapes 1080 by 566, and stories 1080 by 1920. The Resize Image for Instagram page loads them for you."],
      ["What size is a YouTube thumbnail?", "1280 by 720. The Resize Image for YouTube page covers thumbnails, banners, and profile pictures."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "rotate-image",
    name: "Rotate Image",
    href: "/tools/rotate-image/",
    icon: "/bum/icons/image-converter.png",
    summary:
      "Rotate Image turns photos in your browser: 90 degrees left or right, 180, or a fine tilt slider for straightening horizons by a degree or two. The direction gets baked into the pixels, so the photo looks right everywhere.",
    steps: [
      "Open Rotate Image and drop in your images.",
      "Tap the turn buttons, or set the fine tilt.",
      "Pick corner fill and output format.",
      "Apply and download."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Phone photos that look sideways elsewhere carry their direction in a note some apps ignore; rotating here bakes it into the pixels."
    ],
    data: "Nothing uploads anywhere. Rotating happens on your device, and Bum Bum keeps no copy of your images.",
    tips: [
      "A degree or two of tilt fixes most crooked horizons.",
      "Mirroring instead of turning lives in Flip Image."
    ],
    faq: [
      ["Can I rotate a batch?", "Yes, up to 20 images at a time, all with the same turn."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "flip-image",
    name: "Flip Image",
    href: "/tools/flip-image/",
    icon: "/bum/icons/image-converter.png",
    summary:
      "Flip Image mirrors photos horizontally or vertically in your browser. Handy for selfies that saved unmirrored, scans that came out backwards, and designs that need the other direction.",
    steps: [
      "Open Flip Image and drop in your images.",
      "Choose horizontal, vertical, or both.",
      "Pick the output format.",
      "Apply and download."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Flipped text reads backwards, which is the quickest way to tell a flip from a rotation."
    ],
    data: "Nothing uploads anywhere. Flipping happens on your device, and Bum Bum keeps no copy of your images.",
    tips: [
      "One horizontal flip restores the selfie your front camera preview showed you."
    ],
    faq: [
      ["What is the difference between flip and rotate?", "Flipping mirrors the image, like a mirror. Rotating turns it, like spinning a printed photo. Rotate Image handles the turning."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "svg-to-png",
    name: "SVG to PNG",
    href: "/tools/svg-to-png/",
    icon: "/bum/icons/image-converter.png",
    summary:
      "SVG to PNG turns vector SVG files into PNG images at any width, right in your browser, with transparency kept. Sibling pages cover SVG to JPG (on white) and SVG to WebP.",
    steps: [
      "Open SVG to PNG and drop in your SVG files.",
      "Pick the output width; the height follows the artwork.",
      "Convert and download."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "An SVG has no fixed pixel size, which is why the converter asks for a width.",
      "SVGs that pull in outside images or web fonts can fail to draw in a browser; self-contained files work."
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Export at twice the display size for retina-crisp logos.",
      "Need the other formats? The same artwork converts on the SVG to JPG and SVG to WebP pages."
    ],
    faq: [
      ["Does transparency survive?", "Yes in PNG and WebP. JPG has no transparency, so SVG to JPG places the artwork on white."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "gif-to-mp4",
    name: "GIF to MP4 Converter",
    href: "/tools/gif-to-mp4/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "GIF to MP4 Converter turns an animated GIF into an MP4 video in your browser. The same animation lands at a fraction of the file size and plays in every app and chat.",
    steps: [
      "Open GIF to MP4 Converter and drop in your GIF.",
      "Convert; the MP4 is encoded right in your browser.",
      "Download your MP4."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB; a GIF that size is a long one.",
      "The MP4 holds the same frames as the GIF; most players loop short MP4s automatically."
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "When the GIF is headed anywhere modern, MP4 is the better envelope: about a tenth of the size."
    ],
    faq: [
      ["Why convert a GIF to MP4 at all?", "MP4 stores the differences between frames, so the same clip weighs far less, loads faster, and plays everywhere."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "webm-to-mp4",
    name: "WebM to MP4 Converter",
    href: "/tools/webm-to-mp4/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "WebM to MP4 Converter turns WebM videos, the format browsers record in, into MP4s that play and upload everywhere. If the video inside is already MP4-friendly, it repacks without re-encoding.",
    steps: [
      "Open WebM to MP4 Converter and drop in your WebM.",
      "Convert; it happens right in your browser.",
      "Download your MP4."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "Screen Recorder in this toolbox saves WebM, so this is its natural second step."
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "MP4 is the format editors, decks, and upload forms accept, which is the whole point of the trip."
    ],
    faq: [
      ["Why does my screen recording come out as WebM?", "Browsers record in WebM by default. It is a fine web format; everywhere else prefers MP4."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "mov-to-mp4",
    name: "MOV to MP4 Converter",
    href: "/tools/mov-to-mp4/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MOV to MP4 Converter turns iPhone and QuickTime MOV videos into MP4s in your browser. Most MOVs already hold MP4-friendly video, so those repack in seconds with no quality change.",
    steps: [
      "Open MOV to MP4 Converter and drop in your MOV.",
      "Convert; it happens right in your browser.",
      "Download your MP4."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB; a minute of 4K phone video can pass that, so trim first when needed."
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Trim long phone videos with Video Trimmer before converting to stay under the cap."
    ],
    faq: [
      ["Will the quality change?", "MOVs with MP4-friendly video inside are repacked without re-encoding, so quality is untouched. The rest are re-encoded at a high quality setting."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "webm-to-gif",
    name: "WebM to GIF Converter",
    href: "/tools/webm-to-gif/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "WebM to GIF Converter turns the first 15 seconds of a WebM clip into an animated GIF in your browser, sized for chats, docs, and READMEs.",
    steps: [
      "Open WebM to GIF Converter and drop in your WebM.",
      "Convert; the first 15 seconds become the GIF.",
      "Download your GIF."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "GIFs cap at 15 seconds because they get chunky fast.",
      "For a moment later in the video, trim it to the front with Video Trimmer first."
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "A tight four-second GIF beats a wandering fifteen-second one."
    ],
    faq: [
      ["Which part of the video becomes the GIF?", "The first 15 seconds. Trim the moment to the front first when the good part starts late."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "mp4-to-mp3",
    name: "MP4 to MP3 Converter",
    href: "/tools/mp4-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MP4 to MP3 Converter pulls the audio track out of an MP4 video as a high-quality MP3, right in your browser. Handy for turning video interviews into podcast files and recordings into transcription-ready audio.",
    steps: [
      "Open MP4 to MP3 Converter and drop in your MP4.",
      "Convert; the audio is encoded right in your browser.",
      "Download your MP3."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB; WebM files work here too.",
      "The MP3 is encoded at a high-quality variable setting, around 190 kbps."
    ],
    data: "Nothing uploads anywhere. Extraction happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Trim the video first when you only need part of the audio."
    ],
    faq: [
      ["MP3 or WAV?", "MP3 for listening and sharing. WAV, on the MP4 to WAV page, keeps every bit for editing and archives."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "mp4-to-wav",
    name: "MP4 to WAV Converter",
    href: "/tools/mp4-to-wav/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MP4 to WAV Converter pulls the audio track out of an MP4 video as an uncompressed WAV, right in your browser, ready for editing suites, transcription tools, and archives.",
    steps: [
      "Open MP4 to WAV Converter and drop in your MP4.",
      "Convert; the audio is extracted right in your browser.",
      "Download your WAV."
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB; WebM files work here too.",
      "WAV runs about 10 MB per minute at CD quality, since nothing is thrown away."
    ],
    data: "Nothing uploads anywhere. Extraction happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Keep the WAV as the master and make MP3s from it for sharing."
    ],
    faq: [
      ["Why pick WAV over MP3?", "WAV is uncompressed, which editors and transcription tools prefer. MP4 to MP3 makes the smaller, friendlier file for listening."]
    ],
    updated: "December 26, 2026",
  },
  {
    key: "mkv-to-mp4",
    name: "MKV to MP4 Converter",
    href: "/tools/mkv-to-mp4/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MKV to MP4 Converter turns Matroska videos into MP4s that play on every phone, TV, and app, right in your browser. When the MKV already holds H.264 video, the repack is lossless and fast.",
    steps: [
      "Open MKV to MP4 Converter and drop in your MKV.",
      "Convert; the video is repacked or re-encoded right in your browser.",
      "Download your MP4.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "Output is capped at 720 tall, which suits posting and sharing.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Keep the MKV as the archive; the MP4 is the copy that plays everywhere.",
    ],
    faq: [
      ["Why does my MKV not play anywhere?", "MKV is a fine container that phones, TVs, and most apps still refuse. MP4 with H.264 video is the combination everything accepts."],
      ["Will the quality change?", "When the MKV already holds H.264 video and AAC audio, the converter repacks it without re-encoding, so the picture is identical. Other codecs are re-encoded at high quality."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "avi-to-mp4",
    name: "AVI to MP4 Converter",
    href: "/tools/avi-to-mp4/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "AVI to MP4 Converter turns old AVI videos into modern MP4s that play on every phone, TV, and app, right in your browser, usually at a fraction of the size.",
    steps: [
      "Open AVI to MP4 Converter and drop in your AVI.",
      "Convert; the video is re-encoded right in your browser.",
      "Download your MP4.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "Output is capped at 720 tall, which suits the standard-definition footage most AVIs hold.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Converting the family archive once means the footage plays for the next twenty years too.",
    ],
    faq: [
      ["Why does my AVI not play anywhere?", "AVI is a 1992 container holding dozens of possible codecs, and modern phones and browsers support almost none of them. MP4 with H.264 is the combination everything accepts."],
      ["Will the quality change?", "AVI sources are re-encoded at high quality. The MP4 usually lands far smaller than the AVI it came from."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "mp4-to-mov",
    name: "MP4 to MOV Converter",
    href: "/tools/mp4-to-mov/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MP4 to MOV Converter turns MP4 videos into QuickTime MOV files that Final Cut, Premiere, and Apple apps take happily, right in your browser.",
    steps: [
      "Open MP4 to MOV Converter and drop in your MP4.",
      "Convert; the video is repacked or re-encoded right in your browser.",
      "Download your MOV.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "Output is capped at 720 tall.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "When an upload form names MOV specifically, this page ends the argument in one conversion.",
    ],
    faq: [
      ["Why would I want MOV instead of MP4?", "Some editors and Apple workflows ask for MOV by name. The video inside is the same H.264; the wrapper is what changes."],
      ["Will the quality change?", "When the MP4 holds H.264 video and AAC audio, the repack into MOV is lossless and fast. Other codecs are re-encoded at high quality."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "mov-to-gif",
    name: "MOV to GIF Converter",
    href: "/tools/mov-to-gif/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MOV to GIF Converter turns the first 15 seconds of a QuickTime clip into an animated GIF for chats, docs, and posts, right in your browser.",
    steps: [
      "Open MOV to GIF Converter and drop in your MOV.",
      "Convert; the first 15 seconds become a GIF right in your browser.",
      "Download your GIF.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "GIFs are capped at the first 15 seconds, 480 wide, at 12 frames per second.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Trim the MOV to the moment first with the Video Trimmer; a tight four-second GIF beats a wandering fifteen-second one.",
    ],
    faq: [
      ["Will the GIF have sound?", "No. GIF is a silent format. The picture loops; the soundtrack stays behind in the MOV."],
      ["Why is my GIF only 15 seconds?", "GIFs get chunky fast, so Bum Bum caps them at the first 15 seconds at a tidy size."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "video-compressor",
    name: "Video Compressor",
    href: "/tools/video-compressor/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "Video Compressor shrinks big videos into smaller MP4s that fit email limits, upload caps, and chat apps, right in your browser. It re-encodes at a leaner quality setting and caps height at 720.",
    steps: [
      "Open Video Compressor and drop in your video.",
      "Convert; the video is re-encoded smaller right in your browser.",
      "Download your compressed MP4.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB; MP4, WebM, MOV, MKV, and AVI all work.",
      "Most recordings land at a third to a half of their original size.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Keep the original as your master copy; send the compressed one.",
    ],
    faq: [
      ["How much smaller will my video get?", "Most screen recordings and phone videos land at a third to a half of their original size."],
      ["Will the quality change?", "A little, by design: compression trades a modest amount of sharpness for a much smaller file. Text in screen recordings stays readable at these settings."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "mov-to-mp3",
    name: "MOV to MP3 Converter",
    href: "/tools/mov-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MOV to MP3 Converter pulls the audio track out of a QuickTime video as a high-quality MP3, right in your browser, for podcasts, voice notes, and edits.",
    steps: [
      "Open MOV to MP3 Converter and drop in your MOV.",
      "Convert; the audio is extracted right in your browser.",
      "Download your MP3.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "The picture is discarded; only the sound is kept.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "A video interview becomes a podcast file; a recorded meeting becomes something a transcription tool can chew on.",
    ],
    faq: [
      ["What quality is the MP3?", "It is encoded with the lame encoder at its high-quality variable setting (around 190 kbps), which is transparent for speech and kind to music. The source audio quality is the ceiling."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "webm-to-mp3",
    name: "WebM to MP3 Converter",
    href: "/tools/webm-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "WebM to MP3 Converter pulls the audio out of a WebM video or browser recording as a high-quality MP3, right in your browser.",
    steps: [
      "Open WebM to MP3 Converter and drop in your WebM.",
      "Convert; the audio is extracted right in your browser.",
      "Download your MP3.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "The picture is discarded; only the sound is kept.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Screen recordings give up their narration here; keep the MP3 and delete the heavy video.",
    ],
    faq: [
      ["What quality is the MP3?", "It is encoded with the lame encoder at its high-quality variable setting (around 190 kbps), which is transparent for speech and kind to music. The source audio quality is the ceiling."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "mov-to-wav",
    name: "MOV to WAV Converter",
    href: "/tools/mov-to-wav/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MOV to WAV Converter pulls the audio track out of a QuickTime video as an uncompressed WAV, right in your browser, ready for editing and archives.",
    steps: [
      "Open MOV to WAV Converter and drop in your MOV.",
      "Convert; the audio is extracted right in your browser.",
      "Download your WAV.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "WAV runs about 10 MB per minute at CD quality, since nothing is thrown away.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Keep the WAV as the master and make MP3s from it for sharing.",
    ],
    faq: [
      ["Why pick WAV over MP3?", "WAV is uncompressed, which editors, transcription tools, and archives prefer. The trade is size, roughly ten times an MP3 per minute."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "webm-to-wav",
    name: "WebM to WAV Converter",
    href: "/tools/webm-to-wav/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "WebM to WAV Converter pulls the audio out of a WebM video or browser recording as an uncompressed WAV, right in your browser.",
    steps: [
      "Open WebM to WAV Converter and drop in your WebM.",
      "Convert; the audio is extracted right in your browser.",
      "Download your WAV.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Videos up to 100 MB.",
      "WAV runs about 10 MB per minute at CD quality, since nothing is thrown away.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Keep the WAV as the master and make MP3s from it for sharing.",
    ],
    faq: [
      ["Why pick WAV over MP3?", "WAV is uncompressed, which editors, transcription tools, and archives prefer. The trade is size, roughly ten times an MP3 per minute."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "mp3-to-wav",
    name: "MP3 to WAV Converter",
    href: "/tools/mp3-to-wav/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MP3 to WAV Converter decodes an MP3 into an uncompressed WAV that editors, DAWs, and transcription tools accept happily, right in your browser.",
    steps: [
      "Open MP3 to WAV Converter and drop in your MP3.",
      "Convert; the audio is converted right in your browser.",
      "Download your WAV.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "The WAV is a faithful copy of what the MP3 plays; converting cannot add back detail the MP3 threw away.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Convert once, edit the WAV, and export MP3s from it for sharing.",
    ],
    faq: [
      ["Why pick WAV over MP3?", "WAV is uncompressed, which editors, transcription tools, and archives prefer. The trade is size, roughly ten times an MP3 per minute."],
      ["How big will the WAV be?", "About 10 MB per minute at CD quality. A long recording makes a heavy WAV, which is expected: nothing is thrown away."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "wav-to-mp3",
    name: "WAV to MP3 Converter",
    href: "/tools/wav-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "WAV to MP3 Converter turns big uncompressed recordings into small, high-quality MP3s that play anywhere and send easily, right in your browser.",
    steps: [
      "Open WAV to MP3 Converter and drop in your WAV.",
      "Convert; the audio is converted right in your browser.",
      "Download your MP3.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "A three-minute WAV usually comes out around a tenth of its size.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Voice memos and field recordings pile up as WAVs; the MP3 is the version you can actually send.",
    ],
    faq: [
      ["What quality is the MP3?", "It is encoded with the lame encoder at its high-quality variable setting (around 190 kbps), which is transparent for speech and kind to music. The source audio quality is the ceiling."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "m4a-to-mp3",
    name: "M4A to MP3 Converter",
    href: "/tools/m4a-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "M4A to MP3 Converter turns iPhone voice memos and iTunes files into MP3s that play on every device and app, right in your browser.",
    steps: [
      "Open M4A to MP3 Converter and drop in your M4A.",
      "Convert; the audio is converted right in your browser.",
      "Download your MP3.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "Voice memos, recorder apps, and iTunes purchases all save as M4A.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "A voice memo is usually headed for someone else; MP3 is the format all of them accept.",
    ],
    faq: [
      ["What quality is the MP3?", "It is encoded with the lame encoder at its high-quality variable setting (around 190 kbps), which is transparent for speech and kind to music. The source audio quality is the ceiling."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "m4a-to-wav",
    name: "M4A to WAV Converter",
    href: "/tools/m4a-to-wav/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "M4A to WAV Converter decodes voice memos and iTunes files into uncompressed WAVs for editing, right in your browser.",
    steps: [
      "Open M4A to WAV Converter and drop in your M4A.",
      "Convert; the audio is converted right in your browser.",
      "Download your WAV.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "The WAV is a faithful copy of what the M4A plays; converting cannot add back detail the M4A threw away.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Convert the memo once, edit the WAV, and export MP3s from it for sharing.",
    ],
    faq: [
      ["Why pick WAV over MP3?", "WAV is uncompressed, which editors, transcription tools, and archives prefer. The trade is size, roughly ten times an MP3 per minute."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "mp3-to-m4a",
    name: "MP3 to M4A Converter",
    href: "/tools/mp3-to-m4a/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MP3 to M4A Converter re-encodes MP3 audio as AAC in an M4A file, the native format of Apple devices and apps, right in your browser.",
    steps: [
      "Open MP3 to M4A Converter and drop in your MP3.",
      "Convert; the audio is converted right in your browser.",
      "Download your M4A.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "The M4A is encoded as AAC at 192 kbps, the recipe Apple uses for purchased music.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Upload forms and Apple workflows that name M4A specifically are the usual reason for this trip.",
    ],
    faq: [
      ["What quality is the M4A?", "AAC at 192 kbps. Speech and music both come through clean, and the source file quality is the ceiling."],
      ["Why pick M4A over MP3?", "M4A (AAC) sounds a touch better than MP3 at the same size and is native to Apple devices. MP3 still wins on raw compatibility with older players."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "ogg-to-mp3",
    name: "OGG to MP3 Converter",
    href: "/tools/ogg-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "OGG to MP3 Converter turns game audio, app sounds, and Vorbis files into MP3s that play on every device, right in your browser.",
    steps: [
      "Open OGG to MP3 Converter and drop in your OGG.",
      "Convert; the audio is converted right in your browser.",
      "Download your MP3.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "OGG Vorbis is the sound format of games and open-source tools; most phones and cars still refuse it.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "A game soundtrack or sound effect library is worth hearing somewhere OGG does not play; MP3 is the universal key.",
    ],
    faq: [
      ["What quality is the MP3?", "It is encoded with the lame encoder at its high-quality variable setting (around 190 kbps), which is transparent for speech and kind to music. The source audio quality is the ceiling."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "mp3-to-ogg",
    name: "MP3 to OGG Converter",
    href: "/tools/mp3-to-ogg/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "MP3 to OGG Converter re-encodes MP3 audio as OGG Vorbis, the open format games, apps, and the web prefer, right in your browser.",
    steps: [
      "Open MP3 to OGG Converter and drop in your MP3.",
      "Convert; the audio is converted right in your browser.",
      "Download your OGG.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "The OGG is encoded with Vorbis at quality 5, around 160 kbps.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Game engines and open-source players that ask for OGG by name take the result without complaint.",
    ],
    faq: [
      ["What quality is the OGG?", "Vorbis quality 5, around 160 kbps, which is transparent for speech and kind to music."],
      ["Why pick OGG over MP3?", "OGG Vorbis is an open format with no licensing baggage, and it sounds a touch better than MP3 at the same size."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "flac-to-mp3",
    name: "FLAC to MP3 Converter",
    href: "/tools/flac-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "FLAC to MP3 Converter turns a lossless library into high-quality MP3s for phones, cars, and sharing, right in your browser. The FLAC stays untouched as the master.",
    steps: [
      "Open FLAC to MP3 Converter and drop in your FLAC.",
      "Convert; the audio is converted right in your browser.",
      "Download your MP3.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "The FLAC is never modified; the MP3 is a listening copy.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "FLAC is the format of record for a music library; MP3 is the format of travel.",
    ],
    faq: [
      ["What quality is the MP3?", "It is encoded with the lame encoder at its high-quality variable setting (around 190 kbps), which is transparent for speech and kind to music. The source audio quality is the ceiling."],
      ["Will the MP3 sound worse than the FLAC?", "A little, on paper. At this quality setting the difference is beyond what most ears and speakers can catch."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "aac-to-mp3",
    name: "AAC to MP3 Converter",
    href: "/tools/aac-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "AAC to MP3 Converter turns raw AAC files from streams, broadcasts, and recorder exports into MP3s that play on every device, right in your browser.",
    steps: [
      "Open AAC to MP3 Converter and drop in your AAC.",
      "Convert; the audio is converted right in your browser.",
      "Download your MP3.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "Raw AAC turns up in streams and broadcasts, and plenty of players still refuse it.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Converting the file once ends the compatibility conversation with older players and car stereos.",
    ],
    faq: [
      ["What quality is the MP3?", "It is encoded with the lame encoder at its high-quality variable setting (around 190 kbps), which is transparent for speech and kind to music. The source audio quality is the ceiling."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "opus-to-mp3",
    name: "Opus to MP3 Converter",
    href: "/tools/opus-to-mp3/",
    icon: "/bum/icons/video-converter.png",
    summary:
      "Opus to MP3 Converter turns WhatsApp voice notes and Discord recordings into MP3s that play on every device, right in your browser.",
    steps: [
      "Open Opus to MP3 Converter and drop in your Opus.",
      "Convert; the audio is converted right in your browser.",
      "Download your MP3.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Audio files up to 100 MB.",
      "Chat apps record in Opus: WhatsApp voice notes, Discord and Telegram audio, web recorders.",
    ],
    data: "Nothing uploads anywhere. Conversion happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "As an MP3, a voice note plays in every editor and transcription tool, and archives beside the rest of your audio.",
    ],
    faq: [
      ["What quality is the MP3?", "It is encoded with the lame encoder at its high-quality variable setting (around 190 kbps), which is transparent for speech and kind to music. The source audio quality is the ceiling."],
      ["Where do Opus files come from?", "Chat apps record in Opus. It is a brilliant format for voice and a frustrating one to share, since many players refuse it."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "png-to-ico",
    name: "PNG to ICO Converter",
    href: "/tools/png-to-ico/",
    icon: "/bum/icons/image-converter.png",
    summary:
      "PNG to ICO Converter packs a PNG into a proper ICO file with every standard icon size inside (16 to 256 pixels), ready for Windows shortcuts and website favicons, right in your browser.",
    steps: [
      "Open PNG to ICO Converter and drop in your PNG.",
      "Convert; the icon is drawn at every standard size and packed into one ICO.",
      "Download your ICO.",
    ],
    goodToKnow: [
      "Free with no limits, as a guest or signed in.",
      "Non-square pictures are centered on a transparent square; nothing is cropped or stretched.",
      "Transparency survives at every size.",
    ],
    data: "Nothing uploads anywhere. Everything happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Start from the biggest, cleanest version of the artwork you have; simple shapes read best at 16 pixels.",
    ],
    faq: [
      ["What is an ICO file?", "ICO is the Windows icon format: the little pictures on shortcuts, apps, and browser tabs (favicons). One ICO holds the same icon at several sizes, and Windows picks the size it needs."],
      ["Which sizes go inside?", "Every standard size your picture can fill: 16, 24, 32, 48, 64, 128, and 256 pixels."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "rotate-pdf",
    name: "Rotate PDF",
    href: "/tools/rotate-pdf/",
    icon: "/bum/icons/pdf-merger.png",
    summary:
      "Rotate PDF turns pages the right way up in your browser: every page, or just the sideways ones, by 90, 180, or 270 degrees. The rotation is written into the file, so it stays fixed in every reader.",
    steps: [
      "Open Rotate PDF and drop in your PDF. Bum Bum reads its page count.",
      "Pick a direction and choose every page or a page range.",
      "Rotate the PDF.",
      "Download the fixed PDF.",
    ],
    goodToKnow: [
      "Rotate PDF is free.",
      "Everything runs in your browser. Your PDF is never uploaded or sent anywhere.",
      "Rotation changes a page setting only. Text, images, and layout are untouched.",
    ],
    data: "Nothing uploads anywhere. Everything happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "One sideways page in a clean set? Name it by number and leave the rest alone.",
    ],
    faq: [
      ["Is the rotation permanent?", "Yes. The new file carries the rotation in its page settings, so the pages open the right way up in every reader and stay that way when printed."],
      ["Can it open a password-protected PDF?", "No. A locked PDF has to be unlocked by its owner first; rotate the unprotected copy."],
    ],
    updated: "December 30, 2026",
  },
  {
    key: "pdf-to-text",
    name: "PDF to Text",
    href: "/tools/pdf-to-text/",
    icon: "/bum/icons/pdf-merger.png",
    summary:
      "PDF to Text pulls the words out of a PDF into plain text in your browser, page by page, ready to copy, search, or download as a .txt file.",
    steps: [
      "Open PDF to Text and drop in your PDF.",
      "Bum Bum reads every page and lines the words up.",
      "Copy the text, or download it as a .txt file.",
    ],
    goodToKnow: [
      "PDF to Text is free.",
      "Everything runs in your browser. Your PDF is never uploaded or sent anywhere, which matters for contracts and statements.",
      "Plain text keeps the words, the order, and the line breaks; fonts, columns, and table grids flatten into reading order.",
    ],
    data: "Nothing uploads anywhere. Everything happens on your device, and Bum Bum keeps no copy of your files.",
    tips: [
      "Feeding a document to an AI tool or a spreadsheet? Plain text is the format all of them accept.",
    ],
    faq: [
      ["Why did my scanned PDF come out empty?", "A scan is a photograph of a page and carries no text layer to extract. Scanned PDFs need OCR first; this tool extracts text that is already in the file."],
      ["Can it open a password-protected PDF?", "No. A locked PDF has to be unlocked by its owner first; extract from the unprotected copy."],
    ],
    updated: "December 30, 2026",
  },
];
