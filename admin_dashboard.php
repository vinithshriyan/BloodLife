<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BloodLife Admin Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Mono:wght@300;400;500&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    /* =============================================
       LIGHT MODE PALETTE
    ============================================= */
    :root {
      --crimson:       #C0152A;
      --crimson-deep:  #8B000F;
      --crimson-light: #FFF0F2;
      --crimson-pale:  #FDEAEC;

      --bg-page:       #F4F2EF;
      --bg-sidebar:    #FFFFFF;
      --bg-topbar:     #FFFFFF;
      --bg-card:       #FFFFFF;
      --bg-input:      #FFFFFF;
      --bg-hover:      #F9F8F7;

      --text-head:     #0D0D0E;
      --text-body:     #3D3D42;
      --text-muted:    #7A7A82;
      --text-faint:    #B0B0B8;

      --border:        #E4E2DE;
      --border-card:   #EBEBEA;
      --border-sidebar:#EBEBEA;

      --green:         #16a34a;
      --green-bg:      #f0fdf4;
      --green-border:  #bbf7d0;
      --amber:         #d97706;
      --amber-bg:      #fffbeb;
      --amber-border:  #fde68a;
      --blue:          #2563eb;
      --blue-bg:       #eff6ff;
      --blue-border:   #bfdbfe;

      --sidebar-w:     240px;
      --font-display:  'Cormorant Garamond', Georgia, serif;
      --font-mono:     'DM Mono', monospace;
      --font-ui:       'Instrument Sans', system-ui, sans-serif;
      --ease:          cubic-bezier(0.16, 1, 0.3, 1);
    }

    html { -webkit-font-smoothing: antialiased; }

    body {
      background: var(--bg-page);
      color: var(--text-body);
      font-family: var(--font-ui);
      display: flex;
      min-height: 100vh;
    }

    /* =============================================
       SIDEBAR
    ============================================= */
    .sidebar {
      width: var(--sidebar-w);
      background: var(--bg-sidebar);
      border-right: 1px solid var(--border-sidebar);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0; left: 0;
      height: 100vh;
      z-index: 100;
      overflow-y: auto;
    }

    .sidebar-brand {
      padding: 20px 18px;
      border-bottom: 1px solid var(--border-sidebar);
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .sidebar-brand svg { width: 26px; height: 26px; flex-shrink: 0; }
    .sidebar-brand-text {
      font-family: var(--font-display);
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--text-head);
      letter-spacing: -0.02em;
    }
    .sidebar-brand-text span { color: var(--crimson); }

    .sidebar-admin-badge {
      margin: 14px 14px 4px;
      background: var(--crimson-light);
      border: 1px solid rgba(192,21,42,0.15);
      border-radius: 6px;
      padding: 10px 12px;
    }
    .sidebar-admin-badge .label {
      font-family: var(--font-mono);
      font-size: 0.58rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--crimson);
    }
    .sidebar-admin-badge .name {
      font-size: 0.87rem;
      font-weight: 600;
      color: var(--text-head);
      margin-top: 3px;
    }

    .sidebar-nav { flex: 1; padding: 8px 10px; }

    .nav-section-label {
      font-family: var(--font-mono);
      font-size: 0.57rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--text-faint);
      padding: 16px 10px 6px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 9px 10px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 0.85rem;
      font-weight: 400;
      color: var(--text-muted);
      transition: background 0.18s, color 0.18s;
      border: none;
      background: none;
      width: 100%;
      text-align: left;
      text-decoration: none;
    }
    .nav-item:hover {
      background: var(--bg-hover);
      color: var(--text-head);
    }
    .nav-item.active {
      background: var(--crimson-light);
      color: var(--crimson);
      font-weight: 500;
    }
    .nav-item.active .nav-icon { color: var(--crimson); }
    .nav-icon { width: 16px; flex-shrink: 0; color: var(--text-faint); }

    .nav-badge {
      margin-left: auto;
      background: var(--crimson);
      color: white;
      font-family: var(--font-mono);
      font-size: 0.58rem;
      font-weight: 500;
      padding: 2px 7px;
      border-radius: 100px;
    }

    .sidebar-footer {
      padding: 14px 10px;
      border-top: 1px solid var(--border-sidebar);
    }

    /* =============================================
       MAIN CONTENT
    ============================================= */
    .main {
      margin-left: var(--sidebar-w);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Top bar */
    .topbar {
      background: var(--bg-topbar);
      border-bottom: 1px solid var(--border);
      padding: 0 28px;
      height: 58px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 50;
      box-shadow: 0 1px 0 var(--border);
    }

    .topbar-title {
      font-family: var(--font-display);
      font-size: 1.25rem;
      font-weight: 600;
      color: var(--text-head);
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .topbar-time {
      font-family: var(--font-mono);
      font-size: 0.67rem;
      letter-spacing: 0.08em;
      color: var(--text-muted);
      background: var(--bg-page);
      padding: 4px 10px;
      border-radius: 4px;
      border: 1px solid var(--border);
    }

    .page-content { padding: 28px; flex: 1; }

    .panel { display: none; }
    .panel.active { display: block; }

    /* =============================================
       STAT CARDS
    ============================================= */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
      gap: 14px;
      margin-bottom: 28px;
    }

    .stat-card {
      background: var(--bg-card);
      border: 1px solid var(--border-card);
      border-radius: 8px;
      padding: 22px;
      position: relative;
      overflow: hidden;
      transition: box-shadow 0.2s, border-color 0.2s;
    }
    .stat-card:hover {
      box-shadow: 0 4px 16px rgba(0,0,0,0.07);
      border-color: rgba(192,21,42,0.15);
    }
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: var(--accent-color, var(--crimson));
      border-radius: 8px 8px 0 0;
    }

    .stat-card-label {
      font-family: var(--font-mono);
      font-size: 0.6rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--text-muted);
      margin-bottom: 10px;
    }
    .stat-card-value {
      font-family: var(--font-display);
      font-size: 2.4rem;
      font-weight: 700;
      color: var(--text-head);
      line-height: 1;
    }
    .stat-card-sub {
      font-size: 0.74rem;
      color: var(--text-muted);
      margin-top: 6px;
    }

    /* =============================================
       TABLE CARD
    ============================================= */
    .table-card {
      background: var(--bg-card);
      border: 1px solid var(--border-card);
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }

    .table-card-header {
      padding: 18px 22px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      flex-wrap: wrap;
      background: var(--bg-card);
    }
    .table-card-title {
      font-family: var(--font-display);
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--text-head);
    }

    table { width: 100%; border-collapse: collapse; }

    th {
      font-family: var(--font-mono);
      font-size: 0.6rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--text-muted);
      padding: 11px 20px;
      text-align: left;
      border-bottom: 1px solid var(--border);
      white-space: nowrap;
      background: var(--bg-page);
    }

    td {
      font-size: 0.85rem;
      padding: 13px 20px;
      border-bottom: 1px solid var(--border-card);
      color: var(--text-body);
      vertical-align: middle;
    }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: var(--bg-hover); }

    .td-mono {
      font-family: var(--font-mono);
      font-size: 0.76rem;
      color: var(--text-muted);
    }

    /* =============================================
       STATUS BADGES
    ============================================= */
    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-family: var(--font-mono);
      font-size: 0.6rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 4px 10px;
      border-radius: 100px;
      border: 1px solid transparent;
    }
    .status-badge::before {
      content: '';
      width: 5px; height: 5px;
      border-radius: 50%;
      flex-shrink: 0;
    }

    .badge-pending {
      background: var(--amber-bg);
      color: var(--amber);
      border-color: var(--amber-border);
    }
    .badge-pending::before { background: var(--amber); }

    .badge-matched {
      background: var(--green-bg);
      color: var(--green);
      border-color: var(--green-border);
    }
    .badge-matched::before { background: var(--green); }

    .badge-unmatched {
      background: var(--crimson-light);
      color: var(--crimson);
      border-color: rgba(192,21,42,0.2);
    }
    .badge-unmatched::before { background: var(--crimson); }

    .badge-verified {
      background: var(--green-bg);
      color: var(--green);
      border-color: var(--green-border);
    }
    .badge-verified::before { background: var(--green); }

    /* =============================================
       BUTTONS
    ============================================= */
    .btn {
      font-family: var(--font-mono);
      font-size: 0.63rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 7px 14px;
      border-radius: 4px;
      cursor: pointer;
      transition: all 0.18s;
      white-space: nowrap;
      font-weight: 500;
    }

    .btn-verify {
      background: var(--green-bg);
      color: var(--green);
      border: 1px solid var(--green-border);
    }
    .btn-verify:hover { background: #dcfce7; border-color: #86efac; }

    .btn-reject {
      background: var(--crimson-light);
      color: var(--crimson);
      border: 1px solid rgba(192,21,42,0.2);
    }
    .btn-reject:hover { background: var(--crimson-pale); border-color: rgba(192,21,42,0.35); }

    .btn-match {
      background: var(--blue-bg);
      color: var(--blue);
      border: 1px solid var(--blue-border);
    }
    .btn-match:hover { background: #dbeafe; border-color: #93c5fd; }

    .btn-danger {
      background: var(--crimson-light);
      color: var(--crimson);
      border: 1px solid rgba(192,21,42,0.2);
    }
    .btn-danger:hover { background: var(--crimson-pale); border-color: rgba(192,21,42,0.35); }

    .btn-primary-sm {
      background: var(--crimson);
      color: white;
      border: none;
      padding: 9px 18px;
      font-family: var(--font-mono);
      font-size: 0.65rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      border-radius: 4px;
      cursor: pointer;
      transition: background 0.18s, box-shadow 0.18s;
      font-weight: 500;
    }
    .btn-primary-sm:hover {
      background: var(--crimson-deep);
      box-shadow: 0 4px 12px rgba(192,21,42,0.25);
    }

    .btn-logout {
      background: none;
      border: 1px solid var(--border);
      color: var(--text-muted);
      font-family: var(--font-mono);
      font-size: 0.65rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 9px 14px;
      border-radius: 4px;
      cursor: pointer;
      width: 100%;
      transition: border-color 0.18s, color 0.18s, background 0.18s;
      text-decoration: none;
      display: block;
      text-align: center;
    }
    .btn-logout:hover {
      border-color: var(--crimson);
      color: var(--crimson);
      background: var(--crimson-light);
    }

    /* =============================================
       ADD CAMP FORM
    ============================================= */
    .add-camp-form {
      background: var(--bg-card);
      border: 1px solid var(--border-card);
      border-radius: 8px;
      padding: 24px;
      margin-bottom: 24px;
      box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }

    .add-camp-form-title {
      font-family: var(--font-display);
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--text-head);
      margin-bottom: 20px;
      padding-bottom: 14px;
      border-bottom: 1px solid var(--border);
    }

    .form-label {
      display: block;
      font-family: var(--font-mono);
      font-size: 0.6rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--text-muted);
      margin-bottom: 6px;
    }

    .form-input, .form-select, .form-textarea {
      width: 100%;
      background: var(--bg-input);
      border: 1.5px solid var(--border);
      border-radius: 4px;
      padding: 10px 13px;
      color: var(--text-head);
      font-family: var(--font-ui);
      font-size: 0.87rem;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      appearance: none;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
      border-color: var(--crimson);
      box-shadow: 0 0 0 3px rgba(192,21,42,0.08);
    }
    .form-input::placeholder, .form-textarea::placeholder { color: var(--text-faint); }
    .form-select option { background: #fff; color: var(--text-head); }
    .form-textarea { resize: vertical; min-height: 88px; }

    .form-row-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 14px;
    }
    .form-group { margin-bottom: 14px; }

    /* =============================================
       EMPTY STATE
    ============================================= */
    .empty-state {
      text-align: center;
      padding: 56px 20px;
    }
    .empty-state p {
      font-family: var(--font-mono);
      font-size: 0.76rem;
      letter-spacing: 0.1em;
      color: var(--text-faint);
    }

    /* =============================================
       MESSAGE CARDS
    ============================================= */
    .message-card {
      background: var(--bg-card);
      border: 1px solid var(--border-card);
      border-radius: 6px;
      padding: 18px 20px;
      margin-bottom: 10px;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .message-card:hover {
      border-color: rgba(192,21,42,0.2);
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .message-card-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 10px;
      gap: 12px;
    }
    .message-card-sender strong {
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--text-head);
    }
    .message-card-sender span {
      font-family: var(--font-mono);
      font-size: 0.67rem;
      color: var(--text-muted);
      display: block;
      margin-top: 2px;
    }
    .message-card-subject {
      font-size: 0.87rem;
      font-weight: 500;
      color: var(--text-body);
      margin-bottom: 6px;
    }
    .message-card-body {
      font-size: 0.83rem;
      line-height: 1.65;
      color: var(--text-muted);
    }
    .message-card-date {
      font-family: var(--font-mono);
      font-size: 0.61rem;
      letter-spacing: 0.08em;
      color: var(--text-faint);
      white-space: nowrap;
      background: var(--bg-page);
      padding: 3px 8px;
      border-radius: 3px;
      border: 1px solid var(--border);
    }

    /* =============================================
       TOAST
    ============================================= */
    #toast {
      position: fixed;
      bottom: 24px; right: 24px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-left: 3px solid var(--crimson);
      padding: 14px 18px;
      border-radius: 6px;
      z-index: 9999;
      font-size: 0.85rem;
      color: var(--text-head);
      max-width: 310px;
      opacity: 0;
      transform: translateY(12px);
      transition: all 0.35s var(--ease);
      pointer-events: none;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }
    #toast.show { opacity: 1; transform: translateY(0); }
    #toast.error   { border-left-color: #e53e3e; }
    #toast.success { border-left-color: #38a169; }

    /* =============================================
       SCROLLABLE TABLE WRAPPER
    ============================================= */
    .table-scroll { overflow-x: auto; }

    /* =============================================
       MESSAGES PANEL HEADER
    ============================================= */
    .msg-panel-hdr {
      background: var(--bg-card);
      border: 1px solid var(--border-card);
      border-radius: 8px;
      padding: 16px 22px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .msg-panel-hdr-title {
      font-family: var(--font-display);
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--text-head);
    }

    /* =============================================
       RESPONSIVE
    ============================================= */
    @media (max-width: 800px) {
      .sidebar { width: 56px; }
      .sidebar-brand-text,
      .nav-item span,
      .sidebar-admin-badge,
      .nav-section-label,
      .nav-badge { display: none; }
      .nav-item { justify-content: center; padding: 10px; }
      .nav-icon { width: 18px; }
      .main { margin-left: 56px; }
      .stats-grid { grid-template-columns: 1fr 1fr; }
      .form-row-grid { grid-template-columns: 1fr; }
      .page-content { padding: 16px; }
    }
  </style>
