<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GroupTask;
use App\Models\Conversation;

class GroupTaskController extends Controller
{
    // lista de tareas grupales y progreso del usuario actual
    public function index(Conversation $conversation)
    {
        $user = Auth::user();

        //verificar que el usuario es parte de la conversación
        if (!$conversation->users()->where('user_id', $user->id)->exists()){
            abort(403, 'No tienes permiso para ver estas tareas grupales.');
        }

        $tasks = $conversation->groupTasks()
        ->with(['creator:id,username,profile_photo'])
        ->get()
        ->map(function ($task) use ($user) {
            $pivot = $task->users()->where('user_id', $user->id)->first()?->pivot;

            return [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'type' => $task->type,
                'required_amount' => $task->required_amount,
                'points' => $task->points,
                'creator' => $task->creator,

                // progreso del usuario actual en la tarea
                'progress' =>  $pivot->progress ?? 0,
                'completed_at' => $pivot ?->completed_at,
                'claimed_at' => $pivot ?->claimed_at,
            ];
        });

        return response()->json($tasks);

    }

    // crear una nueva tarea grupal
    public function store(Request $request, Conversation $conversation)
    {
        $user = Auth::user();

        //verificar que el usuario es parte de la conversación
        if (!$conversation->users()->where('user_id', $user->id)->exists()) {
            abort(403, 'No tienes permiso para crear tareas grupales en esta conversación.');
        }

        $validated = $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:comment_and_review,publish,send_messages'],
            'required_amount' => ['required', 'integer', 'min:1'],
            'points' => ['required', 'integer', 'min:1'],
        ]);

        $task = $conversation->groupTasks()->create([
            ...$validated,
            'created_by' => $user->id,
        ]);

        //registrar tarea para los miembros del grupo con progreso inicial

        $memberIds = $conversation->users()->pluck('user_id');
        $task->users()->attach($memberIds, ['progress' => 0]);

        return response()->json([
            'ok' => true,
            'task'=> $task->load('creator:id,username,profile_photo'),
        ]);

    }

    public function complete(Request $request, GroupTask $task)
    {
        $user = Auth::user();

        // buscar el registro del usuario en la tarea actual
        $pivot = $task->users()->where('user_id',$user->id)->first();
        if (!$pivot) {
            abort(403, 'No tienes esta tarea asignada.');
        }

        //si ya se completo no hace nada

        if ($pivot->pivot->completed_at) {
            return response()->json(['ok' => false, 'message' => 'Tarea ya completada.']);
        }

        $nuevoProgreso = $pivot->pivot->progress +1;
        $completada = $nuevoProgreso >= $task->required_amount;

        //actualizar progreso
        $task->users()->updateExistingPivot($user->id, [
            'progress' => $nuevoProgreso,
            'completed_at' => $completada ? now() : null,
        ]);

        return response()->json(['ok' => true, 
        'progress' => $nuevoProgreso,
        'completed' => $completada]);

    }



}