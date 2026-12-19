<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $name
 * @property string|null $email
 * @property string|null $company
 * @property string|null $ip_address
 */
class CatalogDownload extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'ip_address',
    ];
}
