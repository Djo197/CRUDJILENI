<?php
include_once __DIR__ . '/../../Controllers/BookController.php';

if (isset($_GET['id'])) {
    $bookController = new BookController();
    $bookController->deleteBook($_GET['id']);
}

header('Location: ListBooks.php');
exit;
