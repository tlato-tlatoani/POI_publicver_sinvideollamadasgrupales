<?php

namespace App\Services;

use App\Models\GroupTask;
use App\Models\UserPoints;
use Illuminate\Support\Facades\DB;

class GroupTaskService
{
    /**
     * registra progreso en tareas del tipo dado para el usuario
     * en todas sus conversaciones grupales activas.
     */
    public static function registrarProgreso(int $userId, string $type): void
    {
        // buscar todas las conversaciones grupales del usuario
        $conversationIds = DB::table('conversation_user')
            ->where('user_id', $userId)
            ->pluck('conversation_id');

        // buscar tareas del tipo en esas conversaciones
        $tasks = GroupTask::where('type', $type)
            ->whereIn('conversation_id', $conversationIds)
            ->get();

        foreach ($tasks as $task) {
            $pivot = $task->users()
                ->where('user_id', $userId)
                ->first();

            // si no tiene la tarea asignada o ya la completó, saltar
            if (!$pivot || $pivot->pivot->completed_at) {
                continue;
            }

            $nuevoProgreso = $pivot->pivot->progress + 1;
            $completada    = $nuevoProgreso >= $task->required_amount;

            $task->users()->updateExistingPivot($userId, [
                'progress'     => $nuevoProgreso,
                'completed_at' => $completada ? now() : null,
            ]);

            // si se completó, otorgar puntos
            if ($completada) {
                $user = \App\Models\User::find($userId);
                $user->increment('total_points', $task->points);

                UserPoints::create([
                    'user_id'         => $userId,
                    'conversation_id' => $task->conversation_id,
                    'group_task_id'   => $task->id,
                    'points'          => $task->points,
                    'reason'          => "Tarea completada: {$task->description}",
                ]);
            }
        }
    }
}