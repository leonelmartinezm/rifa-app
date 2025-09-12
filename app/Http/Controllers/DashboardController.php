<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comprador;
use App\Models\RaffleNumber;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Muestra la vista principal del panel de administración.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $compradores = Comprador::query()
            ->when($search, function ($query, $search) {
                // Elimina caracteres no numéricos para la búsqueda
                $cleanSearch = preg_replace('/\D/', '', $search);

                return $query->where('nombre', 'like', "%{$search}%")
                    ->orWhere('apellido', 'like', "%{$search}%")
                    ->orWhere('telefono', 'like', "%{$search}%")
                    ->orWhere('referencia', 'like', "%{$search}%")
                    ->orWhereHas('raffle_number', function ($q) use ($cleanSearch) {
                        // Busca por el número de rifa, rellenando el valor de búsqueda
                        $paddedSearch = str_pad($cleanSearch, 5, '0', STR_PAD_LEFT);
                        $q->where('number', $paddedSearch);
                    });
            })
            ->with('raffle_number')
            ->get();

        return view('dashboard.index', compact('compradores'));
    }

    /**
     * Elimina el registro especificado de la base de datos.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $comprador = Comprador::findOrFail($id);
            $raffleNumber = $comprador->raffle_number;

            $comprador->delete();

            if ($raffleNumber) {
                $raffleNumber->status = 'available';
                $raffleNumber->save();
            }

            DB::commit();

            return redirect()->route('dashboard.index')->with('success', 'Comprador y número de rifa eliminados con éxito.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ocurrió un error al eliminar el registro.');
        }
    }

    /**
     * Sortea un número ganador aleatorio entre los números vendidos.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function drawWinner()
    {
        try {
            // Encuentra todos los números de rifa vendidos
            $soldNumbers = RaffleNumber::where('status', 'sold')->get();

            // Verifica si hay números vendidos para realizar el sorteo
            if ($soldNumbers->isEmpty()) {
                return response()->json(['error' => 'No hay números vendidos para realizar un sorteo.'], 404);
            }

            // Selecciona un comprador aleatorio con un boleto vendido
            $winner = Comprador::whereIn('raffle_number_id', $soldNumbers->pluck('id'))
                               ->inRandomOrder()
                               ->first();

            if (!$winner) {
                // Este caso es una medida de seguridad
                return response()->json(['error' => 'No se encontró un comprador para el número ganador.'], 404);
            }

            // Actualiza el estado del número ganador a 'drawn' (sorteado)
            $winnerNumber = $winner->raffle_number;
            $winnerNumber->status = 'drawn';
            $winnerNumber->save();

            return response()->json(['winner' => $winner->load('raffle_number')]);

        } catch (\Exception $e) {
            Log::error('Error during raffle draw: ' . $e->getMessage());
            return response()->json(['error' => 'Ocurrió un error en el sorteo.'], 500);
        }
    }

    /**
     * Maneja la confirmación y el reinicio de la rifa.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function confirmReset(Request $request)
    {
        // Obtiene el usuario autenticado
        $user = Auth::user();

        // Compara la contraseña del formulario con la contraseña hasheada del usuario
        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()->with('error', 'Contraseña incorrecta.');
        }

        DB::beginTransaction();
        try {
            // Reinicia todos los números de rifa a 'disponible'
            RaffleNumber::query()->update(['status' => 'available']);
            // Elimina todos los compradores y sus datos asociados
            Comprador::query()->delete();

            DB::commit();

            return redirect()->route('dashboard.index')->with('success', '¡La rifa ha sido reiniciada con éxito!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Raffle reset failed: " . $e->getMessage());
            return redirect()->back()->with('error', 'Ocurrió un error al reiniciar la rifa. Por favor, contacta a soporte técnico.');
        }
    }

    /**
     * Cierra la sesión del usuario autenticado.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
