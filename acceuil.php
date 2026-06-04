<?php
include 'secure.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="style.css">
        
    </head>
    <body>
        <header>
        <nav>
            <img src="logo.jpeg" alt="logo ENEAM" class="logo-icon">
            <h1>Bienvenue sur ma Plateforme</h1>
            <button type="button" class="btn secondary" onclick="window.location.href='logout.php'">Déconnexion</button>
        </nav>
        </header>
        <main class="menu-container">
            <ul class="menu-grid">
                <li class="menu-item">
                    <img src="voirarticle.png" alt="Voir les articles">
                    <button><a href="voirarticle.php">Article</a></button>
                </li>
                <li class="menu-item">
                    <img src="listesventes.png" alt="Liste des ventes">
                    <button><a href="ventes.php">Ventes</a></button>
                </li>
                <li class="menu-item">
                    <img src="vendrearticle.png" alt="Vendre un article">
                    <button><a href="vendrearticle.php">Effectuer une vente </a></button>
                </li>
                <li class="menu-item">
                    <img src="listeclients.png" alt="Liste des clients">
                    <button><a href="listesclients.php">Liste des clients</a></button>
                </li>
            </ul>
        </main>
    </body>
    </html>    