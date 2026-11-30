<?php

namespace App\Policies;

use App\Models\OfertaEmpleo;
use App\Models\User;

/**
 * Quién puede ver, editar o eliminar una oferta.
 * Un empleador solo puede manejar las ofertas de SU empresa.
 * Laravel encuentra esta clase sola por el nombre (OfertaEmpleo → OfertaEmpleoPolicy).
 */
class OfertaEmpleoPolicy
{
    public function view(User $user, OfertaEmpleo $oferta): bool
    {
        return $this->esDueno($user, $oferta);
    }

    public function update(User $user, OfertaEmpleo $oferta): bool
    {
        return $this->esDueno($user, $oferta);
    }

    public function delete(User $user, OfertaEmpleo $oferta): bool
    {
        return $this->esDueno($user, $oferta);
    }

    private function esDueno(User $user, OfertaEmpleo $oferta): bool
    {
        $perfilId = $user->perfilEmpleador()->value('id_perfil_empleador');

        return $perfilId !== null && (int) $oferta->id_perfil_empleador === (int) $perfilId;
    }
}
