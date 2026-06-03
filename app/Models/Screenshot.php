<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Screenshot extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_path',
        'original_name',
        'file_size',
    ];

    /*
    |--------------------------------------------------------------------------
    | Accessor - Get Full Image URL
    |--------------------------------------------------------------------------
    */

// App\Models\Screenshot.php

public function getImageUrlAttribute()
{
    // Use web URL instead of local file path
    return asset('storage/screenshots/' . $this->filename);
}


}
