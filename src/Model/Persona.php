<?php
 
namespace Model;
 
class Persona extends Cliente
{
    private string $cedula;
    private int $edad;
 
    public function __construct(string $ced, string $nom, int $ed)
    {
        parent::__construct($nom);
        $this->cedula = $ced;
        $this->edad = $ed;
    }
 
    public function obtIdentificacion(): string
    {
        return $this->cedula;
    }
 
    public function obtEdad(): string
    {
        return (string) $this->edad;
    }
 
    // PHP 8 admite identificadores UTF-8 como cumplirAños() tal como figura en el UML.
    public function cumplirAños(): void
    {
        $this->edad++;
    }
}
 