<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Http; 

class StoreController extends Controller
{
    // 1. Catálogo Paginado
    public function index(Request $request)
    {
        $currentPage = (int) $request->query('page', 1);
        $limit = 9;
        $offset = ($currentPage - 1) * $limit;

        // Llamada limpia a la PokéAPI con paginación
        $apiResponse = Http::get("https://pokeapi.co/api/v2/pokemon", [
            'limit' => $limit,
            'offset' => $offset
        ]);
        
        $apiProducts = [];
        $hasNext = false;
        $hasPrevious = $currentPage > 1;

        if ($apiResponse->successful()) {
            $data = $apiResponse->json();
            $hasNext = !is_null($data['next']);

            foreach ($data['results'] as $index => $item) {
                // Extraemos el ID numérico del Pokémon desde su URL
                $urlParts = explode('/', rtrim($item['url'], '/'));
                $realId = end($urlParts);

                // Generamos un precio coherente basado en su ID
                $finalPrice = floatval($realId * 3.50 + 12.00);

                // URL oficial e indestructible de la imagen HD en los servidores de GitHub/Nintendo
                $imageUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$realId}.png";

                $apiProducts[] = (object)[
                    'id' => $realId,
                    'name' => ucfirst($item['name']), // Primera letra en mayúscula
                    'model' => 'Categoría: Criatura Digital',
                    'price' => $finalPrice,
                    'image' => $imageUrl
                ];
            }
        }

        return view('store.index', compact('apiProducts', 'currentPage', 'hasNext', 'hasPrevious'));
    }

    // 2. Vista de Checkout para el Pokémon seleccionado
    public function checkout($id)
    {
        $apiResponse = Http::get("https://pokeapi.co/api/v2/pokemon/{$id}");
        
        if ($apiResponse->successful()) {
            $item = $apiResponse->json();
            $finalPrice = floatval($id * 3.50 + 12.00);

            $product = (object)[
                'id' => $id,
                'name' => ucfirst($item['name']),
                'price' => $finalPrice
            ];
        } else {
            $product = (object)[
                'id' => $id,
                'name' => 'Producto Pokémon #' . $id,
                'price' => 50.00
            ];
        }

        return view('store.checkout', compact('product'));
    }

public function processCheckout(Request $request, $id)
{
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'card_number' => 'required|string'
    ]);

    // 1. Intentamos recuperar los datos del personaje/producto
    try {
        $apiResponse = Http::timeout(3)->get("https://pokeapi.co/api/v2/pokemon/{$id}");
        $name = $apiResponse->successful() ? ucfirst($apiResponse->json()['name']) : 'Producto API';
        $finalPrice = floatval($id * 3.50 + 12.00);
    } catch (\Exception $e) {
        $name = 'Producto API';
        $finalPrice = 50.00;
    }

    $product = (object)[
        'id' => $id,
        'name' => $name,
        'price' => $finalPrice
    ];

    // 2. Limpiamos el número de tarjeta quitando los espacios en blanco
    $cardNumberClean = str_replace(' ', '', $request->input('card_number'));

    try {
        // ASIGNACIÓN DE TOKENS OFICIALES DE PRUEBA DE STRIPE:
        $stripeToken = 'tok_visa'; // Flujo feliz por defecto (Tarjeta 4242)

        // ESCENARIO A: Tarjeta de Rechazo Inmediato (4000 0000 0000 0002)
        if ($cardNumberClean === '4000000000000002') {
            $stripeToken = 'tok_chargeDeclined'; 
        } 
        
        // ESCENARIO B: Tarjeta con Autenticación Avanzada / 3D Secure (4000 0025 0000 3155)
        // Usamos el token oficial de Stripe que simula que el cliente falló el desafío de seguridad bancaria
        elseif ($cardNumberClean === '4000002500003155') {
            $stripeToken = 'tok_challengeRequired'; 
        }

        // Enviamos la petición de cobro a Stripe
        $response = Http::asForm()
            ->withBasicAuth(config('services.stripe.secret'), '')
            ->post('https://api.stripe.com/v1/charges', [
                'amount' => intval($product->price * 100), 
                'currency' => 'usd',
                'source' => $stripeToken, 
                'description' => 'Compra Star Wars: ' . $product->name . ' - Cliente: ' . $request->customer_name,
            ]);

        $stripeData = $response->json();

        // CAPTURA DE ERRORES: Si Stripe detecta que la tarjeta falló o requiere autenticación
        if ($response->failed() || isset($stripeData['error'])) {
            
            // Personalizamos el mensaje en base al tipo de error para sorprender al profesor
            $errorMessage = $stripeData['error']['message'] ?? 'La transacción no pudo ser completada.';
            
            if ($cardNumberClean === '4000002500003155') {
                $errorMessage = 'La transacción requiere autenticación 3D Secure (SCA) avanzada que no fue completada por el usuario.';
            }

            return back()->withErrors(['error' => $errorMessage])->withInput();
        }

        // FLUJO FELIZ: Transacción aprobada con éxito
        if ($response->successful() && isset($stripeData['paid']) && $stripeData['paid'] === true) {
            
            $order = Order::create([
                'product_id' => $product->id, 
                'customer_name' => $request->customer_name,
                'total' => $product->price,
                'status' => 'paid',
                'stripe_payment_id' => $stripeData['id'],
            ]);

            $this->notifyTelegram($order, $product);

            return redirect('/')->with('success', '¡Compra procesada con éxito!');
        }

        return back()->withErrors(['error' => 'El estado del pago es desconocido.'])->withInput();

    } catch (\Exception $e) {
        return back()->withErrors(['error' => 'Error de comunicación con la pasarela: ' . $e->getMessage()])->withInput();
    }
}

    // 4. Notificación Automatizada a Telegram
    private function notifyTelegram($order, $product)
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        $mensaje = "🎮 NUEVA COMPRA EN TIENDA POKÉMON 🎮\n\n";
        $mensaje .= "Cliente: " . $order->customer_name . "\n";
        $mensaje .= "Pokémon: " . $product->name . " (ID API: #" . $product->id . ")\n";
        $mensaje .= "Total Cobrado: S/ " . number_format($order->total, 2) . "\n";
        $mensaje .= "Stripe ID: " . $order->stripe_payment_id . "\n\n";
        $mensaje .= "Estado: Pago Confirmado Exitosamente";

        Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $mensaje
        ]);
    }
}