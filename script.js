
function showPage(pageId) {
    var pages = document.querySelectorAll('.page');
    var navBtns = document.querySelectorAll('.nav-btn');
    
    pages.forEach(function(page) { page.classList.remove('active'); });
    navBtns.forEach(function(btn) { btn.classList.remove('active'); });
    
    var selectedPage = document.getElementById(pageId);
    if (selectedPage) {
        selectedPage.classList.add('active');
    }
    
    // Find the matching nav button by page name
    var navButtons = document.querySelectorAll('.nav-btn');
    var pageNames = ['dashboard', 'add', 'history', 'reports', 'profile', 'subscription', 'rappels'];
    for (var i = 0; i < navButtons.length; i++) {
        if (pageNames[i] === pageId) {
            navButtons[i].classList.add('active');
            break;
        }
    }
}

function toggleVehicles(listName, btnElement) {
    var allItems = document.querySelectorAll('[data-vehicle-list="' + listName + '"]');
    var isCurrentlyExpanded = btnElement.getAttribute('data-expanded') === 'true';
    
    allItems.forEach(function(item) {
        if (item.classList.contains('vehicle-extra')) {
            if (isCurrentlyExpanded) {
                // Hide them
                item.style.display = 'none';
            } else {
                // Show them
                item.style.display = 'block';
                item.style.opacity = '0';
                item.style.transform = 'translateY(-8px)';
                setTimeout(function() {
                    item.style.transition = 'all 0.3s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, 10);
            }
        }
    });
    
    if (isCurrentlyExpanded) {
        btnElement.setAttribute('data-expanded', 'false');
        btnElement.classList.remove('expanded');
        var count = document.querySelectorAll('[data-vehicle-list="' + listName + '"]').length;
        btnElement.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg> Voir tout (' + count + ' v\u00e9hicules)';
    } else {
        btnElement.setAttribute('data-expanded', 'true');
        btnElement.classList.add('expanded');
        btnElement.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 15 12 9 18 15"/></svg> R\u00e9duire';
    }
}

// ── Dark / Light theme ──
function toggleTheme() {
    var isDark = document.body.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    updateThemeIcon(isDark);
}

function updateThemeIcon(isDark) {
    var moon = document.querySelector('.theme-icon-moon');
    var sun  = document.querySelector('.theme-icon-sun');
    if (!moon || !sun) return;
    moon.style.display = isDark ? 'none' : '';
    sun.style.display  = isDark ? '' : 'none';
}

// Apply saved theme immediately
(function() {
    var saved = localStorage.getItem('theme');
    if (saved === 'dark') {
        document.body.classList.add('dark');
    }
})();

document.addEventListener('DOMContentLoaded', function() {
    // Sync icon with saved theme
    updateThemeIcon(document.body.classList.contains('dark'));

    // Hide extra vehicles on load
    document.querySelectorAll('.vehicle-extra').forEach(function(el) {
        el.style.display = 'none';
    });

    // ── Kilométrage field: show only for "entretien" and "assurance" ──
    var opType  = document.getElementById('op-type');
    var kmGroup = document.getElementById('op-km-group');

    function toggleKmField() {
        if (!opType || !kmGroup) return;
        var opt = opType.options[opType.selectedIndex];
        // check data-nom attribute first, fall back to visible text
        var nom = ((opt && opt.getAttribute('data-nom')) || (opt && opt.textContent) || '').toLowerCase().trim();
        var show = nom.indexOf('entretien') !== -1 || nom.indexOf('assurance') !== -1;
        kmGroup.style.display = show ? '' : 'none';
    }

    if (opType) {
        opType.addEventListener('change', toggleKmField);
        toggleKmField();
    }

    // ── AJAX form submission ──
    var form       = document.getElementById('add-op-form');
    var submitBtn  = document.getElementById('op-submit-btn');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!form.checkValidity()) { form.reportValidity(); return; }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Enregistrement…';

            var fd = new FormData(form);

            fetch('actions/add_operation.php', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Enregistrer';

                if (data.success) {
                    showToast('💰', 'Dépense enregistrée', data.montant + ' MAD — ' + data.type + ' · ' + data.vehicle, 'success');
                    form.reset();
                    // Reset date to today after reset
                    var dateInput = document.getElementById('op-date');
                    if (dateInput) dateInput.value = new Date().toISOString().slice(0, 10);
                    toggleKmField();
                } else {
                    showToast('❌', 'Erreur', data.error || 'Une erreur est survenue', 'error');
                }
            })
            .catch(function() {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Enregistrer';
                showToast('❌', 'Erreur', 'Impossible d\'envoyer la requête', 'error');
            });
        });
    }
});

function showSubscribeContact(plan) {
    showToast('📩', 'Souscrire au plan ' + plan,
        'Contactez-nous pour activer votre abonnement : contact@carmaintenance.ma',
        'success');
}

function showToast(icon, title, message, type) {
    var container = document.getElementById('toast-container');
    if (!container) return;
    var toast = document.createElement('div');
    toast.className = 'toast ' + (type === 'error' ? 'toast-error' : 'toast-success');
    toast.innerHTML =
        '<span class="toast-icon">' + icon + '</span>' +
        '<div class="toast-body">' +
            '<div class="toast-title">' + title + '</div>' +
            '<div class="toast-message">' + message + '</div>' +
        '</div>' +
        '<button class="toast-close" onclick="this.parentElement.classList.add(\'toast-exit\');setTimeout(function(){this.remove()}.bind(this.parentElement),300)">×</button>' +
        '<div class="toast-progress"></div>';
    container.appendChild(toast);
    setTimeout(function() {
        if (toast.parentElement) {
            toast.classList.add('toast-exit');
            setTimeout(function() { if (toast.parentElement) toast.remove(); }, 300);
        }
    }, 4000);
}
