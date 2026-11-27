<?php
require_once dirname(__DIR__) . '/layouts/admin_header.php';
?>

<!-- Row 1: 4 Split Stat Cards -->
<div class="stats-split-grid">
  <div class="stat-split-card card-theme-indigo">
    <div class="stat-split-left">
      <span class="stat-split-tag">All Enquiries</span>
      <div class="stat-split-title">Total Requests</div>
    </div>
    <div class="stat-split-right"><?= $stats['total'] ?></div>
  </div>

  <div class="stat-split-card card-theme-orange">
    <div class="stat-split-left">
      <span class="stat-split-tag">Action Required</span>
      <div class="stat-split-title">New Leads</div>
    </div>
    <div class="stat-split-right"><?= $stats['new'] ?></div>
  </div>

  <div class="stat-split-card card-theme-cyan">
    <div class="stat-split-left">
      <span class="stat-split-tag">Active Press</span>
      <div class="stat-split-title">In Progress</div>
    </div>
    <div class="stat-split-right"><?= $stats['in_progress'] ?></div>
  </div>

  <div class="stat-split-card card-theme-green">
    <div class="stat-split-left">
      <span class="stat-split-tag">Delivered</span>
      <div class="stat-split-title">Completed</div>
    </div>
    <div class="stat-split-right"><?= $stats['completed'] ?></div>
  </div>
</div>

<!-- Row 2: Service Breakdown & Recent Enquiries -->
<div class="bottom-grid">
  <div class="table-panel">
    <div class="chart-header">
      <span>Service Demand Breakdown</span>
      <span style="font-size: 0.74rem; color: #0284C7; font-weight: 700;">Live Ratio</span>
    </div>

    <table class="admin-table">
      <tbody>
        <?php if (!empty($serviceStats)): ?>
          <?php foreach ($serviceStats as $item): ?>
            <tr>
              <td style="font-weight: 600; width: 46%;">
                <?= htmlspecialchars($item['service']) ?>
                <div style="font-size: 0.72rem; color: #94A3B8; font-weight: 500;">
                  <?= $item['count'] ?> <?= $item['count'] === 1 ? 'enquiry' : 'enquiries' ?>
                </div>
              </td>
              <td>
                <div class="progress-bar-wrap">
                  <div class="progress-bar-fill" style="width: <?= max(6, $item['percentage']) ?>%; background: <?= $item['color'] ?>;"></div>
                </div>
              </td>
              <td style="text-align: right; font-weight: 700; font-size: 0.82rem; color: #64748B; width: 15%;">
                <?= $item['percentage'] ?>%
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" style="text-align: center; color: #94A3B8; padding: 30px;">
              No enquiries submitted yet.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="table-panel">
    <div class="chart-header">
      <span>Recent Customer Enquiries</span>
      <a href="index.php?url=admin/inquiries" style="color: #0284C7; text-decoration: none; font-size: 0.78rem; font-weight: 700;">
        View All (<?= $stats['total'] ?>) →
      </a>
    </div>

    <?php if (empty($recentInquiries)): ?>
      <div style="text-align: center; padding: 40px 10px; color: #94A3B8;">
        No customer enquiries recorded yet. Submissions from the Contact page will appear here live.
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>S.NO</th>
            <th>CUSTOMER / SERVICE</th>
            <th>STATUS</th>
            <th>PROGRESS</th>
            <th style="text-align: right;">ACTION</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $idx = 1;
            $progressMap = [
                'new' => '15%',
                'quoted' => '45%',
                'in_progress' => '75%',
                'completed' => '100% ✓',
            ];
            foreach ($recentInquiries as $row):
              $cleanPhone = preg_replace('/[^0-9]/', '', $row['phone'] ?? '');
              if (strlen($cleanPhone) === 10) {
                  $cleanPhone = '91' . $cleanPhone;
              }
              $waMsg = urlencode("Hello {$row['name']}! Indu Printers has received your enquiry #{$row['id']} for {$row['service']}.");
          ?>
            <tr>
              <td style="font-weight: 700; color: #64748B;"><?= $idx++ ?></td>
              <td>
                <div style="font-weight: 600; color: #0F172A;"><?= htmlspecialchars($row['name']) ?></div>
                <div style="font-size: 0.76rem; color: #64748B;"><?= htmlspecialchars($row['service']) ?></div>
              </td>
              <td>
                <span class="status-pill status-<?= htmlspecialchars($row['status']) ?>">
                  <?= htmlspecialchars(str_replace('_', ' ', $row['status'])) ?>
                </span>
              </td>
              <td style="font-weight: 700; color: #2563EB;">
                <?= $progressMap[$row['status']] ?? '15%' ?>
              </td>
              <td style="text-align: right;">
                <?php if ($cleanPhone !== ''): ?>
                  <a href="https://wa.me/<?= $cleanPhone ?>?text=<?= $waMsg ?>" target="_blank" class="status-pill status-completed" style="text-decoration: none;">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                  </a>
                <?php else: ?>
                  <a href="index.php?url=admin/inquiries" style="color: #0284C7; font-weight: 600; font-size: 0.78rem; text-decoration: none;">
                    Review →
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php
require_once dirname(__DIR__) . '/layouts/admin_footer.php';
?>
