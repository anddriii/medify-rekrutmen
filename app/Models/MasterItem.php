<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function kategori()
    {
        return $this->belongsToMany(KategoriItem::class, 'master_item_kategori', 'master_item_id', 'kategori_item_id');
    }
}
