<?php
$page_title = "Gestion des Professeurs";
require 'layout_header.php';

// Handle Add Professor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_prof') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($nom && $prenom && $email && $password) {
        try {
            $pdo->beginTransaction();
            // Insert Prof
            $stmt = $pdo->prepare("INSERT INTO professeur (nom, prenom) VALUES (?, ?)");
            $stmt->execute([$nom, $prenom]);
            $prof_id = $pdo->lastInsertId();
            
            // Insert User Account
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateur (email, password_hash, role, fk_prof) VALUES (?, ?, 'PROFESSEUR', ?)");
            $stmt->execute([$email, $hash, $prof_id]);
            
            $pdo->commit();
            $success = "Le professeur a été ajouté et son compte sécurisé a été créé.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Erreur lors de l'ajout. L'email est peut-être déjà utilisé pour un autre compte.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}

// Fetch Profs
$profs = $pdo->query("SELECT p.*, u.email FROM professeur p LEFT JOIN utilisateur u ON p.id_prof = u.fk_prof ORDER BY p.nom ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="page-title">Gestion des Professeurs</h1>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= escape_html($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= escape_html($error) ?></div>
<?php endif; ?>

<div style="display: flex; gap: 2rem; align-items: flex-start;">
    <div class="card" style="flex: 1; max-width: 400px; position: sticky; top: 2rem;">
        <h3>Ajouter un Professeur</h3><br>
        <form action="index.php?action=manage_profs" method="POST">
            <input type="hidden" name="action" value="add_prof">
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
                <input type="email" name="email" class="form-control" placeholder="prenom.nom@ecole.com" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" placeholder="Mot de passe temporaire" required>
            </div>
            <button type="submit" class="btn">Enregistrer le professeur</button>
        </form>
    </div>

    <div class="card" style="flex: 2;">
        <h3>Corps Enseignant</h3><br>
        <?php if (count($profs) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom Complet</th>
                    <th>Compte Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($profs as $p): ?>
                <tr>
                    <td>#<?= $p['id_prof'] ?></td>
                    <td><strong><?= escape_html($p['nom'] . ' ' . $p['prenom']) ?></strong></td>
                    <td><a href="mailto:<?= escape_html($p['email']) ?>" style="color:var(--primary);text-decoration:none;"><?= escape_html($p['email']) ?></a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>Aucun professeur enregistré dans le système.</p>
        <?php endif; ?>
    </div>
</div>

<?php require 'layout_footer.php'; ?>
