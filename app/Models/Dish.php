<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string $name
 * @property string $desc
 * @property string $photoPath
 * @property numeric $price
 * @property int $isAvailable
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish whereDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish whereIsAvailable($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish wherePhotoPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dish whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class Dish extends Model
{
    use HasFactory;

    public static function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'desc' => ['required', 'string'],
            'photo' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:10240'],
            'price' => ['required', 'decimal:2', 'min:0', 'max:999.99'],
            'isAvailable' => ['required', 'in:true,false,1,0,"true","false"'],
        ];
    }

    protected $fillable = [
        'name',
        'desc',
        'photoPath',
        'price',
        'isAvailable',
    ];

    protected $appends = [
        'photo_url',
    ];

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photoPath ? asset('storage/'.$this->photoPath) : null;
    }
}
