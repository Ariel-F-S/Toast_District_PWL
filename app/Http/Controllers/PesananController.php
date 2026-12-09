<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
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
            'metode_pembayaran'  => ['required', 'in:cash,qris,bank_transfer'],
            'payment_channel'    => ['nullable', 'in:bca_va,bri_va,bni_va'],
            'nominal_dibayar'    => ['nullable', 'numeric', 'min:0'],
            'midtrans_order_id'  => ['nullable', 'string', 'max:30'],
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

        $isOnlinePayment = in_array($validated['metode_pembayaran'], ['qris', 'bank_transfer'], true);
        $jenisPembayaranDb = $isOnlinePayment ? 'qris' : 'tunai';
        $channel = $validated['payment_channel'] ?? 'bca_va';

        if ($isOnlinePayment) {
            $midtransOrderId = trim((string) ($validated['midtrans_order_id'] ?? ''));
            if ($midtransOrderId === '') {
                throw ValidationException::withMessages([
                    'metode_pembayaran' => 'Pembayaran online harus diselesaikan melalui Midtrans terlebih dahulu.',
                ]);
            }

            $trxStatus = $this->syncMidtransPaymentStatus($midtransOrderId);
            if (!in_array($trxStatus, ['settlement', 'capture'], true)) {
                throw ValidationException::withMessages([
                    'metode_pembayaran' => 'Pembayaran di Midtrans belum berstatus berhasil (Settlement).',
                ]);
            }

            $existingOrder = DB::table('orders')->where('kode_pesanan', $midtransOrderId)->first();
            if ($existingOrder) {
                DB::table('orders')
                    ->where('id', $existingOrder->id)
                    ->update([
                        'status_pembayaran' => 'lunas',
                        'nominal_dibayar'   => $existingOrder->total_harga,
                        'updated_at'        => now(),
                    ]);

                return redirect()
                    ->route('pelanggan.pesanan')
                    ->with('success', 'Pesanan ' . $midtransOrderId . ' berhasil dibuat dan sudah LUNAS!');
            }
        }

        $orderData = DB::transaction(function () use ($validated, $groupedItems, $jenisPembayaranDb, $channel) {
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

            $kodePesanan = !empty($validated['midtrans_order_id'])
                && !DB::table('orders')->where('kode_pesanan', $validated['midtrans_order_id'])->exists()
                ? $validated['midtrans_order_id']
                : 'ORD-' . now()->format('Ymd-His') . '-' . strtoupper(substr(uniqid(), -4));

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
                'metode_pembayaran'  => $jenisPembayaranDb === 'qris' ? $channel : 'cash',
                'nominal_dibayar'    => $nominalBayar,
                'bukti_pembayaran'   => null,
                'status_pembayaran'  => $jenisPembayaranDb === 'qris' ? 'lunas' : 'belum_lunas',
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
            ->route('pelanggan.pesanan')
            ->with('success', 'Pesanan ' . $orderData['kode_pesanan'] . ' berhasil dibuat! Silakan tunggu hingga siap diambil.');
    }

    public function createMidtransToken(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan'       => ['required', 'string', 'max:100'],
            'no_hp_pemesan'      => ['nullable', 'string', 'max:20'],
            'metode_pengambilan' => ['required', 'in:pick_up,dine_in'],
            'payment_channel'    => ['nullable', 'in:bca_va,bri_va,bni_va'],
            'catatan_khusus'     => ['nullable', 'string', 'max:255'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.menu_id'    => ['required', 'integer', 'exists:menus,id'],
            'items.*.jumlah'     => ['required', 'integer', 'min:1'],
        ], [
            'nama_pemesan.required' => 'Nama pemesan wajib diisi terlebih dahulu.',
            'items.required'        => 'Pilih minimal 1 menu terlebih dahulu.',
            'items.min'             => 'Pilih minimal 1 menu terlebih dahulu.',
        ]);

        $serverKey = (string) config('midtrans.server_key');
        $clientKey = (string) config('midtrans.client_key');

        if (
            $serverKey === '' ||
            $clientKey === '' ||
            str_contains($serverKey, 'xxxx') ||
            str_contains($clientKey, 'xxxx')
        ) {
            return response()->json([
                'message' => 'Midtrans Sandbox belum dikonfigurasi. Isi MIDTRANS_CLIENT_KEY dan MIDTRANS_SERVER_KEY di file .env.',
            ], 422);
        }

        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $menuId = (int) $item['menu_id'];
            $qty = (int) $item['jumlah'];
            $groupedItems[$menuId] = ($groupedItems[$menuId] ?? 0) + $qty;
        }

        try {
            $result = DB::transaction(function () use ($validated, $groupedItems, $serverKey) {
                $menus = Menu::whereIn('id', array_keys($groupedItems))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $totalHarga = 0;
                $itemDetails = [];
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

                    $hargaSatuan = (int) round((float) $menu->harga);
                    $subtotal = $hargaSatuan * $qty;
                    $totalHarga += $subtotal;

                    $menu->decrement('stok', $qty);
                    $menu->refresh();

                    if ($menu->stok <= 0) {
                        $menu->update(['status_tersedia' => false]);
                    }

                    $itemDetails[] = [
                        'id'       => (string) $menu->id,
                        'price'    => $hargaSatuan,
                        'quantity' => $qty,
                        'name'     => substr($menu->nama_menu, 0, 50),
                    ];

                    $detailRows[] = [
                        'menu_id'      => $menu->id,
                        'jumlah'       => $qty,
                        'harga_satuan' => $hargaSatuan,
                        'subtotal'     => $subtotal,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ];
                }

                $orderId = 'ORD-' . now()->format('Ymd-His') . '-' . strtoupper(substr(uniqid(), -4));
                $channel = $validated['payment_channel'] ?? 'bca_va';

                $dbOrderId = DB::table('orders')->insertGetId([
                    'kode_pesanan'       => $orderId,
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
                    'jenis_pembayaran'   => 'qris',
                    'metode_pembayaran'  => $channel,
                    'nominal_dibayar'    => 0,
                    'bukti_pembayaran'   => null,
                    'status_pembayaran'  => 'belum_lunas',
                    'status_pesanan'     => 'menunggu',
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);

                foreach ($detailRows as &$row) {
                    $row['order_id'] = $dbOrderId;
                }
                unset($row);

                DB::table('order_details')->insert($detailRows);

                \Midtrans\Config::$serverKey = $serverKey;
                \Midtrans\Config::$isProduction = (bool) config('midtrans.is_production', false);
                \Midtrans\Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
                \Midtrans\Config::$is3ds = (bool) config('midtrans.is_3ds', true);

                $params = [
                    'transaction_details' => [
                        'order_id'     => $orderId,
                        'gross_amount' => (int) round($totalHarga),
                    ],
                    'enabled_payments' => [$channel],
                    'item_details'     => $itemDetails,
                    'customer_details' => [
                        'first_name' => trim($validated['nama_pemesan']),
                        'email'      => Auth::user()?->email ?? 'pelanggan@toastdistrict.local',
                        'phone'      => !empty($validated['no_hp_pemesan']) ? $validated['no_hp_pemesan'] : '081234567890',
                    ],
                ];

                $snapToken = \Midtrans\Snap::getSnapToken($params);
                Cache::put("midtrans_snap_token_{$orderId}", $snapToken, now()->addDay());

                return [
                    'snap_token'  => $snapToken,
                    'order_id'    => $orderId,
                    'total_harga' => (int) round($totalHarga),
                ];
            });

            return response()->json($result);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $firstMessage = collect($errors)->flatten()->first() ?? 'Data pesanan tidak valid.';

            return response()->json([
                'message' => $firstMessage,
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Gagal membuat transaksi Midtrans: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function checkMidtransStatus(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string', 'max:50'],
        ]);

        if ((string) config('midtrans.server_key') === '') {
            return response()->json(['status' => 'error', 'message' => 'Server key belum dikonfigurasi.'], 422);
        }

        $details = $this->fetchMidtransTransactionDetails($validated['order_id']);
        $trxStatus = $details['transaction_status'];
        $snapToken = Cache::get("midtrans_snap_token_{$validated['order_id']}");

        return response()->json([
            'transaction_status' => $trxStatus,
            'paid'               => in_array($trxStatus, ['settlement', 'capture'], true),
            'va_number'          => $details['va_number'],
            'bank'               => $details['bank'],
            'snap_token'         => $snapToken,
        ]);
    }

    private function fetchMidtransTransactionDetails(string $orderCode): array
    {
        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey === '' || str_contains($serverKey, 'xxxx')) {
            return [
                'transaction_status' => 'pending',
                'va_number'          => null,
                'bank'               => null,
            ];
        }

        \Midtrans\Config::$serverKey = $serverKey;
        \Midtrans\Config::$isProduction = (bool) config('midtrans.is_production', false);

        try {
            $status = \Midtrans\Transaction::status($orderCode);

            $trxStatus = is_object($status)
                ? ($status->transaction_status ?? 'pending')
                : ($status['transaction_status'] ?? 'pending');

            $vaNumber = null;
            $bank = null;

            $vaNumbers = is_object($status)
                ? ($status->va_numbers ?? [])
                : ($status['va_numbers'] ?? []);

            if (!empty($vaNumbers) && isset($vaNumbers[0])) {
                $firstVa = $vaNumbers[0];
                $vaNumber = is_object($firstVa) ? ($firstVa->va_number ?? null) : ($firstVa['va_number'] ?? null);
                $bank = is_object($firstVa) ? ($firstVa->bank ?? null) : ($firstVa['bank'] ?? null);
            }

            if (!$vaNumber) {
                $permataVa = is_object($status)
                    ? ($status->permata_va_number ?? null)
                    : ($status['permata_va_number'] ?? null);
                if ($permataVa) {
                    $vaNumber = $permataVa;
                    $bank = 'permata';
                }
            }

            if (in_array($trxStatus, ['settlement', 'capture'], true)) {
                $order = DB::table('orders')->where('kode_pesanan', $orderCode)->first();
                if ($order && $order->status_pembayaran !== 'lunas' && $order->status_pesanan !== 'dibatalkan') {
                    DB::table('orders')
                        ->where('id', $order->id)
                        ->update([
                            'status_pembayaran' => 'lunas',
                            'nominal_dibayar'   => $order->total_harga,
                            'updated_at'        => now(),
                        ]);
                }
            }

            return [
                'transaction_status' => $trxStatus,
                'va_number'          => $vaNumber,
                'bank'               => $bank,
            ];
        } catch (\Throwable $e) {
            return [
                'transaction_status' => 'pending',
                'va_number'          => null,
                'bank'               => null,
            ];
        }
    }

    private function syncMidtransPaymentStatus(string $orderCode): string
    {
        return $this->fetchMidtransTransactionDetails($orderCode)['transaction_status'];
    }

    public function batal(Request $request, int $orderId)
    {
        $order = DB::table('orders')
            ->where('id', $orderId)
            ->when(Auth::check(), function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->first();

        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $statusPesanan = strtolower((string) ($order->status_pesanan ?? 'menunggu'));
        $statusBayar = strtolower((string) ($order->status_pembayaran ?? 'belum_lunas'));

        if ($statusPesanan === 'dibatalkan') {
            return back()->with('error', 'Pesanan ' . $order->kode_pesanan . ' sudah dibatalkan sebelumnya.');
        }

        if ($statusBayar === 'lunas') {
            return back()->with('error', 'Pesanan yang sudah LUNAS tidak dapat dibatalkan langsung.');
        }

        if (!in_array($statusPesanan, ['menunggu', 'pending'], true)) {
            return back()->with('error', 'Pesanan yang sedang diproses atau sudah selesai tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($orderId) {
            $lockedOrder = DB::table('orders')->where('id', $orderId)->lockForUpdate()->first();
            if (!$lockedOrder) {
                return;
            }

            $currentStatus = strtolower((string) ($lockedOrder->status_pesanan ?? 'menunggu'));
            $currentPayStatus = strtolower((string) ($lockedOrder->status_pembayaran ?? 'belum_lunas'));

            if (!in_array($currentStatus, ['menunggu', 'pending'], true) || $currentPayStatus === 'lunas') {
                return;
            }

            $details = DB::table('order_details')->where('order_id', $orderId)->get();
            foreach ($details as $detail) {
                if (!empty($detail->menu_id) && (int) $detail->jumlah > 0) {
                    $menu = Menu::lockForUpdate()->find($detail->menu_id);
                    if ($menu) {
                        $menu->increment('stok', (int) $detail->jumlah);
                        $menu->refresh();
                        if ($menu->stok > 0 && !$menu->status_tersedia) {
                            $menu->update(['status_tersedia' => true]);
                        }
                    }
                }
            }

            DB::table('orders')
                ->where('id', $orderId)
                ->update([
                    'status_pesanan'    => 'dibatalkan',
                    'status_pembayaran' => 'dibatalkan',
                    'updated_at'        => now(),
                ]);
        });

        Cache::forget("midtrans_snap_token_{$order->kode_pesanan}");

        $serverKey = (string) config('midtrans.server_key');
        if ($serverKey !== '' && !str_contains($serverKey, 'xxxx') && !empty($order->kode_pesanan)) {
            $baseUrl = config('midtrans.is_production')
                ? 'https://api.midtrans.com/v2'
                : 'https://api.sandbox.midtrans.com/v2';

            try {
                Http::withBasicAuth($serverKey, '')
                    ->timeout(5)
                    ->post("{$baseUrl}/{$order->kode_pesanan}/cancel");
            } catch (\Throwable $e) {
                // Abaikan jika transaksi belum sempat tercatat di Midtrans atau sudah kadaluarsa
            }
        }

        return back()->with('success', 'Pesanan ' . $order->kode_pesanan . ' berhasil dibatalkan dan stok menu telah dikembalikan.');
    }

    public function riwayat()
    {
        $orders = DB::table('orders')
            ->where('user_id', Auth::id())
            ->where('jenis_pesanan', 'online')
            ->orderByRaw("
                CASE
                    WHEN status_pesanan = 'dibatalkan' THEN 5
                    WHEN status_pembayaran = 'belum_lunas' THEN 1
                    WHEN status_pesanan = 'menunggu' THEN 2
                    WHEN status_pesanan = 'siap_diambil' THEN 3
                    WHEN status_pesanan = 'selesai' THEN 4
                    ELSE 6
                END ASC
            ")
            ->orderByDesc('created_at')
            ->get();

        $syncedAny = false;
        foreach ($orders as $order) {
            if (
                $order->jenis_pembayaran === 'qris'
                && $order->status_pembayaran === 'belum_lunas'
                && $order->status_pesanan !== 'dibatalkan'
                && !empty($order->created_at)
                && Carbon::parse($order->created_at)->gt(now()->subDay())
            ) {
                $trxStatus = $this->syncMidtransPaymentStatus($order->kode_pesanan);
                if (in_array($trxStatus, ['settlement', 'capture'], true)) {
                    $syncedAny = true;
                }
            }
        }

        if ($syncedAny) {
            $orders = DB::table('orders')
                ->where('user_id', Auth::id())
                ->where('jenis_pesanan', 'online')
                ->orderByRaw("
                CASE
                    WHEN status_pesanan = 'dibatalkan' THEN 5
                    WHEN status_pembayaran = 'belum_lunas' THEN 1
                    WHEN status_pesanan = 'menunggu' THEN 2
                    WHEN status_pesanan = 'siap_diambil' THEN 3
                    WHEN status_pesanan = 'selesai' THEN 4
                    ELSE 6
                END ASC
            ")
            ->orderByDesc('created_at')
                ->get();
        }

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
            ->orderByRaw("
                CASE
                    WHEN status_pesanan = 'dibatalkan' THEN 5
                    WHEN status_pembayaran = 'belum_lunas' THEN 1
                    WHEN status_pesanan = 'menunggu' THEN 2
                    WHEN status_pesanan = 'siap_diambil' THEN 3
                    WHEN status_pesanan = 'selesai' THEN 4
                    ELSE 6
                END ASC
            ")
            ->orderByDesc('created_at');

        if (in_array($statusFilter, ['menunggu', 'siap_diambil', 'selesai', 'dibatalkan'], true)) {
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
            'status_pesanan' => ['required', 'in:menunggu,siap_diambil,selesai,dibatalkan'],
        ]);

        $order = DB::table('orders')->where('id', $orderId)->first();
        if (!$order) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        if ($validated['status_pesanan'] === 'dibatalkan') {
            return $this->batal($request, $orderId);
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