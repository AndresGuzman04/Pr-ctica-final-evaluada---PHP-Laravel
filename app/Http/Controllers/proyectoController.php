<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreProyectoRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Proyecto;

use Barryvdh\DomPDF\Facade\Pdf;

class proyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proyectos = Proyecto::latest()->get(); 

         return view('proyecto.index', compact('proyectos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('proyecto.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProyectoRequest $request)
    {
        //dd($request);
        try {
            DB::beginTransaction();

            // Obtener datos validados
            $data = $request->validated();

            // Asignar 0 si vienen vacíos
            $data['montoPatrocinado']   = $data['montoPatrocinado'] ?? 0;
            $data['montoFondosPropios'] = $data['montoFondosPropios'] ?? 0;

            // Crear proyecto
            $proyecto = Proyecto::create($data);

            DB::commit();
            return redirect()->route('proyecto.index')
            ->with('success', 'Proyecto creado correctamente');

        } catch (Exception $e) {
            DB::rollBack();
             return back()->withErrors('Error al guardar el proyecto: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proyecto $proyecto)
    {
        return view('proyecto.edit', ['proyecto' => $proyecto]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProyectoRequest $request, Proyecto $proyecto)
    {
        Proyecto::where('id', $proyecto->id)
            ->update($request->validated());

        return redirect()->route('proyecto.index')->with('success', 'Proyecto editado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $message = '';
        $proyecto = Proyecto::find($id);
        if ($proyecto->estado == 1) {
            Proyecto::where('id', $proyecto->id)
                ->update([
                    'estado' => 0
                ]);
            $message = 'Proyecto eliminado';
        } else {
            Proyecto::where('id', $proyecto->id)
                ->update([
                    'estado' => 1
                ]);
            $message = 'Proyecto restaurado';
        }

        return redirect()->route('proyecto.index')->with('success', $message);
    }

    public function pdf()
    {
        $proyectos = Proyecto::all();

        $pdf = Pdf::loadView('proyecto.reporte', compact('proyectos'))
                ->setPaper('a4', 'portrait');

        return $pdf->stream('reporte_proyectos.pdf'); // abre en navegador
        // return $pdf->download('reporte_proyectos.pdf'); // fuerza descarga
    }

    public function pdfIndividual($id)
    {
        $proyecto = Proyecto::findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('proyecto.reporte_individual', compact('proyecto'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("proyecto_{$proyecto->id}.pdf"); 
        // o ->download("proyecto_{$proyecto->id}.pdf");
    }

}
