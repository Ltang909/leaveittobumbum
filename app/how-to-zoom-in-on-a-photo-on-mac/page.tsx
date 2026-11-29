import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/how-to-zoom-in-on-a-photo-on-mac/" },
  openGraph: { url: "/how-to-zoom-in-on-a-photo-on-mac/" },
  title: "How to zoom in on a photo on a Mac (like you could on a PC) | Leave It to Bum Bum",
  description: "On Windows you point at a detail and scroll to zoom into it. Mac Preview zooms to the middle instead. Here is how to get the point-and-scroll zoom back, in your browser.",
};

export default function ZoomOnMacGuide() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Guide</p>
        <h1>How to zoom in on a photo on a Mac (like you could on a PC)</h1>
        <p className="lede">On a PC, previewing a photo feels simple. You put your cursor on the part you want to see, scroll, and that part gets bigger. On a Mac, Preview zooms toward the middle of the photo, the corner you cared about slides off, and you end up dragging around looking for it. Here is how to get the PC way back.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="Zoom In On Photo"
            href="/tools/zoom-in-on-photo/"
            heading="Just want to zoom in on a photo?"
            blurb="Zoom In On Photo opens one photo in your browser. Scroll to zoom in right where your cursor sits, drag to look around, and go full screen when you want the whole monitor. Free, with no limits."
            cta="Open Zoom In On Photo"
          />

          <h2>What to do</h2>

          <h3>Know what Preview and Photos actually do</h3>
          <ul>
          <li><strong>Preview zooms to the centre.</strong> Command-plus makes the photo bigger, and pinch gestures do the same in the Photos app. The middle of the photo grows. The label in the corner, the serial number at the edge, the total at the bottom of the receipt: those are rarely in the middle.</li>
          <li><strong>Then you drag and hunt.</strong> Once you are zoomed in, you scroll around the photo looking for the spot you wanted. On a big photo, that hunt takes longer than the zoom did.</li>
          <li><strong>Windows preview zooms to your cursor.</strong> The spot under your mouse stays under your mouse and grows. That one difference is why previewing photos feels faster on a PC, and it is the behaviour worth copying.</li>
          </ul>

          <h3>Zoom the PC way, in your browser</h3>
          <ul>
          <li><strong>Copy the photo first.</strong> In Finder, select the photo and press Command+C. Or open it anywhere and copy the image itself.</li>
          <li><strong>Open Zoom In On Photo and press Command+V.</strong> The photo lands in the viewer. Dropping the file onto the page works too.</li>
          <li><strong>Point at the detail and scroll.</strong> Put your cursor on the words, the stitching, the fine print, whatever you came to check. Scroll up and that exact spot fills the screen.</li>
          <li><strong>Drag to look around.</strong> Click and drag to move across the photo while you are zoomed in. Double-click jumps back to the full photo, and double-clicking again goes to full size.</li>
          <li><strong>Go full screen for the close work.</strong> The Full screen button gives the photo your whole monitor. Scroll zoom and dragging work the same in there, and Esc brings you back.</li>
          </ul>

          <h3>Keep the close-up when you find it</h3>
          <p>Half the time, the zoomed-in detail is the thing you actually need to send someone: the model number, the damage in the corner, the signature line. Copy view puts the part of the photo on screen onto your clipboard as a picture, at the photo's full resolution. Download view saves the same thing as a file. Paste it into the email or the listing and the other person sees the detail straight away, no squinting at a full photo and no cropping session.</p>

          <h3>Your photo stays on your Mac</h3>
          <p>The viewer runs in your browser, on your machine. Pasting a photo in does not upload it anywhere. Check the photo, close the tab, and nothing about it sits on a server.</p>

          <h2>Cost</h2>
          <ul>
          <li>Preview and Photos: built into your Mac, free.</li>
          <li>Zoom In On Photo: free, with no limits.</li>
          </ul>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
