<?php
$page_title = "Gestion des Cours";
require 'layout_header.php';

// Handle Add Cours
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_cours') {
    $libelle = trim($_POST['libelle'] ?? '');
    $coefficient = intval($_POST['coefficient'] ?? 1);
    $fk_prof = intval($_POST['fk_prof'] ?? 0);
    
    if ($libelle && $coefficient > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO cours (libelle, coefficient, fk_prof) VALUES (?, ?, ?)");
            $stmt->execute([$libelle, $coefficient, $fk_prof > 0 ? $fk_prof : null]);
            $success = "Le cours a été créé et assigné avec succès.";
        } catch (Exception $e) {
            $error = "Erreur lors de la création du cours.";
        }
    } else {
        $error = "Veuillez remplir correctement tous les champs.";
    }
}

// Fetch Cours
$cours = $pdo->query("
    SELECT c.*, p.nom, p.prenom 
    FROM cours c 
    LEFT JOIN professeur p ON c.fk_prof = p.id_prof
    ORDER BY c.libelle ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch Profs for the dropdown
$profs = $pdo->query("SELECT id_prof, nom, prenom FROM professeur ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="page-title">Gestion des Cours</h1>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= escape_html($success) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= escape_html($error) ?></div>
<?php endif; ?>

<div style="display: flex; gap: 2rem; align-items: flex-start;">
    <div class="card" style="flex: 1; max-width: 400px; position: sticky; top: 2rem;">
        <h3>Créer un Nouveau Cours</h3><br>
        <form action="index.php?action=manage_cours" method="POST">
            <input type="hidden" name="action" value="add_cours">
            <div class="form-group">
                <label>Nom du cours (Libellé)</label>
                <input type="text" name="libelle" class="form-control" placeholder="ex: Mathématiques Avancées" required>
            </div>
            <div class="form-group">
                <label>Coefficient</label>
                <input type="number" name="coefficient" min="1" max="10" value="1" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Professeur assigné</label>
                <select name="fk_prof" class="form-control">
                    <option value="">-- Aucun professeur pour l'instant --</option>
                    <?php foreach($profs as $p): ?>
                        <option value="<?= $p['id_prof'] ?>"><?= escape_html($p['nom'] . ' ' . $p['prenom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn">Créer le cours</button>
        </form>
    </div>

    <div class="card" style="flex: 2;">
        <h3>Liste des Cours disponibles</h3><br>
        <?php if (count($cours) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Libellé du Cours</th>
                    <th>Coefficient</th>
                    <th>Professeur Responsable</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($cours as $c): ?>
                <tr>
                    <td><strong><?= escape_html($c['libelle']) ?></strong></td>
                    <td style="text-align: center;"><span style="background:var(--primary);color:#fff;padding:2px 8px;border-radius:12px;font-size:0.8rem;"><?= $c['coefficient'] ?></span></td>
                    <td>
                        <?php if ($c['nom']): ?>
                            <span style="background: var(--bg-color); padding: 4px 8px; border-radius: 4px; border: 1px solid var(--border); font-size: 0.85rem; display:inline-flex; align-items:center;">
                                <svg style="width:14px;height:14px;margin-right:4px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <?= escape_html($c['nom'] . ' ' . $c['prenom']) ?>
                            </span>
                        <?php else: ?>
                            <em style="color: var(--danger); font-size: 0.85rem;">Non assigné</em>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>Il n'y a aucun cours créé pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php require 'layout_footer.php'; ?>
