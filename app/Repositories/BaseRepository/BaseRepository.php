<?php

namespace App\Repositories\BaseRepository;

use App\Models\Scopes\ActiveScope;
use App\Traits\GeneralTrait;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use JetBrains\PhpStorm\ArrayShape;
use Throwable;


abstract class BaseRepository implements IBaseRepository
{
    use GeneralTrait;

    protected Builder $builder;
    private Model $model;

    public function __construct(Model $model,$columnScope='status',$valueScope='active')
    {
        if ($columnScope)
            $model::addGlobalScope('active',new ActiveScope($columnScope,$valueScope));
        $this->model=$model;
        $this->builder=$model::query();

    }

    public function new():static
    {
        $this->builder=$this->model->newQuery();
        return $this;
    }
    public function with(array|string $relations): static
    {
        $this->builder->with($relations);
       return $this;
    }
    public function without(array|string $relations): static
    {
        $this->builder->without($relations);
       return $this;
    }

    public function paginate(int $perPage=10,array|string $with = null): LengthAwarePaginator
    {
        if ($with) $this->builder->with($with);
        return $this->builder->paginate($perPage)->withQueryString();
    }


    public function get(array|string $with = null,int $limit=null): Collection
    {
        if ($with) $this->builder->with($with);
        if ($limit) $this->builder->limit($limit);
        return $this->builder->get();
    }

    public function limit(int $limit): Collection
    {
        return $this->builder->limit($limit)->get();
    }

    public function pluck($column, $key): array
    {
        return $this->builder->pluck($column,$key)->toArray();
    }

    public function filterFields(array $queries = []): BaseRepository
    {
        if (!empty($queries['fields'])) {
            $this->builder->select(explode(',', $queries['fields']));
            unset($queries['fields']);
        }
        return $this;
    }

    public function orderBy(array|string $sort): static
    {
        $this->withoutScopes('orderBy');
        if (!empty($sort['sortBy'])) {
            $field = explode(',', $sort['sortBy']);
            $direction = isset($field[1]) ? 'desc' : 'asc';
            $this->builder->orderBy($field[0], $direction);
            unset($sort['sortBy']);
        } elseif (is_array($sort) and count($sort) == 2) {
            $this->builder->orderBy($sort[0], $sort[1]);
        } elseif (is_string($sort)) {
            $this->builder->orderByDesc($sort);
        }

        return $this;
    }
    protected function sort(array $query): BaseRepository
    {
        $this->withoutScopes('orderBy');
        if (!empty($query['sortBy'])) {
            $field = explode(',', $query['sortBy']);
            $direction = isset($field[1]) ? 'desc' : 'asc';
            $this->builder->orderBy($field[0], $direction);
            unset($query['sortBy']);
        }
        return $this;
    }

    public function search($value): static
    {

        $collection = $this->model->search($value)->get();
        if (count($collection))
            $this->builder =$collection->toQuery();
        else
            $this->builder=$this->model::query()->whereNull('id');
//        $this->builder=$data->toQuery();
//        $this->builder=$this->model::query();
//        unset($queries['fields']);
//        unset($queries['sortBy']);
//
//        foreach ($queries as $key => $value)
//            $this->builder->where($key, 'like', '%' . $value . '%');
        return $this;
    }

    public function withScope(string $scope,$value=null): static
    {
        $this->builder = $this->builder->{$scope}($value);
        return $this;
    }

    public function withoutScopes(array|string $scopes=null): static
    {
        if (is_null($scopes)) $this->builder = $this->builder->withoutGlobalScopes();
        elseif (is_array($scopes)) $this->builder = $this->builder->withoutGlobalScopes($scopes);
        else $this->builder = $this->builder->withoutGlobalScope($scopes);
        return $this;
    }

    /**
     * @param array|string $queries
     * @param bool $all
     * @param array|string|null $with
     * @param int $perPage
     * @return LengthAwarePaginator|Collection
     */
    public function getAll(array|string $queries = [], bool $all = false, array|string $with = null,int $perPage=10): LengthAwarePaginator|Collection
    {
        $this->filterFields($queries)
            ->sort($queries)
//            ->search($queries)
        ;

        if ($with) $this->builder->with($with);
        if ($all) $data = $this->get();
        else $data = $this->paginate($perPage);
        return $data;
    }

    public function getById(int $id): Model
    {
        return $this->builder->findOrFail($id);
    }

    public function getBySlug(string $slug): object
    {
        return $this->builder->where('slug',$slug)->first();
    }

    public function whereRelationHas($relation, $value, $column = 'slug', callable $callBack = null): static
    {
        $this->builder->whereHas($relation,function (Builder $builder) use ($column,$value,$callBack){
            $builder->where($column,$value);
            if ($callBack) $callBack($builder);
        });
        return $this;
    }

    public function create(array $data): Model
    {
        return $this->builder->create($data);
    }

    /**
     * @param Model $model
     * @param array $data
     * @param callable|null $beforeSave
     * @param callable|null $afterSave
     * @return array
     * @throws Throwable
     */
    #[ArrayShape(['model' => "\Illuminate\Database\Eloquent\Model", 'status' => "string", 'msg' => "mixed"])]
    public function save(Model $model, array $data, callable $beforeSave=null, callable $afterSave=null): array
    {
        $response=['model'=>$model,'status'=>'warning','msg'=>__("You don't change any thing")];
        $model->fill($data);
        if ($model->isDirty()) {
            if($beforeSave) $beforeSave($model);
            $model->saveOrFail();
            if($afterSave) $afterSave($model);
            $response['status']='success';
            $response['msg']=__('Successfully updated');
        }
        return $response;
    }

    public function updateOrCreate(array $where, array $data): Model
    {
        return $this->builder->updateOrCreate($where,$data);
    }

    public function delete(Model $model): bool
    {
        return $model->delete();
    }
}
