@extends('frontend.layouts.app')
@section('title', 'Application')
@section('content')

{{-- Import Google Fonts --}}
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">

<style>
  :root {
    --bg: #0a0c10;
    --surface: #111318;
    --surface-2: #181c24;
    --border: rgba(255,255,255,0.07);
    --border-active: rgba(99,179,237,0.45);
    --accent: #63b3ed;
    --accent-2: #4fd1c5;
    --accent-glow: rgba(99,179,237,0.15);
    --text-primary: #f0f4ff;
    --text-secondary: #8896b0;
    --text-muted: #4a5568;
    --error: #fc8181;
    --success: #68d391;
    --step-active: #63b3ed;
    --step-done: #4fd1c5;
    --step-inactive: #2d3748;
    --radius: 12px;
    --radius-sm: 8px;
    --font-display: 'Syne', sans-serif;
    --font-body: 'DM Sans', sans-serif;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--bg);
    color: var(--text-primary);
    font-family: var(--font-body);
    min-height: 100vh;
    font-size: 14px;
    line-height: 1.6;
  }

  /* ── Background atmosphere ── */
  .app-shell {
    min-height: 100vh;
    background:
      radial-gradient(ellipse 80% 50% at 20% -10%, rgba(99,179,237,0.08) 0%, transparent 60%),
      radial-gradient(ellipse 60% 40% at 80% 110%, rgba(79,209,197,0.06) 0%, transparent 55%),
      var(--bg);
    padding: 0 0 80px;
  }

  /* ── Breadcrumb ── */
  .breadcrumb-bar {
    background: rgba(17,19,24,0.9);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border);
    padding: 14px 0;
    position: sticky;
    top: 0;
    z-index: 50;
  }
  .breadcrumb-inner {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--text-secondary);
  }
  .breadcrumb-inner a { color: var(--text-secondary); text-decoration: none; transition: color .2s; }
  .breadcrumb-inner a:hover { color: var(--accent); }
  .breadcrumb-inner .sep { color: var(--text-muted); }
  .breadcrumb-inner .current { color: var(--accent); font-weight: 500; }

  /* ── Page header ── */
  .page-header {
    max-width: 900px;
    margin: 48px auto 0;
    padding: 0 24px;
  }
  .ref-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(99,179,237,0.08);
    border: 1px solid rgba(99,179,237,0.2);
    border-radius: 100px;
    padding: 4px 12px;
    font-size: 11px;
    color: var(--accent);
    font-weight: 500;
    letter-spacing: 0.03em;
    margin-bottom: 20px;
  }
  .ref-badge svg { width: 12px; height: 12px; opacity: 0.7; }
  .page-title {
    font-family: var(--font-display);
    font-size: clamp(26px, 4vw, 38px);
    font-weight: 800;
    letter-spacing: -0.02em;
    background: linear-gradient(135deg, #f0f4ff 0%, #63b3ed 60%, #4fd1c5 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
  }
  .page-subtitle {
    color: var(--text-secondary);
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .page-subtitle a { color: var(--accent); text-decoration: none; }

  /* ── Step progress ── */
  .stepper-wrap {
    max-width: 900px;
    margin: 36px auto 0;
    padding: 0 24px;
  }
  .stepper {
    display: flex;
    align-items: center;
    gap: 0;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 6px;
    overflow-x: auto;
    scrollbar-width: none;
  }
  .stepper::-webkit-scrollbar { display: none; }
  .step-item {
    flex: 1;
    min-width: 140px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: all .25s ease;
    position: relative;
  }
  .step-item.active {
    background: rgba(99,179,237,0.1);
    border: 1px solid rgba(99,179,237,0.25);
  }
  .step-item.done { cursor: pointer; }
  .step-num {
    width: 28px; height: 28px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px;
    font-weight: 700;
    flex-shrink: 0;
    font-family: var(--font-display);
    transition: all .25s;
  }
  .step-item .step-num { background: var(--step-inactive); color: var(--text-muted); }
  .step-item.active .step-num { background: var(--accent); color: #0a0c10; }
  .step-item.done .step-num { background: var(--step-done); color: #0a0c10; }
  .step-label { font-size: 11px; line-height: 1.3; }
  .step-label .step-n { color: var(--text-muted); font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; }
  .step-label .step-name { font-weight: 500; color: var(--text-secondary); }
  .step-item.active .step-label .step-name { color: var(--text-primary); }
  .step-divider { width: 1px; height: 28px; background: var(--border); flex-shrink: 0; }

  /* ── Main form card ── */
  .form-card {
    max-width: 900px;
    margin: 24px auto 0;
    padding: 0 24px;
  }
  .form-panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
  }
  .panel-header {
    padding: 28px 32px 24px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .panel-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    background: var(--accent-glow);
    border: 1px solid rgba(99,179,237,0.2);
  }
  .panel-icon svg { width: 20px; height: 20px; color: var(--accent); }
  .panel-title {
    font-family: var(--font-display);
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
  }
  .panel-desc { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }

  .panel-body { padding: 32px; }

  /* ── Section blocks ── */
  .form-section {
    margin-bottom: 40px;
  }
  .form-section:last-child { margin-bottom: 0; }
  .section-label {
    font-family: var(--font-display);
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--accent);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, rgba(99,179,237,0.3) 0%, transparent 100%);
  }

  /* ── Grid ── */
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
  .col-full { grid-column: 1 / -1; }

  @media (max-width: 640px) {
    .grid-2, .grid-3 { grid-template-columns: 1fr; }
    .panel-body { padding: 20px; }
    .panel-header { padding: 20px; }
    .step-item { min-width: 110px; }
  }

  /* ── Inputs ── */
  .field { display: flex; flex-direction: column; gap: 6px; }
  .field label {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
    letter-spacing: 0.02em;
  }
  .field label .req {
    color: var(--accent);
    margin-left: 2px;
  }
  .field input,
  .field select,
  .field textarea {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    color: var(--text-primary);
    font-family: var(--font-body);
    font-size: 13px;
    padding: 10px 14px;
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
    width: 100%;
    -webkit-appearance: none;
    appearance: none;
  }
  .field select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238896b0' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
    padding-right: 36px;
  }
  .field input:focus,
  .field select:focus,
  .field textarea:focus {
    border-color: var(--border-active);
    background: rgba(24,28,36,0.9);
    box-shadow: 0 0 0 3px var(--accent-glow);
  }
  .field input::placeholder { color: var(--text-muted); }
  .field input[type="date"] { color-scheme: dark; }

  /* ── Radio / Toggle group ── */
  .radio-group { display: flex; flex-wrap: wrap; gap: 8px; }
  .radio-pill {
    display: flex; align-items: center; gap: 7px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 100px;
    padding: 7px 14px;
    cursor: pointer;
    transition: all .2s;
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
    user-select: none;
  }
  .radio-pill input { display: none; }
  .radio-pill:hover { border-color: rgba(99,179,237,0.3); color: var(--text-primary); }
  .radio-pill.selected {
    background: rgba(99,179,237,0.12);
    border-color: rgba(99,179,237,0.45);
    color: var(--accent);
  }
  .radio-pill .dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--text-muted);
    transition: background .2s;
  }
  .radio-pill.selected .dot { background: var(--accent); }

  /* ── Checkbox ── */
  .check-row {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 12px 14px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: border-color .2s;
    user-select: none;
  }
  .check-row:hover { border-color: rgba(99,179,237,0.3); }
  .check-row input[type="checkbox"] { display: none; }
  .check-box {
    width: 18px; height: 18px; min-width: 18px;
    border-radius: 5px;
    border: 1.5px solid var(--text-muted);
    background: transparent;
    display: flex; align-items: center; justify-content: center;
    transition: all .2s;
    margin-top: 1px;
  }
  .check-row.checked .check-box {
    background: var(--accent);
    border-color: var(--accent);
  }
  .check-box svg { width: 11px; height: 11px; color: #0a0c10; display: none; }
  .check-row.checked .check-box svg { display: block; }
  .check-text { font-size: 13px; color: var(--text-secondary); }
  .check-text strong { color: var(--text-primary); display: block; font-size: 13px; font-weight: 500; }

  /* ── Toggle ── */
  .toggle-field { display: flex; align-items: center; justify-content: space-between; padding: 12px 0; }
  .toggle-field .toggle-label { font-size: 13px; color: var(--text-secondary); font-weight: 400; }
  .toggle-field .toggle-label strong { color: var(--text-primary); display: block; font-weight: 500; }
  .toggle-switch { position: relative; width: 40px; height: 22px; flex-shrink: 0; }
  .toggle-switch input { display: none; }
  .toggle-track {
    position: absolute; inset: 0;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 100px;
    cursor: pointer;
    transition: all .25s;
  }
  .toggle-thumb {
    position: absolute;
    top: 3px; left: 3px;
    width: 14px; height: 14px;
    background: var(--text-muted);
    border-radius: 50%;
    transition: all .25s;
    pointer-events: none;
  }
  .toggle-switch input:checked ~ .toggle-track { background: rgba(99,179,237,0.2); border-color: rgba(99,179,237,0.5); }
  .toggle-switch input:checked ~ .toggle-thumb { left: 21px; background: var(--accent); }

  /* ── Info box ── */
  .info-box {
    background: rgba(99,179,237,0.06);
    border: 1px solid rgba(99,179,237,0.15);
    border-radius: var(--radius-sm);
    padding: 12px 16px;
    font-size: 12px;
    color: var(--text-secondary);
    display: flex; gap: 10px; align-items: flex-start;
  }
  .info-box svg { width: 15px; height: 15px; color: var(--accent); flex-shrink: 0; margin-top: 1px; }

  /* ── Course card ── */
  .course-card {
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    margin-top: 16px;
    transition: border-color .2s;
  }
  .course-card:hover { border-color: rgba(99,179,237,0.3); }
  .course-card-header {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 16px;
    margin-bottom: 16px;
  }
  .course-code {
    font-family: var(--font-display);
    font-size: 13px;
    font-weight: 700;
    color: var(--accent);
    margin-bottom: 3px;
  }
  .course-name { font-size: 14px; font-weight: 500; color: var(--text-primary); }
  .course-fee {
    background: rgba(79,209,197,0.1);
    border: 1px solid rgba(79,209,197,0.25);
    border-radius: 8px;
    padding: 6px 12px;
    text-align: right;
    flex-shrink: 0;
  }
  .course-fee .fee-label { font-size: 10px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; }
  .course-fee .fee-amount { font-family: var(--font-display); font-size: 18px; font-weight: 700; color: var(--accent-2); }
  .unit-list { list-style: none; display: flex; flex-direction: column; gap: 6px; }
  .unit-list li {
    display: flex; align-items: center; gap: 8px;
    font-size: 12px; color: var(--text-secondary);
  }
  .unit-list li::before {
    content: '';
    width: 4px; height: 4px;
    border-radius: 50%;
    background: var(--accent);
    flex-shrink: 0;
  }

  /* ── Collapsible section ── */
  .collapsible-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 0;
    cursor: pointer;
    border-bottom: 1px solid var(--border);
  }
  .collapsible-header:first-child { border-top: none; }
  .collapsible-title { font-weight: 500; font-size: 13px; color: var(--text-primary); }
  .collapsible-icon {
    width: 24px; height: 24px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 6px;
    background: var(--surface-2);
    transition: transform .25s, background .2s;
  }
  .collapsible-icon svg { width: 14px; height: 14px; color: var(--text-secondary); }
  .collapsible.open .collapsible-icon { transform: rotate(180deg); background: rgba(99,179,237,0.1); }
  .collapsible-body { padding: 16px 0; display: none; }
  .collapsible.open .collapsible-body { display: block; }

  /* ── Navigation buttons ── */
  .form-nav {
    padding: 24px 32px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 22px;
    border-radius: var(--radius-sm);
    font-family: var(--font-body);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all .2s;
    text-decoration: none;
    letter-spacing: 0.01em;
    white-space: nowrap;
  }
  .btn-ghost {
    background: transparent;
    color: var(--text-secondary);
    border: 1px solid var(--border);
  }
  .btn-ghost:hover { border-color: rgba(255,255,255,0.15); color: var(--text-primary); }
  .btn-primary {
    background: var(--accent);
    color: #0a0c10;
    box-shadow: 0 4px 15px rgba(99,179,237,0.25);
  }
  .btn-primary:hover { background: #90cdf4; box-shadow: 0 6px 20px rgba(99,179,237,0.35); transform: translateY(-1px); }
  .btn-primary:active { transform: translateY(0); }
  .btn-submit {
    background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%);
    color: #0a0c10;
    box-shadow: 0 4px 20px rgba(99,179,237,0.3);
  }
  .btn-submit:hover { box-shadow: 0 6px 28px rgba(99,179,237,0.45); transform: translateY(-1px); }
  .btn-save {
    background: transparent;
    color: var(--text-secondary);
    font-size: 12px;
    padding: 8px 14px;
  }
  .btn-save:hover { color: var(--text-primary); }
  .btn-add {
    background: rgba(99,179,237,0.08);
    border: 1px dashed rgba(99,179,237,0.3);
    color: var(--accent);
    width: 100%;
    justify-content: center;
    margin-top: 12px;
    padding: 12px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all .2s;
  }
  .btn-add:hover { background: rgba(99,179,237,0.14); border-color: rgba(99,179,237,0.5); }
  .btn svg { width: 16px; height: 16px; }

  /* ── Step panels ── */
  .step-panel { display: none; }
  .step-panel.active { display: block; }

  /* ── Divider ── */
  .h-divider { height: 1px; background: var(--border); margin: 24px 0; }

  /* ── Notification / AJAX console overlay ── */
  .ajax-console {
    position: fixed;
    bottom: 24px; right: 24px;
    width: 380px;
    max-height: 320px;
    background: rgba(10,12,16,0.95);
    backdrop-filter: blur(20px);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    z-index: 999;
    display: none;
    flex-direction: column;
    box-shadow: 0 25px 60px rgba(0,0,0,0.6);
    animation: slideUp .3s ease;
  }
  .ajax-console.show { display: flex; }
  @keyframes slideUp { from { opacity:0; transform: translateY(20px); } to { opacity:1; transform: translateY(0); } }
  .console-header {
    padding: 10px 14px;
    display: flex; align-items: center; justify-content: space-between;
    background: var(--surface-2);
    border-bottom: 1px solid var(--border);
  }
  .console-header .console-title {
    font-size: 11px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 0.08em; color: var(--accent);
    display: flex; align-items: center; gap: 6px;
  }
  .console-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--accent); animation: pulse 1.5s infinite; }
  @keyframes pulse { 0%,100% { opacity:1; } 50% { opacity:0.3; } }
  .console-close { background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 16px; padding: 2px 6px; border-radius: 4px; }
  .console-close:hover { color: var(--text-primary); background: rgba(255,255,255,0.05); }
  .console-body { overflow-y: auto; padding: 12px 14px; flex: 1; font-size: 11px; font-family: 'SF Mono', 'Fira Code', monospace; }
  .console-body::-webkit-scrollbar { width: 4px; }
  .console-body::-webkit-scrollbar-track { background: transparent; }
  .console-body::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }
  .console-entry { margin-bottom: 6px; }
  .console-key { color: var(--accent-2); }
  .console-val { color: var(--text-secondary); }
  .console-str { color: #f6ad55; }
  .console-meta { color: var(--text-muted); font-size: 10px; margin-bottom: 8px; }

  /* ── Toast ── */
  .toast {
    position: fixed; top: 24px; right: 24px;
    background: rgba(17,19,24,0.97);
    border: 1px solid rgba(104,211,145,0.3);
    border-radius: var(--radius-sm);
    padding: 12px 16px;
    display: flex; align-items: center; gap: 10px;
    font-size: 13px; color: var(--text-primary);
    z-index: 1000; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    transform: translateX(120%);
    transition: transform .35s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  .toast.show { transform: translateX(0); }
  .toast-icon { width: 24px; height: 24px; border-radius: 50%; background: rgba(104,211,145,0.15); display: flex; align-items: center; justify-content: center; }
  .toast-icon svg { width: 14px; height: 14px; color: var(--success); }

  /* ── Loading spinner ── */
  .spin { animation: spin .8s linear infinite; }
  @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

  /* ── USI info ── */
  .usi-link { color: var(--accent); text-decoration: none; font-size: 12px; transition: opacity .2s; }
  .usi-link:hover { opacity: 0.8; text-decoration: underline; }
</style>

<div class="app-shell">

  {{-- Breadcrumb --}}
  <div class="breadcrumb-bar">
    <div class="breadcrumb-inner">
      <a href="#">Home</a>
      <span class="sep">›</span>
      <span class="current">Application</span>
    </div>
  </div>

  {{-- Page Header --}}
  <div class="page-header">
    <div class="ref-badge">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      Ref: 0821217482
    </div>
    <h1 class="page-title">Student Online Application</h1>
    <p class="page-subtitle">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
      <a href="mailto:admission@sagarmathacollege.com">admission@sagarmathacollege.com</a>
    </p>
  </div>

  {{-- Stepper --}}
  <div class="stepper-wrap">
    <div class="stepper" id="stepper">
      <div class="step-item active" data-step="1" onclick="goToStep(1)">
        <div class="step-num">1</div>
        <div class="step-label">
          <div class="step-n">Step 01</div>
          <div class="step-name">Personal</div>
        </div>
      </div>
      <div class="step-divider"></div>
      <div class="step-item" data-step="2" onclick="goToStep(2)">
        <div class="step-num">2</div>
        <div class="step-label">
          <div class="step-n">Step 02</div>
          <div class="step-name">Language & Education</div>
        </div>
      </div>
      <div class="step-divider"></div>
      <div class="step-item" data-step="3" onclick="goToStep(3)">
        <div class="step-num">3</div>
        <div class="step-label">
          <div class="step-n">Step 03</div>
          <div class="step-name">Employment</div>
        </div>
      </div>
      <div class="step-divider"></div>
      <div class="step-item" data-step="4" onclick="goToStep(4)">
        <div class="step-num">4</div>
        <div class="step-label">
          <div class="step-n">Step 04</div>
          <div class="step-name">Enrolment</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Form --}}
  <div class="form-card">
    <form id="applicationForm" novalidate>
      @csrf

      {{-- ════════════════════════════════════════
           STEP 1: Personal Information
      ════════════════════════════════════════ --}}
      <div class="step-panel active" id="step-1">
        <div class="form-panel">
          <div class="panel-header">
            <div class="panel-icon">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
            </div>
            <div>
              <div class="panel-title">Student Type & Personal Information</div>
              <div class="panel-desc">Tell us about yourself and your student status</div>
            </div>
          </div>
          <div class="panel-body">

            {{-- Student Type --}}
            <div class="form-section">
              <div class="section-label">Student Type</div>
              <div class="radio-group">
                <label class="radio-pill selected" id="pill-citizen">
                  <input type="radio" name="student_type" value="australian_citizen" checked onchange="updatePills('student_type', this)">
                  <span class="dot"></span> Australian Citizen
                </label>
                <label class="radio-pill" id="pill-pr">
                  <input type="radio" name="student_type" value="permanent_resident" onchange="updatePills('student_type', this)">
                  <span class="dot"></span> Permanent Resident
                </label>
                <label class="radio-pill" id="pill-other">
                  <input type="radio" name="student_type" value="other" onchange="updatePills('student_type', this)">
                  <span class="dot"></span> Other
                </label>
              </div>
            </div>

            <div class="h-divider"></div>

            {{-- Personal Info --}}
            <div class="form-section">
              <div class="section-label">Personal Details</div>
              <div class="grid-2" style="margin-bottom:16px;">
                <div class="field">
                  <label>Title</label>
                  <select name="title">
                    <option value="">Not Specified</option>
                    <option>Mr</option>
                    <option>Mrs</option>
                    <option>Miss</option>
                    <option>Ms</option>
                    <option>Dr</option>
                  </select>
                </div>
                <div class="field">
                  <label>Nickname</label>
                  <input type="text" name="nickname" placeholder="Preferred name">
                </div>
              </div>
              <div class="grid-3" style="margin-bottom:16px;">
                <div class="field">
                  <label>First Name <span class="req">*</span></label>
                  <input type="text" name="first_name" placeholder="First name" required>
                </div>
                <div class="field">
                  <label>Middle Name</label>
                  <input type="text" name="middle_name" placeholder="Middle name">
                </div>
                <div class="field">
                  <label>Family Name <span class="req">*</span></label>
                  <input type="text" name="family_name" placeholder="Family name" required>
                </div>
              </div>
              <div class="grid-3" style="margin-bottom:16px;">
                <div class="field">
                  <label>Gender</label>
                  <select name="gender">
                    <option value="">Select gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other/Not specified</option>
                  </select>
                </div>
                <div class="field">
                  <label>Date of Birth <span class="req">*</span></label>
                  <input type="date" name="date_of_birth" required>
                </div>
                <div class="field">
                  <label>Email <span class="req">*</span></label>
                  <input type="email" name="email" placeholder="your@email.com" required>
                </div>
              </div>
              <div class="grid-2">
                <div class="field">
                  <label>Birthplace (City)</label>
                  <input type="text" name="birthplace_city" placeholder="City of birth">
                </div>
                <div class="field">
                  <label>Country of Birth</label>
                  <select name="country_of_birth">
                    <option value="">-- Please select --</option>
                    <option>Australia</option>
                    <option>India</option>
                    <option>UK</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="h-divider"></div>

            {{-- Nationality & ID --}}
            <div class="form-section">
              <div class="section-label">Identity & Nationality</div>
              <div class="grid-3" style="margin-bottom:16px;">
                <div class="field">
                  <label>Nationality</label>
                  <select name="nationality">
                    <option value="">-- Please select --</option>
                    <option>Australian</option>
                    <option>Indian</option>
                  </select>
                </div>
                <div class="field">
                  <label>Identification No.</label>
                  <input type="text" name="identification_no" placeholder="ID number">
                </div>
                <div class="field">
                  <label>
                    USI – Unique Student Identifier
                    <a href="#" class="usi-link" style="margin-left:6px;">What is USI?</a>
                  </label>
                  <input type="text" name="usi" placeholder="Leave blank if not available">
                </div>
              </div>
              <div class="info-box">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>You can leave USI blank if you don't have it. <a href="#" class="usi-link">Steps to create your USI →</a></span>
              </div>
            </div>

            <div class="h-divider"></div>

            {{-- Contact Details --}}
            <div class="form-section">
              <div class="section-label">Contact Details</div>
              <div class="grid-2" style="margin-bottom:16px;">
                <div class="field">
                  <label>Building / Property Name</label>
                  <input type="text" name="building_name" placeholder="Building or property name">
                </div>
                <div class="field">
                  <label>Flat / Unit Details</label>
                  <input type="text" name="flat_unit" placeholder="Unit number">
                </div>
              </div>
              <div class="grid-2" style="margin-bottom:16px;">
                <div class="field">
                  <label>Street Number <span class="req">*</span></label>
                  <input type="text" name="street_number" placeholder="Street number" required>
                </div>
                <div class="field">
                  <label>Street Name <span class="req">*</span></label>
                  <input type="text" name="street_name" placeholder="Street name" required>
                </div>
              </div>
              <div class="grid-3" style="margin-bottom:16px;">
                <div class="field">
                  <label>City / Town / Suburb <span class="req">*</span></label>
                  <input type="text" name="city" placeholder="Suburb or city" required>
                </div>
                <div class="field">
                  <label>State</label>
                  <select name="state">
                    <option>NSW</option>
                    <option>VIC</option>
                    <option>QLD</option>
                    <option>ACT</option>
                  </select>
                </div>
                <div class="field">
                  <label>Postcode <span class="req">*</span></label>
                  <input type="text" name="postcode" placeholder="Postcode" required>
                </div>
              </div>
              <div class="field" style="margin-bottom:16px;">
                <label>Country</label>
                <select name="country">
                  <option>Australia</option>
                </select>
              </div>
              <div class="grid-3" style="margin-bottom:16px;">
                <div class="field">
                  <label>Primary Contact</label>
                  <input type="tel" name="primary_contact" placeholder="Primary phone">
                </div>
                <div class="field">
                  <label>Alternate Contact</label>
                  <input type="tel" name="alternate_contact" placeholder="Alternate phone">
                </div>
                <div class="field">
                  <label>Mobile Phone <span class="req">*</span></label>
                  <input type="tel" name="mobile_phone" placeholder="Mobile number" required>
                </div>
              </div>

              {{-- Toggle: different mailing address --}}
              <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:var(--radius-sm);padding:4px 14px;margin-bottom:8px;">
                <div class="toggle-field">
                  <div class="toggle-label">
                    <strong>Different Mailing Address?</strong>
                    <span>Use a separate address for mail</span>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" name="different_mailing" id="toggle-mailing">
                    <div class="toggle-track" onclick="toggleSwitch(this)"></div>
                    <div class="toggle-thumb"></div>
                  </label>
                </div>
              </div>
              <div style="background:var(--surface-2);border:1px solid var(--border);border-radius:var(--radius-sm);padding:4px 14px;">
                <div class="toggle-field">
                  <div class="toggle-label">
                    <strong>Overseas / Permanent Address?</strong>
                    <span>Add an overseas or permanent address</span>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" name="overseas_address" id="toggle-overseas">
                    <div class="toggle-track" onclick="toggleSwitch(this)"></div>
                    <div class="toggle-thumb"></div>
                  </label>
                </div>
              </div>
            </div>

          </div>
          <div class="form-nav">
            <button type="button" class="btn btn-ghost btn-save">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
              Save for later
            </button>
            <button type="button" class="btn btn-primary" onclick="nextStep()">
              Continue
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"/></svg>
            </button>
          </div>
        </div>
      </div>

      {{-- ════════════════════════════════════════
           STEP 2: Language & Education
      ════════════════════════════════════════ --}}
      <div class="step-panel" id="step-2">
        <div class="form-panel">
          <div class="panel-header">
            <div class="panel-icon">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 21l5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 016-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 01-3.827-5.802"/></svg>
            </div>
            <div>
              <div class="panel-title">Language, Cultural Diversity & Education</div>
              <div class="panel-desc">Background information to support your enrolment</div>
            </div>
          </div>
          <div class="panel-body">

            {{-- Cultural Diversity --}}
            <div class="form-section">
              <div class="section-label">Cultural Diversity</div>
              <div class="field" style="margin-bottom:16px;">
                <label>Are you of Australian Aboriginal or Torres Strait Islander origin?</label>
                <div class="radio-group" style="margin-top:8px;">
                  <label class="radio-pill selected">
                    <input type="radio" name="aboriginal" value="not_stated" checked onchange="updatePills('aboriginal', this)">
                    <span class="dot"></span> Not stated / Prefer not to say
                  </label>
                  <label class="radio-pill">
                    <input type="radio" name="aboriginal" value="no" onchange="updatePills('aboriginal', this)">
                    <span class="dot"></span> No
                  </label>
                  <label class="radio-pill">
                    <input type="radio" name="aboriginal" value="aboriginal_only" onchange="updatePills('aboriginal', this)">
                    <span class="dot"></span> Yes, only Aboriginal
                  </label>
                  <label class="radio-pill">
                    <input type="radio" name="aboriginal" value="tsi_only" onchange="updatePills('aboriginal', this)">
                    <span class="dot"></span> Yes, only Torres Strait Islander
                  </label>
                  <label class="radio-pill">
                    <input type="radio" name="aboriginal" value="both" onchange="updatePills('aboriginal', this)">
                    <span class="dot"></span> Yes, both
                  </label>
                </div>
              </div>
            </div>

            <div class="h-divider"></div>

            {{-- Language --}}
            <div class="form-section">
              <div class="section-label">Language</div>
              <div class="grid-2" style="margin-bottom:16px;">
                <div class="field">
                  <label>Is English your main language?</label>
                  <div class="radio-group" style="margin-top:8px;">
                    <label class="radio-pill selected">
                      <input type="radio" name="english_main" value="yes" checked onchange="updatePills('english_main', this); toggleMainLang(false)">
                      <span class="dot"></span> Yes
                    </label>
                    <label class="radio-pill">
                      <input type="radio" name="english_main" value="no" onchange="updatePills('english_main', this); toggleMainLang(true)">
                      <span class="dot"></span> No
                    </label>
                  </div>
                </div>
                <div class="field" id="main-lang-field" style="display:none;">
                  <label>Main language spoken at home</label>
                  <select name="main_language">
                    <option value="">-- Please select --</option>
                    <option>Arabic</option>
                    <option>Mandarin</option>
                    <option>English</option>
                  </select>
                </div>
              </div>
              <div class="grid-2" style="margin-bottom:16px;">
                <div class="field">
                  <label>Was English the language of instruction in previous studies?</label>
                  <div class="radio-group" style="margin-top:8px;">
                    <label class="radio-pill selected">
                      <input type="radio" name="english_instruction" value="yes" checked onchange="updatePills('english_instruction', this)">
                      <span class="dot"></span> Yes
                    </label>
                    <label class="radio-pill">
                      <input type="radio" name="english_instruction" value="no" onchange="updatePills('english_instruction', this)">
                      <span class="dot"></span> No
                    </label>
                  </div>
                </div>
                <div class="field">
                  <label>Completed a test of English proficiency?</label>
                  <div class="radio-group" style="margin-top:8px;">
                    <label class="radio-pill selected">
                      <input type="radio" name="english_test" value="yes" checked onchange="updatePills('english_test', this)">
                      <span class="dot"></span> Yes
                    </label>
                    <label class="radio-pill">
                      <input type="radio" name="english_test" value="no" onchange="updatePills('english_test', this)">
                      <span class="dot"></span> No
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <div class="h-divider"></div>

            {{-- Education --}}
            <div class="form-section">
              <div class="section-label">Education Background</div>
              <div class="grid-2">
                <div class="field">
                  <label>Secondary School Level</label>
                  <select name="secondary_school_level">
                    <option value="02">02 – Did not go to school</option>
                    <option value="08">08 – Year 8 or below</option>
                    <option value="12">12 – Completed Year 12</option>
                  </select>
                </div>
                <div class="field">
                  <label>Still attending secondary school?</label>
                  <div class="radio-group" style="margin-top:8px;">
                    <label class="radio-pill">
                      <input type="radio" name="still_attending" value="yes" onchange="updatePills('still_attending', this)">
                      <span class="dot"></span> Yes
                    </label>
                    <label class="radio-pill selected">
                      <input type="radio" name="still_attending" value="no" checked onchange="updatePills('still_attending', this)">
                      <span class="dot"></span> No
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <div class="h-divider"></div>

            {{-- Custom Fields --}}
            <div class="form-section">
              <div class="section-label">Additional Fields</div>
              <div class="grid-2">
                <div class="field">
                  <label>City of Birth <span class="req">*</span></label>
                  <input type="text" name="city_of_birth" placeholder="City of birth" required>
                </div>
                <div class="field">
                  <label>Student Study Mode <span class="req">*</span></label>
                  <select name="study_mode" required>
                    <option value="">-- Select item --</option>
                    <option value="1">1. Distance</option>
                    <option value="2">2. Blended</option>
                  </select>
                </div>
              </div>
            </div>

          </div>
          <div class="form-nav">
            <button type="button" class="btn btn-ghost" onclick="prevStep()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 19l-7-7 7-7"/></svg>
              Back
            </button>
            <div style="display:flex;gap:10px;align-items:center;">
              <button type="button" class="btn btn-ghost btn-save">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                Save for later
              </button>
              <button type="button" class="btn btn-primary" onclick="nextStep()">
                Continue
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"/></svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      {{-- ════════════════════════════════════════
           STEP 3: Employment & Disability
      ════════════════════════════════════════ --}}
      <div class="step-panel" id="step-3">
        <div class="form-panel">
          <div class="panel-header">
            <div class="panel-icon">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/></svg>
            </div>
            <div>
              <div class="panel-title">Employment & Disability</div>
              <div class="panel-desc">Current employment status and accessibility information</div>
            </div>
          </div>
          <div class="panel-body">

            {{-- Employment --}}
            <div class="form-section">
              <div class="section-label">Current Employment</div>
              <div class="field" style="margin-bottom:16px;">
                <label>Which BEST describes your current employment status?</label>
                <select name="employment_status" style="margin-top:8px;">
                  <option value="">-- Select --</option>
                  <option value="01">01 – Full-time employee</option>
                  <option value="02">02 – Part-time employee</option>
                  <option value="@@">Not Specified</option>
                </select>
              </div>
              <label class="check-row" id="addEmploymentRow" onclick="toggleCheck(this)">
                <input type="checkbox" name="add_employment" value="yes">
                <div class="check-box">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="check-text">
                  <strong>Add Employment Details</strong>
                  Yes! I would like to add my employment details
                </div>
              </label>
            </div>

            <div class="h-divider"></div>

            {{-- Disability --}}
            <div class="form-section">
              <div class="section-label">Disability & Accessibility</div>
              <div class="field" style="margin-bottom:16px;">
                <label>Do you consider yourself to have a disability, impairment or long-term condition?</label>
                <div class="radio-group" style="margin-top:8px;">
                  <label class="radio-pill">
                    <input type="radio" name="disability" value="yes" onchange="updatePills('disability', this)">
                    <span class="dot"></span> Yes
                  </label>
                  <label class="radio-pill selected">
                    <input type="radio" name="disability" value="no" checked onchange="updatePills('disability', this)">
                    <span class="dot"></span> No
                  </label>
                  <label class="radio-pill">
                    <input type="radio" name="disability" value="not_stated" onchange="updatePills('disability', this)">
                    <span class="dot"></span> Not Stated
                  </label>
                </div>
              </div>
            </div>

            <div class="h-divider"></div>

            {{-- Further Education --}}
            <div class="form-section">
              <div class="section-label">Further Education</div>
              <label class="check-row" id="addQualRow" onclick="toggleCheck(this)">
                <input type="checkbox" name="add_qualifications" value="yes">
                <div class="check-box">
                  <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="check-text">
                  <strong>Add Previous Qualifications</strong>
                  I would like to add Previous Qualifications Achieved
                </div>
              </label>
            </div>

          </div>
          <div class="form-nav">
            <button type="button" class="btn btn-ghost" onclick="prevStep()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 19l-7-7 7-7"/></svg>
              Back
            </button>
            <div style="display:flex;gap:10px;align-items:center;">
              <button type="button" class="btn btn-ghost btn-save">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                Save for later
              </button>
              <button type="button" class="btn btn-primary" onclick="nextStep()">
                Continue
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"/></svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      {{-- ════════════════════════════════════════
           STEP 4: Enrolment Details
      ════════════════════════════════════════ --}}
      <div class="step-panel" id="step-4">
        <div class="form-panel">
          <div class="panel-header">
            <div class="panel-icon">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/></svg>
            </div>
            <div>
              <div class="panel-title">Enrolment Details</div>
              <div class="panel-desc">Choose your course of interest and preferred start date</div>
            </div>
          </div>
          <div class="panel-body">

            {{-- Course Selection --}}
            <div class="form-section">
              <div class="section-label">Course Selection</div>
              <div class="grid-2" style="margin-bottom:16px;">
                <div class="field">
                  <label>Intake Year</label>
                  <select name="intake_year">
                    <option value="2026">2026</option>
                  </select>
                </div>
                <div class="field">
                  <label>Study Type</label>
                  <select name="study_type">
                    <option>Public</option>
                  </select>
                </div>
              </div>
              <div class="field" style="margin-bottom:16px;">
                <label>Select Course</label>
                <select name="course_code" id="courseSelect" onchange="updateCourseInfo()">
                  <option value="">-- Select a course --</option>
                  <option value="CHC33021">CHC33021 – Certificate III in Individual Support (Ageing &amp; Disability)</option>
                  <option value="CHC43015">CHC43015 – Certificate IV in Ageing Support</option>
                  <option value="HLTAID011">HLTAID011 – Provide First Aid</option>
                </select>
              </div>
              <div class="grid-2">
                <div class="field">
                  <label>Intake Date</label>
                  <input type="date" name="intake_date" value="2026-02-23">
                </div>
                <div class="field">
                  <label>Course Offer Location</label>
                  <input type="text" name="course_location" value="ANC_HO, NSW" readonly style="color:var(--text-secondary);">
                </div>
              </div>

              {{-- Course info card --}}
              <div class="course-card" id="courseCard" style="display:none;">
                <div class="course-card-header">
                  <div>
                    <div class="course-code" id="cc-code">CHC33021</div>
                    <div class="course-name" id="cc-name">Certificate III in Individual Support</div>
                  </div>
                  <div class="course-fee">
                    <div class="fee-label">Course Fee</div>
                    <div class="fee-amount" id="cc-fee">$1,700.00</div>
                  </div>
                </div>
                <ul class="unit-list" id="cc-units">
                  <li>CHCAGE011: Provide support to people living with dementia</li>
                  <li>CHCAGE013: Work effectively in aged care</li>
                  <li>CHCCCS031: Provide individualised support</li>
                  <li>HLTWHS002: Follow safe work practices</li>
                </ul>
              </div>

              <div class="field" style="margin-top:16px;">
                <label>Study Reason</label>
                <select name="study_reason">
                  <option value="01">01 – To get a job</option>
                  <option value="@@">Not specified</option>
                </select>
              </div>

              <button type="button" class="btn btn-add" onclick="addCourse()">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 4v16m8-8H4"/></svg>
                Add Course
              </button>
            </div>

          </div>
          <div class="form-nav">
            <button type="button" class="btn btn-ghost" onclick="prevStep()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M15 19l-7-7 7-7"/></svg>
              Back
            </button>
            <div style="display:flex;gap:10px;align-items:center;">
              <button type="button" class="btn btn-ghost btn-save">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                Save for later
              </button>
              <button type="button" class="btn btn-submit" id="submitBtn" onclick="submitApplication()">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Submit Application
              </button>
            </div>
          </div>
        </div>
      </div>

    </form>
  </div>
