<?php
include 'secure.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lecture de la table article</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1 class="page-title">Tous les articles en stock</h1>
        <div class="table-wrapper">
<?php
include 'config.php';

$requete = 'SELECT * FROM article ORDER BY categorie';
$result = $conn->query($requete);
if (!$result) {
    echo 'Lecture impossible : ' . $conn->error;
} else {
    $nbart = $result->num_rows;
    echo '<h3>Tous nos articles par Categorie</h3>';
    echo "<h4>Il y a $nbart articles en magasin</h4>";
    echo '<table border="1">';
    echo '<tr><th>Id article</th><th>Design</th><th>Prix</th><th>catégorie</th></tr>';
    while ($ligne = $result->fetch_array(MYSQLI_ASSOC)) {
        echo '<tr>';
        echo '<td data-label="Id article">' . htmlspecialchars($ligne['id_article'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td data-label="Design">' . htmlspecialchars($ligne['design'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td data-label="Prix">' . htmlspecialchars($ligne['prix'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '<td data-label="Catégorie">' . htmlspecialchars($ligne['categorie'], ENT_QUOTES, 'UTF-8') . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    $result->free();
}

$conn->close();
?>
        </div>
        <div class="page-actions">
            <button type="button" class="btn primary" onclick="window.location.href='ajoutarticle.php'">Ajouter un Article</button>
            <button type="button" class="btn secondary" onclick="window.location.href='acceuil.php'">Revenir à accueil</button>
        </div>
    </main>
</body>
</html>
