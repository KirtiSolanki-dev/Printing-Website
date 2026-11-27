<?php
require_once dirname(__DIR__) . '/layouts/admin_header.php';
?>

<!-- Header & Search -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 16px;">
  <div>
    <h1 style="font-size: 1.55rem; font-weight: 800; color: #0F172A; margin-bottom: 4px;">
      Customer Enquiries Vault
    </h1>
    <p style="color: #64748B; font-size: 0.88rem;">
      Manage print quote requests, update production status, save notes, and reply on WhatsApp.
    </p>
  </div>

  <form method="GET" action="index.php" style="display: flex; gap: 8px;">
    <input type="hidden" name="url" value="admin/inquiries">
    <?php if (!empty($currentFilter)): ?>
      <input type="hidden" name="status" value="<?= htmlspecialchars($currentFilter) ?>">
    <?php endif; ?>
    <input
      type="text"
      name="q"
      value="<?= htmlspecialchars($searchQuery ?? '') ?>"
      placeholder="Search name, email, phone, service..."
      style="padding: 9px 14px; background: #FFFFFF; border: 1px solid var(--border-color); border-radius: 8px; color: #0F172A; font-size: 0.86rem; outline: none; min-width: 240px;"
    >
    <button type="submit" style="padding: 9px 16px; background: #0F172A; color: #FFFFFF; border: none; border-radius: 8px; font-weight: 600; font-size: 0.86rem; cursor: pointer;">
      Search
    </button>
    <?php if (!empty($searchQuery)): ?>
      <a href="index.php?url=admin/inquiries<?= !empty($currentFilter) ? '&status=' . urlencode($currentFilter) : '' ?>" style="padding: 9px 12px; background: #E2E8F0; color: #334155; text-decoration: none; border-radius: 8px; font-size: 0.84rem; font-weight: 600;">
        Clear
      </a>
    <?php endif; ?>
  </form>
</div>

<!-- Status Filter Tabs -->
<div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
  <?php $qSuffix = !empty($searchQuery) ? '&q=' . urlencode($searchQuery) : ''; ?>
  <a href="index.php?url=admin/inquiries<?= $qSuffix ?>"
     style="padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 0.84rem; font-weight: 600; <?= empty($currentFilter) ? 'background: #0F172A; color: #FFFFFF;' : 'background: #FFFFFF; color: #475569; border: 1px solid #E2E8F0;' ?>">
    All (<?= $stats['total'] ?>)
  </a>
  <a href="index.php?url=admin/inquiries&status=new<?= $qSuffix ?>"
     style="padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 0.84rem; font-weight: 600; <?= ($currentFilter === 'new') ? 'background: #EA580C; color: #FFFFFF;' : 'background: #FFFFFF; color: #EA580C; border: 1px solid #FED7AA;' ?>">
    New (<?= $stats['new'] ?>)
  </a>
  <a href="index.php?url=admin/inquiries&status=in_progress<?= $qSuffix ?>"
     style="padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 0.84rem; font-weight: 600; <?= ($currentFilter === 'in_progress') ? 'background: #0284C7; color: #FFFFFF;' : 'background: #FFFFFF; color: #0284C7; border: 1px solid #BAE6FD;' ?>">
    In Progress (<?= $stats['in_progress'] ?>)
  </a>
  <a href="index.php?url=admin/inquiries&status=quoted<?= $qSuffix ?>"
     style="padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 0.84rem; font-weight: 600; <?= ($currentFilter === 'quoted') ? 'background: #6D28D9; color: #FFFFFF;' : 'background: #FFFFFF; color: #6D28D9; border: 1px solid #DDD6FE;' ?>">
    Quoted (<?= $stats['quoted'] ?>)
  </a>
  <a href="index.php?url=admin/inquiries&status=completed<?= $qSuffix ?>"
     style="padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 0.84rem; font-weight: 600; <?= ($currentFilter === 'completed') ? 'background: #16A34A; color: #FFFFFF;' : 'background: #FFFFFF; color: #16A34A; border: 1px solid #BBF7D0;' ?>">
    Completed (<?= $stats['completed'] ?>)
  </a>
</div>

