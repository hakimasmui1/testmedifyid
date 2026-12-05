<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'master_items';

    protected $fillable = [
        'foto'
    ];

    public function kategoris()
    {
        return $this->belongsToMany(
            KategoriItems::class,
            'kategori_master_items',
            'master_item_id',
            'kategori_id'
        )->withTimestamps();
    }
}
