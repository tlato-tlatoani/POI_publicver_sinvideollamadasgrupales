<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\UserPoints;

class RewardController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        $rewards = Reward::where('is_active', true)
            ->orderBy('cost_points')
            ->get();

    
        $redemptions = RewardRedemption::where('user_id', $user->id)
            ->with('reward')
            ->latest('redeemed_at')
            ->get();

        return Inertia::render('Recompensas', [
            'rewards'     => $rewards,
            'redemptions' => $redemptions,
            'userPoints'  => $user->total_points,
        ]);
    }


    public function redeem(Request $request, Reward $reward)
    {
        $user = Auth::user();

        // verificar que la recompensa está activa
        if (!$reward->is_active) {
            return response()->json(['ok' => false, 'message' => 'Recompensa no disponible.'], 422);
        }

        // verificar que el usuario tiene suficientes puntos
        if ($user->total_points < $reward->cost_points) {
            return response()->json(['ok' => false, 'message' => 'No tienes suficientes puntos.'], 422);
        }

        // verificar stock si aplica
        if ($reward->stock !== null && $reward->stock <= 0) {
            return response()->json(['ok' => false, 'message' => 'Recompensa agotada.'], 422);
        }

        // registrar el canje
        RewardRedemption::create([
            'user_id'      => $user->id,
            'reward_id'    => $reward->id,
            'points_spent' => $reward->cost_points,
            'redeemed_at'  => now(),
        ]);

        // descontar puntos del usuario
        $user->decrement('total_points', $reward->cost_points);

        // reducir stock si aplica
        if ($reward->stock !== null) {
            $reward->decrement('stock');
        }

        // registrar en historial de puntos
        UserPoints::create([
            'user_id' => $user->id,
            'points'  => -$reward->cost_points,
            'reason'  => "Canje: {$reward->name}",
        ]);

        return response()->json([
            'ok'         => true,
            'message'    => '¡Recompensa canjeada!',
            'userPoints' => $user->fresh()->total_points,
        ]);
    }
}