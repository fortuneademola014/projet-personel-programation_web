<?php
session_start();

if (isset($_SESSION['names']) && $_SESSION['names'] !== '') {
    header('Location: acceuil.php');
    exit;
}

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

    if ($username === '' || $password === '') {
        $message = 'Veuillez saisir un nom d\'utilisateur et un mot de passe.';
    } else {
        $stmt = $conn->prepare('SELECT password FROM users WHERE names = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($storedPassword);
        if ($stmt->fetch()) {
            $stmt->close();
            if ($password === $storedPassword) {
                $_SESSION['names'] = $username;
                header('Location: acceuil.php');
                exit;
            }
            $message = 'Nom d\'utilisateur ou mot de passe incorrect.';
        } else {
            $stmt->close();
            $message = 'Nom d\'utilisateur ou mot de passe incorrect.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Connexion / Inscription</h1>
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

            <div class="buttons">
                <button type="submit" name="connexion" class="login">Connexion</button>
                <button type="button" onclick="window.location.href='inscri.php'" class="signup">S'inscrire</button>
            </div>
        </form>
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
