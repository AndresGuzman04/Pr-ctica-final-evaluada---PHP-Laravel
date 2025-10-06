<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProyectoRequest extends FormRequest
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
            'nombreProyecto' => 'required|string|max:255',
            'fuenteFondos'   => 'required|in:Patrocinado,Fondos propios,Donación,Préstamo',
            'montoPlanificado'   => 'required|numeric|min:0',
            'montoPatrocinado'   => 'nullable|numeric|min:0',
            'montoFondosPropios' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nombreProyecto.required' => 'El nombre del proyecto es obligatorio.',
            'fuenteFondos.required'   => 'Debe seleccionar una fuente de fondos.',
            'fuenteFondos.in'         => 'La fuente de fondos seleccionada no es válida.',
            'montoPlanificado.required' => 'Debe ingresar un monto planificado.',
            'montoPlanificado.numeric'  => 'El monto planificado debe ser numérico.',
            'montoPatrocinado.numeric'  => 'El monto patrocinado debe ser numérico.',
            'montoFondosPropios.numeric'=> 'El monto de fondos propios debe ser numérico.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $planificado = $this->input('montoPlanificado', 0);
            $patrocinado = $this->input('montoPatrocinado', 0);
            $fondos      = $this->input('montoFondosPropios', 0);

            if (($patrocinado + $fondos) > $planificado) {
                $validator->errors()->add(
                    'errorSuma', 
                    'La suma de patrocinado y fondos propios no puede exceder el monto planificado.'
                );
            }
            if (($patrocinado + $fondos) < $planificado) {
                $validator->errors()->add(
                    'errorSuma', 
                    'La suma de patrocinado y fondos propios no puede ser menor al monto planificado.'
                );
            }
        });
    }

}
