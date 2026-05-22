<?php
require_once 'config.php';

$error   = '';
$success = '';

$authErrors = [
    'compte_suspendu'  => 'Ce compte est suspendu.',
    'compte_inactif'   => 'Ce compte est inactif.',
];
if (!empty($_GET['auth_error'])) {
    $key = $_GET['auth_error'];
    $error = $authErrors[$key] ?? htmlspecialchars($key);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'login') {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email && $password) {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && ($password === $user['mot_de_passe'] || password_verify($password, $user['mot_de_passe']))) {
                if ($user['statut'] === 'actif') {
                    $_SESSION['user_id']     = $user['user_id'];
                    $_SESSION['role']        = $user['role'];
                    $_SESSION['nom_complet'] = $user['nom_complet'];

                    $pdo->prepare("UPDATE users SET derniere_connexion = NOW() WHERE user_id = ?")
                        ->execute([$user['user_id']]);

                    header("Location: " . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
                    exit();
                } else {
                    $error = "Ce compte est " . htmlspecialchars($user['statut']);
                }
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        } else {
            $error = "Veuillez remplir tous les champs.";
        }

    } elseif ($_POST['action'] === 'register') {
        $name               = trim($_POST['name'] ?? '');
        $email              = trim($_POST['email'] ?? '');
        $password           = $_POST['password'] ?? '';
        $account_type       = $_POST['account_type'] ?? 'particulier';
        $nom_entreprise     = trim($_POST['nom_entreprise'] ?? '');
        $ice_entreprise     = trim($_POST['ice_entreprise'] ?? '');
        $adresse_entreprise = trim($_POST['adresse_entreprise'] ?? '');

        if (!in_array($account_type, ['particulier', 'entreprise'])) $account_type = 'particulier';

        if ($account_type === 'entreprise' && empty($nom_entreprise)) {
            $error = "Le nom de l'entreprise est obligatoire.";
        } elseif ($name && $email && $password) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $error = "Cet email est déjà utilisé.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ent  = $account_type === 'entreprise';
                $pdo->prepare(
                    "INSERT INTO users (nom_complet, email, mot_de_passe, role, statut, account_type,
                     nom_entreprise, ice_entreprise, adresse_entreprise)
                     VALUES (?, ?, ?, 'user', 'actif', ?, ?, ?, ?)"
                )->execute([$name, $email, $hash, $account_type,
                    $ent ? $nom_entreprise : null,
                    $ent ? $ice_entreprise : null,
                    $ent ? $adresse_entreprise : null]);
                $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
            }
        } else {
            $error = "Veuillez remplir tous les champs obligatoires.";
        }
    }
}

