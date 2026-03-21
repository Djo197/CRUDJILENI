<?php
class Book
{
    private $id;
    private $title;
    private $author;
    private $publication_date;
    private $language;
    private $status;
    private $number_of_copies;
    private $categorie_id;
    private $categorie_title;

    public function __construct($title=null, $author=null, $publication_date=null, $language=null, $status=null, $number_of_copies=null, $categorie_id=null)
    {
        $this->title = $title;
        $this->author = $author;
        $this->publication_date = $publication_date;
        $this->language = $language;
        $this->status = $status;
        $this->number_of_copies = $number_of_copies;
        $this->categorie_id = $categorie_id;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getAuthor() { return $this->author; }
    public function getPublicationDate() { return $this->publication_date; }
    public function getLanguage() { return $this->language; }
    public function getStatus() { return $this->status; }
    public function getNumberOfCopies() { return $this->number_of_copies; }
    public function getCategorieId() { return $this->categorie_id; }
    public function getCategorieTitle() { return $this->categorie_title; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setTitle($title) { $this->title = $title; }
    public function setAuthor($author) { $this->author = $author; }
    public function setPublicationDate($publication_date) { $this->publication_date = $publication_date; }
    public function setLanguage($language) { $this->language = $language; }
    public function setStatus($status) { $this->status = $status; }
    public function setNumberOfCopies($number_of_copies) { $this->number_of_copies = $number_of_copies; }
    public function setCategorieId($categorie_id) { $this->categorie_id = $categorie_id; }
    public function setCategorieTitle($categorie_title) { $this->categorie_title = $categorie_title; }
}
