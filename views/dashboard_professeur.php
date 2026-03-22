<?php
$page_title = "Mes Cours";
require 'layout_header.php';

$fk_prof = $_SESSION['fk_prof'];

// Fetch courses assigned to this prof
$stmt = $pdo->prepare("SELECT * FROM cours WHERE fk_prof = ? ORDER BY libelle ASC");
$stmt->execute([$fk_prof]);
$cours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="page-title">Mes Cours</h1>

<div class="card">
    <h3>Liste des cours que vous dispensez</h3><br>
    <p style="margin-bottom:1.5rem;color:var(--text-light);">Sélectionnez un cours pour consulter la liste des étudiants et saisir leurs notes.</p>
    
    <?php if (count($cours) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Libellé du Cours</th>
                <th>Coefficient</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($cours as $c): ?>
            <tr>
                <td><strong><?= escape_html($c['libelle']) ?></strong></td>
                <td><span style="background:var(--primary);color:#fff;padding:2px 8px;border-radius:12px;font-size:0.8rem;"><?= $c['coefficient'] ?></span></td>
                <td>
                    <a href="index.php?action=grade_cours&id_cours=<?= $c['id_cours'] ?>" class="btn btn-sm">Gérer les notes</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>Aucun cours ne vous a été assigné pour le moment.</p>
    <?php endif; ?>
</div>

<?php require 'layout_footer.php'; ?>
