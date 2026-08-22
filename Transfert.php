<?php

 require_once "Inscription.php";
 require_once "StatutTransfert.php";
class transfere{
    private int $id;
    private string $ecoleEntrant;
    private string $ecoleSortant ;
    private Inscription $inscription;
     private StatutTransfert $statut;
    function __construct(int $id, string $ecoleEntrant, string $ecoleSortant,  Inscription $inscription, StatutTransfert $statut){
         $this->id = $id;
         $this->ecoleEntrant = $ecoleEntrant;
         $this->ecoleSortant = $ecoleSortant;
         $this->inscription = $inscription;
         $this->statut = $statut;

    }

     public function getId(): int{
        return $this->id;
    }

     public function getEcoleEntrant(): string{
        return $this->ecoleEntrant;
    }

     public function getEcoleSortrant(): string{
        return $this->ecoleSortant;
    }

    public function getInscription (): Inscription {
        return $this->inscription;
    }

    public function getStatut(): StatutTransfert
    {
        return $this->statut;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEcoleEntrant(string $ecoleEntrant): void
    {
        $this->ecoleEntrant = $ecoleEntrant;
    }

    public function setEtablissementSortant(string $ecoleSortant): void
    {
        $this->ecoleSortant = $ecoleSortant;
    }

     public function setStatut(StatutTransfert $statut): void
    {
        $this->statut = $statut;
    }
    public function setInscription(Inscription $inscription): void
    {
        $this->inscription = $inscription;
    }

    public static function toEntity(\stdClass $obj): self
    {
        return new self(
            ecoleEntrant: $obj->ecoleEntrant,
            ecoleSortant: $obj->ecoleSortant,
            inscription: Inscription::toEntity($obj),
           statutTransfert: StatutTransfert::toEntity($obj)
        );
    }
    

}















