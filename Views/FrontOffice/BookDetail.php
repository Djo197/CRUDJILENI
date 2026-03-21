<?php
include_once __DIR__ . '/../../Controllers/BookController.php';

if (!isset($_GET['id'])) {
    header('Location: ListBooksFront.php');
    exit;
}

$bookController = new BookController();
$book = $bookController->getBookById($_GET['id']);

if (!$book) {
    header('Location: ListBooksFront.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($book->getTitle()) ?> - Détail du Livre</title>

    <!-- Dark mode -->
    <script>
        const storedTheme = localStorage.getItem('theme')
        const getPreferredTheme = () => {
            if (storedTheme) { return storedTheme }
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
        }
        const setTheme = function (theme) {
            if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-bs-theme', 'dark')
            } else {
                document.documentElement.setAttribute('data-bs-theme', theme)
            }
        }
        setTheme(getPreferredTheme())
    </script>

    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon.ico">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Poppins:wght@400;500;700&display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>

<main>
    <!-- Menu item START -->
    <section class="pt-4">
        <div class="container">
            <div class="card rounded-3 border p-3 pb-2">
                <div class="d-sm-flex align-items-center">
                    <div class="avatar avatar-xl mb-2 mb-sm-0">
                        <img class="avatar-img rounded-circle" src="../assets/images/avatar/01.jpg" alt="">
                    </div>
                    <h4 class="mb-2 mb-sm-0 ms-sm-3"><span class="fw-light">Bibliothèque</span> Détail du Livre</h4>
                    <a href="ListBooksFront.php" class="btn btn-sm btn-primary-soft mb-0 ms-auto flex-shrink-0">
                        <i class="bi bi-arrow-left fa-fw me-2"></i>Retour aux livres
                    </a>
                </div>

                <div class="offcanvas-xl offcanvas-end mt-xl-3" tabindex="-1" id="dashboardMenu">
                    <div class="offcanvas-body p-3 p-xl-0">
                        <div class="navbar navbar-expand-xl">
                            <ul class="navbar-nav navbar-offcanvas-menu">
                                <li class="nav-item"> <a class="nav-link" href="Home.php"><i class="bi bi-house-door fa-fw me-1"></i>Accueil</a> </li>
                                <li class="nav-item"> <a class="nav-link active" href="ListBooksFront.php"><i class="bi bi-book fa-fw me-1"></i>Livres</a> </li>
                                <li class="nav-item"> <a class="nav-link" href="addCategorie.php"><i class="bi bi-tags fa-fw me-1"></i>Catégories</a> </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Menu item END -->

    <!-- Content START -->
    <section class="pt-0">
        <div class="container vstack gap-4">
            <div class="row">
                <div class="col-12">
                    <h1 class="fs-4 mb-0"><i class="bi bi-book fa-fw me-1"></i><?= htmlspecialchars($book->getTitle()) ?></h1>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Informations du Livre</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <th style="width: 200px;"><i class="bi bi-hash me-2"></i>ID</th>
                                        <td><?= htmlspecialchars($book->getId()) ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="bi bi-book me-2"></i>Titre</th>
                                        <td><?= htmlspecialchars($book->getTitle()) ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="bi bi-person me-2"></i>Auteur</th>
                                        <td><?= htmlspecialchars($book->getAuthor()) ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="bi bi-calendar me-2"></i>Date de Publication</th>
                                        <td><?= htmlspecialchars($book->getPublicationDate()) ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="bi bi-translate me-2"></i>Langue</th>
                                        <td><?= htmlspecialchars($book->getLanguage()) ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="bi bi-check-circle me-2"></i>Statut</th>
                                        <td>
                                            <span class="badge <?= $book->getStatus() ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 <?= $book->getStatus() ? 'text-success' : 'text-danger' ?>">
                                                <?= $book->getStatus() ? 'Disponible' : 'Indisponible' ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><i class="bi bi-copy me-2"></i>Nombre de Copies</th>
                                        <td><?= htmlspecialchars($book->getNumberOfCopies()) ?></td>
                                    </tr>
                                    <tr>
                                        <th><i class="bi bi-tags me-2"></i>Catégorie</th>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                                <?= htmlspecialchars($book->getCategorieTitle()) ?>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-center">
                            <a href="ListBooksFront.php" class="btn btn-primary-soft mb-0">
                                <i class="bi bi-arrow-left me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Content END -->
</main>

<div class="back-top"></div>

<!-- Bootstrap JS -->
<script src="/Entit-Book-CRUD-main/Views/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- ThemeFunctions -->
<script src="/Entit-Book-CRUD-main/Views/assets/js/functions.js"></script>
</body>
</html>
