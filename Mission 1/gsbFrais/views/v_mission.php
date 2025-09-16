<?php
require_once __DIR__ . '/../model/class.pdogsb.php';

// Initialisation
$lesFrais = ['REP'=>0,'NUI'=>0,'ETP'=>0,'KM'=>0];
$total = 0;

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mois = $_POST['annee'] . str_pad($_POST['mois'], 2, '0', STR_PAD_LEFT);
    
    $pdoGsb = PdoGsb::getPdoGsb();
    $lesFraisTotaux = $pdoGsb->getCumulFraisForfaitParMois($mois);

    $lesFrais = $lesFraisTotaux['details'];
    $total = $lesFraisTotaux['total'];
}
?>
<form method="post" action="">
    <label for="mois">Mois :</label>
    <input type="number" id="mois" name="mois" min="1" max="12" required>

    <label for="annee">Année :</label>
    <input type="number" id="annee" name="annee" min="2000" max="2100" required>
<h1>Cumul pour tous les visiteurs des frais de forfait par poste</h1>
    <button type="submit">Afficher le cumul</button>
</form>

<table>
    <tr> 
        <th>Repas midi</th> 
        <th>Nuitée</th>
        <th>Étape</th>
        <th>Km</th>
    </tr>
    <tr>
        <td><?= htmlspecialchars($lesFrais['REP']) ?></td>
        <td><?= htmlspecialchars($lesFrais['NUI']) ?></td>
        <td><?= htmlspecialchars($lesFrais['ETP']) ?></td>
        <td><?= htmlspecialchars($lesFrais['KM']) ?></td>
    </tr>
</table>

<?php if($total > 0): ?>
    <h2>Total des frais pour le mois : <?= $total ?> €</h2>
<?php endif; ?>

<style>
    table {
        width: 100%;  
        border-collapse: collapse; 
        margin-top: 20px;
    }
    th, td {
        border: 1px solid blue;  
        padding: 10px; 
        text-align: center;  
    }
</style>
