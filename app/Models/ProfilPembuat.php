<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPembuat extends Model
{
    protected $table = 'profil_pembuat';

    protected $fillable = [
        'nama',
        'kelas',
        'email',
        'tentang',
        'foto',
    ];
}
