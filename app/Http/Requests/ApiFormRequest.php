<?php

namespace App\Http\Requests;

use App\Traits\GeneralTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;

class ApiFormRequest extends FormRequest
{
    use GeneralTrait;


    protected function failedValidation(Validator $validator)
    {
        $errors = (new ValidationException($validator))->errors();
        if ($this->expectsJson()) {
            $errors = (new ValidationException($validator))->errors();
            $errors = array_merge(...array_values($errors));
            throw new HttpResponseException($this->returnErrors($errors));
        }
        parent::failedValidation($validator);
    }
}
