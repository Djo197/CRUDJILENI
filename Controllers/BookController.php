<?php
include_once(__DIR__ . '/../config.php');
include_once(__DIR__ . '/../Models/Book.php');

class BookController
{
    public function addBook(Book $book)
    {
        $sql = "INSERT INTO Book (title, author, publication_date, language, status, number_of_copies, categorie_id) 
                VALUES (:title, :author, :publication_date, :language, :status, :number_of_copies, :categorie_id)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'publication_date' => $book->getPublicationDate(),
                'language' => $book->getLanguage(),
                'status' => $book->getStatus(),
                'number_of_copies' => $book->getNumberOfCopies(),
                'categorie_id' => $book->getCategorieId()
            ]);
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function updateBook(Book $book, $id)
    {
        $sql = "UPDATE Book SET title=:title, author=:author, publication_date=:publication_date, 
                language=:language, status=:status, number_of_copies=:number_of_copies, categorie_id=:categorie_id 
                WHERE id=:id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'publication_date' => $book->getPublicationDate(),
                'language' => $book->getLanguage(),
                'status' => $book->getStatus(),
                'number_of_copies' => $book->getNumberOfCopies(),
                'categorie_id' => $book->getCategorieId(),
                'id' => $id
            ]);
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function deleteBook($id)
    {
        $sql = "DELETE FROM Book WHERE id=:id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function listBooks()
    {
        $sql = "SELECT b.*, c.title AS categorie_title 
                FROM Book b 
                LEFT JOIN category c ON b.categorie_id = c.id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute();
            $booksData = $query->fetchAll();

            $books = [];
            foreach ($booksData as $row) {
                $book = new Book(
                    $row['title'],
                    $row['author'],
                    $row['publication_date'],
                    $row['language'],
                    $row['status'],
                    $row['number_of_copies'],
                    $row['categorie_id']
                );
                $book->setId($row['id']);
                $book->setCategorieTitle($row['categorie_title'] ?? '');
                $books[] = $book;
            }
            return $books;
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
            return [];
        }
    }

    public function getBookById($id)
    {
        $sql = "SELECT b.*, c.title AS categorie_title 
                FROM Book b 
                LEFT JOIN category c ON b.categorie_id = c.id 
                WHERE b.id=:id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id]);
            $row = $query->fetch();

            if ($row) {
                $book = new Book(
                    $row['title'],
                    $row['author'],
                    $row['publication_date'],
                    $row['language'],
                    $row['status'],
                    $row['number_of_copies'],
                    $row['categorie_id']
                );
                $book->setId($row['id']);
                $book->setCategorieTitle($row['categorie_title'] ?? '');
                return $book;
            }
            return null;
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
            return null;
        }
    }
}
