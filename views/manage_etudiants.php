<?php
$page_title = "Gestion des Étudiants";
require 'layout_header.php';

// Handle Add Etudiant
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_etu') {
    $matricule = trim($_POST['matricule'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($matricule && $nom && $prenom && $email && $password) {
        try {
            $pdo->beginTransaction();
            // Insert Etudiant
            $stmt = $pdo->prepare("INSERT INTO etudiant (matricule, nom, prenom) VALUES (?, ?, ?)");
            $stmt->execute([$matricule, $nom, $prenom]);
            $etu_id = $pdo->lastInsertId();
            
            // Insert User
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateur (email, password_hash, role, fk_etudiant) VALUES (?, ?, 'ETUDIANT', ?)");
            $stmt->execute([$email, $hash, $etu_id]);
            
            $pdo->commit();
            $success = "L'étudiant a été inscrit avec succès.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Erreur lors de l'ajout. Le matricule ou l'email est peut-être déjà utilisé.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}

// Fetch Etudiants
$etudiants = $pdo->query("SELECT e.*, u.email FROM etudiant e LEFT JOIN utilisateur u ON e.id_etudiant = u.fk_etudiant ORDER BY e.nom ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="page-title">Gestion des Étudiants</h1>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= escape_html($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= escape_html($error) ?></div>
<?php endif; ?>

<div style="display: flex; gap: 2rem; align-items: flex-start;">
    <div class="card" style="flex: 1; max-width: 400px; position: sticky; top: 2rem;">
        <h3>Inscrire un Étudiant</h3><br>
        <form action="index.php?action=manage_etudiants" method="POST">
            <input type="hidden" name="action" value="add_etu">
            <div class="form-group">
                <label>Numéro Matricule</label>
                <input type="text" name="matricule" class="form-control" placeholder="Ex: ETU2025-001" required>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Adresse Email de connexion</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn">Enregistrer l'étudiant</button>
        </form>
    </div>

    <div class="card" style="flex: 2;">
        <h3>Liste des Étudiants inscrits</h3><br>
        <?php if (count($etudiants) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom Complet</th>
                    <th>Compte Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($etudiants as $e): ?>
                <tr>
                    <td><span style="font-family: monospace; background:var(--bg-color); padding: 2px 6px; border-radius: 4px;font-weight:600;"><?= escape_html($e['matricule']) ?></span></td>
                    <td><?= escape_html($e['nom'] . ' ' . $e['prenom']) ?></td>
                    <td><?= escape_html($e['email']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>Aucun étudiant inscrit dans le système.</p>
        <?php endif; ?>
    </div>
</div>

<?php require 'layout_footer.php'; ?>
