<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ShippingRequest extends ApiFormRequest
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
            $this->mergeIfMissing(['currency_id'=>baseCurrency()]);

            return [
            'type'=>'string|required',
            'price'=>'required|numeric',
            'currency_id'=>'required|exists:currencies,id',
            'status'=>'required|in:active,inactive'
        ];
    }
}
