<?php
$title = 'Recovery Dashboard';
$activeMenu = 'dashboard';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <div class="page-title">Recovery <span>Dashboard</span></div>
        <div class="page-meta">Last sync: <span class="page-date">Today, <?= date('h:i A') ?></span> · 14 states active</div>
    </div>
    <div class="action-row">
        <button class="btn btn-ghost" onclick="window.location.href='/claims/import'">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="M8 1v14M1 8h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Import CSV
        </button>
        <button class="btn btn-primary" onclick="runDiscovery()">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.5"/><path d="M8 5v3l2 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Run Discovery
        </button>
    </div>
</div>

<!-- KPI Grid -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M2 4h12M2 8h12M2 12h7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div class="kpi-label">Total Claims</div>
        <div class="kpi-value" id="kpiTotalClaims"><?= number_format($kpis['total_claims'] ?? 0) ?></div>
        <div class="kpi-delta up">↑ <?= $kpis['new_claims_week'] ?? 0 ?> this week</div>
    </div>
    <div class="kpi-card blue">
        <div class="kpi-icon">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><rect x="1.5" y="3.5" width="13" height="10" rx="1.5" stroke="currentColor" stroke-width="1.4"/><path d="M1.5 7h13" stroke="currentColor" stroke-width="1.4"/></svg>
        </div>
        <div class="kpi-label">Active Cases</div>
        <div class="kpi-value" id="kpiActiveCases"><?= number_format($kpis['active_cases'] ?? 0) ?></div>
        <div class="kpi-delta up">↑ <?= $kpis['new_cases_week'] ?? 0 ?> new</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-icon">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M2 12l4-4 3 3 5-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div class="kpi-label">Est. Pipeline</div>
        <div class="kpi-value" id="kpiPipelineValue">$<?= number_format(($kpis['pipeline_value'] ?? 0) / 1000, 0) ?><span class="kpi-unit">k</span></div>
        <div class="kpi-delta up">↑ $<?= number_format(($kpis['pipeline_delta'] ?? 0) / 1000, 0) ?>k</div>
    </div>
    <div class="kpi-card purple">
        <div class="kpi-icon">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M4 8h8M4 5h5M4 11h6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><rect x="1.5" y="1.5" width="13" height="13" rx="2" stroke="currentColor" stroke-width="1.4"/></svg>
        </div>
        <div class="kpi-label">Agreements</div>
        <div class="kpi-value" id="kpiAgreements"><?= number_format($kpis['agreements'] ?? 0) ?></div>
        <div class="kpi-delta up">↑ <?= $kpis['new_agreements'] ?? 0 ?> signed</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-icon">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="5.5" stroke="currentColor" stroke-width="1.4"/><path d="M8 5v3l2 1.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
        </div>
        <div class="kpi-label">Revenue Earned</div>
        <div class="kpi-value" id="kpiRevenue">$<?= number_format(($kpis['revenue_earned'] ?? 0) / 1000, 1) ?><span class="kpi-unit">k</span></div>
        <div class="kpi-delta up">↑ $<?= number_format(($kpis['revenue_delta'] ?? 0) / 1000, 1) ?>k</div>
    </div>
</div>

