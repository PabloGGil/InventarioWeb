<?php
namespace App\Modelo\Servicios;

use App\Modelo\Repositorios\RepoTipoEquipo;

class ServicioTipoEq{

    private RepoTipoEquipo $repoTipoEq;

    public function __construct(RepoTipoEquipo $repo) {
        $this->repoTipoEq = $repo;
    }

}
