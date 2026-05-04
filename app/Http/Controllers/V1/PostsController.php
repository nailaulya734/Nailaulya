<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Models\Posts;
use App\Models\User;
use Illuminate\Http\Request;

class PostsController extends Controller
{

    public function index()
    {
       try {
           $post = Posts::select('id', 'title', 'content', 'status', 'user_id')->get();

            return response()->json([
                'data' => $post
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }

    public function createdPost(Request $request)
    {
        try {
            // dd($request);
            $request->validate([
                'user_id' => 'required|string|max:150',
                'title' => 'required|string|max:150',
                'content' => 'required|string|max:150',
                'status' => 'required|in:draft,published'
            ]);

            $user = User::where('id', $request->user_id)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Akun tidak ditemukan. Pastikan username benar'
                ], 404);
            }

            $data = Posts::create([
                'title' => $request->input('title'),
                'content' => $request->input('content'),
                'status' => $request->input('status'),
                'user_id' => $user->id
            ]);

            return response()->json([
                'data' => $data
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            dd($e);
            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }


    public function updatePost(Request $request, $id)
    {
        try {
            // dd($id);
            $user = auth()->guard('api')->user();
            $checkData = Posts::where('id', $id)->first();

            if (!$checkData) {
                return response()->json([
                    'message' => 'Post tidak ditemukan'
                ], 404);
            }
            $request->validate([
                'user_id' => 'required|string|max:150',
                'title' => 'required|string|max:150',
                'content' => 'required|string|max:150',
                'status' => 'required|in:draft,published'
            ]);

            $user = User::where('id', $user->id)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Akun tidak ditemukan. Pastikan username benar'
                ], 404);
            }

            // dd($checkUser->id);
           $data = Posts::where('id', $id)->update([
                'title' => $request->input('title'),
                'content' => $request->input('content'),
                'status' => $request->input('status')
            ]);

            return response()->json([
                'data' => $data
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            dd($e);
            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }


    public function deletePost($id)
    {
        try {
            $checkData = Posts::where('id', $id)->first();

            if (!$checkData) {
                return response()->json([
                    'message' => 'Post tidak ditemukan'
                ], 404);
            }
            Comments::where('post_id', $id)->delete();

            $data = Posts::where('id', $id)->delete();
          

            return response()->json([
                'data' => $data
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            dd($e);
            return response()->json([
                'message' => 'Terjadi kesalahan pada server'
            ], 500);
        }
    }
}
