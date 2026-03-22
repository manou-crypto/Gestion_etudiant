<?php
$page_title = "Mon Espace Étudiant";
require 'layout_header.php';

$fk_etudiant = $_SESSION['fk_etudiant'];

// Fetch Etudiant Info
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id_etudiant = ?");
$stmt->execute([$fk_etudiant]);
$etu = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch Grades
$stmt = $pdo->prepare("
    SELECT c.libelle, c.coefficient, n.valeur, p.nom as prof_nom, p.prenom as prof_prenom
    FROM note n
    JOIN cours c ON n.fk_cours = c.id_cours
    LEFT JOIN professeur p ON c.fk_prof = p.id_prof
    WHERE n.fk_etudiant = ?
");
$stmt->execute([$fk_etudiant]);
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate Average
$somme_notes = 0;
$somme_coefs = 0;
foreach ($notes as $n) {
    if ($n['valeur'] !== null) {
        $somme_notes += ($n['valeur'] * $n['coefficient']);
        $somme_coefs += $n['coefficient'];
    }
}
$moyenne = $somme_coefs > 0 ? ($somme_notes / $somme_coefs) : null;
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
    <h1 class="page-title" style="margin:0;">Mon Espace Personnel</h1>
    <div style="text-align:right;">
        <p style="margin:0;color:var(--text-light);font-size:0.9rem;">Matricule</p>
        <span style="font-family:monospace;font-weight:bold;font-size:1.1rem;color:var(--primary);"><?= escape_html($etu['matricule']) ?></span>
    </div>
</div>

<div class="card" style="background: linear-gradient(135deg, var(--primary) 0%, #312E81 100%); color: white; margin-bottom: 2rem; border-radius: 12px; border: none; box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);">
    <h2 style="color:white; margin-bottom: 0.5rem; font-size: 1.8rem;">Bonjour, <?= escape_html($etu['prenom'] . ' ' . $etu['nom']) ?> !</h2>
    <p style="opacity: 0.9; margin-bottom: 0;">Consultez vos relevés de notes et votre moyenne automatisée ci-dessous.</p>
    
    <?php if ($moyenne !== null): ?>
        <div style="margin-top: 1.5rem; background: rgba(255,255,255,0.1); padding: 1.5rem; border-radius: 8px; display:inline-block; border: 1px solid rgba(255,255,255,0.2);">
            <p style="margin:0; font-size:0.85rem; text-transform:uppercase; letter-spacing:1px; opacity:0.8; font-weight:600;">Moyenne Générale Pondérée</p>
            <div style="font-size: 2.5rem; font-weight: bold; margin-top:0.5rem; <?= $moyenne >= 10 ? 'color:#34D399;' : 'color:#FCA5A5;' ?>">
                <?= number_format($moyenne, 2) ?> <span style="font-size:1.2rem; opacity:0.8;">/ 20</span>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <h3 style="margin-bottom: 1.5rem;">Relevé de notes officiel</h3>
    
    <?php if (count($notes) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Matière (Cours)</th>
                <th>Professeur</th>
                <th style="text-align:center;">Coefficient</th>
                <th style="text-align:right;">Note Obtenue</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($notes as $n): ?>
            <tr>
                <td><strong><?= escape_html($n['libelle']) ?></strong></td>
                <td>
                    <?php if ($n['prof_nom']): ?>
                        <?= escape_html($n['prof_nom'] . ' ' . $n['prof_prenom']) ?>
                    <?php else: ?>
                        <em style="color:var(--text-light);">-</em>
                    <?php endif; ?>
                </td>
                <td style="text-align:center;">
                    <span style="background:var(--bg-color); padding:2px 8px; border-radius:12px; font-size:0.85rem; border:1px solid var(--border);"><?= $n['coefficient'] ?></span>
                </td>
                <td style="text-align:right;">
                    <strong style="<?= $n['valeur'] >= 10 ? 'color:var(--success);' : 'color:var(--danger);' ?> font-size:1.1rem;">
                        <?= number_format($n['valeur'], 2) ?> / 20
                    </strong>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>Aucune note n'a encore été saisie pour vous dans le système.</p>
    <?php endif; ?>
</div>

<?php require 'layout_footer.php'; ?>
