import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/how-to-crop-an-image-online/" },
  openGraph: { url: "/how-to-crop-an-image-online/" },
  title: "How to crop an image online (without uploading it) | Leave It to Bum Bum",
  description: "Crop an image right in your browser: drag a box around the good part, use aspect presets for profile pics and posts, download the result. Free, and your image never leaves your device.",
};

export default function CropGuide() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Guide</p>
        <h1>How to crop an image online (without uploading it)</h1>
        <p className="lede">Open the image in a browser cropper, drag a box around the part you want, and download the cropped result. The whole job happens on your device, so the photo is never uploaded anywhere. It is the fastest way to turn a wide photo into a square profile pic or a clean product shot.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="Image Cropper"
            href="/tools/image-cropper/"
            heading="Just want to crop the image?"
            blurb="Image Cropper cuts an image down to the part you actually want, with aspect presets for profile pics and posts. It runs right in your browser. Free, with no limits."
            cta="Open Image Cropper"
          />

          <h2>What to do</h2>
          <ol>
            <li><strong>Pick the image.</strong> PNG, JPG, WebP, and the other everyday formats your browser can open all work.</li>
            <li><strong>Drag the crop box</strong> around what matters. If the crop is headed for a profile pic or a post, pick the aspect preset first and then adjust, so the shape is right before you fuss over position.</li>
            <li><strong>Set an exact area if you need one.</strong> You are not stuck eyeballing it.</li>
            <li><strong>Crop and download.</strong> The result saves straight to your device.</li>
          </ol>

          <h2>Small things that save a redo</h2>
          <p>Leave a little breathing room around faces. Platforms crop previews their own way, and foreheads pay the price when the original crop is tight.</p>
          <p>Cropping cannot add detail back. A small crop taken from a small photo will look soft when it is shown big. When the cropped piece is the deliverable, start from the largest original you have.</p>
          <p>Handy pairing: cropping a poster photo square-on before sending it to Poster to Calendar makes that read noticeably more reliable.</p>

          <h2>Common questions</h2>
          <h3>Does my image upload anywhere?</h3>
          <p>No. Cropping is fully in your browser, and your files never leave your device.</p>
          <h3>Which formats work?</h3>
          <p>The everyday image formats your browser can open: PNG, JPG, WebP, and friends.</p>

          <h2>Cost</h2>
          <ul>
            <li>Image Cropper: free, with no limits.</li>
          </ul>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
