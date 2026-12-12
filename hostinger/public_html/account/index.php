<?php require dirname(__DIR__) . '/api/_bootstrap.php'; $user = currentUser(); $bill = $user ? billingUser($user) : null; $usage = $bill ? usageFor($bill) : null; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="format-detection" content="telephone=no"><meta name="robots" content="noindex,follow"><link rel="canonical" href="https://leaveittobumbum.com/account/"><title>Your account | Leave It to Bum Bum</title><link rel="stylesheet" href="/app.css?v=11"><link rel="icon" href="/bum/favicon-cat.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,900&family=Nunito+Sans:wght@400;700;800;900&display=swap" rel="stylesheet"><?php require __DIR__ . '/../includes/analytics.php'; ?><style>
#toolbox{margin-top:28px}
.toolbox-head{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
.toolbox-head h2{font-size:32px;margin:0}
.tool-cards{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:20px}
.tool-card{border:2px solid var(--line);border-radius:22px;padding:24px;box-shadow:8px 8px 0 var(--line);text-decoration:none;color:inherit;display:flex;flex-direction:column;transition:transform .12s ease,box-shadow .12s ease}
.tool-card:hover{transform:translate(-2px,-2px);box-shadow:10px 10px 0 var(--line)}
.tool-card-top{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px}
.tool-icon{width:46px;height:46px;border:2px solid var(--line);border-radius:50%;display:flex;align-items:center;justify-content:center;background:#fff;font-size:20px;font-weight:900}
.tool-tag{font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.tool-card h3{margin:0 0 8px;font-size:30px;line-height:1.05}
.tool-card p{margin:0 0 18px;line-height:1.5}
.tool-cta{margin-top:auto;border-top:2px solid var(--line);padding-top:14px;font-weight:900;display:flex;justify-content:space-between;align-items:center}
.tc-yellow{background:#ffd84d}.tc-pink{background:#ffb3d1}.tc-mint{background:#b9f2cf}.tc-blue{background:#b7d6ff}.tc-cream{background:#fffdf4}.tc-orange{background:#ffc59b}.tc-lavender{background:#d6c9f5}.tc-teal{background:#b2e8dc}.tc-rose{background:#ffb3b3}
#tool-picker{margin-top:20px;border:2px dashed var(--line);border-radius:16px;padding:20px;background:#fff}
.tool-pick{display:flex;gap:10px;flex-wrap:wrap;margin:14px 0 4px}
.tool-pick label{display:inline-flex;align-items:center;gap:8px;font-weight:800;border:2px solid var(--line);border-radius:999px;padding:10px 16px;background:var(--cream);cursor:pointer;margin:0}
.tool-pick input{width:auto;margin:0}
#toolMsg{margin-left:8px}
.activity{list-style:none;padding:0;margin:14px 0 0}
.activity li{padding:10px 0;border-top:2px solid var(--line)}
.activity li span:first-child{font-weight:800}
#activity ul.activity{max-height:280px;overflow-y:auto;padding-right:10px}
main .grid{margin-top:28px}
main .grid .panel{margin-top:0}
.oauth-wrap{display:flex;gap:10px;flex-wrap:wrap;margin:0 0 6px}
.oauth-btn{display:inline-flex;align-items:center;gap:10px}
@media(max-width:700px){.tool-cards{grid-template-columns:1fr}}
</style></head><body>
<?php $showMeter = (bool) $user; $navShellWide = true; require __DIR__ . '/../includes/site-header.php'; ?><main class="shell shell-wide">
<?php if (!$user): ?><p class="eyebrow">Your workspace</p><h1>First, tell Bum Bum who you are.</h1><?php $oauthNext = isset($_GET['next']) ? '&next=' . urlencode((string) $_GET['next']) : ''; $oauthAny = oauthEnabled('google') || oauthEnabled('linkedin'); ?><?php if (($_GET['oauth'] ?? '') === 'error'): ?><p class="error">That login did not go through. Try again, or use your email below.</p><?php endif; ?><?php if ($oauthAny): ?><div class="oauth-wrap"><?php if (oauthEnabled('google')): ?><a class="button secondary oauth-btn" href="/api/auth/oauth.php?provider=google<?= $oauthNext ?>"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.9-.1-1.5-.3-2.3H12v4.5h6.5c-.1 1.1-.8 2.7-2.4 3.8l3.6 2.8c2.2-2 3.8-5 3.8-8.8z"/><path fill="#34A853" d="M12 24c3.2 0 5.9-1.1 7.9-2.9l-3.6-2.8c-1 .7-2.4 1.2-4.3 1.2-3.1 0-5.8-2.1-6.8-5l-3.7 2.9C3.4 21.5 7.4 24 12 24z"/><path fill="#FBBC05" d="M5.2 14.5c-.2-.7-.4-1.5-.4-2.5s.1-1.8.4-2.5l-3.7-2.9C.5 8.5 0 10.1 0 12s.5 3.5 1.4 5.1l3.8-2.6z"/><path fill="#EA4335" d="M12 4.7c1.8 0 3 .8 3.7 1.4l3.3-3.2C17.9 1.1 15.2 0 12 0 7.4 0 3.4 2.5 1.5 6.6l3.7 2.9c1-2.9 3.7-4.8 6.8-4.8z"/></svg>Continue with Google</a><?php endif; ?><?php if (oauthEnabled('linkedin')): ?><a class="button secondary oauth-btn" href="/api/auth/oauth.php?provider=linkedin<?= $oauthNext ?>"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#0A66C2" d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.47-.9 1.63-1.85 3.36-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.55V9h3.57v11.45z"/></svg>Continue with LinkedIn</a><?php endif; ?></div><p class="lede" style="margin-top:0">Or use your email:</p><?php endif; ?><div class="grid"><section class="panel tc-blue"><h2>Sign in</h2><form data-action="login"><label>Work email</label><input name="email" type="email" required><label>Password</label><input name="password" type="password" minlength="10" required><button>Sign in</button><p class="error"></p></form></section><section class="panel tc-yellow"><h2>Create an account</h2><p>Your free workspace holds your trackers, logs, and saved work. Every tool is free, with no limits.</p><form data-action="register"><label>Work email</label><input name="email" type="email" required><label>Password</label><input name="password" type="password" minlength="10" required><button>Create free account</button><p class="error"></p></form></section></div>
<script>
document.querySelectorAll('form').forEach(form=>form.addEventListener('submit',async event=>{event.preventDefault();const button=form.querySelector('button');button.disabled=true;const session=await fetch('/api/session.php').then(r=>r.json());const fields=Object.fromEntries(new FormData(form));const response=await fetch('/api/auth.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({...fields,action:form.dataset.action,csrf:session.csrf})});const data=await response.json();if(response.ok){bbIdentify(fields.email);bbTrack(form.dataset.action==='register'?'signed_up':'signed_in',{});const next=new URLSearchParams(location.search).get('next');location.href=next||'/account/'}else{form.querySelector('.error').textContent=data.error;button.disabled=false}}));
</script>
<?php else: $percent = min(100, (int) round($usage['used'] / max(1, $usage['limit']) * 100));
$isMember = ($bill['team_role'] ?? 'owner') === 'member';
$isOperator = $bill['plan'] === 'operator' && in_array($bill['subscription_status'], ['active', 'trialing', 'past_due'], true);
$lowUsage = $usage['remaining'] <= (int) ceil($usage['limit'] * 0.2);
$hour = (int) (new DateTime('now', new DateTimeZone('America/Toronto')))->format('G');
$greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
// Dashboard toolbox is built from the tool registry so the Customize picker
// always offers every tool, never a stale hardcoded subset.
$DASHBOARD_TOOLS = [];
$reg = json_decode(@file_get_contents(dirname(__DIR__) . '/tools/registry.json'), true);
foreach (($reg['tools'] ?? []) as $t) {
    if (empty($t['key'])) continue;
    $DASHBOARD_TOOLS[(string) $t['key']] = [
        'name' => (string) ($t['name'] ?? $t['key']),
        'tag' => (string) ($t['tag'] ?? ''),
        'icon' => (string) ($t['icon'] ?? '🐾'),
        'desc' => (string) ($t['description'] ?? ''),
        'url' => (string) ($t['url'] ?? '/tools/'),
        'cta' => (string) ($t['cta'] ?? 'Open'),
    ];
}
if (!$DASHBOARD_TOOLS) {
    $DASHBOARD_TOOLS = [
        'clips' => ['name' => 'Screen Recorder', 'tag' => 'VIDEO', 'icon' => '&#9679;', 'desc' => 'Record your screen right in your browser. Download the clip, keep it forever.', 'url' => '/tools/clips/', 'cta' => 'Record a clip'],
        'notes' => ['name' => 'Voice Notes to Text', 'tag' => 'VOICE', 'icon' => '&#9834;', 'desc' => 'Talk it out and get a live transcript you can copy or download.', 'url' => '/tools/notes/', 'cta' => 'Record a note'],
        'cutline' => ['name' => 'Subscription Tracker', 'tag' => 'MONEY', 'icon' => '&#9986;', 'desc' => 'Every subscription you forgot about, in one place, with renewal nudges.', 'url' => '/tools/cutline/', 'cta' => 'Cut subscriptions'],
        'purrsuit' => ['name' => 'Client Follow-Up Tracker', 'tag' => 'CLIENTS', 'icon' => '&#128100;', 'desc' => 'A tiny CRM that tells you who to follow up with today and what to say.', 'url' => '/tools/purrsuit/', 'cta' => 'Track every lead'],
        'corporate-bum-bum' => ['name' => 'Job Application Tracker', 'tag' => 'CAREER', 'icon' => '&#128188;', 'desc' => 'A job application tracker that tells you who to follow up with today and what to say.', 'url' => '/tools/corporate-bum-bum/', 'cta' => 'Track applications'],
        'doodle' => ['name' => 'Online Sketchpad', 'tag' => 'DRAW', 'icon' => '&#9999;&#65039;', 'desc' => 'A pocket sketchpad for signatures, diagrams, and masterpieces. Export as PNG or SVG.', 'url' => '/tools/doodle/', 'cta' => 'Start doodling'],
    ];
}
$DASHBOARD_ORDER = array_keys($DASHBOARD_TOOLS);
$selectedKeys = $DASHBOARD_ORDER;
try {
    db()->exec("CREATE TABLE IF NOT EXISTS user_tool_prefs (user_id BIGINT UNSIGNED PRIMARY KEY, tool_keys TEXT NOT NULL, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, CONSTRAINT tool_prefs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $prefStmt = db()->prepare('SELECT tool_keys FROM user_tool_prefs WHERE user_id = ?');
    $prefStmt->execute([(int) $user['id']]);
    $prefRow = $prefStmt->fetch();
    if ($prefRow) {
        $saved = json_decode((string) $prefRow['tool_keys'], true);
        if (is_array($saved)) {
            $clean = array_values(array_intersect($DASHBOARD_ORDER, array_map('strval', $saved)));
            if ($clean) $selectedKeys = $clean;
        }
    }
} catch (Throwable $e) { $selectedKeys = $DASHBOARD_ORDER; }
$activityRows = [];
try {
    $actStmt = db()->prepare("SELECT tool_key, action_count, created_at FROM action_ledger WHERE user_id = ? AND status = 'completed' ORDER BY id DESC LIMIT 25");
    $actStmt->execute([(int) $bill['id']]);
    $activityRows = $actStmt->fetchAll();
} catch (Throwable $e) { $activityRows = []; }
// Mission-control briefing: what needs attention today. Read-only, each
// query wrapped so a missing table never breaks the dashboard.
$briefItems = [];
try {
    $bq = db()->prepare("SELECT id, company, role, follow_up_date FROM jobtrack_contacts WHERE user_id = ? AND follow_up_date IS NOT NULL AND follow_up_date <= CURDATE() AND stage IN ('new','applied','screening','interview_booked','waiting_next','offer') ORDER BY follow_up_date ASC LIMIT 5");
    $bq->execute([(int) $user['id']]);
    $todayYmd = date('Y-m-d');
    foreach ($bq->fetchAll() as $r) {
        $when = $r['follow_up_date'] < $todayYmd ? 'overdue' : 'due today';
        $briefItems[] = ['icon' => '&#128188;', 'text' => 'Follow up: ' . trim($r['role'] . ' at ' . $r['company']) . ' (' . $when . ')', 'url' => '/tools/corporate-bum-bum/?contact=' . (int) $r['id']];
    }
} catch (Throwable $e) {}
try {
    $bq = db()->prepare("SELECT id, client_name, amount, currency, due_date FROM chaser_invoices WHERE user_id = ? AND status = 'open' AND due_date < CURDATE() ORDER BY due_date ASC LIMIT 5");
    $bq->execute([(int) $user['id']]);
    foreach ($bq->fetchAll() as $r) {
        $briefItems[] = ['icon' => '&#129534;', 'text' => 'Overdue invoice: ' . $r['client_name'] . ' ' . $r['currency'] . ' ' . $r['amount'] . ' (due ' . $r['due_date'] . ')', 'url' => '/tools/invoice-chaser/?invoice=' . (int) $r['id']];
    }
} catch (Throwable $e) {}
$toronto = new DateTimeZone('America/Toronto'); ?><p class="eyebrow">Your workspace</p><h1><?= $greet ?>. Bum Bum is handling it.</h1><p class="lede"><?= htmlspecialchars($user['email']) ?></p>
<style>
#briefing ul.activity li{display:flex;align-items:center;gap:10px}
.brief-go{flex:none;white-space:nowrap;font-weight:700;font-size:14px;text-decoration:none;border:1px solid var(--line);border-radius:999px;padding:8px 14px;background:#fff;color:inherit}
.brief-go:hover{background:var(--lime)}
</style>
<?php if ($briefItems): ?>
<section class="panel" id="briefing" style="margin-top:28px">
<h2 style="margin-top:0">Needs your attention</h2>
<ul class="activity" style="margin-top:8px">
<?php foreach ($briefItems as $b): ?>
<li><span><?= $b['icon'] ?></span> <span style="flex:1;min-width:0"><?= htmlspecialchars($b['text']) ?></span> <a class="brief-go" href="<?= htmlspecialchars($b['url']) ?>">Go to record &#8599;</a></li>
<?php endforeach; ?>
</ul>
</section>
<?php endif; ?>
<?php $weeklyOff = false; try { $wq = db()->prepare('SELECT unsubscribed FROM weekly_email_state WHERE user_id = ?'); $wq->execute([(int) $user['id']]); $wr = $wq->fetch(); if ($wr) $weeklyOff = (int) $wr['unsubscribed'] === 1; } catch (Throwable $e) {} ?>
<section class="panel" id="weekly-note" style="margin-top:28px">
<h2 style="margin-top:0">The Monday note</h2>
<p class="lede" style="margin-top:0">Once a week, on Monday morning, Bum Bum emails you everything your trackers say is coming due: subscription renewals, open invoices, client follow-ups, and job applications. Quiet weeks get a short all-clear instead. Never more than one email a week.</p>
<p style="margin:10px 0 0"><strong id="weeklyState"><?= $weeklyOff ? 'You are opted out. No Monday note until you turn it back on.' : 'You are on the list for the Monday note.' ?></strong></p>
<p style="margin-top:12px"><button id="weeklyToggle" class="button secondary"><?= $weeklyOff ? 'Opt back in' : 'Opt out' ?></button></p>
</section>
<section id="toolbox"><div class="toolbox-head"><h2>Your toolbox</h2><button id="customizeBtn" class="button secondary" style="margin-top:0">Customize</button></div>
<div id="tool-picker" class="hidden"><p class="lede" style="margin:0">Pick the tools that show up here.</p><div class="tool-pick">
<?php foreach ($DASHBOARD_ORDER as $key): $t = $DASHBOARD_TOOLS[$key]; ?>
<label><input type="checkbox" value="<?= htmlspecialchars($key) ?>"<?= in_array($key, $selectedKeys, true) ? ' checked' : '' ?>> <?= htmlspecialchars($t['name']) ?></label>
<?php endforeach; ?>
</div><button id="toolSave">Save</button><span id="toolMsg" class="error"></span></div>
<div class="tool-cards">
<?php $ci = 0; foreach ($selectedKeys as $key): $t = $DASHBOARD_TOOLS[$key]; $cc = 'tc-' . ['yellow', 'pink', 'mint', 'blue', 'cream', 'orange', 'lavender', 'teal', 'rose'][$ci % 9]; $ci++; ?>
<a class="tool-card <?= $cc ?>" href="<?= htmlspecialchars($t['url']) ?>" data-tool="<?= htmlspecialchars($key) ?>">
<div class="tool-card-top"><span class="tool-icon"><?= $t['icon'] ?></span><span class="tool-tag"><?= htmlspecialchars($t['tag']) ?></span></div>
<h3><?= htmlspecialchars($t['name']) ?></h3>
<p><?= htmlspecialchars($t['desc']) ?></p>
<div class="tool-cta"><span><?= htmlspecialchars($t['cta']) ?></span><span aria-hidden="true">&#8599;</span></div>
</a>
<?php endforeach; ?>
</div>
</section>
<div class="grid"><section class="stat stat-unlimited"><span><?= ($bill['team_role'] ?? 'owner') === 'member' ? 'Team jobs finished' : 'Jobs finished' ?></span><b><?= (int) $usage['used'] ?></b><p>Every tool is free, with no limits. This tally is just your activity history<?= ($bill['team_role'] ?? 'owner') === 'member' ? ', shared with ' . htmlspecialchars((string) $bill['team_owner_email']) . '\'s team' : '' ?>.</p></section><section class="panel"><h2><?= $isMember ? 'Your billing' : 'Billing' ?></h2><p><?= $isMember ? 'This manages your own billing only, if you have any. Team billing sits with the team owner.' : 'Payment methods, invoices, and any subscription left over from the old plans, managed securely through Stripe.' ?></p>
<?php if (!$isMember && ($bill['plan'] ?? 'free') !== 'free' && !empty($bill['period_end'])): ?>
<?php try { $renewDt = new DateTime((string) $bill['period_end'], new DateTimeZone('UTC')); $renewDt->setTimezone($toronto); $renewal = $renewDt->format('F j, Y'); } catch (Throwable $e) { $renewal = ''; } ?>
<?php if ($renewal !== ''): ?><p class="lede" style="margin-top:10px"><b><?= ucfirst(htmlspecialchars($bill['plan'])) ?></b> <?= in_array($bill['subscription_status'], ['active','trialing','past_due'], true) ? 'renews' : 'ends' ?> <?= $renewal ?>.</p><?php endif; ?>
<?php endif; ?>
<button id="billing">Manage billing</button><button id="logout" class="button secondary">Sign out</button><p id="message" class="error"></p><p><img src="/bum/cat-butt-v2.png" alt="Bum Bum walking away" class="sticker" style="width:104px;transform:rotate(5deg)"> <span class="lede">BRB…</span></p></section></div>
<section class="panel" id="team"><h2 style="margin-top:0">Team</h2><div id="team-body"><p class="lede">Waking Bum Bum up…</p></div></section>
<section class="panel" id="promise"><h2>Want a tool built just for you?</h2><p class="lede">That is the 36-hour Promise: one scoped request, $49 one-time, built within 36 hours of agreed scope. If we miss, the request is on us. Or add it to the free <a href="/requests/">community queue</a> and let the votes pile up.</p><p><a class="button" href="/36-hours/">How the Promise works</a></p></section>
<section class="panel" id="requests"><h2>Custom tool requests</h2>
<?php if ($isOperator): ?><p class="lede">Your existing subscription still carries its monthly Promise request: one scoped build a month, delivered within 36 hours of agreed scope.</p><div id="req-list"></div><form id="req-form"><label>Give it a name</label><input name="title" maxlength="180" required placeholder="e.g. Invoice chaser"><label>What annoying task should it handle? What does done look like?</label><textarea name="details" maxlength="5000" required></textarea><button>Send request</button><p id="req-error" class="error"></p></form><p class="lede" style="font-size:15px">Promise requests also appear in the public <a href="/requests/">community queue</a> so everyone can follow along.</p>
<?php else: ?><p class="lede">Two lanes. The community queue is free and public: add your request and let people upvote it. The 36-hour Promise is the fast lane: one scoped request, $49 one-time, paid when you send it, built within 36 hours of agreed scope. If we cannot scope it, or we miss the 36 hours, the $49 comes back.</p><div id="req-list"></div><form id="promise-form"><label>Give it a name</label><input name="title" maxlength="180" required placeholder="e.g. Invoice chaser"><label>What annoying task should it handle? What does done look like?</label><textarea name="details" maxlength="5000" required></textarea><button>Pay $49 and send request</button><p id="promise-error" class="error"></p><p class="lede" style="font-size:15px">Checkout is handled by Stripe. After paying, we scope it with you by email, and the 36-hour clock starts when scope and access are confirmed.</p></form><p class="lede" style="font-size:15px;margin-top:14px">Not in a rush? <a href="/requests/">Add it to the free community queue</a>, or <a href="/requests/">see what&rsquo;s already requested</a> and upvote the tools you want built.</p><?php endif; ?>
</section>
<?php if (isAdmin($user)): ?>
<section class="panel" id="promise-admin"><h2 style="margin-top:0">Promise requests (admin)</h2><div id="admin-req-list"><p class="lede">Loading…</p></div><p id="admin-req-msg" class="error"></p></section>
<?php endif; ?>
<?php $TOOL_KEY_ALIASES = ['rolodex' => 'purrsuit', 'jobtrack' => 'corporate-bum-bum']; ?>
<section class="panel" id="activity"><h2 style="margin-top:0">Recent activity</h2>
<?php if (!$activityRows): ?><p class="lede" style="margin:0"><img src="/bum/cat-sleepy-v2.png" alt="Bum Bum napping" class="sticker" style="width:88px;vertical-align:middle;margin-right:10px">Quiet so far. Use any tool and your finished jobs will line up here.</p>
<?php else: ?><ul class="activity">
<?php foreach ($activityRows as $row): $rk = (string) $row['tool_key']; if (isset($TOOL_KEY_ALIASES[$rk])) $rk = $TOOL_KEY_ALIASES[$rk]; $rn = isset($DASHBOARD_TOOLS[$rk]) ? $DASHBOARD_TOOLS[$rk]['name'] : ucfirst($rk); $rc = (int) $row['action_count']; try { $rdt = new DateTime((string) $row['created_at'], new DateTimeZone('UTC')); $rdt->setTimezone($toronto); $rdate = $rdt->format('M j, g:i A'); } catch (Throwable $e) { $rdate = (string) $row['created_at']; } ?>
<li><span><?= htmlspecialchars($rdate) ?></span> · <span><?= htmlspecialchars($rn) ?></span> · <span><?= $rc ?> job<?= $rc === 1 ? '' : 's' ?></span></li>
<?php endforeach; ?></ul><?php endif; ?>
</section>
<script>
async function session(){return fetch('/api/session.php').then(r=>r.json())}
document.querySelector('#billing').onclick=async()=>{const s=await session();const response=await fetch('/api/portal.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({csrf:s.csrf})});const data=await response.json();if(response.ok)location.href=data.url;else document.querySelector('#message').textContent=data.error};
document.querySelector('#logout').onclick=async()=>{const s=await session();await fetch('/api/auth.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'logout',csrf:s.csrf})});location.reload()};
const weeklyBtn=document.querySelector('#weeklyToggle');
if(weeklyBtn)weeklyBtn.onclick=async()=>{const turnOff=weeklyBtn.textContent.trim()==='Opt out';weeklyBtn.disabled=true;try{const s=await session();const res=await fetch('/api/weekly-email-pref.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({csrf:s.csrf,subscribed:!turnOff})});const data=await res.json().catch(()=>({}));if(!res.ok)throw new Error(data.error||'Could not save that.');document.querySelector('#weeklyState').textContent=data.subscribed?'You are on the list for the Monday note.':'You are opted out. No Monday note until you turn it back on.';weeklyBtn.textContent=data.subscribed?'Opt out':'Opt back in';bbTrack('weekly_note_toggled',{subscribed:data.subscribed});}catch(e){alert(e.message);}weeklyBtn.disabled=false};
async function loadTeam(){const box=document.querySelector('#team-body');if(!box)return;try{const s=await session();const res=await fetch('/api/team.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'list',csrf:s.csrf})});const t=await res.json();if(!res.ok)throw new Error(t.error||'Could not load team.');const esc=x=>String(x).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
if(t.role==='member'){box.innerHTML=`<p class="lede" style="margin:0"><img src="/bum/cat-yellow-hoodie.png" alt="Bum Bum in a hoodie" class="sticker" style="width:88px;vertical-align:middle;margin-right:10px">You're on <b>${esc(t.owner_email)}</b>'s team. You share their workspace, and every tool is free for the whole team.</p><p style="margin-top:14px"><button id="leaveTeam" class="button secondary">Leave team</button></p>`;const lv=box.querySelector('#leaveTeam');if(lv)lv.onclick=async()=>{if(lv.dataset.armed!=='1'){lv.dataset.armed='1';lv.dataset.orig=lv.textContent;lv.textContent='Click again to leave';setTimeout(()=>{if(lv.isConnected&&lv.dataset.armed==='1'){lv.dataset.armed='';lv.textContent=lv.dataset.orig}},8000);return}lv.disabled=true;const s2=await session();const r=await fetch('/api/team.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'leave',csrf:s2.csrf})});if(!r.ok){const d=await r.json().catch(()=>({error:'Could not leave the team.'}));lv.disabled=false;lv.dataset.armed='';lv.textContent=lv.dataset.orig||'Leave team';const p=document.createElement('p');p.className='error';p.textContent=d.error||'Could not leave the team.';lv.after(p);return}location.reload()};return}
const seats=t.seats;let html=`<p class="lede" style="margin-top:0">${seats.unlimited?`<b>${seats.used}</b> team member${seats.used===1?'':'s'} so far. Seats are unlimited, and every tool is free for the whole team.`:`<b>${seats.used}</b> seats filled. Everyone shares the same workspace.`}</p>`;
if(seats.limit>0||seats.unlimited){html+=`<div style="display:flex;gap:10px;flex-wrap:wrap;align-items:end;margin:14px 0"><div style="flex:1;min-width:220px"><label>Teammate's email</label><input id="inviteEmail" type="email" placeholder="them@theirbusiness.com"></div><button id="inviteBtn" style="margin-top:0">Create invite link</button></div><p id="inviteMsg" class="error"></p><p class="lede">Send them the link yourself, by text, DM, or email. It works for anyone who clicks it.</p>`}
if(t.members&&t.members.length){html+='<ul class="activity">'+t.members.map(m=>{const who=esc(m.status==='active'?(m.member_email||m.email):m.email);const tag=m.status==='active'?'on the team':'invited';const link=m.invite_link?` <button class="button secondary" data-copy="${esc(m.invite_link)}" style="margin:6px 0 0">Copy invite link</button>`:'';return `<li><span>${who}</span> · ${tag}${link} <button class="button secondary" data-remove="${m.id}" style="margin:6px 0 0 8px">Remove</button></li>`}).join('')+'</ul>'}else if(seats.limit>0||seats.unlimited){html+='<p class="lede">No teammates yet. Bum Bum works best with company.</p>'}
html+='<p id="teamMsg" class="error"></p>';
box.innerHTML=html;
const inviteBtn=box.querySelector('#inviteBtn');
if(inviteBtn)inviteBtn.onclick=async()=>{const em=box.querySelector('#inviteEmail').value.trim();const msg=box.querySelector('#inviteMsg');msg.textContent='';if(!em){msg.textContent='Enter an email first.';return}inviteBtn.disabled=true;const s2=await session();const r=await fetch('/api/team.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'invite',email:em,csrf:s2.csrf})});const d=await r.json();inviteBtn.disabled=false;if(!r.ok){msg.textContent=d.error;return}loadTeam();try{await navigator.clipboard.writeText(d.invite_link);msg.textContent='Invite link copied. Send it to '+em+'.';msg.className='';}catch(e){msg.textContent='Invite created. Copy the link from the list below.';msg.className=''}};
box.querySelectorAll('[data-copy]').forEach(b=>b.onclick=async()=>{try{await navigator.clipboard.writeText(b.dataset.copy);b.textContent='Copied!'}catch(e){prompt('Copy this invite link:',b.dataset.copy)}});
box.querySelectorAll('[data-remove]').forEach(b=>b.onclick=async()=>{if(b.dataset.armed!=='1'){b.dataset.armed='1';b.dataset.orig=b.textContent;b.textContent='Click again to remove';setTimeout(()=>{if(b.isConnected&&b.dataset.armed==='1'){b.dataset.armed='';b.textContent=b.dataset.orig}},8000);return}b.disabled=true;const s2=await session();const r=await fetch('/api/team.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'remove',id:parseInt(b.dataset.remove,10),csrf:s2.csrf})});const d=await r.json().catch(()=>({}));if(!r.ok){b.disabled=false;b.dataset.armed='';b.textContent=b.dataset.orig||'Remove';const msg=box.querySelector('#teamMsg');if(msg)msg.textContent=d.error||'Could not remove this teammate.';return}loadTeam()});
}catch(e){box.innerHTML='<p class="lede">Bum Bum tripped over the team roster. Refresh to try again.</p>'}}
loadTeam();
document.querySelectorAll('.tool-card').forEach(a=>a.addEventListener('click',()=>bbTrack('dashboard_tool_opened',{tool:a.dataset.tool})));
const customizeBtn=document.querySelector('#customizeBtn');const toolPicker=document.querySelector('#tool-picker');
if(customizeBtn&&toolPicker)customizeBtn.addEventListener('click',()=>{const hidden=toolPicker.classList.toggle('hidden');customizeBtn.textContent=hidden?'Customize':'Hide';});
const toolSave=document.querySelector('#toolSave');
if(toolSave)toolSave.addEventListener('click',async()=>{const msg=document.querySelector('#toolMsg');msg.textContent='';const keys=[...document.querySelectorAll('#tool-picker input[type="checkbox"]:checked')].map(c=>c.value);if(!keys.length){msg.textContent='Pick at least one tool.';return}toolSave.disabled=true;const s=await session();const response=await fetch('/api/account/tools.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'save',keys:keys,csrf:s.csrf})});const data=await response.json();toolSave.disabled=false;if(!response.ok){msg.textContent=data.error||'Could not save.';return}bbTrack('dashboard_customized',{count:keys.length});location.reload();});
<?php if ($isOperator): ?>
function countdown(iso){const ms=new Date(iso).getTime()-Date.now();if(ms<=0)return 'past due';const h=Math.floor(ms/36e5),m=Math.floor(ms%36e5/6e4);return h>0?('in '+h+'h '+m+'m'):('in '+m+'m')}
async function loadRequests(){try{const data=await fetch('/api/requests.php').then(r=>r.json());const list=data.requests||[];const box=document.querySelector('#req-list');if(!list.length){box.innerHTML='<p class="lede">No requests yet. Your first one starts the clock.</p>';return}
box.innerHTML=list.map(q=>{const stage=q.queue_status==='planned'?' · Planned':(q.queue_status==='building'?' · Building':'');const cd=countdown(q.deadline_at);const status=q.status==='delivered'?'Delivered':(q.status==='overdue_credited'?'Missed the deadline, free month credited':(q.status==='cancelled'?'Cancelled':('In progress'+stage+(cd==='past due'?' · past due':', due '+cd))));return `<div class="req"><b>${q.title.replace(/</g,'&lt;')}</b><br><span class="due">${status}</span> · requested ${new Date(q.requested_at).toLocaleDateString()}</div>`}).join('');
const open=list.some(q=>q.status==='open');const form=document.querySelector('#req-form');if(open){form.innerHTML='<p class="lede">Your request for this month is in progress. Bum Bum is on it.</p>';return}
if(data.slot_used){const note=document.createElement('p');note.className='lede';note.style.fontSize='15px';note.innerHTML='You have already used this month\'s Promise request. You can still submit below to the <a href="/requests/">community queue</a>, but it will not fall under the same 36-hour Promise.';form.prepend(note)}}catch(e){}}
loadRequests();
const reqForm=document.querySelector('#req-form');if(reqForm)reqForm.addEventListener('submit',async event=>{event.preventDefault();const button=reqForm.querySelector('button');button.disabled=true;document.querySelector('#req-error').textContent='';const s=await session();const fields=Object.fromEntries(new FormData(reqForm));const response=await fetch('/api/requests.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({...fields,csrf:s.csrf})});const data=await response.json();if(response.ok){if(data.queued){bbTrack('request_submitted',{queued:true});reqForm.innerHTML='<p class="lede">It is in the <a href="/requests/">community queue</a>. The 36-hour promise applied to this month\'s first request.</p>'}else{bbTrack('request_submitted',{request_id:data.request.id});location.reload()}}else{document.querySelector('#req-error').textContent=data.error;button.disabled=false}});
<?php endif; ?>
<?php if (!$isOperator): ?>
function countdown2(iso){const ms=new Date(iso).getTime()-Date.now();if(ms<=0)return 'past due';const h=Math.floor(ms/36e5),m=Math.floor(ms%36e5/6e4);return h>0?('in '+h+'h '+m+'m'):('in '+m+'m')}
function promiseStatus(q){const stage=q.queue_status==='planned'?' · Planned':(q.queue_status==='building'?' · Building':'');if(q.status==='pending_payment')return 'Waiting for payment';if(q.status==='expired')return 'Payment not finished';if(q.status==='paid')return 'Paid · we will email you to scope it';if(q.status==='delivered')return 'Delivered';if(q.status==='overdue_refunded')return 'Missed the deadline, $49 refunded';if(q.status==='overdue_credited')return 'Missed the deadline, free month credited';if(q.status==='refunded')return 'Refunded';if(q.status==='cancelled')return 'Cancelled';if(q.status==='open'&&q.deadline_at){const cd=countdown2(q.deadline_at);return 'In progress'+stage+(cd==='past due'?' · past due':', due '+cd)}return 'In progress'+stage}
async function loadMyRequests(){try{const data=await fetch('/api/requests.php').then(r=>r.json());const list=(data.requests||[]).filter(q=>q.payment_status&&q.payment_status!=='none');const box=document.querySelector('#req-list');if(!box)return;if(!list.length){box.innerHTML='';return}
box.innerHTML=list.map(q=>{const pay=(q.status==='pending_payment'||q.status==='expired')?` <button class="button secondary" data-pay="${q.id}" style="margin:6px 0 0">Pay $49</button>`:'';return `<div class="req"><b>${q.title.replace(/</g,'&lt;')}</b><br><span class="due">${promiseStatus(q)}</span> · requested ${new Date(q.requested_at).toLocaleDateString()}${pay}</div>`}).join('');
box.querySelectorAll('[data-pay]').forEach(b=>b.onclick=async()=>{b.disabled=true;const s=await session();const response=await fetch('/api/checkout.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({request_id:parseInt(b.dataset.pay,10),csrf:s.csrf})});const data=await response.json();if(response.ok&&data.url){location.href=data.url}else{b.disabled=false;alert(data.error||'Checkout is unavailable right now.')}})}catch(e){}}
loadMyRequests();
const promiseForm=document.querySelector('#promise-form');if(promiseForm)promiseForm.addEventListener('submit',async event=>{event.preventDefault();const button=promiseForm.querySelector('button');button.disabled=true;document.querySelector('#promise-error').textContent='';const s=await session();const fields=Object.fromEntries(new FormData(promiseForm));const response=await fetch('/api/checkout.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({...fields,csrf:s.csrf})});const data=await response.json();if(response.ok&&data.url){bbTrack('promise_checkout_started',{request_id:data.request_id});location.href=data.url}else{document.querySelector('#promise-error').textContent=data.error||'Checkout is unavailable right now.';button.disabled=false}});
if(new URLSearchParams(location.search).get('checkout')==='cancelled'){const e=document.querySelector('#promise-error');if(e)e.textContent='Payment was cancelled. Your request is saved above; pay whenever you are ready.'}
<?php endif; ?>
<?php if (isAdmin($user)): ?>
async function loadAdminRequests(){const box=document.querySelector('#admin-req-list');if(!box)return;try{const data=await fetch('/api/requests.php?all=1').then(r=>r.json());const list=data.all_requests||[];if(!list.length){box.innerHTML='<p class="lede">No Promise requests yet.</p>';return}
box.innerHTML=list.map(q=>{const act=q.status==='paid'?` <button class="button secondary" data-admin-act="start_clock" data-id="${q.id}" style="margin:6px 0 0">Start 36h clock</button>`:(q.status==='open'?` <button class="button secondary" data-admin-act="mark_delivered" data-id="${q.id}" style="margin:6px 0 0">Mark delivered</button>`:'');const due=q.deadline_at?` · due ${new Date(q.deadline_at).toLocaleString()}`:'';return `<div class="req"><b>${q.title.replace(/</g,'&lt;')}</b> · ${String(q.user_email||'').replace(/</g,'&lt;')}<br><span class="due">${q.status} / ${q.payment_status}${due}</span>${act}<br><span style="font-size:14px">${String(q.details||'').replace(/</g,'&lt;')}</span></div>`}).join('');
box.querySelectorAll('[data-admin-act]').forEach(b=>b.onclick=async()=>{b.disabled=true;const s=await session();const r=await fetch('/api/requests.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:b.dataset.adminAct,request_id:parseInt(b.dataset.id,10),csrf:s.csrf})});const d=await r.json().catch(()=>({}));const msg=document.querySelector('#admin-req-msg');if(!r.ok){if(msg)msg.textContent=d.error||'That did not work.';b.disabled=false;return}if(msg)msg.textContent='';loadAdminRequests()})}catch(e){box.innerHTML='<p class="lede">Could not load Promise requests.</p>'}}
loadAdminRequests();
<?php endif; ?>
</script><?php endif; ?></main><?php require dirname(__DIR__)."/includes/site-footer.php"; ?></body></html>
