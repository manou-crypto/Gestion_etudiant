<?php 
$page_title = "Dashboard Super Admin";
require 'layout_header.php'; 

$stmt = $pdo->query("SELECT * FROM utilisateur WHERE role = 'RESPONSABLE'");
$responsables = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="page-title">Administration des Responsables Pédagogiques</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Responsable pédagogique ajouté avec succès !</div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error">Erreur lors de l'ajout. Cet email est peut-être déjà utilisé.</div>
<?php endif; ?>

<div style="display: flex; gap: 2rem;">
    <div class="card" style="flex: 1; max-width: 400px; height: fit-content;">
        <h3>Créer un Responsable</h3><br>
        <form action="index.php?action=add_responsable" method="POST">
            <div class="form-group">
                <label>Email du Responsable</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn">Enregistrer</button>
        </form>
    </div>

    <div class="card" style="flex: 2;">
        <h3>Liste des Responsables actifs</h3><br>
        <?php if (count($responsables) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Ref ID</th>
                    <th>Adresse Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($responsables as $resp): ?>
                <tr>
                    <td>#<?= $resp['id_user'] ?></td>
                    <td><?= escape_html($resp['email']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>Aucun responsable n'a été créé pour le système.</p>
        <?php endif; ?>
    </div>
</div>

<?php require 'layout_footer.php'; ?>
