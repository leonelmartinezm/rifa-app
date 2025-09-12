<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteo de la Rifa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .draw-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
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
    </style>
</head>
<body class="bg-light">
    <div class="container draw-container">
        <h1 class="text-center mb-5">Sorteo de la Gran Rifa</h1>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card p-4 shadow-lg" id="drawCard">
            <h2 class="text-center mb-3">Haz clic para sortear</h2>
            <button id="drawButton" class="btn btn-warning btn-lg animate-draw">
                ¡Sortear Ahora!
            </button>
        </div>

        <div class="mt-5 winner-box" id="winnerBox">
            <h3>¡El número ganador es!</h3>
            <div class="winner-number">
                <span id="winnerNumber"></span>
            </div>
            <p id="winnerInfo" class="mt-3"></p>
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

            try {
                const response = await fetch('/api/raffle/draw-winner', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                });

                if (!response.ok) {
                    const error = await response.json();
                    alert(error.error || 'Ocurrió un error en el sorteo.');
                    return;
                }

                const data = await response.json();
                const winner = data.winner;
                
                // Mostrar el ganador y su número
                document.getElementById('winnerNumber').textContent = pad(winner.raffle_number.number, 5);
                document.getElementById('winnerInfo').textContent = `Comprador: ${winner.nombre} ${winner.apellido} | Teléfono: ${winner.telefono}`;
                
                document.getElementById('drawCard').style.display = 'none';
                document.getElementById('winnerBox').style.display = 'block';

            } catch (error) {
                console.error('Error:', error);
                alert('Ocurrió un error al conectar con el servidor.');
            } finally {
                document.getElementById('drawButton').disabled = false;
                document.getElementById('drawButton').textContent = '¡Sortear Ahora!';
            }
        });
    </script>
</body>
</html>
