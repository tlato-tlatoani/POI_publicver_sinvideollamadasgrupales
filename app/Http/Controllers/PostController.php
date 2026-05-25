<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\PostComment;
use App\Models\PostRating;
use App\Services\GroupTaskService;
use App\Models\PostPhoto;

class PostController extends Controller
{
    
    public function index(Request $request)
    {
        $posts = Post::with(['user:id,username,profile_photo', 'photos', 'ratings'])
            ->where('is_active', true)
            ->latest()
            ->paginate(10);

        return Inertia::render('Publicacion', [
            'posts' => $posts,
        ]);

       
    }

    // crear publicación
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => ['required', 'string', 'max:100'],
            'description'    => ['required', 'string'],
            'available_from' => ['nullable', 'date_format:H:i'],
            'available_to'   => ['nullable', 'date_format:H:i'],
            'opening_days'   => ['nullable', 'array'],
            'photos'   => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'max:5120'],
        ]);

        $post = Post::create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);

         GroupTaskService::registrarProgreso(Auth::id(), 'publish');

        // Guardar fotos si vienen
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $file) {
                $path = $file->store('post-photos', 'public');

                PostPhoto::create([
                    'post_id'       => $post->id,
                    'file_path'     => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'order'         => $index,
                ]);
            }
        }

        return redirect()->route('posts.show', $post->id);
    }

    //  detalle de publicación
    public function show(Post $post)
    {
        $post->load([
            'user:id,username,profile_photo',
            'photos',
            'comments.user:id,username,profile_photo',
            'ratings',
        ]);

        
        $post->comments->transform(function ($comment) use ($post) {

            $rating = $post->ratings
                ->where('user_id', $comment->user_id)
                ->first();

            $comment->user_rating = $rating?->rating;

            return $comment;
        });


        // promedio de calificaciones
        $avgRating = $post->ratings->avg('rating');

        // calificación del usuario actual si ya valoró
        $userRating = $post->ratings
            ->where('user_id', Auth::id())
            ->first()?->rating;

        return Inertia::render('Publicacion', [
            'post'       => $post,
            'avgRating'  => round($avgRating, 1),
            'userRating' => $userRating,
        ]);
    }

    //  agregar comentario
    public function comment(Request $request, Post $post)
    {
        $validated = $request->validate([
            'comment' => ['nullable', 'string', 'max:500'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        // verificar si ya califico
        if (!empty($validated['rating'])) {

            $existingRating = $post->ratings()
                ->where('user_id', Auth::id())
                ->first();

            if ($existingRating) {

                return response()->json([
                    'ok' => false,
                    'message' => 'Ya calificaste esta publicación'
                ], 422);
            }

            $post->ratings()->create([
                'user_id' => Auth::id(),
                'rating' => $validated['rating']
            ]);
        }

        $comment = null;

        if (!empty($validated['comment'])) {

            $comment = $post->comments()->create([
                'comment' => $validated['comment'],
                'user_id' => Auth::id(),
            ]);

            GroupTaskService::registrarProgreso(Auth::id(), 'comment_and_review');
            $comment->load('user:id,username,profile_photo');

            // agregar rating al comentario
            $comment->user_rating = $validated['rating'] ?? null;
        }

        $avgRating = $post->ratings()->avg('rating');

        return response()->json([
            'ok' => true,
            'comment' => $comment,
            'avgRating' => round($avgRating, 1),
        ]);
    }

    //carrusel de puntuacion mas alta
    public function dashboard(){

        $topPosts = Post::with([
            'user:id,username,profile_photo',
            'photos',
            'ratings'
        ])
        ->withAvg('ratings', 'rating')
        ->orderByDesc('ratings_avg_rating')
        ->take(9)
        ->get();

        $posts = Post::with([
            'user:id,username,profile_photo',
            'photos',
            'ratings'

        ])
        ->latest()
        ->get();


        return Inertia::render('Dashboard', [
            'topPosts' => $topPosts,
             'posts' => $posts,
        ]);
    }


}