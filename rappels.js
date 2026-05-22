(function () {

    // ── Load when rappels page becomes active ──
    var rappelsPage = document.getElementById('rappels');
    if (!rappelsPage) return;

    var observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (m) {
            if (m.target === rappelsPage && rappelsPage.classList.contains('active')) {
                loadRappels();
            }
        });
    });
    observer.observe(rappelsPage, { attributes: true, attributeFilter: ['class'] });

    // ── Fetch & render ──
    function loadRappels() {
        var loading = document.getElementById('rappels-loading');
        var list    = document.getElementById('rappels-list');
        var empty   = document.getElementById('rappels-empty');
        if (loading) { loading.style.display = 'block'; }
        if (list)    { list.style.display = 'none'; }
        if (empty)   { empty.style.display = 'none'; }

        fetch('actions/rappels.php?action=fetch')
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (loading) loading.style.display = 'none';
                if (!data.success || !data.rappels || data.rappels.length === 0) {
                    if (empty) empty.style.display = 'block';
                    return;
                }
                if (list) {
                    list.innerHTML = buildRappelsHTML(data.rappels);
                    list.style.display = 'block';
                }
            })
            .catch(function () {
                if (loading) loading.style.display = 'none';
                if (empty)   empty.style.display = 'block';
            });
    }

    function buildRappelsHTML(rappels) {
        return rappels.map(function (r) {
            var jours = parseInt(r.jours_restants);
            var urgenceBadge = '';
            if (r.date_cible) {
                if (jours < 0)    urgenceBadge = '<span class="badge-overdue">En retard de ' + Math.abs(jours) + ' j</span>';
                else if (jours <= 7) urgenceBadge = '<span class="badge-soon">Dans ' + jours + ' j</span>';
            }
            var prioriteLabel = { haute: 'Haute', moyenne: 'Moyenne', basse: 'Basse' }[r.priorite] || r.priorite;
            var dateDisplay = r.date_cible ? formatDate(r.date_cible) : '—';
            var icon = r.type_rappel === 'kilometrage' ? '🛣️' : r.type_rappel === 'les_deux' ? '📅' : '📅';

            return '<div class="rappel-card" id="rappel-card-' + r.rappel_id + '">' +
                '<div class="rappel-priority-bar ' + esc(r.priorite) + '"></div>' +
                '<div class="rappel-icon">' + icon + '</div>' +
                '<div class="rappel-body">' +
                    '<div class="rappel-titre">' + esc(r.titre) + '</div>' +
                    '<div class="rappel-vehicle">🚗 ' + esc(r.marque + ' ' + r.modele + ' · ' + r.immatriculation) + '</div>' +
                    '<div class="rappel-date-row">' +
                        '<span class="rappel-date-label">Date :</span>' +
                        // Display mode
                        '<span class="rappel-date-value" id="date-val-' + r.rappel_id + '">' + dateDisplay + '</span>' +
                        urgenceBadge +
                        '<span class="badge-priority ' + esc(r.priorite) + '">' + prioriteLabel + '</span>' +
                        // Edit mode (hidden by default)
                        '<span class="rappel-date-edit-wrap" id="date-edit-' + r.rappel_id + '">' +
                            '<input type="date" id="date-input-' + r.rappel_id + '" value="' + (r.date_cible || '') + '">' +
                            '<button class="btn-save-date" onclick="saveRappelDate(' + r.rappel_id + ')">Enregistrer</button>' +
                            '<button class="btn-cancel-date" onclick="cancelEditDate(' + r.rappel_id + ')">Annuler</button>' +
                        '</span>' +
                    '</div>' +
                '</div>' +
                '<div class="rappel-actions">' +
                    '<button class="btn-icon-rappel" title="Modifier la date" onclick="startEditDate(' + r.rappel_id + ', \'' + (r.date_cible || '') + '\')">' +
                        '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>' +
                    '</button>' +
                    '<button class="btn-icon-rappel success" title="Marquer terminé" onclick="completeRappel(' + r.rappel_id + ')">' +
                        '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>' +
                    '</button>' +
                    '<button class="btn-icon-rappel danger" title="Supprimer" onclick="deleteRappel(' + r.rappel_id + ')">' +
                        '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>' +
                    '</button>' +
                '</div>' +
            '</div>';
        }).join('');
    }

    // ── Inline date editing ──
    window.startEditDate = function (rappelId, currentDate) {
        document.getElementById('date-val-' + rappelId).style.display = 'none';
        var editWrap = document.getElementById('date-edit-' + rappelId);
        editWrap.style.display = 'inline-flex';
        var input = document.getElementById('date-input-' + rappelId);
        if (input) { input.value = currentDate; input.focus(); }
    };

    window.cancelEditDate = function (rappelId) {
        document.getElementById('date-val-' + rappelId).style.display = '';
        document.getElementById('date-edit-' + rappelId).style.display = 'none';
    };

    window.saveRappelDate = function (rappelId) {
        var input = document.getElementById('date-input-' + rappelId);
        var newDate = input ? input.value : '';
        if (!newDate) return;

        fetch('actions/rappels.php?action=update_date', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ rappel_id: rappelId, date_cible: newDate })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                var valEl = document.getElementById('date-val-' + rappelId);
                if (valEl) valEl.textContent = formatDate(newDate);
                cancelEditDate(rappelId);
                showRappelToast('✅', 'Date mise à jour', formatDate(newDate));
            }
        });
    };

    // ── Complete / Delete ──
    window.completeRappel = function (rappelId) {
        var fd = new FormData();
        fd.append('rappel_id', rappelId);
        fetch('actions/rappels.php?action=complete', { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    var card = document.getElementById('rappel-card-' + rappelId);
                    if (card) {
                        card.style.transition = 'opacity 0.3s, transform 0.3s';
                        card.style.opacity = '0';
                        card.style.transform = 'translateX(20px)';
                        setTimeout(function () { card.remove(); checkEmpty(); }, 320);
                    }
                    showRappelToast('✅', 'Rappel terminé', 'Marqué comme complété');
                }
            });
    };

    window.deleteRappel = function (rappelId) {
        if (!confirm('Supprimer ce rappel ?')) return;
        var fd = new FormData();
        fd.append('rappel_id', rappelId);
        fetch('actions/rappels.php?action=delete', { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.success) {
                    var card = document.getElementById('rappel-card-' + rappelId);
                    if (card) {
                        card.style.transition = 'opacity 0.3s';
                        card.style.opacity = '0';
                        setTimeout(function () { card.remove(); checkEmpty(); }, 320);
                    }
                }
            });
    };

    function checkEmpty() {
        var list = document.getElementById('rappels-list');
        if (list && list.querySelectorAll('.rappel-card').length === 0) {
            list.style.display = 'none';
            var empty = document.getElementById('rappels-empty');
            if (empty) empty.style.display = 'block';
        }
    }

    // ── Create modal ──
    window.openRappelModal = function () {
        document.getElementById('rm-titre').value = '';
        document.getElementById('rm-vehicle').value = '';
        document.getElementById('rm-type').value = 'date';
        document.getElementById('rm-priorite').value = 'moyenne';
        document.getElementById('rm-date').value = '';
        document.getElementById('rm-km').value = '';
        document.getElementById('rm-description').value = '';
        updateTypeFields('date');
        document.getElementById('rappel-modal-overlay').classList.add('open');
        document.getElementById('rm-titre').focus();
    };

    window.closeRappelModal = function () {
        document.getElementById('rappel-modal-overlay').classList.remove('open');
    };

    var typeSelect = document.getElementById('rm-type');
    if (typeSelect) {
        typeSelect.addEventListener('change', function () { updateTypeFields(this.value); });
    }

    function updateTypeFields(type) {
        var dateGroup = document.getElementById('rm-date-group');
        var kmGroup   = document.getElementById('rm-km-group');
        if (type === 'date')       { dateGroup.style.display = ''; kmGroup.style.display = 'none'; }
        else if (type === 'kilometrage') { dateGroup.style.display = 'none'; kmGroup.style.display = ''; }
        else { dateGroup.style.display = ''; kmGroup.style.display = ''; }
    }

    // Close modal on overlay click
    var overlay = document.getElementById('rappel-modal-overlay');
    if (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closeRappelModal();
        });
    }

    window.saveRappel = function () {
        var titre    = document.getElementById('rm-titre').value.trim();
        var vehicleId = document.getElementById('rm-vehicle').value;
        var type     = document.getElementById('rm-type').value;
        var priorite = document.getElementById('rm-priorite').value;
        var date     = document.getElementById('rm-date').value;
        var km       = document.getElementById('rm-km').value;
        var desc     = document.getElementById('rm-description').value.trim();

        if (!titre) { document.getElementById('rm-titre').focus(); return; }
        if (!vehicleId) { document.getElementById('rm-vehicle').focus(); return; }

        fetch('actions/rappels.php?action=create', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                vehicle_id: vehicleId,
                titre: titre,
                description: desc,
                type_rappel: type,
                date_cible: date || null,
                kilometrage_cible: km || null,
                priorite: priorite
            })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                closeRappelModal();
                loadRappels();
                showRappelToast('🔔', 'Rappel créé', titre);
            }
        });
    };

    // ── Helpers ──
    function formatDate(dateStr) {
        if (!dateStr) return '—';
        var d = new Date(dateStr + 'T00:00:00');
        return d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
    }

    function esc(str) {
        if (!str) return '';
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function showRappelToast(icon, title, message) {
        var container = document.getElementById('toast-container');
        if (!container) return;
        var toast = document.createElement('div');
        toast.className = 'toast toast-success';
        toast.innerHTML =
            '<span class="toast-icon">' + icon + '</span>' +
            '<div class="toast-body">' +
                '<div class="toast-title">' + title + '</div>' +
                '<div class="toast-message">' + message + '</div>' +
            '</div>' +
            '<button class="toast-close" onclick="this.parentElement.classList.add(\'toast-exit\');setTimeout(function(){this.remove()}.bind(this.parentElement),300)">×</button>' +
            '<div class="toast-progress"></div>';
        container.appendChild(toast);
        setTimeout(function () {
            if (toast.parentElement) {
                toast.classList.add('toast-exit');
                setTimeout(function () { toast.remove(); }, 300);
            }
        }, 4000);
    }

    // Expose loadRappels for external use (e.g. after navigation)
    window.loadRappels = loadRappels;

})();
