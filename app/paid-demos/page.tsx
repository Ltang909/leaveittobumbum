import type { Metadata } from "next";
import { SiteHeader, SiteFooter } from "../components/chrome";
import data from "./offers.json";
import { DemoListForm, DemoListDock } from "./signup-form";

export const metadata: Metadata = {
  alternates: { canonical: "/paid-demos/" },
  openGraph: { url: "/paid-demos/" },
  title: "Get Paid to Evaluate Software | Leave It to Bum Bum",
  description:
    "Software companies are paying business owners $25–$200 to sit through demos. Bum Bum collected the current offers, sorted by who actually qualifies.",
};

interface Offer {
  id: string;
  company: string;
  section: string;
  reward: {
    amount_usd: number | null;
    display: string;
    gift_card_brand: string | null;
    extra_reward_note: string | null;
  };
  shopping_for: string;
  who_its_for: string;
  terms_summary: string;
  offer_deadline: string | null;
  first_seen?: string;
  landing_url?: string;
  source: { url: string };
  show_on_page: boolean;
}

const MONTHS = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

function deadlineLabel(iso: string): string {
  const parts = iso.split("-").map((n) => parseInt(n, 10));
  return `Ends ${MONTHS[parts[1] - 1]} ${parts[2]}`;
}

function updatedLabel(iso: string): string {
  const [datePart, timePart] = iso.split("T");
  const [y, m, d] = datePart.split("-").map((n) => parseInt(n, 10));
  const [hh, mm] = timePart.split(":").map((n) => parseInt(n, 10));
  const ampm = hh >= 12 ? "PM" : "AM";
  const hour12 = hh % 12 === 0 ? 12 : hh % 12;
  const zone = iso.includes("-05:00") ? "EST" : iso.includes("-04:00") ? "EDT" : "";
  return `Last updated ${MONTHS[m - 1]} ${d}, ${y} · ${hour12}:${String(mm).padStart(2, "0")} ${ampm} ${zone}`.trim();
}

function OfferCard({ offer }: { offer: Offer }) {
  return (
    <article className="offer-card">
      <div className="offer-top">
        <span className="offer-reward">{offer.reward.display}</span>
        {offer.offer_deadline ? (
          <span className="offer-deadline">{deadlineLabel(offer.offer_deadline)}</span>
        ) : null}
      </div>
      <h3>{offer.company}</h3>
      <p className="offer-shopping">Shopping for {offer.shopping_for.toLowerCase()}?</p>
      <p className="offer-who">
        <strong>Who it&rsquo;s for:</strong> {offer.who_its_for}
      </p>
      <p className="offer-terms">{offer.terms_summary}</p>
      {offer.reward.extra_reward_note ? (
        <p className="offer-extra">Bonus: {offer.reward.extra_reward_note}</p>
      ) : null}
      <div className="offer-foot">
        <a className="button button-small" href={offer.landing_url ?? offer.source.url} target="_blank" rel="noopener noreferrer">
          See the offer <span aria-hidden="true">↗</span>
        </a>
        {offer.reward.gift_card_brand ? (
          <span className="offer-brand">{offer.reward.gift_card_brand} gift card</span>
        ) : null}
      </div>
      <p className="offer-source">
        {offer.first_seen ? `First seen ${shortDate(offer.first_seen)} · ` : ""}Source: Meta Ad Library
      </p>
    </article>
  );
}

function shortDate(iso: string): string {
  const [y, m, d] = iso.split("-").map((n) => parseInt(n, 10));
  return `${MONTHS[m - 1]} ${d}, ${y}`;
}

export default function PaidDemos() {
  const copy = data.page_copy;
  const offers = data.offers as Offer[];
  const visibleSections = data.sections.filter((s) =>
    offers.some((o) => o.section === s.id && o.show_on_page),
  );

  return (
    <main>
      <SiteHeader />
      <section className="page-head shell">
        <h1>{copy.headline}</h1>
        <p className="lede">{copy.subhead}</p>
        <p className="offer-updated">{updatedLabel(data.updated_at)}</p>
      </section>

      {visibleSections.map((section) => (
        <section className="shell offer-section" key={section.id}>
          <h2 className="offer-h2">{section.title}</h2>
          <p className="offer-sub">{section.subtitle}</p>
          <div className="offer-grid">
            {offers
              .filter((o) => o.section === section.id && o.show_on_page)
              .map((o) => (
                <OfferCard key={o.id} offer={o} />
              ))}
          </div>
        </section>
      ))}

      <section className="shell">
        <div className="prose blog-wide">
          <h2>Ground rules</h2>
          <ul>
            {copy.ground_rules.map((rule) => (
              <li key={rule}>{rule}</li>
            ))}
          </ul>
          <p className="offer-source-note">{data.source_note}</p>
        </div>
      </section>

      <section className="shell" id="demo-list">
        <div className="promise-callout">
          <h2>{copy.signup.headline}</h2>
          <DemoListForm
            label={copy.signup.input_label}
            placeholder={copy.signup.input_placeholder}
            button={copy.signup.button}
          />
        </div>
      </section>
      <div className="demo-dock-spacer" aria-hidden="true" />
      <DemoListDock
        label={copy.signup.input_label}
        placeholder={copy.signup.input_placeholder}
        button={copy.signup.button}
      />
      <SiteFooter />
    </main>
  );
}
