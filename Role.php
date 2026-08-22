<?php

class role{
    private ?int $id;
    private ?string  $nomrole;
   

    function __construct(?int $id=null, ?string $nomrole=''){
          $this-> id = $id;
          $this->nomrole = $nomrole;

     }

      public function getId(): int{
        return $this->id;
    }
     
      public function getNomRole(): string{
          return   $this->nomrole;
      }

        public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomRole(string $nomrole): void
    {
        $this->nomrole = $nomrole;
    }


    public static function toEntity(stdClass $obj): self
    {
        return new self(nomrole: $obj->nomrole);
    }
}