</div>

{{-- AJAX Console Overlay --}}
<div class="ajax-console" id="ajaxConsole">
  <div class="console-header">
    <div class="console-title">
      <div class="console-dot"></div>
      AJAX Payload — Console
    </div>
    <button class="console-close" onclick="closeConsole()">✕</button>
  </div>
  <div class="console-body" id="consoleBody"></div>
</div>

{{-- Toast --}}
<div class="toast" id="toast">
  <div class="toast-icon">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
  </div>
  <span id="toastMsg">Application submitted successfully!</span>
</div>

<script>
/* ── State ── */
let currentStep = 1;
const totalSteps = 4;

/* ── Step navigation ── */
function goToStep(n) {
  if (n < 1 || n > totalSteps) return;
  document.getElementById('step-' + currentStep).classList.remove('active');
  document.querySelectorAll('.step-item').forEach(el => {
    const s = parseInt(el.dataset.step);
    el.classList.remove('active', 'done');
    if (s < n) el.classList.add('done');
    else if (s === n) el.classList.add('active');
  });
  currentStep = n;
  document.getElementById('step-' + currentStep).classList.add('active');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function nextStep() { goToStep(currentStep + 1); }
function prevStep() { goToStep(currentStep - 1); }

/* ── Radio pill UX ── */
function updatePills(name, el) {
  document.querySelectorAll(`[name="${name}"]`).forEach(r => {
    r.closest('.radio-pill').classList.toggle('selected', r === el);
  });
}

/* ── Toggle switch ── */
function toggleSwitch(track) {
  const input = track.parentElement.querySelector('input[type="checkbox"]');
  input.checked = !input.checked;
  track.style.background = input.checked ? 'rgba(99,179,237,0.2)' : '';
  track.style.borderColor = input.checked ? 'rgba(99,179,237,0.5)' : '';
  const thumb = track.parentElement.querySelector('.toggle-thumb');
  thumb.style.left = input.checked ? '21px' : '3px';
  thumb.style.background = input.checked ? 'var(--accent)' : '';
}

/* ── Checkbox row ── */
function toggleCheck(row) {
  row.classList.toggle('checked');
  const input = row.querySelector('input[type="checkbox"]');
  input.checked = row.classList.contains('checked');
}

/* ── Toggle main language field ── */
function toggleMainLang(show) {
  document.getElementById('main-lang-field').style.display = show ? 'flex' : 'none';
}

/* ── Course card ── */
const courseData = {
  'CHC33021': {
    name: 'Certificate III in Individual Support (Ageing & Disability)',
    fee: '$1,700.00',
    units: [
      'CHCAGE011: Provide support to people living with dementia',
      'CHCAGE013: Work effectively in aged care',
      'CHCCCS031: Provide individualised support',
      'HLTWHS002: Follow safe work practices'
    ]
  },
  'CHC43015': {
    name: 'Certificate IV in Ageing Support',
    fee: '$2,100.00',
    units: [
      'CHCAGE001: Facilitate the empowerment of older people',
      'CHCAGE003: Coordinate services for older people',
      'CHCPAL001: Deliver care services using a palliative approach',
      'HLTWHS002: Follow safe work practices'
    ]
  },
  'HLTAID011': {
    name: 'Provide First Aid',
    fee: '$165.00',
    units: [
      'HLTAID009: Provide cardiopulmonary resuscitation',
      'HLTAID010: Provide basic emergency life support',
      'HLTAID011: Provide first aid'
    ]
  }
};

function updateCourseInfo() {
  const val = document.getElementById('courseSelect').value;
  const card = document.getElementById('courseCard');
  if (!val || !courseData[val]) { card.style.display = 'none'; return; }
  const d = courseData[val];
  document.getElementById('cc-code').textContent = val;
  document.getElementById('cc-name').textContent = d.name;
  document.getElementById('cc-fee').textContent = d.fee;
  const ul = document.getElementById('cc-units');
  ul.innerHTML = d.units.map(u => `<li>${u}</li>`).join('');
  card.style.display = 'block';
}

function addCourse() {
  const val = document.getElementById('courseSelect').value;
  if (!val) { showToast('Please select a course first.', false); return; }
  showToast('Course added to your application!');
}

/* ── Collect all form values ── */
function collectFormData() {
  const form = document.getElementById('applicationForm');
  const data = {};
  const elements = form.elements;

  for (let el of elements) {
    if (!el.name || el.name === '_token') continue;
    if (el.type === 'radio') {
      if (el.checked) data[el.name] = el.value;
    } else if (el.type === 'checkbox') {
      data[el.name] = el.checked ? el.value : false;
    } else {
      if (el.value !== '') data[el.name] = el.value;
    }
  }

  // CSRF token for Laravel
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  if (csrfMeta) data['_token'] = csrfMeta.getAttribute('content');

  return data;
}

/* ── Submit via AJAX ── */
async function submitApplication() {
  const btn = document.getElementById('submitBtn');
  btn.innerHTML = `<svg class="spin" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Submitting...`;
  btn.disabled = true;

  const payload = collectFormData();

  // Log to browser console
  console.group('%c📋 Application Form — AJAX Payload', 'color:#63b3ed;font-weight:700;font-size:13px;');
  console.table(payload);
  console.log('%cFull JSON:', 'color:#4fd1c5;font-weight:600;', JSON.stringify(payload, null, 2));
  console.groupEnd();

  // Show visual console overlay
  showConsole(payload);

  try {
    const response = await fetch('{{ route("application.store") ?? "/application" }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '{{ csrf_token() }}',
        'Accept': 'application/json',
      },
      body: JSON.stringify(payload)
    });

    const result = await response.json();
    console.log('%c✅ Server Response:', 'color:#68d391;font-weight:600;', result);
    showToast('Application submitted successfully!');
  } catch (err) {
    console.warn('%c⚠️ Network or server error (payload still logged above):', 'color:#f6ad55;font-weight:600;', err.message);
    showToast('Payload logged to console (check Network tab)', false);
  } finally {
    btn.innerHTML = `<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Submit Application`;
    btn.disabled = false;
  }
}

/* ── Visual console overlay ── */
function showConsole(data) {
  const body = document.getElementById('consoleBody');
  const now = new Date().toLocaleTimeString();

  body.innerHTML = `<div class="console-meta">POST /application — ${now}</div>` +
    Object.entries(data).map(([k, v]) =>
      `<div class="console-entry">
        <span class="console-key">"${k}"</span>
        <span class="console-val">: </span>
        <span class="console-str">${typeof v === 'boolean' ? v : '"' + v + '"'}</span>
      </div>`
    ).join('');

  document.getElementById('ajaxConsole').classList.add('show');
}

function closeConsole() {
  document.getElementById('ajaxConsole').classList.remove('show');
}

/* ── Toast ── */
function showToast(msg, success = true) {
  const t = document.getElementById('toast');
  const icon = t.querySelector('.toast-icon');
  document.getElementById('toastMsg').textContent = msg;
  t.style.borderColor = success ? 'rgba(104,211,145,0.3)' : 'rgba(246,173,85,0.3)';
  icon.style.background = success ? 'rgba(104,211,145,0.15)' : 'rgba(246,173,85,0.15)';
  icon.querySelector('svg').style.color = success ? 'var(--success)' : '#f6ad55';
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3500);
}
</script>

@endsection