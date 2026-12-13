import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/how-to-add-a-poster-to-your-calendar/" },
  openGraph: { url: "/how-to-add-a-poster-to-your-calendar/" },
  title: "How to add an event poster to your calendar from a photo | Leave It to Bum Bum",
  description: "Snap a photo of an event poster or flyer and get a ready-to-save calendar event with the title, date, time, and place filled in. Free, and screenshots work too.",
};

export default function PosterGuide() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Guide</p>
        <h1>How to add an event poster to your calendar from a photo</h1>
        <p className="lede">Take a photo of the poster, and a reader pulls out the title, date, time, and place and builds the calendar event for you. Check the details, fix anything it misread, and save it with one tap. Screenshots of digital posters work just as well as photos of paper ones.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="Poster to Calendar"
            href="/tools/poster-to-calendar/"
            heading="Just want the event saved?"
            blurb="Poster to Calendar turns a photo of an event poster, flyer, or screenshot into a ready-to-save calendar event. Free, with no limits."
            cta="Open Poster to Calendar"
          />

          <h2>What to do</h2>
          <ol>
            <li><strong>Snap or upload the poster.</strong> Square-on reads far more reliably than a crooked angle. Straighten a tilted photo first, or just retake it head-on.</li>
            <li><strong>Let it build the event.</strong> If the poster lists a lineup, one read covers however many events it holds, up to six. Relative dates get resolved for you, so a poster that says Friday means the coming Friday.</li>
            <li><strong>Check every detail.</strong> Eyeball the year on New Year&apos;s-adjacent posters. Humans get that wrong too.</li>
            <li><strong>Save it.</strong> Download a calendar file, or add it straight to Google Calendar.</li>
          </ol>

          <h2>What it will not do</h2>
          <p>If a photo holds no event at all, a pet, a selfie, a menu, it says so instead of guessing. It only reads posters and flyers. Your photo is sent to the reader, read, and discarded. It is never stored.</p>
          <p>No poster handy? The sample poster on the page drops three editable events in for free, so you can see the whole flow before trusting it with a real one.</p>

          <h2>Common questions</h2>
          <h3>What if the poster lists more than one event?</h3>
          <p>You get an event for each one it finds, up to six, all editable before you save.</p>
          <h3>Does it work on screenshots?</h3>
          <p>Yes. A screenshot of a digital poster reads the same way a photo of a paper one does.</p>

          <h2>Cost</h2>
          <ul>
            <li>Poster to Calendar: free, with no limits.</li>
          </ul>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
