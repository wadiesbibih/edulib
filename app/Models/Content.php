<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $body
 * @property string|null $pdf_path
 * @property string $type
 * @property string $division
 * @property int $year
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static> where(string $column, mixed $value = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static> orderByDesc(string $column)
 * @method static \Illuminate\Database\Eloquent\Builder<static> whereIn(string $column, array $values)
 * @method static \Illuminate\Database\Eloquent\Builder<static> whereHas(string $relation, \Closure $callback = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static> with(string|array $relations)
 * @method static \Illuminate\Pagination\LengthAwarePaginator paginate(int $perPage = 15, array $columns = ['*'])
 * @method static \App\Models\Content|null find(int|string $id)
 * @method static \App\Models\Content findOrFail(int|string $id)
 * @method static \Illuminate\Database\Eloquent\Builder<static> query()
 */
class Content extends Model
{
    protected $fillable = ["title", "body", "pdf_path", "type", "division", "year"];

    protected $casts = [
        "year" => "integer",
    ];

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}