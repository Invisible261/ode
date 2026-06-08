<?php
// Determine active menu item
$activeMenu = $activeMenu ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ODE · <?= $title ?? 'Owner Discovery Engine' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Mono:wght@300;400;500&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="shell">

    <!-- Header -->
    <header class="header">
        <div class="header-brand">
            <div class="brand-mark">
                <svg viewBox="0 0 16 16" fill="none">
                    <circle cx="8" cy="8" r="5" stroke="#0d0f12" stroke-width="1.5"/>
                    <circle cx="8" cy="8" r="2" fill="#0d0f12"/>
                    <path d="M8 1v2M8 13v2M1 8h2M13 8h2" stroke="#0d0f12" stroke-width="1.5"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">ODE</div>
                <div class="brand-sub">Owner Discovery</div>
            </div>
        </div>
        <div class="header-center">
            <div class="search-box">
                <svg class="search-icon" width="13" height="13" viewBox="0 0 16 16" fill="none">
                    <circle cx="7" cy="7" r="5" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M11 11l3 3" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <input type="text" placeholder="Search claims, owners, cases...">
            </div>
        </div>
        <div class="header-right">
            <div class="hdr-badge">Live</div>
            <div class="hdr-avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></div>
        </div>
    </header>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="nav-section">
            <div class="nav-label">Main</div>
            <a class="nav-item <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="/">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><rect x="1" y="1" width="6" height="6" rx="1.5" stroke="currentColor"/><rect x="9" y="1" width="6" height="6" rx="1.5" stroke="currentColor"/><rect x="1" y="9" width="6" height="6" rx="1.5" stroke="currentColor"/><rect x="9" y="9" width="6" height="6" rx="1.5" stroke="currentColor"/></svg>
                Dashboard
            </a>
            <a class="nav-item <?= $activeMenu === 'claims' ? 'active' : '' ?>" href="/claims">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><path d="M2 4h12M2 8h12M2 12h7" stroke="currentColor"/></svg>
                Claims
                <span class="nav-count" id="claimsCount">-</span>
            </a>
            <a class="nav-item <?= $activeMenu === 'cases' ? 'active' : '' ?>" href="/cases">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><rect x="1.5" y="3.5" width="13" height="10" rx="1.5" stroke="currentColor"/><path d="M5 3.5V2M11 3.5V2" stroke="currentColor"/><path d="M1.5 7h13" stroke="currentColor"/></svg>
                Cases
                <span class="nav-count" id="casesCount">-</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">Workflow</div>
            <a class="nav-item <?= $activeMenu === 'owners' ? 'active' : '' ?>" href="/owners">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="5" r="3" stroke="currentColor"/><path d="M2 14c0-3.314 2.686-5 6-5s6 1.686 6 5" stroke="currentColor"/></svg>
                Owners
            </a>
            <a class="nav-item <?= $activeMenu === 'outreach' ? 'active' : '' ?>" href="/outreach">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><path d="M2 3h12v9a1 1 0 01-1 1H3a1 1 0 01-1-1V3z" stroke="currentColor"/><path d="M5 3V1.5M11 3V1.5M2 6.5h12" stroke="currentColor"/></svg>
                Outreach
                <span class="nav-count" id="outreachCount">-</span>
            </a>
            <a class="nav-item" href="#">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><rect x="1.5" y="1.5" width="13" height="13" rx="2" stroke="currentColor"/><path d="M4 8h8M4 5h5M4 11h6" stroke="currentColor"/></svg>
                Agreements
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">System</div>
            <a class="nav-item" href="#">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><path d="M8 1l1.5 3 3.5.5-2.5 2.5.5 3.5L8 9l-3 1.5.5-3.5L3 4.5 6.5 4z" stroke="currentColor"/></svg>
                AI Engine
            </a>
            <a class="nav-item" href="/logout">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="none"><path d="M6 13L1 8l5-5M1 8h10" stroke="currentColor"/></svg>
                Logout
            </a>
        </div>

        <div class="sidebar-footer">
            <button class="sync-btn" onclick="syncNow()">
                <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M1 8A7 7 0 0114 5M15 8a7 7 0 01-13 3" stroke="currentColor"/><path d="M12 2l2 3-3 1M4 14l-2-3 3-1" stroke="currentColor"/></svg>
                Sync State DBs
            </button>
        </div>
    </nav>

    <main class="main">