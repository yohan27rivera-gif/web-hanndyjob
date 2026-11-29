<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Chatbot
 * 
 * @property int $id_chatbot
 * @property int|null $id_perfil_empleador
 * @property int|null $id_perfil_trabajador
 * @property string|null $consultas
 * @property string|null $informacion
 * @property string|null $preguntas_frecuentes
 * 
 * @property PerfilEmpleador|null $perfil_empleador
 * @property PerfilTrabajador|null $perfil_trabajador
 *
 * @package App\Models
 */
class Chatbot extends Model
{
	protected $table = 'chatbot';
	protected $primaryKey = 'id_chatbot';
	public $timestamps = false;

	protected $casts = [
		'id_perfil_empleador' => 'int',
		'id_perfil_trabajador' => 'int'
	];

	protected $fillable = [
		'id_perfil_empleador',
		'id_perfil_trabajador',
		'consultas',
		'informacion',
		'preguntas_frecuentes'
	];

	public function perfil_empleador()
	{
		return $this->belongsTo(PerfilEmpleador::class, 'id_perfil_empleador');
	}

	public function perfil_trabajador()
	{
		return $this->belongsTo(PerfilTrabajador::class, 'id_perfil_trabajador');
	}
}
