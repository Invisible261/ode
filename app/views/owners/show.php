<?php
$title = 'Owner: ' . htmlspecialchars($owner['full_name']);
$activeMenu = 'owners';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <div class="page-title">Owner <span>Profile</span></div>
        <div class="page-meta">ID #<?= $owner['id'] ?> · Located <?= date('M j, Y', strtotime($owner['located_at'] ?? $owner['created_at'])) ?></div>
    </div>
    <div class="action-row">
        <button class="btn btn-ghost" onclick="window.location.href='/owners'">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8l4-4" stroke="currentColor"/></svg>
            Back
        </button>
        <button class="btn btn-primary" onclick="toggleEditMode()">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M2 14l2-1 8-8 2 2-8 8-4 1z" stroke="currentColor"/></svg>
            Edit
        </button>
    </div>
</div>

<div class="mid-grid" style="grid-template-columns: 1fr 1fr;">
    <!-- Basic Info -->
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Contact Information</div>
        </div>
        <div style="padding: 16px;">
            <div id="viewMode">
                <table style="width: 100%; font-size: 12px;">
                    <tr><td style="color: var(--text3); padding: 6px 0;">Full Name</td><td><strong><?= htmlspecialchars($owner['full_name']) ?></strong></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">Type</td><td><span class="lead-state-badge"><?= $owner['type'] ?></span></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">Email</td><td><?= $owner['email'] ? htmlspecialchars($owner['email']) : '<span class="page-meta">—</span>' ?></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">Phone</td><td><?= $owner['phone'] ? htmlspecialchars($owner['phone']) : '<span class="page-meta">—</span>' ?></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">LinkedIn</td><td><?= $owner['linkedin_url'] ? '<a href="'.htmlspecialchars($owner['linkedin_url']).'" target="_blank" style="color: var(--gold);">View Profile</a>' : '<span class="page-meta">—</span>' ?></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">Website</td><td><?= $owner['website'] ? '<a href="'.htmlspecialchars($owner['website']).'" target="_blank" style="color: var(--gold);">'.htmlspecialchars($owner['website']).'</a>' : '<span class="page-meta">—</span>' ?></td></tr>
                </table>
            </div>
            <div id="editMode" style="display: none;">
                <form method="POST" action="/owners/<?= $owner['id'] ?>">
                    <div style="margin-bottom: 12px;">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($owner['email'] ?? '') ?>" style="width: 100%;">
                    </div>
                    <div style="margin-bottom: 12px;">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($owner['phone'] ?? '') ?>" style="width: 100%;">
                    </div>
                    <div style="margin-bottom: 12px;">
                        <label>Address</label>
                        <textarea name="address" rows="2" style="width: 100%;"><?= htmlspecialchars($owner['current_address'] ?? '') ?></textarea>
                    </div>
                    <div style="margin-bottom: 12px;">
                        <label>City</label>
                        <input type="text" name="city" value="<?= htmlspecialchars($owner['city'] ?? '') ?>" style="width: 100%;">
                    </div>
                    <div style="margin-bottom: 12px;">
                        <label>State</label>
                        <input type="text" name="state" value="<?= htmlspecialchars($owner['state'] ?? '') ?>" style="width: 100%;">
                    </div>
                    <div style="margin-bottom: 12px;">
                        <label>Match Confidence (0-100)</label>
                        <input type="number" name="confidence" min="0" max="100" value="<?= $owner['match_confidence'] ?>" style="width: 100%;">
                    </div>
                    <div style="display: flex; gap: 8px; justify-content: flex-end;">
                        <button type="button" class="btn btn-ghost" onclick="toggleEditMode()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Company Info (if applicable) -->
    <?php if ($owner['type'] === 'company' && isset($owner['company_name'])): ?>
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Company Details</div>
        </div>
        <div style="padding: 16px;">
            <table style="width: 100%; font-size: 12px;">
                <tr><td style="color: var(--text3); padding: 6px 0;">Legal Name</td><td><strong><?= htmlspecialchars($owner['company_name']) ?></strong></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">Registration #</td><td><?= htmlspecialchars($owner['registration_number'] ?? '—') ?></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">Entity Status</td><td><?= htmlspecialchars($owner['entity_status'] ?? '—') ?></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">Contact Person</td><td><?= htmlspecialchars($owner['contact_name'] ?? '—') ?></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">Contact Title</td><td><?= htmlspecialchars($owner['contact_title'] ?? '—') ?></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">Contact Email</td><td><?= $owner['contact_email'] ? htmlspecialchars($owner['contact_email']) : '—' ?></td></tr>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Linked Cases -->
<div class="panel" style="margin-top: 16px;">
    <div class="panel-head">
        <div class="panel-title">Linked Cases</div>
        <span class="panel-action"><?= count($cases) ?> total</span>
    </div>
    <table class="leads-table">
        <thead>
            <tr><th>Case ID</th><th>Claim Value</th><th>Status</th><th>Grade</th><th>Created</th></tr>
        </thead>
        <tbody>
            <?php if (empty($cases)): ?>
                <tr><td colspan="5" style="text-align: center;">No cases linked to this owner.</td></tr>
            <?php else: ?>
                <?php foreach ($cases as $case): ?>
                <tr onclick="window.location.href='/cases/<?= $case['id'] ?>'" style="cursor: pointer;">
                    <td>#<?= $case['id'] ?></td>
                    <td>$<?= number_format($case['value_estimate'] ?? 0) ?></td>
                    <td><span class="lead-state-badge"><?= $case['status'] ?></span></td>
                    <td><span class="pipe-grade grade-<?= strtolower($case['lead_grade'] ?? 'c') ?>"><?= $case['lead_grade'] ?? 'C' ?></span></td>
                    <td class="page-meta"><?= date('M j, Y', strtotime($case['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    function toggleEditMode() {
        const view = document.getElementById('viewMode');
        const edit = document.getElementById('editMode');
        if (view.style.display === 'none') {
            view.style.display = 'block';
            edit.style.display = 'none';
        } else {
            view.style.display = 'none';
            edit.style.display = 'block';
        }
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>