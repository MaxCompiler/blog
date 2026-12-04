<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(){
        $posts = DB::table('posts')
            ->join('users','users.id', '=','posts.user_id')
            ->select('posts.id', 'posts.title', 'posts.content', 'posts.created_at', 'users.name as author')
            ->orderByDesc('posts.id')
            ->get();
        
        return view('posts.index', ['posts' => $posts]);

    }

    public function show($id){
        $post = DB::table('posts')
            ->join('users','users.id','=','posts.user_id')
            ->select('posts.*','users.name as author')
            ->where('posts.id', $id)
            ->first();

        abort_if(is_null($post), 404);

        return view('posts.show', ['post'=> $post]);
    }

    public function create(){
        return view('posts.create');
    }

    public function store(Request $request){
        $data = $request->validate([
            'title'=> 'required|string|max:200',
            'content' => 'required|string'
        ]);

        try{
            DB::table('posts')->insert([
                'user_id' => Auth::id(),
                'title' => $data['title'],
                'content' => $data['content'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        
        }catch(QueryException $e){
            Log::error("El error esta en : ". $e->getMessage());

            return back()
                ->withInput()->with('error', 'No se pudo guardar la nota. Intenta de nuevo.');
        }

        return redirect()->route('posts.index')->with('exito', 'Nota creada correctamente.');
        
    }


    public function edit($id){
        $post = DB::table('posts')->where('id',$id)->first();

        abort_if(is_null($post), 404);
        abort_if((int)$post->user_id !== (int) Auth::id() ,403);

        return view('posts.edit', ['post'=> $post]);
    }

    public function update(Request $request, $id){
        $data = $request->validate([
            'title'=> 'required|string|max:200',
            'content'=> 'required|string'
        ]);

        try{
            $filas = DB::table('posts')
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->update([
                'title' => $data['title'],
                'content' => $data['content'],
                'updated_at' => now(),
            ]);

            abort_if($filas === 0, 403);

        }catch(QueryException $e){
            Log::error('El error esta en: '. $e->getMessage());

            return back()->withInput()->with('error', 'No se pudo actualizar la nota.');
        }

        return redirect()->route('posts.show', $id)->with('exito', 'Nota actualizada correctamente.');
    }

    public function destroy($id){

        try{
            $filas = DB::table('posts')
                ->where('id', $id)
                ->where('user_id' , Auth::id())
                ->delete();

            abort_if($filas === 0, 403);

        }catch(QueryException $e){
            Log::error('El error esta en: '. $e->getMessage());

            return back()->with('error','No se pudo eliminar la nota.');
        }

        return redirect()->route('posts.index')->with('exito', 'Nota eliminada correctamente.');
    }
}
