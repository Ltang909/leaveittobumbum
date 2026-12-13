import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/how-to-make-a-qr-code-for-free/" },
  openGraph: { url: "/how-to-make-a-qr-code-for-free/" },
  title: "How to make a QR code for free (that does not expire) | Leave It to Bum Bum",
  description: "Make a QR code for your link right in your browser: paste the link, pick colors and dot style, export it ready to print. Free, and the code does not expire.",
};

export default function QrCodeGuide() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Guide</p>
        <h1>How to make a QR code for free (that does not expire)</h1>
        <p className="lede">Paste your link into a QR code generator, style it, and download the finished code. That takes about a minute, and a code made this way keeps working as long as the link behind it does. No trial clock, no surprise paywall when the poster is already printed.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="QR Code Generator"
            href="/tools/purr-code/"
            heading="Just want the QR code?"
            blurb="QR Code Generator turns your link into a branded code with soft dots, pretty colors, and a cat in the middle. Preview as much as you like, export when it looks right. Free, with no limits."
            cta="Open QR Code Generator"
          />

          <h2>What to do</h2>
          <ol>
            <li><strong>Paste your link.</strong> Your menu, your booking page, your review page, wherever the scan should land.</li>
            <li><strong>Dress it up.</strong> Pick colors and a dot style. Keep strong contrast between the dots and the background, because pretty colors that sit too close together make a code that looks great and scans never.</li>
            <li><strong>Export it.</strong> Download the finished code and drop it into your poster, menu, or business card.</li>
            <li><strong>Turn on tracking if you want scan counts.</strong> Tracking is optional. With it on, you can see how many times the code gets scanned, so a poster can prove it is pulling its weight.</li>
          </ol>

          <h2>Before you print a stack of them</h2>
          <p>Test the printed size, not the screen size. Print one, stick it where it will live, and scan it from a customer&apos;s distance with an ordinary phone. Glossy paper, dim lighting, and a code shrunk to postage-stamp size are the usual reasons a scan fails in the wild.</p>
          <p>One more honest limit: the code encodes your link and nothing else. If the link changes later, the printed code still points at the old address. Point the code at a page you control, like your own site, and you can change where that page sends people without reprinting anything.</p>

          <h2>Common questions</h2>
          <h3>Do QR codes expire?</h3>
          <p>These ones do not. The code points at your link for as long as the link lives. Some other generators route scans through their own short links and switch them off when a trial ends, which is the trap to watch for.</p>
          <h3>Can I see how many times my code was scanned?</h3>
          <p>Yes, if you turn tracking on when you make the code. The scan count then shows in your account.</p>

          <h2>Cost</h2>
          <ul>
            <li>QR Code Generator: free, with no limits. Previewing and exporting a code cost nothing.</li>
          </ul>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
