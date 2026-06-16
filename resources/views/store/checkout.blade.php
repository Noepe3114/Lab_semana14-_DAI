<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasarela de Pago - Tecsup Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .navbar-custom {
            background-color: #11141a;
        }
        .card-checkout {
            border: none;
            border-radius: 12px;
            background-color: #ffffff;
        }
        .form-control-custom {
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 12px;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control-custom:focus {
            border-color: #11141a;
            box-shadow: 0 0 0 0.2rem rgba(17, 20, 26, 0.1);
            outline: 0;
        }
        .btn-pay-now {
            background-color: #11141a;
            color: #ffffff;
            border-radius: 6px;
            padding: 14px;
            font-size: 1rem;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .btn-pay-now:hover {
            background-color: #242933;
            color: #ffffff;
        }
        .btn-back {
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }
        .btn-back:hover {
            color: #11141a;
        }
        .summary-box {
            background-color: #fafbfc;
            border-left: 4px solid #11141a;
            border-radius: 8px;
        }
        .checkout-img-box {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px dashed #e3e6f0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-custom shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                 Plataforma de Pago Integrada - Tecsup
            </a>
        </div>
    </nav>

    <div class="container my-5">
        
        <div class="mb-4">
            <a href="{{ url('/') }}" class="btn-back fw-bold">
                &larr; Volver al catalogo de productos
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4 p-3" style="border-radius: 8px;">
                <span class="fw-bold">Aviso del sistema:</span> {{ $errors->first() }}
            </div>
        @endif

        <div class="row g-4">
            
            <div class="col-lg-7">
                <div class="card card-checkout shadow-sm p-4 p-md-5">
                    <h3 class="fw-bold text-dark mb-2">Informacion del Cliente</h3>
                    <p class="text-muted small mb-4">Complete los datos solicitados para iniciar la transaccion segura a traves de Stripe.</p>

                    <form action="{{ url('/checkout/'.$product->id) }}" method="POST" id="payment-form">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="customer_name" class="form-label text-secondary fw-semibold small">Nombre Completo del Comprador</label>
                            <input type="text" 
                                   class="form-control form-control-custom" 
                                   id="customer_name" 
                                   name="customer_name" 
                                   placeholder="Ej. Juan Perez Medina" 
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary fw-semibold small">Detalles de la Tarjeta (Stripe Sandbox)</label>
                            
                            <div class="mb-3">
                                <input type="text" 
                                       class="form-control form-control-custom" 
                                       name="card_number" 
                                       placeholder="4242 4242 4242 4242" 
                                       maxlength="19" 
                                       autocomplete="off"
                                       required>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="text" 
                                           class="form-control form-control-custom" 
                                           name="card_expiry"
                                           placeholder="MM / AA" 
                                           maxlength="5" 
                                           autocomplete="off"
                                           required>
                                </div>
                                <div class="col-6">
                                    <input type="text" 
                                           class="form-control form-control-custom" 
                                           name="card_cvc"
                                           placeholder="CVC" 
                                           maxlength="3" 
                                           autocomplete="new-password"
                                           style="-webkit-text-security: disc;"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 mb-4 p-3 bg-light" style="border-radius: 6px;">
                            <span class="text-muted small" style="font-size: 0.8rem;">Sus datos estan protegidos mediante cifrado SSL de extremo a extremo.</span>
                        </div>

                        <button type="submit" class="btn btn-pay-now w-100 shadow-sm border-0">
                            Confirmar y Pagar Pedido
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card card-checkout shadow-sm p-4">
                    <h4 class="fw-bold text-dark mb-4">Resumen del Pedido</h4>

                    <div class="checkout-img-box mb-4">
                        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{{ $product->id }}.png" 
                             alt="{{ $product->name }}" 
                             style="max-height: 180px; object-fit: contain;"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=500&auto=format&fit=crop';">
                    </div>

                    <div class="p-3 mb-4 summary-box">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-dark mb-2" style="font-size: 0.7rem;">Item Seleccionado</span>
                                <h5 class="fw-bold text-dark mb-0">{{ $product->name }}</h5>
                                <small class="text-muted">ID de Registro: #{{ $product->id }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary small">Subtotal</span>
                        <span class="text-dark fw-semibold">S/ {{ number_format($product->price * 0.82, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary small">Impuestos (I.G.V. 18%)</span>
                        <span class="text-dark fw-semibold">S/ {{ number_format($product->price * 0.18, 2) }}</span>
                    </div>

                    <hr class="text-muted">

                    <div class="d-flex justify-content-between align-items-center my-2">
                        <span class="fw-bold text-dark">Total a pagar</span>
                        <span class="fs-3 fw-bold text-dark">S/ {{ number_format($product->price, 2) }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>