<?php
class compteBancaire{
    private  $solde = 0;
    public function deposer($montant){
       if ($montant > 0){
         $this->solde += $montant;
       }
    }

    public function retrait($montant){
        if ($montant>0 && ($this->solde - $montant)>0)
        {
            $this->solde -= $montant;
        }else{
            echo "operation impossible : solde insuffisant.";
        }
    }


    public function getsolde() :{
            return $this->solde;
    } 
}
//appel
   
    $compteBancaire =new compteBancaire();
    $compteBancaire->deposer(10000);
    $compteBancaire->retrait(10000);
    echo $compteBancaire->getsolde();
?>
