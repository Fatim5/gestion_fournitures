<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FournitureRequest extends FormRequest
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
            "libelle_article"=> ["required", "string", "min:3", "max:150"],
            "quantite"=> ["required", "integer", "min:1"],
            "departement"=> ["required", "in:Comptabilité,RH,Technique"],
            "urgence"=> ["required", "in:Normal,Urgent"],
        ];
    }
}
