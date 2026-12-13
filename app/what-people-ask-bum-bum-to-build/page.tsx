import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import ToolCallout from "../components/tool-callout";

export const metadata: Metadata = {
  alternates: { canonical: "/what-people-ask-bum-bum-to-build/" },
  openGraph: { url: "/what-people-ask-bum-bum-to-build/" },
  title: "What people ask Bum Bum to build | Leave It to Bum Bum",
  description: "The tool requests people send Leave It to Bum Bum through the free community queue and the 36-hour Promise, and what got built from them.",
};

export default function RequestsDataPage() {
  return (
    <main>
      <SiteHeader />
      <section className="page-head shell blog-head">
        <p className="kicker">Data</p>
        <h1>What people ask Bum Bum to build</h1>
        <p className="lede">Leave It to Bum Bum takes tool requests two ways: a free community queue anyone can add to and upvote, and the 36-hour Promise, one scoped tool built within 36 hours for a one-time $49. This page collects what people actually ask for, so the next person with the same annoying task can see they are not the only one.</p>
      </section>
      <section className="shell">
        <div className="prose blog-wide">
          <ToolCallout
            variant="band"
            name="Request a tool"
            href="/requests/"
            heading="Have an annoying task of your own?"
            blurb="Add it to the free community queue and let the votes pile up, or use the 36-hour Promise when you want it built this week. Every tool on the site is free, with no limits."
            cta="See the request queue"
          />

          <h2>The numbers so far</h2>
          <p>[DRAFT PLACEHOLDER: total requests received, split between the free queue and paid Promise requests, with the date range covered. Fill from the tool_requests and custom_requests tables before this page is promoted anywhere.]</p>
          <ul>
            <li>[PLACEHOLDER: requests received in total]</li>
            <li>[PLACEHOLDER: requests shipped as tools]</li>
            <li>[PLACEHOLDER: fastest build time, and typical build time]</li>
          </ul>

          <h2>The kinds of tasks people bring</h2>
          <p>[DRAFT PLACEHOLDER: request categories with counts, grouped from real request titles. Likely groups to confirm against the data: chasing money, taming files, turning voice into text, tracking things that renew, and making small business paperwork less painful.]</p>

          <h2>Requests that became tools</h2>
          <p>[DRAFT PLACEHOLDER: named examples, request wording beside the shipped tool, with dates. Only include requests where the requester is fine being quoted, or paraphrase without names.]</p>

          <h2>How requesting works</h2>
          <p>The community queue is free and public. Add your request, and upvotes help decide what gets built next. The 36-hour Promise is the fast lane: one scoped request, $49 one-time paid when you send it, built within 36 hours of agreed scope. If it cannot be scoped, or the 36 hours are missed, the $49 comes back.</p>
          <p>[DRAFT PLACEHOLDER: last updated date, and how often this page refreshes.]</p>
        </div>
      </section>
      <SiteFooter />
    </main>
  );
}
