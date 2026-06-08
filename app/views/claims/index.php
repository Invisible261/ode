<?php
$title = 'All Claims';
$activeMenu = 'claims';
require_once __DIR__ . '/../layout/header.php';

// Calculate pagination
$totalPages = ceil($total / $perPage);
$currentPage = (int)($_GET['page'] ?? 1);
?>

<div class="page-head">
    <div>
        <div class="page-title">Claims <span>Database</span></div>
        <div class="page-meta">Raw unclaimed property records from state databases</div>
    </div>
    <div class="action-row">
        <a href="/claims/import" class="btn btn-primary">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M8 1v14M1 8h14" stroke="currentColor"/></svg>
            Import CSV
        </a>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">All Claims</div>
        <span class="panel-action"><?= number_format($total) ?> total</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="leads-table">
            <thead>
                <tr>
                    <th>Owner Name</th>
                    <th>State</th>
                    <th>Property Type</th>
                    <th>Value Estimate</th>
                    <th>Entity Type</th>
                    <th>Status</th>
                    <th>Imported</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($claims)): ?>
                    <tr><td colspan="7" style="text-align: center; padding: 40px;">No claims found. <a href="/claims/import" style="color: var(--gold);">Import your first CSV</a></td></tr>
                <?php else: ?>
                    <?php foreach ($claims as $claim): ?>
                    <tr onclick="window.location.href='/claims/<?= $claim['id'] ?>'" style="cursor: pointer;">
                        <td><div class="lead-name"><?= htmlspecialchars($claim['owner_name'] ?? 'Unknown') ?></div></td>
                        <td><span class="lead-state-badge"><?= htmlspecialchars($claim['state'] ?? '') ?></span></td>
                        <td><?= htmlspecialchars($claim['property_type'] ?? '') ?></td>
                        <td style="color: var(--green); font-weight: 500;">$<?= number_format($claim['value_estimate'] ?? 0) ?></td>
                        <td><span class="lead-state-badge"><?= $claim['entity_type'] ?? 'individual' ?></span></td>
                        <td><?= ucfirst($claim['status'] ?? 'new') ?></td>
                        <td class="page-meta"><?= date('M j, Y', strtotime($claim['imported_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div style="padding: 16px; border-top: 1px solid var(--border); display: flex; justify-content: center; gap: 8px;">
        <?php if ($currentPage > 1): ?>
            <a href="?page=<?= $currentPage - 1 ?>" class="btn btn-ghost" style="padding: 4px 12px;">Previous</a>
        <?php endif; ?>
        <span class="page-meta" style="padding: 4px 12px;">Page <?= $currentPage ?> of <?= $totalPages ?></span>
        <?php if ($currentPage < $totalPages): ?>
            <a href="?page=<?= $currentPage + 1 ?>" class="btn btn-ghost" style="padding: 4px 12px;">Next</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>