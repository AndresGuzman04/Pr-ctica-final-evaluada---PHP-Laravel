@extends('welcome')

@section('title', 'Main')

@push('css-datatable')
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
@endpush

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')

@include('layouts.partials.alert')

<div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Proyectos</li>
                        </ol>

                        <div class="mb-4">
                        <a href="{{ route('proyecto.create') }}"><button class="btn btn-primary">Añadir Proyecto</button></a>
                        </div>

                        <div class="mb-4">
                        <a href="{{ route('proyecto.pdf') }}"><button class="btn btn-primary">Generar Reporte General</button></a>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                DataTable Example
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Fuente Fondos</th>
                                            <th>Monto Planificado</th>
                                            <th>Monto Patrocindado</th>
                                            <th>Monto Fondos Propios</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($proyectos as $proyecto)
                                        <tr>
                                            <td>
                                                {{$proyecto->nombreProyecto}}
                                            </td>
                                            <td>
                                                {{$proyecto->fuenteFondos}}
                                            </td>
                                            <td>
                                                {{$proyecto->montoPlanificado}}
                                            </td>
                                            <td>
                                                {{$proyecto->montoPatrocinado}}
                                            </td>
                                            <td>
                                                {{$proyecto->montoFondosPropios}}
                                            </td>
                                            <td>
                                                <div class="container" style="font-size: small;">
                                                    @if ($proyecto->estado == 1)
                                                    <div class="row">
                                                        <span  class="m-1 rounded-pill p-1 bg-success text-white text-center">Activo</span>
                                                    </div>
                                                    @else
                                                    <div class="row">
                                                        <span  class="m-1 rounded-pill p-1 bg-danger text-white text-center">Eliminado</span>
                                                    </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <!-- Botón de Editar -->
                                                <form action="{{ route('proyecto.edit', ['proyecto' => $proyecto]) }}" method="get" class="d-inline">
                                                    <button style="width: 31%; height: 35px;" type="submit" class="btn btn-secondary btn-sm">
                                                        <i class="fas fa-edit" style="font-size: 18px; color: white;"></i> <!-- Icono de edición -->
                                                    </button>
                                                </form>

                                                <a href="{{ route('proyecto.pdfIndividual', $proyecto->id) }}" >
                                                    <button style="width: 31%; height: 35px;" type="button" class="btn btn-success btn-sm" >
                                                        <i class="fas fa-file-pdf" style="font-size: 18px; color: white;"></i> <!-- Icono de PDF -->
                                                </button> 
                                                </a>

                                                <!-- Botón de Eliminar o Restaurar -->
                                                @if ($proyecto->estado == 1)
                                                    <button style="width: 31%; height: 35px;" type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#confirmModal-{{$proyecto->id}}">
                                                        <i class="fas fa-trash" style="font-size: 18px;"></i> <!-- Icono de papelera -->
                                                    </button>
                                                @else
                                                    <button style="width: 31%; height: 35px;" type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#confirmModal-{{$proyecto->id}}">
                                                        <i class="fas fa-undo" style="font-size: 18px;"></i> <!-- Icono de restaurar -->
                                                    </button>
                                                @endif
                                            </td>
                                            
                                            </tr>

                                            <!-- Modal -->
                                        <div class="modal fade" id="confirmModal-{{$proyecto->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Mensaje de confirmación</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{ $proyecto->estado == 1 ? '¿Seguro que quieres eliminar el proyecto?' : '¿Seguro que quieres restaurar el proyecto?' }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                        <form action="{{ route('proyecto.destroy',['proyecto'=>$proyecto->id]) }}" method="post">
                                                            @method('DELETE')
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger">Confirmar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" type="text/javascript"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@if ($errors->any())
<script>
    var myModal = new bootstrap.Modal(document.getElementById('verModal-create'));
    myModal.show();
</script>
@endif

@endpush