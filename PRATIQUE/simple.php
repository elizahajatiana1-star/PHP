<?php
  class personne{
    public  string $nom ;
    public  string $note ;

    public function__construct($nom , $note){
        $this->nom=$nom;
        $this->note=$note;
    }
    
    public function afficher(){
        echo"nom:".$this->nom=$nom."<br>";
        echo"note:".$this->note=$note ;
    }
  }
  