$showReg = isset($_POST['action']) && $_POST['action'] === 'register';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — CarMaintenance</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="auth.css?v=<?= time() ?>">
</head>
<body>
<div class="auth-wrap">

    <!-- ── LEFT : brand panel ── -->
    <div class="auth-left">
        <div class="auth-left-inner">

            <div class="brand-logo">
                <div class="brand-logo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 17H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2z"/>
                        <circle cx="7.5" cy="17" r="1.5"/><circle cx="16.5" cy="17" r="1.5"/>
                        <path d="M5 9l2-4h10l2 4"/>
                    </svg>
                </div>
                <span class="brand-logo-name">CarMaintenance</span>
            </div>

            <div class="brand-eyebrow">
                <span class="brand-eyebrow-dot"></span>
                Gestion de flotte intelligente
            </div>

            <h2 class="brand-headline">Gérez vos<br><span>véhicules</span><br>sans effort.</h2>
            <p class="brand-sub">Suivez chaque dépense, planifiez l'entretien et visualisez vos coûts — pour tous vos véhicules en un seul endroit.</p>

            <ul class="brand-features">
                <li>
                    <span class="feat-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </span>
                    Suivi des dépenses en temps réel
                </li>
                <li>
                    <span class="feat-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                        </svg>
                    </span>
                    Historique complet par véhicule
                </li>
                <li>
                    <span class="feat-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 20V10M12 20V4M6 20v-6"/>
                        </svg>
                    </span>
                    Rapports et analyses détaillés
                </li>
                <li>
                    <span class="feat-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                    </span>
                    Rappels d'entretien automatiques
                </li>
            </ul>

            <div class="brand-stats">
                <div class="brand-stat">
                    <span class="stat-val">500+</span>
                    <span class="stat-lbl">Véhicules</span>
                </div>
                <div class="brand-stat">
                    <span class="stat-val">98%</span>
                    <span class="stat-lbl">Satisfaction</span>
                </div>
                <div class="brand-stat">
                    <span class="stat-val">24/7</span>
                    <span class="stat-lbl">Disponible</span>
                </div>
            </div>

            <div class="auth-left-footer">© <?= date('Y') ?> CarMaintenance — Tous droits réservés</div>
        </div>
    </div>

    <!-- ── RIGHT : form panel ── -->
    <div class="auth-right">
        <div class="auth-right-inner">

            <!-- Tabs -->
            <div class="auth-tabs">
                <button class="tab-btn <?= !$showReg ? 'active' : '' ?>"
                        id="tab-login" onclick="showTab('login')">Connexion</button>
                <button class="tab-btn <?= $showReg ? 'active' : '' ?>"
                        id="tab-register" onclick="showTab('register')">Inscription</button>
            </div>

            <!-- ── LOGIN ── -->
            <div id="panel-login" <?= $showReg ? 'style="display:none"' : '' ?>>
                <div class="panel-header">
                    <h1>Bon retour 👋</h1>
                    <p>Connectez-vous pour accéder à votre tableau de bord</p>
                </div>

                <?php if ($error && !$showReg): ?>
                <div class="alert alert-error">
                    <svg width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                    </svg>
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <?php if ($success): ?>
                <div class="alert alert-success">
                    <svg width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                    </svg>
                    <?= htmlspecialchars($success) ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="auth.php">
                    <input type="hidden" name="action" value="login">

                    <div class="form-group">
                        <label for="l-email">Adresse email</label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </span>
                            <input type="email" id="l-email" name="email" placeholder="vous@exemple.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="l-pwd">
                            Mot de passe
                            <a href="#" class="label-link">Oublié ?</a>
                        </label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input type="password" id="l-pwd" name="password" placeholder="••••••••" required>
                            <button type="button" class="input-icon-right" onclick="togglePwd('l-pwd', this)" tabindex="-1">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-check">
                        <label class="check-label">
                            <input type="checkbox" name="remember">
                            Se souvenir de moi
                        </label>
                    </div>

                    <button type="submit" class="btn-primary">Se connecter →</button>
                </form>

                <p class="auth-switch">
                    Pas encore de compte ?
                    <button class="link-btn" onclick="showTab('register')">S'inscrire gratuitement</button>
                </p>

                <div class="trust-row">
                    <span class="trust-item">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Sécurisé SSL
                    </span>
                    <span class="trust-item">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Données privées
                    </span>
                    <span class="trust-item">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        Sans engagement
                    </span>
                </div>
            </div>

            <!-- ── REGISTER ── -->
            <div id="panel-register" <?= !$showReg ? 'style="display:none"' : '' ?>>
                <div class="panel-header">
                    <h1>Créer un compte</h1>
                    <p>Commencez à gérer votre flotte gratuitement</p>
                </div>

                <?php if ($error && $showReg): ?>
                <div class="alert alert-error">
                    <svg width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                    </svg>
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="auth.php">
                    <input type="hidden" name="action" value="register">

                    <div class="form-group">
                        <label>Type de compte</label>
                        <div class="type-selector">
                            <label class="type-option selected" id="opt-particulier">
                                <input type="radio" name="account_type" value="particulier"
                                       checked onchange="toggleAccountType()">
                                <div class="type-option-inner">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Particulier
                                </div>
                            </label>
                            <label class="type-option" id="opt-entreprise">
                                <input type="radio" name="account_type" value="entreprise"
                                       onchange="toggleAccountType()">
                                <div class="type-option-inner">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    Entreprise
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="r-name">Nom complet</label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                            <input type="text" id="r-name" name="name" placeholder="Mohammed El Amrani" required>
                        </div>
                    </div>

                    <div id="enterprise-fields" style="display:none">
                        <div class="enterprise-section">
                            <div class="ent-section-label">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                    <polyline points="9 22 9 12 15 12 15 22"/>
                                </svg>
                                Informations entreprise
                            </div>
                            <div class="form-group">
                                <label>Nom de l'entreprise <span class="required">*</span></label>
                                <input type="text" name="nom_entreprise" placeholder="AutoFleet Maroc SARL" class="no-icon">
                            </div>
                            <div class="form-group">
                                <label>ICE</label>
                                <input type="text" name="ice_entreprise" placeholder="001234567000089" class="no-icon">
                            </div>
                            <div class="form-group">
                                <label>Adresse</label>
                                <input type="text" name="adresse_entreprise" placeholder="12 Rue Hassan II, Casablanca" class="no-icon">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="r-email">Adresse email</label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </span>
                            <input type="email" id="r-email" name="email" placeholder="vous@exemple.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="r-pwd">Mot de passe</label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input type="password" id="r-pwd" name="password" placeholder="Minimum 8 caractères" required>
                            <button type="button" class="input-icon-right" onclick="togglePwd('r-pwd', this)" tabindex="-1">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-check">
                        <label class="check-label">
                            <input type="checkbox" required>
                            J'accepte les <a href="#" class="link-text">conditions d'utilisation</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-primary">Créer mon compte →</button>
                </form>

                <p class="auth-switch">
                    Déjà membre ?
                    <button class="link-btn" onclick="showTab('login')">Se connecter</button>
                </p>
            </div>

        </div>
    </div>
</div>

<script>
function showTab(tab) {
    document.getElementById('panel-login').style.display    = tab === 'login'    ? 'block' : 'none';
    document.getElementById('panel-register').style.display = tab === 'register' ? 'block' : 'none';
    document.getElementById('tab-login').classList.toggle('active',    tab === 'login');
    document.getElementById('tab-register').classList.toggle('active', tab === 'register');
}

function toggleAccountType() {
    var radios = document.querySelectorAll('input[name="account_type"]');
    var fields = document.getElementById('enterprise-fields');
    var isEnt  = false;
    radios.forEach(function(r) { if (r.checked && r.value === 'entreprise') isEnt = true; });
    fields.style.display = isEnt ? 'block' : 'none';
    var nom = fields.querySelector('input[name="nom_entreprise"]');
    if (nom) nom.required = isEnt;
    document.getElementById('opt-entreprise').classList.toggle('selected',  isEnt);
    document.getElementById('opt-particulier').classList.toggle('selected', !isEnt);
}

function togglePwd(id, btn) {
    var input = document.getElementById(id);
    var isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.style.color = isText ? '' : 'var(--blue)';
}
</script>
</body>
</html>
