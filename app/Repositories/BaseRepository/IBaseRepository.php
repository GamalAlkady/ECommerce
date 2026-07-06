<?php

namespace App\Repositories\BaseRepository;

use App\Http\Resources\ApiResource;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;

interface IBaseRepository
{
    public function new():static;
    public function with(array|string $relations):static;
    public function without(array|string $relations):static;
     function paginate(int $perPage,array|string $with = null): LengthAwarePaginator;
     function get(): Collection;
     function limit(int $limit): Collection;
     function pluck($column,$key): array;
     function filterFields(): BaseRepository;
     function search($value): static;
     function orderBy(array|string $sort): static;

    function withScope(string $scope): static;
    function withoutScopes(array|string $scopes): static;

     function getAll(): LengthAwarePaginator|Collection;
     function getById(int $id): Model;
     function getBySlug(string $slug): object;

     function whereRelationHas($relation,$value,$column='slug',callable $callBack=null):static;

     function create(array $data): Model;
     function save(Model $model,array $data):array;
     function updateOrCreate(array $where,array $data):Model;
     function delete(Model $model):bool;
}
