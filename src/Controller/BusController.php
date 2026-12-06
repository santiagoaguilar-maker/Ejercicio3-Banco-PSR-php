<?php
 
namespace Controller;
 
use Model\Banco;
use Model\Empresa;
use Model\Persona;
use View\VistaBanco;
 
class BancoController
{
    private VistaBanco $vista;
 
    public function __construct(VistaBanco $vista)
    {
        $this->vista = $vista;
    }
 
    public function mostrarTitulo(string $titulo): void
    {
        $this->vista->mostrarTitulo($titulo);
    }
 
    public function mostrarBanco(): void
    {
        $banco = new Banco("Banco Horizonte S.A.");
 
        // Registro de clientes (Personas y Empresas)
        $banco->adCliente(new Persona("1020458912", "Camila Rodríguez", 29));
        $banco->adCliente(new Persona("1098745123", "Mateo Vargas", 15));
        $banco->adCliente(new Empresa("900451289-3", "TecnoAndes S.A.S.", "Laura Gómez"));
        $banco->adCliente(new Persona("1014239087", "Sofía Martínez", 17));
        $banco->adCliente(new Empresa("800912340-1", "Logística del Sur Ltda.", "Carlos Mendoza"));
        $banco->adCliente(new Persona("19345810", "Hernando Castillo", 72));
        $banco->adCliente(new Persona("1102345981", "Valeria Peña", 11));
 
        // Resumen inicial del banco
        $this->vista->mostrarResumenBanco($banco);
        $this->vista->mostrarSeparador();
 
        // Listado 1: Todos los nombres de los clientes
        $this->vista->mostrarTodosLosClientes($banco);
        $this->vista->mostrarSeparador();
 
        // Listado 2: Nombres y cédulas de las personas clientes
        $this->vista->mostrarPersonasYCedulas($banco);
        $this->vista->mostrarSeparador();
 
        // Listado 3: Nombre y representante de cada empresa
        $this->vista->mostrarEmpresasYRepresentantes($banco);
        $this->vista->mostrarSeparador();
 
        // Listado 4: Nombres de los clientes menores de edad
        $this->vista->mostrarClientesMenoresDeEdad($banco);
        $this->vista->mostrarSeparador();
 
        // Listado 5: Nombre y edad del cliente más joven
        $this->vista->mostrarClienteMasJoven($banco);
        $this->vista->mostrarSeparador();
 
        // Listado 6: Nombre y edad del cliente más viejo
        $this->vista->mostrarClienteMasViejo($banco);
        $this->vista->mostrarSeparador();
    }
}