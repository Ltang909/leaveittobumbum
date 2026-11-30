// Blog layout. The PostHog loader used to live here, which meant only
// /blog/ routes recorded pageviews. It moved to the root layout
// (app/layout.tsx) on 2026-11-30 so every static app page emits it exactly
// once; this layout stays as a passthrough so blog routes do not load the
// snippet twice.

export default function BlogLayout({
  children,
}: Readonly<{ children: React.ReactNode }>) {
  return <>{children}</>;
}
