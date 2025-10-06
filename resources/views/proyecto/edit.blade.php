@extends('welcome')

@section('title', 'Crear Proyecto')

@push('css')
    
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4">Editar Proyecto</h1>
    <ol class="breadcrumb mb-4">
        <li  class="breadcrumb-item "><a href="{{ route('proyecto.index')}}">Proyectos</a></li>
        <li class="breadcrumb-item active">Crear Proyecto</li>
    </ol>

    <div class="card text-bg-light">
        <form action="{{ route('proyecto.update',['proyecto'=>$proyecto]) }}" method="post">
            @method('PATCH')
            @csrf
            <div class="card-body">
                <div class="row g-4">

                    <!-----Nombre del proyecto---->
                    <div class="col-sm-6 mb-2">
                        <label for="nombreProyecto" class="form-label">Nombre:</label>
                        <input type="text" name="nombreProyecto"  id="nombreProyecto" class="form-control" value="{{old('nombreProyecto',$proyecto->nombreProyecto)}}">
                        @error('nombreProyecto')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <!-----Fuente Fondos---->
                    <div class="col-sm-6 mb-2">
                        <label  for="fuenteFondos" class="form-label">Fuente de Fondos</label>
                        <select name="fuenteFondos" id="fuenteFondos" class="form-control" >
                            <option value="">-- Seleccione --</option>
                            <option value="Patrocinado" {{ old('fuenteFondos',$proyecto->fuenteFondos) == 'Patrocinado' ? 'selected' : '' }}>Patrocinado</option>
                            <option value="Fondos propios" {{ old('fuenteFondos',$proyecto->fuenteFondos) == 'Fondos propios' ? 'selected' : '' }}>Fondos propios</option>
                            <option value="Donación" {{ old('fuenteFondos',$proyecto->fuenteFondos) == 'Donación' ? 'selected' : '' }}>Donación</option>
                            <option value="Préstamo" {{ old('fuenteFondos',$proyecto->fuenteFondos) == 'Préstamo' ? 'selected' : '' }}>Préstamo</option>
                        </select>

                        @error('fuenteFondos')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-----Monto Planificado---->
                    <div class="col-sm-6 mb-2">
                        <label for="montoPlanificado" class="form-label">Monto Planificado:</label>
                        <input type="number" name="montoPlanificado"  id="montoPlanificado" class="form-control" value="{{old('montoPlanificado',$proyecto->montoPlanificado)}}" step="0.1">
                        @error('montoPlanificado')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <!-----Monto Patrocinado---->
                    <div class="col-sm-6 mb-2">
                        <label for="montoPatrocinado" class="form-label">Monto Patrocinado:</label>
                        <input type="number" name="montoPatrocinado"  id="montoPatrocinado" class="form-control" value="{{old('montoPatrocinado',$proyecto->montoPatrocinado)}}" step="0.1">
                        @error('montoPatrocinado')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>

                    <!-----Monto Fondos Propios---->
                    <div class="col-sm-6 mb-2">
                        <label for="montoFondosPropios" class="form-label">Monto Fondos Propios:</label>
                        <input type="number" name="montoFondosPropios" id="montoFondosPropios" class="form-control" value="{{old('montoFondosPropios',$proyecto->montoFondosPropios)}}" step="0.1">
                        @error('montoFondosPropios')
                            <small class="text-danger">{{'*'.$message}}</small>
                        @enderror
                    </div>
                </div>
                @error('errorSuma')
                    <small class="text-danger">{{'*'.$message}}</small>
                @enderror
            </div>
            <div class="card-footer text-center">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <button type="reset" class="btn btn-secondary">Reiniciar</button>
            </div>
        </form>
    </div>

</div>

@endsection


@push('js')

@endpush