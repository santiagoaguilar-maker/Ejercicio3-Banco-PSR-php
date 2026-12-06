<?php
 
namespace Model;
 
class Banco
{
    private string $nombre;
    /** @var Cliente[] */
    private array $clientes = [];
    private int $numeroDeClientes = 0;
 
    public function __construct(string $nom)
    {
        $this->nombre = $nom;
    }
 
    public function obtNombre(): string
    {
        return $this->nombre;
    }
 
    public function cambiarNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }
 
    public function adCliente(Cliente $clie): void
    {
        $this->clientes[] = $clie;
        $this->numeroDeClientes = count($this->clientes);
    }
 
    public function obtNumClientes(): int
    {
        return $this->numeroDeClientes;
    }
 
    public function obtCliente(int $posicion): ?Cliente
    {
        if ($posicion >= 0 && $posicion < $this->numeroDeClientes) {
            return $this->clientes[$posicion];
        }
        return null;
    }
 
    /**
     * @return Cliente[]
     */
    public function obtClientes(): array
    {
        return $this->clientes;
    }
}