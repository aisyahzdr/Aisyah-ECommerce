<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{

     public function __construct()
    {
        $this->middleware('auth')->only(['list']);
        $this->middleware('auth:api')->only([ 'delete']);
    }
  

    public function list()
    {
        return view('kategori.index');
    }

   

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();

        return response()->json([
            'data' => $categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'required|image|mimes:jpg,png,jpeg,webp'
        ]);

        if ($validator->fails()) {
            return response()->json(
                $validator->errors(),
                422
            );
        }

        $input = $request->all();

        /**$uploadPath = public_path('uploads/');
      
        if ($request->has('gambar')) {
            $gambar = $request->file('gambar');
            $nama_gambar = time() . rand(1,9) . '.' . $gambar->getClientOriginalExtension();
            $gambar->move($uploadPath, $nama_gambar);
            $input['gambar'] =  $nama_gambar;
        }*/

        $file = $request->file('gambar');
     
        /**$gambar_nama = "";*/
        if (isset($file)) {
            $gambar_nama = time().'.'.$request['gambar']->getClientOriginalExtension();
            $file->move(public_path("uploads/"), $gambar_nama);
        }

       $input['gambar']=$gambar_nama??"";
       $category = Category::create($input);

       return response()->json([
            'data' => $category
       ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return response()->json([
            'data' => $category
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {

        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required',
            'deskripsi' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(
                $validator->errors(),
                422
            );
        }

        $input = $request->all();

        $uploadPath = public_path('uploads/');
      
        if ($request->has('gambar')) {
            file::delete('uploads/' . $category->gambar);
            $gambar = $request->file('gambar');
            $nama_gambar = time() . rand(1,9) . '.' . $gambar->getClientOriginalExtension();
            $gambar->move($uploadPath, $nama_gambar);
            $input['gambar'] =  $nama_gambar;
        } else {
            unset($input['gambar']);
        }

        $category->update($input);

        return response()->json([
            'success' => 'true',
            'data' => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
       file::delete('uploads/' . $category->gambar);
       $category->delete();

        return response()->json([
            'message' => 'success'
        ]);
    }
}
?>