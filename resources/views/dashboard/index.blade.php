<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard de Administración</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-container {
            max-height: 80vh;
            overflow-y: auto;
        }
        .winner-box {
            background-color: #28a745;
            color: #fff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            display: none; /* Se mostrará con JavaScript */
        }
        .winner-number {
            font-size: 4rem;
            font-weight: bold;
        }
        .animate-draw {
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        /* Clase personalizada para dar ancho mínimo a los botones */
        .btn-min-width {
            min-width: 150px;
        }
        /* Clase para dar un ancho específico al botón de sortear */
        .btn-draw-width {
            min-width: 200px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid mt-4">
        <h1 class="text-center mb-4">Panel de Administración</h1>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <!-- Contenedor del lado izquierdo -->
            <div>
                <button id="drawButton" class="btn btn-warning btn-lg animate-draw btn-draw-width">
                    ¡Realizar Sorteo!
                </button>
            </div>

            <!-- Contenedor del centro -->
            <div>
                <form action="{{ route('dashboard.index') }}" method="GET" class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Buscar comprador o número...">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </form>
            </div>
            
            <!-- Contenedor del lado derecho -->
            <div class="d-flex gap-2">
                <a href="{{ route('dashboard.index') }}" class="btn btn-secondary btn-min-width">Limpiar</a>
                <button type="button" class="btn btn-danger btn-min-width" data-bs-toggle="modal" data-bs-target="#resetModal">
                    Reiniciar Rifa
                </button>
            </div>
        </div>

        <div class="mb-5 winner-box" id="winnerBox">
            <h3>¡El número ganador es!</h3>
            <div class="winner-number">
                <span id="winnerNumber"></span>
            </div>
            <p id="winnerInfo" class="mt-3"></p>
        </div>

        <div class="table-container shadow-lg rounded">
            <table class="table table-striped table-hover">
                <thead class="bg-primary text-white sticky-top">
                    <tr>
                        <th scope="col">Número de Rifa</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Apellido</th>
                        <th scope="col">Teléfono</th>
                        <th scope="col">Referencia</th>
                        <th scope="col">Comprobante</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($compradores as $comprador)
                    <tr>
                        <td>{{ str_pad($comprador->raffle_number->number, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $comprador->nombre }}</td>
                        <td>{{ $comprador->apellido }}</td>
                        <td>{{ $comprador->telefono }}</td>
                        <td>{{ $comprador->referencia }}</td>
                        <td>
                            @if($comprador->comprobante)
                                <a href="{{ asset('storage/' . $comprador->comprobante) }}" target="_blank">Ver Comprobante</a>
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('dashboard.destroy', $comprador->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este registro?');">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de confirmación para Reiniciar Rifa -->
    <div class="modal fade" id="resetModal" tabindex="-1" aria-labelledby="resetModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resetModalLabel">Confirmar Reinicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dashboard.confirm-reset') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Para reiniciar la rifa, por favor ingresa tu contraseña. Esta acción es irreversible.</p>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Reiniciar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function pad(num, size) {
            let s = "00000" + num;
            return s.substr(s.length - size);
        }

        document.getElementById('drawButton').addEventListener('click', async () => {
            document.getElementById('drawButton').disabled = true;
            document.getElementById('drawButton').textContent = 'Sorteando...';
            document.getElementById('winnerBox').style.display = 'none';

            try {
                const response = await fetch('/api/raffle/draw-winner', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    alert(data.error || 'Ocurrió un error en el sorteo.');
                    return;
                }

                const winner = data.winner;
                
                document.getElementById('winnerNumber').textContent = pad(winner.raffle_number.number, 5);
                document.getElementById('winnerInfo').textContent = `Comprador: ${winner.nombre} ${winner.apellido} | Teléfono: ${winner.telefono}`;
                
                document.getElementById('winnerBox').style.display = 'block';

            } catch (error) {
                console.error('Error:', error);
                alert('Ocurrió un error al conectar con el servidor. Revisa la consola para más detalles.');
            } finally {
                document.getElementById('drawButton').disabled = false;
                document.getElementById('drawButton').textContent = '¡Realizar Sorteo!';
            }
        });
    </script>
</body>
</html>
