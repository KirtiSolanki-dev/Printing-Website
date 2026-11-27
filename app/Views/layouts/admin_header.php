<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Admin Portal | Indu Printers') ?></title>
  <base href="<?= htmlspecialchars(BASE_URL) ?>/">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <style>
    :root {
      --cyan: #00CFFF;
      --magenta: #FF00AA;
      --yellow: #FFD500;
      --cmyk-gradient: linear-gradient(90deg, #00CFFF, #FF00AA, #FFD500);
      --sidebar-bg: #0F172A;
      --sidebar-active: #1E293B;
      --sidebar-text: #94A3B8;
      --content-bg: #F1F5F9;
      --card-bg: #FFFFFF;
      --text-main: #0F172A;
      --text-muted: #64748B;
      --border-color: #E2E8F0;
      --topbar-height: 68px;
      --sidebar-width: 260px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: var(--content-bg);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
    }

    /* Sidebar */
    .admin-sidebar {
      width: var(--sidebar-width);
      background-color: var(--sidebar-bg);
      color: var(--sidebar-text);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      z-index: 1000;
      transition: transform 0.3s ease;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.16);
    }

    .admin-sidebar::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: var(--cmyk-gradient);
      z-index: 2;
    }

    .sidebar-brand {
      height: var(--topbar-height);
      background: #0B1324;
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      text-decoration: none;
    }

    .sidebar-brand img {
      height: 44px;
      width: auto;
      object-fit: contain;
    }

    .sidebar-brand-title {
      font-size: 0.95rem;
      font-weight: 700;
      color: #FFFFFF;
      line-height: 1.15;
    }

    .sidebar-brand-sub {
      font-size: 0.68rem;
      letter-spacing: 0.14em;
      color: var(--cyan);
      text-transform: uppercase;
      font-weight: 600;
      display: block;
    }

    .sidebar-menu {
      flex: 1;
      overflow-y: auto;
      padding: 18px 0;
      list-style: none;
    }

    .sidebar-menu-item {
      margin-bottom: 4px;
    }

    .sidebar-link {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 20px;
      color: #CBD5E1;
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 500;
      transition: all 0.2s;
      border-left: 4px solid transparent;
    }

    .sidebar-link-label {
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    .sidebar-link:hover {
      color: #FFFFFF;
      background: rgba(255, 255, 255, 0.05);
      border-left-color: var(--cyan);
    }

    .sidebar-link.active {
      color: #FFFFFF;
      background: var(--sidebar-active);
      border-left-color: var(--magenta);
      font-weight: 600;
    }

    .sidebar-badge {
      font-size: 0.72rem;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 10px;
      background: var(--yellow);
      color: #0F172A;
    }

    .sidebar-badge-cyan {
      background: var(--cyan);
      color: #0F172A;
    }

    /* Main & Topbar */
    .admin-main {
      flex: 1;
      margin-left: var(--sidebar-width);
      display: flex;
      flex-direction: column;
      min-width: 0;
      transition: margin-left 0.3s ease;
    }

    .admin-topbar {
      height: var(--topbar-height);
      background: #FFFFFF;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 24px;
      position: sticky;
      top: 0;
      z-index: 900;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }

    .topbar-left {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .topbar-toggle-btn {
      background: none;
      border: none;
      color: #475569;
      font-size: 1.25rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border-radius: 8px;
      transition: background 0.2s;
    }

    .topbar-toggle-btn:hover {
      background: #F1F5F9;
      color: var(--magenta);
    }

    .topbar-search-form {
      position: relative;
    }

    .topbar-search-input {
      padding: 8px 14px 8px 36px;
      background: #F8FAFC;
      border: 1px solid #CBD5E1;
      border-radius: 8px;
      font-size: 0.86rem;
      color: #0F172A;
      width: 240px;
      outline: none;
      transition: all 0.2s;
    }

    .topbar-search-input:focus {
      border-color: var(--cyan);
      background: #FFFFFF;
      width: 290px;
      box-shadow: 0 0 0 3px rgba(0, 207, 255, 0.15);
    }

    .topbar-search-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #94A3B8;
      font-size: 0.85rem;
      pointer-events: none;
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .topbar-notifications {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .notif-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 12px;
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      border-radius: 20px;
      text-decoration: none;
      font-size: 0.76rem;
      font-weight: 600;
      color: #475569;
      transition: all 0.2s;
    }

    .notif-pill:hover {
      background: #F1F5F9;
      color: #0F172A;
    }

    .notif-count {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 1px 7px;
      border-radius: 10px;
      font-size: 0.7rem;
      font-weight: 700;
      color: #FFFFFF;
      min-width: 20px;
    }

    .badge-orange { background: #EA580C; }
    .badge-cyan { background: #0284C7; }
    .badge-purple { background: #6366F1; }

    .topbar-user {
      display: flex;
      align-items: center;
      gap: 10px;
      padding-left: 16px;
      border-left: 1px solid var(--border-color);
    }

    .topbar-user-avatar {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: linear-gradient(135deg, #00CFFF, #FF00AA);
      color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 0.95rem;
    }

    .topbar-user-info {
      line-height: 1.25;
    }

    .topbar-user-name {
      font-size: 0.85rem;
      font-weight: 600;
      color: #0F172A;
    }

    .topbar-user-role {
      font-size: 0.72rem;
      color: #64748B;
    }

    .topbar-logout-link {
      color: #EF4444;
      text-decoration: none;
      font-size: 0.8rem;
      font-weight: 600;
      margin-left: 6px;
      padding: 6px 10px;
      border-radius: 8px;
      background: #FEF2F2;
      transition: background 0.15s;
    }

    .topbar-logout-link:hover {
      background: #FEE2E2;
    }

    .admin-content {
      padding: 24px;
      flex: 1;
    }

    /* Split Stat Cards */
    .stats-split-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 24px;
    }

    .stat-split-card {
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
      min-height: 92px;
      color: #FFFFFF;
    }

    .stat-split-left {
      flex: 1;
      padding: 16px 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .stat-split-right {
      width: 90px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      font-weight: 800;
      background: rgba(0, 0, 0, 0.14);
    }

    .stat-split-tag {
      font-size: 0.72rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      opacity: 0.9;
      font-weight: 600;
    }

    .stat-split-title {
      font-size: 1.2rem;
      font-weight: 700;
      margin-top: 2px;
    }

    .card-theme-indigo { background: linear-gradient(135deg, #4F46E5, #6366F1); }
    .card-theme-orange { background: linear-gradient(135deg, #EA580C, #F97316); }
    .card-theme-cyan   { background: linear-gradient(135deg, #0284C7, #00CFFF); }
    .card-theme-green  { background: linear-gradient(135deg, #16A34A, #22C55E); }

    /* Panels & Tables */
    .bottom-grid {
      display: grid;
      grid-template-columns: 0.9fr 1.3fr;
      gap: 20px;
      margin-bottom: 24px;
    }

    .table-panel {
      background: var(--card-bg);
      border-radius: 12px;
      border: 1px solid var(--border-color);
      padding: 20px;
      box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
      overflow-x: auto;
    }

    .chart-header {
      font-size: 0.8rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #64748B;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .admin-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.86rem;
      text-align: left;
    }

    .admin-table th {
      padding: 11px 12px;
      font-size: 0.72rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #64748B;
      border-bottom: 2px solid var(--border-color);
    }

    .admin-table td {
      padding: 13px 12px;
      border-bottom: 1px solid #F1F5F9;
      color: #1E293B;
      vertical-align: middle;
    }

    .admin-table tr:hover td {
      background-color: #F8FAFC;
    }

    .status-pill {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: capitalize;
    }
    .status-new         { background: #FEF3C7; color: #B45309; }
    .status-in_progress { background: #E0F2FE; color: #0369A1; }
    .status-quoted      { background: #EDE9FE; color: #6D28D9; }
    .status-completed   { background: #DCFCE7; color: #15803D; }

    .progress-bar-wrap {
      width: 100%;
      height: 8px;
      background: #E2E8F0;
      border-radius: 6px;
      overflow: hidden;
    }

    .progress-bar-fill {
      height: 100%;
      border-radius: 6px;
    }

    .admin-sidebar-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.65);
      backdrop-filter: blur(3px);
      z-index: 998;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
    }

    .admin-sidebar-overlay.open {
      opacity: 1;
      pointer-events: auto;
    }

    @media (max-width: 1024px) {
      .stats-split-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .bottom-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .admin-sidebar {
        transform: translateX(-100%);
      }
      .admin-sidebar.open {
        transform: translateX(0);
      }
      .admin-main {
        margin-left: 0 !important;
      }
      .topbar-search-form,
      .topbar-notifications,
      .topbar-user-info {
        display: none;
      }
      .stats-split-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="admin-sidebar-overlay" id="adminSidebarOverlay" onclick="toggleSidebar()"></div>

  <aside class="admin-sidebar" id="adminSidebar">
    <a href="index.php?url=admin/dashboard" class="sidebar-brand">
      <img src="assets/logo.png" alt="Indu Printers Logo">
      <div>
        <div class="sidebar-brand-title">Indu Printers</div>
        <span class="sidebar-brand-sub">Admin Console</span>
      </div>
    </a>

    <ul class="sidebar-menu">
      <li class="sidebar-menu-item">
        <a href="index.php?url=admin/dashboard" class="sidebar-link <?= (($currentAdminTab ?? '') === 'dashboard') ? 'active' : '' ?>">
          <span class="sidebar-link-label"><i class="fa-solid fa-chart-pie"></i> Dashboard</span>
        </a>
      </li>

      <li class="sidebar-menu-item">
        <a href="index.php?url=admin/inquiries" class="sidebar-link <?= (($currentAdminTab ?? '') === 'inquiries' && empty($_GET['status'])) ? 'active' : '' ?>">
          <span class="sidebar-link-label"><i class="fa-solid fa-inbox"></i> All Enquiries</span>
          <span class="sidebar-badge"><?= $stats['new'] ?? 0 ?> New</span>
        </a>
      </li>

      <li class="sidebar-menu-item">
        <a href="index.php?url=admin/inquiries&status=in_progress" class="sidebar-link <?= (($_GET['status'] ?? '') === 'in_progress') ? 'active' : '' ?>">
          <span class="sidebar-link-label"><i class="fa-solid fa-print"></i> In Production</span>
          <span class="sidebar-badge sidebar-badge-cyan"><?= $stats['in_progress'] ?? 0 ?></span>
        </a>
      </li>

      <li class="sidebar-menu-item">
        <a href="index.php?url=admin/inquiries&status=quoted" class="sidebar-link <?= (($_GET['status'] ?? '') === 'quoted') ? 'active' : '' ?>">
          <span class="sidebar-link-label"><i class="fa-solid fa-file-invoice-dollar"></i> Quoted</span>
        </a>
      </li>

      <li class="sidebar-menu-item">
        <a href="index.php?url=admin/inquiries&status=completed" class="sidebar-link <?= (($_GET['status'] ?? '') === 'completed') ? 'active' : '' ?>">
          <span class="sidebar-link-label"><i class="fa-solid fa-circle-check"></i> Completed</span>
        </a>
      </li>

      <li class="sidebar-menu-item" style="margin-top: 24px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 14px;">
        <a href="index.php?url=home" target="_blank" class="sidebar-link" style="color: #38BDF8;">
          <span class="sidebar-link-label"><i class="fa-solid fa-globe"></i> View Live Website</span>
          <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.78rem;"></i>
        </a>
      </li>
    </ul>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <div class="topbar-left">
        <button class="topbar-toggle-btn" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
          <i class="fa-solid fa-bars"></i>
        </button>

        <form class="topbar-search-form" method="GET" action="index.php">
          <input type="hidden" name="url" value="admin/inquiries">
          <i class="fa-solid fa-magnifying-glass topbar-search-icon"></i>
          <input
            type="text"
            name="q"
            class="topbar-search-input"
            placeholder="Search customer, phone, service..."
            value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
          >
        </form>
      </div>

      <div class="topbar-right">
        <div class="topbar-notifications">
          <a href="index.php?url=admin/inquiries&status=new" class="notif-pill">
            <span>New</span>
            <span class="notif-count badge-orange"><?= $stats['new'] ?? 0 ?></span>
          </a>
          <a href="index.php?url=admin/inquiries&status=in_progress" class="notif-pill">
            <span>In Progress</span>
            <span class="notif-count badge-cyan"><?= $stats['in_progress'] ?? 0 ?></span>
          </a>
          <a href="index.php?url=admin/inquiries" class="notif-pill">
            <span>Total</span>
            <span class="notif-count badge-purple"><?= $stats['total'] ?? 0 ?></span>
          </a>
        </div>

        <div class="topbar-user">
          <div class="topbar-user-avatar">
            <?= strtoupper(substr($adminUser['name'] ?? 'A', 0, 1)) ?>
          </div>
          <div class="topbar-user-info">
            <div class="topbar-user-name"><?= htmlspecialchars($adminUser['name'] ?? 'Admin') ?></div>
            <div class="topbar-user-role"><?= htmlspecialchars(str_replace('_', ' ', ucfirst($adminUser['role'] ?? 'Admin'))) ?></div>
          </div>
          <a href="index.php?url=admin/logout" class="topbar-logout-link">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
          </a>
        </div>
      </div>
    </header>

    <main class="admin-content">