</head>
<body>

<div id="toast"></div>

<!-- =============================================
     SIDEBAR
============================================= -->
<aside class="sidebar">

  <div class="sidebar-brand">
    <svg viewBox="0 0 32 32" fill="none">
      <path d="M16 3C16 3 6 13.5 6 20C6 25.5 10.5 30 16 30C21.5 30 26 25.5 26 20C26 13.5 16 3 16 3Z" fill="url(#sdg)"/>
      <defs>
        <linearGradient id="sdg" x1="6" y1="3" x2="26" y2="30" gradientUnits="userSpaceOnUse">
          <stop offset="0%" stop-color="#E8203A"/>
          <stop offset="100%" stop-color="#8B000F"/>
        </linearGradient>
      </defs>
    </svg>
    <span class="sidebar-brand-text">Blood<span>Life</span></span>
  </div>

  <div class="sidebar-admin-badge">
    <div class="label">Administrator</div>
    <div class="name" id="adminName">Admin</div>
  </div>

  <nav class="sidebar-nav">

    <div class="nav-section-label">Overview</div>
    <button class="nav-item active" onclick="showPanel('dashboard', this)">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
        <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
      </svg>
      <span>Dashboard</span>
    </button>

    <div class="nav-section-label">Donors</div>
    <button class="nav-item" onclick="showPanel('pending', this)">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="9" cy="7" r="4"/><path d="M3 21v-1a6 6 0 0 1 12 0v1"/>
        <line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/>
      </svg>
      <span>Pending Donors</span>
      <span class="nav-badge" id="pendingBadge">0</span>
    </button>

    <div class="nav-section-label">Requests</div>
    <button class="nav-item" onclick="showPanel('requests', this)">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
      </svg>
      <span>Blood Requests</span>
    </button>

    <div class="nav-section-label">Camps</div>
    <button class="nav-item" onclick="showPanel('camps', this)">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
        <polyline points="9 22 9 12 15 12 15 22"/>
      </svg>
      <span>Manage Camps</span>
    </button>

    <div class="nav-section-label">Communication</div>
    <button class="nav-item" onclick="showPanel('messages', this)">
      <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
      </svg>
      <span>Messages</span>
    </button>

  </nav>

  <div class="sidebar-footer">
    <a href="logout.php" class="btn-logout">→ Logout</a>
  </div>

