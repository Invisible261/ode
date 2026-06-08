<?php
$title = 'Agreements';
$activeMenu = 'agreements';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <div class="page-title">Fee <span>Agreements</span></div>
        <div class="page-meta">Signed contracts and payment tracking</div>
    </div>
</div>

<div class="kpi-grid" style="margin-bottom: 20px;">
    <div class="kpi-card">
        <div class="kpi-label">Total Revenue (Paid)</div>
        <div class="kpi-value">$<?= number_format(array_sum(array_column($agreements, 'fee_amount') ?: 0) / 1000, 1) ?>k</div>
    </div>
    <div class="kpi-card blue">
        <div class="kpi-label">Pending Payments</div>
        <div class="kpi-value"><?= count(array_filter($agreements, fn($a) => $a['payment_status'] === 'pending')) ?></div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">All Agreements</div>
    </div>
    <table class="leads-table">
        <thead>
            <tr><th>Case</th><th>Owner</th><th>Claim Value</th><th>Fee %</th><th>Fee Amount</th><th>Signed</th><th>Payment Status</th></tr>
        </thead>
        <tbody>
            <?php foreach ($agreements as $a): ?>
            <tr onclick="window.location.href='/cases/<?= $a['case_id'] ?>'" style="cursor: pointer;">
                <td>#<?= $a['case_id'] ?></td>
                <td><?= htmlspecialchars($a['owner_name'] ?? '') ?></td>
                <td>$<?= number_format($a['claim_value']) ?></td>
                <td><?= $a['fee_percentage'] ?>%</td>
                <td>$<?= number_format($a['fee_amount']) ?></td>
                <td><?= date('M j, Y', strtotime($a['signed_at'])) ?></td>
                <td><span class="lead-state-badge"><?= $a['payment_status'] ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>