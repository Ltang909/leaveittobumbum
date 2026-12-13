import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/how-to-draw-online/" },
  openGraph: { url: "/how-to-draw-online/" },
  title: "How to draw online for free (signatures, diagrams, doodles) | Leave It to Bum Bum",
  description: "Draw right in your browser with a finger, stylus, or mouse, then download your sketch as a PNG or SVG. Free, no account, and nothing leaves your browser while you draw.",
};

export default function DrawGuide() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Guide</p>
        <h1>How to draw online for free (signatures, diagrams, doodles)</h1>
        <p className="lede">Open an online sketchpad in your browser and start drawing with a finger, stylus, or mouse. When it looks right, download it as a PNG or SVG, or copy it straight into the document or message you were working on. No app to install and no account to make.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="Online Sketchpad"
            href="/tools/doodle/"
            heading="Just want a blank page?"
            blurb="Online Sketchpad is a pocket sketchpad for signatures, diagrams, and masterpieces. Draw in your browser, export as PNG or SVG. Free, with no limits."
            cta="Open Online Sketchpad"
          />

          <h2>What to do</h2>
          <ol>
            <li><strong>Start drawing.</strong> Finger on a touch screen, stylus if you have one, mouse if you do not. All three work.</li>
            <li><strong>Pick your pen, colors, and canvas size</strong> as you go. A rough diagram for a customer does not need the same setup as a signature.</li>
            <li><strong>Save, copy, or download.</strong> PNG for dropping into documents and messages, SVG when the lines need to stay crisp at any size, like anything printed.</li>
          </ol>

          <h2>Drawing a signature that exports cleanly</h2>
          <p>Draw big, then shrink. A signature drawn large across the canvas exports far cleaner than a small careful one squeezed into a corner. Download it, then place it in the document at the size it needs to be.</p>
          <p>One honest limit: this is a sketchpad, not a full illustration program. Layers, brushes with pressure curves, and print colour work belong in proper drawing software. For a quick diagram, a markup, a signature, or a doodle worth sending, a browser tab is plenty.</p>

          <h2>Common questions</h2>
          <h3>Does my drawing leave my browser?</h3>
          <p>Not while you draw. It only goes anywhere when you save, copy, or download it, and then only where you send it.</p>
          <h3>Can I use a stylus?</h3>
          <p>Yes. Anything your device can draw with works, finger included.</p>

          <h2>Cost</h2>
          <ul>
            <li>Online Sketchpad: free, with no limits. Saving and copying a doodle cost nothing.</li>
          </ul>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
