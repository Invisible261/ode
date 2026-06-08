<?php
$title = 'Case Pipeline';
$activeMenu = 'cases';
require_once __DIR__ . '/../layout/header.php';

// Define the order of status columns for Kanban
$statusOrder = ['new', 'researching', 'located', 'contacted', 'interested', 'agreement_signed', 'claim_submitted', 'recovered', 'closed_lost'];
$statusLabels = [
    'new' => 'New',
    'researching' => 'Researching',
    'located' => 'Located',
    'contacted' => 'Contacted',
    'interested' => 'Interested',
    'agreement_signed' => 'Signed',
    'claim_submitted' => 'Submitted',
    'recovered' => 'Recovered',
    'closed_lost' => 'Lost'
];
?>

<div class="page-head">
    <div>
        <div class="page-title">Case <span>Pipeline</span></div>
        <div class="page-meta">Drag cards to move between stages (coming soon)</div>
    </div>
    <div class="action-row">
        <button class="btn btn-ghost" onclick="window.location.href='/claims'">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M2 4h12M2 8h12M2 12h7" stroke="currentColor"/></svg>
            Browse Claims
        </button>
    </div>
</div>

<div class="pipeline" style="overflow-x: auto; padding: 16px 0;">
    <?php foreach ($statusOrder as $status): ?>
        <?php $casesInStatus = $grouped[$status] ?? []; ?>
        <div class="pipe-col s-<?= $status ?>" data-status="<?= $status ?>">
            <div class="pipe-col-head">
                <span class="pipe-col-label"><?= $statusLabels[$status] ?></span>
                <span class="pipe-col-count"><?= count($casesInStatus) ?></span>
            </div>
            <?php foreach ($casesInStatus as $case): ?>
                <div class="pipe-card" data-case-id="<?= $case['id'] ?>" onclick="window.location.href='/cases/<?= $case['id'] ?>'">
                    <div class="pipe-card-name"><?= htmlspecialchars($case['owner_name'] ?? $case['company_name'] ?? 'Unnamed') ?></div>
                    <div class="pipe-card-state"><?= htmlspecialchars($case['state'] ?? '') ?> · <?= $case['property_type'] ?? '' ?></div>
                    <div class="pipe-card-foot">
                        <span class="pipe-card-value">$<?= number_format($case['value_estimate'] ?? 0) ?></span>
                        <span class="pipe-grade grade-<?= strtolower($case['lead_grade'] ?? 'c') ?>"><?= $case['lead_grade'] ?? 'C' ?></span>
                    </div>
                    <?php if (!empty($case['owner_email'])): ?>
                        <div class="page-meta" style="margin-top: 6px; font-size: 9px;">📧 <?= htmlspecialchars($case['owner_email']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <?php if (empty($casesInStatus)): ?>
                <div class="page-meta" style="padding: 12px; text-align: center;">—</div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<script>
    // Optional: Add drag & drop later
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>