<?php
$page_title = "Saisie des notes";
require 'layout_header.php';

$fk_prof = $_SESSION['fk_prof'];
$id_cours = $_GET['id_cours'] ?? 0;

// Verify course belongs to prof
$stmt = $pdo->prepare("SELECT * FROM cours WHERE id_cours = ? AND fk_prof = ?");
$stmt->execute([$id_cours, $fk_prof]);
$cours = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cours) {
    echo "<div class='alert alert-error'>Accès refusé. Ce cours ne vous est pas assigné ou n'existe pas.</div>";
    require 'layout_footer.php';
    exit;
}

// Handle Grade Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_note') {
    $fk_etudiant = intval($_POST['fk_etudiant'] ?? 0);
    $valeur = floatval($_POST['valeur'] ?? -1);
    
    if ($fk_etudiant > 0 && $valeur >= 0 && $valeur <= 20) {
        try {
            // Check if note already exists
            $check = $pdo->prepare("SELECT id_note FROM note WHERE fk_etudiant = ? AND fk_cours = ?");
            $check->execute([$fk_etudiant, $id_cours]);
            if ($check->rowCount() > 0) {
                // Update
                $update = $pdo->prepare("UPDATE note SET valeur = ? WHERE fk_etudiant = ? AND fk_cours = ?");
                $update->execute([$valeur, $fk_etudiant, $id_cours]);
                $success = "La note a été mise à jour avec succès.";
            } else {
                // Insert
                $insert = $pdo->prepare("INSERT INTO note (valeur, fk_etudiant, fk_cours) VALUES (?, ?, ?)");
                $insert->execute([$valeur, $fk_etudiant, $id_cours]);
                $success = "La note a été enregistrée avec succès.";
            }
        } catch (Exception $e) {
            $error = "Erreur lors de l'enregistrement de la note.";
        }
    } else {
        $error = "Veuillez entrer une note valide entre 0 et 20.";
    }
}

// Fetch all students and their grade for this course (if any)
$stmt = $pdo->prepare("
    SELECT e.*, n.valeur as note 
    FROM etudiant e 
    LEFT JOIN note n ON e.id_etudiant = n.fk_etudiant AND n.fk_cours = ?
    ORDER BY e.nom ASC
");
$stmt->execute([$id_cours]);
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 2rem;">
    <h1 class="page-title" style="margin:0;">Notes : <?= escape_html($cours['libelle']) ?></h1>
    <a href="index.php?action=dashboard_professeur" class="btn btn-sm" style="background:var(--text-light);color:white;text-decoration:none;">Retour aux cours</a>
</div>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= escape_html($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= escape_html($error) ?></div>
<?php endif; ?>

<div class="card">
    <p style="margin-bottom: 2rem;">Utilisez le formulaire ci-dessous pour attribuer ou modifier la note d'un étudiant pour ce cours.</p>
    
    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Étudiant</th>
                <th>Note Actuelle</th>
                <th>Action (Saisie sur 20)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($etudiants as $e): ?>
            <tr>
                <td><span style="font-family: monospace; font-weight:600;"><?= escape_html($e['matricule']) ?></span></td>
                <td><?= escape_html($e['nom'] . ' ' . $e['prenom']) ?></td>
                <td>
                    <?php if ($e['note'] !== null): ?>
                        <strong style="<?= $e['note'] >= 10 ? 'color:var(--success);' : 'color:var(--danger);' ?> font-size:1.1rem;">
                            <?= number_format($e['note'], 2) ?> / 20
                        </strong>
                    <?php else: ?>
                        <em style="color:var(--text-light);">Non noté</em>
                    <?php endif; ?>
                </td>
                <td>
                    <form action="index.php?action=grade_cours&id_cours=<?= $id_cours ?>" method="POST" style="display:flex; gap:0.5rem; max-width:250px;">
                        <input type="hidden" name="action" value="add_note">
                        <input type="hidden" name="fk_etudiant" value="<?= $e['id_etudiant'] ?>">
                        <input type="number" name="valeur" step="0.25" min="0" max="20" class="form-control" placeholder="/20" value="<?= $e['note'] !== null ? $e['note'] : '' ?>" style="padding:0.4rem; height:auto; width:80px;" required>
                        <button type="submit" class="btn btn-sm" style="width: auto;"><?= $e['note'] !== null ? 'Modifier' : 'Noter' ?></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require 'layout_footer.php'; ?>
