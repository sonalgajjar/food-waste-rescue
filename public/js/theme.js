/**
 * Food Waste Rescue — Theme Manager (Light / Dark Mode)
 * Persists preference in localStorage under 'fwr_theme'. Default: 'light'.
 */
(function () {
    const STORAGE_KEY = 'fwr_theme';

    function getTheme() {
        try {
            const saved = localStorage.getItem(STORAGE_KEY);
            return saved === 'dark' || saved === 'light' ? saved : 'light';
        } catch (e) {
            return 'light';
        }
    }

    function applyTheme(theme, persist) {
        const normalized = theme === 'dark' ? 'dark' : 'light';
        const root = document.documentElement;

        root.setAttribute('data-bs-theme', normalized);
        root.setAttribute('data-theme', normalized);
        root.style.backgroundColor = normalized === 'dark' ? '#0f172a' : '#ffffff';
        root.style.colorScheme = normalized;

        if (persist) {
            try {
                localStorage.setItem(STORAGE_KEY, normalized);
            } catch (e) {
                // Ignore storage errors (e.g. private browsing)
            }
        }

        syncToggleButtons(normalized);
        updateCharts(normalized);

        window.dispatchEvent(new CustomEvent('fwr:theme-changed', {
            detail: { theme: normalized }
        }));
    }

    function syncToggleButtons(theme) {
        const isDark = theme === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('title', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
            btn.setAttribute('aria-label', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
        });
    }

    function getChartTheme(theme) {
        const current = theme || getTheme();
        const isDark = current === 'dark';
        return {
            isDark: isDark,
            textColor: isDark ? '#cbd5e1' : '#475569',
            gridColor: isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(0, 0, 0, 0.05)',
            doughnutBorder: isDark ? '#1e293b' : '#ffffff',
            tooltipBg: isDark ? '#0f172a' : 'rgba(15, 23, 42, 0.9)',
            tooltipBorder: isDark ? '#334155' : 'transparent'
        };
    }

    function updateCharts(theme) {
        if (typeof Chart === 'undefined' || !Chart.instances) {
            return;
        }
        const cfg = getChartTheme(theme);

        Object.values(Chart.instances).forEach(function (chart) {
            if (!chart || !chart.options) return;

            if (chart.options.plugins && chart.options.plugins.legend && chart.options.plugins.legend.labels) {
                chart.options.plugins.legend.labels.color = cfg.textColor;
            }
            if (chart.options.plugins && chart.options.plugins.tooltip) {
                chart.options.plugins.tooltip.backgroundColor = cfg.tooltipBg;
                chart.options.plugins.tooltip.borderColor = cfg.tooltipBorder;
                chart.options.plugins.tooltip.borderWidth = cfg.isDark ? 1 : 0;
            }

            if (chart.options.scales) {
                ['x', 'y'].forEach(function (axis) {
                    if (chart.options.scales[axis]) {
                        if (!chart.options.scales[axis].ticks) {
                            chart.options.scales[axis].ticks = {};
                        }
                        chart.options.scales[axis].ticks.color = cfg.textColor;
                        if (chart.options.scales[axis].grid && chart.options.scales[axis].grid.display !== false) {
                            chart.options.scales[axis].grid.color = cfg.gridColor;
                        }
                    }
                });
            }

            if (chart.config && (chart.config.type === 'doughnut' || chart.config.type === 'pie')) {
                (chart.data.datasets || []).forEach(function (ds) {
                    ds.borderColor = cfg.doughnutBorder;
                });
            }

            chart.update('none');
        });
    }

    function toggleTheme() {
        const next = getTheme() === 'dark' ? 'light' : 'dark';
        applyTheme(next, true);
    }

    window.FWRTheme = {
        get: getTheme,
        set: function (theme) { applyTheme(theme, true); },
        toggle: toggleTheme,
        getChartTheme: getChartTheme,
        updateCharts: updateCharts
    };

    // Bind toggle buttons and enable smooth transitions after initial paint
    document.addEventListener('DOMContentLoaded', function () {
        syncToggleButtons(getTheme());

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-theme-toggle]');
            if (btn) {
                e.preventDefault();
                toggleTheme();
            }
        });

        requestAnimationFrame(function () {
            document.documentElement.classList.add('fwr-theme-ready');
        });
    });

    // Keep tabs in sync if theme is changed in another tab
    window.addEventListener('storage', function (e) {
        if (e.key === STORAGE_KEY) {
            applyTheme(getTheme(), false);
        }
    });
})();
