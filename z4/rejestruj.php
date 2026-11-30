<?php
require_once __DIR__ . '/session.php';
?>
<?php
$pageTitle = 'LAB 4 – Rejestracja';
require __DIR__ . '/head.php';
?>

<body class="auth-page">

<main class="container register-container">

    <div class="card shadow-sm p-4">

        <h1 class="h3">Rejestracja – LAB 4</h1>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                Nie udało się zarejestrować.
                Sprawdź login, hasła i format zdjęcia.
            </div>
        <?php endif; ?>

        <form
                action="add.php"
                method="post"
                enctype="multipart/form-data"
        >

            <label class="form-label">
                Login (maks. 20 znaków)
            </label>

            <input
                    class="form-control mb-3"
                    type="text"
                    name="user"
                    required
                    maxlength="20"
            >

            <label class="form-label">
                Hasło
            </label>

            <input
                    class="form-control mb-3"
                    type="password"
                    name="pass"
                    required
            >

            <label class="form-label">
                Powtórz hasło
            </label>

            <input
                    class="form-control mb-3"
                    type="password"
                    name="pass2"
                    required
            >

            <label class="form-label">
                Awatar (opcjonalnie JPG/PNG/WEBP, do 2 MB)
            </label>

            <input
                    class="form-control mb-3"
                    type="file"
                    name="avatar"
                    accept="image/jpeg,image/png,image/webp"
            >

            <button type="submit" class="btn btn-success">
                Utwórz konto
            </button>

            <a class="btn btn-outline-secondary" href="index.php">
                Powrót
            </a>

        </form>

    </div>

</main>

<?php require __DIR__ . '/footer.php'; ?>

</body>
</html>
