<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{

     public function __construct()
    {
        $this->middleware('auth')->only(['list']);
        $this->middleware('auth:api')->only([ 'delete']);
    }
  

    public function list()
    {
        return view('payment.index');
    }

   

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Payment::all();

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
            'nama_payment' => 'required',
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
       $Payment = Payment::create($input);

       return response()->json([
            'data' => $Payment
       ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $Payment)
    {
        return response()->json([
            'data' => $Payment
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $Payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $Payment)
    {

        $validator = Validator::make($request->all(), [
            'status' => 'required',

        ]);

        if ($validator->fails()) {
            return response()->json(
                $validator->errors(),
                422
            );
        }

        $Payment->update([
            "status"=> $request['status'],
        ]);
        // $input = $request->all();

        // $uploadPath = public_path('uploads/');
      
        // if ($request->has('gambar')) {
        //     file::delete('uploads/' . $Payment->gambar);
        //     $gambar = $request->file('gambar');
        //     $nama_gambar = time() . rand(1,9) . '.' . $gambar->getClientOriginalExtension();
        //     $gambar->move($uploadPath, $nama_gambar);
        //     $input['gambar'] =  $nama_gambar;
        // } else {
        //     unset($input['gambar']);
        // }

     

        return response()->json([
            'success' => 'true',
            'data' => $Payment
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $Payment)
    {
       file::delete('uploads/' . $Payment->gambar);
       $Payment->delete();

        return response()->json([
            'message' => 'success'
        ]);
    }
}
?>