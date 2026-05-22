<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$stmtUser = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch();

// Get user's vehicles
$stmtVehicles = $pdo->prepare("SELECT * FROM vehicles WHERE user_id = ? AND statut != 'archivé'");
$stmtVehicles->execute([$user_id]);
$vehicles = $stmtVehicles->fetchAll();

// Get the user's first/primary vehicle for the dashboard context
$primaryVehicle = count($vehicles) > 0 ? $vehicles[0] : null;

// Get user's recent operations (expense history) with vehicle info
$stmtOps = $pdo->prepare("
    SELECT o.*, t.nom_type, t.icone, v.marque, v.modele, v.immatriculation AS vehicle_immat
    FROM operations o 
    LEFT JOIN types_operations t ON o.type_id = t.type_id 
    LEFT JOIN vehicles v ON o.vehicle_id = v.vehicle_id
    WHERE o.user_id = ? 
    ORDER BY o.date_operation DESC LIMIT 20
");
$stmtOps->execute([$user_id]);
$operations = $stmtOps->fetchAll();

// Get total expenses this month
$stmtSum = $pdo->prepare("SELECT SUM(montant) as total FROM operations WHERE user_id = ? AND MONTH(date_operation) = MONTH(CURRENT_DATE()) AND YEAR(date_operation) = YEAR(CURRENT_DATE())");
$stmtSum->execute([$user_id]);
$totalMonth = $stmtSum->fetchColumn() ?: 0;

// All types of operations for the Add form
$stmtTypes = $pdo->query("SELECT * FROM types_operations ORDER BY nom_type");
$operationTypes = $stmtTypes->fetchAll();

// Monthly breakdown for reports (last 6 months)
$monthlyStats = [];
try {
    $stmtMonthly = $pdo->prepare("
        SELECT DATE_FORMAT(date_operation, '%Y-%m') AS mois_key,
               DATE_FORMAT(date_operation, '%M %Y') AS mois_label,
               SUM(montant) AS total,
               COUNT(*) AS nb_ops
        FROM operations
        WHERE user_id = ?
        GROUP BY DATE_FORMAT(date_operation, '%Y-%m')
        ORDER BY mois_key DESC
        LIMIT 6
    ");
    $stmtMonthly->execute([$user_id]);
    $monthlyStats = $stmtMonthly->fetchAll();
} catch (PDOException $e) { $monthlyStats = []; }

// Get upcoming reminders for dashboard
$dashboardRappels = [];
try {
    $stmtRappels = $pdo->prepare("
        SELECT r.rappel_id, r.titre, r.priorite, r.date_cible, r.type_rappel,
               v.marque, v.modele,
               DATEDIFF(r.date_cible, CURDATE()) AS jours_restants
        FROM rappels r
        JOIN vehicles v ON r.vehicle_id = v.vehicle_id
        WHERE r.user_id = ? AND r.statut = 'actif' AND r.date_cible IS NOT NULL
        ORDER BY r.date_cible ASC
        LIMIT 4
    ");
    $stmtRappels->execute([$user_id]);
    $dashboardRappels = $stmtRappels->fetchAll();
} catch (PDOException $e) {
    $dashboardRappels = [];
}

// Check subscription status
$hasSubscription = false;
$currentSubscription = null;
try {
    $stmtSub = $pdo->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND statut = 'active' AND date_fin >= CURDATE() ORDER BY date_fin DESC LIMIT 1");
    $stmtSub->execute([$user_id]);
    $currentSubscription = $stmtSub->fetch();
    $hasSubscription = ($currentSubscription !== false);
} catch (PDOException $e) {
    // Table might not exist yet
    $hasSubscription = false;
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarMaintenance</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="subscription.css?v=<?= time() ?>">
    <link rel="stylesheet" href="notifications.css?v=<?= time() ?>">
</head>

<body>
    <div class="container">

        <header>
            <div class="logo" onclick="showPage('dashboard')">
                <img src="assets/logo.png" alt="CarMaintenance Logo" class="logo-icon"
                    onerror="this.style.display='none'">
                <span>CarMaintenance</span>
            </div>
            <div class="header-actions">
                <!-- Theme Toggle -->
                <button class="theme-toggle-btn" id="theme-toggle-btn" onclick="toggleTheme()" title="Changer le thème">
                    <svg class="theme-icon theme-icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="theme-icon theme-icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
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
                <div class="user-avatar" onclick="showPage('profile')" style="cursor:pointer; overflow:hidden;" title="Mon Profil">
                    <?php if(!empty($user['avatar'])): ?>
                        <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" style="width:100%; height:100%; object-fit:cover;">
                    <?php else: ?>
                        <?= htmlspecialchars(strtoupper(substr($user['nom_complet'], 0, 1))) ?>
                    <?php endif; ?>
                </div>
                <a href="logout.php" class="btn-logout">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Déconnexion
                </a>
            </div>
        </header>


        <div class="top-nav">
            <button class="nav-btn active" onclick="showPage('dashboard')">
                <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
                <span>Accueil</span>
            </button>
            <button class="nav-btn" onclick="showPage('add')">
                <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg></span>
                <span>Ajouter</span>
            </button>
            <button class="nav-btn" onclick="showPage('history')">
                <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
                <span>Historique</span>
            </button>
            <button class="nav-btn" onclick="showPage('reports')">
                <span class="nav-icon"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></span>
                <span>Rapports</span>
            </button>
            <button class="nav-btn" onclick="showPage('profile')">
                <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                <span>Profil</span>
            </button>
            <button class="nav-btn" onclick="showPage('subscription')">
                <span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></span>
                <span>Abonnement</span>
            </button>
            <button class="nav-btn" onclick="showPage('rappels')">
                <span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/><line x1="12" y1="2" x2="12" y2="4"/></svg></span>
                <span>Rappels</span>
            </button>
        </div>

        <div class="content">
            <!-- ACCUEIL -->
            <div class="page active" id="dashboard">
                <?php if (count($vehicles) > 0): ?>
                    <!-- Résumé compact -->
                    <div class="dashboard-summary">
                        <div class="summary-item">
                            <span class="summary-icon">🚗</span>
                            <span class="summary-value"><?= count($vehicles) ?></span>
                            <span class="summary-label">Véhicules</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-icon">💰</span>
                            <span class="summary-value"><?= number_format($totalMonth, 0, ',', ' ') ?></span>
                            <span class="summary-label">MAD ce mois</span>
                        </div>
                    </div>

                    <!-- Prochains rappels -->
                    <div class="dash-rappels-section">
                        <div class="dash-rappels-header">
                            <span class="dash-rappels-title">🔔 Prochains rappels</span>
                            <button class="dash-rappels-link" onclick="showPage('rappels')">Voir tous →</button>
                        </div>
                        <?php if (count($dashboardRappels) > 0): ?>
                            <div class="dash-rappels-list">
                            <?php foreach ($dashboardRappels as $r):
                                $jours = (int)$r['jours_restants'];
                                $absJours = abs($jours);
                                $dateFmt  = date('d/m/Y', strtotime($r['date_cible']));
                                if ($jours < 0)       $badge = "<span class=\"dash-badge-overdue\">Retard {$absJours}j</span>";
                                elseif ($jours <= 7)  $badge = "<span class=\"dash-badge-soon\">Dans {$jours}j</span>";
                                else                  $badge = "<span class=\"dash-badge-ok\">{$dateFmt}</span>";
                            ?>
                                <div class="dash-rappel-row">
                                    <div class="dash-rappel-bar <?= htmlspecialchars($r['priorite']) ?>"></div>
                                    <div class="dash-rappel-info">
                                        <span class="dash-rappel-titre"><?= htmlspecialchars($r['titre']) ?></span>
                                        <span class="dash-rappel-vehicle"><?= htmlspecialchars($r['marque'] . ' ' . $r['modele']) ?></span>
                                    </div>
                                    <div class="dash-rappel-right">
                                        <?= $badge ?>
                                        <button class="dash-rappel-edit" title="Modifier la date" onclick="showPage('rappels')">✏️</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="dash-rappels-empty">
                                Aucun rappel à venir —
                                <button class="dash-rappels-link" onclick="showPage('rappels')">en créer un</button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Liste des véhicules -->
                    <?php foreach ($vehicles as $vIndex => $v): ?>
                        <?php
                            $stmtVehicleSum = $pdo->prepare("SELECT SUM(montant) as total FROM operations WHERE user_id = ? AND vehicle_id = ? AND MONTH(date_operation) = MONTH(CURRENT_DATE()) AND YEAR(date_operation) = YEAR(CURRENT_DATE())");
                            $stmtVehicleSum->execute([$user_id, $v['vehicle_id']]);
                            $vehicleMonthTotal = $stmtVehicleSum->fetchColumn() ?: 0;
                        ?>
                        <div class="dashboard-vehicle-card <?= $vIndex >= 3 ? 'vehicle-extra' : '' ?>" data-vehicle-list="dashboard">
                            <div class="dv-header">
                                <?php if(!empty($v['photo'])): ?>
                                    <img src="<?= htmlspecialchars($v['photo']) ?>" alt="" class="dv-photo">
                                <?php else: ?>
                                    <div class="dv-icon">🚗</div>
                                <?php endif; ?>
                                <div class="dv-info">
                                    <div class="dv-name"><?= htmlspecialchars($v['marque'] . ' ' . $v['modele'] . ' ' . $v['annee']) ?></div>
                                    <div class="dv-plate"><?= htmlspecialchars($v['immatriculation']) ?></div>
                                </div>
                            </div>
                            <div class="dv-stats">
                                <div class="dv-stat">
                                    <span class="dv-stat-val"><?= number_format($v['kilometrage_actuel'], 0, ',', ' ') ?></span>
                                    <span class="dv-stat-lbl">km</span>
                                </div>
                                <div class="dv-stat">
                                    <span class="dv-stat-val"><?= htmlspecialchars($v['consommation_moyenne'] ?? '--') ?></span>
                                    <span class="dv-stat-lbl">L/100km</span>
                                </div>
                                <div class="dv-stat">
                                    <span class="dv-stat-val"><?= number_format($vehicleMonthTotal, 0, ',', ' ') ?></span>
                                    <span class="dv-stat-lbl">MAD/mois</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (count($vehicles) > 3): ?>
                        <button class="btn-show-all" onclick="toggleVehicles('dashboard', this)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                            Voir tout (<?= count($vehicles) ?> véhicules)
                        </button>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="vehicle-card" style="text-align:center; padding:40px;">
                        <h2 style="color:var(--gray-600); margin-bottom:15px;">Aucun véhicule enregistré</h2>
                        <button class="btn btn-primary" onclick="showPage('profile')" style="width:auto;">+ Ajouter un véhicule</button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- CH7AL KHSSRTI  -->
            <div class="page" id="add">
                <div class="vehicle-card">
                    <h2>Ajouter une dépense</h2>

                    <form id="add-op-form">
                        <div class="form-group">
                            <label>Véhicule</label>
                            <select id="op-vehicle" name="vehicle_id" required>
                                <?php foreach ($vehicles as $v): ?>
                                    <option value="<?= $v['vehicle_id'] ?>">
                                        <?= htmlspecialchars($v['marque'] . ' ' . $v['modele'] . ' (' . $v['immatriculation'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Type</label>
                            <select id="op-type" name="type_id" required>
                                <?php foreach ($operationTypes as $type): ?>
                                    <option value="<?= $type['type_id'] ?>" data-nom="<?= htmlspecialchars(mb_strtolower(trim($type['nom_type']), 'UTF-8')) ?>"><?= htmlspecialchars($type['icone'] . ' ' . $type['nom_type']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Montant (MAD)</label>
                            <input type="number" id="op-montant" name="montant" step="0.01" min="0" placeholder="0.00" required>
                        </div>

                        <div class="form-group" id="op-km-group" style="display:none;">
                            <label>Kilométrage actuel</label>
                            <input type="number" id="op-km" name="kilometrage" min="0"
                                placeholder="<?= $primaryVehicle ? $primaryVehicle['kilometrage_actuel'] : '45230' ?>">
                        </div>

                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" id="op-date" name="date_operation" required value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="form-group">
                            <label>Notes</label>
                            <input type="text" id="op-notes" name="notes" placeholder="Détails optionnels">
                        </div>

                        <button type="submit" class="btn btn-submit" id="op-submit-btn">Enregistrer</button>
                    </form>
                </div>
            </div>

            <!-- HISTORIQUE -->
            <div class="page" id="history">
                <div class="activity-list">
                    <div class="activity-title">Historique des dépenses</div>

                    <?php if (count($operations) > 0): ?>
                        <?php foreach ($operations as $op): ?>
                            <div class="activity-item">
                                <div class="activity-info">
                                    <div class="activity-type">
                                        <?= htmlspecialchars(($op['icone'] ?? '💰') . ' ' . ($op['nom_type'] ?? 'Opération')) ?>
                                    </div>
                                    <div class="activity-vehicle">
                                        🚗 <?= htmlspecialchars(($op['marque'] ?? '') . ' ' . ($op['modele'] ?? '')) ?>
                                        <?php if (!empty($op['vehicle_immat'])): ?>
                                            <span style="color:var(--accent); font-weight:600;">(<?= htmlspecialchars($op['vehicle_immat']) ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="activity-date">
                                        <?= date('d M Y', strtotime($op['date_operation'])) ?>
                                        <?= $op['kilometrage'] ? ' - ' . number_format($op['kilometrage'], 0, ',', ' ') . ' km' : '' ?>
                                    </div>
                                </div>
                                <div class="activity-cost">
                                    <?= number_format($op['montant'], 2, ',', ' ') ?>
                                    <?= htmlspecialchars($op['devise'] ?? 'MAD') ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="text-align: center; color: #666; padding: 20px;">Aucune dépense enregistrée pour le moment.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- DARIBA HHHH -->
            <div class="page" id="reports">
                <div class="vehicle-card">
                    <div class="report-top-row">
                        <h2>Rapports</h2>
                        <!-- Sélecteur d'année dynamique -->
                        <div class="report-year-nav">
                            <button class="report-year-btn" id="rep-prev-year" title="Année précédente">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                            </button>
                            <span class="report-year-label" id="rep-year-label"><?= date('Y') ?></span>
                            <button class="report-year-btn" id="rep-next-year" title="Année suivante">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Stats annuelles (dynamiques) -->
                    <div class="stats-grid" id="rep-stats">
                        <div class="stat-box">
                            <div class="stat-value" id="rep-stat-total"><?= number_format($totalMonth, 0, ',', ' ') ?></div>
                            <div class="stat-label">Total annuel (MAD)</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-value" id="rep-stat-count"><?= count($operations) ?></div>
                            <div class="stat-label">Dépenses cette année</div>
                        </div>
                    </div>

                    <!-- Grille mensuelle (dynamique) -->
                    <div class="report-monthly-section">
                        <h3 class="report-section-title">Récapitulatif par mois</h3>
                        <div id="rep-months-grid">
                            <div class="rep-loading">Chargement…</div>
                        </div>
                    </div>

                    <!-- Dépenses groupées par date (dynamique) -->
                    <div class="comparison-section">
                        <h3 class="report-section-title">Dépenses de l'année</h3>
                        <div id="rep-days-list">
                            <div class="rep-loading">Chargement…</div>
                        </div>
                    </div>
                </div>
            </div>

            <!--  PROFIL -->
            <div class="page" id="profile">
                <div class="vehicle-card">
                    <h2>Profil</h2>

                    <div class="profile-header">
                        <div class="profile-avatar" style="overflow:hidden;">
                            <?php if(!empty($user['avatar'])): ?>
                                <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" style="width:100%; height:100%; object-fit:cover;">
                            <?php else: ?>
                                <?= htmlspecialchars(strtoupper(substr($user['nom_complet'], 0, 1))) ?>
                            <?php endif; ?>
                        </div>
                        <h3>
                            <?= htmlspecialchars($user['nom_complet']) ?>
                        </h3>
                        <p>
                            <?= htmlspecialchars($user['email']) ?>
                        </p>
                    </div>

                    <form action="actions/update_profile.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Photo de profil</label>
                            <input type="file" name="avatar" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label>Nom complet</label>
                            <input type="text" name="nom_complet" value="<?= htmlspecialchars($user['nom_complet']) ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" name="telephone"
                                value="<?= htmlspecialchars($user['telephone'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>Ville</label>
                            <input type="text" name="ville" value="<?= htmlspecialchars($user['ville'] ?? '') ?>">
                        </div>

                        <button type="submit" class="btn btn-submit">Enregistrer les modifications</button>
                    </form>

                    <br>
                    <h3>Changer de mot de passe</h3>
                    <form action="actions/change_password.php" method="POST">
                        <div class="form-group">
                            <input type="password" name="new_password" placeholder="Nouveau mot de passe" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                    </form>
                </div>

                <div class="vehicle-card">
                    <h3>Mes véhicules</h3>

                    <?php if (count($vehicles) > 0): ?>
                        <?php foreach ($vehicles as $vIdx => $v): ?>
                            <div class="activity-item vehicle-item <?= $vIdx >= 3 ? 'vehicle-extra' : '' ?>" data-vehicle-list="profile">
                                <div class="activity-info" style="display:flex; align-items:center; gap:15px;">
                                    <?php if(!empty($v['photo'])): ?>
                                        <img src="<?= htmlspecialchars($v['photo']) ?>" alt="Vehicule" style="width:60px; height:60px; border-radius:10px; object-fit:cover;">
                                    <?php else: ?>
                                        <div style="width:60px; height:60px; border-radius:10px; background:var(--surface); display:flex; align-items:center; justify-content:center; font-size:24px;">🚗</div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="activity-type">
                                            <?= htmlspecialchars($v['marque'] . ' ' . $v['modele'] . ' ' . $v['annee']) ?>
                                        </div>
                                        <div class="activity-date">Plaque:
                                            <?= htmlspecialchars($v['immatriculation']) ?>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-primary btn-edit"
                                    onclick="location.href='edit_vehicle.php?id=<?= $v['vehicle_id'] ?>'">Modifier</button>
                            </div>
                        <?php endforeach; ?>
                        <?php if (count($vehicles) > 3): ?>
                            <button class="btn-show-all" onclick="toggleVehicles('profile', this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                                Voir tout (<?= count($vehicles) ?> véhicules)
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <p style="text-align: center; color: #666; padding: 10px;">Aucun véhicule.</p>
                    <?php endif; ?>

                    <!-- Form to add vehicle dynamically -->
                    <div style="margin-top:20px; border-top: 1px solid #eee; padding-top: 20px;">
                        <h4>Ajouter un véhicule</h4>
                        <?php
                            $isParticulier = ($user['account_type'] === 'particulier');
                            $activeVehicleCount = 0;
                            foreach ($vehicles as $v) {
                                if (($v['statut'] ?? 'actif') === 'actif') $activeVehicleCount++;
                            }
                            $isEnterprise = ($currentSubscription && $currentSubscription['plan_type'] === 'entreprise');
                            $vehicleCount = count($vehicles);

                            if ($isParticulier) {
                                $canAddVehicle = ($activeVehicleCount < 1);
                                $blockReason = 'particulier_limit';
                            } elseif (!$hasSubscription) {
                                $canAddVehicle = false;
                                $blockReason = 'no_sub';
                            } else {
                                $canAddVehicle = $isEnterprise || $vehicleCount < 3;
                                $blockReason = 'sub_limit';
                            }
                        ?>
                        <?php if (!$canAddVehicle): ?>
                            <?php if ($blockReason === 'particulier_limit'): ?>
                                <div class="subscription-alert">
                                    <div class="alert-icon">⚠️</div>
                                    <h3>Limite atteinte (1/1 véhicule)</h3>
                                    <p>Les comptes <strong>Particulier</strong> sont limités à un seul véhicule. Passez au plan <strong>Entreprise</strong> pour gérer plusieurs véhicules.</p>
                                    <button class="btn-go-subscribe" onclick="showPage('subscription')">Passer à Entreprise</button>
                                </div>
                            <?php elseif ($blockReason === 'no_sub'): ?>
                                <div class="subscription-alert">
                                    <div class="alert-icon">🔒</div>
                                    <h3>Abonnement requis</h3>
                                    <p>Vous devez avoir un abonnement actif pour ajouter un véhicule.</p>
                                    <button class="btn-go-subscribe" onclick="showPage('subscription')">Voir les abonnements</button>
                                </div>
                            <?php else: ?>
                                <div class="subscription-alert">
                                    <div class="alert-icon">⚠️</div>
                                    <h3>Limite atteinte (<?= $vehicleCount ?>/3 véhicules)</h3>
                                    <p>Passez au plan <strong>Entreprise</strong> pour des véhicules illimités.</p>
                                    <button class="btn-go-subscribe" onclick="showPage('subscription')">Passer à Entreprise</button>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if ($isParticulier): ?>
                                <p style="text-align:center; color: var(--gray-600); font-size:13px; margin-bottom:15px;">
                                    Compte Particulier — 1 véhicule autorisé
                                </p>
                            <?php elseif (!$isEnterprise): ?>
                                <p style="text-align:center; color: var(--gray-600); font-size:13px; margin-bottom:15px;">
                                    <?= $vehicleCount ?>/3 véhicules utilisés
                                </p>
                            <?php endif; ?>
                        <form action="actions/add_vehicle.php" method="POST" enctype="multipart/form-data">
                            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <div class="form-group" style="grid-column: span 2;">
                                    <label>Photo du véhicule</label>
                                    <input type="file" name="photo" accept="image/*">
                                </div>
                                <div class="form-group">
                                    <input type="text" name="marque" placeholder="Marque (ex: Toyota)" required>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="modele" placeholder="Modèle (ex: Corolla)" required>
                                </div>
                                <div class="form-group">
                                    <input type="number" name="annee" placeholder="Année (ex: 2020)" required>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="immatriculation"
                                        placeholder="Immatriculation (ex: 12345-A-67)" required>
                                </div>
                                <div class="form-group">
                                    <select name="type_carburant" required>
                                        <option value="Essence">Essence</option>
                                        <option value="Diesel">Diesel</option>
                                        <option value="Hybride">Hybride</option>
                                        <option value="Électrique">Électrique</option>
                                        <option value="GPL">GPL</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input type="number" name="kilometrage" placeholder="Kilométrage actuel" required>
                                </div>
                            </div>
                            <button type="submit" class="btn-add-vehicle">+ Enregistrer le véhicule</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ABONNEMENT -->
            <div class="page" id="subscription">

                <!-- Statut actif -->
                <?php if ($hasSubscription): ?>
                <div class="sub-active-banner">
                    <div class="sub-active-left">
                        <span class="sub-active-dot"></span>
                        <div>
                            <div class="sub-active-title">Abonnement actif — Plan <?= htmlspecialchars(ucfirst($currentSubscription['plan_type'])) ?></div>
                            <div class="sub-active-exp">Expire le <?= date('d/m/Y', strtotime($currentSubscription['date_fin'])) ?></div>
                        </div>
                    </div>
                    <div class="sub-active-detail">
                        <span><?= date('d M Y', strtotime($currentSubscription['date_debut'])) ?></span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        <span><?= date('d M Y', strtotime($currentSubscription['date_fin'])) ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <!-- En-tête pricing -->
                <div class="pricing-header">
                    <h2 class="pricing-title">Choisissez votre plan</h2>
                    <p class="pricing-sub">Simple, transparent, sans surprise.</p>

                    <!-- Toggle Mensuel / Annuel -->
                    <div class="billing-toggle">
                        <button class="billing-opt active" id="bill-mensuel" onclick="setBilling('mensuel')">Mensuel</button>
                        <button class="billing-opt" id="bill-annuel" onclick="setBilling('annuel')">
                            Annuel
                            <span class="billing-save-chip">-20%</span>
                        </button>
                    </div>
                </div>

                <!-- Cartes -->
                <div class="pricing-container">

                    <!-- ESSENTIEL -->
                    <div class="pricing-card">
                        <div class="pc-tag">Gratuit</div>
                        <div class="pc-name">Essentiel</div>
                        <div class="pc-desc">Pour une gestion simple et efficace.</div>
                        <div class="pc-price-block">
                            <span class="pc-amount">0</span>
                            <span class="pc-currency">MAD</span>
                            <span class="pc-period">pour toujours</span>
                        </div>
                        <ul class="pc-features">
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Gestion complète d'<strong>1&nbsp;véhicule</strong></li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Suivi des dépenses et carburant</li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Historique des entretiens</li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Rappels de maintenance de base</li>
                        </ul>
                        <?php if (!$hasSubscription): ?>
                            <button class="pc-btn pc-btn-free" disabled>Plan actuel</button>
                        <?php else: ?>
                            <button class="pc-btn pc-btn-free" onclick="showToast('✅','Plan Gratuit','Aucun paiement requis. Votre plan gratuit sera actif à l\'expiration de votre abonnement.','success')">Passer au gratuit</button>
                        <?php endif; ?>
                    </div>

                    <!-- PREMIUM -->
                    <div class="pricing-card pc-popular">
                        <div class="pc-popular-label">Le plus populaire</div>
                        <div class="pc-tag pc-tag-blue" id="prem-tag">-20% de réduction</div>
                        <div class="pc-name">Premium</div>
                        <div class="pc-desc">La solution complète pour les passionnés.</div>
                        <div class="pc-price-block">
                            <div class="pc-crossed" id="prem-crossed">588 MAD</div>
                            <div class="pc-price-row">
                                <span class="pc-amount" id="prem-amount">490</span>
                                <div class="pc-price-right">
                                    <span class="pc-currency">MAD</span>
                                    <span class="pc-period" id="prem-period">par an</span>
                                </div>
                            </div>
                            <div class="pc-reassurance" id="prem-note">Soit seulement <strong>40 MAD par mois</strong></div>
                        </div>
                        <ul class="pc-features">
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Jusqu'à <strong>5 véhicules</strong></li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><strong id="prem-bonus">2 mois offerts</strong> inclus</li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Rapports et graphiques avancés</li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Synchronisation Cloud</li>
                        </ul>
                        <?php $isProCurrent = $hasSubscription && in_array($currentSubscription['plan_type'], ['mensuel','annuel']); ?>
                        <button class="pc-btn pc-btn-blue" <?= $isProCurrent ? 'disabled' : '' ?>
                            onclick="<?= $isProCurrent ? '' : 'showSubscribeContact(\'Premium\')' ?>">
                            <?= $isProCurrent ? 'Plan Actuel' : 'Profiter de l\'offre' ?>
                        </button>
                    </div>

                    <!-- BUSINESS -->
                    <div class="pricing-card pc-business">
                        <div class="pc-tag pc-tag-purple">Tarif dégressif</div>
                        <div class="pc-name">Business</div>
                        <div class="pc-desc">Optimisez la rentabilité de votre flotte.</div>
                        <div class="pc-price-block">
                            <div class="pc-price-row">
                                <span class="pc-amount" id="biz-amount">49</span>
                                <div class="pc-price-right">
                                    <span class="pc-currency">MAD</span>
                                    <span class="pc-period" id="biz-period">/ véhicule / mois</span>
                                </div>
                            </div>
                            <div class="pc-reassurance" id="biz-note" style="visibility:hidden;">—</div>
                        </div>
                        <ul class="pc-features">
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><strong>Véhicules illimités</strong></li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Tableau de bord gestionnaire</li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Gestion multi-conducteurs</li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><strong>Analyses de rentabilité</strong></li>
                            <li><svg class="pc-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>Support technique prioritaire</li>
                        </ul>
                        <?php $isBizCurrent = $hasSubscription && $currentSubscription['plan_type'] === 'entreprise'; ?>
                        <button class="pc-btn pc-btn-purple" <?= $isBizCurrent ? 'disabled' : '' ?>
                            onclick="<?= $isBizCurrent ? '' : 'showSubscribeContact(\'Business\')' ?>">
                            <?= $isBizCurrent ? 'Plan Actuel' : 'Contacter le service pro' ?>
                        </button>
                    </div>

                </div>
            </div>
            <!-- RAPPELS -->
            <div class="page" id="rappels">
                <div class="rappels-header">
                    <h2>🔔 Mes Rappels</h2>
                    <?php if (count($vehicles) > 0): ?>
                    <button class="btn-new-rappel" onclick="openRappelModal()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Nouveau rappel
                    </button>
                    <?php endif; ?>
                </div>
                <div id="rappels-loading" style="text-align:center;padding:40px;color:var(--gray-400);font-size:13px;">Chargement…</div>
                <div id="rappels-list" style="display:none;"></div>
                <div id="rappels-empty" style="display:none;">
                    <div class="rappels-empty">
                        <span class="rappels-empty-icon">🔔</span>
                        <div class="rappels-empty-title">Aucun rappel actif</div>
                        <div class="rappels-empty-sub">Créez un rappel pour ne jamais manquer un entretien</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal création rappel -->
    <div class="rappel-modal-overlay" id="rappel-modal-overlay">
        <div class="rappel-modal">
            <h3 class="rappel-modal-title">🔔 Nouveau rappel</h3>
            <div class="rm-group">
                <label>Titre *</label>
                <input type="text" id="rm-titre" placeholder="Ex: Vidange, Contrôle technique…" maxlength="100">
            </div>
            <div class="rm-group">
                <label>Véhicule *</label>
                <select id="rm-vehicle">
                    <option value="">— Choisir un véhicule —</option>
                    <?php foreach ($vehicles as $v): ?>
                    <option value="<?= $v['vehicle_id'] ?>"><?= htmlspecialchars($v['marque'] . ' ' . $v['modele'] . ' (' . $v['immatriculation'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="rm-row">
                <div class="rm-group">
                    <label>Type</label>
                    <select id="rm-type">
                        <option value="date">Par date</option>
                        <option value="kilometrage">Par kilométrage</option>
                        <option value="les_deux">Date + kilométrage</option>
                    </select>
                </div>
                <div class="rm-group">
                    <label>Priorité</label>
                    <select id="rm-priorite">
                        <option value="basse">Basse</option>
                        <option value="moyenne" selected>Moyenne</option>
                        <option value="haute">Haute</option>
                    </select>
                </div>
            </div>
            <div class="rm-row">
                <div class="rm-group" id="rm-date-group">
                    <label>Date cible</label>
                    <input type="date" id="rm-date">
                </div>
                <div class="rm-group" id="rm-km-group" style="display:none;">
                    <label>Kilométrage cible</label>
                    <input type="number" id="rm-km" placeholder="Ex: 120000">
                </div>
            </div>
            <div class="rm-group">
                <label>Description (optionnel)</label>
                <textarea id="rm-description" placeholder="Notes supplémentaires…"></textarea>
            </div>
            <div class="rappel-modal-footer">
                <button class="btn-rm-cancel" onclick="closeRappelModal()">Annuler</button>
                <button class="btn-rm-save" onclick="saveRappel()">Enregistrer</button>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <script src="script.js?v=<?= time() ?>"></script>
    <script src="notifications.js?v=<?= time() ?>"></script>
    <script src="rappels.js?v=<?= time() ?>"></script>
    <script src="reports.js?v=<?= time() ?>"></script>
    <script>
        // Check if there's a specific page hash in URL and show it
        window.addEventListener('load', function () {
            var hash = window.location.hash.substring(1);
            if (hash) {
                showPage(hash);
            }
        });

        // Override showPage slightly to preserve standard history behavior maybe
        const originalShowPage = showPage;
        showPage = function (pageId) {
            originalShowPage(pageId);
            window.history.pushState(null, null, '#' + pageId);
        }

        // ── Billing toggle ──
        function setBilling(mode) {
            var isAnnuel = mode === 'annuel';
            document.getElementById('bill-mensuel').classList.toggle('active', !isAnnuel);
            document.getElementById('bill-annuel').classList.toggle('active',   isAnnuel);

            // Premium
            document.getElementById('prem-amount').textContent  = isAnnuel ? '490' : '49';
            document.getElementById('prem-period').textContent  = isAnnuel ? 'par an' : 'par mois';
            document.getElementById('prem-crossed').style.display = isAnnuel ? '' : 'none';
            document.getElementById('prem-note').style.display    = isAnnuel ? '' : 'none';
            document.getElementById('prem-tag').style.display     = isAnnuel ? '' : 'none';
            document.getElementById('prem-bonus').textContent     = isAnnuel ? '2 mois offerts' : 'Sans engagement';

            // Business
            document.getElementById('biz-amount').textContent = isAnnuel ? '490' : '49';
            document.getElementById('biz-period').textContent  = isAnnuel ? '/ véhicule / an' : '/ véhicule / mois';
            var bizNote = document.getElementById('biz-note');
            bizNote.style.visibility = isAnnuel ? 'visible' : 'hidden';
            if (isAnnuel) bizNote.innerHTML = 'Économisez <strong>2 mois</strong> par véhicule';
        }
    </script>
</body>

</html>