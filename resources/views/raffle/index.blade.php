<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Rifa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .raffle-number {
            width: 100%;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.5rem;
            color: #fff;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .raffle-number:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .bg-available {
            background-color: #28a745;
        }
        .bg-sold {
            background-color: #dc3545;
            cursor: not-allowed;
        }
        .bg-drawn {
            background-color: #ffc107;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center mb-4">¡Participa en la Gran Rifa!</h1>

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

        <div class="row row-cols-5 row-cols-md-10 g-2 text-center">
            @foreach ($numbers as $number)
                <div class="col">
                    <div class="raffle-number 
                        @if ($number->status === 'available') bg-available @else bg-sold @endif"
                        @if ($number->status === 'available')
                            data-bs-toggle="modal" 
                            data-bs-target="#buyModal"
                            data-number="{{ str_pad($number->number, 5, '0', STR_PAD_LEFT) }}"
                        @endif>
                        {{ str_pad($number->number, 5, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal Único de Compra -->
    <div class="modal fade" id="buyModal" tabindex="-1" aria-labelledby="buyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="buyModalLabel">Comprar Número <span id="modalNumber"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="buyForm" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Número de Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" required>
                        </div>
                        <div class="mb-3">
                            <label for="comprobante" class="form-label">Comprobante (Imagen)</label>
                            <input type="file" class="form-control" id="comprobante" name="comprobante" required>
                        </div>
                        <div class="mb-3">
                            <label for="referencia" class="form-label">Referencia</label>
                            <input type="text" class="form-control" id="referencia" name="referencia" required>
                            <input type="hidden" id="selectedNumber" name="selectedNumber">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Comprar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buyModal = document.getElementById('buyModal');
            buyModal.addEventListener('show.bs.modal', event => {
                // Botón que activó el modal
                const button = event.relatedTarget;
                // Extrae el número del atributo data-number
                const number = button.getAttribute('data-number');
                
                // Actualiza el contenido del modal
                const modalNumber = buyModal.querySelector('#modalNumber');
                const form = buyModal.querySelector('#buyForm');
                const selectedNumberInput = buyModal.querySelector('#selectedNumber');

                modalNumber.textContent = number;
                form.action = `/raffle/buy/${parseInt(number)}`;
                selectedNumberInput.value = parseInt(number);
            });
        });
    </script>
</body>
</html>
