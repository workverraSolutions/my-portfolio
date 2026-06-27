<?php
/* =========================================
   WORKVERRA — ADMIN DASHBOARD
   admin/dashboard.php
   ========================================= */
require_once 'auth_check.php';
require_once '../db.php';

$db = getDB();

// Handle delete
if (isset($_POST['delete_id']) && is_numeric($_POST['delete_id'])) {
    $del_id = (int)$_POST['delete_id'];
    $stmt = $db->prepare("DELETE FROM contact_requests WHERE id = ?");
    $stmt->bind_param('i', $del_id);
    $stmt->execute();
    $stmt->close();
    $deleteMsg = "Entry #$del_id deleted.";
}

// Handle mark read
if (isset($_POST['read_id']) && is_numeric($_POST['read_id'])) {
    $read_id = (int)$_POST['read_id'];
    $stmt = $db->prepare("UPDATE contact_requests SET is_read = 1 WHERE id = ?");
    $stmt->bind_param('i', $read_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch stats
$totalResult   = $db->query("SELECT COUNT(*) AS cnt FROM contact_requests")->fetch_assoc();
$unreadResult  = $db->query("SELECT COUNT(*) AS cnt FROM contact_requests WHERE is_read = 0")->fetch_assoc();
$todayResult   = $db->query("SELECT COUNT(*) AS cnt FROM contact_requests WHERE DATE(created_at) = CURDATE()")->fetch_assoc();
$totalContacts = $totalResult['cnt'];
$unreadCount   = $unreadResult['cnt'];
$todayCount    = $todayResult['cnt'];

// Fetch submissions with optional search
$search = trim($_GET['search'] ?? '');
$filter = $_GET['filter'] ?? 'all';

$sql = "SELECT * FROM contact_requests";
$conditions = [];
if ($search !== '') {
    $s = $db->real_escape_string($search);
    $conditions[] = "(name LIKE '%$s%' OR email LIKE '%$s%' OR project_type LIKE '%$s%')";
}
if ($filter === 'unread') $conditions[] = "is_read = 0";
if ($filter === 'read')   $conditions[] = "is_read = 1";
if (!empty($conditions))  $sql .= " WHERE " . implode(' AND ', $conditions);
$sql .= " ORDER BY created_at DESC";

$submissions = $db->query($sql);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard — WorkVerra Solutions</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../style.css" />
  <style>
    body { cursor: default; min-height: 100vh; }
    #cursor, #cursor-trail { display: none; }
    #loader { display: none; }
    .admin-layout { display: flex; min-height: 100vh; padding-top: 0; }

    /* Sidebar */
    .admin-sidebar {
      width: 260px; flex-shrink: 0;
      background: var(--bg-secondary);
      border-right: 1px solid var(--border-glow);
      padding: 32px 0;
      position: fixed; top: 0; left: 0; bottom: 0;
      overflow-y: auto; z-index: 100;
      transition: transform 0.3s;
    }
    .sidebar-logo { padding: 0 28px 32px; border-bottom: 1px solid var(--border-glow); margin-bottom: 24px; }
    .sidebar-logo .brand-work { font-size: 1.1rem; }
    .sidebar-logo .brand-verra { font-size: 1.1rem; }
    .sidebar-logo .brand-sol { font-size: 0.5rem; letter-spacing: 4px; color: var(--text-muted); }
    .sidebar-nav { list-style: none; padding: 0 12px; }
    .sidebar-nav li { margin-bottom: 4px; }
    .sidebar-nav a {
      display: flex; align-items: center; gap: 12px;
      padding: 12px 16px; border-radius: 8px;
      color: var(--text-muted); text-decoration: none;
      font-family: var(--font-display); font-size: 0.72rem;
      letter-spacing: 1px; transition: all 0.2s;
    }
    .sidebar-nav a:hover, .sidebar-nav a.active {
      background: rgba(0,198,255,0.08);
      color: var(--neon-blue);
      border-left: 2px solid var(--neon-blue);
    }
    .sidebar-nav a i { width: 18px; text-align: center; font-size: 1rem; }
    .sidebar-nav .badge-count {
      margin-left: auto; background: var(--neon-orange);
      color: #000; font-size: 0.65rem; padding: 2px 8px;
      border-radius: 10px; font-weight: 700;
    }
    .admin-logout-btn {
      margin: 24px 24px 0;
      display: block;
    }

    /* Main content */
    .admin-main {
      margin-left: 260px; flex: 1; padding: 0;
      background: var(--bg-primary); min-height: 100vh;
    }
    .admin-topbar {
      background: var(--bg-secondary);
      border-bottom: 1px solid var(--border-glow);
      padding: 18px 32px;
      display: flex; align-items: center; justify-content: space-between;
      position: sticky; top: 0; z-index: 99;
    }
    .admin-topbar h1 { font-family: var(--font-display); font-size: 1.2rem; font-weight: 700; margin: 0; }
    .admin-user { display: flex; align-items: center; gap: 12px; color: var(--text-muted); font-size: 0.85rem; }
    .admin-avatar {
      width: 36px; height: 36px; border-radius: 50%;
      background: linear-gradient(135deg, var(--neon-blue), var(--neon-orange));
      display: flex; align-items: center; justify-content: center;
      font-family: var(--font-display); font-weight: 700; color: #fff; font-size: 0.9rem;
    }

    /* Content */
    .admin-content { padding: 32px; }

    /* Stat cards */
    .dash-stat {
      padding: 24px; border-radius: 12px;
      background: var(--bg-card);
      border: 1px solid var(--border-glow);
      display: flex; align-items: center; gap: 16px;
    }
    .dash-stat-icon {
      width: 52px; height: 52px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem;
    }
    .dash-stat-val { font-family: var(--font-display); font-size: 1.8rem; font-weight: 900; }
    .dash-stat-label { font-size: 0.8rem; color: var(--text-muted); }

    /* Table */
    .admin-table-card {
      background: var(--bg-card);
      border: 1px solid var(--border-glow);
      border-radius: 12px; overflow: hidden;
    }
    .admin-table-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border-glow);
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 12px;
    }
    .admin-table-header h4 { font-family: var(--font-display); font-size: 0.9rem; letter-spacing: 1px; margin: 0; }
    .search-input {
      background: rgba(255,255,255,0.05); border: 1px solid var(--border-glow);
      color: var(--text-primary); border-radius: 6px;
      padding: 8px 14px; font-size: 0.85rem; outline: none;
      width: 220px;
    }
    .search-input:focus { border-color: var(--neon-blue); }
    table { width: 100%; border-collapse: collapse; }
    thead th {
      padding: 12px 16px;
      font-family: var(--font-display); font-size: 0.68rem; letter-spacing: 2px;
      color: var(--text-muted); text-transform: uppercase;
      background: rgba(0,0,0,0.2);
      border-bottom: 1px solid var(--border-glow);
      white-space: nowrap;
    }
    tbody td { padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 0.88rem; vertical-align: middle; }
    tbody tr:hover { background: rgba(0,198,255,0.03); }
    tbody tr.unread-row { border-left: 2px solid var(--neon-orange); }
    .msg-preview { max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: var(--text-muted); }
    .badge-type {
      font-size: 0.68rem; padding: 3px 10px;
      border-radius: 20px; font-weight: 600;
      background: rgba(0,198,255,0.1); color: var(--neon-blue);
      border: 1px solid rgba(0,198,255,0.2);
      white-space: nowrap;
    }
    .badge-unread { background: rgba(247,151,30,0.1); color: var(--neon-orange); border-color: rgba(247,151,30,0.2); }
    .badge-read { background: rgba(100,200,100,0.1); color: #6de06d; border-color: rgba(100,200,100,0.2); }
    .action-btns { display: flex; gap: 6px; }
    .btn-action {
      width: 32px; height: 32px; border-radius: 6px;
      background: none; border: 1px solid var(--border-glow);
      color: var(--text-muted); cursor: pointer; font-size: 0.8rem;
      display: flex; align-items: center; justify-content: center;
      transition: all 0.2s;
    }
    .btn-action:hover { color: var(--neon-blue); border-color: var(--neon-blue); }
    .btn-action.delete:hover { color: #ff4444; border-color: #ff4444; background: rgba(255,68,68,0.1); }
    .no-data { text-align: center; padding: 60px; color: var(--text-muted); }
    .no-data i { font-size: 2.5rem; margin-bottom: 12px; display: block; opacity: 0.4; }
    .delete-confirm {
      display: none; position: fixed; inset: 0;
      background: rgba(0,0,0,0.7); backdrop-filter: blur(4px);
      z-index: 9999; align-items: center; justify-content: center;
    }
    .delete-confirm.show { display: flex; }
    .confirm-box {
      background: var(--bg-secondary); border: 1px solid rgba(255,68,68,0.3);
      border-radius: 12px; padding: 36px; text-align: center; max-width: 360px;
    }
    .confirm-box i { font-size: 2.5rem; color: #ff4444; margin-bottom: 12px; display: block; }
    .confirm-box h4 { font-family: var(--font-display); margin-bottom: 8px; }
    .confirm-box p { color: var(--text-muted); margin-bottom: 24px; font-size: 0.9rem; }
    .filter-tabs { display: flex; gap: 8px; }
    .filter-tab {
      padding: 6px 14px; border-radius: 20px; font-size: 0.75rem;
      font-family: var(--font-display); letter-spacing: 1px;
      border: 1px solid var(--border-glow); color: var(--text-muted);
      text-decoration: none; transition: all 0.2s;
    }
    .filter-tab:hover, .filter-tab.active {
      background: rgba(0,198,255,0.1); color: var(--neon-blue);
      border-color: var(--neon-blue);
    }
    .alert-success-admin {
      background: rgba(50,200,100,0.1); border: 1px solid rgba(50,200,100,0.3);
      color: #6de06d; border-radius: 8px; padding: 12px 20px; margin-bottom: 20px;
    }
    @media(max-width:768px) {
      .admin-sidebar { transform: translateX(-100%); }
      .admin-sidebar.open { transform: translateX(0); }
      .admin-main { margin-left: 0; }
    }
  </style>
</head>
<body>
<div class="admin-layout">

  <!-- SIDEBAR -->
  <aside class="admin-sidebar">
    <div class="sidebar-logo">
      <a href="../index.php" style="text-decoration:none">
        <span class="brand-work">WORK</span><span class="brand-verra">VERRA</span>
        <span class="brand-sol d-block">SOLUTIONS</span>
      </a>
    </div>
    <ul class="sidebar-nav">
      <li>
        <a href="dashboard.php" class="active">
          <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
      </li>
      <li>
        <a href="dashboard.php?filter=unread">
          <i class="fas fa-envelope"></i> Unread Messages
          <?php if ($unreadCount > 0): ?><span class="badge-count"><?= $unreadCount ?></span><?php endif; ?>
        </a>
      </li>
      <li>
        <a href="dashboard.php">
          <i class="fas fa-list"></i> All Submissions
        </a>
      </li>
      <li>
        <a href="../index.php" target="_blank">
          <i class="fas fa-external-link-alt"></i> View Website
        </a>
      </li>
    </ul>
    <div class="admin-logout-btn">
      <form method="POST" action="logout.php">
        <button type="submit" class="btn-outline-glow w-100" style="justify-content:center;font-size:0.75rem;">
          <i class="fas fa-sign-out-alt me-2"></i>Logout
        </button>
      </form>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="admin-main">
    <div class="admin-topbar">
      <h1><i class="fas fa-tachometer-alt me-2" style="color:var(--neon-blue)"></i>Dashboard</h1>
      <div class="admin-user">
        <span>Welcome, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong></span>
        <div class="admin-avatar"><?= strtoupper($_SESSION['admin_name'][0]) ?></div>
      </div>
    </div>

    <div class="admin-content">

      <?php if (isset($deleteMsg)): ?>
        <div class="alert-success-admin"><i class="fas fa-check me-2"></i><?= htmlspecialchars($deleteMsg) ?></div>
      <?php endif; ?>

      <!-- Stats Row -->
      <div class="row g-3 mb-4">
        <div class="col-sm-4">
          <div class="dash-stat">
            <div class="dash-stat-icon" style="background:rgba(0,198,255,0.1)"><i class="fas fa-envelope" style="color:var(--neon-blue)"></i></div>
            <div>
              <div class="dash-stat-val" style="color:var(--neon-blue)"><?= $totalContacts ?></div>
              <div class="dash-stat-label">Total Submissions</div>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="dash-stat">
            <div class="dash-stat-icon" style="background:rgba(247,151,30,0.1)"><i class="fas fa-bell" style="color:var(--neon-orange)"></i></div>
            <div>
              <div class="dash-stat-val" style="color:var(--neon-orange)"><?= $unreadCount ?></div>
              <div class="dash-stat-label">Unread Messages</div>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="dash-stat">
            <div class="dash-stat-icon" style="background:rgba(168,85,247,0.1)"><i class="fas fa-calendar-day" style="color:var(--neon-purple)"></i></div>
            <div>
              <div class="dash-stat-val" style="color:var(--neon-purple)"><?= $todayCount ?></div>
              <div class="dash-stat-label">Today's Inquiries</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="admin-table-card">
        <div class="admin-table-header">
          <div>
            <h4><i class="fas fa-inbox me-2"></i>Contact Submissions</h4>
            <div class="filter-tabs mt-2">
              <a href="dashboard.php" class="filter-tab <?= $filter === 'all' ? 'active' : '' ?>">All</a>
              <a href="dashboard.php?filter=unread" class="filter-tab <?= $filter === 'unread' ? 'active' : '' ?>">Unread</a>
              <a href="dashboard.php?filter=read" class="filter-tab <?= $filter === 'read' ? 'active' : '' ?>">Read</a>
            </div>
          </div>
          <form method="GET" action="">
            <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>" />
            <input type="text" name="search" class="search-input"
              placeholder="Search name, email..."
              value="<?= htmlspecialchars($search) ?>"
              onchange="this.form.submit()" />
          </form>
        </div>

        <?php if ($submissions && $submissions->num_rows > 0): ?>
        <div style="overflow-x:auto">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Project Type</th>
                <th>Message</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $submissions->fetch_assoc()): ?>
              <tr class="<?= !$row['is_read'] ? 'unread-row' : '' ?>" id="row-<?= $row['id'] ?>">
                <td style="color:var(--text-muted)">#<?= $row['id'] ?></td>
                <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                <td><a href="mailto:<?= htmlspecialchars($row['email']) ?>" style="color:var(--neon-blue)"><?= htmlspecialchars($row['email']) ?></a></td>
                <td><?= htmlspecialchars($row['phone'] ?: '—') ?></td>
                <td><?php if ($row['project_type']): ?><span class="badge-type"><?= htmlspecialchars($row['project_type']) ?></span><?php else: ?>—<?php endif; ?></td>
                <td><div class="msg-preview" title="<?= htmlspecialchars($row['message']) ?>"><?= htmlspecialchars($row['message']) ?></div></td>
                <td>
                  <span class="badge-type <?= $row['is_read'] ? 'badge-read' : 'badge-unread' ?>">
                    <?= $row['is_read'] ? 'Read' : 'New' ?>
                  </span>
                </td>
                <td style="color:var(--text-muted);white-space:nowrap"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                <td>
                  <div class="action-btns">
                    <button class="btn-action" title="View" onclick="viewMsg(<?= $row['id'] ?>, '<?= addslashes(htmlspecialchars($row['name'])) ?>', '<?= addslashes(htmlspecialchars($row['email'])) ?>', '<?= addslashes(htmlspecialchars($row['phone'])) ?>', '<?= addslashes(htmlspecialchars($row['project_type'])) ?>', '<?= addslashes(htmlspecialchars($row['message'])) ?>', '<?= $row['created_at'] ?>')">
                      <i class="fas fa-eye"></i>
                    </button>
                    <?php if (!$row['is_read']): ?>
                    <form method="POST" style="display:inline">
                      <input type="hidden" name="read_id" value="<?= $row['id'] ?>" />
                      <button type="submit" class="btn-action" title="Mark as Read">
                        <i class="fas fa-check"></i>
                      </button>
                    </form>
                    <?php endif; ?>
                    <button class="btn-action delete" title="Delete" onclick="confirmDelete(<?= $row['id'] ?>)">
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
        <?php else: ?>
        <div class="no-data">
          <i class="fas fa-inbox"></i>
          <p>No submissions found<?= $search ? " for \"$search\"" : '' ?>.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="delete-confirm" id="deleteConfirm">
  <div class="confirm-box">
    <i class="fas fa-exclamation-triangle"></i>
    <h4>Delete Entry?</h4>
    <p>This action cannot be undone.</p>
    <div style="display:flex;gap:12px;justify-content:center">
      <button class="btn-outline-glow" onclick="closeDeleteConfirm()">Cancel</button>
      <form method="POST" id="deleteForm">
        <input type="hidden" name="delete_id" id="deleteId" />
        <button type="submit" style="background:rgba(255,68,68,0.9);color:#fff;border:none;padding:12px 24px;border-radius:4px;font-family:var(--font-display);font-size:0.75rem;letter-spacing:1px;cursor:pointer">
          <i class="fas fa-trash me-2"></i>Delete
        </button>
      </form>
    </div>
  </div>
</div>

<!-- VIEW MESSAGE MODAL -->
<div class="delete-confirm" id="viewModal">
  <div class="confirm-box" style="max-width:520px;text-align:left">
    <button onclick="document.getElementById('viewModal').classList.remove('show')" style="float:right;background:none;border:1px solid var(--border-glow);color:var(--text-muted);width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;margin-bottom:16px;margin-left:auto"><i class="fas fa-times"></i></button>
    <h4 style="font-family:var(--font-display);margin-bottom:20px">Message <span style="color:var(--neon-blue)">Details</span></h4>
    <div id="msgDetails"></div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function confirmDelete(id) {
  document.getElementById('deleteId').value = id;
  document.getElementById('deleteConfirm').classList.add('show');
}
function closeDeleteConfirm() {
  document.getElementById('deleteConfirm').classList.remove('show');
}
function viewMsg(id, name, email, phone, type, message, date) {
  const d = new Date(date).toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit' });
  document.getElementById('msgDetails').innerHTML = `
    <div style="margin-bottom:12px"><span style="color:var(--text-muted);font-size:0.75rem;letter-spacing:2px;font-family:var(--font-display)">FROM</span><br><strong>${name}</strong> &lt;<a href="mailto:${email}" style="color:var(--neon-blue)">${email}</a>&gt;</div>
    ${phone ? `<div style="margin-bottom:12px"><span style="color:var(--text-muted);font-size:0.75rem;letter-spacing:2px;font-family:var(--font-display)">PHONE</span><br>${phone}</div>` : ''}
    ${type ? `<div style="margin-bottom:12px"><span style="color:var(--text-muted);font-size:0.75rem;letter-spacing:2px;font-family:var(--font-display)">PROJECT</span><br><span style="color:var(--neon-orange)">${type}</span></div>` : ''}
    <div style="margin-bottom:12px"><span style="color:var(--text-muted);font-size:0.75rem;letter-spacing:2px;font-family:var(--font-display)">MESSAGE</span><br><p style="line-height:1.7;color:var(--text-primary)">${message}</p></div>
    <div><span style="color:var(--text-muted);font-size:0.75rem">${d}</span></div>
  `;
  document.getElementById('viewModal').classList.add('show');
}
</script>
</body>
</html>
<?php
$db->close();
?>
