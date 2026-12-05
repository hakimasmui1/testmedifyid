<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriItems extends Model
{
    use HasFactory;

    protected $table = 'kategori_items';

    public function items()
    {
        return $this->belongsToMany(
            MasterItem::class,
            'kategori_master_items',
            'kategori_id',
            'master_item_id'
        )->withTimestamps();
    }
}
