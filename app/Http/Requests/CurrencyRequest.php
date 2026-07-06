<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CurrencyRequest extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        if ($this->has('base')) $this->mergeIfMissing(['active'=>1]);
        else $this->mergeIfMissing(['base'=>0,'active'=>0]);

        return [
            'code'=>['required','string','max:100',Rule::unique('currencies')->ignore($this->currency?->id)],
            'name'=>'string|required',
            'active'=>'sometimes|in:1,0',
            'base'=>'sometimes|in:1,0',
        ];
    }
}
