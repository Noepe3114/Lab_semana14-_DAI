<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Tecsup - PokéAPI Paginada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .navbar-custom {
            background-color: #11141a;
        }
        .product-img {
            height: 250px;
            object-fit: contain;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            background-color: #ffffff;
            padding: 25px;
        }
        .card-custom {
            border: none;
            border-radius: 12px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            background-color: #ffffff;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08) !important;
        }
        .btn-buy {
            background-color: #11141a;
            color: #ffffff;
            border-radius: 6px;
            padding: 12px;
            font-size: 0.95rem;
            transition: background-color 0.2s;
        }
        .btn-buy:hover {
            background-color: #242933;
            color: #ffffff;
        }
        .page-control-btn {
            border-radius: 6px;
            padding: 10px 24px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-custom shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                ⚡ Plataforma API Paginada - Tecsup
            </a>
        </div>
    </nav>

    <div class="container my-5">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4 p-3" role="alert" style="border-radius: 8px;">
                <span class="fw-bold">Operación exitosa:</span> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="text-center mb-5">
            <h1 class="fw-bold text-dark mb-2">Catálogo de Productos Integrados</h1>
            <p class="text-muted fs-6">Página {{ $currentPage }} - Registros e imágenes HD consumidos dinámicamente desde la API oficial de Pokémon</p>
            <div class="mx-auto" style="width: 40px; height: 3px; background-color: #11141a; border-radius: 2px;"></div>
        </div>

        <div class="row">
            @forelse($apiProducts as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm card-custom">
                        
                        <img src="{{ $product->image }}" 
                             class="card-img-top product-img" 
                             alt="{{ $product->name }}"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=500&auto=format&fit=crop';">

                        <div class="card-body d-flex flex-column justify-content-between p-4" style="background-color: #fafbfc; border-top: 1px solid #f1f3f5; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                            <div>
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.75rem;">Código API: #{{ $product->id }}</span>
                                </div>
                                <h5 class="card-title fw-bold text-dark mb-1 fs-5">{{ $product->name }}</h5>
                                <p class="text-muted small mb-0">{{ $product->model }}</p>
                            </div>
                            
                            <div class="mt-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-secondary small">Precio de Cotización:</span>
                                    <span class="fs-4 fw-bold text-dark">S/ {{ number_format($product->price, 2) }}</span>
                                </div>
                                <a href="{{ url('/checkout/'.$product->id) }}" class="btn btn-buy w-100 fw-bold border-0 text-center shadow-sm">
                                    Comprar Producto
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center my-5">
                    <div class="alert alert-warning d-inline-block px-5 py-3" style="border-radius: 8px;">
                        No se pudieron recuperar los registros desde el servicio externo.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center align-items-center mt-5 gap-4">
            @if($hasPrevious)
                <a href="{{ url('/?page='.($currentPage - 1)) }}" class="btn btn-outline-dark page-control-btn shadow-sm">
                    Anterior
                </a>
            @else
                <button class="btn btn-outline-secondary page-control-btn disabled" disabled>Anterior</button>
            @endif

            <span class="fw-bold text-muted fs-6">Página {{ $currentPage }}</span>

            @if($hasNext)
                <a href="{{ url('/?page='.($currentPage + 1)) }}" class="btn btn-dark page-control-btn shadow-sm">
                    Siguiente
                </a>
            @else
                <button class="btn btn-outline-secondary page-control-btn disabled" disabled>Siguiente</button>
            @endif
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>