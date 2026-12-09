@extends('layouts.dashboard', ['portal' => 'seller', 'title' => 'Returns'])

@section('content')
<div class="space-y-4">
    <!-- Top Breadcrumb, Title & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="text-[11px] font-medium text-slate-400 mb-0.5">
                <a href="{{ route('seller.orders.index') }}" class="hover:text-[#2874F0]">Orders</a> &rsaquo; Returns
            </div>
            <h1 class="text-lg font-bold text-slate-900 dark:text-white tracking-tight">Returns</h1>
        </div>

        <form method="GET" action="{{ route('seller.returns.index') }}" class="flex items-center gap-2 w-full sm:w-80">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="bucket" value="{{ $bucket }}">
            <input type="hidden" name="date_range" value="{{ $dateRange }}">
            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Order or Return ID or Tracking ID"
                    class="w-full h-8 text-xs pl-3 pr-8 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-white focus:outline-none focus:border-[#2874F0]"
                >
                <button type="submit" class="absolute right-2 top-1.5 text-slate-400 hover:text-[#2874F0] cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </div>
        </form>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <span>✓ {{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
            <span>✗ {{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Flipkart Return Tabs: Important for Today | All Returns -->
    <div class="border-b border-slate-200 dark:border-slate-800 flex items-center gap-6 text-xs font-semibold">
        <a
            href="{{ route('seller.returns.index', ['tab' => 'important_today']) }}"
            class="pb-2.5 border-b-2 transition {{ $tab === 'important_today' ? 'border-[#2874F0] text-[#2874F0] font-bold' : 'border-transparent text-slate-600 hover:text-slate-900' }}"
        >
            Important for Today
        </a>
        <a
            href="{{ route('seller.returns.index', ['tab' => 'all_returns']) }}"
            class="pb-2.5 border-b-2 transition {{ $tab === 'all_returns' ? 'border-[#2874F0] text-[#2874F0] font-bold' : 'border-transparent text-slate-600 hover:text-slate-900' }}"
        >
            All Returns
        </a>
    </div>

    @if($tab === 'important_today')
        <!-- Executive Arrival Banner -->
        <div class="rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 text-xs font-semibold text-slate-700 dark:text-slate-200">
                <span class="w-8 h-8 rounded-full bg-blue-50 text-[#2874F0] flex items-center justify-center text-base">🚚</span>
                <span>Has an executive arrived &amp; started scanning return packages?</span>
            </div>
            <a href="{{ route('seller.returns.index', ['tab' => 'important_today']) }}" class="h-8 px-3.5 rounded-md bg-[#2874F0] hover:bg-[#1e60d5] text-white text-xs font-semibold inline-flex items-center gap-1.5 transition">
                <span>↻ Check Updates and OTC</span>
            </a>
        </div>

        <!-- 3 Stage Cards for Important for Today -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <a href="{{ route('seller.returns.index', ['tab' => 'important_today', 'bucket' => 'expected']) }}"
               class="rounded-lg px-4 py-3 border transition {{ $bucket === 'expected' || $bucket === 'all' ? 'bg-[#F3F7FF] border-[#2874F0]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800' }}">
                <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $metrics['expected_today'] }}</div>
                <div class="text-xs font-medium text-slate-600 mt-0.5">Expected Today</div>
            </a>

            <a href="{{ route('seller.returns.index', ['tab' => 'important_today', 'bucket' => 'handover_progress']) }}"
               class="rounded-lg px-4 py-3 border transition {{ $bucket === 'handover_progress' ? 'bg-[#F3F7FF] border-[#2874F0]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800' }}">
                <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $metrics['handover_progress'] }}</div>
                <div class="text-xs font-medium text-slate-600 mt-0.5">Handover In Progress</div>
            </a>

            <a href="{{ route('seller.returns.index', ['tab' => 'important_today', 'bucket' => 'handed_over']) }}"
               class="rounded-lg px-4 py-3 border transition {{ $bucket === 'handed_over' ? 'bg-[#F3F7FF] border-[#2874F0]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800' }}">
                <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $metrics['handed_over'] }}</div>
                <div class="text-xs font-medium text-slate-600 mt-0.5">Handed Over</div>
            </a>

            <div class="rounded-lg px-4 py-3 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 flex items-center text-xs text-slate-500">
                Your {{ $metrics['expected_today'] }} return package(s) will be delivered by logistics executive.
            </div>
        </div>
    @else
        <!-- Date Range Selector -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('seller.returns.index') }}" class="inline-flex items-center gap-2">
                <input type="hidden" name="tab" value="all_returns">
                <input type="hidden" name="bucket" value="{{ $bucket }}">
                <select name="date_range" onchange="this.form.submit()" class="h-8 text-xs font-medium px-3 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200">
                    <option value="30" {{ $dateRange === '30' ? 'selected' : '' }}>Returns in last 30 days</option>
                    <option value="90" {{ $dateRange === '90' ? 'selected' : '' }}>Returns in last 90 days</option>
                    <option value="180" {{ $dateRange === '180' ? 'selected' : '' }}>Returns in last 180 days</option>
                    <option value="all" {{ $dateRange === 'all' ? 'selected' : '' }}>All time returns</option>
                </select>
            </form>
        </div>

        <!-- 3 Flipkart Percentage Stage Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
            <a href="{{ route('seller.returns.index', ['tab' => 'all_returns', 'bucket' => 'all', 'date_range' => $dateRange]) }}"
               class="rounded-lg px-4 py-3 border transition {{ $bucket === 'all' && $returnState === 'all' ? 'bg-[#F3F7FF] border-[#2874F0]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 hover:border-slate-300' }}">
                <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $metrics['total_returns'] }}</div>
                <div class="text-xs font-medium text-slate-700 mt-0.5">All Returns</div>
                <div class="text-[10px] text-slate-400">100%</div>
            </a>

            <a href="{{ route('seller.returns.index', ['tab' => 'all_returns', 'bucket' => 'open', 'date_range' => $dateRange]) }}"
               class="rounded-lg px-4 py-3 border transition {{ $bucket === 'open' ? 'bg-[#F3F7FF] border-[#2874F0]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 hover:border-slate-300' }}">
                <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $metrics['open_returns'] }}</div>
                <div class="text-xs font-medium text-slate-700 mt-0.5">Open Returns</div>
                <div class="text-[10px] text-slate-400">{{ $metrics['open_pct'] }}%</div>
            </a>

            <a href="{{ route('seller.returns.index', ['tab' => 'all_returns', 'bucket' => 'closed', 'date_range' => $dateRange]) }}"
               class="rounded-lg px-4 py-3 border transition {{ $bucket === 'closed' ? 'bg-[#F3F7FF] border-[#2874F0]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 hover:border-slate-300' }}">
                <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $metrics['closed_returns'] }}</div>
                <div class="text-xs font-medium text-slate-700 mt-0.5">Closed Returns</div>
                <div class="text-[10px] text-slate-400">{{ $metrics['closed_pct'] }}%</div>
            </a>

            <a href="{{ route('seller.returns.index', ['tab' => 'all_returns', 'status' => 'requested', 'date_range' => $dateRange]) }}"
               class="rounded-lg px-4 py-3 border transition {{ $returnState === 'requested' ? 'bg-amber-50 border-amber-400' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 hover:border-slate-300' }}">
                <div class="text-lg font-bold text-amber-600">{{ $metrics['pending_approval'] }}</div>
                <div class="text-xs font-medium text-slate-700 mt-0.5">Action Needed</div>
                <div class="text-[10px] text-amber-600">Approval Pending</div>
            </a>

            <a href="{{ route('seller.returns.index', ['tab' => 'all_returns', 'status' => 'received', 'date_range' => $dateRange]) }}"
               class="rounded-lg px-4 py-3 border transition {{ $returnState === 'received' ? 'bg-[#F3F7FF] border-[#2874F0]' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 hover:border-slate-300' }}">
                <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $metrics['qc_pending'] }}</div>
                <div class="text-xs font-medium text-slate-700 mt-0.5">QC Pending</div>
                <div class="text-[10px] text-slate-400">Inspection</div>
            </a>

            <a href="{{ route('seller.returns.index', ['tab' => 'all_returns', 'status' => 'refunded', 'date_range' => $dateRange]) }}"
               class="rounded-lg px-4 py-3 border transition {{ $returnState === 'refunded' ? 'bg-emerald-50 border-emerald-400' : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 hover:border-slate-300' }}">
                <div class="text-lg font-bold text-emerald-600">{{ $metrics['refunded'] }}</div>
                <div class="text-xs font-medium text-slate-700 mt-0.5">Refunded</div>
                <div class="text-[10px] text-emerald-600">Settled</div>
            </a>
        </div>
    @endif

    <!-- Filter Toolbar + Table -->
    <div class="bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 shadow-2xs overflow-hidden">
        <div class="px-3.5 py-2.5 border-b border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2.5">
            <form method="GET" action="{{ route('seller.returns.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="hidden" name="bucket" value="{{ $bucket }}">
                <input type="hidden" name="date_range" value="{{ $dateRange }}">

                <select name="status" class="h-8 text-xs font-medium px-2.5 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                    <option value="all" {{ $returnState === 'all' ? 'selected' : '' }}>Return State (All)</option>
                    <option value="requested" {{ $returnState === 'requested' ? 'selected' : '' }}>Pending Approval</option>
                    <option value="approved" {{ $returnState === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="in_transit" {{ $returnState === 'in_transit' ? 'selected' : '' }}>In Transit</option>
                    <option value="received" {{ $returnState === 'received' ? 'selected' : '' }}>QC Inspection</option>
                    <option value="qc_passed" {{ $returnState === 'qc_passed' ? 'selected' : '' }}>QC Passed</option>
                    <option value="refunded" {{ $returnState === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    <option value="rejected" {{ $returnState === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                <button type="submit" class="h-8 px-3 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold cursor-pointer">
                    Apply
                </button>

                @if($search || $returnState !== 'all' || $bucket !== 'all')
                    <a href="{{ route('seller.returns.index', ['tab' => $tab]) }}" class="text-xs font-medium text-slate-400 hover:text-slate-600">
                        Reset
                    </a>
                @endif

                <span class="text-xs text-slate-500 ml-1"># Total {{ $returns->total() }} returns</span>
            </form>

            <a href="{{ route('seller.returns.export') }}" class="h-8 px-3 rounded-md border border-[#2874F0] text-[#2874F0] hover:bg-[#2874F0] hover:text-white text-xs font-semibold inline-flex items-center gap-1.5 transition">
                <span>↓ {{ $tab === 'important_today' ? 'Reaching you Today' : 'Request Download' }}</span>
            </a>
        </div>

        @if($returns->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full min-w-[880px] border-collapse text-left text-xs">
                    <thead class="bg-[#F8FAFC] dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800 text-[11px] font-semibold text-slate-500 uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-3">Tracking ID</th>
                            <th class="px-4 py-3">Order ID</th>
                            <th class="px-4 py-3">Quantity and Product Details</th>
                            <th class="px-4 py-3">Return Type &amp; Return ID</th>
                            <th class="px-4 py-3">Approved on</th>
                            <th class="px-4 py-3">Verification Status</th>
                            <th class="px-4 py-3">Return Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @foreach($returns as $ret)
                            @php
                                $item = $ret->orderItem;
                                $order = $item?->fulfilmentOrder?->order;
                                $thumb = $item?->variant?->product?->primary_image_url
                                    ?? $item?->product?->primary_image_url;
                            @endphp
                            <tr class="hover:bg-[#F8FBFF] dark:hover:bg-slate-800/40 transition">
                                <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                    <div class="font-mono font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $ret->pickup_waybill ?? 'Awaiting AWB' }}
                                    </div>
                                    <div class="text-[11px] text-slate-400">ALLZONE Reverse</div>
                                </td>

                                <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                    @if($order)
                                        <a href="{{ route('seller.orders.show', $item->fulfilmentOrder) }}" class="font-mono font-semibold text-slate-800 dark:text-white hover:text-[#2874F0] hover:underline">
                                            {{ $order->order_number }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">N/A</span>
                                    @endif
                                    <div class="text-[11px] text-slate-400 font-mono">
                                        {{ $item?->fulfilmentOrder?->fulfilment_order_number }}
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 align-middle">
                                    <div class="flex items-center gap-3">
                                        <span class="w-6 h-6 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold text-[11px] flex items-center justify-center shrink-0">
                                            {{ $ret->qty ?? $item?->qty ?? 1 }}
                                        </span>
                                        @if($thumb)
                                            <img src="{{ $thumb }}" alt="" class="w-10 h-10 rounded-md object-contain bg-white border border-slate-200 p-0.5 shrink-0">
                                        @else
                                            <div class="w-10 h-10 rounded-md bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400 shrink-0">📦</div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-semibold text-slate-900 dark:text-white truncate max-w-[230px]">
                                                {{ $item?->title ?? 'Product Item' }}
                                            </div>
                                            <div class="text-[11px] text-slate-500">
                                                SKU ID: <span class="font-mono">{{ $item?->sku ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                    <div class="font-semibold text-slate-800 dark:text-slate-200">
                                        {{ \Illuminate\Support\Str::limit($ret->reason ?: 'Customer Return', 24) }}
                                    </div>
                                    <a href="{{ route('seller.returns.show', $ret) }}" class="text-[11px] font-mono text-[#2874F0] hover:underline">
                                        {{ $ret->return_number }}
                                    </a>
                                </td>

                                <td class="px-4 py-3.5 align-middle whitespace-nowrap text-slate-700 dark:text-slate-300">
                                    <div>{{ ($ret->approved_at ?? $ret->created_at)->format('M d, Y') }}</div>
                                    <div class="text-[11px] text-slate-400">{{ ($ret->approved_at ?? $ret->created_at)->diffForHumans() }}</div>
                                </td>

                                <td class="px-4 py-3.5 align-middle whitespace-nowrap text-slate-600 dark:text-slate-300">
                                    {{ $ret->qc_status->label() }}
                                </td>

                                <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold border {{ $ret->status->badgeClass() }}">
                                        {{ $ret->status->label() }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 align-middle text-right whitespace-nowrap">
                                    <a href="{{ route('seller.returns.show', $ret) }}" class="h-7 px-3 rounded border border-[#2874F0] text-[#2874F0] hover:bg-[#2874F0] hover:text-white font-semibold text-xs inline-flex items-center transition">
                                        Manage &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($returns->hasPages())
                <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-[#FAFAFA]">
                    {{ $returns->links() }}
                </div>
            @endif
        @else
            <div class="py-12 px-6 text-center space-y-2">
                <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-xl">↩️</div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">No Return Requests Found</h3>
                <p class="text-xs text-slate-500">No return shipments match your current filter.</p>
            </div>
        @endif
    </div>
</div>
@endsection
