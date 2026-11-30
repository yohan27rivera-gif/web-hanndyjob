<?php

namespace App\Support;

/**
 * Nombres de los roles de HanndyJob (guardados con Spatie Laravel Permission).
 */
final class Roles
{
    public const TRABAJADOR = 'trabajador';

    public const EMPLEADOR = 'empleador';

    public const TODOS = [self::TRABAJADOR, self::EMPLEADOR];
}
