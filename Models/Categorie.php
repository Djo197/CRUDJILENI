<?php

class Categorie
{
    private $id;
    private $titre;
    private $description;

    public function __construct($titre=null , $descrip=null)
    {
        $this->titre = $titre;
        $this->description = $descrip;
    }
    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }
    public function getTitre()
    {
        return $this->titre;
    }
    public function getDescription()
    {
        return $this->description;
    }
    public function setTitre($titre)
    {
        $this->titre = $titre;
    }
    public function setDescription($description)
    {
        $this->description = $description;
    }
}