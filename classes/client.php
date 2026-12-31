<?php

class Client{

    private string $nom;
    private string $prenom;
    private string $telephone;

    public function __construct($nom, $prenom, $telephone){
        if(strlen($nom) < 2 || strlen($nom) > 40){
            throw new InvalidArgumentException(
                "The name must contain between 2 and 40 characters."
            );
        }

        if(!preg_match('/^06[0-9]{8}$/', $telephone)){
            throw new InvalidArgumentException(
                "The telephone must follow this format: 06XXXXXXXX."
            );
        }


        $this-> nom = $nom;
        $this-> prenom = $prenom;
        $this-> telephone = $telephone;
    }

    public function nomComplet(){

        return  $this->prenom . " " . $this->nom ;
    }

    public function getNom(): string{
        return $this->nom;
    }

    public function getPrenom(): string{
        return $this->prenom;
    }

    public function getTelephone(): string{
        return $this->telephone;
    }

}