</aside>

<!-- =============================================
     MAIN
============================================= -->
<main class="main">

  <!-- Top bar -->
  <div class="topbar">
    <div class="topbar-title" id="pageTitle">Dashboard</div>
    <div class="topbar-right">
      <div class="topbar-time" id="liveClock">—</div>
      <a href="index.html"
         style="font-family:var(--font-mono);font-size:0.63rem;letter-spacing:0.1em;text-transform:uppercase;
                color:var(--text-muted);text-decoration:none;border:1px solid var(--border);
                padding:7px 13px;border-radius:4px;transition:color .2s,border-color .2s;background:var(--bg-page);"
         onmouseover="this.style.color='var(--crimson)';this.style.borderColor='rgba(192,21,42,0.3)'"
         onmouseout="this.style.color='var(--text-muted)';this.style.borderColor='var(--border)'">
        ← Back to Site
      </a>
    </div>
  </div>

  <div class="page-content">

    <!-- ── DASHBOARD OVERVIEW ── -->
    <div class="panel active" id="panel-dashboard">
      <div class="stats-grid" id="statsGrid">
        <!-- injected by JS -->
      </div>
    </div>

    <!-- ── PENDING DONORS ── -->
    <div class="panel" id="panel-pending">
      <div class="table-card">
        <div class="table-card-header">
          <div class="table-card-title">Pending Donor Verification</div>
          <button class="btn-primary-sm" onclick="loadPendingDonors()">↻ Refresh</button>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Blood Group</th>
                <th>Contact</th>
                <th>Location</th>
                <th>Registered</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="pendingDonorsTbody">
              <tr><td colspan="6"><div class="empty-state"><p>Loading…</p></div></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ── BLOOD REQUESTS ── -->
    <div class="panel" id="panel-requests">
      <div class="table-card">
        <div class="table-card-header">
          <div class="table-card-title">All Blood Requests</div>
          <button class="btn-primary-sm" onclick="loadRequests()">↻ Refresh</button>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Entity</th>
                <th>Blood Group</th>
                <th>Qty</th>
                <th>Location</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Matched Donor</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="requestsTbody">
              <tr><td colspan="9"><div class="empty-state"><p>Loading…</p></div></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ── CAMPS ── -->
    <div class="panel" id="panel-camps">

      <div class="add-camp-form">
        <div class="add-camp-form-title">Add New Camp</div>
        <form id="addCampForm" onsubmit="addCamp(event)" enctype="multipart/form-data">
          <div class="form-row-grid">
            <div class="form-group">
              <label class="form-label">Camp Title</label>
              <input type="text" class="form-input" name="title" placeholder="e.g. City Blood Drive 2025" required>
            </div>
            <div class="form-group">
              <label class="form-label">Date</label>
              <input type="date" class="form-input" name="date" required>
            </div>
            <div class="form-group">
              <label class="form-label">Location</label>
              <input type="text" class="form-input" name="location" placeholder="Venue & city" required>
            </div>
            <div class="form-group">
              <label class="form-label">Photo (optional)</label>
              <input type="file" class="form-input" name="photo" accept="image/*" style="padding:8px;">
            </div>
            <div class="form-group" style="grid-column:1/-1;">
              <label class="form-label">Description</label>
              <textarea class="form-textarea" name="description" placeholder="Details about the camp…" required></textarea>
            </div>
          </div>
          <button type="submit" class="btn-primary-sm">+ Add Camp</button>
        </form>
      </div>

      <div class="table-card">
        <div class="table-card-header">
          <div class="table-card-title">All Camps</div>
          <button class="btn-primary-sm" onclick="loadCamps()">↻ Refresh</button>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Location</th>
                <th>Registrations</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody id="campsTbody">
              <tr><td colspan="5"><div class="empty-state"><p>Loading…</p></div></td></tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <!-- ── MESSAGES ── -->
    <div class="panel" id="panel-messages">
      <div class="msg-panel-hdr">
        <div class="msg-panel-hdr-title">Contact Messages</div>
        <button class="btn-primary-sm" onclick="loadMessages()">↻ Refresh</button>
      </div>
      <div id="messagesList"></div>
    </div>

  </div><!-- /page-content -->

