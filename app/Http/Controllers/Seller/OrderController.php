<?php

declare(strict_types=1);

namespace App\Http\Controllers\Seller;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\FulfilmentOrder;
use App\Models\Store;
use App\Models\StoreStaff;
use App\Services\Order\OrderPdfService;
use App\Services\Order\OrderStateMachine;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function __construct(
        protected OrderStateMachine $stateMachine,
        protected OrderPdfService $pdfService
    ) {}

    /**
     * Flipkart Seller Hub style Forward Orders Console:
     * Upcoming Orders -> To Accept -> To Pack (Pending Label / Pending RTD) -> To Dispatch -> In Transit -> Pending Service -> Completed Orders
     */
    public function index(Request $request): View
    {
        $seller = Auth::user()->seller;
        if (!$seller) {
            abort(403, 'Unauthorized seller account.');
        }

        // Auto-release Upcoming Orders whose dispatch_after window has arrived
        FulfilmentOrder::where('seller_id', $seller->id)
            ->where('status', 'upcoming')
            ->whereNotNull('dispatch_after')
            ->where('dispatch_after', '<=', now())
            ->each(function (FulfilmentOrder $upcomingFo) {
                try {
                    $this->stateMachine->transitionFulfilmentOrder(
                        $upcomingFo,
                        'placed',
                        'Dispatch window reached; automatically moved from Upcoming Orders to To Accept.'
                    );
                } catch (\Throwable) {
                    // Keep order as-is if transition is blocked
                }
            });

        $storeId = $request->query('store_id');
        $channel = $request->query('channel', $request->query('tab', 'all'));
        $dateRange = $request->query('date_range', 'all');
        $logistics = $request->query('logistics', 'all');
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $viewMode = $request->query('view', 'order_id'); // 'smart_groups' | 'order_id'
        $subTab = $request->query('sub_tab', 'pending_label'); // 'pending_label' | 'pending_rtd'

        $baseQuery = FulfilmentOrder::query()
            ->where('seller_id', $seller->id)
            ->with([
                'order.customer.user',
                'items.product.media',
                'items.variant.media',
                'items.variant.product.media',
                'items.returns',
                'store',
                'inventoryLocation',
                'shipment.tracking',
                'shipment.ndrCases',
            ]);

        if ($storeId) {
            $baseQuery->where('store_id', (int) $storeId);
        }

        if ($channel === 'quick') {
            $baseQuery->where('fulfilment_type', FulfilmentType::QUICK);
        } elseif ($channel === 'online') {
            $baseQuery->where('fulfilment_type', FulfilmentType::STANDARD);
        } elseif ($channel === 'pickup') {
            $baseQuery->where('fulfilment_type', FulfilmentType::PICKUP);
        }

        if ($dateRange === 'today') {
            $baseQuery->whereDate('created_at', today());
        } elseif ($dateRange === '7days') {
            $baseQuery->where('created_at', '>=', now()->subDays(7));
        } elseif ($dateRange === '30days') {
            $baseQuery->where('created_at', '>=', now()->subDays(30));
        }

        if ($logistics && $logistics !== 'all') {
            $baseQuery->whereHas('shipment', function (Builder $sq) use ($logistics) {
                $sq->where('provider', $logistics);
            });
        }

        if ($search !== '') {
            $baseQuery->where(function (Builder $q) use ($search) {
                $q->where('fulfilment_order_number', 'like', "%{$search}%")
                    ->orWhereHas('order', function (Builder $oq) use ($search) {
                        $oq->where('order_number', 'like', "%{$search}%")
                            ->orWhere('address_snapshot', 'like', "%{$search}%");
                    })
                    ->orWhereHas('items', function (Builder $iq) use ($search) {
                        $iq->where('title', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%");
                    })
                    ->orWhereHas('shipment', function (Builder $sq) use ($search) {
                        $sq->where('awb', 'like', "%{$search}%")
                            ->orWhere('shipment_number', 'like', "%{$search}%");
                    });
            });
        }

        // Compute Flipkart Stage Bucket Counts
        $pendingLabelCount = $this->applyStageFilter(clone $baseQuery, 'to_pack', 'pending_label')->count();
        $pendingRtdCount = $this->applyStageFilter(clone $baseQuery, 'to_pack', 'pending_rtd')->count();
        $stageCounts = [
            'to_accept' => $this->applyStageFilter(clone $baseQuery, 'to_accept')->count(),
            'to_pack' => $pendingLabelCount + $pendingRtdCount,
            'pending_label' => $pendingLabelCount,
            'pending_rtd' => $pendingRtdCount,
            'to_dispatch' => $this->applyStageFilter(clone $baseQuery, 'to_dispatch')->count(),
            'in_transit' => $this->applyStageFilter(clone $baseQuery, 'in_transit')->count(),
            'pending_service' => $this->applyStageFilter(clone $baseQuery, 'pending_service')->count(),
            'completed' => $this->applyStageFilter(clone $baseQuery, 'completed')->count(),
            'upcoming' => $this->applyStageFilter(clone $baseQuery, 'upcoming')->count(),
        ];

        // Legacy counts for compatibility
        $counts = [
            'all' => (clone $baseQuery)->count(),
            'quick' => (clone $baseQuery)->where('fulfilment_type', FulfilmentType::QUICK)->count(),
            'online' => (clone $baseQuery)->where('fulfilment_type', FulfilmentType::STANDARD)->count(),
            'pickup' => (clone $baseQuery)->where('fulfilment_type', FulfilmentType::PICKUP)->count(),
            'action_needed' => $stageCounts['to_accept'] + $stageCounts['to_pack'],
        ];

        // Determine active stage
        $stage = $request->query('stage');
        if (!$stage) {
            if ($status && $status !== 'all') {
                $stage = 'all';
            } elseif ($stageCounts['to_accept'] > 0) {
                $stage = 'to_accept';
            } elseif ($stageCounts['to_pack'] > 0) {
                $stage = 'to_pack';
            } elseif ($stageCounts['to_dispatch'] > 0) {
                $stage = 'to_dispatch';
            } else {
                $stage = 'to_accept';
            }
        }

        // Auto-pick non-empty sub_tab in To Pack if user didn't specify one
        if ($stage === 'to_pack' && !$request->has('sub_tab')) {
            if ($stageCounts['pending_label'] === 0 && $stageCounts['pending_rtd'] > 0) {
                $subTab = 'pending_rtd';
            }
        }

        $listQuery = clone $baseQuery;
        if ($status && $status !== 'all') {
            if ($status === 'pending') {
                $listQuery->whereIn('status', ['placed', 'store_accepted', 'packing', 'confirmed', 'packed']);
            } else {
                $listQuery->where('status', $status);
            }
        } elseif ($stage !== 'all') {
            $this->applyStageFilter($listQuery, $stage, $subTab);
        }

        $perPage = (int) $request->query('per_page', 20);
        $perPage = in_array($perPage, [10, 20, 50], true) ? $perPage : 20;

        $orders = $listQuery->latest()->paginate($perPage)->withQueryString();

        // Build Smart Groups when in To Accept or To Pack with smart_groups view
        $smartGroups = collect();
        if (in_array($stage, ['to_accept', 'to_pack'], true) && $viewMode === 'smart_groups') {
            $smartGroups = $this->buildSmartGroups($orders->getCollection());
        }

        $stores = Store::where('seller_id', $seller->id)->get();

        return view('seller.orders.index', [
            'orders' => $orders,
            'smartGroups' => $smartGroups,
            'stage' => $stage,
            'subTab' => $subTab,
            'viewMode' => $viewMode,
            'tab' => $channel,
            'channel' => $channel,
            'dateRange' => $dateRange,
            'logistics' => $logistics,
            'status' => $status ?? 'all',
            'storeId' => $storeId,
            'search' => $search,
            'stageCounts' => $stageCounts,
            'counts' => $counts,
            'stores' => $stores,
            'perPage' => $perPage,
        ]);
    }

    /**
     * Apply Flipkart stage bucket filter to a FulfilmentOrder query.
     */
    protected function applyStageFilter(Builder $query, string $stage, string $subTab = 'pending_label'): Builder
    {
        return match ($stage) {
            'upcoming' => $query->where(function (Builder $q) {
                $q->where('status', 'upcoming')
                    ->orWhere(function (Builder $dq) {
                        $dq->where('status', 'placed')
                            ->whereNotNull('dispatch_after')
                            ->where('dispatch_after', '>', now());
                    })
                    ->orWhereHas('order', fn (Builder $oq) => $oq->where('status', OrderStatus::PENDING->value));
            }),
            'to_accept' => $query->where('status', 'placed')
                ->where(function (Builder $dq) {
                    $dq->whereNull('dispatch_after')->orWhere('dispatch_after', '<=', now());
                })
                ->whereDoesntHave('order', fn (Builder $oq) => $oq->where('status', OrderStatus::PENDING->value)),
            'to_pack' => $subTab === 'pending_rtd'
                ? $query->whereIn('status', ['packed', 'packing'])
                : $query->whereIn('status', ['confirmed', 'store_accepted']),
            'to_dispatch' => $query->whereIn('status', ['ready_to_ship', 'ready', 'rider_assigned', 'accepted']),
            'in_transit' => $query->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery']),
            'pending_service' => $query->where(function (Builder $q) {
                $q->where('status', 'delivery_failed')
                    ->orWhereHas('shipment', function (Builder $sq) {
                        $sq->where('status', 'ndr_raised')
                            ->orWhereHas('ndrCases', fn (Builder $nq) => $nq->whereIn('status', ['pending', 'open', 'reattempt_scheduled']));
                    });
            }),
            'completed' => $query->where(function (Builder $q) {
                $q->whereIn('status', ['delivered', 'cancelled', 'returned', 'refunded', 'returned_to_store'])
                    ->orWhereHas('items.returns');
            }),
            default => $query,
        };
    }

    /**
     * Group orders by primary SKU/product for Flipkart Smart Groups view.
     */
    protected function buildSmartGroups(Collection $orders): Collection
    {
        return $orders->groupBy(function (FulfilmentOrder $fo) {
            $firstItem = $fo->items->first();
            return $firstItem?->sku ?: ('product_' . ($firstItem?->variant_id ?? $fo->id));
        })->map(function (Collection $groupOrders, string $key) {
            $firstFo = $groupOrders->first();
            $firstItem = $firstFo->items->first();
            $prices = $groupOrders->map(fn (FulfilmentOrder $fo) => (float) $fo->total_amount);

            return [
                'key' => $key,
                'title' => $firstItem?->title ?? 'Product Bundle',
                'sku' => $firstItem?->sku ?? 'N/A',
                'product_id' => $firstItem?->variant?->product_id ?? $firstItem?->product_id,
                'image_url' => $firstItem?->variant?->product?->primary_image_url ?? $firstItem?->product?->primary_image_url,
                'total_qty' => $groupOrders->sum(fn (FulfilmentOrder $fo) => $fo->items->sum('qty')),
                'order_count' => $groupOrders->count(),
                'min_price' => $prices->min() ?? 0,
                'max_price' => $prices->max() ?? 0,
                'order_ids' => $groupOrders->pluck('id')->all(),
                'orders' => $groupOrders,
            ];
        })->values();
    }

    /**
     * Show detailed fulfilment order management console.
     */
    public function show(FulfilmentOrder $fulfilmentOrder): View
    {
        $seller = Auth::user()->seller;
        if (!$seller || $fulfilmentOrder->seller_id !== $seller->id) {
            abort(403, 'Unauthorized access to this order.');
        }

        $fulfilmentOrder->loadMissing([
            'order.customer.user',
            'items.variant.product',
            'store',
            'inventoryLocation',
            'shipment.tracking',
            'statusHistory.changedByUser',
        ]);

        $allowedNext = $this->stateMachine->getAllowedNextFulfilmentStatuses($fulfilmentOrder);

        $storeStaff = $fulfilmentOrder->store_id
            ? StoreStaff::where('store_id', $fulfilmentOrder->store_id)->with('user')->get()
            : collect();

        return view('seller.orders.show', [
            'fo' => $fulfilmentOrder,
            'allowedNext' => $allowedNext,
            'storeStaff' => $storeStaff,
        ]);
    }

    /**
     * Release an Upcoming Order to To Accept immediately.
     */
    public function releaseUpcoming(FulfilmentOrder $fulfilmentOrder): RedirectResponse
    {
        $this->authorizeOrder($fulfilmentOrder);

        try {
            $fulfilmentOrder->dispatch_after = now();
            $fulfilmentOrder->save();

            if (strtolower((string) $fulfilmentOrder->status) === 'upcoming') {
                $this->stateMachine->transitionFulfilmentOrder(
                    $fulfilmentOrder,
                    'placed',
                    'Released from Upcoming Orders to To Accept by seller.',
                    Auth::id()
                );
            }

            return back()->with('success', "Order #{$fulfilmentOrder->fulfilment_order_number} moved to To Accept.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Accept a single order (To Accept -> To Pack / Pending Label).
     */
    public function accept(FulfilmentOrder $fulfilmentOrder): RedirectResponse
    {
        $this->authorizeOrder($fulfilmentOrder);

        $target = $fulfilmentOrder->fulfilment_type === FulfilmentType::QUICK ? 'store_accepted' : 'confirmed';

        try {
            $this->stateMachine->transitionFulfilmentOrder(
                $fulfilmentOrder,
                $target,
                'Order accepted by seller in Orders Console.',
                Auth::id()
            );

            return back()->with('success', "Order #{$fulfilmentOrder->fulfilment_order_number} accepted and moved to To Pack (Pending Label).");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Print Label / Mark Packed (To Pack Pending Label -> Pending RTD).
     */
    public function packLabel(FulfilmentOrder $fulfilmentOrder): RedirectResponse
    {
        $this->authorizeOrder($fulfilmentOrder);

        $target = $fulfilmentOrder->fulfilment_type === FulfilmentType::QUICK ? 'packing' : 'packed';

        try {
            $this->stateMachine->transitionFulfilmentOrder(
                $fulfilmentOrder,
                $target,
                'Shipping label generated and package packed by seller.',
                Auth::id()
            );

            return back()
                ->with('success', "Label generated for #{$fulfilmentOrder->fulfilment_order_number}. Moved to Pending RTD.")
                ->with('open_label_url', route('seller.orders.shipping_label', $fulfilmentOrder));
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Mark Ready To Dispatch (To Pack Pending RTD -> To Dispatch, awaiting Rider Pickup).
     */
    public function markRtd(FulfilmentOrder $fulfilmentOrder): RedirectResponse
    {
        $this->authorizeOrder($fulfilmentOrder);

        $target = $fulfilmentOrder->fulfilment_type === FulfilmentType::QUICK ? 'ready' : 'ready_to_ship';

        try {
            $this->stateMachine->transitionFulfilmentOrder(
                $fulfilmentOrder,
                $target,
                'Marked Ready To Dispatch (RTD). Awaiting rider pickup.',
                Auth::id()
            );

            return back()->with('success', "Order #{$fulfilmentOrder->fulfilment_order_number} marked Ready To Dispatch. Rider pickup updates will sync automatically.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel an order from Upcoming / To Accept / To Pack / To Dispatch.
     */
    public function cancel(Request $request, FulfilmentOrder $fulfilmentOrder): RedirectResponse
    {
        $this->authorizeOrder($fulfilmentOrder);

        $reason = trim((string) $request->input('reason', 'Cancelled by seller before dispatch.'));

        try {
            $this->stateMachine->transitionFulfilmentOrder(
                $fulfilmentOrder,
                'cancelled',
                $reason,
                Auth::id()
            );

            return back()->with('success', "Order #{$fulfilmentOrder->fulfilment_order_number} cancelled successfully.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Perform bulk actions (Accept, Print Labels & Pack, Mark RTD, Cancel).
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        $seller = Auth::user()->seller;
        if (!$seller) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'action' => ['required', 'in:accept,pack_label,mark_rtd,cancel'],
            'order_ids' => ['required', 'array', 'min:1'],
            'order_ids.*' => ['integer'],
        ]);

        $orders = FulfilmentOrder::where('seller_id', $seller->id)
            ->whereIn('id', $validated['order_ids'])
            ->get();

        $processed = 0;
        $errors = [];

        foreach ($orders as $fo) {
            $isQuick = $fo->fulfilment_type === FulfilmentType::QUICK;
            $target = match ($validated['action']) {
                'accept' => $isQuick ? 'store_accepted' : 'confirmed',
                'pack_label' => $isQuick ? 'packing' : 'packed',
                'mark_rtd' => $isQuick ? 'ready' : 'ready_to_ship',
                'cancel' => 'cancelled',
            };

            try {
                $this->stateMachine->transitionFulfilmentOrder(
                    $fo,
                    $target,
                    "Bulk action ({$validated['action']}) by seller.",
                    Auth::id()
                );
                $processed++;
            } catch (\Throwable $e) {
                $errors[] = "#{$fo->fulfilment_order_number}: {$e->getMessage()}";
            }
        }

        $message = "{$processed} order(s) updated successfully.";
        if ($validated['action'] === 'pack_label' && $processed > 0) {
            return back()
                ->with('success', $message . ' Shipping labels ready.')
                ->with('open_label_url', route('seller.orders.bulk_labels', ['ids' => implode(',', $orders->pluck('id')->all())]));
        }

        if (!empty($errors)) {
            return back()->with('warning', $message . ' Skipped ' . count($errors) . ' order(s).');
        }

        return back()->with('success', $message);
    }

    /**
     * Printable multi-order Shipping Labels sheet (Flipkart bulk Print Labels).
     */
    public function bulkLabels(Request $request): View
    {
        $seller = Auth::user()->seller;
        if (!$seller) {
            abort(403);
        }

        $ids = array_filter(array_map('intval', explode(',', (string) $request->query('ids', ''))));
        $orders = FulfilmentOrder::where('seller_id', $seller->id)
            ->whereIn('id', $ids)
            ->with(['order', 'items', 'store', 'shipment'])
            ->get();

        return view('seller.orders.bulk-labels', [
            'orders' => $orders,
            'seller' => $seller,
        ]);
    }

    /**
     * Export current filtered orders list as CSV (Other Actions -> Download Order List .csv).
     */
    public function export(Request $request): StreamedResponse
    {
        $seller = Auth::user()->seller;
        if (!$seller) {
            abort(403);
        }

        $stage = $request->query('stage', 'all');
        $subTab = $request->query('sub_tab', 'pending_label');

        $query = FulfilmentOrder::query()
            ->where('seller_id', $seller->id)
            ->with(['order', 'items', 'store', 'shipment'])
            ->latest();

        if ($stage !== 'all') {
            $this->applyStageFilter($query, $stage, $subTab);
        }

        $orders = $query->get();
        $filename = "allzone-orders-{$stage}-" . now()->format('Y-m-d') . ".csv";

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Package Number',
                'Order Number',
                'Status',
                'Channel',
                'Store',
                'Items',
                'Total Qty',
                'Sold At (INR)',
                'AWB / Tracking',
                'Created At',
            ]);

            foreach ($orders as $fo) {
                fputcsv($handle, [
                    $fo->fulfilment_order_number,
                    $fo->order?->order_number ?? '',
                    $fo->status,
                    $fo->fulfilment_type?->value ?? 'standard',
                    $fo->store?->name ?? 'Primary Store',
                    $fo->items->pluck('title')->implode(' | '),
                    $fo->items->sum('qty'),
                    $fo->total_amount,
                    $fo->shipment?->awb ?? 'Pending',
                    $fo->created_at?->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Perform state machine transition (Accept, Pack, Ready, Ship, etc.).
     */
    public function transition(Request $request, FulfilmentOrder $fulfilmentOrder): RedirectResponse
    {
        $this->authorizeOrder($fulfilmentOrder);

        $request->validate([
            'target_status' => 'required|string',
            'note' => 'nullable|string|max:255',
        ]);

        $target = $request->input('target_status');
        $note = $request->input('note');

        try {
            $this->stateMachine->transitionFulfilmentOrder(
                $fulfilmentOrder,
                $target,
                $note,
                Auth::id()
            );

            return back()->with('success', "Order #{$fulfilmentOrder->fulfilment_order_number} transitioned to " . ucwords(str_replace('_', ' ', $target)) . " successfully!");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Download Packing Slip PDF.
     */
    public function packingSlip(FulfilmentOrder $fulfilmentOrder): Response
    {
        $this->authorizeOrder($fulfilmentOrder);

        return $this->pdfService->generatePackingSlipPdf($fulfilmentOrder);
    }

    /**
     * Download Tax Invoice PDF.
     */
    public function invoice(FulfilmentOrder $fulfilmentOrder): Response
    {
        $this->authorizeOrder($fulfilmentOrder);

        if (!$fulfilmentOrder->order) {
            abort(404, 'Parent order not found.');
        }

        return $this->pdfService->generateInvoicePdf($fulfilmentOrder->order);
    }

    /**
     * Download Shipping Label PDF.
     */
    public function shippingLabel(FulfilmentOrder $fulfilmentOrder): Response
    {
        $this->authorizeOrder($fulfilmentOrder);

        return $this->pdfService->generateShippingLabelPdf($fulfilmentOrder);
    }

    /**
     * API for Topbar audio alert & pending orders live badge polling.
     */
    public function pendingCount(Request $request): JsonResponse
    {
        $seller = Auth::user()?->seller;
        if (!$seller) {
            return response()->json(['pending_count' => 0, 'new_orders' => 0]);
        }

        $pendingCount = FulfilmentOrder::where('seller_id', $seller->id)
            ->whereIn('status', ['placed', 'store_accepted', 'confirmed'])
            ->count();

        $freshPlaced = FulfilmentOrder::where('seller_id', $seller->id)
            ->where('status', 'placed')
            ->where('created_at', '>=', now()->subSeconds(45))
            ->count();

        return response()->json([
            'pending_count' => $pendingCount,
            'has_fresh' => $freshPlaced > 0,
            'timestamp' => now()->timestamp,
        ]);
    }

    protected function authorizeOrder(FulfilmentOrder $fulfilmentOrder): void
    {
        $seller = Auth::user()->seller;
        if (!$seller || $fulfilmentOrder->seller_id !== $seller->id) {
            abort(403, 'Unauthorized access.');
        }
    }
}
