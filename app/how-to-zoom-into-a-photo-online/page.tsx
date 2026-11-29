import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/how-to-zoom-into-a-photo-online/" },
  openGraph: { url: "/how-to-zoom-into-a-photo-online/" },
  title: "How to zoom into a photo online (no app to install) | Leave It to Bum Bum",
  description: "Zoom into a photo right in your browser: paste it in, put your cursor on the detail, and scroll. Works on any computer, and your photo never leaves your device.",
};

export default function ZoomOnlineGuide() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Guide</p>
        <h1>How to zoom into a photo online (no app to install)</h1>
        <p className="lede">Sometimes the whole job is one small detail: the expiry date on a label, the name on a badge in a group photo, the tiny crack in a product shot. You do not need photo software for that. You need to point at the detail and make it bigger, which a browser tab can do in about ten seconds.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="Zoom In On Photo"
            href="/tools/zoom-in-on-photo/"
            heading="Just want to zoom into a photo?"
            blurb="Zoom In On Photo opens one photo in your browser. Scroll to zoom in right where your cursor sits, drag to look around, and go full screen when you want the whole monitor. Free, with no limits."
            cta="Open Zoom In On Photo"
          />

          <h2>What to do</h2>

          <h3>Get the photo into the viewer</h3>
          <ul>
          <li><strong>Paste it.</strong> Copy the photo from wherever it lives, a folder, an email, another web page, then press Ctrl+V or Command+V on the viewer page. This is the fastest route and the one most people end up using every time.</li>
          <li><strong>Or drop the file.</strong> Drag the photo file onto the page and let go.</li>
          <li><strong>Or pick it.</strong> The Choose a photo button opens the usual file picker, for anyone who likes doing it the button way.</li>
          </ul>

          <h3>Zoom in on the exact spot</h3>
          <ul>
          <li><strong>Point first, then scroll.</strong> Move your cursor onto the detail before you touch the scroll wheel. The zoom centres on your cursor, so the words or the flaw you pointed at stay in front of you as they grow.</li>
          <li><strong>Drag to move around.</strong> Click and drag to cross the photo while zoomed in. On a touch screen, drag with one finger and pinch to zoom.</li>
          <li><strong>Double-click to reset.</strong> One double-click takes you back to the whole photo. Double-click again and you are at full size, one screen pixel per photo pixel, which is where blurry photos confess.</li>
          <li><strong>Use full screen for big photos.</strong> The Full screen button hands the photo your entire monitor. On a large screen that extra room is the difference between guessing at a detail and reading it.</li>
          </ul>

          <h3>Save the part you zoomed into</h3>
          <p>When the detail is the deliverable, Copy view puts what is on screen onto your clipboard as a picture at the photo's full resolution, and Download view saves it as a file. Send that close-up instead of the whole photo. The person receiving it sees the serial number, the ingredient list, or the stitching right away, and you skip the separate crop-and-export round in a photo editor.</p>

          <h3>A quick word on blurry zooms</h3>
          <p>Zooming shows you the pixels the photo already has, bigger. It cannot invent detail that the camera never captured. If a zoomed photo turns soft, the honest fixes are a sharper original, a closer photo of the same thing, or a rescan at a higher setting. What a good viewer does is show you that softness quickly, at the exact spot you care about, before the photo goes out to a customer or a listing.</p>

          <h2>Cost</h2>
          <ul>
          <li>Zoom In On Photo: free, with no limits. Your photo stays on your device the whole time.</li>
          </ul>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
