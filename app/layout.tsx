import type { Metadata } from "next";
import { Fraunces, Nunito_Sans } from "next/font/google";
import "./globals.css";

const display = Fraunces({ subsets: ["latin"], variable: "--font-display" });
const body = Nunito_Sans({ subsets: ["latin"], variable: "--font-body" });

export const metadata: Metadata = {
  metadataBase: new URL(process.env.NEXT_PUBLIC_SITE_URL || "https://leaveittobumbum.com"),
  // The homepage is a client component and cannot export its own metadata,
  // so its canonical lives here. Every other route overrides this with its
  // own self-referencing canonical in its page metadata.
  alternates: { canonical: "/" },
  title: "Leave It to Bum Bum | Tiny tools for busy businesses",
  description: "Useful little tools for the annoying parts of running a small business. Every tool is free, with no usage limits.",
  icons: { icon: "/bum/favicon-cat.png" },
  openGraph: {
    title: "Leave It to Bum Bum | Tiny tools for busy businesses",
    description: "Useful little tools for the annoying parts of running a small business. Every tool is free, with no usage limits.",
    url: "https://leaveittobumbum.com/",
    siteName: "Leave It to Bum Bum",
    images: [{ url: "https://leaveittobumbum.com/bum/favicon-cat.png" }],
    type: "website",
  },
  twitter: {
    card: "summary",
    title: "Leave It to Bum Bum | Tiny tools for busy businesses",
    description: "Useful little tools for the annoying parts of running a small business. Every tool is free, with no usage limits.",
  },
  other: {
    "p:domain_verify": "3773f0aa66ddbed21dcef0b9b6a93798",
  },
};

const organizationLd = {
  "@context": "https://schema.org",
  "@type": "Organization",
  name: "Leave It to Bum Bum",
  url: "https://leaveittobumbum.com/",
  logo: "https://leaveittobumbum.com/bum/favicon-cat.png",
  sameAs: [
    "https://www.instagram.com/leaveittobumbum/",
    "https://www.linkedin.com/company/leave-it-to-bum-bum",
    "https://ca.pinterest.com/0s5nekxyh3lt53n8j9balgylnaznz9/",
  ],
};

// Site-wide PostHog loader for the static app pages. The PHP tool pages get
// PostHog from hostinger/public_html/includes/analytics.php; these static
// pages have no PHP. This snippet used to live in app/blog/layout.tsx, so
// only /blog/ routes recorded pageviews and the guides, docs and homepage
// recorded none (the Nov 30 SEO reassessment flagged the hole). It now lives
// here so every app route emits it exactly once: the same loader stub, the
// same public project key and api_host (the key is the project's public
// token; it is printed into every served tool page), the same init with
// default $pageview capture, the same env register (the hostname decides,
// exactly like app/lib/track.ts), and the same bbTrack/bbIdentify wrappers.

const posthogSnippet = `
!function(t,e){var o,n,p,r;e.__SV||(window.posthog=e,e._i=[],e.init=function(i,s,a){function g(t,e){var o=e.split(".");2==o.length&&(t=t[o[0]],e=o[1]),t[o]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}}(p=t.createElement("script")).type="text/javascript",p.crossOrigin="anonymous",p.async=!0,p.src=s.api_host.replace(".i.posthog.com","-assets.i.posthog.com")+"/static/array.js",(r=t.getElementsByTagName("script")[0]).parentNode.insertBefore(p,r);var u=e;for(void 0!==a?u=e[a]=[]:a="posthog",u.people=u.people||[],u.toString=function(t){var e="posthog";return"posthog"!==a&&(e+="."+a),t||(e+=" (stub)"),e},u.people.toString=function(){return u.toString(1)+".people"},o="init capture register register_once register_for_session unregister unregister_for_session getFeatureFlag getFeatureFlags hasFeatureFlag getFeatureFlagPayload isFeatureEnabled reloadFeatureFlags updateEarlyAccessFeatureEnrollment getEarlyAccessFeatures on onFeatureFlags onSurveysLoaded onSessionId getSurveys getActiveMatchingSurveys renderSurvey canRenderSurvey identify setPersonProperties setPersonPropertiesForFlags resetGroups setGroup getGroup getGroups resetGroup addGroup removeGroup trackPageView trackLinks trackFormSubmissions getProperty".split(" "),n=0;n<o.length;n++)g(u,o[n]);e._i.push([i,s,a])},e.__SV=1)}(document,window.posthog||[]);
posthog.init("phc_sKd9PxBNJ2WvbEzjkErxoSaaoBCikwiSHFm4xSyjnF9r",{api_host:"https://us.i.posthog.com"});
posthog.register({env:window.location.hostname.startsWith("staging.")?"staging":"production"});
function bbTrack(event,props){try{if(window.posthog&&posthog.capture)posthog.capture(event,props||{})}catch(e){}}
function bbIdentify(id){try{if(window.posthog&&posthog.identify)posthog.identify(id)}catch(e){}}
`;

export default function RootLayout({ children }: Readonly<{ children: React.ReactNode }>) {
  return (
    <html lang="en">
      <body className={`${display.variable} ${body.variable}`}>
        {/* Impact.com site ownership verification. Must stay a raw meta
            element with a `value` attribute exactly as Impact issued it;
            the Next metadata API would rewrite it to `content`. React
            hoists this into the served <head>. */}
        <meta
          name="impact-site-verification"
          {...{ value: "39379fd0-b86f-42b1-9712-d81dd620b1b0" }}
        />
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{ __html: JSON.stringify(organizationLd) }}
        />
        <script dangerouslySetInnerHTML={{ __html: posthogSnippet }} />
        {children}
      </body>
    </html>
  );
}

