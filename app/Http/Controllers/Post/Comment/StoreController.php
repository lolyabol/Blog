<?php

namespace App\Http\Controllers\Post\Comment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\Comment\StoreRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function __invoke(Post $post, StoreRequest $request)
    {
        
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['post_id'] = $post->id;

        Log::info('Data to save: ', $data);

        // Проверяем, что сообщение не пустое
        if (empty($data['message'])) {
            Log::error('Message is empty!');
            return back()->withErrors(['message' => 'Сообщение не может быть пустым']);
        }

        try {
            $comment = Comment::create($data);
            Log::info('Comment created with ID: ' . $comment->id);

            // Проверяем, сохранился ли комментарий
            $savedComment = Comment::find($comment->id);
            if ($savedComment) {
                Log::info('Comment successfully saved to DB');
            } else {
                Log::error('Comment was not saved!');
            }
        } catch (\Exception $e) {
            Log::error('Error creating comment: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Ошибка при сохранении комментария']);
        }

        return redirect()->route('post.show', $post->id);
    }
}
