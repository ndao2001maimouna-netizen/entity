<?php
    require_once "Eleve.php";
    require_once "AnneeScolaire.php";
    require_once "Classe.php";
    require_once "Utilisateur.php";
    require_once "StatutInscription.php"; ;

class Inscription{
    private ?int $id; 
    private AnneeScolaire $Annescolaire;
    private ?Eleve $eleve;
    private ?Classe $classe;
    private ?Utilisateur $utilisateur;
    private ?StatutInscription $statut;
  
    


    function __construct(?Eleve $eleve=null, ?Classe $classe=null, ?Utilisateur $utilisateur=null, ?StatutInscription $statut=null, AnneeScolaire $Annescolaire){        
         $this->eleve = $eleve;
         $this->classe = $classe;
         $this->utilisateur= $utilisateur;
        $this->Annescolaire= $Annescolaire;
        $this->statut = $statut;

        
    }

     public function getId(): ?int{
        return $this->id;
    }
     
      public function getEleve(): ?Eleve{
         return  $this->eleve;
    }

     public function getClasse():?Classe{
         return $this->classe;
    }

      public function getUtilisatteur(): ?Utilisateur{
         return $this->utilisatteur;
    }

     public function getStatut(): ?StatutInscription
    {
        return $this->statut;

    }
    public function getAnneeScolaire(): AnneeScolaire{
         return $this->anneScolaire;
    }
 
      public function setId(?int $id): void
    {
        $this->id = $id;
    }


    public function setEleve(?Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function setClasse(?Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;
    }

    public function setStatut(?StatutInscription $statut): void
    {
        $this->statut = $statut;
    }

     public function setAnnescolaire(AnneeScolaire $Annescolaire): void
    {
        $this->annescolaire = $annescolaire;
    }

     public static function toEntity(stdClass $obj): Inscription
    {
        $inscription = new Inscription(
        Eleve::toEntity($obj), 
        Classe::toEntity($obj), 
        Utilisateur::toEntity($obj),
        StatutInscription::toEntity($obj),
        AnneeScolaire::toEntity($obj));
        return $inscription;
    }
    
}

