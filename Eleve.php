<?php
 require_once "Responsable.php";
   

class Eleve{
    private ?int $id;
    private ?string $nom;
    private ?string $prenom;
    private ?string $matricule;
    private ?\Datetime $dateNaissance;
    private ?Responsable $responsable;
 
    function __construct(?int $id = null, ?string $nom ='', ?string $prenom ='', ?string $matricule = '', ?Datetime $dateNaissance=null, ?Responsable $responsable=null){
         $this->id = $id;
         $this->nom = $nom;
         $this->prenom = $prenom;
         $this->matricule = $matricule;
         $this->dateNaissance = $dateNaissance;
         $this->responsable= $responsable;
       

    }
    
        public function getId():?int{
            return $this->id;
        }
        
        public function getNom():?string{
        return $this->nom;
        }
        public function getPrenom():?string{
        return $this->prenom;
        }
        
        public function getMatricule():?string{
        return $this->matricule;
        }
        
        public function getDateNaissance(): ?\Datetime{
        return $this->dateNaissance;
        }
    
        public function getResponsable():?Responsable{
        return $this->responsable;
        }



        public function setId(?int $id): void
        {
            $this->id = $id;
        }

        public function setNom(?string $nom): void
        {
            $this->nom = $nom;
        }

        public function setPrenom(?string $prenom): void
        {
            $this->prenom = $prenom;
        }

        public function setMatricule(?string $matricule): void
        {
            $this->matricule = $matricule;
        }

        public function setDateNaissance(?\DateTime $dateNaissance): void
        {
            $this->dateNaissance = $dateNaissance;
        }

        public function setResponsable(?Responsable $responsable): void
        {
            $this->responsable = $responsable;
        }

        public static function toEntity(stdClass $obj): self
    {
        return new self(
            nom: $obj->eleve_nom,
            prenom: $obj->eleve_prenom,
            matricule: $obj->matricule,
            dateNaissance: new \DateTime($obj->datenaissance),
            responsable: Responsable::toEntity($obj)
           
        );
    }
    
}