</main><!-- /main -->

<!-- =============================================
     JAVASCRIPT
============================================= -->
<script>

/* ── CLOCK ── */
function updateClock() {
  document.getElementById('liveClock').textContent =
    new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
}
updateClock();
setInterval(updateClock, 30000);

/* ── PANEL NAV ── */
const panelTitles = {
  dashboard: 'Dashboard',
  pending:   'Pending Donors',
  requests:  'Blood Requests',
  camps:     'Manage Camps',
  messages:  'Messages'
};

function showPanel(id, btn) {
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('panel-' + id).classList.add('active');
  if (btn) btn.classList.add('active');
  document.getElementById('pageTitle').textContent = panelTitles[id] || id;
  const loaders = { pending: loadPendingDonors, requests: loadRequests, camps: loadCamps, messages: loadMessages };
  if (loaders[id]) loaders[id]();
}

/* ── TOAST ── */
function showToast(msg, type = 'success') {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = 'show ' + type;
  clearTimeout(t._t);
  t._t = setTimeout(() => { t.className = ''; }, 4000);
}

/* ── API HELPER ── */
async function api(action, body = null) {
  const opts = { method: body ? 'POST' : 'GET' };
  if (body) opts.body = body instanceof FormData ? body : new URLSearchParams(body);
  const res = await fetch(`api.php?action=${action}`, opts);
  return res.json();
}

