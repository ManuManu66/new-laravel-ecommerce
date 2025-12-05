<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PokemonSet extends Model
{
    protected $fillable = ['name', 'release_year'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}