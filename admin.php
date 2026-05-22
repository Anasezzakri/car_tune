<?php
require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$admin_name = $_SESSION['nom_complet'];

// 1. Fetch Stats Overview
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalVehicles = $pdo->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
$totalOperations = $pdo->query("SELECT COUNT(*) FROM operations")->fetchColumn();


// 2. Fetch Users Lists
$users = $pdo->query("
    SELECT u.*, (SELECT COUNT(*) FROM vehicles v WHERE v.user_id = u.user_id) as total_vehicles
    FROM users u ORDER BY u.date_inscription DESC
")->fetchAll();

// 3. Fetch Vehicles List
$vehicles = $pdo->query("
    SELECT v.*, u.nom_complet as proprietaire 
    FROM vehicles v 
    JOIN users u ON v.user_id = u.user_id 
    ORDER BY v.date_ajout DESC
")->fetchAll();

// 4. Fetch Operations List
$operations = $pdo->query("
    SELECT o.*, u.nom_complet, v.marque, v.modele, t.nom_type 
    FROM operations o
    JOIN users u ON o.user_id = u.user_id
    JOIN vehicles v ON o.vehicle_id = v.vehicle_id
    LEFT JOIN types_operations t ON o.type_id = t.type_id
    ORDER BY o.date_operation DESC LIMIT 50
")->fetchAll();

// 5. Fetch Activity Logs
$logs = $pdo->query("
    SELECT l.*, u.nom_complet
    FROM logs_activite l
    LEFT JOIN users u ON l.user_id = u.user_id
    ORDER BY l.date_action DESC LIMIT 50
")->fetchAll();

// 6. Évolution des inscriptions (12 derniers mois)
$inscriptionsRaw = $pdo->query("
    SELECT DATE_FORMAT(date_inscription, '%Y-%m') AS mois_key,
           DATE_FORMAT(date_inscription, '%b %Y')  AS mois_label,
           COUNT(*) AS nb
    FROM users
    WHERE date_inscription >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY mois_key
    ORDER BY mois_key ASC
")->fetchAll();

// 7. Revenus mensuels (12 derniers mois)
$revenusRaw = $pdo->query("
    SELECT DATE_FORMAT(date_operation, '%Y-%m') AS mois_key,
           DATE_FORMAT(date_operation, '%b %Y')  AS mois_label,
           SUM(montant) AS total,
           COUNT(*) AS nb_ops
    FROM operations
    WHERE date_operation >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY mois_key
    ORDER BY mois_key ASC
")->fetchAll();

// Build full 12-month arrays
$frMonthsShort = ['','Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
$statsMonths = [];
for ($i = 11; $i >= 0; $i--) {
    $key   = date('Y-m', strtotime("-$i months"));
    $label = $frMonthsShort[(int)date('n', strtotime("-$i months"))] . ' ' . date('y', strtotime("-$i months"));
    $statsMonths[$key] = ['label' => $label, 'inscriptions' => 0, 'revenu' => 0, 'nb_ops' => 0];
}
foreach ($inscriptionsRaw as $r) { if (isset($statsMonths[$r['mois_key']])) $statsMonths[$r['mois_key']]['inscriptions'] = (int)$r['nb']; }
foreach ($revenusRaw as $r)      { if (isset($statsMonths[$r['mois_key']])) { $statsMonths[$r['mois_key']]['revenu'] = (float)$r['total']; $statsMonths[$r['mois_key']]['nb_ops'] = (int)$r['nb_ops']; } }
$maxInscriptions = max(1, max(array_column($statsMonths, 'inscriptions')));
$maxRevenu       = max(1, max(array_column($statsMonths, 'revenu')));

function timeElapsedString($datetime, $full = false)
{
    if (!$datetime)
        return "inconnu";
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'an',
        'm' => 'mois',
        'w' => 'semaine',
        'd' => 'jour',
        'h' => 'heure',
        'i' => 'minute',
        's' => 'seconde',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 && $v !== 'mois' ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full)
        $string = array_slice($string, 0, 1);
    return $string ? 'Il y a ' . implode(', ', $string) : 'À l\'instant';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - CarMaintenance</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css?v=<?= time() ?>">
    <link rel="stylesheet" href="notifications.css?v=<?= time() ?>">
</head>

<body>
    <div class="admin-header">
        <div class="admin-logo" onclick="window.location.href='index.php'" style="cursor: pointer;">
            <img src="assets/logo.png" alt="Logo" onerror="this.style.display='none'">
            <span>🛡️ Super Admin</span>
        </div>
        <div class="admin-user">
            <span>Admin: <strong>
                    <?= htmlspecialchars($admin_name) ?>
                </strong></span>
            <!-- Notification Bell -->
            <div class="notif-bell-container">
                <button class="notif-bell-btn" id="notif-bell" title="Notifications">
                    <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="notif-badge" id="notif-badge">0</span>
                </button>
                <div class="notif-overlay" id="notif-overlay"></div>
                <div class="notif-dropdown" id="notif-dropdown">
                    <div class="notif-dropdown-header">
                        <h3>🔔 Notifications</h3>
                        <button class="notif-mark-all" id="notif-mark-all">Tout lire</button>
                    </div>
                    <div class="notif-list" id="notif-list"></div>
                </div>
            </div>
            <button class="btn-logout" onclick="logout()">Déconnexion</button>
        </div>
    </div>

    <div class="admin-nav">
        <button class="btn-home" onclick="window.location.href='index.php'">
            ← Retour à l'accueil
        </button>
    </div>

    <div class="admin-container">
        <div class="stats-overview">
            <div class="stat-card users">
                <h3>Utilisateurs Totaux</h3>
                <div class="stat-value">
                    <?= number_format($totalUsers, 0, ',', ' ') ?>
                </div>
            </div>
            <div class="stat-card vehicles">
                <h3>Véhicules Enregistrés</h3>
                <div class="stat-value">
                    <?= number_format($totalVehicles, 0, ',', ' ') ?>
                </div>
            </div>
            <div class="stat-card operations">
                <h3>Opérations Totales</h3>
                <div class="stat-value">
                    <?= number_format($totalOperations, 0, ',', ' ') ?>
                </div>
            </div>

        </div>

        <!-- NAVIGATION BLASST TA7ROKAT -->
        <div class="admin-tabs">
            <button class="tab-btn active" onclick="showTab('users')">Utilisateurs</button>
            <button class="tab-btn" onclick="showTab('vehicles')">Véhicules</button>
            <button class="tab-btn" onclick="showTab('operations')">Opérations</button>
            <button class="tab-btn" onclick="showTab('stats')">Statistiques</button>
            <button class="tab-btn" onclick="showTab('logs')">Logs</button>
        </div>

        <!-- KHASS GHER B UTILISATEURS -->
        <div id="tab-users" class="tab-content active">
            <div class="data-table">
                <div class="table-header">
                    <h2>Liste des Utilisateurs</h2>
                    <div class="search-box">
                        <input type="text" class="search-input" placeholder="🔍 Rechercher...">
                    </div>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Pays</th>
                            <th>Véhicules</th>
                            <th>Statut</th>
                            <th>Inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>#
                                    <?= str_pad($u['user_id'], 3, '0', STR_PAD_LEFT) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($u['nom_complet']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($u['email']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($u['pays'] ?? 'Maroc') ?>
                                </td>
                                <td>
                                    <?= $u['total_vehicles'] ?>
                                </td>
                                <td><span class="badge <?= $u['statut'] === 'actif' ? 'active' : '' ?>">
                                        <?= htmlspecialchars(ucfirst($u['statut'])) ?>
                                    </span></td>
                                <td>
                                    <?= date('d M Y', strtotime($u['date_inscription'])) ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-action btn-view" onclick="viewUser(this)"
                                            data-id="<?= $u['user_id'] ?>"
                                            data-nom="<?= htmlspecialchars($u['nom_complet']) ?>"
                                            data-email="<?= htmlspecialchars($u['email']) ?>"
                                            data-tel="<?= htmlspecialchars($u['telephone'] ?? '—') ?>"
                                            data-ville="<?= htmlspecialchars($u['ville'] ?? '—') ?>"
                                            data-pays="<?= htmlspecialchars($u['pays'] ?? 'Maroc') ?>"
                                            data-role="<?= htmlspecialchars($u['role'] ?? 'user') ?>"
                                            data-statut="<?= htmlspecialchars($u['statut'] ?? 'actif') ?>"
                                            data-inscription="<?= date('d M Y', strtotime($u['date_inscription'])) ?>"
                                            data-vehicles="<?= $u['total_vehicles'] ?>"
                                            data-avatar="<?= htmlspecialchars($u['avatar'] ?? '') ?>">Voir</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TOUTE INFO B L7DID -->
        <div id="tab-vehicles" class="tab-content">
            <div class="data-table">
                <div class="table-header">
                    <h2>Liste des Véhicules</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Propriétaire</th>
                            <th>Marque</th>
                            <th>Modèle</th>
                            <th>Année</th>
                            <th>Immatriculation</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vehicles as $v): ?>
                            <tr>
                                <td>#V
                                    <?= str_pad($v['vehicle_id'], 3, '0', STR_PAD_LEFT) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($v['proprietaire']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($v['marque']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($v['modele']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($v['annee']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($v['immatriculation']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($v['type_carburant']) ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-action btn-view" onclick="viewVehicle(this)"
                                            data-id="<?= $v['vehicle_id'] ?>"
                                            data-marque="<?= htmlspecialchars($v['marque']) ?>"
                                            data-modele="<?= htmlspecialchars($v['modele']) ?>"
                                            data-annee="<?= htmlspecialchars($v['annee']) ?>"
                                            data-immat="<?= htmlspecialchars($v['immatriculation']) ?>"
                                            data-carburant="<?= htmlspecialchars($v['type_carburant']) ?>"
                                            data-km="<?= number_format($v['kilometrage_actuel'] ?? 0, 0, ',', ' ') ?>"
                                            data-proprietaire="<?= htmlspecialchars($v['proprietaire']) ?>"
                                            data-statut="<?= htmlspecialchars($v['statut'] ?? 'actif') ?>"
                                            data-ajout="<?= date('d M Y', strtotime($v['date_ajout'])) ?>"
                                            data-photo="<?= htmlspecialchars($v['photo'] ?? '') ?>">Voir</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BLASST L3AMALIAT  -->
        <div id="tab-operations" class="tab-content">
            <div class="data-table">
                <div class="table-header">
                    <h2>Dernières Opérations</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Utilisateur</th>
                            <th>Véhicule</th>
                            <th>Type</th>
                            <th>Montant</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($operations as $op): ?>
                            <tr>
                                <td>#OP
                                    <?= str_pad($op['operation_id'], 3, '0', STR_PAD_LEFT) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($op['nom_complet']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($op['marque'] . ' ' . $op['modele']) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($op['nom_type'] ?? 'Dépense') ?>
                                </td>
                                <td>
                                    <?= number_format($op['montant'], 2, ',', ' ') ?>
                                    <?= htmlspecialchars($op['devise'] ?? 'MAD') ?>
                                </td>
                                <td>
                                    <?= date('d M Y', strtotime($op['date_operation'])) ?>
                                </td>
                                <td><span class="badge <?= $op['statut'] === 'validé' ? 'active' : '' ?>">
                                        <?= htmlspecialchars(ucfirst($op['statut'])) ?>
                                    </span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ONGLET STATISTIQUES -->
        <div id="tab-stats" class="tab-content">
            <div class="charts-container">

                <!-- Évolution des inscriptions -->
                <div class="chart-card">
                    <h3>📈 Évolution des Inscriptions</h3>
                    <div class="chart-bar-wrap">
                        <?php foreach ($statsMonths as $m): ?>
                        <?php $pct = $maxInscriptions > 0 ? round($m['inscriptions'] / $maxInscriptions * 100) : 0; ?>
                        <div class="chart-col">
                            <div class="chart-bar-track">
                                <div class="chart-bar inscrip-bar" style="height:<?= $pct ?>%" title="<?= $m['inscriptions'] ?> inscription(s)">
                                    <?php if ($m['inscriptions'] > 0): ?><span class="chart-bar-val"><?= $m['inscriptions'] ?></span><?php endif; ?>
                                </div>
                            </div>
                            <div class="chart-col-label"><?= htmlspecialchars($m['label']) ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Revenus mensuels -->
                <div class="chart-card">
                    <h3>💰 Revenus Mensuels</h3>
                    <div class="chart-bar-wrap">
                        <?php foreach ($statsMonths as $m): ?>
                        <?php $pct = $maxRevenu > 0 ? round($m['revenu'] / $maxRevenu * 100) : 0; ?>
                        <div class="chart-col">
                            <div class="chart-bar-track">
                                <div class="chart-bar revenu-bar" style="height:<?= $pct ?>%" title="<?= number_format($m['revenu'], 0, ',', ' ') ?> MAD · <?= $m['nb_ops'] ?> op.">
                                    <?php if ($m['revenu'] > 0): ?><span class="chart-bar-val"><?= $m['revenu'] >= 1000 ? round($m['revenu']/1000, 1).'k' : (int)$m['revenu'] ?></span><?php endif; ?>
                                </div>
                            </div>
                            <div class="chart-col-label"><?= htmlspecialchars($m['label']) ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- BLASST L3AMALIAT JDAD -->
        <div id="tab-logs" class="tab-content">
            <div class="data-table">
                <div class="table-header">
                    <h2>📝 Journal d'Activité</h2>
                    <a href="actions/download_logs.php" class="btn-download-logs" title="Télécharger les logs en CSV">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Télécharger CSV
                    </a>
                </div>
                <div style="padding: 20px;">
                    <?php if (count($logs) > 0): ?>
                        <?php foreach ($logs as $log): ?>
                            <div class="log-item">
                                <div class="log-time">
                                    <?= timeElapsedString($log['date_action']) ?>
                                </div>
                                <div class="log-message">
                                    <?= htmlspecialchars('👤 ' . ($log['nom_complet'] ?? 'Système') . ' - ' . $log['action'] . ' : ' . $log['description']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align: center; color: #666;">Aucun log trouvé.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <!-- Modal Utilisateur -->
    <div class="admin-modal-overlay" id="user-modal-overlay" onclick="if(event.target===this)closeAdminModal('user-modal-overlay')">
        <div class="admin-modal">
            <button class="admin-modal-close" onclick="closeAdminModal('user-modal-overlay')">×</button>
            <div class="admin-modal-header">
                <div class="admin-modal-avatar" id="um-avatar"></div>
                <div>
                    <div class="admin-modal-title" id="um-nom"></div>
                    <div class="admin-modal-subtitle" id="um-role"></div>
                </div>
            </div>
            <div class="admin-modal-rows">
                <div class="admin-modal-row"><span>Email</span><span id="um-email"></span></div>
                <div class="admin-modal-row"><span>Téléphone</span><span id="um-tel"></span></div>
                <div class="admin-modal-row"><span>Ville</span><span id="um-ville"></span></div>
                <div class="admin-modal-row"><span>Pays</span><span id="um-pays"></span></div>
                <div class="admin-modal-row"><span>Statut</span><span id="um-statut"></span></div>
                <div class="admin-modal-row"><span>Inscription</span><span id="um-inscription"></span></div>
                <div class="admin-modal-row"><span>Véhicules</span><span id="um-vehicles"></span></div>
            </div>
        </div>
    </div>

    <!-- Modal Véhicule -->
    <div class="admin-modal-overlay" id="vehicle-modal-overlay" onclick="if(event.target===this)closeAdminModal('vehicle-modal-overlay')">
        <div class="admin-modal">
            <button class="admin-modal-close" onclick="closeAdminModal('vehicle-modal-overlay')">×</button>
            <div class="admin-modal-header">
                <div class="admin-modal-avatar vehicle-avatar" id="vm-photo"></div>
                <div>
                    <div class="admin-modal-title" id="vm-nom"></div>
                    <div class="admin-modal-subtitle" id="vm-immat"></div>
                </div>
            </div>
            <div class="admin-modal-rows">
                <div class="admin-modal-row"><span>Propriétaire</span><span id="vm-proprietaire"></span></div>
                <div class="admin-modal-row"><span>Année</span><span id="vm-annee"></span></div>
                <div class="admin-modal-row"><span>Carburant</span><span id="vm-carburant"></span></div>
                <div class="admin-modal-row"><span>Kilométrage</span><span id="vm-km"></span></div>
                <div class="admin-modal-row"><span>Statut</span><span id="vm-statut"></span></div>
                <div class="admin-modal-row"><span>Date d'ajout</span><span id="vm-ajout"></span></div>
            </div>
        </div>
    </div>

    <script src="notifications.js?v=<?= time() ?>"></script>
    <script>
        function showTab(tabName) {
            const contents = document.querySelectorAll('.tab-content');
            const btns = document.querySelectorAll('.tab-btn');

            contents.forEach(content => content.classList.remove('active'));
            btns.forEach(btn => btn.classList.remove('active'));

            document.getElementById('tab-' + tabName).classList.add('active');
            event.currentTarget.classList.add('active');
        }

        function logout() {
            if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                window.location.href = 'logout.php';
            }
        }

        function d(id) { return document.getElementById(id); }

        function closeAdminModal(id) {
            d(id).classList.remove('open');
        }

        function viewUser(btn) {
            var nom    = btn.getAttribute('data-nom');
            var avatar = btn.getAttribute('data-avatar');
            var role   = btn.getAttribute('data-role');
            var statut = btn.getAttribute('data-statut');

            // Avatar
            var avatarEl = d('um-avatar');
            if (avatar) {
                avatarEl.innerHTML = '<img src="' + avatar + '" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">';
            } else {
                avatarEl.textContent = nom.charAt(0).toUpperCase();
            }

            d('um-nom').textContent         = nom;
            d('um-role').textContent        = role === 'admin' ? '👑 Administrateur' : '👤 Utilisateur';
            d('um-email').textContent       = btn.getAttribute('data-email');
            d('um-tel').textContent         = btn.getAttribute('data-tel');
            d('um-ville').textContent       = btn.getAttribute('data-ville');
            d('um-pays').textContent        = btn.getAttribute('data-pays');
            d('um-inscription').textContent = btn.getAttribute('data-inscription');
            d('um-vehicles').textContent    = btn.getAttribute('data-vehicles') + ' véhicule(s)';

            var statutEl = d('um-statut');
            statutEl.textContent = statut.charAt(0).toUpperCase() + statut.slice(1);
            statutEl.className   = 'admin-modal-badge ' + (statut === 'actif' ? 'badge-active' : 'badge-inactive');

            d('user-modal-overlay').classList.add('open');
        }

        function viewVehicle(btn) {
            var marque = btn.getAttribute('data-marque');
            var modele = btn.getAttribute('data-modele');
            var photo  = btn.getAttribute('data-photo');
            var statut = btn.getAttribute('data-statut');

            var photoEl = d('vm-photo');
            if (photo) {
                photoEl.innerHTML = '<img src="' + photo + '" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">';
            } else {
                photoEl.textContent = '🚗';
            }

            d('vm-nom').textContent         = marque + ' ' + modele;
            d('vm-immat').textContent       = btn.getAttribute('data-immat');
            d('vm-proprietaire').textContent= btn.getAttribute('data-proprietaire');
            d('vm-annee').textContent       = btn.getAttribute('data-annee');
            d('vm-carburant').textContent   = btn.getAttribute('data-carburant');
            d('vm-km').textContent          = btn.getAttribute('data-km') + ' km';
            d('vm-ajout').textContent       = btn.getAttribute('data-ajout');

            var statutEl = d('vm-statut');
            statutEl.textContent = statut.charAt(0).toUpperCase() + statut.slice(1);
            statutEl.className   = 'admin-modal-badge ' + (statut === 'actif' ? 'badge-active' : 'badge-inactive');

            d('vehicle-modal-overlay').classList.add('open');
        }
    </script>
</body>

</html>