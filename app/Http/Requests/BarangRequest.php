<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Override;
class BarangRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>'required|string',
            'description'=>'required|string',
            'price_per_day'=>'required|numeric',
            'stock'=>'required|numeric|min:1',
            'image'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ];
    }
    #[Override]
    protected function failedValidation(Validator $validator){
        // return view('modal');
    }
}
