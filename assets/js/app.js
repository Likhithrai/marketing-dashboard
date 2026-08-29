/**
 * Marketing Analytics Dashboard — Common JS Utilities
 */

document.addEventListener('DOMContentLoaded', function () {
    initSidebar();
    initTooltips();
    initConfirmDialogs();
});

/* ============================================================
   Sidebar Toggle
   ============================================================ */
function initSidebar() {
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const mainContent = document.getElementById('mainContent');

    if (!toggle || !sidebar) return;

    toggle.addEventListener('click', function () {
        if (window.innerWidth < 992) {
            // Mobile: slide in/out
            sidebar.classList.toggle('active');
            if (overlay) overlay.classList.toggle('active');
        } else {
            // Desktop: collapse/expand
            sidebar.style.transform = sidebar.style.transform === 'translateX(-100%)' 
                ? 'translateX(0)' 
                : 'translateX(-100%)';
            mainContent.style.marginLeft = mainContent.style.marginLeft === '0px' 
                ? 'var(--sidebar-width)' 
                : '0px';
        }
    });

    // Close sidebar on overlay click (mobile)
    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    }
}

/* ============================================================
   Bootstrap Tooltips Init
   ============================================================ */
function initTooltips() {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });
}

/* ============================================================
   Confirm Delete Dialogs
   ============================================================ */
function initConfirmDialogs() {
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            const message = this.getAttribute('data-confirm') || 'Are you sure you want to delete this record?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
}

/* ============================================================
   Fetch Helper — JSON API calls
   ============================================================ */
async function fetchJSON(url, options = {}) {
    try {
        const response = await fetch(url, {
            headers: { 'Accept': 'application/json' },
            ...options
        });

        if (!response.ok) {
            throw new Error(`HTTP error ${response.status}`);
        }

        return await response.json();
    } catch (error) {
        console.error('Fetch error:', error);
        throw error;
    }
}

/* ============================================================
   Format Helpers (mirror PHP helpers in JS)
   ============================================================ */
function formatCurrency(amount) {
    return '$' + Number(amount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatNumber(num) {
    return Number(num).toLocaleString('en-US');
}

function formatPercent(value, decimals = 1) {
    return Number(value).toFixed(decimals) + '%';
}

/* ============================================================
   Chart.js — Default Configuration
   ============================================================ */
const CHART_COLORS = {
    primary: '#4361ee',
    teal: '#06d6a0',
    orange: '#f77f00',
    red: '#ef476f',
    purple: '#7b2cbf',
    yellow: '#ffd166',
    blue: '#3a86a8',
    pink: '#e91e8c'
};

const CHART_COLOR_PALETTE = [
    CHART_COLORS.primary,
    CHART_COLORS.teal,
    CHART_COLORS.orange,
    CHART_COLORS.red,
    CHART_COLORS.purple,
    CHART_COLORS.yellow,
    CHART_COLORS.blue,
    CHART_COLORS.pink
];

// Set global Chart.js defaults
if (typeof Chart !== 'undefined') {
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#6c757d';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.padding = 16;
    Chart.defaults.plugins.tooltip.backgroundColor = '#1a1d29';
    Chart.defaults.plugins.tooltip.cornerRadius = 6;
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.titleFont = { weight: '600' };
    Chart.defaults.elements.bar.borderRadius = 4;
    Chart.defaults.elements.line.tension = 0.3;
}
