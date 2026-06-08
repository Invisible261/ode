    </main>
</div>

<script src="/assets/js/app.js"></script>

<?php if ($activeMenu === 'cases'): ?>
<script src="/assets/js/kanban.js"></script>
<?php endif; ?>

<?php if ($activeMenu === 'dashboard'): ?>
<script src="/assets/js/charts.js"></script>
<?php endif; ?>

<script>
    // Fetch dynamic counts for sidebar badges (always needed)
    fetch('/api/stats')
        .then(r => r.json())
        .then(data => {
            if (document.getElementById('claimsCount')) document.getElementById('claimsCount').innerText = data.total_claims || 0;
            if (document.getElementById('casesCount')) document.getElementById('casesCount').innerText = data.active_cases || 0;
            if (document.getElementById('outreachCount')) document.getElementById('outreachCount').innerText = data.outreach_count || 0;
        })
        .catch(console.error);

    function syncNow() {
        alert('Manual sync not implemented yet. Use CSV import from Claims page.');
    }
</script>
</body>
</html>