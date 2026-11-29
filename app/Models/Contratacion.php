<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Contratacion
 * 
 * @property int $id_contratacion
 * @property int $id_perfil_empleador
 * @property Carbon|null $fecha_contratacion
 * @property Carbon|null $fecha_inicio
 * @property string $estado
 * @property string|null $observaciones
 * @property int|null $id_perfil_trabajador
 * 
 * @property PerfilEmpleador $perfil_empleador
 * @property PerfilTrabajador|null $perfil_trabajador
 * @property Collection|Calificacione[] $calificaciones
 *
 * @package App\Models
 */
class Contratacion extends Model
{
	protected $table = 'contratacion';
	protected $primaryKey = 'id_contratacion';
	public $timestamps = false;

	protected $casts = [
		'id_perfil_empleador' => 'int',
		'fecha_contratacion' => 'datetime',
		'fecha_inicio' => 'datetime',
		'id_perfil_trabajador' => 'int'
	];

	protected $fillable = [
		'id_perfil_empleador',
		'fecha_contratacion',
		'fecha_inicio',
		'estado',
		'observaciones',
		'id_perfil_trabajador'
	];

	public function perfil_empleador()
	{
		return $this->belongsTo(PerfilEmpleador::class, 'id_perfil_empleador');
	}

	public function perfil_trabajador()
	{
		return $this->belongsTo(PerfilTrabajador::class, 'id_perfil_trabajador');
	}

	public function calificaciones()
	{
		return $this->hasMany(Calificacione::class, 'id_contratacion');
	}
}
