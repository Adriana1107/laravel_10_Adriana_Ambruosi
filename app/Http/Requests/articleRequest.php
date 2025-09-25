<?php

namespace App\Http\Requests;

use App\Http\Requests\articleRequest;
use Illuminate\Foundation\Http\FormRequest;

class articleRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'required|min:5',
            'img' => 'required|'
            
        ];
    }

    public function messages(){
        return[
            'name.required'=> 'campo obbligatorio!',
            'price.required'=> 'campo obbligatorio!',
            'price.numeric'=> 'campo deve contenere obbligatoriamente un numero!',
            'description.required'=> 'campo obbligatorio!',
            'description.min'=> 'la descrizione deve avere almeno 5 caratteri!',
            'img.required'=> 'campo obbligatorio!'
        ];
    }


}