<!-- Mid Row: Pipeline + Chart -->
<div class="mid-grid">
    <!-- Pipeline board -->
    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-title">Case Pipeline</div>
                <div class="panel-sub">Active cases by workflow stage</div>
            </div>
            <span class="panel-action" onclick="window.location.href='/cases'">View all →</span>
        </div>
        <div class="pipeline" id="pipelineContainer">
            <!-- Will be populated via JS from API, but we can also render from PHP -->
            <?php if (!empty($pipelineData)): ?>
                <?php foreach ($pipelineData as $status => $cases): ?>
                    <div class="pipe-col s-<?= $status ?>">
                        <div class="pipe-col-head">
                            <span class="pipe-col-label"><?= ucfirst($status) ?></span>
                            <span class="pipe-col-count"><?= count($cases) ?></span>
                        </div>
                        <?php foreach ($cases as $case): ?>
                            <div class="pipe-card" data-case-id="<?= $case['id'] ?>" onclick="window.location.href='/cases/<?= $case['id'] ?>'">
                                <div class="pipe-card-name"><?= htmlspecialchars($case['owner_name'] ?? $case['company_name'] ?? 'Unknown') ?></div>
                                <div class="pipe-card-state"><?= htmlspecialchars($case['state'] ?? '') ?></div>
                                <div class="pipe-card-foot">
                                    <span class="pipe-card-value">$<?= number_format($case['value_estimate'] ?? 0) ?></span>
                                    <span class="pipe-grade grade-<?= strtolower($case['lead_grade'] ?? 'c') ?>"><?= $case['lead_grade'] ?? 'C' ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="page-meta" style="padding: 20px;">No pipeline data yet. Import claims to get started.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recovery by state -->
    <div class="panel chart-panel">
        <div class="panel-head">
            <div>
                <div class="panel-title">Top States</div>
                <div class="panel-sub">By estimated pipeline value</div>
            </div>
        </div>
        <div class="chart-wrap">
            <div class="bar-chart" id="stateChart">
                <?php foreach ($stateStats as $s): ?>
                    <?php 
                        $maxVal = max(array_column($stateStats, 'total_value') ?: [1]);
                        $pct = ($s['total_value'] / $maxVal) * 100;
                    ?>
                    <div class="bar-row">
                        <div class="bar-meta">
                            <span class="bar-label"><?= htmlspecialchars($s['state']) ?></span>
                            <span class="bar-val">$<?= number_format($s['total_value'] / 1000, 1) ?>k</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width:0%;background:#c9a84c" data-pct="<?= round($pct) ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row: Top Leads + Follow-ups -->
<div class="bot-grid">
    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-title">Top Grade-A Leads</div>
                <div class="panel-sub">Highest opportunity score</div>
            </div>
            <span class="panel-action" onclick="window.location.href='/cases'">All leads →</span>
        </div>
        <table class="leads-table">
            <thead>
                <tr><th>Owner</th><th>State</th><th>Value</th><th>Score</th></tr>
            </thead>
            <tbody id="leadsBody">
                <?php foreach ($topLeads as $lead): ?>
                <tr onclick="window.location.href='/cases/<?= $lead['id'] ?>'" style="cursor:pointer;">
                    <td>
                        <div class="lead-name"><?= htmlspecialchars($lead['owner_name'] ?? $lead['company_name'] ?? 'Unknown') ?></div>
                        <div class="lead-type"><?= $lead['entity_type'] ?? 'individual' ?></div>
                    </td>
                    <td><span class="lead-state-badge"><?= htmlspecialchars($lead['state'] ?? '') ?></span></td>
                    <td style="color:var(--green);font-weight:500">$<?= number_format($lead['value_estimate'] ?? 0) ?></td>
                    <td>
                        <div class="score-pill">
                            <div class="score-bar"><div class="score-bar-fill" style="width:<?= $lead['opportunity_score'] ?? 0 ?>%"></div></div>
                            <?= $lead['opportunity_score'] ?? 0 ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <div class="panel-title">Follow-up Queue</div>
                <div class="panel-sub">Overdue & due today</div>
            </div>
            <span class="panel-action" onclick="window.location.href='/outreach'">All →</span>
        </div>
        <div class="followup-list" id="followupList">
            <?php foreach ($followUps as $f): ?>
            <div class="followup-item" onclick="window.location.href='/cases/<?= $f['case_id'] ?>'">
                <div class="followup-dot <?= strtotime($f['follow_up_due']) < time() ? 'dot-urgent' : 'dot-today' ?>"></div>
                <div class="followup-body">
                    <div class="followup-name"><?= htmlspecialchars($f['owner_name'] ?? 'Unknown') ?></div>
                    <div class="followup-desc"><?= htmlspecialchars($f['message_body'] ?? 'Follow-up required') ?></div>
                </div>
                <div class="followup-meta">
                    <div class="followup-time">Due <?= $f['follow_up_due'] ?></div>
                    <span class="followup-channel"><?= $f['channel'] ?? 'email' ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    // Animate bars after load
    setTimeout(() => {
        document.querySelectorAll('.bar-fill').forEach(b => {
            b.style.width = b.dataset.pct + '%';
        });
    }, 200);

    function runDiscovery() {
        alert('AI discovery would start now. This will locate owners for all unassigned cases.');
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>