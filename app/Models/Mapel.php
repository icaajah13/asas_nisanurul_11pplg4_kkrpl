<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mapel extends Model
{
    protected $table = 'tbl_mapel';

    protected $primaryKey = 'id_mapel';

    public $timestamps = false;

    protected $fillable = [
        'nama_mapel',
        'deskripsi',
    ];

    public function guru(): HasMany
    {
        return $this->hasMany(Guru::class, 'id_mapel', 'id_mapel');
    }
}
