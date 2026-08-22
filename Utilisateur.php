<?php
 require_once "Role.php";
class Utilisateur{
    private ?int $id;
    private ?string $nom;
    private ?string $prenom;
    private ?string $email;
    private ?Role $role;
   

    function __construct(?int $id = null, ?string $nom ='', ?string $prenom ='', ?string $email='', ?Role $role=null){
          $this->id = $id;
         $this->nom = $nom;
         $this->prenom = $prenom;
         $this->email = $email;
        $this->role = $role;
        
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

     public function getEmail():?string{
       return $this->email;
    }

    public function getRole(): Role
    {
        return $this->role;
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

     public function setEmail(?string $emai):string{
       return $this->email = $email;
    }

    public function setRole(?ROle $role): void
    {
        $this->role = $role;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(
          nom: $obj->user_nom,
           prenom: $obj-> user_prenom,
            email: $obj->email,
            role: Role::toEntity($obj)
        );
    }
}














