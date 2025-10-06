<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProyectoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombreProyecto' => 'required|string|max:255',
            'fuenteFondos'   => 'required|in:Patrocinado,Fondos propios,Donación,Préstamo',
            'montoPlanificado'   => 'required|numeric|min:0',
            'montoPatrocinado'   => 'nullable|numeric|min:0',
            'montoFondosPropios' => 'nullable|numeric|min:0',
        ];
    }
}
