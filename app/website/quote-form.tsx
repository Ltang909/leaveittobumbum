"use client";

import { useEffect, useState } from "react";

const NEED_OPTIONS = [
  "A list of my services",
  "Photos or a gallery",
  "Online booking",
  "A store",
  "Just my contact info",
];

export function WebsiteQuoteForm() {
  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [business, setBusiness] = useState("");
  const [about, setAbout] = useState("");
  const [needs, setNeeds] = useState<string[]>([]);
  const [notes, setNotes] = useState("");
  const [csrf, setCsrf] = useState("");
  const [state, setState] = useState<"idle" | "sending" | "done" | "error">("idle");
  const [message, setMessage] = useState("");

  useEffect(() => {
    fetch("/api/session.php", { credentials: "same-origin" })
      .then((r) => r.json())
      .then((s) => setCsrf((s && s.csrf) || ""))
      .catch(() => setCsrf(""));
  }, []);

  function toggleNeed(option: string) {
    setNeeds((prev) =>
      prev.includes(option) ? prev.filter((n) => n !== option) : [...prev, option],
    );
  }

  async function submit(e: React.FormEvent) {
    e.preventDefault();
    if (state === "sending") return;
    setState("sending");
    setMessage("");
    try {
      const res = await fetch("/api/website-quote.php", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name,
          email,
          business_name: business,
          about,
          needs,
          notes,
          csrf,
        }),
      });
      const body = await res.json().catch(() => ({}));
      if (res.ok && body.ok) {
        setState("done");
        setMessage("Got it. We will reply with your quote within one business day.");
      } else {
        setState("error");
        setMessage(body.error || "Something went wrong. Try again in a minute.");
      }
    } catch {
      setState("error");
      setMessage("Something went wrong. Try again in a minute.");
    }
  }

  if (state === "done") {
    return <p className="quote-form-done">{message}</p>;
  }

  return (
    <form className="quote-form" onSubmit={submit}>
      <label>
        <span>Your name</span>
        <input
          type="text"
          required
          value={name}
          onChange={(e) => setName(e.target.value)}
          autoComplete="name"
        />
      </label>
      <label>
        <span>Email</span>
        <input
          type="email"
          required
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          placeholder="you@yourbusiness.com"
          autoComplete="email"
        />
      </label>
      <label>
        <span>Business name</span>
        <input
          type="text"
          required
          value={business}
          onChange={(e) => setBusiness(e.target.value)}
          autoComplete="organization"
        />
      </label>
      <label className="quote-wide">
        <span>What does your business do?</span>
        <textarea
          required
          rows={3}
          value={about}
          onChange={(e) => setAbout(e.target.value)}
          placeholder="Tell us what you sell, who buys it, and where you work."
        />
      </label>
      <fieldset className="quote-wide">
        <legend>What do you need on the site?</legend>
        <div className="quote-needs">
          {NEED_OPTIONS.map((option) => (
            <label key={option} className="quote-check">
              <input
                type="checkbox"
                checked={needs.includes(option)}
                onChange={() => toggleNeed(option)}
              />
              <span>{option}</span>
            </label>
          ))}
        </div>
      </fieldset>
      <label className="quote-wide">
        <span>Anything else? (optional)</span>
        <textarea
          rows={2}
          value={notes}
          onChange={(e) => setNotes(e.target.value)}
          placeholder="A site you like, a deadline, anything we should know."
        />
      </label>
      <button type="submit" className="button" disabled={state === "sending"}>
        {state === "sending" ? "Sending…" : "Ask for my quote"}
      </button>
      {state === "error" ? <p className="quote-form-error">{message}</p> : null}
    </form>
  );
}
