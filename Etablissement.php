<?php

class Etablissement
{
    private ?int $id;
    private string $nomEtablissement;

    public function __construct(?int $id = null,string $nomEtablissement = '') {
        $this->id = $id;
        $this->nomEtablissement = $nomEtablissement;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomEtablissement(): string
    {
        return $this->nomEtablissement;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setNomEtablissement(string $nomEtablissement): void
    {
        $this->nomEtablissement = $nomEtablissement;
    }

    public static function toEntity(stdClass $obj): Etablissement
    {
        return new Etablissement(
            $obj->id ?? null,
            $obj->nometablissement ?? '' );
    }
}