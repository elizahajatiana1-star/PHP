<?php

require_once 'fonction.php';
require_once 'simple.php';
require_once 'encapsulation.php';
require_once 'heritage.php';
require_once 'abstraite.php';
require_once 'connexion.php';
require_once 'bonus.php';




//exo1
echo "moyenne:".calculerMoyenne(10,15,20);

//exo2
$etu1=new Etudiant ("jean" , 15);
$etu1->afficher();


// EXO3
$compteBancaire =new compteBancaire();
    $compteBancaire->deposer(10000);
    $compteBancaire->retrait(10000);
    echo $compteBancaire->getsolde();


// EXO4
$p=new etudiant("FIDERANA", 14);
$p->afficher();


// exo5
$chien1=new chien();
echo $chien->crier();
$chat1=new chat();
echo $chat->crier();

//exo6
include 'config/connexion.php';


//bonus
$t1 = new test();
$t2=new test();


?>



