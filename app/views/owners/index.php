<?php
$title = 'Owners';
$activeMenu = 'owners';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <div class="page-title">Owner <span>Discovery</span></div>
        <div class="page-meta">Located individuals and companies</div>
    </div>
    <div class="action-row">
        <button class="btn btn-ghost" onclick="document.getElementById('searchForm').submit()">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><circle cx="7" cy="7" r="5" stroke="currentColor"/><path d="M11 11l3 3" stroke="currentColor"/></svg>
            Search
        </button>
        <button class="btn btn-primary" onclick="window.location.href='/owners/new'">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M8 1v14M1 8h14" stroke="currentColor"/></svg>
            Add Owner
        </button>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">Filter</div>
    </div>
    <div style="padding: 16px;">
        <form method="GET" action="/owners" id="searchForm" style="display: flex; gap: 12px; align-items: flex-end;">
            <div style="flex: 1;">
                <label style="font-size: 11px; text-transform: uppercase; color: var(--text3);">Name / Email / Company</label>
                <input type="text" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Search..." style="width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 8px 12px; color: var(--text);">
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div class="panel-title">Owner Records</div>
        <span class="panel-action"><?= count($owners) ?> total</span>
    </div>
    <table class="leads-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Contact</th>
                <th>Location</th>
                <th>Confidence</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($owners)): ?>
                <tr><td colspan="6" style="text-align: center; color: var(--text3);">No owners found. Try a different search or import claims first.</td></tr>
            <?php else: ?>
                <?php foreach ($owners as $owner): ?>
                <tr onclick="window.location.href='/owners/<?= $owner['id'] ?>'" style="cursor: pointer;">
                    <td>
                        <div class="lead-name"><?= htmlspecialchars($owner['full_name']) ?></div>
                        <?php if (!empty($owner['company_name'])): ?>
                            <div class="lead-type"><?= htmlspecialchars($owner['company_name']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td><span class="lead-state-badge"><?= $owner['type'] ?></span></td>
                    <td>
                        <?php if ($owner['email']): ?>📧 <?= htmlspecialchars($owner['email']) ?><br><?php endif; ?>
                        <?php if ($owner['phone']): ?>📞 <?= htmlspecialchars($owner['phone']) ?><?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($owner['city'] ?? '') ?><?= ($owner['city'] && $owner['state']) ? ', ' : '' ?><?= htmlspecialchars($owner['state'] ?? '') ?></td>
                    <td>
                        <div class="score-pill">
                            <div class="score-bar"><div class="score-bar-fill" style="width: <?= $owner['match_confidence'] ?>%; background: var(--gold);"></div></div>
                            <?= $owner['match_confidence'] ?>%
                        </div>
                    </td>
                    <td class="page-meta"><?= date('M j, Y', strtotime($owner['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>