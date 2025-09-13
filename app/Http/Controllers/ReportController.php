<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB as FacadesDB;

class ReportController extends Controller 
{
    public function __construct()
    {
        // return [
        //     new Middleware(middleware: 'auth:api', except: ['index']),
        // ];
    }

    public function get_reports(Request $request)
    {
       
        $report = FacadesDB::table('order_details')
            ->join('products', 'products.id', '=', 'order_details.id_produk')
            ->select(FacadesDB::raw('
            nama_barang,
            count(*) as jumlah_dibeli,
            harga, 
            SUM(total) as pendapatan, 
            SUM(Jumlah) as total_qty'))
            ->whereRaw("date(order_details.created_at) >= '$request->dari'")
            ->whereRaw("date(order_details.created_at) <= '$request->sampai'")
            ->groupBy('id_produk', 'nama_barang', 'harga')
            ->get();

            return response()->json([
                'data' => $report
            ]);
    }

    public function index()
    {
       return view('report.index');
    }
}
