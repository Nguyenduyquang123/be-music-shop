<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Các thuộc tính có thể gán hàng loạt (Mass Assignable).
     */
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'thumbnail',
        'short_description',
        'description',
        'price',
        'sale_price',
        'stock',
        'is_featured',
        'is_active',
        'view_count',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    /**
     * Ép kiểu dữ liệu (Casting).
     */
    protected $casts = [
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
        'price'       => 'decimal:2',
        'sale_price'  => 'decimal:2',
        'view_count'  => 'integer',
        'stock'       => 'integer',
    ];

    /**
     * Quan hệ: Sản phẩm thuộc về một Danh mục.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Quan hệ: Sản phẩm thuộc về một Thương hiệu.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
    public function images()
{
    return $this->hasMany(ProductImage::class);
}

public function specifications()
{
    return $this->hasMany(ProductSpecification::class);
}
}