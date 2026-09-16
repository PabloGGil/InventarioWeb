<?php
namespace App\Vista;
use App\Infra\Container\Container;
use App\Modelo\Entidades\Estados;
use App\Modelo\Repositorios\RepoEstado;

$contenedor=Container::getInstance();
// $db=$contenedor->get('db');
$estado=$contenedor->get(RepoEstado::class);
$resultado=$estado->findAll();
var_dump($resultado);