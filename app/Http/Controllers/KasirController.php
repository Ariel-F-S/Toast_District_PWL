<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        return response()
            ->view('kasir.index', compact('menus'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan'       => ['nullable', 'string', 'max:100'],
            'no_hp_pemesan'      => ['nullable', 'string', 'max:20'],
            'metode_pengambilan' => ['required', 'in:dine_in,pick_up'],
            'metode_pembayaran'  => ['nullable', 'in:cash,qris,tunai,qr'],
            'catatan_khusus'     => ['nullable', 'string'],
            'nominal_dibayar'    => ['required', 'numeric', 'min:0'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.menu_id'    => ['required', 'integer', 'exists:menus,id'],
            'items.*.jumlah'     => ['required', 'integer', 'min:1'],
        ], [
            'items.required'          => 'Keranjang pesanan masih kosong. Pilih minimal 1 menu.',
            'items.min'               => 'Keranjang pesanan masih kosong. Pilih minimal 1 menu.',
            'nominal_dibayar.required'=> 'Nominal uang tunai wajib diisi.',
        ]);

        $rawPayment = strtolower($validated['metode_pembayaran'] ?? 'cash');
        $metodePembayaran = in_array($rawPayment, ['qris', 'qr'], true) ? 'qris' : 'cash';
        $jenisPembayaranDb = $metodePembayaran === 'qris' ? 'qris' : 'tunai';

        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $menuId = (int) $item['menu_id'];
            $qty = (int) $item['jumlah'];
            $groupedItems[$menuId] = ($groupedItems[$menuId] ?? 0) + $qty;
        }

        $orderData = DB::transaction(function () use ($validated, $groupedItems, $metodePembayaran, $jenisPembayaranDb) {
            $menuIds = array_keys($groupedItems);

            $menus = Menu::whereIn('id', $menuIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalHarga = 0;
            $detailRows = [];
            $receiptItems = [];

            foreach ($groupedItems as $menuId => $qty) {
                $menu = $menus->get($menuId);

                if (!$menu) {
                    throw ValidationException::withMessages([
                        'items' => "Menu dengan ID {$menuId} tidak ditemukan.",
                    ]);
                }
                if (!$menu->status_tersedia || $menu->stok <= 0) {
                    throw ValidationException::withMessages([
                        'items' => "Stok menu \"{$menu->nama_menu}\" sudah habis.",
                    ]);
                }
                if ($qty > $menu->stok) {
                    throw ValidationException::withMessages([
                        'items' => "Stok \"{$menu->nama_menu}\" hanya tersisa {$menu->stok} (diminta {$qty}).",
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

                $receiptItems[] = [
                    'nama_menu'    => $menu->nama_menu,
                    'jumlah'       => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal'     => $subtotal,
                ];
            }

            $nominalDibayar = $metodePembayaran === 'qris'
                ? $totalHarga
                : (float) $validated['nominal_dibayar'];

            if ($nominalDibayar < $totalHarga) {
                throw ValidationException::withMessages([
                    'nominal_dibayar' => 'Nominal uang tunai kurang dari total harga (Rp ' . number_format($totalHarga, 0, ',', '.') . ').',
                ]);
            }

            $kembalian = $metodePembayaran === 'qris'
                ? 0.0
                : ($nominalDibayar - $totalHarga);

            $kodePesanan = 'POS-' . now()->format('Ymd-His') . '-' . strtoupper(substr(uniqid(), -4));
            $namaPemesan = !empty(trim($validated['nama_pemesan'] ?? ''))
                ? trim($validated['nama_pemesan'])
                : 'Pelanggan Kasir';

            $orderId = DB::table('orders')->insertGetId([
                'kode_pesanan'       => $kodePesanan,
                'user_id'            => null,
                'kasir_id'           => Auth::id(),
                'jenis_pesanan'      => 'offline',
                'nama_pemesan'       => $namaPemesan,
                'no_hp_pemesan'      => $validated['no_hp_pemesan'] ?? null,
                'metode_pengambilan' => $validated['metode_pengambilan'],
                'alamat_pengiriman'  => null,
                'tanggal_acara'      => null,
                'catatan_khusus'     => $validated['catatan_khusus'] ?? null,
                'total_harga'        => $totalHarga,
                'jenis_pembayaran'   => $jenisPembayaranDb,
                'nominal_dibayar'    => $nominalDibayar,
                'bukti_pembayaran'   => null,
                'status_pembayaran'  => 'lunas',
                'status_pesanan'     => 'selesai',
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);

            foreach ($detailRows as &$row) {
                $row['order_id'] = $orderId;
            }
            unset($row);

            DB::table('order_details')->insert($detailRows);

            return [
                'order_id'           => $orderId,
                'kode_pesanan'       => $kodePesanan,
                'nama_pemesan'       => $namaPemesan,
                'metode_pengambilan' => $validated['metode_pengambilan'],
                'metode_pembayaran'  => $metodePembayaran,
                'catatan_khusus'     => $validated['catatan_khusus'] ?? null,
                'kasir_nama'         => Auth::user()->nama ?? Auth::user()->name ?? 'Kasir',
                'total_harga'        => $totalHarga,
                'nominal_dibayar'    => $nominalDibayar,
                'kembalian'          => $kembalian,
                'items'              => $receiptItems,
                'waktu_transaksi'    => now()->format('d/m/Y H:i:s'),
            ];
        });

        return redirect()
            ->route('kasir.struk', $orderData['order_id'])
            ->with('struk', $orderData)
            ->with('success', 'Transaksi kasir berhasil disimpan dan stok menu telah diperbarui.');
    }

    public function struk(Request $request, int $orderId)
    {
        $struk = $request->session()->get('struk');

        if (!$struk || (int) ($struk['order_id'] ?? 0) !== $orderId) {
            $order = DB::table('orders')->where('id', $orderId)->first();

            if (!$order) {
                abort(404, 'Data struk tidak ditemukan.');
            }

            $details = DB::table('order_details')
                ->join('menus', 'order_details.menu_id', '=', 'menus.id')
                ->where('order_details.order_id', $orderId)
                ->select(
                    'menus.nama_menu',
                    'order_details.jumlah',
                    'order_details.harga_satuan',
                    'order_details.subtotal'
                )
                ->get()
                ->map(fn ($d) => (array) $d)
                ->all();

            $kasirNama = 'Kasir';
            if ($order->kasir_id) {
                $kasir = DB::table('users')->where('id', $order->kasir_id)->first();
                if ($kasir) {
                    $kasirNama = $kasir->nama ?? $kasir->name ?? 'Kasir';
                }
            }

            $dbPayment = strtolower((string) ($order->jenis_pembayaran ?? 'tunai'));
            $metodePembayaran = in_array($dbPayment, ['qris', 'qr'], true) ? 'qris' : 'cash';

            $struk = [
                'order_id'           => $order->id,
                'kode_pesanan'       => $order->kode_pesanan,
                'nama_pemesan'       => $order->nama_pemesan,
                'metode_pengambilan' => $order->metode_pengambilan,
                'metode_pembayaran'  => $metodePembayaran,
                'catatan_khusus'     => $order->catatan_khusus,
                'kasir_nama'         => $kasirNama,
                'total_harga'        => (float) $order->total_harga,
                'nominal_dibayar'    => (float) $order->nominal_dibayar,
                'kembalian'          => $metodePembayaran === 'qris'
                    ? 0.0
                    : max(0.0, (float) $order->nominal_dibayar - (float) $order->total_harga),
                'items'              => $details,
                'waktu_transaksi'    => \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i:s'),
            ];
        }

        return view('kasir.struk', compact('struk'));
    }
}