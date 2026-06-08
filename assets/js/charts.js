// ODE Charts: Renders bar charts and updates dynamically

function renderStateChart(containerId, data) {
    const container = document.getElementById(containerId);
    if (!container) return;

    if (!data || data.length === 0) {
        container.innerHTML = '<div class="page-meta">No state data available</div>';
        return;
    }

    const maxVal = Math.max(...data.map(s => s.total_value));
    let html = '';

    data.forEach(state => {
        const pct = maxVal > 0 ? (state.total_value / maxVal * 100).toFixed(0) : 0;
        html += `
            <div class="bar-row">
                <div class="bar-meta">
                    <span class="bar-label">${escapeHtml(state.state)}</span>
                    <span class="bar-val">$${(state.total_value / 1000).toFixed(1)}k</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width:0%;background:#c9a84c" data-pct="${pct}"></div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;

    // Animate bars
    setTimeout(() => {
        document.querySelectorAll(`#${containerId} .bar-fill`).forEach(bar => {
            bar.style.width = bar.dataset.pct + '%';
        });
    }, 100);
}

// Refresh dashboard charts from API
async function refreshDashboardCharts() {
    try {
        const res = await fetch('/api/stats');
        const data = await res.json();
        if (data.state_breakdown) {
            renderStateChart('stateChart', data.state_breakdown);
        }
    } catch (e) {
        console.error('Failed to load chart data', e);
    }
}

// Auto-refresh on dashboard page
if (window.location.pathname === '/' || window.location.pathname === '/index.php') {
    refreshDashboardCharts();
}