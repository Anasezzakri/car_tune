<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$vehicle_id = $_GET['id'] ?? null;

if (!$vehicle_id) {
    header("Location: index.php#profile");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE vehicle_id = ? AND user_id = ? AND statut != 'archivé'");
$stmt->execute([$vehicle_id, $user_id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    header("Location: index.php#profile");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le véhicule - CarMaintenance</title>
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <style>
        body {
            overflow: auto;
            height: auto;
            background: var(--surface);
        }

        .edit-container {
            max-width: 600px;
            margin: 40px auto;
            height: auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 20px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            background: var(--card);
            padding: 10px 18px;
            border-radius: 10px;
            border: 1px solid var(--border);
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .back-link:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }
    </style>
</head>

<body>
    <div class="container edit-container">
        <a href="index.php#profile" class="back-link">← Retour au Profil</a>

        <div class="vehicle-card">
            <h2>Modifier le véhicule</h2>
            <form action="actions/edit_vehicle.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="vehicle_id" value="<?= $vehicle['vehicle_id'] ?>">

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group"
                        style="grid-column: span 2; text-align: center; background: #2A2D35; padding: 20px; border-radius: 8px;">
                        <?php if (!empty($vehicle['photo'])): ?>
                            <img src="<?= htmlspecialchars($vehicle['photo']) ?>" alt="Vehicule"
                                style="max-width:200px; border-radius:8px; display:block; margin:0 auto 15px; border: 2px solid #3d414d;">
                        <?php endif; ?>
                        <label>Nouvelle photo (optionnelle)</label>
                        <input type="file" name="photo" accept="image/*" style="margin: 0 auto;">
                    </div>

                    <div class="form-group">
                        <label>Marque</label>
                        <input type="text" name="marque" value="<?= htmlspecialchars($vehicle['marque']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Modèle</label>
                        <input type="text" name="modele" value="<?= htmlspecialchars($vehicle['modele']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Année</label>
                        <input type="number" name="annee" value="<?= htmlspecialchars($vehicle['annee']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Immatriculation</label>
                        <input type="text" name="immatriculation"
                            value="<?= htmlspecialchars($vehicle['immatriculation']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Carburant</label>
                        <select name="type_carburant" required>
                            <?php
                            $types = ['Essence', 'Diesel', 'Hybride', 'Électrique', 'GPL'];
                            foreach ($types as $t) {
                                $selected = ($vehicle['type_carburant'] == $t) ? 'selected' : '';
                                echo "<option value=\"$t\" $selected>$t</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kilométrage actuel</label>
                        <input type="number" name="kilometrage"
                            value="<?= htmlspecialchars($vehicle['kilometrage_actuel']) ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-submit" style="margin-top: 25px;">Enregistrer les
                    modifications</button>
            </form>
        </div>
    </div>
</body>

</html>