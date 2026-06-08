<?php
$title = 'Claim #' . $claim['id'];
$activeMenu = 'claims';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <div class="page-title">Claim <span>Detail</span></div>
        <div class="page-meta">ID #<?= $claim['id'] ?> · Imported <?= date('M j, Y', strtotime($claim['imported_at'])) ?></div>
    </div>
    <div class="action-row">
        <button class="btn btn-primary" onclick="window.location.href='/cases/create?claim_id=<?= $claim['id'] ?>'">Create Case</button>
    </div>
</div>

<div class="mid-grid" style="grid-template-columns: 1fr 1fr;">
    <div class="panel">
        <div class="panel-head"><div class="panel-title">Raw Data</div></div>
        <div style="padding: 16px;">
            <table style="width: 100%;">
                <tr><td style="color: var(--text3);">Owner Name</td><td><strong><?= htmlspecialchars($claim['owner_name']) ?></strong></td></tr>
                <?php if ($claim['company_name']): ?>
                <tr><td style="color: var(--text3);">Company</td><td><?= htmlspecialchars($claim['company_name']) ?></td></tr>
                <?php endif; ?>
                <tr><td style="color: var(--text3);">State</td><td><?= $claim['state'] ?></td></tr>
                <tr><td style="color: var(--text3);">City / Zip</td><td><?= $claim['city'] ?>, <?= $claim['zip'] ?></td></tr>
                <tr><td style="color: var(--text3);">Property Type</td><td><?= $claim['property_type'] ?></td></tr>
                <tr><td style="color: var(--text3);">Estimated Value</td><td class="kpi-value" style="font-size: 20px;">$<?= number_format($claim['value_estimate'] ?? 0) ?></td></tr>
                <tr><td style="color: var(--text3);">Entity Type</td><td><span class="lead-state-badge"><?= $claim['entity_type'] ?></span></td></tr>
            </table>
        </div>
    </div>
    <div class="panel">
        <div class="panel-head"><div class="panel-title">Source Info</div></div>
        <div style="padding: 16px;">
            <p>Source State ID: <?= $claim['source_state_id'] ?? '—' ?></p>
            <p>Source URL: <?= $claim['source_url'] ? '<a href="'.htmlspecialchars($claim['source_url']).'" target="_blank">View</a>' : '—' ?></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>