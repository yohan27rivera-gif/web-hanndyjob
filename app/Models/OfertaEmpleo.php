<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class OfertaEmpleo
 * 
 * @property int $id_oferta
 * @property int $id_perfil_empleador
 * @property int|null $id_perfil_trabajador
 * @property string $titulo
 * @property string|null $descripcion
 * @property string|null $salario
 * @property string|null $ubicacion
 * @property string|null $tipo_contrato
 * @property string|null $jornada
 * @property Carbon|null $fecha_publicacion
 * @property string $estado
 * 
 * @property PerfilEmpleador $perfil_empleador
 * @property PerfilTrabajador|null $perfil_trabajador
 * @property Collection|Postulacion[] $postulacions
 *
 * @package App\Models
 */
class OfertaEmpleo extends Model
{
	protected $table = 'oferta_empleo';
	protected $primaryKey = 'id_oferta';
	public $timestamps = false;

	protected $casts = [
		'id_perfil_empleador' => 'int',
		'id_perfil_trabajador' => 'int',
		'fecha_publicacion' => 'datetime'
	];

	protected $fillable = [
		'id_perfil_empleador',
		'id_perfil_trabajador',
		'titulo',
		'descripcion',
		'salario',
		'ubicacion',
		'tipo_contrato',
		'jornada',
		'fecha_publicacion',
		'estado'
	];

	public function perfil_empleador()
	{
		return $this->belongsTo(PerfilEmpleador::class, 'id_perfil_empleador');
	}

	public function perfil_trabajador()
	{
		return $this->belongsTo(PerfilTrabajador::class, 'id_perfil_trabajador');
	}

	public function postulacions()
	{
		return $this->hasMany(Postulacion::class, 'id_oferta');
	}
}
