<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Character
 * 
 * @property int $id
 * @property string $name
 * @property string|null $real_name
 * @property string|null $gender
 * @property int|null $id_universe
 * 
 * @property Universe|null $universe
 *
 * @package App\Models
 */
class Character extends Model
{
	protected $table = 'characters';
	public $timestamps = false;

	protected $casts = [
		'id_universe' => 'int'
	];

	protected $fillable = [
		'name',
		'real_name',
		'gender',
		'id_universe'
	];

	public function universe()
	{
		return $this->belongsTo(Universe::class, 'id_universe');
	}
}
