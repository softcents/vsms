<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Voice SMS BD Gateway — REST API Documentation</title>
    <meta name="description" content="Official REST API Documentation for Voice SMS BD Gateway. High-speed, carrier-grade Voice Broadcast & OTP telephony with RESTful endpoints.">
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #059669;
            --primary-hover: #047857;
            --primary-light: #ecfdf5;
            --secondary: #2563eb;
            --accent: #10b981;
            --accent-light: #f0fdf4;
            --bg-body: #ffffff;
            --bg-card: #ffffff;
            --bg-sidebar: #f8fafc;
            --bg-topbar: rgba(255, 255, 255, 0.95);
            --bg-code: #0f172a;
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --text-main: #0f172a;
            --text-muted: #475569;
            --text-dim: #64748b;
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            --font-mono: 'Fira Code', monospace;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.07), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            width: 100%;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
            display: flex;
            min-height: 100vh;
        }

        /* Mobile Sidebar Backdrop */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            z-index: 90;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-backdrop.active {
            display: block;
            opacity: 1;
        }

        /* Sidebar */
        .sidebar {
            width: 290px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            overflow-y: auto;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-brand {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .sidebar-brand a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-logo-img {
            max-height: 38px;
            max-width: 160px;
            object-fit: contain;
        }

        .brand-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 3px 6px;
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
            border-radius: 4px;
        }

        .sidebar-close-btn {
            display: none;
            background: transparent;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
        }

        .sidebar-close-btn:hover {
            background: #f1f5f9;
            color: var(--text-main);
        }

        .sidebar-search-box {
            padding: 12px 16px 6px;
        }

        .sidebar-search-input {
            width: 100%;
            padding: 8px 12px;
            font-size: 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #ffffff;
            color: var(--text-main);
            outline: none;
            transition: border-color 0.15s ease;
        }

        .sidebar-search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }

        .sidebar-nav {
            padding: 10px 12px 24px;
            flex: 1;
        }

        .nav-group-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 14px 12px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.15s ease;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            color: var(--text-main);
            background: #e2e8f0;
        }

        .nav-item.active {
            background: #ecfdf5;
            color: #059669;
            font-weight: 600;
        }

        .nav-method {
            font-size: 9.5px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: var(--font-mono);
            flex-shrink: 0;
        }

        .nav-method.get { background: #e0f2fe; color: #0284c7; }
        .nav-method.post { background: #dcfce7; color: #16a34a; }
        .nav-method.put { background: #fef3c7; color: #d97706; }
        .nav-method.delete { background: #fee2e2; color: #dc2626; }

        /* Main Wrapper */
        .main-wrapper {
            margin-left: 290px;
            flex: 1;
            min-width: 0;
            width: calc(100% - 290px);
            display: flex;
            flex-direction: column;
            background: #ffffff;
        }

        /* Topbar */
        .topbar {
            height: 64px;
            background: var(--bg-topbar);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 40;
            gap: 12px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .mobile-menu-btn {
            display: none;
            background: #f8fafc;
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 8px;
            border-radius: 8px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .mobile-menu-btn:active {
            background: #e2e8f0;
        }

        .topbar-logo {
            display: none;
            height: 28px;
            max-width: 130px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .topbar-badge {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #059669;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .topbar-badge::before {
            content: '';
            width: 7px;
            height: 7px;
            background-color: #10b981;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .btn-topbar {
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .btn-topbar-secondary {
            background: #f1f5f9;
            color: var(--text-main);
            border: 1px solid var(--border);
        }

        .btn-topbar-secondary:hover {
            background: #e2e8f0;
        }

        .btn-topbar-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-topbar-primary:hover {
            background: var(--primary-hover);
        }

        /* Content Area */
        .content {
            padding: 32px;
            max-width: 1040px;
            width: 100%;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #064e3b 0%, #065f46 50%, #047857 100%);
            border-radius: 16px;
            padding: 36px 32px;
            color: #ffffff;
            margin-bottom: 32px;
            box-shadow: 0 10px 25px -5px rgba(6, 95, 70, 0.25);
            position: relative;
            overflow: hidden;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            right: -20px;
            bottom: -30px;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-title {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        .hero-subtitle {
            font-size: 15px;
            color: #d1fae5;
            max-width: 680px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .hero-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 10px 16px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-card span.stat-num {
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
        }

        .stat-card span.stat-lbl {
            font-size: 12px;
            color: #a7f3d0;
        }

        /* Document Section */
        .doc-section {
            margin-bottom: 48px;
            padding-top: 16px;
            border-bottom: 1px solid var(--border-light);
            padding-bottom: 40px;
        }

        .doc-section:last-child {
            border-bottom: none;
        }

        .section-header {
            margin-bottom: 20px;
        }

        .section-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--primary);
            background: var(--primary-light);
            padding: 3px 8px;
            border-radius: 6px;
            margin-bottom: 6px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text-main);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-subtitle {
            font-size: 14.5px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Endpoint Card */
        .endpoint-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #ffffff;
            box-shadow: var(--shadow-sm);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .endpoint-header {
            padding: 14px 18px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .endpoint-path-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-mono);
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-main);
            min-width: 0;
            word-break: break-all;
        }

        .badge-method {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .badge-method.post { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-method.get { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }

        .endpoint-desc {
            padding: 16px 18px 0;
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .endpoint-body {
            padding: 16px 18px;
        }

        /* Parameter Table */
        .table-scroll-hint {
            display: none;
            font-size: 11.5px;
            color: var(--text-dim);
            margin-bottom: 6px;
            align-items: center;
            gap: 4px;
        }

        .table-responsive-container {
            width: 100%;
            margin: 14px 0;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 8px;
            -webkit-overflow-scrolling: touch;
        }

        .param-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .param-table th {
            background: #f8fafc;
            padding: 10px 14px;
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .param-table td {
            padding: 11px 14px;
            border-bottom: 1px solid var(--border-light);
            vertical-align: top;
            color: var(--text-main);
        }

        .param-table tr:last-child td {
            border-bottom: none;
        }

        .param-name {
            font-family: var(--font-mono);
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
        }

        .param-type {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-dim);
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
        }

        .param-req {
            color: #dc2626;
            font-size: 11px;
            font-weight: 600;
        }

        .param-opt {
            color: #64748b;
            font-size: 11px;
        }

        /* Code Box */
        .code-box {
            background: var(--bg-code);
            border-radius: 10px;
            overflow: hidden;
            margin: 16px 0;
            box-shadow: var(--shadow-md);
        }

        .code-box-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 14px;
            background: #1e293b;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            gap: 8px;
            flex-wrap: wrap;
        }

        .code-tabs {
            display: flex;
            gap: 4px;
            overflow-x: auto;
            max-width: 100%;
        }

        .code-tab {
            background: transparent;
            border: none;
            color: #94a3b8;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            font-family: var(--font-sans);
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .code-tab:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
        }

        .code-tab.active {
            color: #34d399;
            background: rgba(52, 211, 153, 0.12);
        }

        .copy-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
            flex-shrink: 0;
        }

        .copy-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        .copy-btn.copied {
            color: #34d399;
            border-color: #34d399;
        }

        .code-content {
            padding: 16px;
            overflow-x: auto;
        }

        .code-content pre {
            margin: 0;
            font-family: var(--font-mono);
            font-size: 12.5px;
            color: #f8fafc;
            line-height: 1.55;
            white-space: pre;
        }

        /* Interactive Generator Box */
        .generator-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            padding: 24px;
            margin: 20px 0;
        }

        .gen-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .gen-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .gen-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
        }

        .gen-input {
            padding: 9px 12px;
            font-size: 13.5px;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            font-family: var(--font-mono);
            transition: border-color 0.15s;
        }

        .gen-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
        }

        /* Callout Box */
        .callout {
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            line-height: 1.55;
            margin: 16px 0;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .callout-info {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            color: #1e40af;
        }

        .callout-success {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            color: #065f46;
        }

        .callout-warning {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            color: #92400e;
        }

        /* FAQ Accordion */
        .faq-item {
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 12px;
            background: #ffffff;
            overflow: hidden;
        }

        .faq-question {
            padding: 16px 20px;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            transition: background 0.15s;
        }

        .faq-question:hover {
            background: #f8fafc;
        }

        .faq-arrow {
            transition: transform 0.2s ease;
            color: var(--text-dim);
        }

        .faq-item.open .faq-arrow {
            transform: rotate(180deg);
        }

        .faq-answer {
            display: none;
            padding: 0 20px 18px;
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            border-top: 1px solid var(--border-light);
            background: #fcfcfd;
        }

        .faq-item.open .faq-answer {
            display: block;
        }

        /* Footer */
        .docs-footer {
            margin-top: 60px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 13px;
            color: var(--text-dim);
        }

        /* Mobile Responsiveness */
        @media (max-width: 960px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-close-btn {
                display: block;
            }

            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .mobile-menu-btn {
                display: flex;
            }

            .topbar-logo {
                display: block;
            }

            .content {
                padding: 20px 16px;
            }

            .hero-section {
                padding: 24px 20px;
            }

            .hero-title {
                font-size: 22px;
            }

            .topbar {
                padding: 0 16px;
            }

            .table-scroll-hint {
                display: flex;
            }

            .stat-card {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Mobile Sidebar Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="/">
                <img src="/logo.png" alt="Voice SMS BD" class="brand-logo-img" onerror="this.onerror=null; this.src='/logo-dark.svg';">
            </a>
            <span class="brand-badge">Voice API</span>
            <button class="sidebar-close-btn" onclick="closeSidebar()" aria-label="Close sidebar">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="sidebar-search-box">
            <input type="text" class="sidebar-search-input" id="sidebarSearch" placeholder="Search endpoints..." onkeyup="filterSidebarNav(this.value)">
        </div>

        <nav class="sidebar-nav" id="sidebarNav">
            <div class="nav-group-title">Getting Started</div>
            <a href="#overview" class="nav-item active" onclick="handleNavClick()"><span class="nav-method get">DOC</span> Overview</a>
            <a href="#authentication" class="nav-item" onclick="handleNavClick()"><span class="nav-method post">KEY</span> Authentication & Tokens</a>
            <a href="#ip-whitelist" class="nav-item" onclick="handleNavClick()"><span class="nav-method post">SEC</span> IP Whitelisting Security</a>
            <a href="#url-generator" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">LIVE</span> Code & URL Playground</a>
            <a href="#plugins-modules" class="nav-item" onclick="handleNavClick()"><span class="nav-method post">FREE</span> Ready-made Plugins</a>

            <div class="nav-group-title">Voice Call Endpoints</div>
            <a href="#send-call-get" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">GET</span> Send Call (Browser URL)</a>
            <a href="#send-call-post" class="nav-item" onclick="handleNavClick()"><span class="nav-method post">POST</span> Send Single Call (JSON)</a>
            <a href="#send-otp-get" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">GET</span> Send OTP (Browser URL)</a>
            <a href="#send-otp-post" class="nav-item" onclick="handleNavClick()"><span class="nav-method post">POST</span> Send Voice OTP Call</a>
            <a href="#get-calls" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">GET</span> Call Reports & Logs</a>

            <div class="nav-group-title">Audio & Media Endpoints</div>
            <a href="#list-audio" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">GET</span> List Audio Recordings</a>
            <a href="#upload-audio" class="nav-item" onclick="handleNavClick()"><span class="nav-method post">POST</span> Upload Audio File</a>
            <a href="#tts-voices" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">GET</span> TTS Voices & Languages</a>

            <div class="nav-group-title">Wallet & Resources</div>
            <a href="#check-balance" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">GET</span> Check Wallet Balance</a>
            <a href="#list-callers" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">GET</span> List Approved Callers</a>
            <a href="#campaigns" class="nav-item" onclick="handleNavClick()"><span class="nav-method post">POST</span> Bulk Campaigns</a>

            <div class="nav-group-title">Reference & Guides</div>
            <a href="#call-statuses" class="nav-item" onclick="handleNavClick()">Call Status Lifecycles</a>
            <a href="#response-codes" class="nav-item" onclick="handleNavClick()"><span class="nav-method get">CODE</span> API Response Codes</a>
            <a href="#sdk-examples" class="nav-item" onclick="handleNavClick()">Multi-Language SDKs</a>
            <a href="#faq" class="nav-item" onclick="handleNavClick()">Frequently Asked Questions</a>
            <a href="#support" class="nav-item" onclick="handleNavClick()">Developer Support</a>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-menu-btn" onclick="openSidebar()" aria-label="Open Navigation">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <img src="/logo.png" alt="Logo" class="topbar-logo" onerror="this.onerror=null; this.src='/logo-dark.svg';">
                <div class="topbar-badge">Telephony Gateway Operational</div>
            </div>
            <div class="topbar-right">
                @if(auth()->check())
                    @if(auth()->user()->isAdmin())
                        <a href="/superadmin" class="btn-topbar btn-topbar-secondary">Super Admin Panel</a>
                        <a href="/superadmin/customers" class="btn-topbar btn-topbar-primary">Manage Customers</a>
                    @elseif(auth()->user()->isDirectSp() || auth()->user()->isSp())
                        <a href="/sp" class="btn-topbar btn-topbar-secondary">Reseller Portal</a>
                        <a href="/sp/customers" class="btn-topbar btn-topbar-primary">Manage Customers</a>
                    @elseif(auth()->user()->isSsp())
                        <a href="/ssp" class="btn-topbar btn-topbar-secondary">Sub-Reseller Portal</a>
                        <a href="/ssp/customers" class="btn-topbar btn-topbar-primary">Manage Customers</a>
                    @else
                        <a href="/dashboard" class="btn-topbar btn-topbar-secondary">Customer Portal</a>
                        <a href="/developers/api-tokens" class="btn-topbar btn-topbar-primary">Get API Token</a>
                    @endif
                @else
                    <a href="/login" class="btn-topbar btn-topbar-secondary">Client Portal</a>
                    <a href="/login" class="btn-topbar btn-topbar-primary">Get API Token</a>
                @endif
            </div>
        </header>

        <!-- Main Content -->
        <main class="content">

            <!-- Hero Section -->
            <section class="hero-section" id="overview">
                <h1 class="hero-title">Voice SMS BD REST API</h1>
                <p class="hero-subtitle">
                    Fast, carrier-grade programmatic voice broadcasting and voice OTP calls. Easily trigger automated pre-recorded audio messages, interactive IVR broadcasts, and real-time OTP verification calls directly from your website, CRM, or app.
                </p>
                <div class="hero-stats">
                    <div class="stat-card">
                        <span class="stat-num">Carrier SIP</span>
                        <span class="stat-lbl">Direct Telecom Gateway</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-num">E.164 Clean</span>
                        <span class="stat-lbl">Auto BD Number Normalization</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-num">Ultra Fast</span>
                        <span class="stat-lbl">&lt; 3s Call Dispatch</span>
                    </div>
                </div>
            </section>

            <!-- AUTHENTICATION -->
            <section class="doc-section" id="authentication">
                <div class="section-header">
                    <span class="section-badge">Security & Headers</span>
                    <h2 class="section-title">API Authentication</h2>
                    <p class="section-subtitle">
                        All requests to the Voice SMS Gateway API are authenticated using personal access Bearer tokens via standard HTTP Headers.
                    </p>
                </div>

                <div class="callout callout-info">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink: 0; margin-top: 2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <div>
                        <strong>How to generate your API Token:</strong><br>
                        Log in to your Customer Portal &rarr; Navigate to <strong>API & Settings &rarr; API Tokens</strong> &rarr; Click <strong>Create API Token</strong>. Copy and store the token safely. Keep your token secret and never expose it in client-side JavaScript.
                    </div>
                </div>

                <h3 style="font-size: 16px; font-weight: 700; margin: 20px 0 10px;">Required HTTP Headers:</h3>
                <div class="code-box">
                    <div class="code-box-header">
                        <span style="font-size: 12px; color: #94a3b8; font-family: var(--font-mono);">HTTP Headers</span>
                        <button class="copy-btn" onclick="copyParentCode(this)">Copy</button>
                    </div>
                    <div class="code-content">
<pre>Authorization: Bearer YOUR_API_TOKEN_HERE
Accept: application/json
Content-Type: application/json</pre>
                    </div>
                </div>

                <div class="callout callout-success">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink: 0; margin-top: 2px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <div>
                        <strong>Base API URL:</strong><br>
                        <code>https://vsms.softcents.com/api</code>
                    </div>
                </div>
            </section>

            <!-- IP WHITELISTING SECURITY -->
            <section class="doc-section" id="ip-whitelist">
                <div class="section-header">
                    <span class="section-badge">Access Control</span>
                    <h2 class="section-title">
                        <svg width="22" height="22" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        IP Whitelisting Security
                    </h2>
                    <p class="section-subtitle">
                        Prevent unauthorized API usage and token theft by locking API access exclusively to your verified server IP addresses.
                    </p>
                </div>

                <div class="callout callout-warning">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink: 0; margin-top: 2px;"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div>
                        <strong>Important Security Requirement:</strong><br>
                        When IP Whitelisting is enabled in your account, all incoming API requests (both POST JSON and GET browser calls) must originate from an approved IP in your <strong>IP Whitelist</strong>. If an API call is made from an unauthorized or unlisted IP, the gateway immediately rejects the request with:
                        <br><code style="color: #dc2626; font-weight: 700; background: #fee2e2; padding: 2px 6px; border-radius: 4px; display: inline-block; margin-top: 4px;">HTTP 403 Forbidden &rarr; Error 2003: Your IP address is not whitelisted</code>
                    </div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 12px; padding: 20px; margin: 18px 0;">
                    <h3 style="font-size: 15px; font-weight: 700; color: var(--text-main); margin-bottom: 10px;">How to Configure Your IP Whitelist:</h3>
                    <ol style="margin-left: 20px; line-height: 1.8; font-size: 13.5px; color: var(--text-muted);">
                        <li>Log in to your Customer Portal &rarr; Navigate to <strong>API & Settings &rarr; API Tokens</strong>.</li>
                        <li>Click the <strong>IP Whitelist</strong> button at the top of the page.</li>
                        <li>Toggle <strong>Enable IP Whitelisting</strong> to ON.</li>
                        <li>Enter your web server, VPS, hosting, or CRM IP addresses (one per line or comma-separated).</li>
                        <li><em>Note:</em> Standard IPv4 (e.g. <code>103.145.23.1</code>) and CIDR subnets (e.g. <code>192.168.1.0/24</code>) are supported. Enter <code>*</code> to permit all IPs.</li>
                        <li>Click <strong>Save Settings</strong>. All subsequent API calls will be validated in real time.</li>
                    </ol>
                </div>

                <div class="code-box">
                    <div class="code-box-header">
                        <span style="font-size: 12px; color: #f87171; font-weight: 600;">Rejection Payload (Code 2003)</span>
                        <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                    </div>
                    <div class="code-content">
<pre>{
  "status": "error",
  "code": 2003,
  "message": "Your IP address is not whitelisted (103.145.23.1).",
  "errors": {
    "ip": [
      "Your IP address (103.145.23.1) is not whitelisted in your account. Please add it to your IP Whitelist in your customer portal."
    ]
  }
}</pre>
                    </div>
                </div>
            </section>

            <!-- INTERACTIVE PLAYGROUND -->
            <section class="doc-section" id="url-generator">
                <div class="section-header">
                    <span class="section-badge">Live Sandbox</span>
                    <h2 class="section-title">Interactive Code & Request Generator</h2>
                    <p class="section-subtitle">
                        Input your parameters below to instantly generate ready-to-use cURL, PHP, Python, and Node.js code snippets for Voice Calls and Voice OTPs.
                    </p>
                </div>

                <div class="generator-card">
                    <div class="gen-grid">
                        <div class="gen-field">
                            <label class="gen-label">API Bearer Token</label>
                            <input type="text" class="gen-input" id="genToken" placeholder="YOUR_API_TOKEN" value="3|vX92kLq87aBcDeFgHiJkLmNoPqRsTuVw" oninput="updateLiveSnippets()">
                        </div>
                        <div class="gen-field">
                            <label class="gen-label">Caller ID (caller_id)</label>
                            <input type="number" class="gen-input" id="genCallerId" placeholder="1" value="1" oninput="updateLiveSnippets()">
                        </div>
                        <div class="gen-field">
                            <label class="gen-label">Audio ID (audio_id)</label>
                            <input type="number" class="gen-input" id="genAudioId" placeholder="12" value="12" oninput="updateLiveSnippets()">
                        </div>
                        <div class="gen-field">
                            <label class="gen-label">Recipient Number</label>
                            <input type="text" class="gen-input" id="genPhone" placeholder="01329646689" value="01329646689" oninput="updateLiveSnippets()">
                        </div>
                        <div class="gen-field">
                            <label class="gen-label">OTP Code (For OTP API)</label>
                            <input type="text" class="gen-input" id="genOtpCode" placeholder="582914" value="582914" oninput="updateLiveSnippets()">
                        </div>
                    </div>

                    <div style="font-weight: 700; font-size: 14px; margin-bottom: 8px; color: var(--text-main);">
                        Generated Live Code Snippet:
                    </div>

                    <div class="code-box">
                        <div class="code-box-header">
                            <div class="code-tabs">
                                <button class="code-tab active" onclick="switchTab(this, 'live-browser-call')">Browser Call URL (GET)</button>
                                <button class="code-tab" onclick="switchTab(this, 'live-browser-otp')">Browser OTP URL (GET)</button>
                                <button class="code-tab" onclick="switchTab(this, 'live-curl')">cURL</button>
                                <button class="code-tab" onclick="switchTab(this, 'live-php')">PHP (cURL)</button>
                                <button class="code-tab" onclick="switchTab(this, 'live-python')">Python (requests)</button>
                                <button class="code-tab" onclick="switchTab(this, 'live-node')">Node.js (axios)</button>
                                <button class="code-tab" onclick="switchTab(this, 'live-otp')">OTP cURL</button>
                            </div>
                            <button class="copy-btn" onclick="copyParentCode(this)">Copy Code</button>
                        </div>
                        <div class="code-content" id="live-browser-call">
                            <pre><code id="liveBrowserCallUrl"></code></pre>
                            <div style="margin-top: 10px; display: flex; gap: 8px;">
                                <a id="liveBrowserCallLink" href="#" target="_blank" class="copy-btn" style="text-decoration: none; color: #38bdf8; border-color: #38bdf8;">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    Test Call URL in New Tab
                                </a>
                            </div>
                        </div>
                        <div class="code-content" id="live-browser-otp" style="display: none;">
                            <pre><code id="liveBrowserOtpUrl"></code></pre>
                            <div style="margin-top: 10px; display: flex; gap: 8px;">
                                <a id="liveBrowserOtpLink" href="#" target="_blank" class="copy-btn" style="text-decoration: none; color: #38bdf8; border-color: #38bdf8;">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    Test OTP URL in New Tab
                                </a>
                            </div>
                        </div>
                        <div class="code-content" id="live-curl" style="display: none;">
                            <pre><code id="liveCurlCode"></code></pre>
                        </div>
                        <div class="code-content" id="live-php" style="display: none;">
                            <pre><code id="livePhpCode"></code></pre>
                        </div>
                        <div class="code-content" id="live-python" style="display: none;">
                            <pre><code id="livePythonCode"></code></pre>
                        </div>
                        <div class="code-content" id="live-node" style="display: none;">
                            <pre><code id="liveNodeCode"></code></pre>
                        </div>
                        <div class="code-content" id="live-otp" style="display: none;">
                            <pre><code id="liveOtpCode"></code></pre>
                        </div>
                    </div>
                </div>
            </section>

            <!-- READY-MADE PLUGINS & MODULES -->
            <section class="doc-section" id="plugins-modules">
                <div class="section-header">
                    <span class="section-badge">No Code Required</span>
                    <h2 class="section-title">
                        <svg width="24" height="24" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Ready-made Plugins & Modules (Free Download)
                    </h2>
                    <p class="section-subtitle">
                        Integrate Voice SMS calling into your favorite platform in minutes. Pre-built, tested, and ready for WordPress, WHMCS, Perfex CRM, and Rise CRM.
                    </p>
                </div>

                <!-- 4 Module Cards Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 28px;">
                    <!-- WordPress / WooCommerce -->
                    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 22px 20px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <div style="width: 42px; height: 42px; border-radius: 10px; background: #eff6ff; display: flex; align-items: center; justify-content: center;">
                                    <svg width="24" height="24" fill="#2563eb" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879L6.16 9.48a6.38 6.38 0 011.666-.226c.725 0 1.944.086 1.944.086.376.02.417-.533.042-.573 0 0-1.24-.123-2.628-.123-.323 0-.684.007-1.07.026C7.545 5.568 9.615 3.5 12 3.5c1.69 0 3.208.72 4.28 1.868L12.9 15.3l-2.486-7.382c.414-.022.787-.037 1.05-.037 1.388 0 2.628.123 2.628.123.376.04.417-.553.042-.573 0 0-1.219-.086-1.944-.086a6.9 6.9 0 00-1.278.118l3.666 10.923C18.595 20.73 22 16.764 22 12c0-5.523-4.477-10-10-10z"/></svg>
                                </div>
                                <span style="font-size: 11px; font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 3px 8px; border-radius: 12px;">v1.0.0</span>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 6px;">WordPress & WooCommerce</h3>
                            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                                Automated order confirmation voice calls to customer & admin on new orders (Processing, Completed).
                            </p>
                        </div>
                        <a href="/download-module/wordpress" download class="btn-topbar btn-topbar-primary" style="justify-content: center; width: 100%;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download Plugin (.zip)
                        </a>
                    </div>

                    <!-- WHMCS Addon -->
                    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 22px 20px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <div style="width: 42px; height: 42px; border-radius: 10px; background: #fffbeb; display: flex; align-items: center; justify-content: center;">
                                    <svg width="24" height="24" fill="#d97706" viewBox="0 0 24 24"><path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"/></svg>
                                </div>
                                <span style="font-size: 11px; font-weight: 700; color: #d97706; background: #fef3c7; padding: 3px 8px; border-radius: 12px;">v1.0.0</span>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 6px;">WHMCS Voice Addon</h3>
                            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                                Automated voice call reminders for new invoices, overdue payment alerts, and hosting service activation calls.
                            </p>
                        </div>
                        <a href="/download-module/whmcs" download class="btn-topbar btn-topbar-primary" style="justify-content: center; width: 100%; background: #d97706;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download Addon (.zip)
                        </a>
                    </div>

                    <!-- WHMCS Billing & Provisioning Module -->
                    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 22px 20px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <div style="width: 42px; height: 42px; border-radius: 10px; background: #eef2ff; display: flex; align-items: center; justify-content: center;">
                                    <svg width="24" height="24" fill="#4f46e5" viewBox="0 0 24 24"><path d="M20 6H4c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H4V8h16v8zM6 10h6v2H6v-2zm8 0h4v4h-4v-4z"/></svg>
                                </div>
                                <span style="font-size: 11px; font-weight: 700; color: #4f46e5; background: #e0e7ff; padding: 3px 8px; border-radius: 12px;">v1.0.0</span>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 6px;">WHMCS Provisioning Module</h3>
                            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                                Sell Voice SMS packages, reseller accounts &amp; wallet top-ups in WHMCS with instant auto-provisioning, renewals, and 1-Click SSO.
                            </p>
                        </div>
                        <a href="/download-module/whmcs-provisioning" download class="btn-topbar btn-topbar-primary" style="justify-content: center; width: 100%; background: #4f46e5;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download Provisioning (.zip)
                        </a>
                    </div>

                    <!-- Perfex CRM Module -->
                    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 22px 20px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <div style="width: 42px; height: 42px; border-radius: 10px; background: #ecfdf5; display: flex; align-items: center; justify-content: center;">
                                    <svg width="24" height="24" fill="#059669" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                                </div>
                                <span style="font-size: 11px; font-weight: 700; color: #059669; background: #d1fae5; padding: 3px 8px; border-radius: 12px;">v1.0.0</span>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 6px;">Perfex CRM Module</h3>
                            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                                Native Voice SMS Gateway module for Perfex CRM. Automated voice calls for invoices, estimates, and payment reminders.
                            </p>
                        </div>
                        <a href="/download-module/perfex-crm" download class="btn-topbar btn-topbar-primary" style="justify-content: center; width: 100%; background: #059669;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download Module (.zip)
                        </a>
                    </div>

                    <!-- Rise CRM Plugin -->
                    <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 22px 20px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <div style="width: 42px; height: 42px; border-radius: 10px; background: #fdf2f8; display: flex; align-items: center; justify-content: center;">
                                    <svg width="24" height="24" fill="#db2777" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <span style="font-size: 11px; font-weight: 700; color: #db2777; background: #fce7f3; padding: 3px 8px; border-radius: 12px;">v1.0.0</span>
                            </div>
                            <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 6px;">Rise CRM Plugin</h3>
                            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                                Instant voice notifications for tasks, projects, overdue client invoices, and tickets in Rise CRM.
                            </p>
                        </div>
                        <a href="/download-module/rise-crm" download class="btn-topbar btn-topbar-primary" style="justify-content: center; width: 100%; background: #db2777;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download Plugin (.zip)
                        </a>
                    </div>
                </div>

                <!-- Step-by-Step Installation Guides -->
                <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 14px; padding: 24px;">
                    <h3 style="font-size: 17px; font-weight: 700; color: var(--text-main); margin-bottom: 16px;">Step-by-Step Integration & Installation Guides:</h3>

                    <div style="display: flex; flex-direction: column; gap: 16px; font-size: 13.5px; color: var(--text-muted);">
                        <!-- WordPress Guide -->
                        <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 10px; padding: 18px;">
                            <strong style="color: #2563eb; font-size: 15px;">1. WordPress & WooCommerce Installation:</strong>
                            <ol style="margin: 10px 0 0 20px; line-height: 1.8;">
                                <li>Download the <code>softcents-voice-wordpress.zip</code> file above.</li>
                                <li>Log in to your WordPress Dashboard &rarr; Navigate to <strong>Plugins &rarr; Add New Plugin &rarr; Upload Plugin</strong>.</li>
                                <li>Choose the zip file, click <strong>Install Now</strong>, and then click <strong>Activate Plugin</strong>.</li>
                                <li>Navigate to <strong>Settings &rarr; Voice SMS Gateway</strong>.</li>
                                <li>Enter your <strong>API Bearer Token</strong>, <strong>Caller ID</strong> (e.g. <code>1</code>), and <strong>Audio Message ID</strong> (e.g. <code>12</code>), then click <strong>Save Settings</strong>.</li>
                            </ol>
                        </div>

                        <!-- WHMCS Guide -->
                        <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 10px; padding: 18px;">
                            <strong style="color: #d97706; font-size: 15px;">2. WHMCS Addon Module Installation:</strong>
                            <ol style="margin: 10px 0 0 20px; line-height: 1.8;">
                                <li>Download <code>softcents-voice-whmcs.zip</code> and extract the contents.</li>
                                <li>Upload the <code>modules/</code> and <code>includes/</code> folders directly to your WHMCS root directory.</li>
                                <li>Log in to your WHMCS Admin Area &rarr; Navigate to <strong>System Settings (or Setup) &rarr; Addon Modules</strong>.</li>
                                <li>Find <strong>Voice SMS BD Voice SMS Addon</strong> and click <strong>Activate</strong>.</li>
                                <li>Click <strong>Configure</strong>, select Full Administrator access, and enter your <strong>API Token</strong>, <strong>Caller ID</strong>, and <strong>Audio IDs</strong>.</li>
                            </ol>
                        </div>

                        <!-- Perfex CRM Guide -->
                        <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 10px; padding: 18px;">
                            <strong style="color: #059669; font-size: 15px;">3. Perfex CRM Module Installation:</strong>
                            <ol style="margin: 10px 0 0 20px; line-height: 1.8;">
                                <li>Download <code>softcents-voice-perfex.zip</code>.</li>
                                <li>Extract and upload the <code>softcents_voice</code> folder into your Perfex CRM <code>modules/</code> directory.</li>
                                <li>Log in to Perfex CRM as Administrator &rarr; Go to <strong>Setup &rarr; Modules</strong>.</li>
                                <li>Locate <strong>Voice SMS BD Voice SMS</strong> and click <strong>Activate</strong>.</li>
                                <li>Configure your API Key and default Audio ID under Settings.</li>
                            </ol>
                        </div>

                        <!-- Rise CRM Guide -->
                        <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 10px; padding: 18px;">
                            <strong style="color: #db2777; font-size: 15px;">4. Rise CRM Plugin Installation:</strong>
                            <ol style="margin: 10px 0 0 20px; line-height: 1.8;">
                                <li>Download <code>softcents-voice-rise.zip</code>.</li>
                                <li>Extract and upload the <code>Softcents_Voice</code> folder into your Rise CRM <code>plugins/</code> directory.</li>
                                <li>Log in as Admin &rarr; Navigate to <strong>Settings &rarr; Plugins</strong>.</li>
                                <li>Find the <strong>Voice SMS BD Voice SMS & Calling</strong> plugin and toggle it to <strong>Active</strong>.</li>
                                <li>Enter your credentials to start dispatching automated voice calls.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: SEND CALL (GET / BROWSER) -->
            <section class="doc-section" id="send-call-get">
                <div class="section-header">
                    <span class="section-badge">URL-Only / Browser Friendly</span>
                    <h2 class="section-title">Send Voice Call via Browser GET URL</h2>
                    <p class="section-subtitle">
                        Trigger an automated voice broadcast directly using a simple HTTP GET URL in your web browser address bar, webhooks, or automated applications.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method get">GET</span>
                            <span>https://vsms.softcents.com/api/calls/send</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #0284c7;">Browser Address Bar Friendly</span>
                    </div>

                    <div class="endpoint-desc">
                        Pass all parameters directly in the query string. Ideal for testing directly from browser bookmarks, WordPress plugins, WHMCS automation, microcontrollers (ESP32/Arduino), or legacy billing systems without building POST JSON payloads.
                    </div>

                    <div class="endpoint-body">
                        <h4 style="font-size: 13.5px; font-weight: 700; margin-bottom: 8px;">Query String Parameters:</h4>
                        <div class="table-scroll-hint">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                            Swipe horizontally to view all columns
                        </div>
                        <div class="table-responsive-container">
                            <table class="param-table">
                                <thead>
                                    <tr>
                                        <th>Parameter</th>
                                        <th>Type</th>
                                        <th>Requirement</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="param-name">api_key</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Your API Bearer token. (Accepted aliases: <code>api_token</code>, <code>token</code>).</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">caller_id</span></td>
                                        <td><span class="param-type">integer</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>The ID of your assigned caller CLI (e.g. <code>1</code>). Obtain from <code>/api/callers</code>.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">audio_id</span></td>
                                        <td><span class="param-type">integer</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>The ID of your uploaded & approved audio message file.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">phone_number</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Recipient mobile number (e.g. <code>01329646689</code>). Aliases: <code>recipient</code>, <code>to</code>.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">scheduled_at</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-opt">Optional</span></td>
                                        <td>Schedule future delivery (e.g., <code>2026-10-30 15:30:00</code>). Omit for instant call.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Browser URL Example Box -->
                        <h4 style="font-size: 13.5px; font-weight: 700; margin: 16px 0 8px;">Direct Browser URL Example:</h4>
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #38bdf8; font-weight: 600;">Browser URL / HTTP GET</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy URL</button>
                            </div>
                            <div class="code-content">
<pre>https://vsms.softcents.com/api/calls/send?api_key=YOUR_API_TOKEN&caller_id=1&audio_id=12&phone_number=01329646689</pre>
                            </div>
                        </div>

                        <!-- Code Examples -->
                        <div class="code-box">
                            <div class="code-box-header">
                                <div class="code-tabs">
                                    <button class="code-tab active" onclick="switchTab(this, 'get-call-curl')">cURL GET</button>
                                    <button class="code-tab" onclick="switchTab(this, 'get-call-php')">PHP (file_get_contents)</button>
                                    <button class="code-tab" onclick="switchTab(this, 'get-call-py')">Python GET</button>
                                </div>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy</button>
                            </div>
                            <div class="code-content" id="get-call-curl">
<pre>curl -X GET "https://vsms.softcents.com/api/calls/send?api_key=YOUR_API_TOKEN&caller_id=1&audio_id=12&phone_number=01329646689"</pre>
                            </div>
                            <div class="code-content" id="get-call-php" style="display: none;">
<pre>&lt;?php

$apiKey   = "YOUR_API_TOKEN";
$callerId = 1;
$audioId  = 12;
$phone    = "01329646689";

$url = "https://vsms.softcents.com/api/calls/send?api_key={$apiKey}&caller_id={$callerId}&audio_id={$audioId}&phone_number={$phone}";

$response = file_get_contents($url);
echo $response;
?&gt;</pre>
                            </div>
                            <div class="code-content" id="get-call-py" style="display: none;">
<pre>import requests

url = "https://vsms.softcents.com/api/calls/send"
params = {
    "api_key": "YOUR_API_TOKEN",
    "caller_id": 1,
    "audio_id": 12,
    "phone_number": "01329646689"
}

response = requests.get(url, params=params)
print(response.json())</pre>
                            </div>
                        </div>

                        <!-- Response -->
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #34d399; font-weight: 600;">Response: 201 Created</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                            </div>
                            <div class="code-content">
<pre>{
  "data": {
    "id": 1052,
    "uuid": "9d3e8a45-6712-4f89-9a1b-c7821e290f11",
    "caller_id": 1,
    "audio_id": 12,
    "phone_number": "+8801329646689",
    "status": "initiated",
    "duration": 0,
    "bill_duration": 0,
    "cost": "0.00",
    "created_at": "2026-10-29T08:15:00.000000Z"
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: SEND SINGLE CALL -->
            <section class="doc-section" id="send-call-post">
                <div class="section-header">
                    <span class="section-badge">Core Telephony API</span>
                    <h2 class="section-title">Send Voice Call (Single / Immediate)</h2>
                    <p class="section-subtitle">
                        Initiate an automated voice call to a recipient mobile number. When answered, the specified audio message will be played through high-definition carrier trunk lines.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method post">POST</span>
                            <span>https://vsms.softcents.com/api/calls</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #16a34a;">Content-Type: application/json</span>
                    </div>

                    <div class="endpoint-desc">
                        Sends an outbound voice call with the pre-approved audio file. Automatically normalizes Bangladesh mobile numbers (`01XXXXXXXXX`, `8801XXXXXXXXX`, or `+8801XXXXXXXXX`).
                    </div>

                    <div class="endpoint-body">
                        <h4 style="font-size: 13.5px; font-weight: 700; margin-bottom: 8px;">Request Body Parameters:</h4>
                        <div class="table-responsive-container">
                            <table class="param-table">
                                <thead>
                                    <tr>
                                        <th>Parameter</th>
                                        <th>Type</th>
                                        <th>Requirement</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="param-name">caller_id</span></td>
                                        <td><span class="param-type">integer</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>The ID of your assigned caller CLI (e.g. <code>1</code>). Obtain from <code>/api/callers</code>.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">audio_id</span></td>
                                        <td><span class="param-type">integer</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>The ID of your uploaded & approved audio file. Must have status <code>approved</code>.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">phone_number</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Recipient mobile number. Format: <code>013XXXXXXXX</code> or <code>+88013XXXXXXXX</code>.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">scheduled_at</span></td>
                                        <td><span class="param-type">datetime</span></td>
                                        <td><span class="param-opt">Optional</span></td>
                                        <td>Date and time to schedule the call (e.g., <code>2026-10-30 15:30:00</code>). Omit for instant call.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #34d399; font-weight: 600;">Response: 201 Created</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                            </div>
                            <div class="code-content">
<pre>{
  "data": {
    "id": 1052,
    "uuid": "9d3e8a45-6712-4f89-9a1b-c7821e290f11",
    "caller_id": 1,
    "audio_id": 12,
    "phone_number": "+8801329646689",
    "status": "initiated",
    "duration": 0,
    "bill_duration": 0,
    "cost": "0.00",
    "scheduled_at": null,
    "created_at": "2026-10-29T08:15:00.000000Z"
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: SEND OTP (GET / BROWSER) -->
            <section class="doc-section" id="send-otp-get">
                <div class="section-header">
                    <span class="section-badge">URL-Only / Browser Friendly</span>
                    <h2 class="section-title">Send Voice OTP via Browser GET URL</h2>
                    <p class="section-subtitle">
                        Trigger an instant OTP verification call with clear digit pronunciation directly from your browser address bar or webhook.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method get">GET</span>
                            <span>https://vsms.softcents.com/api/otp/send</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #0284c7;">Browser Address Bar Friendly</span>
                    </div>

                    <div class="endpoint-desc">
                        Pass the verification code, caller ID, and recipient number directly in the URL query string.
                    </div>

                    <div class="endpoint-body">
                        <h4 style="font-size: 13.5px; font-weight: 700; margin-bottom: 8px;">Query String Parameters:</h4>
                        <div class="table-scroll-hint">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                            Swipe horizontally to view all columns
                        </div>
                        <div class="table-responsive-container">
                            <table class="param-table">
                                <thead>
                                    <tr>
                                        <th>Parameter</th>
                                        <th>Type</th>
                                        <th>Requirement</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="param-name">api_key</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Your API Bearer token. (Alias: <code>api_token</code>, <code>token</code>).</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">caller_id</span></td>
                                        <td><span class="param-type">integer</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>The ID of your assigned caller CLI (e.g. <code>1</code>).</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">code</span></td>
                                        <td><span class="param-type">integer / string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>The OTP code (e.g. <code>582914</code>). Alias: <code>otp</code>.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">recipient</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Recipient mobile number (e.g. <code>01329646689</code>). Aliases: <code>phone_number</code>, <code>to</code>.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Direct Browser Link Box -->
                        <h4 style="font-size: 13.5px; font-weight: 700; margin: 16px 0 8px;">Direct Browser URL Example:</h4>
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #38bdf8; font-weight: 600;">Browser URL / HTTP GET</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy URL</button>
                            </div>
                            <div class="code-content">
<pre>https://vsms.softcents.com/api/otp/send?api_key=YOUR_API_TOKEN&caller_id=1&code=582914&recipient=01329646689</pre>
                            </div>
                        </div>

                        <!-- cURL GET -->
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #94a3b8; font-family: var(--font-mono);">cURL GET</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy</button>
                            </div>
                            <div class="code-content">
<pre>curl -X GET "https://vsms.softcents.com/api/otp/send?api_key=YOUR_API_TOKEN&caller_id=1&code=582914&recipient=01329646689"</pre>
                            </div>
                        </div>

                        <!-- Response -->
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #34d399; font-weight: 600;">Response: 201 Created</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                            </div>
                            <div class="code-content">
<pre>{
  "data": {
    "id": 1053,
    "uuid": "8b2f91c3-4211-4820-912c-da3814b720ee",
    "caller_id": 1,
    "phone_number": "+8801329646689",
    "type": "otp",
    "status": "initiated",
    "otp": "582914",
    "created_at": "2026-10-29T08:15:30.000000Z"
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: SEND VOICE OTP (JSON) -->
            <section class="doc-section" id="send-otp-post">
                <div class="section-header">
                    <span class="section-badge">Instant Verification</span>
                    <h2 class="section-title">Send Voice OTP Call</h2>
                    <p class="section-subtitle">
                        High-priority instant dispatch queue for 2FA, OTP verification, and transaction authorizations. Automatically speaks digit-by-digit codes via high-clarity voice IVR.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method post">POST</span>
                            <span>https://vsms.softcents.com/api/otp</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #16a34a;">Content-Type: application/json</span>
                    </div>

                    <div class="endpoint-desc">
                        Voice OTP calls bypass regular broadcast queues to ensure delivery within seconds. The recipient hears: <em>"Your verification code is 5 - 8 - 2 - 9 - 1 - 4"</em> twice.
                    </div>

                    <div class="endpoint-body">
                        <h4 style="font-size: 13.5px; font-weight: 700; margin-bottom: 8px;">Request Body Parameters:</h4>
                        <div class="table-responsive-container">
                            <table class="param-table">
                                <thead>
                                    <tr>
                                        <th>Parameter</th>
                                        <th>Type</th>
                                        <th>Requirement</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="param-name">caller_id</span></td>
                                        <td><span class="param-type">integer</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>The ID of your assigned caller CLI number (e.g. <code>1</code>).</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">recipient</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Recipient mobile phone number (e.g. <code>+8801329646689</code> or <code>01329646689</code>).</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">code</span></td>
                                        <td><span class="param-type">string / integer</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>The numeric OTP code (4 to 10 digits, e.g. <code>582914</code>).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #34d399; font-weight: 600;">Response: 201 Created</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                            </div>
                            <div class="code-content">
<pre>{
  "data": {
    "id": 1053,
    "uuid": "8b2f91c3-4211-4820-912c-da3814b720ee",
    "caller_id": 1,
    "phone_number": "+8801329646689",
    "type": "otp",
    "status": "initiated",
    "otp": "582914",
    "created_at": "2026-10-29T08:15:30.000000Z"
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: CHECK BALANCE -->
            <section class="doc-section" id="check-balance">
                <div class="section-header">
                    <span class="section-badge">Account & Billing</span>
                    <h2 class="section-title">Check Wallet Balance & Pulse Rate</h2>
                    <p class="section-subtitle">
                        Query your current available balance in BDT, pulse duration, and active billing rate per pulse.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method get">GET</span>
                            <span>https://vsms.softcents.com/api/account/balance</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #0284c7;">Authentication Required</span>
                    </div>

                    <div class="endpoint-body">
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #34d399; font-weight: 600;">Response: 200 OK</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                            </div>
                            <div class="code-content">
<pre>{
  "data": {
    "balance": 1500.50,
    "pulse_rate": 0.45,
    "pulse_duration": 30
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: LIST CALLERS -->
            <section class="doc-section" id="list-callers">
                <div class="section-header">
                    <span class="section-badge">SIP Trunks & CLIs</span>
                    <h2 class="section-title">List Approved Caller IDs (CLIs)</h2>
                    <p class="section-subtitle">
                        Retrieve the list of all caller phone numbers (CLIs) assigned and enabled on your account.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method get">GET</span>
                            <span>https://vsms.softcents.com/api/callers</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #0284c7;">Query Parameters: page, per_page</span>
                    </div>

                    <div class="endpoint-body">
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #34d399; font-weight: 600;">Response: 200 OK</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                            </div>
                            <div class="code-content">
<pre>{
  "data": [
    {
      "id": 1,
      "caller_number": "09617510210",
      "trunk_name": "Premium Carrier Trunk",
      "enabled": true
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 1
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: AUDIO MANAGEMENT -->
            <section class="doc-section" id="list-audio">
                <div class="section-header">
                    <span class="section-badge">Audio Recordings & TTS</span>
                    <h2 class="section-title">List Audio Recordings</h2>
                    <p class="section-subtitle">
                        List all uploaded and Text-to-Speech audio files. Only audios with status <code>approved</code> can be used in calls.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method get">GET</span>
                            <span>https://vsms.softcents.com/api/audio</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #0284c7;">Query Parameters: type (upload/tts), page</span>
                    </div>

                    <div class="endpoint-body">
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #34d399; font-weight: 600;">Response: 200 OK</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                            </div>
                            <div class="code-content">
<pre>{
  "data": [
    {
      "id": 12,
      "name": "Special Festival Promotion",
      "duration": 28,
      "type": "upload",
      "approval": "approved",
      "conversion_status": "completed",
      "created_at": "2026-10-28T14:20:00.000000Z"
    }
  ]
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: UPLOAD AUDIO -->
            <section class="doc-section" id="upload-audio">
                <div class="section-header">
                    <span class="section-badge">Media Upload</span>
                    <h2 class="section-title">Upload New Audio File</h2>
                    <p class="section-subtitle">
                        Upload custom audio broadcasts in MP3 or WAV format. Our media pipeline automatically converts the audio into telecommunication-ready 8kHz/16kHz Mono audio.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method post">POST</span>
                            <span>https://vsms.softcents.com/api/audio</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #16a34a;">Content-Type: multipart/form-data</span>
                    </div>

                    <div class="endpoint-body">
                        <div class="table-responsive-container">
                            <table class="param-table">
                                <thead>
                                    <tr>
                                        <th>Field</th>
                                        <th>Type</th>
                                        <th>Requirement</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="param-name">name</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Descriptive title of the audio message (e.g. <code>Campaign Announcement</code>).</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">type</span></td>
                                        <td><span class="param-type">string</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Must be <code>upload</code>.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="param-name">file</span></td>
                                        <td><span class="param-type">file (binary)</span></td>
                                        <td><span class="param-req">Required</span></td>
                                        <td>Audio file (.mp3 or .wav). Max size: 10MB.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ENDPOINT: CALL LOGS -->
            <section class="doc-section" id="get-calls">
                <div class="section-header">
                    <span class="section-badge">Reporting & Analytics</span>
                    <h2 class="section-title">Call History & Delivery Status</h2>
                    <p class="section-subtitle">
                        Retrieve historical call logs, delivery timestamps, duration in seconds, billed pulse duration, and final call status.
                    </p>
                </div>

                <div class="endpoint-card">
                    <div class="endpoint-header">
                        <div class="endpoint-path-wrap">
                            <span class="badge-method get">GET</span>
                            <span>https://vsms.softcents.com/api/calls</span>
                        </div>
                        <span style="font-size: 12px; font-weight: 600; color: #0284c7;">Query Parameters: page, per_page</span>
                    </div>

                    <div class="endpoint-body">
                        <div class="code-box">
                            <div class="code-box-header">
                                <span style="font-size: 12px; color: #34d399; font-weight: 600;">Response: 200 OK</span>
                                <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                            </div>
                            <div class="code-content">
<pre>{
  "data": [
    {
      "id": 1052,
      "uuid": "9d3e8a45-6712-4f89-9a1b-c7821e290f11",
      "caller_id": 1,
      "audio_id": 12,
      "phone_number": "+8801329646689",
      "status": "completed",
      "duration": 25,
      "bill_duration": 30,
      "cost": "0.45",
      "created_at": "2026-10-29T08:15:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "total": 1
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CALL STATUS REFERENCE -->
            <section class="doc-section" id="call-statuses">
                <div class="section-header">
                    <span class="section-badge">Telephony Lifecycle</span>
                    <h2 class="section-title">Call Status Reference</h2>
                    <p class="section-subtitle">
                        Calls move through distinct states in our Voice SMS telephony engine:
                    </p>
                </div>

                <div class="table-responsive-container">
                    <table class="param-table">
                        <thead>
                            <tr>
                                <th>Status Key</th>
                                <th>Meaning</th>
                                <th>Billing Impact</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code style="color: #0284c7; font-weight: 700;">initiated</code></td>
                                <td>Queued / Dispatched</td>
                                <td>None</td>
                                <td>Call request is accepted and sent to the carrier SIP gateway.</td>
                            </tr>
                            <tr>
                                <td><code style="color: #d97706; font-weight: 700;">ringing</code></td>
                                <td>Ringing</td>
                                <td>None</td>
                                <td>Recipient device is ringing.</td>
                            </tr>
                            <tr>
                                <td><code style="color: #2563eb; font-weight: 700;">in_progress</code></td>
                                <td>Answered & Playing</td>
                                <td>Active</td>
                                <td>User answered the call; audio message is streaming.</td>
                            </tr>
                            <tr>
                                <td><code style="color: #16a34a; font-weight: 700;">completed</code></td>
                                <td>Delivered / Completed</td>
                                <td>Billed</td>
                                <td>Call was answered and completed. Billed according to pulse duration.</td>
                            </tr>
                            <tr>
                                <td><code style="color: #64748b; font-weight: 700;">no_answer</code></td>
                                <td>No Answer</td>
                                <td>Not Billed</td>
                                <td>Call rang until timeout without being picked up.</td>
                            </tr>
                            <tr>
                                <td><code style="color: #e11d48; font-weight: 700;">busy</code></td>
                                <td>Line Busy / Rejected</td>
                                <td>Not Billed</td>
                                <td>Recipient declined the call or line was occupied.</td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">failed</code></td>
                                <td>Failed / Unreachable</td>
                                <td>Not Billed</td>
                                <td>Number unreachable, barred, or carrier routing failure.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- RESPONSE CODES -->
            <section class="doc-section" id="response-codes">
                <div class="section-header">
                    <span class="section-badge">Gateway Reference</span>
                    <h2 class="section-title">API Response Code Reference</h2>
                    <p class="section-subtitle">
                        Standard numerical status codes returned in the <code>code</code> field of all API responses.
                    </p>
                </div>

                <div class="table-scroll-hint">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                    Swipe horizontally to view all columns
                </div>

                <div class="table-responsive-container">
                    <table class="param-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Status</th>
                                <th>Message</th>
                                <th>Description</th>
                                <th>HTTP Equivalent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Success Codes (1000 Series) -->
                            <tr>
                                <td><code style="color: #16a34a; font-weight: 700;">1000</code></td>
                                <td><span style="color: #16a34a; font-weight: 600;">Success</span></td>
                                <td>Voice Call Submitted Successfully</td>
                                <td>Call accepted and queued for immediate telephony dispatch to carrier trunk.</td>
                                <td><span class="param-type">201 Created</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #16a34a; font-weight: 700;">1001</code></td>
                                <td><span style="color: #16a34a; font-weight: 600;">Success</span></td>
                                <td>Voice OTP Dispatched Successfully</td>
                                <td>Instant priority OTP call dispatched with text-to-speech audio pronunciation.</td>
                                <td><span class="param-type">201 Created</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #0284c7; font-weight: 700;">1002</code></td>
                                <td><span style="color: #0284c7; font-weight: 600;">Success</span></td>
                                <td>Request Processed Successfully</td>
                                <td>Query processed successfully (Wallet Balance, Active Caller IDs, Audio List).</td>
                                <td><span class="param-type">200 OK</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #0284c7; font-weight: 700;">1003</code></td>
                                <td><span style="color: #0284c7; font-weight: 600;">Success</span></td>
                                <td>Call History / Delivery Report Available</td>
                                <td>Historical call logs and delivery metadata returned.</td>
                                <td><span class="param-type">200 OK</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #16a34a; font-weight: 700;">1004</code></td>
                                <td><span style="color: #16a34a; font-weight: 600;">Success</span></td>
                                <td>Audio Uploaded & Converted</td>
                                <td>Audio file uploaded and successfully converted to telephony-native mono format.</td>
                                <td><span class="param-type">201 Created</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #16a34a; font-weight: 700;">1005</code></td>
                                <td><span style="color: #16a34a; font-weight: 600;">Success</span></td>
                                <td>Bulk Campaign Scheduled</td>
                                <td>Bulk voice broadcast campaign scheduled across designated contact groups.</td>
                                <td><span class="param-type">201 Created</span></td>
                            </tr>

                            <!-- Authentication & Validation Errors (2000 Series) -->
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2001</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>API Key / Bearer Token Missing</td>
                                <td>No API token was passed in the <code>Authorization: Bearer &lt;token&gt;</code> header.</td>
                                <td><span class="param-type">401 Unauthorized</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2002</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Invalid or Expired API Token</td>
                                <td>The provided API token is invalid, revoked, or has expired.</td>
                                <td><span class="param-type">401 Unauthorized</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2003</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Your IP Address is Not Whitelisted</td>
                                <td>Request origin IP is blocked. Add it under your Portal Security / IP Whitelist.</td>
                                <td><span class="param-type">403 Forbidden</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2004</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Missing Required Parameter</td>
                                <td>One of <code>caller_id</code>, <code>audio_id</code>, or <code>phone_number</code> is missing.</td>
                                <td><span class="param-type">422 Unprocessable</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2005</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Invalid Caller ID (CLI)</td>
                                <td>The specified <code>caller_id</code> does not exist, is disabled, or not assigned to your account.</td>
                                <td><span class="param-type">422 Unprocessable</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2006</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Invalid Mobile Number</td>
                                <td>Recipient phone number is invalid or formatted incorrectly (e.g. not a valid BD number).</td>
                                <td><span class="param-type">422 Unprocessable</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2007</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Invalid or Unapproved Audio ID</td>
                                <td>Audio ID is not found, not owned by account, or still pending admin approval.</td>
                                <td><span class="param-type">422 Unprocessable</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2008</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Invalid OTP Code Format</td>
                                <td>The OTP code must be numeric with 4 to 10 digits.</td>
                                <td><span class="param-type">422 Unprocessable</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">2009</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Unsupported Audio Format or Size Limit</td>
                                <td>Only .mp3 and .wav files are supported. Maximum allowed file size is 10MB.</td>
                                <td><span class="param-type">422 Unprocessable</span></td>
                            </tr>

                            <!-- Balance & Account Errors (3000 Series) -->
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">3000</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Insufficient Balance</td>
                                <td>Wallet balance is lower than the required pulse cost to initiate this voice call.</td>
                                <td><span class="param-type">422 Unprocessable</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">3001</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Account Inactive or Pending Approval</td>
                                <td>Account is unapproved, pending KYC verification, or temporarily suspended.</td>
                                <td><span class="param-type">403 Forbidden</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">3002</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Tariff Plan Not Assigned</td>
                                <td>No active billing pulse rate is configured for this account. Contact admin.</td>
                                <td><span class="param-type">422 Unprocessable</span></td>
                            </tr>

                            <!-- System & Telephony Errors (4000 - 5000 Series) -->
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">4000</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Carrier Trunk Gateway Timeout</td>
                                <td>Carrier SIP trunk gateway did not respond within timeout period.</td>
                                <td><span class="param-type">504 Gateway Timeout</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">4001</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Telephony Channel Congestion</td>
                                <td>Trunk concurrency limit reached. Please retry in a few moments.</td>
                                <td><span class="param-type">503 Service Unavailable</span></td>
                            </tr>
                            <tr>
                                <td><code style="color: #dc2626; font-weight: 700;">5000</code></td>
                                <td><span style="color: #dc2626; font-weight: 600;">Error</span></td>
                                <td>Internal Telephony Server Error</td>
                                <td>Unexpected exception during call creation. Our team has been notified.</td>
                                <td><span class="param-type">500 Server Error</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Standard JSON Response Example Cards -->
                <div style="margin-top: 28px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 12px;">Standard JSON Response Structures</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #16a34a; margin-bottom: 6px;">Success Response Format (Code 1000):</div>
                            <div class="code-box" style="margin-top: 0;">
                                <div class="code-box-header">
                                    <span style="font-size: 12px; color: #34d399; font-weight: 600;">HTTP 201 Created</span>
                                    <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                                </div>
                                <div class="code-content">
<pre>{
  "status": "success",
  "code": 1000,
  "message": "Voice Call Submitted Successfully",
  "data": {
    "id": 1052,
    "uuid": "9d3e8a45-6712-4f89-9a1b-c7821e290f11",
    "caller_id": 1,
    "audio_id": 12,
    "phone_number": "+8801329646689",
    "status": "initiated",
    "duration": 0,
    "bill_duration": 0,
    "cost": "0.00",
    "created_at": "2026-10-29T08:15:00.000000Z"
  }
}</pre>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #dc2626; margin-bottom: 6px;">Error Response Format (Code 3000):</div>
                            <div class="code-box" style="margin-top: 0;">
                                <div class="code-box-header">
                                    <span style="font-size: 12px; color: #f87171; font-weight: 600;">HTTP 422 Unprocessable</span>
                                    <button class="copy-btn" onclick="copyParentCode(this)">Copy JSON</button>
                                </div>
                                <div class="code-content">
<pre>{
  "status": "error",
  "code": 3000,
  "message": "Insufficient Balance. Please recharge your wallet to place calls.",
  "errors": {
    "balance": [
      "Your available balance (BDT 0.10) is lower than the pulse rate (BDT 0.45)."
    ]
  }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Standard HTTP Status Codes -->
                <div style="margin-top: 28px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Standard HTTP Header Codes</h3>
                    <div class="table-responsive-container">
                        <table class="param-table">
                            <thead>
                                <tr>
                                    <th>HTTP Code</th>
                                    <th>Status</th>
                                    <th>Condition</th>
                                    <th>Resolution</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code style="color: #16a34a; font-weight: 700;">200 OK</code></td>
                                    <td>Success</td>
                                    <td>Query processed successfully (Balance, Callers, Audio list).</td>
                                    <td>Payload included in <code>data</code> wrapper.</td>
                                </tr>
                                <tr>
                                    <td><code style="color: #16a34a; font-weight: 700;">201 Created</code></td>
                                    <td>Created</td>
                                    <td>Call, OTP or Audio created and accepted into queue.</td>
                                    <td>Contains new record ID and initial status.</td>
                                </tr>
                                <tr>
                                    <td><code style="color: #dc2626; font-weight: 700;">401 Unauthorized</code></td>
                                    <td>Auth Failed</td>
                                    <td>Missing, invalid, or expired API Bearer Token.</td>
                                    <td>Provide valid token in <code>Authorization: Bearer &lt;token&gt;</code> header.</td>
                                </tr>
                                <tr>
                                    <td><code style="color: #dc2626; font-weight: 700;">403 Forbidden</code></td>
                                    <td>Forbidden</td>
                                    <td>Audio or Caller ID does not belong to this account, or IP blocked.</td>
                                    <td>Check account permissions and IP whitelisting.</td>
                                </tr>
                                <tr>
                                    <td><code style="color: #dc2626; font-weight: 700;">422 Unprocessable</code></td>
                                    <td>Validation Error</td>
                                    <td>Invalid phone number, unapproved audio, or insufficient wallet balance.</td>
                                    <td>Check the detailed error messages in the <code>errors</code> object.</td>
                                </tr>
                                <tr>
                                    <td><code style="color: #dc2626; font-weight: 700;">500 Error</code></td>
                                    <td>Server Error</td>
                                    <td>Internal SIP or telephony routing failure.</td>
                                    <td>Retry request or contact Voice SMS BD technical support.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- SDK EXAMPLES -->
            <section class="doc-section" id="sdk-examples">
                <div class="section-header">
                    <span class="section-badge">Developer Integration</span>
                    <h2 class="section-title">Multi-Language Code Examples</h2>
                    <p class="section-subtitle">
                        Production-ready code snippets to integrate Voice SMS into your software stack.
                    </p>
                </div>

                <div class="code-box">
                    <div class="code-box-header">
                        <div class="code-tabs">
                            <button class="code-tab active" onclick="switchTab(this, 'ex-php')">PHP</button>
                            <button class="code-tab" onclick="switchTab(this, 'ex-python')">Python</button>
                            <button class="code-tab" onclick="switchTab(this, 'ex-node')">Node.js</button>
                            <button class="code-tab" onclick="switchTab(this, 'ex-csharp')">C# (.NET)</button>
                        </div>
                        <button class="copy-btn" onclick="copyParentCode(this)">Copy Code</button>
                    </div>

                    <div class="code-content" id="ex-php">
<pre>&lt;?php

$apiKey = "YOUR_API_TOKEN";
$url = "https://vsms.softcents.com/api/calls";

$data = [
    "caller_id"    => 1,
    "audio_id"     => 12,
    "phone_number" => "01329646689"
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer {$apiKey}",
    "Accept: application/json",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Status: {$httpCode}\nResponse: {$response}\n";
?&gt;</pre>
                    </div>

                    <div class="code-content" id="ex-python" style="display: none;">
<pre>import requests

api_key = "YOUR_API_TOKEN"
url = "https://vsms.softcents.com/api/calls"

payload = {
    "caller_id": 1,
    "audio_id": 12,
    "phone_number": "01329646689"
}

headers = {
    "Authorization": f"Bearer {api_key}",
    "Accept": "application/json",
    "Content-Type": "application/json"
}

response = requests.post(url, json=payload, headers=headers)
print("Status:", response.status_code)
print("Response:", response.json())</pre>
                    </div>

                    <div class="code-content" id="ex-node" style="display: none;">
<pre>const axios = require('axios');

const apiKey = 'YOUR_API_TOKEN';
const url = 'https://vsms.softcents.com/api/calls';

const payload = {
  caller_id: 1,
  audio_id: 12,
  phone_number: '01329646689'
};

axios.post(url, payload, {
  headers: {
    'Authorization': `Bearer ${apiKey}`,
    'Accept': 'application/json',
    'Content-Type': 'application/json'
  }
})
.then(response => {
  console.log('Call Created:', response.data);
})
.catch(error => {
  console.error('Error:', error.response ? error.response.data : error.message);
});</pre>
                    </div>

                    <div class="code-content" id="ex-csharp" style="display: none;">
<pre>using System;
using System.Net.Http;
using System.Text;
using System.Threading.Tasks;

class Program
{
    static async Task Main()
    {
        var client = new HttpClient();
        var url = "https://vsms.softcents.com/api/calls";
        var apiKey = "YOUR_API_TOKEN";

        client.DefaultRequestHeaders.Add("Authorization", $"Bearer {apiKey}");
        client.DefaultRequestHeaders.Add("Accept", "application/json");

        var json = "{\"caller_id\":1,\"audio_id\":12,\"phone_number\":\"01329646689\"}";
        var content = new StringContent(json, Encoding.UTF8, "application/json");

        var response = await client.PostAsync(url, content);
        var result = await response.Content.ReadAsStringAsync();

        Console.WriteLine($"Status: {response.StatusCode}");
        Console.WriteLine($"Response: {result}");
    }
}</pre>
                    </div>
                </div>
            </section>

            <!-- FAQ SECTION -->
            <section class="doc-section" id="faq">
                <div class="section-header">
                    <span class="section-badge">Help & FAQ</span>
                    <h2 class="section-title">Frequently Asked Questions</h2>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>What phone number formats are accepted?</span>
                        <svg class="faq-arrow" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    <div class="faq-answer">
                        The gateway automatically cleans and standardizes Bangladesh phone numbers. You can send numbers as:
                        <ul style="margin: 8px 0 8px 20px;">
                            <li>11 digits: <code>01329646689</code></li>
                            <li>13 digits: <code>8801329646689</code></li>
                            <li>E.164: <code>+8801329646689</code></li>
                        </ul>
                        Hyphens, spaces, and parentheses are automatically stripped before dispatch.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How are voice calls billed?</span>
                        <svg class="faq-arrow" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    <div class="faq-answer">
                        Billing is pulse-based (e.g. 15-second or 30-second pulses) according to your assigned tariff plan. <strong>Unanswered, busy, or failed calls are completely free of charge.</strong> You are only billed when the recipient answers the call.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>What audio format is required for uploads?</span>
                        <svg class="faq-arrow" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    <div class="faq-answer">
                        Upload standard <strong>MP3</strong> or <strong>WAV</strong> files (maximum 10MB). For the clearest telephony audio experience, we recommend Mono channel recordings at 8kHz or 16kHz sampling rate. Our audio engine converts uploads into telecom-standard telephony codecs.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Can I schedule voice broadcasts for a specific time?</span>
                        <svg class="faq-arrow" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    <div class="faq-answer">
                        Yes! Simply pass the <code>scheduled_at</code> parameter in <code>YYYY-MM-DD HH:MM:SS</code> format (e.g. <code>2026-10-30 10:00:00</code>). The system will automatically place the call at the scheduled minute.
                    </div>
                </div>
            </section>

            <!-- SUPPORT & CONTACT -->
            <section class="doc-section" id="support">
                <div class="section-header">
                    <span class="section-badge">24/7 Developer Care</span>
                    <h2 class="section-title">Developer Support & Integration Assistance</h2>
                    <p class="section-subtitle">
                        Need assistance with high-volume TPS limits, custom CRM integrations, or telephony setup? Our engineering team is ready to help.
                    </p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-top: 20px;">
                    <div style="border: 1px solid var(--border); padding: 18px; border-radius: 12px; background: #ffffff;">
                        <div style="font-weight: 700; font-size: 15px; margin-bottom: 6px; color: var(--text-main);">Technical Helpdesk</div>
                        <p style="font-size: 13.5px; color: var(--text-muted); margin-bottom: 12px;">Submit tickets directly through your customer portal.</p>
                        <a href="/support/support-tickets" style="color: var(--primary); font-weight: 600; text-decoration: none; font-size: 13.5px;">Open Support Ticket &rarr;</a>
                    </div>
                    <div style="border: 1px solid var(--border); padding: 18px; border-radius: 12px; background: #ffffff;">
                        <div style="font-weight: 700; font-size: 15px; margin-bottom: 6px; color: var(--text-main);">Voice SMS BD Official</div>
                        <p style="font-size: 13.5px; color: var(--text-muted); margin-bottom: 12px;">Email: support@softcents.com<br>Web: vsms.softcents.com</p>
                        <a href="https://vsms.softcents.com" target="_blank" style="color: var(--primary); font-weight: 600; text-decoration: none; font-size: 13.5px;">Visit Website &rarr;</a>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="docs-footer">
                <div>&copy; 2026 Voice SMS BD. All rights reserved. Carrier-grade Voice SMS & IVR Gateway.</div>
                <div style="display: flex; gap: 16px;">
                    <a href="/terms" style="color: var(--text-dim); text-decoration: none;">Terms of Service</a>
                    <a href="/login" style="color: var(--text-dim); text-decoration: none;">Customer Login</a>
                </div>
            </footer>

        </main>
    </div>

    <!-- Scripts -->
    <script>
        function openSidebar() {
            document.getElementById('sidebar').classList.add('open');
            document.getElementById('sidebarBackdrop').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarBackdrop').classList.remove('active');
            document.body.style.overflow = '';
        }

        function handleNavClick() {
            if (window.innerWidth <= 960) {
                closeSidebar();
            }
        }

        function switchTab(btn, contentId) {
            const parent = btn.closest('.code-box');
            parent.querySelectorAll('.code-tab').forEach(t => t.classList.remove('active'));
            parent.querySelectorAll('.code-content').forEach(c => c.style.display = 'none');

            btn.classList.add('active');
            const target = parent.querySelector('#' + contentId);
            if (target) {
                target.style.display = 'block';
            }
        }

        function copyParentCode(btn) {
            const parent = btn.closest('.code-box');
            const activeCode = parent.querySelector('.code-content:not([style*="display: none"]) code') ||
                               parent.querySelector('.code-content:not([style*="display: none"]) pre') ||
                               parent.querySelector('.code-content pre');
            if (activeCode) {
                const text = activeCode.innerText;
                navigator.clipboard.writeText(text).then(() => {
                    const originalText = btn.innerText;
                    btn.innerText = 'Copied!';
                    btn.classList.add('copied');
                    setTimeout(() => {
                        btn.innerText = originalText;
                        btn.classList.remove('copied');
                    }, 2000);
                }).catch(() => {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    btn.innerText = 'Copied!';
                    btn.classList.add('copied');
                    setTimeout(() => {
                        btn.innerText = 'Copy';
                        btn.classList.remove('copied');
                    }, 2000);
                });
            }
        }

        function toggleFaq(el) {
            el.parentElement.classList.toggle('open');
        }

        function filterSidebarNav(query) {
            const q = query.toLowerCase().trim();
            const navItems = document.querySelectorAll('.sidebar-nav .nav-item');
            navItems.forEach(item => {
                const text = item.innerText.toLowerCase();
                if (!q || text.includes(q)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function updateLiveSnippets() {
            const token = document.getElementById('genToken').value.trim() || 'YOUR_API_TOKEN';
            const callerId = document.getElementById('genCallerId').value.trim() || '1';
            const audioId = document.getElementById('genAudioId').value.trim() || '12';
            const phone = document.getElementById('genPhone').value.trim() || '01329646689';
            const otpCode = document.getElementById('genOtpCode').value.trim() || '582914';

            // Browser Call URL (GET)
            const browserCallUrl = `https://vsms.softcents.com/api/calls/send?api_key=${encodeURIComponent(token)}&caller_id=${callerId}&audio_id=${audioId}&phone_number=${encodeURIComponent(phone)}`;
            const browserCallEl = document.getElementById('liveBrowserCallUrl');
            if (browserCallEl) browserCallEl.innerText = browserCallUrl;
            const linkCall = document.getElementById('liveBrowserCallLink');
            if (linkCall) linkCall.href = browserCallUrl;

            // Browser OTP URL (GET)
            const browserOtpUrl = `https://vsms.softcents.com/api/otp/send?api_key=${encodeURIComponent(token)}&caller_id=${callerId}&code=${otpCode}&recipient=${encodeURIComponent(phone)}`;
            const browserOtpEl = document.getElementById('liveBrowserOtpUrl');
            if (browserOtpEl) browserOtpEl.innerText = browserOtpUrl;
            const linkOtp = document.getElementById('liveBrowserOtpLink');
            if (linkOtp) linkOtp.href = browserOtpUrl;

            // cURL Call
            const curlCode = `curl -X POST "https://vsms.softcents.com/api/calls" \\
  -H "Authorization: Bearer ${token}" \\
  -H "Accept: application/json" \\
  -H "Content-Type: application/json" \\
  -d '{
    "caller_id": ${callerId},
    "audio_id": ${audioId},
    "phone_number": "${phone}"
  }'`;
            document.getElementById('liveCurlCode').innerText = curlCode;

            // PHP Call
            const phpCode = '<\x3Fphp\n\n' +
`$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://vsms.softcents.com/api/calls",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => json_encode([
    "caller_id" => ${callerId},
    "audio_id" => ${audioId},
    "phone_number" => "${phone}"
  ]),
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer ${token}",
    "Accept: application/json",
    "Content-Type: application/json"
  ],
]);

$response = curl_exec($curl);
curl_close($curl);
echo $response;`;
            document.getElementById('livePhpCode').innerText = phpCode;

            // Python Call
            const pythonCode = `import requests

url = "https://vsms.softcents.com/api/calls"
headers = {
    "Authorization": "Bearer ${token}",
    "Accept": "application/json",
    "Content-Type": "application/json"
}
payload = {
    "caller_id": ${callerId},
    "audio_id": ${audioId},
    "phone_number": "${phone}"
}

response = requests.post(url, json=payload, headers=headers)
print(response.json())`;
            document.getElementById('livePythonCode').innerText = pythonCode;

            // Node.js Call
            const nodeCode = `const axios = require('axios');

axios.post('https://vsms.softcents.com/api/calls', {
  caller_id: ${callerId},
  audio_id: ${audioId},
  phone_number: '${phone}'
}, {
  headers: {
    'Authorization': 'Bearer ${token}',
    'Accept': 'application/json',
    'Content-Type': 'application/json'
  }
})
.then(res => console.log(res.data))
.catch(err => console.error(err.response ? err.response.data : err));`;
            document.getElementById('liveNodeCode').innerText = nodeCode;

            // OTP Call cURL
            const otpCurl = `curl -X POST "https://vsms.softcents.com/api/otp" \\
  -H "Authorization: Bearer ${token}" \\
  -H "Accept: application/json" \\
  -H "Content-Type: application/json" \\
  -d '{
    "caller_id": ${callerId},
    "recipient": "${phone}",
    "code": "${otpCode}"
  }'`;
            document.getElementById('liveOtpCode').innerText = otpCurl;
        }

        // Active Scrollspy
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section[id]');
            const navItems = document.querySelectorAll('.sidebar-nav .nav-item');
            let current = '';

            sections.forEach(sec => {
                const top = sec.offsetTop;
                if (window.pageYOffset >= top - 120) {
                    current = sec.getAttribute('id');
                }
            });

            if (current) {
                navItems.forEach(item => {
                    item.classList.remove('active');
                    if (item.getAttribute('href') === '#' + current) {
                        item.classList.add('active');
                    }
                });
            }
        });

        // Initialize generator on load
        updateLiveSnippets();
    </script>
</body>
</html>
