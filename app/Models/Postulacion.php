<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Postulacion
 * 
 * @property int $id_postulacion
 * @property int $id_perfil_trabajador
 * @property int $id_oferta
 * @property Carbon|null $fecha_postulacion
 * @property string $estado
 * @property string|null $mensaje
 * 
 * @property PerfilTrabajador $perfil_trabajador
 * @property OfertaEmpleo $oferta_empleo
 *
 * @package App\Models
 */
class Postulacion extends Model
{
	protected $table = 'postulacion';
	protected $primaryKey = 'id_postulacion';
	public $timestamps = false;

	protected $casts = [
		'id_perfil_trabajador' => 'int',
		'id_oferta' => 'int',
		'fecha_postulacion' => 'datetime'
	];

	protected $fillable = [
		'id_perfil_trabajador',
		'id_oferta',
		'fecha_postulacion',
		'estado',
		'mensaje'
	];

	public function perfil_trabajador()
	{
		return $this->belongsTo(PerfilTrabajador::class, 'id_perfil_trabajador');
	}

	public function oferta_empleo()
	{
		return $this->belongsTo(OfertaEmpleo::class, 'id_oferta');
	}
}
