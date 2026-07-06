<?php

namespace App\Repositories\Category;

use App\Models\Category;
use App\Repositories\BaseRepository\IBaseRepository;
use Illuminate\Database\Eloquent\Model;
use mysql_xdevapi\Collection;

interface ICategoryRepository extends IBaseRepository
{
    public function getParents(int|string $withoutCurrentId = null,array|string $orderBy = ['title', 'asc'],int $limit=null);
    public function getParentsWithChilds();
    public function select(array|string $columns): static;
    function getCategoriesHaveProducts();
    public function update(Model $model, array $data): array;

}
