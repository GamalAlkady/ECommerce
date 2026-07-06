<?php

namespace App\Repositories\Product;
use App\Repositories\BaseRepository\BaseRepository;
use App\Repositories\BaseRepository\IBaseRepository;
use Illuminate\Database\Eloquent\Model;

interface IProductRepository extends IBaseRepository
{
    public function update(Model $model, array $data): array;
    public function featured(): ProductRepository;
    public function trend():ProductRepository;
    function whereCategorySlug(string $slug):static;
    function whereBrandSlug(string $slug):static;
    function priceBetween($price):static;

    public function getLatest($count);

    public function getNames();

}
