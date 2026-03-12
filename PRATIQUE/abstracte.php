<?php

abstract class Animal {
      abstract public function crier(); 
}

class chien extends Animal{
    public function crier(){
        echo "wouf";
    }   
}

class chat extends Animal{
    public function crier(){
        echo "miauo";
    }   
}
?>