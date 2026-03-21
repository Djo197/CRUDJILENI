<?php
include_once(__DIR__ . '/../config.php');
include_once(__DIR__ . '/../Models/Categorie.php');
// require_once __DIR__ . '/../Models/Category.php';

class CategoryController
{
    public function addCategory(Categorie $category)
    {
        $sql = "INSERT INTO category (title, description) VALUES (:title, :description)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                'title' => $category->getTitre(),
                'description' => $category->getDescription()
            ]);
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }


public function listCategories()
    {
        $sql = "SELECT * FROM category";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute();
            $categoriesData = $query->fetchAll();

            $categories = [];
            foreach ($categoriesData as $row) {
                $category = new Categorie($row['title'], $row['description']);
                $category->setId($row['id']);
                $categories[] = $category;
            }
            return $categories;
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
            return [];
        }
    }




}