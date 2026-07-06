<?php

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ApiStatus;

abstract class BaseResource extends JsonResource
{
    public function __construct($resource=null)
    {
        parent::__construct($resource);
    }
    /**
     * @param $data
     * @param bool $toResponse
     * @param array $additional
     * @return JsonResponse|AnonymousResourceCollection|mixed
     */
    public  function getCollection($data, bool $toResponse = false, array $additional = [])
    {
        $this->resource = static::collection($data);
        if (count($additional) > 0)
            $this->resource->additional($additional);
        if ($toResponse)
            return $this->resource->response();
        return $this->resource;
    }

    public  function getOne($data, array $additional = [], bool $toResponse = false): JsonResponse|ApiResource
    {
        $this->resource=$data;
        if (count($additional) > 0)
            $this->additional($additional);
        if ($toResponse)
            return $this->response();
        return $this;
    }

    public function ok($type=''): JsonResponse
    {
        return $this->getResponse(200,($type=='')?'Success':"$type Successfully");
    }

    public function created(): JsonResponse
    {
        return $this->getResponse(ApiStatus::HTTP_CREATED,'Created Successfully');
    }

    public function getResponse($code,$message): JsonResponse
    {
        $this->additional = array_merge(['code'=>$code,'message'=>$message],$this->additional);
        return $this->response();
    }

}
