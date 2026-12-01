<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function create()
    {
        $menus = Menu::orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        return view('pesanan.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan'       => ['required', 'string', 'max:100'],
            'no_hp_pemesan'      => ['nullable', 'string', 'max:20'],
            'metode_pengambilan' => ['required', 'in:pick_up,dine_in'],
            'metode_pembayaran'  => ['required', 'in:cash,qris'],
            'nominal_dibayar'    => ['nullable', 'numeric', 'min:0'],
            'catatan_khusus'     => ['nullable', 'string', 'max:255'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.menu_id'    => ['required', 'integer', 'exists:menus,id'],
            'items.*.jumlah'     => ['required', 'integer', 'min:1'],
        ], [
            'nama_pemesan.required' => 'Nama pemesan wajib diisi agar mudah dipanggil saat pengambilan.',
            'items.required'        => 'Pilih minimal 1 menu terlebih dahulu.',
            'items.min'             => 'Pilih minimal 1 menu terlebih dahulu.',
        ]);

        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $menuId = (int) $item['menu_id'];
            $qty = (int) $item['jumlah'];
            $groupedItems[$menuId] = ($groupedItems[$menuId] ?? 0) + $qty;
        }

        $jenisPembayaranDb = $validated['metode_pembayaran'] === 'qris' ? 'qris' : 'tunai';

        $orderData = DB::transaction(function () use ($validated, $groupedItems, $jenisPembayaranDb) {
            $menuIds = array_keys($groupedItems);

            $menus = Menu::whereIn('id', $menuIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalHarga = 0;
            $detailRows = [];

            foreach ($groupedItems as $menuId => $qty) {
                $menu = $menus->get($menuId);

                if (!$menu) {
                    throw ValidationException::withMessages([
                        'items' => "Menu dengan ID {$menuId} tidak ditemukan.",
                    ]);
                }
                if (!$menu->status_tersedia || $menu->stok <= 0) {
                    throw ValidationException::withMessages([
                        'items' => "Stok menu \"{$menu->nama_menu}\" sedang habis.",
                    ]);
                }
                if ($qty > $menu->stok) {
                    throw ValidationException::withMessages([
                        'items' => "Stok \"{$menu->nama_menu}\" tersisa {$menu->stok} (diminta {$qty}).",
                    ]);
                }

                $hargaSatuan = (float) $menu->harga;
                $subtotal = $hargaSatuan * $qty;
                $totalHarga += $subtotal;

                $menu->decrement('stok', $qty);
                $menu->refresh();

                if ($menu->stok <= 0) {
                    $menu->update(['status_tersedia' => false]);
                }

                $detailRows[] = [
                    'menu_id'      => $menu->id,
                    'jumlah'       => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal'     => $subtotal,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }

            $kodePesanan = 'ORD-' . now()->format('Ymd-His') . '-' . strtoupper(substr(uniqid(), -4));

            $nominalBayar = $jenisPembayaranDb === 'qris'
                ? (isset($validated['nominal_dibayar']) && (float) $validated['nominal_dibayar'] > 0
                    ? (float) $validated['nominal_dibayar']
                    : $totalHarga)
                : 0;

            $orderId = DB::table('orders')->insertGetId([
                'kode_pesanan'       => $kodePesanan,
                'user_id'            => Auth::id(),
                'kasir_id'           => null,
                'jenis_pesanan'      => 'online',
                'nama_pemesan'       => trim($validated['nama_pemesan']),
                'no_hp_pemesan'      => $validated['no_hp_pemesan'] ?? null,
                'metode_pengambilan' => $validated['metode_pengambilan'],
                'alamat_pengiriman'  => null,
                'tanggal_acara'      => null,
                'catatan_khusus'     => $validated['catatan_khusus'] ?? null,
                'total_harga'        => $totalHarga,
                'jenis_pembayaran'   => $jenisPembayaranDb,
                'nominal_dibayar'    => $nominalBayar,
                'bukti_pembayaran'   => null,
                'status_pembayaran'  => $jenisPembayaranDb === 'qris' ? 'lunas' : 'menunggu_pembayaran',
                'status_pesanan'     => 'menunggu',
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);

            foreach ($detailRows as &$row) {
                $row['order_id'] = $orderId;
            }
            unset($row);

            DB::table('order_details')->insert($detailRows);

            return [
                'order_id'     => $orderId,
                'kode_pesanan' => $kodePesanan,
            ];
        });

        return redirect()
            ->route('pelanggan.order')
            ->with('success', 'Pesanan ' . $orderData['kode_pesanan'] . ' berhasil dibuat! Silakan tunggu hingga siap diambil.');
    }

    public function riwayat()
    {
        $orders = DB::table('orders')
            ->where('user_id', Auth::id())
            ->where('jenis_pesanan', 'online')
            ->orderByDesc('created_at')
            ->get();

        $orderIds = $orders->pluck('id')->all();

        $detailsByOrder = [];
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
            }
        }

        return view('pesanan.riwayat', compact('orders', 'detailsByOrder'));
    }

    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'all');

        $query = DB::table('orders')
            ->where('jenis_pesanan', 'online')
            ->orderByDesc('created_at');

        if (in_array($statusFilter, ['menunggu', 'siap_diambil', 'selesai'], true)) {
            $query->where('status_pesanan', $statusFilter);
        }

        $orders = $query->get();
        $orderIds = $orders->pluck('id')->all();

        $detailsByOrder = [];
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
            }
        }

        return view('pesanan.index', compact('orders', 'detailsByOrder', 'statusFilter'));
    }

    public function updateStatus(Request $request, int $orderId)
    {
        $validated = $request->validate([
            'status_pesanan' => ['required', 'in:menunggu,siap_diambil,selesai'],
        ]);

        $order = DB::table('orders')->where('id', $orderId)->first();
        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $updateData = [
            'status_pesanan' => $validated['status_pesanan'],
            'updated_at'     => now(),
        ];

        if ($validated['status_pesanan'] === 'selesai' && $order->jenis_pembayaran === 'tunai') {
            $updateData['status_pembayaran'] = 'lunas';
            if ((float) $order->nominal_dibayar <= 0) {
                $updateData['nominal_dibayar'] = $order->total_harga;
            }
        }

        DB::table('orders')->where('id', $orderId)->update($updateData);

        return back()->with('success', 'Status pesanan ' . $order->kode_pesanan . ' diperbarui menjadi ' . str_replace('_', ' ', $validated['status_pesanan']) . '.');
    }
}