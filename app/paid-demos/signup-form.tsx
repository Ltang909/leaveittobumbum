"use client";

import { useEffect, useState } from "react";

export function DemoListForm({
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

  if (state === "done") {
    return <p className="demo-signup-done">{message}</p>;
  }
  return (
    <form className="demo-signup" onSubmit={submit}>
      <label>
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
      {state === "error" ? <p className="demo-signup-error">{message}</p> : null}
    </form>
  );
}
