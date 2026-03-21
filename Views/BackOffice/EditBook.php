<?php
include_once __DIR__ . '/../../Controllers/BookController.php';
include_once __DIR__ . '/../../Controllers/CategoryController.php';

$error = "";
$bookController = new BookController();
$categoryController = new CategoryController();
$categories = $categoryController->listCategories();

if (!isset($_GET['id'])) {
    header('Location: ListBooks.php');
    exit;
}

$id = $_GET['id'];
$book = $bookController->getBookById($id);

if (!$book) {
    header('Location: ListBooks.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['title']) && !empty($_POST['author'])) {
        $updatedBook = new Book(
            $_POST['title'],
            $_POST['author'],
            !empty($_POST['publication_date']) ? $_POST['publication_date'] : null,
            $_POST['language'] ?? '',
            isset($_POST['status']) ? 1 : 0,
            intval($_POST['number_of_copies'] ?? 0),
            !empty($_POST['categorie_id']) ? intval($_POST['categorie_id']) : null
        );
        $bookController->updateBook($updatedBook, $id);
        header('Location: ListBooks.php');
        exit;
    } else {
        $error = "Le titre et l'auteur sont obligatoires.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Modifier un Livre</title>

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
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">>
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
                </div>
                <div class="offcanvas-xl offcanvas-end mt-xl-3" tabindex="-1" id="dashboardMenu">
                    <div class="offcanvas-body p-3 p-xl-0">
                        <div class="navbar navbar-expand-xl">
                            <ul class="navbar-nav navbar-offcanvas-menu">
                                <li class="nav-item"> <a class="nav-link" href="ListBooks.php"><i class="bi bi-book fa-fw me-1"></i>Liste Livres</a> </li>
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
                    <h1 class="fs-4 mb-0"><i class="bi bi-pencil fa-fw me-1"></i>Modifier un Livre</h1>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Modifier les informations</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>

                            <form action="EditBook.php?id=<?= $id ?>" method="POST">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($book->getTitle()) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="author" class="form-label">Auteur <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="author" name="author" value="<?= htmlspecialchars($book->getAuthor()) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="publication_date" class="form-label">Date de Publication</label>
                                    <input type="date" class="form-control" id="publication_date" name="publication_date" value="<?= htmlspecialchars($book->getPublicationDate()) ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="language" class="form-label">Langue</label>
                                    <input type="text" class="form-control" id="language" name="language" value="<?= htmlspecialchars($book->getLanguage()) ?>">
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="status" name="status" <?= $book->getStatus() ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="status">Disponible</label>
                                </div>
                                <div class="mb-3">
                                    <label for="number_of_copies" class="form-label">Nombre de Copies</label>
                                    <input type="number" class="form-control" id="number_of_copies" name="number_of_copies" value="<?= htmlspecialchars($book->getNumberOfCopies()) ?>" min="0">
                                </div>
                                <div class="mb-3">
                                    <label for="categorie_id" class="form-label">Catégorie</label>
                                    <select class="form-select" id="categorie_id" name="categorie_id">
                                        <option value="">-- Sélectionner une catégorie --</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat->getId() ?>" <?= ($cat->getId() == $book->getCategorieId()) ? 'selected' : '' ?>><?= htmlspecialchars($cat->getTitre()) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="text-center">
                                    <a href="ListBooks.php" class="btn btn-secondary me-2"><i class="bi bi-arrow-left me-1"></i>Retour</a>
                                    <button type="submit" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Modifier</button>
                                </div>
                            </form>
                        </div>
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
