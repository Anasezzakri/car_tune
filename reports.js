(function () {

    var reportsPage = document.getElementById('reports');
    if (!reportsPage) return;

    var currentYear = new Date().getFullYear();

    // Load when reports page becomes active
    var observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (m) {
            if (m.target === reportsPage && reportsPage.classList.contains('active')) {
                loadReports(currentYear);
            }
        });
    });
    observer.observe(reportsPage, { attributes: true, attributeFilter: ['class'] });

    // Year navigation
    document.getElementById('rep-prev-year').addEventListener('click', function () {
        currentYear--;
        updateYearLabel();
        loadReports(currentYear);
    });

    document.getElementById('rep-next-year').addEventListener('click', function () {
        currentYear++;
        updateYearLabel();
        loadReports(currentYear);
    });

    function updateYearLabel() {
        document.getElementById('rep-year-label').textContent = currentYear;
    }

    function loadReports(year) {
        var monthsGrid = document.getElementById('rep-months-grid');
        var daysList   = document.getElementById('rep-days-list');
        monthsGrid.innerHTML = '<div class="rep-loading">Chargement…</div>';
        daysList.innerHTML   = '<div class="rep-loading">Chargement…</div>';

        fetch('actions/reports.php?year=' + year)
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.success) return;

                // Update stats
                document.getElementById('rep-stat-total').textContent  = fmtNum(data.year_total);
                document.getElementById('rep-stat-count').textContent  = data.year_nb_ops;

                // Render months grid
                renderMonths(data.months, monthsGrid);

                // Render grouped days
                renderDays(data.days, daysList);
            })
            .catch(function () {
                monthsGrid.innerHTML = '<p class="rep-empty">Erreur de chargement.</p>';
                daysList.innerHTML   = '';
            });
    }

    function renderMonths(months, container) {
        if (!months || months.length === 0) {
            container.innerHTML = '<p class="rep-empty">Aucune dépense cette année.</p>';
            return;
        }

        var hasData = months.some(function (m) { return m.total > 0; });
        if (!hasData) {
            container.innerHTML = '<p class="rep-empty">Aucune dépense cette année.</p>';
            return;
        }

        var rows = months.filter(function (m) { return m.total > 0; }).map(function (m) {
            return '<div class="rep-month-row">' +
                '<span class="rep-month-name">' + esc(m.label) + ' ' + currentYear + '</span>' +
                '<span class="rep-month-ops">' + m.nb_ops + ' dépense' + (m.nb_ops > 1 ? 's' : '') + '</span>' +
                '<span class="rep-month-amount">' + fmtNum(m.total) + ' MAD</span>' +
            '</div>';
        });

        container.innerHTML = rows.length ? rows.join('') : '<p class="rep-empty">Aucune dépense cette année.</p>';
    }

    function renderDays(days, container) {
        if (!days || days.length === 0) {
            container.innerHTML = '<p class="rep-empty">Aucune dépense enregistrée pour cette année.</p>';
            return;
        }

        container.innerHTML = days.map(function (group) {
            var dayTotal = group.ops.reduce(function (s, o) { return s + o.montant; }, 0);
            var opsHtml = group.ops.map(function (op) {
                var km = op.kilometrage ? '<div class="activity-date">' + fmtNum(op.kilometrage) + ' km</div>' : '';
                var immat = op.immat ? ' <span style="color:var(--blue);font-weight:600;">(' + esc(op.immat) + ')</span>' : '';
                return '<div class="activity-item report-activity-item">' +
                    '<div class="activity-info">' +
                        '<div class="activity-type">' + esc(op.icone + ' ' + op.nom_type) + '</div>' +
                        '<div class="activity-vehicle">🚗 ' + esc(op.marque + ' ' + op.modele) + immat + '</div>' +
                        km +
                    '</div>' +
                    '<div class="activity-cost">' + fmtNum(op.montant) + ' MAD</div>' +
                '</div>';
            }).join('');

            return '<div class="report-day-group">' +
                '<div class="report-day-header">' +
                    '<span class="report-day-date">' + esc(group.label) + '</span>' +
                    '<span class="report-day-total">' + fmtNum(dayTotal) + ' MAD</span>' +
                '</div>' +
                opsHtml +
            '</div>';
        }).join('');
    }

    // ── Helpers ──
    function fmtNum(n) {
        return Math.round(n).toLocaleString('fr-FR');
    }

    function esc(str) {
        if (!str) return '';
        var d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

})();
