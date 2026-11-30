<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PerfilEmpleador
 * 
 * @property int $id_perfil_empleador
 * @property string $razon_social
 * @property string $nit
 * @property string $correo
 * @property string $telefono
 * @property string|null $descripcion_empresa
 * @property string|null $direccion
 * @property string|null $ciudad
 * @property string|null $logo
 * @property int|null $id_user
 * 
 * @property User|null $user
 * @property Collection|Calificacione[] $calificaciones
 * @property Collection|Chatbot[] $chatbots
 * @property Collection|Contratacion[] $contratacions
 * @property Collection|OfertaEmpleo[] $oferta_empleos
 *
 * @package App\Models
 */
class PerfilEmpleador extends Model
{
	protected $table = 'perfil_empleador';
	protected $primaryKey = 'id_perfil_empleador';
	public $timestamps = false;

	protected $casts = [
		'id_user' => 'int'
	];

	protected $fillable = [
		'razon_social',
		'nit',
		'correo',
		'telefono',
		'descripcion_empresa',
		'direccion',
		'ciudad',
		'logo',
		'id_user'
	];

	/** URL pública del logo, o null si no tiene. */
	public function logoUrl(): ?string
	{
		return $this->logo ? asset('storage/'.$this->logo) : null;
	}

	/** Indica si la empresa ya tiene ofertas, contrataciones, etc. (entonces no se puede eliminar). */
	public function tieneRegistrosRelacionados(): bool
	{
		return $this->oferta_empleos()->exists()
			|| $this->contratacions()->exists()
			|| $this->calificaciones()->exists()
			|| $this->chatbots()->exists();
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}

	public function calificaciones()
	{
		return $this->hasMany(Calificacione::class, 'id_perfil_empleador');
	}

	public function chatbots()
	{
		return $this->hasMany(Chatbot::class, 'id_perfil_empleador');
	}

	public function contratacions()
	{
		return $this->hasMany(Contratacion::class, 'id_perfil_empleador');
	}

	public function oferta_empleos()
	{
		return $this->hasMany(OfertaEmpleo::class, 'id_perfil_empleador');
	}
}
