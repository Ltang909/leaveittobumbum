"use client";

import { useEffect, useState } from "react";

interface FormProps {
  label: string;
  placeholder: string;
  button: string;
}

function useDemoListForm() {
  const [email, setEmail] = useState("");
  const [csrf, setCsrf] = useState("");
  const [state, setState] = useState<"idle" | "sending" | "done" | "error">("idle");
  const [message, setMessage] = useState("");

  useEffect(() => {
    fetch("/api/session.php", { credentials: "same-origin" })
      .then((r) => r.json())
      .then((s) => setCsrf((s && s.csrf) || ""))
      .catch(() => setCsrf(""));
  }, []);

  async function submit(e: React.FormEvent) {
    e.preventDefault();
    if (state === "sending") return;
    setState("sending");
    setMessage("");
    try {
      const res = await fetch("/api/demo-list.php", {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, csrf }),
      });
      const body = await res.json().catch(() => ({}));
      if (res.ok && body.ok) {
        setState("done");
        setMessage(
          body.already
            ? "That email is already on the list. You're covered."
            : "You're in. Watch your inbox for next month's list.",
        );
      } else {
        setState("error");
        setMessage(body.error || "Something went wrong. Try again in a minute.");
      }
    } catch {
      setState("error");
      setMessage("Something went wrong. Try again in a minute.");
    }
  }

  return { email, setEmail, state, message, submit };
}

// The full form, in its home section near the bottom of the page.
export function DemoListForm({ label, placeholder, button }: FormProps) {
  const f = useDemoListForm();
  if (f.state === "done") {
    return <p className="demo-signup-done">{f.message}</p>;
  }
  return (
    <form className="demo-signup" onSubmit={f.submit}>
      <label>
        <span>{label}</span>
        <input
          type="email"
          required
          value={f.email}
          onChange={(e) => f.setEmail(e.target.value)}
          placeholder={placeholder}
          autoComplete="email"
        />
      </label>
      <button type="submit" className="button" disabled={f.state === "sending"}>
        {f.state === "sending" ? "Sending…" : button}
      </button>
      {f.state === "error" ? <p className="demo-signup-error">{f.message}</p> : null}
    </form>
  );
}

// Compact sticky bar fixed to the bottom of the screen. When the reader
// scrolls to the signup section (#demo-list), the bar slides away and
// merges into the full form sitting in that section.
export function DemoListDock({ label, placeholder, button }: FormProps) {
  const f = useDemoListForm();
  const [docked, setDocked] = useState(false);

  useEffect(() => {
    const anchor = document.getElementById("demo-list");
    if (!anchor) return;
    const observer = new IntersectionObserver(
      (entries) => setDocked(entries.some((e) => e.isIntersecting)),
      { threshold: 0.15 },
    );
    observer.observe(anchor);
    return () => observer.disconnect();
  }, []);

  return (
    <div className={`demo-dock${docked ? " docked" : ""}`} aria-hidden={docked}>
      <div className="shell demo-dock-inner">
        {f.state === "done" ? (
          <p className="demo-dock-done">{f.message}</p>
        ) : (
          <form className="demo-dock-form" onSubmit={f.submit}>
            <span className="demo-dock-prompt">New offers show up every month.</span>
            <label className="demo-dock-field">
              <span>{label}</span>
              <input
                type="email"
                required
                value={f.email}
                onChange={(e) => f.setEmail(e.target.value)}
                placeholder={placeholder}
                autoComplete="email"
                tabIndex={docked ? -1 : 0}
              />
            </label>
            <button type="submit" className="button" disabled={f.state === "sending"} tabIndex={docked ? -1 : 0}>
              {f.state === "sending" ? "Sending…" : button}
            </button>
            {f.state === "error" ? <p className="demo-dock-error">{f.message}</p> : null}
          </form>
        )}
      </div>
    </div>
  );
}
