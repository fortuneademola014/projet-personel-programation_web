<?php
include 'secure.php';
include 'config.php';

// Récupérer les clients
$sql = "SELECT * FROM client";
$resultat = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Clients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
       
        <h1 class="page-title">Liste des Clients</h1>
        <div class="table-wrapper">
    
    <?php
    if ($resultat->num_rows > 0) {
        echo "<table>";
        echo "<tr>";
        
        // Afficher les en-têtes et garder les noms de colonnes
        $info = $resultat->fetch_fields();
        $columnNames = [];
        foreach ($info as $col) {
            echo "<th>" . $col->name . "</th>";
            $columnNames[] = $col->name;
        }
        echo "</tr>";
        
        // Afficher les données avec data-label
        while ($row = $resultat->fetch_assoc()) {
            echo "<tr>";
            $i = 0;
            foreach ($row as $cell) {
                echo "<td data-label=\"" . htmlspecialchars($columnNames[$i], ENT_QUOTES, 'UTF-8') . "\">" . htmlspecialchars($cell) . "</td>";
                $i++;
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Aucun client trouvé.";
    }
    
    $conn->close();
    ?>
        </div>
        <div class="page-actions">
            <button type="button" class="btn secondary" onclick="window.location.href='acceuil.php'">Revenir à accueil</button>
        </div>
    </main>
</body>
</html>
