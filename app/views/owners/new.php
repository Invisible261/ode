<?php
$title = 'Add Owner';
$activeMenu = 'owners';
require_once __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <div class="page-title">Add <span>Owner</span></div>
        <div class="page-meta">Manually enter a discovered owner</div>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><div class="panel-title">Owner Information</div></div>
    <div style="padding: 20px;">
        <form method="POST" action="/owners">
            <div class="mid-grid" style="grid-template-columns: 1fr 1fr;">
                <div>
                    <div style="margin-bottom: 16px;">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" required style="width: 100%;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label>Type</label>
                        <select name="type" style="width: 100%;">
                            <option value="individual">Individual</option>
                            <option value="company">Company</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label>Email</label>
                        <input type="email" name="email" style="width: 100%;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label>Phone</label>
                        <input type="text" name="phone" style="width: 100%;">
                    </div>
                </div>
                <div>
                    <div style="margin-bottom: 16px;">
                        <label>Address</label>
                        <textarea name="address" rows="2" style="width: 100%;"></textarea>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label>City</label>
                        <input type="text" name="city" style="width: 100%;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label>State</label>
                        <input type="text" name="state" style="width: 100%;">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label>Match Confidence (0-100)</label>
                        <input type="number" name="confidence" min="0" max="100" value="50" style="width: 100%;">
                    </div>
                </div>
            </div>
            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                <button type="button" class="btn btn-ghost" onclick="window.location.href='/owners'">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Owner</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>