<?php

namespace App\Models\investigacion;

use App\Models\general\GnralPersonal;
use App\Models\User;

/**
 * Usuario visto desde Investigación: las relaciones que el modelo User del sistema original
 * (NuevosModulosTesvb) traía y que el User de este proyecto no tiene. Misma tabla users.
 */
class InvUsuario extends User
{
    protected $table = 'users';

    public function gnralPersonal()
    {
        return $this->hasOne(GnralPersonal::class, 'tipo_usuario', 'id');
    }

    public function gnralAlumno()
    {
        return $this->hasOne(\App\Alumnos::class, 'id_usuario', 'id');
    }

    public function rolesInvestigador()
    {
        return $this->hasMany(InvInvestigador::class, 'id_usuario', 'id');
    }

    public function rolesEstudiante()
    {
        return $this->hasMany(InvEstudiante::class, 'id_usuario', 'id');
    }

    public function informacionPersonal()
    {
        return $this->tipo_usuario == 1 ? $this->gnralAlumno() : $this->gnralPersonal();
    }

    public function investigador($idPeriodo)
    {
        return InvInvestigador::delUsuario($this->id, $idPeriodo);
    }
}