/* ── ESCAPE HTML ── */
function esc(s) {
  if (!s) return '';
  return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

/* ── DASHBOARD STATS ── */
async function loadDashboard() {
  const json = await api('getDashboardStats');
  if (!json.success) return;
  const d = json.data;
  document.getElementById('pendingBadge').textContent = d.pending_donors;

  const cards = [
    { label: 'Verified Donors',    value: d.total_donors,     sub: 'Ready to donate',     color: '#16a34a' },
    { label: 'Pending Verification',value: d.pending_donors,  sub: 'Awaiting review',     color: '#d97706' },
    { label: 'Pending Requests',   value: d.pending_requests, sub: 'Need matching',        color: '#C0152A' },
    { label: 'Matched Requests',   value: d.matched_requests, sub: 'Successfully paired',  color: '#16a34a' },
    { label: 'Active Camps',       value: d.active_camps,     sub: 'Upcoming events',      color: '#2563eb' },
    { label: 'Total Messages',     value: d.total_messages,   sub: 'Contact inquiries',    color: '#7c3aed' },
  ];

  document.getElementById('statsGrid').innerHTML = cards.map(c => `
    <div class="stat-card" style="--accent-color:${c.color};">
      <div class="stat-card-label">${c.label}</div>
      <div class="stat-card-value">${c.value}</div>
      <div class="stat-card-sub">${c.sub}</div>
    </div>`).join('');
}

/* ── PENDING DONORS ── */
async function loadPendingDonors() {
  const tbody = document.getElementById('pendingDonorsTbody');
  tbody.innerHTML = '<tr><td colspan="6"><div class="empty-state"><p>Loading…</p></div></td></tr>';
  const json = await api('getPendingDonors');
  if (!json.success || !json.data.length) {
    tbody.innerHTML = '<tr><td colspan="6"><div class="empty-state"><p>No pending donors.</p></div></td></tr>';
    return;
  }
  tbody.innerHTML = json.data.map(d => `
    <tr>
      <td><strong style="color:var(--text-head);">${esc(d.name)}</strong></td>
      <td><span class="status-badge badge-pending">${d.blood_group}</span></td>
      <td class="td-mono">${esc(d.contact)}</td>
      <td>${esc(d.location)}</td>
      <td class="td-mono">${new Date(d.created_at).toLocaleDateString('en-IN')}</td>
      <td style="display:flex;gap:8px;flex-wrap:wrap;">
        <button class="btn btn-verify" onclick="verifyDonor(${d.id}, this)">✓ Verify</button>
        <button class="btn btn-reject" onclick="rejectDonor(${d.id}, this)">✕ Reject</button>
      </td>
    </tr>`).join('');
}

async function verifyDonor(id, btn) {
  btn.textContent = '…'; btn.disabled = true;
  const json = await api('verifyDonor', { donor_id: id });
  if (json.success) { showToast('Donor verified and notified by email.', 'success'); loadPendingDonors(); loadDashboard(); }
  else { showToast(json.message || 'Failed', 'error'); btn.textContent = '✓ Verify'; btn.disabled = false; }
}

async function rejectDonor(id, btn) {
  if (!confirm('Remove this donor application?')) return;
  btn.textContent = '…'; btn.disabled = true;
  const json = await api('rejectDonor', { donor_id: id });
  if (json.success) { showToast('Donor application removed.', 'success'); loadPendingDonors(); loadDashboard(); }
  else { showToast(json.message || 'Failed', 'error'); btn.textContent = '✕ Reject'; btn.disabled = false; }
}

/* ── BLOOD REQUESTS ── */
async function loadRequests() {
  const tbody = document.getElementById('requestsTbody');
  tbody.innerHTML = '<tr><td colspan="9"><div class="empty-state"><p>Loading…</p></div></td></tr>';
  const json = await api('getAllRequests');
  if (!json.success || !json.data.length) {
    tbody.innerHTML = '<tr><td colspan="9"><div class="empty-state"><p>No requests found.</p></div></td></tr>';
    return;
  }
  tbody.innerHTML = json.data.map(r => {
    const cls = r.status === 'Matched' ? 'badge-matched' : r.status === 'Unmatched' ? 'badge-unmatched' : 'badge-pending';
    return `<tr>
      <td><strong style="color:var(--text-head);">${esc(r.entity)}</strong></td>
      <td><span class="status-badge badge-pending">${r.blood_group}</span></td>
      <td class="td-mono">${r.quantity}</td>
      <td>${esc(r.location)}</td>
      <td class="td-mono">${esc(r.contact || r.email)}</td>
      <td><span class="status-badge ${cls}">${r.status}</span></td>
      <td class="td-mono">${r.matched_donor_name ? esc(r.matched_donor_name) : '—'}</td>
      <td class="td-mono">${new Date(r.created_at).toLocaleDateString('en-IN')}</td>
      <td>${r.status === 'Pending' ? `<button class="btn btn-match" onclick="matchRequest(${r.id},this)">Match</button>` : '—'}</td>
    </tr>`;
  }).join('');
}

async function matchRequest(id, btn) {
  btn.textContent = '…'; btn.disabled = true;
  const json = await api('matchRequest', { request_id: id });
  showToast(json.message || (json.success ? 'Matched!' : 'No donor available'), json.success ? 'success' : 'error');
  loadRequests();
}

/* ── CAMPS ── */
async function loadCamps() {
  const tbody = document.getElementById('campsTbody');
  tbody.innerHTML = '<tr><td colspan="5"><div class="empty-state"><p>Loading…</p></div></td></tr>';
  const json = await api('getCamps');
  if (!json.success || !json.data.length) {
    tbody.innerHTML = '<tr><td colspan="5"><div class="empty-state"><p>No camps found.</p></div></td></tr>';
    return;
  }
  tbody.innerHTML = json.data.map(c => `
    <tr>
      <td><strong style="color:var(--text-head);">${esc(c.title)}</strong></td>
      <td class="td-mono">${new Date(c.date).toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'})}</td>
      <td>${esc(c.location)}</td>
      <td><button class="btn btn-match" onclick="viewRegistrations(${c.id},'${esc(c.title)}')">View Registrations</button></td>
      <td><button class="btn btn-danger" onclick="removeCamp(${c.id},this)">Remove</button></td>
    </tr>`).join('');
}

async function addCamp(e) {
  e.preventDefault();
  const btn = e.target.querySelector('button[type=submit]');
  btn.textContent = 'Adding…'; btn.disabled = true;
  try {
    const res = await fetch('api.php?action=addCamp', { method: 'POST', body: new FormData(e.target) });
    const json = await res.json();
    if (json.success) { showToast('Camp added successfully.', 'success'); e.target.reset(); loadCamps(); }
    else showToast(json.message || 'Failed to add camp.', 'error');
  } catch { showToast('Network error.', 'error'); }
  btn.textContent = '+ Add Camp'; btn.disabled = false;
}

async function removeCamp(id, btn) {
  if (!confirm('Remove this camp? This cannot be undone.')) return;
  btn.textContent = '…'; btn.disabled = true;
  const json = await api('removeCamp', { camp_id: id });
  if (json.success) { showToast('Camp removed.', 'success'); loadCamps(); }
  else { showToast(json.message || 'Failed', 'error'); btn.textContent = 'Remove'; btn.disabled = false; }
}

async function viewRegistrations(campId, campTitle) {
  const json = await api('getCampRegistrations&camp_id=' + campId);
  if (!json.success) { showToast('Failed to load registrations', 'error'); return; }

  const rows = json.data.length
    ? json.data.map(r => `<tr>
        <td style="color:var(--text-head);font-weight:500;">${esc(r.name)}</td>
        <td class="td-mono">${esc(r.email)}</td>
        <td class="td-mono">${esc(r.phone)}</td>
        <td><span class="status-badge badge-pending">${r.blood_group}</span></td>
        <td class="td-mono">${r.age}</td>
      </tr>`).join('')
    : '<tr><td colspan="5"><div class="empty-state"><p>No registrations yet.</p></div></td></tr>';

  const overlay = document.createElement('div');
  overlay.style.cssText = `position:fixed;inset:0;background:rgba(0,0,0,0.3);z-index:9990;
    display:flex;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(4px);`;
  overlay.innerHTML = `
    <div style="background:#fff;border:1px solid var(--border);border-radius:10px;width:100%;
                max-width:680px;max-height:85vh;overflow:auto;box-shadow:0 20px 50px rgba(0,0,0,0.12);">
      <div style="padding:18px 22px;border-bottom:1px solid var(--border);display:flex;
                  justify-content:space-between;align-items:center;position:sticky;top:0;background:#fff;z-index:1;">
        <div style="font-family:var(--font-display);font-size:1.15rem;font-weight:600;color:var(--text-head);">
          Registrations — ${esc(campTitle)}
        </div>
        <button onclick="this.closest('[style]').remove()"
                style="background:var(--bg-page);border:1px solid var(--border);color:var(--text-muted);
                       font-size:1rem;cursor:pointer;padding:5px 10px;border-radius:4px;">✕</button>
      </div>
      <div style="overflow-x:auto;">
        <table>
          <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Blood</th><th>Age</th></tr></thead>
          <tbody>${rows}</tbody>
        </table>
      </div>
    </div>`;
  document.body.appendChild(overlay);
  overlay.addEventListener('click', e => { if (e.target === overlay) overlay.remove(); });
}

/* ── MESSAGES ── */
async function loadMessages() {
  const el = document.getElementById('messagesList');
  el.innerHTML = '<div class="empty-state"><p>Loading…</p></div>';
  const json = await api('getContactMessages');
  if (!json.success || !json.data.length) {
    el.innerHTML = '<div class="empty-state"><p>No messages yet.</p></div>';
    return;
  }
  el.innerHTML = json.data.map(m => `
    <div class="message-card">
      <div class="message-card-header">
        <div class="message-card-sender">
          <strong>${esc(m.name)}</strong>
          <span>${esc(m.email)}</span>
        </div>
        <div class="message-card-date">
          ${new Date(m.created_at).toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'})}
        </div>
      </div>
      <div class="message-card-subject">Subject: ${esc(m.subject)}</div>
      <div class="message-card-body">${esc(m.message)}</div>
    </div>`).join('');
}

/* ── INIT ── */
document.addEventListener('DOMContentLoaded', loadDashboard);
</script>

</body>
</html>