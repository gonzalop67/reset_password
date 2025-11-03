<?php
class Conexion
{
    /**
     * PROPIEDADES PARA LA CONEXION
     */
    private string $Servidor = "localhost";
    private string $BaseDeDatos = "restore_password";
    private string $Usuario = "root";
    private string $Password = "";
    public string $sql;
    public $pps = null;

    private $Connector = null;

    /**
     * Método que se conecta a la base de datos
     */
    public function getConecction()
    {
        $this->Connector = new PDO(
            "mysql:host=" . $this->Servidor . ";dbname=" . $this->BaseDeDatos,
            $this->Usuario,
            $this->Password
        );

        $this->Connector->exec("set names utf8");

        return $this->Connector;
    }

    /**
     * LIBERAMOS RECURSOS DE LA BASE DE DATOS
     */
    public function closeDataBase()
    {
        if ($this->pps != null) {
            $this->pps = null;
        }

        if ($this->Connector != null) {
            $this->Connector = null;
        }
    }
}
