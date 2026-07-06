<?php

namespace App\Http\Requests;

use Helper;
use Illuminate\Validation\Rule;

class OrderRequest extends ApiFormRequest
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
        $requiredInfo=Rule::requiredIf(is_null(auth()->user()->userInfo));
        return [

            'shipping'=>['required',Rule::requiredIf(count(Helper::shipping())>0)],
            'user_info.addresses.0'=>$requiredInfo,
            'user_info.addresses.1'=>'nullable',
            'coupon'=>'nullable|numeric',
            'user_info.phone'=>[$requiredInfo],
            'user_info.postal_code'=>'string|nullable',
            'user_info.country_id'=>['exists:countries,line_opening',$requiredInfo]
        ];
    }
}
