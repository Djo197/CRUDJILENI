<?php
include_once __DIR__ . '/../../Controllers/BookController.php';
include_once __DIR__ . '/../../Controllers/CategoryController.php';

$bookController = new BookController();
$books = $bookController->listBooks();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Liste des Livres</title>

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

    <link rel="shortcut icon" href="../assets/images/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Poppins:wght@400;500;700&display=swap">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>

<main>
    <section class="pt-4">
        <div class="container">
            <div class="card rounded-3 border p-3 pb-2">
                <div class="d-sm-flex align-items-center">
                    <div class="avatar avatar-xl mb-2 mb-sm-0">
                        <img class="avatar-img rounded-circle" src="../assets/images/avatar/01.jpg" alt="">
                    </div>
                    <h4 class="mb-2 mb-sm-0 ms-sm-3"><span class="fw-light">Back Office</span> Gestion des Livres</h4>
                    <a href="AddBook.php" class="btn btn-sm btn-primary-soft mb-0 ms-auto flex-shrink-0">
                        <i class="bi bi-plus-lg fa-fw me-2"></i>Ajouter un Livre
                    </a>
                </div>
                <div class="offcanvas-xl offcanvas-end mt-xl-3" tabindex="-1" id="dashboardMenu">
                    <div class="offcanvas-body p-3 p-xl-0">
                        <div class="navbar navbar-expand-xl">
                            <ul class="navbar-nav navbar-offcanvas-menu">
                                <li class="nav-item"> <a class="nav-link active" href="ListBooks.php"><i class="bi bi-book fa-fw me-1"></i>Liste Livres</a> </li>
                                <li class="nav-item"> <a class="nav-link" href="AddBook.php"><i class="bi bi-plus-circle fa-fw me-1"></i>Ajouter Livre</a> </li>
                                <li class="nav-item"> <a class="nav-link" href="Categorielist.php"><i class="bi bi-tags fa-fw me-1"></i>Catégories</a> </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-0">
        <div class="container vstack gap-4">
            <div class="row">
                <div class="col-12">
                    <h1 class="fs-4 mb-0"><i class="bi bi-book fa-fw me-1"></i>Liste des Livres</h1>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Titre</th>
                                    <th>Auteur</th>
                                    <th>Date Publication</th>
                                    <th>Langue</th>
                                    <th>Statut</th>
                                    <th>Copies</th>
                                    <th>Catégorie</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($books) > 0): ?>
                                <?php foreach ($books as $book): ?>
                                <tr>
                                    <td><?= htmlspecialchars($book->getId()) ?></td>
                                    <td><strong><?= htmlspecialchars($book->getTitle()) ?></strong></td>
                                    <td><?= htmlspecialchars($book->getAuthor()) ?></td>
                                    <td><?= htmlspecialchars($book->getPublicationDate()) ?></td>
                                    <td><?= htmlspecialchars($book->getLanguage()) ?></td>
                                    <td>
                                        <span class="badge <?= $book->getStatus() ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 <?= $book->getStatus() ? 'text-success' : 'text-danger' ?>">
                                            <?= $book->getStatus() ? 'Disponible' : 'Indisponible' ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($book->getNumberOfCopies()) ?></td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            <?= htmlspecialchars($book->getCategorieTitle()) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="EditBook.php?id=<?= $book->getId() ?>" class="btn btn-sm btn-warning-soft me-1" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="DeleteBook.php?id=<?= $book->getId() ?>" class="btn btn-sm btn-danger-soft" title="Supprimer"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="bi bi-info-circle me-2"></i>Aucun livre trouvé.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="back-top"></div>
<script src="/Entit-Book-CRUD-main/Views/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="/Entit-Book-CRUD-main/Views/assets/js/functions.js"></script>
</body>
</html>
