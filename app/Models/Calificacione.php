<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Calificacione
 * 
 * @property int $id_calificaciones
 * @property int $id_contratacion
 * @property int $id_perfil_trabajador
 * @property int $id_perfil_empleador
 * @property int $puntaje
 * @property string|null $comentarios
 * @property Carbon|null $fecha
 * 
 * @property Contratacion $contratacion
 * @property PerfilTrabajador $perfil_trabajador
 * @property PerfilEmpleador $perfil_empleador
 *
 * @package App\Models
 */
class Calificacione extends Model
{
	protected $table = 'calificaciones';
	protected $primaryKey = 'id_calificaciones';
	public $timestamps = false;

	protected $casts = [
		'id_contratacion' => 'int',
		'id_perfil_trabajador' => 'int',
		'id_perfil_empleador' => 'int',
		'puntaje' => 'int',
		'fecha' => 'datetime'
	];

	protected $fillable = [
		'id_contratacion',
		'id_perfil_trabajador',
		'id_perfil_empleador',
		'puntaje',
		'comentarios',
		'fecha'
	];

	public function contratacion()
	{
		return $this->belongsTo(Contratacion::class, 'id_contratacion');
	}

	public function perfil_trabajador()
	{
		return $this->belongsTo(PerfilTrabajador::class, 'id_perfil_trabajador');
	}

	public function perfil_empleador()
	{
		return $this->belongsTo(PerfilEmpleador::class, 'id_perfil_empleador');
	}
}
