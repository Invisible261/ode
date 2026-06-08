<?php
$title = 'Case #' . $case['id'];
$activeMenu = 'cases';
require_once __DIR__ . '/../layout/header.php';

function statusClass($status) {
    return match($status) {
        'new' => 's-new', 'researching' => 's-research', 'located' => 's-located',
        'contacted' => 's-contacted', 'interested' => 's-interested',
        'agreement_signed' => 's-signed', default => ''
    };
}
?>

<div class="page-head">
    <div>
        <div class="page-title">Case #<?= $case['id'] ?> · <span><?= htmlspecialchars($claim['owner_name'] ?? 'Unknown') ?></span></div>
        <div class="page-meta">Grade <?= $case['lead_grade'] ?> · Score <?= $case['opportunity_score'] ?>/100</div>
    </div>
    <div class="action-row">
        <button class="btn btn-ghost" onclick="window.history.back()">Back</button>
        <button class="btn btn-primary" id="generateSummaryBtn" data-case-id="<?= $case['id'] ?>">AI Research Summary</button>
    </div>
</div>

<div class="mid-grid" style="grid-template-columns: 1fr 1fr;">
    <div class="panel">
        <div class="panel-head"><div class="panel-title">Claim Details</div></div>
        <div style="padding: 16px;">
            <table style="width: 100%; font-size: 12px;">
                <tr><td style="color: var(--text3); padding: 6px 0;">Owner Name</td><td><strong><?= htmlspecialchars($claim['owner_name'] ?? '') ?></strong></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">State</td><td><?= $claim['state'] ?? '' ?></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">Property Type</td><td><?= $claim['property_type'] ?? '' ?></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">Estimated Value</td><td>$<?= number_format($claim['value_estimate'] ?? 0) ?></td></tr>
                <tr><td style="color: var(--text3); padding: 6px 0;">Imported</td><td><?= $claim['imported_at'] ?? '' ?></td></tr>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><div class="panel-title">Located Owner</div><span class="panel-action" onclick="window.location.href='/owners/<?= $owner['id'] ?? '#' ?>'">Edit</span></div>
        <div style="padding: 16px;">
            <?php if ($owner): ?>
                <table style="width: 100%; font-size: 12px;">
                    <tr><td style="color: var(--text3); padding: 6px 0;">Name</td><td><strong><?= htmlspecialchars($owner['full_name']) ?></strong></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">Type</td><td><?= $owner['type'] ?></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">Email</td><td><?= $owner['email'] ?? '—' ?></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">Phone</td><td><?= $owner['phone'] ?? '—' ?></td></tr>
                    <tr><td style="color: var(--text3); padding: 6px 0;">Match Confidence</td><td><?= $owner['match_confidence'] ?>%</td></tr>
                </table>
            <?php else: ?>
                <p style="color: var(--text2);">No owner located yet. <a href="#" onclick="locateOwner()">Start discovery</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="panel" id="aiSummaryPanel" style="display: <?= $case['ai_summary'] ? 'block' : 'none' ?>;">
    <div class="panel-head"><div class="panel-title">AI Research Summary</div></div>
    <div style="padding: 16px; background: var(--surface2); border-radius: 8px; margin: 0 16px 16px 16px;">
        <div id="aiSummaryContent"><?= nl2br(htmlspecialchars($case['ai_summary'] ?? '')) ?></div>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><div class="panel-title">Case Workflow</div></div>
    <div style="padding: 16px;">
        <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <span>Current status:</span>
            <span class="lead-state-badge" style="background: var(--gold-dim); color: var(--gold);"><?= ucfirst($case['status']) ?></span>
            <form method="POST" action="/cases/<?= $case['id'] ?>/status" style="display: inline-flex; gap: 8px;">
                <select name="status" required style="background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 6px 10px;">
                    <option value="">Move to...</option>
                    <option value="researching">Researching</option>
                    <option value="located">Located</option>
                    <option value="contacted">Contacted</option>
                    <option value="interested">Interested</option>
                    <option value="agreement_signed">Agreement Signed</option>
                    <option value="claim_submitted">Claim Submitted</option>
                    <option value="recovered">Recovered</option>
                    <option value="closed_lost">Closed Lost</option>
                </select>
                <input type="text" name="notes" placeholder="Notes (optional)" style="background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 6px 10px; width: 200px;">
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>

<div class="bot-grid" style="margin-top: 16px;">
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Outreach</div>
            <span class="panel-action" onclick="window.location.href='/outreach/compose?case_id=<?= $case['id'] ?>'">+ Compose Message</span>
        </div>
        <div id="outreachList">
            <?php foreach ($outreach as $msg): ?>
            <div class="followup-item">
                <div class="followup-dot <?= $msg['status'] === 'sent' ? 'dot-today' : 'dot-pending' ?>"></div>
                <div class="followup-body">
                    <div class="followup-name"><?= ucfirst($msg['channel']) ?> · <?= htmlspecialchars($msg['subject'] ?: '(no subject)') ?></div>
                    <div class="followup-desc"><?= htmlspecialchars(substr($msg['message_body'], 0, 100)) ?>...</div>
                </div>
                <div class="followup-meta">
                    <div class="followup-time"><?= $msg['sent_at'] ?? $msg['created_at'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><div class="panel-title">History Log</div></div>
        <div style="padding: 8px 0;">
            <?php foreach ($history as $h): ?>
            <div style="padding: 8px 16px; border-bottom: 1px solid var(--border); font-size: 11px;">
                <span style="color: var(--gold);"><?= $h['new_status'] ?></span> (was <?= $h['old_status'] ?: 'none' ?>) · by <?= $h['changed_by'] ?> · <?= $h['changed_at'] ?>
                <?php if ($h['notes']): ?><br><span style="color: var(--text3);"><?= htmlspecialchars($h['notes']) ?></span><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    document.getElementById('generateSummaryBtn').onclick = async () => {
        alert('AI summary generation would call the API (similar to compose).');
    };
    function locateOwner() {
        alert('Owner discovery would start. Implement via API.');
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>