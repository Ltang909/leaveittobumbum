import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import { WebsiteQuoteForm } from "./quote-form";

export const metadata: Metadata = {
  alternates: { canonical: "/website/" },
  openGraph: { url: "/website/" },
  title: "We Build Websites for Small Businesses | Leave It to Bum Bum",
  description:
    "Tell us what your business does and we build a website around it. Every build starts with a flat quote, so you approve the price before any work begins.",
};

export default function WebsiteBuild() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell">
        <h1>Need a website for your business? We will build it.</h1>
        <p className="lede">
          Tell us what your business does. We build a website around it: your services, your
          photos, your contact details, ready for customers. Every build starts with a quote,
          so you approve the price before any work begins.
        </p>
      </section>

      <section className="shell">
        <div className="promise-steps">
          <article className="promise-step ps-1">
            <b>Step 1</b>
            <h3>Tell us about your business</h3>
            <p>Use the form below. What you sell, who buys it, and what the site needs to do.</p>
          </article>
          <article className="promise-step ps-2">
            <b>Step 2</b>
            <h3>Get a flat quote</h3>
            <p>We reply with a flat quote within one business day. No hourly billing.</p>
          </article>
          <article className="promise-step ps-3">
            <b>Step 3</b>
            <h3>Approve it, we build</h3>
            <p>You approve the quote and we build the site. Nothing starts before you say go.</p>
          </article>
          <article className="promise-step ps-4">
            <b>Step 4</b>
            <h3>Review and go live</h3>
            <p>You review the site, we make one round of changes, and it goes live on your domain.</p>
          </article>
        </div>
      </section>

      <section className="shell">
        <div className="prose blog-wide">
          <h2>What you get</h2>
          <ul>
            <li>A website built around your business and what you sell.</li>
            <li>Pages for your services, your photos, and your contact details.</li>
            <li>A site that works on phones and computers.</li>
            <li>You own the site and the domain.</li>
            <li>One round of changes included after you review it.</li>
          </ul>
          <h2>Ground rules</h2>
          <ul>
            <li>Quote before work, always. You approve the price before anything starts.</li>
            <li>No hourly billing. The quote is the price.</li>
            <li>If we cannot build what you need, we say so in the quote reply and it costs you nothing.</li>
          </ul>
        </div>
      </section>

      <section className="shell" id="website-quote">
        <div className="promise-callout">
          <h2>Ask for a quote</h2>
          <p>
            Two minutes on this form gets you a flat quote within one business day. No call
            needed, no obligation.
          </p>
          <WebsiteQuoteForm />
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
