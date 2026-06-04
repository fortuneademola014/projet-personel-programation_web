<?php
include 'secure.php';
include 'config.php';

// Récupérer les données de la table
$result = $conn->query("SELECT * FROM lignes");
$resultats = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $resultats[] = $row;
    }
    $result->free();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Ventes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1 class="page-title">Tableau des Ventes</h1>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                <?php
                if (count($resultats) > 0) {
                    foreach (array_keys($resultats[0]) as $colonne) {
                        echo "<th>" . htmlspecialchars($colonne) . "</th>";
                    }
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($resultats) > 0) {
                $colonnes = array_keys($resultats[0]);
                foreach ($resultats as $ligne) {
                    echo "<tr>";
                    $i = 0;
                    foreach ($ligne as $valeur) {
                        echo "<td data-label=\"" . htmlspecialchars($colonnes[$i], ENT_QUOTES, 'UTF-8') . "\">" . htmlspecialchars($valeur) . "</td>";
                        $i++;
                    }
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>
        </div>
        <div class="page-actions">
            <button type="button" class="btn secondary" onclick="window.location.href='acceuil.php'">Revenir à accueil</button>
        </div>
    </main>
</body>
</html>
