<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProcurementRequest;
use App\Http\Requests\ReceiveProcurementRequest;
use App\Models\Procurement;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\ProcurementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcurementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Procurement::query()->with(['supplier', 'user'])->withCount('details');

        if ($request->filled('search')) {
            $query->search((string) $request->input('search'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $procurements = $query
            ->orderByDesc('procurement_date')
            ->orderByDesc('id_procurement')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Procurement::count(),
            'pending' => Procurement::where('status', Procurement::STATUS_PENDING)->count(),
            'partial' => Procurement::where('status', Procurement::STATUS_PARTIAL)->count(),
            'received' => Procurement::where('status', Procurement::STATUS_RECEIVED)->count(),
        ];

        return view('procurements.index', compact('procurements', 'counts'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('supplier_name')->get();
        $products = Product::operational()->active()->orderBy('product_name')->get();

        return view('procurements.create', compact('suppliers', 'products'));
    }

    public function store(ProcurementRequest $request, ProcurementService $procurementService): RedirectResponse
    {
        $procurement = $procurementService->create($request->validated(), $request->user());

        return redirect()
            ->route('procurements.show', $procurement)
            ->with('success', 'Pengadaan '.$procurement->code.' berhasil dibuat dan menunggu penerimaan barang.');
    }

    public function show(Procurement $procurement): View
    {
        $procurement->load(['supplier', 'user', 'details.product']);

        $movements = StockMovement::with('user')
            ->where('reference_type', 'pengadaan')
            ->where('reference_id', $procurement->id_procurement)
            ->orderBy('id_movement')
            ->get();

        return view('procurements.show', compact('procurement', 'movements'));
    }

    public function receiveForm(Procurement $procurement): View|RedirectResponse
    {
        if ($procurement->isFullyReceived()) {
            return redirect()
                ->route('procurements.show', $procurement)
                ->with('error', 'Pengadaan ini sudah diterima seluruhnya.');
        }

        $procurement->load(['supplier', 'user', 'details.product']);

        return view('procurements.receive', compact('procurement'));
    }

    public function receive(ReceiveProcurementRequest $request, Procurement $procurement, ProcurementService $procurementService): RedirectResponse
    {
        $updated = $procurementService->receive(
            $procurement->id_procurement,
            (array) $request->input('received', []),
            $request->user()
        );

        $message = $updated->isFullyReceived()
            ? 'Penerimaan barang selesai. Seluruh jumlah pengadaan sudah masuk ke stok.'
            : 'Penerimaan barang sebagian berhasil dicatat dan stok sudah diperbarui.';

        return redirect()->route('procurements.show', $updated)->with('success', $message);
    }
}
