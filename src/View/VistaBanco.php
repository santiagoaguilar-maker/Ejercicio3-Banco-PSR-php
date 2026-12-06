<?php
 
namespace View;
 
use Model\Banco;
use Model\Empresa;
use Model\Persona;
 
class VistaBanco
{
    public function mostrarTitulo(string $titulo): void
    {
        echo "<h2>=== {$titulo} ===</h2>";
    }
 
    public function mostrarSubtitulo(string $subtitulo): void
    {
        echo "<h3>{$subtitulo}</h3>";
    }
 
    public function mostrarMensaje(string $mensaje): void
    {
        echo "{$mensaje}<br>";
    }
 
    public function mostrarResumenBanco(Banco $banco): void
    {
        echo "Banco: {$banco->obtNombre()}<br>";
        echo "Número total de clientes: {$banco->obtNumClientes()}<br>";
    }
 
    public function mostrarTodosLosClientes(Banco $banco): void
    {
        $this->mostrarSubtitulo("1. Todos los nombres de los clientes del banco");
        $clientes = $banco->obtClientes();
 
        if (empty($clientes)) {
            $this->mostrarMensaje("No hay clientes registrados.");
            return;
        }
 
        foreach ($clientes as $indice => $cliente) {
            $num = $indice + 1;
            $this->mostrarMensaje("{$num}. {$cliente->obtNombre()}");
        }
    }
 
    public function mostrarPersonasYCedulas(Banco $banco): void
    {
        $this->mostrarSubtitulo("2. Nombres y cédulas de las personas clientes");
        $encontradas = false;
 
        foreach ($banco->obtClientes() as $cliente) {
            if ($cliente instanceof Persona) {
                $encontradas = true;
                $this->mostrarMensaje(
                    "Nombre: {$cliente->obtNombre()} | Cédula: {$cliente->obtIdentificacion()}"
                );
            }
        }
 
        if (!$encontradas) {
            $this->mostrarMensaje("No hay personas registradas en el banco.");
        }
    }
 
    public function mostrarEmpresasYRepresentantes(Banco $banco): void
    {
        $this->mostrarSubtitulo("3. Nombre y representante de cada empresa");
        $encontradas = false;
 
        foreach ($banco->obtClientes() as $cliente) {
            if ($cliente instanceof Empresa) {
                $encontradas = true;
                $this->mostrarMensaje(
                    "Empresa: {$cliente->obtNombre()} | Representante: {$cliente->obtRepresentante()}"
                );
            }
        }
 
        if (!$encontradas) {
            $this->mostrarMensaje("No hay empresas registradas en el banco.");
        }
    }
 
    public function mostrarClientesMenoresDeEdad(Banco $banco): void
    {
        $this->mostrarSubtitulo("4. Nombres de los clientes menores de edad (< 18 años)");
        $encontrados = false;
 
        foreach ($banco->obtClientes() as $cliente) {
            if ($cliente instanceof Persona && (int) $cliente->obtEdad() < 18) {
                $encontrados = true;
                $this->mostrarMensaje(
                    "{$cliente->obtNombre()} ({$cliente->obtEdad()} años)"
                );
            }
        }
 
        if (!$encontrados) {
            $this->mostrarMensaje("No hay clientes menores de edad.");
        }
    }
 
    public function mostrarClienteMasJoven(Banco $banco): void
    {
        $this->mostrarSubtitulo("5. Nombre y edad del cliente más joven");
        $masJoven = null;
 
        foreach ($banco->obtClientes() as $cliente) {
            if ($cliente instanceof Persona) {
                if ($masJoven === null || (int) $cliente->obtEdad() < (int) $masJoven->obtEdad()) {
                    $masJoven = $cliente;
                }
            }
        }
 
        if ($masJoven === null) {
            $this->mostrarMensaje("No hay personas registradas para comparar edades.");
            return;
        }
 
        $edadMinima = (int) $masJoven->obtEdad();
        foreach ($banco->obtClientes() as $cliente) {
            if ($cliente instanceof Persona && (int) $cliente->obtEdad() === $edadMinima) {
                $this->mostrarMensaje(
                    "Nombre: {$cliente->obtNombre()} | Edad: {$cliente->obtEdad()} años"
                );
            }
        }
    }
 
    public function mostrarClienteMasViejo(Banco $banco): void
    {
        $this->mostrarSubtitulo("6. Nombre y edad del cliente más viejo");
        $masViejo = null;
 
        foreach ($banco->obtClientes() as $cliente) {
            if ($cliente instanceof Persona) {
                if ($masViejo === null || (int) $cliente->obtEdad() > (int) $masViejo->obtEdad()) {
                    $masViejo = $cliente;
                }
            }
        }
 
        if ($masViejo === null) {
            $this->mostrarMensaje("No hay personas registradas para comparar edades.");
            return;
        }
 
        $edadMaxima = (int) $masViejo->obtEdad();
        foreach ($banco->obtClientes() as $cliente) {
            if ($cliente instanceof Persona && (int) $cliente->obtEdad() === $edadMaxima) {
                $this->mostrarMensaje(
                    "Nombre: {$cliente->obtNombre()} | Edad: {$cliente->obtEdad()} años"
                );
            }
        }
    }
 
    public function mostrarSeparador(): void
    {
        echo str_repeat('-', 60) . "<br>";
    }
}