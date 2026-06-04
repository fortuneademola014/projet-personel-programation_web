<?php
session_start();

include 'config.php';
$message = '';

if (empty($message)) {
    $conn->query(
        "CREATE TABLE IF NOT EXISTS users (
            identifiant INT AUTO_INCREMENT PRIMARY KEY,
            names VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            createdate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB"
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($message)) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($username === '' || $password === '' || $confirm_password === '') {
        $message = 'Veuillez remplir tous les champs.';
    } elseif ($password !== $confirm_password) {
        $message = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($password) < 6) {
        $message = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        $stmt = $conn->prepare('SELECT identifiant FROM users WHERE names = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $message = 'Ce nom d\'utilisateur existe déjà. Veuillez en choisir un autre.';
            $stmt->close();
        } else {
            $stmt->close();
            $insert = $conn->prepare('INSERT INTO users (names, password) VALUES (?, ?)');
            $insert->bind_param('ss', $username, $password);
            if ($insert->execute()) {
                $message = 'Inscription réussie. Vous pouvez maintenant vous connecter.';
                header('Location: authantic.php');
                exit;
            } else {
                $message = 'Erreur lors de l\'inscription, veuillez réessayer.';
            }
            $insert->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Inscription</h1>
        <?php if ($message !== ''): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>

            <label for="password">Mot de passe</label>
            <div class="password-field">
                <input type="password" id="password" name="password" required>
                <button type="button" class="password-toggle" data-target="password" aria-label="Afficher ou masquer le mot de passe">
                    <span class="eye-icon">👁️</span>
                </button>
            </div>

            <label for="confirm_password">Confirmer le mot de passe</label>
            <div class="password-field">
                <input type="password" id="confirm_password" name="confirm_password" required>
                <button type="button" class="password-toggle" data-target="confirm_password" aria-label="Afficher ou masquer le mot de passe">
                    <span class="eye-icon">👁️</span>
                </button>
            </div>

            <button type="submit">S'inscrire</button>
        </form>
        <div class="back">
            <a href="authantic.php">Retour à la connexion</a>
        </div>
    </div>
    <script>
        document.querySelectorAll('.password-toggle').forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.dataset.target;
                const input = document.getElementById(targetId);
                if (!input) return;
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                button.querySelector('.eye-icon').textContent = isHidden ? '🙈' : '👁️';
            });
        });
    </script>
</body>
</html>