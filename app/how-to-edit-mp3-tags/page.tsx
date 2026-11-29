import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/how-to-edit-mp3-tags/" },
  openGraph: { url: "/how-to-edit-mp3-tags/" },
  title: "How to edit MP3 tags and add album art (no software to install) | Leave It to Bum Bum",
  description: "MP3 tags decide what your music player shows: title, artist, album, and cover. Here is how to fix them in your browser, plus which fields are worth filling and which cover size to use.",
};

export default function EditMp3TagsGuide() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Guide</p>
        <h1>How to edit MP3 tags and add album art (no software to install)</h1>
        <p className="lede">Every MP3 carries a little label inside the file: song title, artist, album, cover picture, and more. Players read that label, not your filename. When the label is empty or wrong, your song shows up as an unknown track with a blank cover, everywhere it goes. Fixing the label takes about a minute per song.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="MP3 Tag Editor"
            href="/tools/mp3-tag-editor/"
            heading="Just want to edit an MP3's tags?"
            blurb="MP3 Tag Editor reads the tags already in your file, lets you fix every field and the cover, and downloads the retagged MP3. Free, with no limits, and your audio never leaves your device."
            cta="Open MP3 Tag Editor"
          />

          <h2>What to do</h2>

          <h3>Open the MP3 and see what is already tagged</h3>
          <ul>
          <li><strong>Drop the file in.</strong> Whatever tags the MP3 already has fill the form: title, artist, album, genre, year, track number, BPM, comment, lyrics, and the current cover.</li>
          <li><strong>Check for the usual gaps.</strong> Files from AI song generators, voice recorders, and old rips often arrive with no tags at all, or a title that is just the filename. That blank label is what you are here to fix.</li>
          <li><strong>Play a few seconds.</strong> The built-in player confirms you are tagging the take you meant to tag, which matters when three versions of the same song sit in one folder.</li>
          </ul>

          <h3>Fill the fields in the order people see them</h3>
          <ul>
          <li><strong>Song name and artist first.</strong> These two lines are what every player, car stereo, and upload form shows. Get the spelling exactly how you want it printed, because it will be printed a lot.</li>
          <li><strong>Album name and track number keep a set together.</strong> Songs from the same release, tagged with the same album name and their running order, stay grouped and in sequence in any library.</li>
          <li><strong>Year, genre, and BPM help sorting.</strong> Libraries and DJ software group on these. One honest genre beats three clever ones.</li>
          <li><strong>Comment and lyrics ride inside the file.</strong> Lyrics help when a song gets uploaded or pitched. A short comment can carry a version note or a credit line that would otherwise live in a separate document and get lost.</li>
          </ul>

          <h3>Add the album cover</h3>
          <ul>
          <li><strong>Use a square JPG or PNG.</strong> Players crop covers to a square anyway, so art that starts square shows up the way you designed it.</li>
          <li><strong>Go bigger than you think you need.</strong> Art at 1000 pixels or more stays sharp on a TV or a desktop player. A tiny cover looks fine on a phone and rough everywhere larger.</li>
          <li><strong>The cover is embedded, not linked.</strong> It travels inside the MP3 itself, so the picture shows up wherever the file lands, with no separate image file to keep track of.</li>
          </ul>

          <h3>Download, and know what changed</h3>
          <p>Downloading writes a fresh copy of the MP3 with your tags in place. The audio is copied through exactly as it was, so the sound and quality do not change at all. If the artist and title fields are filled, the new file is named after them, Artist - Title.mp3, which keeps a folder of finished songs tidy on its own. Your original file stays where it was, untouched, until you decide to replace it.</p>

          <h2>Cost</h2>
          <ul>
          <li>MP3 Tag Editor: free, with no limits.</li>
          </ul>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
