<?php

include '../../Controllers/CategoryController.php';
require_once __DIR__ . '/../../Models/Categorie.php';
$categoryController = new CategoryController();
$categories = $categoryController->listCategories();  
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Category</title>
</head>

<body>
    <table border="2">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($categories) > 0): ?>
            <?php foreach ($categories as $category): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($category->getId()) ?>
                </td>
                <td>
                    <?= htmlspecialchars($category->getTitre()) ?>
                </td>
                <td>
                    <?=
                                                                                                htmlspecialchars($category->getDescription()) ?>
                </td>
                <td>
                    <a href="showCategory.php?id=<?= $category->getId() ?>" class="btn btn-info btn-sm" title="Voir">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="editCategory.php?id=<?= $category->getId() ?>" class="btn btn-warning btn-sm"
                        title="Modifier">
                        modifier
                    </a>
                    <a href="deleteCategory.php?id=<?= $category->getId() ?>" class="btn btn-danger btn-sm"
                        title="Supprimer" onclick="
                                    return confirm(
                                      'Êtes-vous sûr de vouloir supprimer cette catégorie ?',
                                    );
                                  ">
                    delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">
                    Aucune catégorie trouvée.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>