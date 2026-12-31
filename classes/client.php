<?php

class Client{

    public $nom;
    public $prenom;

    public function __construct($nom, $prenom){
        $this-> nom = $nom;
        $this-> prenom = $prenom;
    }

    public function nomComplet(){
        return  $this->nom. " " . $this->prenom;
    }
}