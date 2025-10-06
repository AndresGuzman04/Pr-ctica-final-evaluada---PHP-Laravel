<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Proyecto</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            margin: 40px;
        }
        h1, h3 {
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .info {
            margin-bottom: 30px;
        }
        .info p {
            margin: 4px 0;
        }
        .table-container {
            margin-top: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            border: 1px solid #333;
            padding: 8px;
        }
        .label {
            font-weight: bold;
            background-color: #f0f0f0;
            width: 35%;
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

    <div class="table-container">
        <table>
            <tr>
                <td class="label">ID</td>
                <td>{{ $proyecto->id }}</td>
            </tr>
            <tr>
                <td class="label">Nombre del Proyecto</td>
                <td>{{ $proyecto->nombreProyecto }}</td>
            </tr>
            <tr>
                <td class="label">Fuente de Fondos</td>
                <td>{{ $proyecto->fuenteFondos }}</td>
            </tr>
            <tr>
                <td class="label">Monto Planificado</td>
                <td>${{ number_format($proyecto->montoPlanificado, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Monto Patrocinado</td>
                <td>${{ number_format($proyecto->montoPatrocinado, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Monto Fondos Propios</td>
                <td>${{ number_format($proyecto->montoFondosPropios, 2) }}</td>
            </tr>
        </table>
    </div>

</body>
</html>