<!-- Enquiries Data Table -->
<div class="table-panel" style="padding: 0; overflow: hidden;">
  <?php if (empty($inquiries)): ?>
    <div style="text-align: center; padding: 60px 20px; color: #64748B;">
      <h3 style="color: #0F172A; font-size: 1.05rem; margin-bottom: 4px;">No enquiries found</h3>
      <p style="font-size: 0.86rem;">Try clearing your search or switching status filters.</p>
    </div>
  <?php else: ?>
    <div style="overflow-x: auto;">
      <table class="admin-table">
        <thead style="background: #F8FAFC;">
          <tr>
            <th style="padding-left: 20px;">#ID</th>
            <th>CUSTOMER</th>
            <th>CONTACT</th>
            <th>SERVICE</th>
            <th>STATUS</th>
            <th style="text-align: right; padding-right: 20px;">ACTIONS</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($inquiries as $item): ?>
            <?php
              $cleanPhone = preg_replace('/[^0-9]/', '', $item['phone'] ?? '');
              if (strlen($cleanPhone) === 10) {
                  $cleanPhone = '91' . $cleanPhone;
              }
              $waMessage = urlencode("Hello {$item['name']}! Indu Printers has received your enquiry #{$item['id']} for {$item['service']}.");
            ?>
            <tr id="row-<?= $item['id'] ?>">
              <td style="padding-left: 20px; font-weight: 700; color: #0284C7;">#<?= $item['id'] ?></td>
              <td>
                <div style="font-weight: 600; color: #0F172A;"><?= htmlspecialchars($item['name']) ?></div>
                <div style="font-size: 0.74rem; color: #64748B;"><?= date('M d, Y · h:i A', strtotime($item['created_at'])) ?></div>
              </td>
              <td>
                <div style="color: #334155; font-weight: 500;"><?= htmlspecialchars($item['email']) ?></div>
                <div style="color: #64748B; font-size: 0.78rem;"><?= htmlspecialchars($item['phone']) ?></div>
              </td>
              <td>
                <span style="font-weight: 600; color: #0F172A;"><?= htmlspecialchars($item['service']) ?></span>
              </td>
              <td>
                <select
                  id="status-<?= $item['id'] ?>"
                  onchange="updateStatus(<?= $item['id'] ?>, this.value)"
                  style="padding: 6px 10px; border-radius: 6px; background: #FFFFFF; color: #0F172A; border: 1.5px solid var(--border-color); font-size: 0.82rem; font-weight: 600; cursor: pointer;"
                >
                  <option value="new" <?= ($item['status'] === 'new') ? 'selected' : '' ?>>New</option>
                  <option value="in_progress" <?= ($item['status'] === 'in_progress') ? 'selected' : '' ?>>In Progress</option>
                  <option value="quoted" <?= ($item['status'] === 'quoted') ? 'selected' : '' ?>>Quoted</option>
                  <option value="completed" <?= ($item['status'] === 'completed') ? 'selected' : '' ?>>Completed</option>
                </select>
              </td>
              <td style="text-align: right; padding-right: 20px; white-space: nowrap;">
                <div style="display: inline-flex; gap: 6px; align-items: center;">
                  <button
                    onclick="toggleDetails(<?= $item['id'] ?>)"
                    style="padding: 5px 10px; border-radius: 6px; background: #F1F5F9; border: 1px solid #CBD5E1; color: #0F172A; font-size: 0.78rem; font-weight: 600; cursor: pointer;"
                  >
                    Details
                  </button>
                  <?php if ($cleanPhone !== ''): ?>
                    <a href="https://wa.me/<?= $cleanPhone ?>?text=<?= $waMessage ?>" target="_blank" class="status-pill status-completed" style="text-decoration: none;">
                      <i class="fa-brands fa-whatsapp"></i> WhatsApp
                    </a>
                  <?php endif; ?>
                  <button
                    onclick="deleteInquiry(<?= $item['id'] ?>)"
                    style="padding: 5px 10px; border-radius: 6px; background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; font-size: 0.78rem; font-weight: 600; cursor: pointer;"
                  >
                    Delete
                  </button>
                </div>
              </td>
            </tr>
            <tr id="details-<?= $item['id'] ?>" style="display: none; background: #F8FAFC;">
              <td colspan="6" style="padding: 16px 24px;">
                <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px;">
                  <div>
                    <div style="font-size: 0.76rem; font-weight: 700; text-transform: uppercase; color: #64748B; margin-bottom: 6px;">Customer Message</div>
                    <p style="font-size: 0.88rem; color: #1E293B; line-height: 1.6; background: #FFFFFF; padding: 12px 14px; border-radius: 8px; border: 1px solid #E2E8F0;">
                      <?= nl2br(htmlspecialchars($item['message'])) ?>
                    </p>
                  </div>
                  <div>
                    <div style="font-size: 0.76rem; font-weight: 700; text-transform: uppercase; color: #64748B; margin-bottom: 6px;">Internal Admin Notes</div>
                    <div style="display: flex; gap: 8px;">
                      <input
                        type="text"
                        id="notes-<?= $item['id'] ?>"
                        value="<?= htmlspecialchars($item['admin_notes'] ?? '') ?>"
                        placeholder="Add quote amount or follow-up note..."
                        style="flex: 1; padding: 9px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 0.84rem;"
                      >
                      <button
                        onclick="saveNotes(<?= $item['id'] ?>)"
                        style="padding: 9px 14px; background: #0284C7; color: #FFFFFF; border: none; border-radius: 8px; font-size: 0.82rem; font-weight: 600; cursor: pointer;"
                      >
                        Save
                      </button>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script>
  function toggleDetails(id) {
    const row = document.getElementById('details-' + id);
    if (row) {
      row.style.display = (row.style.display === 'none') ? 'table-row' : 'none';
    }
  }

  async function updateStatus(id, status) {
    try {
      const res = await fetch('index.php?url=admin/inquiries/update-status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, status })
      });
      const data = await res.json();
      if (!data.success) {
        alert(data.message || 'Failed to update status.');
      }
    } catch (e) {
      alert('Network error while updating status.');
    }
  }

  async function saveNotes(id) {
    const status = document.getElementById('status-' + id).value;
    const admin_notes = document.getElementById('notes-' + id).value;
    try {
      const res = await fetch('index.php?url=admin/inquiries/update-status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, status, admin_notes })
      });
      const data = await res.json();
      alert(data.success ? 'Notes saved!' : (data.message || 'Failed to save notes.'));
    } catch (e) {
      alert('Network error while saving notes.');
    }
  }

  async function deleteInquiry(id) {
    if (!confirm('Are you sure you want to delete enquiry #' + id + '?')) return;
    try {
      const res = await fetch('index.php?url=admin/inquiries/delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
      });
      const data = await res.json();
      if (data.success) {
        document.getElementById('row-' + id)?.remove();
        document.getElementById('details-' + id)?.remove();
      } else {
        alert(data.message || 'Failed to delete enquiry.');
      }
    } catch (e) {
      alert('Network error while deleting enquiry.');
    }
  }
</script>

<?php
require_once dirname(__DIR__) . '/layouts/admin_footer.php';
?>
