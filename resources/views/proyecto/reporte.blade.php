<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Proyectos</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h1, h3 {
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .info {
            margin-bottom: 20px;
        }
        .info p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #444;
        }
        th {
            background: #f0f0f0;
            text-align: center;
        }
        td {
            padding: 5px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Gobierno de El Salvador</h1>
        <h3>Universidad de Oriente</h3>
    </div>

    <div class="info">
        <p><strong>Fecha:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre Proyecto</th>
                <th>Fuente Fondos</th>
                <th>Monto Planificado</th>
                <th>Monto Patrocinado</th>
                <th>Monto Fondos Propios</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proyectos as $proyecto)
                <tr>
                    <td>{{ $proyecto->id }}</td>
                    <td>{{ $proyecto->nombreProyecto }}</td>
                    <td>{{ $proyecto->fuenteFondos }}</td>
                    <td>${{ number_format($proyecto->montoPlanificado, 2) }}</td>
                    <td>${{ number_format($proyecto->montoPatrocinado, 2) }}</td>
                    <td>${{ number_format($proyecto->montoFondosPropios, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
