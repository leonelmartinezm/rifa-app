<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RaffleNumber;
use App\Models\Comprador;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RaffleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $numbers = RaffleNumber::all();
        return view('raffle.index', compact('numbers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $number
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $number)
    {
        Log::info("Attempting to store purchase for raffle number: " . $number);
        
        // Start a database transaction to ensure data integrity
        DB::beginTransaction();

        try {
            // 1. Validate the form data
            $request->validate([
                'nombre' => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
                'telefono' => 'required|string|max:20',
                'comprobante' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
                'referencia' => 'required|string|max:255',
            ]);

            // 2. Find the raffle number in the database, explicitly casting to integer
            $raffleNumber = RaffleNumber::where('number', (int)$number)->first();
            
            // If the number doesn't exist or is already sold, redirect with an error
            if (!$raffleNumber) {
                Log::warning("Raffle number not found: " . $number);
                return redirect()->back()->with('error', 'El número de rifa no existe.');
            }
            if ($raffleNumber->status !== 'available') {
                Log::warning("Raffle number already sold: " . $number);
                return redirect()->back()->with('error', 'El número de rifa ya no está disponible.');
            }

            // 3. Upload the payment receipt to storage
            $comprobantePath = $request->file('comprobante')->store('comprobantes', 'public');
            Log::info("Receipt uploaded to: " . $comprobantePath);

            // 4. Create the new buyer record
            $comprador = Comprador::create([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'telefono' => $request->telefono,
                'comprobante' => $comprobantePath,
                'referencia' => $request->referencia,
                'raffle_number_id' => $raffleNumber->id,
            ]);
            Log::info("New buyer record created: " . $comprador->id);

            // 5. Mark the raffle number as sold
            $raffleNumber->status = 'sold';
            $raffleNumber->save();
            Log::info("Raffle number status updated to 'sold'.");

            // If everything was successful, commit the transaction
            DB::commit();
            Log::info("Purchase successful and transaction committed.");

            return redirect()->route('raffle.index')->with('success', '¡Número ' . str_pad($number, 5, '0', STR_PAD_LEFT) . ' comprado con éxito!');

        } catch (\Exception $e) {
            // If something goes wrong, roll back the changes
            DB::rollBack();
            Log::error("Purchase failed, transaction rolled back. Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Ocurrió un error al procesar tu solicitud. Por favor, intenta de nuevo.')->withInput();
        }
    }
}
