<?php

namespace App\Repositories\Product;

use App\Models\Product;
use App\Repositories\BaseRepository\BaseRepository;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProductRepository extends BaseRepository implements IProductRepository
{

    public function __construct(Product $product)
    {
        parent::__construct($product);
    }

    public function getLatest($count)
    {
        return Product::getLatest($count);
    }

    public function getNames()
    {
        return Product::with('category')->get()->pluck('name',"category.name");//->unique();
    }

    public function featured($status=1): ProductRepository{
         $this->withScope('featured',$status);
         return $this;
    }

    public function trend():static
    {
        $this->builder->where('is_trend',1);
        return $this;
    }

    public function whereCategorySlug(string $slug): static
    {
        return $this->whereRelationHas('category',$slug);
    }

    public function whereBrandSlug(string $slug): static
    {
        return $this->whereRelationHas('brand',$slug);
    }

    public function priceBetween($price): static
    {
        $this->builder->whereBetween('price',$price);
        return $this;
    }

    /**
     * @throws \Throwable
     */
    public function update(Model $model, array $data): array
    {
        return parent::save($model, $data);
    }
}
