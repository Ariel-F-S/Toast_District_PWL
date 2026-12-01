<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal = $request->query('tanggal_awal');
        $tanggalAkhir = $request->query('tanggal_akhir');

        $ordersQuery = DB::table('orders')
            ->orderByDesc('created_at');

        if (!empty($tanggalAwal)) {
            $ordersQuery->whereDate('created_at', '>=', $tanggalAwal);
        }

        if (!empty($tanggalAkhir)) {
            $ordersQuery->whereDate('created_at', '<=', $tanggalAkhir);
        }

        $orders = $ordersQuery->get();

        $paidOrders = $orders->where('status_pembayaran', 'lunas');
        $totalPendapatan = (float) $paidOrders->sum('total_harga');
        $pendapatanTunai = (float) $paidOrders->where('jenis_pembayaran', 'tunai')->sum('total_harga');
        $pendapatanQris = (float) $paidOrders
            ->whereIn('jenis_pembayaran', ['qris', 'qris_dp', 'qris_lunas'])
            ->sum('total_harga');

        $totalPesanan = $orders->count();

        $orderIds = $orders->pluck('id')->all();
        $detailsByOrder = [];
        $totalItemTerjual = 0;

        if (!empty($orderIds)) {
            $details = DB::table('order_details')
                ->join('menus', 'order_details.menu_id', '=', 'menus.id')
                ->whereIn('order_details.order_id', $orderIds)
                ->select(
                    'order_details.order_id',
                    'menus.nama_menu',
                    'order_details.jumlah',
                    'order_details.harga_satuan',
                    'order_details.subtotal'
                )
                ->get();

            foreach ($details as $detail) {
                $detailsByOrder[$detail->order_id][] = $detail;
                $totalItemTerjual += (int) $detail->jumlah;
            }
        }

        return view('owner.laporan', compact(
            'orders',
            'detailsByOrder',
            'totalPendapatan',
            'pendapatanTunai',
            'pendapatanQris',
            'totalPesanan',
            'totalItemTerjual',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }
}