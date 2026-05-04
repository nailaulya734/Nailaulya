<?php

namespace App\Http\Controllers;

use App\Models\Comments;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    public function index(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1',
                'q' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors()
                ], 422);
            }

            $params = $validator->validated();
            $perPage = $params['per_page'] ?? 10;
            $page = $params['page'] ?? 1;
            $q = $params['q'] ?? null;

            $comments = Comments::where('post_id', $id)
                ->when($q, function ($query) use ($q) {
                    $query->where('comment', 'like', '%' . $q . '%');
                })
                ->paginate($perPage, ['*'], 'page', $page);

            return response()->api($comments, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan pada server',
                'error' => $e
            ], 500);
        }
    }

    // POST /api/posts/{id}/comments - dengan validation
    public function store(Request $request, $id)
    {
        try {
            $input = $request->all();

            $validationRules = [
                'comment' => 'required|min:1',
                'user_id' => 'required|exists:users,id'
            ];

            $validator = Validator::make($input, $validationRules);
            if ($validator->fails()) {
                return new JsonResponse(
                    ['errors' => $validator->errors()],
                    Response::HTTP_BAD_REQUEST
                );
            }

            $comment = Comments::create([
                'comment' => $request->comment,
                'post_id' => $id,
                'user_id' => $request->user_id,
            ]);

            return response()->json(['data' => $comment], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan pada server',
                'error' => $e
            ], 500);
        }
    }

    // GET /api/comments/{id}
    public function show($id)
    {
      try {
          $comment = Comments::find($id);
        if (!$comment) {
            abort(404);
        }
        return response()->json($comment);
      } catch (\Exception $e) {
        return response()->json([
            'message' => 'Terjadi kesalahan pada server',
            'error' => $e
        ], 500);
      }
    }

    // PUT /api/comments/{id}
    public function update(Request $request, $id)
    {
       try {
         $comment = Comments::find($id);
        if (!$comment) {
            abort(404);
        }

        $comment->fill($request->only(['comment']));
        $comment->save();
        return response()->json($comment);
       } catch (\Exception $e) {
        return response()->json([
            'message' => 'Terjadi kesalahan pada server',
            'error' => $e
        ], 500);
       }
    }

    // DELETE /api/comments/{id}
    public function destroy($id)
    {
      try {
        $comment = Comments::find($id);
        if (!$comment) {
            return response()->json([
                'message' => 'Comment tidak ditemukan'
            ], 404);
        }
        $comment->delete();
        return response()->json(null, 204);
      } catch (\Exception $e) {
        return response()->json([
            'message' => 'Terjadi kesalahan pada server',
            'error' => $e
        ], 500);
      }
    }
}
