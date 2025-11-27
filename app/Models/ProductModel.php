<?php

namespace App\Models;

use App\Filters\ProductFilters;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductModel extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'manufacturer',
        'price',
        'description',
        'category',
    ];

    public function scopeFilter($query, ProductFilters $filters)
    {
        return $filters->apply($query);
    }

    public function battery(): HasOne
    {
        return $this->hasOne(BatteryModel::class, 'product_id', 'id');
    }

    public function solarPanel(): HasOne
    {
        return $this->hasOne(SolarPanelModel::class, 'product_id', 'id');
    }

    public function connector(): HasOne
    {
        return $this->hasOne(ConnectorModel::class, 'product_id', 'id');
    }
}
