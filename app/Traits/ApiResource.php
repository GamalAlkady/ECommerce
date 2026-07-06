<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResource
{
    private static $response;
    public static function getCollection($data, array $additional = [], bool $toResponse = true):static|JsonResponse
    {
        $collection = static::collection($data);
        if (count($additional) > 0)
            $collection->additional($additional);
        if ($toResponse)
            return $collection->response();
        return $collection;
    }

    public static function getOne($data, array $additional = [], bool $toResponse = true): static|JsonResponse
    {
        $resource = (new static($data));
        if (count($additional) > 0)
            $resource->additional($additional);
        if ($toResponse)
            return $resource->response();
        return $resource;
    }


}
