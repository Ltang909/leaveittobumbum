import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/how-to-count-calories-from-a-photo/" },
  openGraph: { url: "/how-to-count-calories-from-a-photo/" },
  title: "How to count calories from a photo of your meal | Leave It to Bum Bum",
  description: "Snap a photo of your plate and get estimated calories, protein, carbs, and fat as an honest range. Free, no database searching, no weighing, no barcode scanning.",
};

export default function MealGuide() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Guide</p>
        <h1>How to count calories from a photo of your meal</h1>
        <p className="lede">Take a photo of your plate and let the tool identify the items and estimate the calories, protein, carbs, and fat for each one. You skip the database searching, barcode scanning, and weighing. The estimate comes as a low-to-high range, because a photo cannot tell you exactly how much oil the pan held.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="Meal Scanner"
            href="/tools/meal-scanner/"
            heading="Just want the numbers?"
            blurb="Meal Scanner estimates the calories, protein, carbs, and fat in a meal from one photo, with an honest range instead of a fake-exact number. Free, with no limits."
            cta="Open Meal Scanner"
          />

          <h2>What to do</h2>
          <ol>
            <li><strong>Snap or upload a photo of your plate.</strong> Include something for scale, like cutlery or your hand at the edge of the frame. Portion guesses get better fast.</li>
            <li><strong>Check the items it found.</strong> Each one gets its own estimate with a low-to-high range.</li>
            <li><strong>Adjust what it misread.</strong> Portion sizes and items are editable. Sauce-heavy plate? Note the sauce, because hidden calories mostly live there.</li>
            <li><strong>Watch the day total.</strong> It keeps running on the page as you add meals, stored in your browser only.</li>
          </ol>

          <h2>How accurate is a photo estimate, honestly?</h2>
          <p>Vision estimates of portions typically run 20 to 40 percent off in either direction. That spread is exactly why the answer is a range. For staying aware of roughly what you ate, that is plenty. For a medical plan or a strict training target, weigh the food and use a database, because no photo tool can see the butter under the rice.</p>
          <p>Your photo is read and discarded, never stored. The day total lives in your browser, not in an account. No meal photo handy? The sample meal on the page shows the full result, every number editable, so you can see the whole flow first.</p>

          <h2>Common questions</h2>
          <h3>Do I need an account?</h3>
          <p>No. Photo reads are free and the day total stays in your browser.</p>
          <h3>What if it identifies an item wrong?</h3>
          <p>Edit the item and its portion after the read. The totals update with your corrections.</p>

          <h2>Cost</h2>
          <ul>
            <li>Meal Scanner: free, with no limits.</li>
          </ul>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
