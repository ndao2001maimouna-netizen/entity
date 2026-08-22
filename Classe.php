<?php
 require_once "Etablissement.php";

class Classe{
     private ?int $id;
     private ?string $nomClasse; 
      private ?Etablissement $etablissement;


     function __construct(?int $id=null, ?string $nomclasse = '',  ?Etablissement $etablissement=null){
          $this-> id = $id;
          $this->nomClasse = $nomclasse;
          $this->etablissement=$etablissement;
      

     }

      public function getId(): ?int{
        return $this->id;
    }
     
      public function getNomClasse(): ?string{
          return  $this->nomClasse ;
      }

      public function getEtablissement(): Etablissement
    {
        return $this->etablissement;
    }


    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setNomClasse(?string $nom): void
    {
        $this->nomClasse = $nomClasse;

    }

    public function setEtablissement(Etablissement $etablissement): void
    {
        $this->etablissement = $etablissement;
    }


    public static function toEntity(stdClass $obj): Classe
    {
        return new Classe(
            nomclasse: $obj->nomclasse, 
            etablissement: Etablissement::toEntity($obj)
            );
    }
      
}





