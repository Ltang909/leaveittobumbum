"use client";

import { useEffect, useRef, useState } from "react";

// Sticky bottom signup bar. It rides at the bottom of the screen in a
// compact one-line form; when the reader reaches the signup section
// (#demo-list) it expands into the full stacked form.
export function DemoListDock({
  label,
  placeholder,
  button,
}: {
  label: string;
  placeholder: string;
  button: string;
}) {
  const [email, setEmail] = useState("");
  const [csrf, setCsrf] = useState("");
  const [state, setState] = useState<"idle" | "sending" | "done" | "error">("idle");
  const [message, setMessage] = useState("");
  const [expanded, setExpanded] = useState(false);
  const dockRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    fetch("/api/session.php", { credentials: "same-origin" })
      .then((r) => r.json())
      .then((s) => setCsrf((s && s.csrf) || ""))
      .catch(() => setCsrf(""));
  }, []);

  useEffect(() => {
    const anchor = document.getElementById("demo-list");
    if (!anchor) return;
    const observer = new IntersectionObserver(
      (entries) => setExpanded(entries.some((e) => e.isIntersecting)),
      { threshold: 0.35 },
    );
    observer.observe(anchor);
    return () => observer.disconnect();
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

  return (
    <div ref={dockRef} className={`demo-dock${expanded ? " expanded" : ""}`}>
      <div className="shell demo-dock-inner">
        {state === "done" ? (
          <p className="demo-dock-done">{message}</p>
        ) : (
          <form className="demo-dock-form" onSubmit={submit}>
            <span className="demo-dock-prompt">New offers show up every month.</span>
            <label className="demo-dock-field">
              <span>{label}</span>
              <input
                type="email"
                required
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder={placeholder}
                autoComplete="email"
              />
            </label>
            <button type="submit" className="button" disabled={state === "sending"}>
              {state === "sending" ? "Sending…" : button}
            </button>
            {state === "error" ? <p className="demo-dock-error">{message}</p> : null}
          </form>
        )}
      </div>
    </div>
  );
}
