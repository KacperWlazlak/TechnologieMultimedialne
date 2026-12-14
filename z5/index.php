<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helpers.php';

// Jeśli użytkownik jest zalogowany, przekieruj go do aplikacji
if (!empty($_SESSION['loggedin']) && !empty($_SESSION['user_id'])) {
    header('Location: dysk.php');
    exit;
}
?>
<?php
$pageTitle = 'LAB 5 – Logowanie';
require __DIR__ . '/head.php';
?>

<body class="auth-page">

<main class="container login-container">

    <div class="card shadow-sm p-4">

        <h1 class="h3 mb-3">Lab 5 – Logowanie</h1>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                Niepoprawny login lub hasło.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">
                Konto utworzone. Zaloguj się.
            </div>
        <?php endif; ?>

        <form action="weryfikuj.php" method="post">
            <?= csrf_field() ?>

            <label class="form-label" for="user">
                Login
            </label>

            <input
                required
                class="form-control mb-3"
                id="user"
                name="user"
                maxlength="20"
                autocomplete="username"
            >

            <label class="form-label" for="pass">
                Hasło
            </label>

            <input
                required
                class="form-control mb-3"
                type="password"
                id="pass"
                name="pass"
                autocomplete="current-password"
            >

            <button type="submit" class="btn btn-primary w-100">
                Zaloguj
            </button>

        </form>

        <a class="mt-3 d-block" href="rejestruj.php">
            Zarejestruj konto
        </a>

    </div>

</main>

<?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
