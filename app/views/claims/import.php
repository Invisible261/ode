<?php $title = 'Import Claims'; $activeMenu = 'claims'; require_once __DIR__ . '/../layout/header.php'; ?>

<div class="page-head">
    <div>
        <div class="page-title">Import <span>Claims</span></div>
        <div class="page-meta">Upload CSV or JSON from state databases</div>
    </div>
</div>

<div class="panel" style="max-width: 600px; margin-top: 20px;">
    <div class="panel-head">
        <div class="panel-title">CSV / JSON Import</div>
    </div>
    <div style="padding: 20px;">
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: var(--green-dim); color: var(--green); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: var(--red-dim); color: var(--red); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/claims/import" enctype="multipart/form-data">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 11px; text-transform: uppercase; margin-bottom: 6px;">State Code</label>
                <input type="text" name="state" placeholder="e.g., California, TX" style="width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 8px 12px; color: var(--text);" required>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 11px; text-transform: uppercase; margin-bottom: 6px;">CSV File</label>
                <input type="file" name="csv_file" accept=".csv,.json" style="width: 100%;" required>
                <div class="page-meta" style="margin-top: 8px;">Supported columns: owner_name, amount, property_type, city, zip. The system auto-detects.</div>
            </div>
            <button type="submit" class="btn btn-primary">Upload & Import</button>
        </form>

        <hr style="border-color: var(--border); margin: 24px 0;">

        <div>
            <div class="panel-title" style="margin-bottom: 8px;">Instructions</div>
            <ul style="color: var(--text2); font-size: 12px; line-height: 1.6; padding-left: 20px;">
                <li>Export unclaimed property data from any state's website (usually as CSV).</li>
                <li>Ensure the file includes at least: owner name, property type, and amount/value.</li>
                <li>After upload, claims with value ≥ $500 automatically become cases with A–D grades.</li>
                <li>You can then locate owners and start outreach.</li>
            </ul>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>