<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SliderController extends Controller
{
    // public static function middleware(): array
    // {
    //     return [
    //         new Middleware(middleware: 'auth:api', except: ['index']),
    //     ];
    // }

    /*public function __construct()
    {
        $this->middleware('auth:api', ['except' => 'index']);
    }*/

    /**
     * Display a listing of the resource.
     */

     public function __construct()
    {
        $this->middleware('auth')->only(['list']);
        $this->middleware('auth:api')->only([ 'delete']);
    }

    public function list()
    {
        $sliders = Slider::all();

        return view('slider.index', compact('sliders'));
    }

    public function index()
    {
        $categories = Slider::all();

        return response()->json([
            'success' => true,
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
            'nama_slider' => 'required',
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
       $Slider = Slider::create($input);

       return response()->json([
            'success' => true,
            'data' => $Slider
       ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Slider $Slider)
    {
        return response()->json([
            'data' => $Slider
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $Slider)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $Slider)
    {

        $validator = Validator::make($request->all(), [
            'nama_slider' => 'required',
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
            file::delete('uploads/' . $Slider->gambar);
            $gambar = $request->file('gambar');
            $nama_gambar = time() . rand(1,9) . '.' . $gambar->getClientOriginalExtension();
            $gambar->move($uploadPath, $nama_gambar);
            $input['gambar'] =  $nama_gambar;
        } else {
            unset($input['gambar']);
        }
        $Slider->updaet($input);
        return response()->json([
            'success' => true,
            'message' => 'success'
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $Slider)
    {

        file::delete('uploads/' . $Slider->gambar);
       $Slider->delete();

        return response()->json([
            'success' => true,
            'message' => 'success'
        ]);
    }
}
?>