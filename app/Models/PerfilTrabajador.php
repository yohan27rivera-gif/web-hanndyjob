<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PerfilTrabajador
 * 
 * @property int $id_perfil_trabajador
 * @property string|null $nombre
 * @property string|null $apellido
 * @property string|null $tipo_documento
 * @property string|null $numero_documento
 * @property string|null $correo
 * @property string|null $telefono
 * @property string|null $profesion
 * @property string|null $experiencia
 * @property string|null $descripcion
 * @property string|null $direccion
 * @property string|null $disponibilidad
 * @property string|null $foto_perfil
 * @property int|null $id_user
 *
 * @property User|null $user
 * @property Collection|Calificacione[] $calificaciones
 * @property Collection|Chatbot[] $chatbots
 * @property Collection|Contratacion[] $contratacions
 * @property Collection|OfertaEmpleo[] $oferta_empleos
 * @property Collection|Postulacion[] $postulacions
 *
 * @package App\Models
 */
class PerfilTrabajador extends Model
{
	protected $table = 'perfil_trabajador';
	protected $primaryKey = 'id_perfil_trabajador';
	public $timestamps = false;

	protected $fillable = [
		'nombre',
		'apellido',
		'tipo_documento',
		'numero_documento',
		'correo',
		'telefono',
		'profesion',
		'experiencia',
		'descripcion',
		'direccion',
		'disponibilidad',
		'foto_perfil',
		'id_user'
	];

	protected $casts = [
		'id_user' => 'int'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}

	public function calificaciones()
	{
		return $this->hasMany(Calificacione::class, 'id_perfil_trabajador');
	}

	public function chatbots()
	{
		return $this->hasMany(Chatbot::class, 'id_perfil_trabajador');
	}

	public function contratacions()
	{
		return $this->hasMany(Contratacion::class, 'id_perfil_trabajador');
	}

	public function oferta_empleos()
	{
		return $this->hasMany(OfertaEmpleo::class, 'id_perfil_trabajador');
	}

	public function postulacions()
	{
		return $this->hasMany(Postulacion::class, 'id_perfil_trabajador');
	}
}
