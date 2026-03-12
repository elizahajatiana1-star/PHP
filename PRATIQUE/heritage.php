<?php
  class personne{
    public  string $nom ;
    
    public function afficher(){
        echo"nom:".$this->nom=$nom ;
    }

    class etudiant extends personne {
    
          public  string $note ;
          

         public function afficher(){
            
        parent::afficher() "<br>";
        echo"note:".$this->note=$note ;
    } 
  }   
}