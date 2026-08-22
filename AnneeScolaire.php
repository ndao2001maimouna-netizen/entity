<?php

class AnneeScolaire{          
    private ?int $id;
    private ?int $annee;
   


    function __construct(?int $id=null, ?int $annee= null){
        $this->id = $id; 
        $this->annee = $annee;
           

    }

     public function getId(): int{
        return $this->id;
    }

    public function getAnnee(): int{
        return $this->annee;

    }

    
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setAnnee(string $annee): void
    {
        $this->annee = $annee;
    }

     public static function toEntity(stdClass $obj): AnneeScolaire
    {
        return new AnneeScolaire(annee: $obj->annee);
    }
}

