<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Universe
 * 
 * @property int $id
 * @property string $universe
 * @property string $company
 * @property string $age
 * 
 * @property Collection|Character[] $characters
 *
 * @package App\Models
 */
class Universe extends Model
{
	protected $table = 'universes';
	public $timestamps = false;

	protected $fillable = [
		'universe',
		'company',
		'age'
	];

	public function characters()
	{
		return $this->hasMany(Character::class, 'id_universe');
	}
}
