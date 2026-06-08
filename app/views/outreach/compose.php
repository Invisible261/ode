<?php
$title = 'Compose Message';
$activeMenu = 'outreach';
require_once __DIR__ . '/../layout/header.php';

// Expect $case, $claim, $owner to be passed from controller
if (!isset($case) || !isset($claim)) {
    echo '<div class="page-head"><div class="page-title">Error</div></div><div class="panel">Case not found.</div>';
    require_once __DIR__ . '/../layout/footer.php';
    exit;
}

$owner = $owner ?? null;
?>

<div class="page-head">
    <div>
        <div class="page-title">Compose <span>Outreach</span></div>
        <div class="page-meta">Case #<?= $case['id'] ?> · <?= htmlspecialchars($claim['owner_name'] ?? 'Unknown') ?></div>
    </div>
    <div class="action-row">
        <button class="btn btn-ghost" onclick="window.location.href='/cases/<?= $case['id'] ?>'">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8l4-4" stroke="currentColor"/></svg>
            Back to Case
        </button>
    </div>
</div>

<div class="mid-grid" style="grid-template-columns: 1fr 1fr;">
    <!-- Contact Info Panel -->
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">Recipient Information</div>
        </div>
        <div style="padding: 16px;">
            <table style="width: 100%; font-size: 12px;">
                <tr><td style="color: var(--text3); padding: 4px 0;">Name</td><td><strong><?= htmlspecialchars($claim['owner_name'] ?? '') ?></strong></td></tr>
                <?php if ($claim['company_name']): ?>
                <tr><td style="color: var(--text3);">Company</td><td><?= htmlspecialchars($claim['company_name']) ?></td></tr>
                <?php endif; ?>
                <tr><td style="color: var(--text3);">Claim Value</td><td>$<?= number_format($claim['value_estimate'] ?? 0) ?></td></tr>
                <tr><td style="color: var(--text3);">State</td><td><?= htmlspecialchars($claim['state'] ?? '') ?></td></tr>
                <?php if ($owner): ?>
                <tr><td style="color: var(--text3);">Located Email</td><td><?= htmlspecialchars($owner['email'] ?? '—') ?></td></tr>
                <tr><td style="color: var(--text3);">Located Phone</td><td><?= htmlspecialchars($owner['phone'] ?? '—') ?></td></tr>
                <tr><td style="color: var(--text3);">Confidence</td><td><?= $owner['match_confidence'] ?>%</td></tr>
                <?php else: ?>
                <tr><td colspan="2" class="page-meta">No owner located yet. Use discovery tools first.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <!-- Compose Form -->
    <div class="panel">
        <div class="panel-head">
            <div class="panel-title">AI Message Generator</div>
        </div>
        <div style="padding: 16px;">
            <form id="composeForm" method="POST" action="/outreach/send">
                <input type="hidden" name="case_id" value="<?= $case['id'] ?>">
                
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 11px; text-transform: uppercase; margin-bottom: 6px;">Channel</label>
                    <select name="channel" id="channel" style="width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 8px;">
                        <option value="email">Email</option>
                        <option value="linkedin">LinkedIn</option>
                        <option value="sms">SMS</option>
                        <option value="letter">Letter</option>
                    </select>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 11px; text-transform: uppercase; margin-bottom: 6px;">Subject (for email)</label>
                    <input type="text" name="subject" id="subject" placeholder="e.g., Unclaimed property found in your name" style="width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 8px;">
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 11px; text-transform: uppercase; margin-bottom: 6px;">Message Body</label>
                    <textarea name="body" id="body" rows="8" placeholder="Write your message here or click 'Generate with AI'..." style="width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 8px; font-family: inherit;" required></textarea>
                </div>

                <div style="display: flex; gap: 8px; justify-content: space-between;">
                    <button type="button" class="btn btn-primary" id="generateBtn">
                        <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" stroke="currentColor"/><path d="M8 5v3l2 2" stroke="currentColor"/></svg>
                        Generate with AI
                    </button>
                    <button type="submit" class="btn btn-primary" style="background: var(--gold);">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('generateBtn').addEventListener('click', async function() {
        const caseId = <?= $case['id'] ?>;
        const channel = document.getElementById('channel').value;
        const btn = this;
        const originalText = btn.innerHTML;
        btn.innerHTML = 'Generating...';
        btn.disabled = true;

        try {
            const response = await fetch('/outreach/generate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `case_id=${caseId}&channel=${channel}`
            });
            const data = await response.json();
            if (data.message) {
                document.getElementById('body').value = data.message;
                if (data.subject && document.getElementById('subject').value === '') {
                    document.getElementById('subject').value = data.subject;
                }
            } else {
                alert('Generation failed: ' + (data.error || 'Unknown error'));
            }
        } catch (err) {
            alert('Error: ' + err.message);
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>