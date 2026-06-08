// ODE Global JavaScript

// Helper: escape HTML to prevent XSS
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// Format number with commas
function formatNumber(num) {
    if (num === null || num === undefined) return '0';
    return Number(num).toLocaleString();
}

// Format currency
function formatCurrency(amount) {
    return '$' + formatNumber(amount);
}

// Show flash message (if any)
document.addEventListener('DOMContentLoaded', function() {
    const flashMsg = document.querySelector('.flash-message');
    if (flashMsg) {
        setTimeout(() => { flashMsg.style.display = 'none'; }, 5000);
    }
});

// Fetch sidebar counts (used in layout footer)
async function updateSidebarCounts() {
    try {
        const res = await fetch('/api/stats');
        const data = await res.json();
        const claimsCount = document.getElementById('claimsCount');
        const casesCount = document.getElementById('casesCount');
        const outreachCount = document.getElementById('outreachCount');
        if (claimsCount) claimsCount.innerText = data.total_claims || 0;
        if (casesCount) casesCount.innerText = data.active_cases || 0;
        if (outreachCount) outreachCount.innerText = data.outreach_count || 0;
    } catch (e) { console.error('Failed to load counts', e); }
}

// Call update on page load
if (document.getElementById('claimsCount')) {
    updateSidebarCounts();
}