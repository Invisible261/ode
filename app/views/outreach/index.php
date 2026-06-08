<?php $title = 'Outreach Log'; $activeMenu = 'outreach'; require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-head">
    <div>
        <div class="page-title">Outreach <span>History</span></div>
        <div class="page-meta">All messages sent and received</div>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">Messages</div>
    </div>
    <table class="leads-table">
        <thead>
            <tr><th>Case</th><th>Channel</th><th>Message</th><th>Status</th><th>Date</th></tr>
        </thead>
        <tbody>
            <?php foreach ($all as $msg): ?>
            <tr>
                <td><a href="/cases/<?= $msg['case_id'] ?>" style="color: var(--gold);">#<?= $msg['case_id'] ?> · <?= htmlspecialchars($msg['owner_name'] ?? '') ?></a></td>
                <td><?= $msg['channel'] ?></td>
                <td style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= htmlspecialchars(substr($msg['message_body'], 0, 80)) ?></td>
                <td><span class="lead-state-badge"><?= $msg['status'] ?></span></td>
                <td><?= $msg['sent_at'] ?? $msg['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>