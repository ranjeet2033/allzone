@extends('layouts.dashboard', ['portal' => 'seller', 'title' => 'Forward Orders'])

@section('content')
@php
    $showCheckboxes = in_array($stage, ['to_accept', 'to_pack'], true);
    $showSmartToggle = in_array($stage, ['to_accept', 'to_pack'], true);
    $bulkActionName = match (true) {
        $stage === 'to_accept' => 'accept',
        $stage === 'to_pack' && $subTab === 'pending_label' => 'pack_label',
        $stage === 'to_pack' && $subTab === 'pending_rtd' => 'mark_rtd',
        default => null,
    };
    $bulkButtonLabel = match ($bulkActionName) {
        'accept' => 'Accept',
        'pack_label' => 'Print Labels',
        'mark_rtd' => 'Mark RTD',
        default => null,
    };
@endphp

<div class="space-y-3" x-data="{
    selectedIds: [],
    otherActionsOpen: false,
    showFlowBanner: true,
    soundEnabled: true,
    lastCount: {{ $counts['action_needed'] }},
    toggleAll(ids, checked) {
        if (checked) {
            this.selectedIds = [...new Set([...this.selectedIds, ...ids])];
        } else {
            this.selectedIds = this.selectedIds.filter(id => !ids.includes(id));
        }
    },
    toggleGroup(ids) {
        const allIn = ids.every(id => this.selectedIds.includes(id));
        this.toggleAll(ids, !allIn);
    },
    isGroupSelected(ids) {
        return ids.length > 0 && ids.every(id => this.selectedIds.includes(id));
    },
    submitBulk(action) {
        if (this.selectedIds.length === 0) return;
        this.$refs.bulkActionInput.value = action;
        this.$refs.bulkForm.submit();
    },
    playAlertChime() {
        if (!this.soundEnabled) return;
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, ctx.currentTime);
            osc.frequency.setValueAtTime(880, ctx.currentTime + 0.12);
            gain.gain.setValueAtTime(0.2, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.5);
            osc.start();
            osc.stop(ctx.currentTime + 0.5);
        } catch (e) {}
    },
    pollOrders() {
        fetch('{{ route('seller.orders.pending_count') }}')
            .then(res => res.json())
            .then(data => {
                if (data.has_fresh && data.pending_count > this.lastCount) {
                    this.playAlertChime();
                    $dispatch('toast', { message: '⚡ New incoming order received! Please accept & pack.', type: 'warning' });
                }
                this.lastCount = data.pending_count;
            })
            .catch(() => {});
    }
}" x-init="
    setInterval(() => pollOrders(), 20000);
    @if(session('open_label_url'))
        window.open(@js(session('open_label_url')), '_blank');
    @endif
">

    <!-- Top Flipkart-Style Header Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-lg font-bold text-slate-900 dark:text-white tracking-tight">Forward Orders</h1>

            @if($stores->count() > 1)
                <form method="GET" action="{{ route('seller.orders.index') }}" class="inline-flex items-center">
                    <input type="hidden" name="stage" value="{{ $stage }}">
                    <input type="hidden" name="sub_tab" value="{{ $subTab }}">
                    <input type="hidden" name="view" value="{{ $viewMode }}">
                    <div class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs">
                        <span class="text-slate-500 font-medium">Location</span>
                        <select name="store_id" onchange="this.form.submit()" class="bg-transparent font-semibold text-slate-800 dark:text-white focus:outline-none cursor-pointer pr-1 text-xs">
                            <option value="">All Locations</option>
                            @foreach($stores as $st)
                                <option value="{{ $st->id }}" {{ (string) $storeId === (string) $st->id ? 'selected' : '' }}>
                                    {{ strtoupper($st->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            @endif
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center h-7 px-2.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse mr-1.5"></span>
                <span x-text="lastCount + ' Need Action'">{{ $counts['action_needed'] }} Need Action</span>
            </span>

            <button
                @click="soundEnabled = !soundEnabled"
                type="button"
                class="h-7 px-2.5 rounded-md text-[11px] font-semibold border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-50 transition cursor-pointer"
            >
                <span x-text="soundEnabled ? '🔔 Sound On' : '🔕 Muted'">🔔 Sound On</span>
            </button>

            <a
                href="{{ route('seller.returns.index') }}"
                class="h-7 px-3 rounded-md text-[11px] font-semibold border border-blue-200 bg-[#F0F5FF] text-[#2874F0] hover:bg-blue-100 transition inline-flex items-center"
            >
                Returns &rarr;
            </a>
        </div>
    </div>

    <!-- Slim Flipkart-Style Flow Banner -->
    @if(session('open_label_url'))
        <div class="rounded-lg bg-emerald-50 border border-emerald-300 px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-emerald-900 font-semibold">
                <span>🖨️ Shipping Label generated and order moved to <strong>Pending RTD</strong>.</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ session('open_label_url') }}" target="_blank" class="px-3.5 py-1.5 rounded-md bg-[#2874F0] hover:bg-[#1e60d5] text-white font-bold text-xs transition">
                    Download / Print Label &rarr;
                </a>
            </div>
        </div>
        @if(str_contains((string) session('open_label_url'), 'shipping-label'))
            <iframe src="{{ session('open_label_url') }}" class="hidden" title="Shipping Label Download"></iframe>
        @endif
    @endif

    <div x-show="showFlowBanner" x-transition class="rounded-lg bg-[#EFF5FF] dark:bg-blue-950/40 border border-blue-200/70 dark:border-blue-800/60 px-3.5 py-2 flex items-center justify-between gap-3 text-xs">
        <div class="flex items-center gap-2 text-slate-700 dark:text-blue-100">
            <span class="inline-flex items-center justify-center w-4 h-4 rounded-full bg-[#2874F0] text-white text-[10px] font-bold shrink-0">i</span>
            <span class="px-1.5 py-0.5 rounded bg-[#E11D48] text-white text-[10px] font-bold leading-none shrink-0">New</span>
            <span>
                <strong>Order Processing Flow:</strong> Upcoming Orders &rarr; To Accept &rarr; To Pack (Pending Label &amp; Pending RTD) &rarr; To Dispatch.
                Once handed over, <strong>rider pickup &amp; delivery updates</strong> sync automatically.
            </span>
        </div>
        <button type="button" @click="showFlowBanner = false" class="text-slate-400 hover:text-slate-600 text-sm font-bold leading-none cursor-pointer">&times;</button>
    </div>

    <!-- 7 Flipkart Stage Cards in ONE Single Horizontal Row -->
    <div class="flex items-stretch gap-2.5 overflow-x-auto pb-1">
        @php
            $stages = [
                'to_accept' => ['label' => 'To Accept', 'count' => $stageCounts['to_accept']],
                'to_pack' => ['label' => 'To Pack', 'count' => $stageCounts['to_pack']],
                'to_dispatch' => ['label' => 'To Dispatch', 'count' => $stageCounts['to_dispatch']],
                'in_transit' => ['label' => 'In Transit', 'count' => $stageCounts['in_transit']],
                'pending_service' => ['label' => 'Pending Service', 'count' => $stageCounts['pending_service']],
                'completed' => ['label' => 'Completed Orders', 'count' => $stageCounts['completed']],
                'upcoming' => ['label' => 'Upcoming Orders', 'count' => $stageCounts['upcoming']],
            ];
        @endphp

        @foreach($stages as $key => $info)
            @php
                $isActive = $stage === $key;
                $url = route('seller.orders.index', array_merge(request()->query(), ['stage' => $key, 'page' => 1]));
            @endphp
            <a
                href="{{ $url }}"
                class="flex-1 min-w-[122px] rounded-lg px-3.5 py-2.5 border transition flex flex-col justify-between min-h-[64px] {{ $isActive
                    ? 'bg-[#F3F7FF] dark:bg-blue-950/60 border-[#2874F0] shadow-2xs'
                    : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700' }}"
            >
                <div class="text-[17px] font-bold leading-tight {{ $isActive ? 'text-[#2874F0] dark:text-blue-400' : 'text-slate-900 dark:text-white' }}">
                    {{ $info['count'] }}
                </div>
                <div class="text-[11px] font-medium {{ $isActive ? 'text-[#2874F0] dark:text-blue-300 font-semibold' : 'text-slate-600 dark:text-slate-400' }} mt-1 whitespace-nowrap">
                    {{ $info['label'] }}
                </div>
            </a>
        @endforeach
    </div>

    <!-- To Pack Sub-tabs (Pending Label / Pending RTD) -->
    @if($stage === 'to_pack')
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('seller.orders.index', array_merge(request()->query(), ['stage' => 'to_pack', 'sub_tab' => 'pending_label', 'page' => 1])) }}"
                class="h-7 px-3 rounded-md text-xs font-semibold border transition inline-flex items-center gap-1.5 {{ $subTab === 'pending_label'
                    ? 'bg-[#EFF5FF] border-[#2874F0] text-[#2874F0]'
                    : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50' }}"
            >
                <span>Pending Label</span>
                <span class="text-[11px] font-bold">{{ $stageCounts['pending_label'] }}</span>
            </a>

            <a
                href="{{ route('seller.orders.index', array_merge(request()->query(), ['stage' => 'to_pack', 'sub_tab' => 'pending_rtd', 'page' => 1])) }}"
                class="h-7 px-3 rounded-md text-xs font-semibold border transition inline-flex items-center gap-1.5 {{ $subTab === 'pending_rtd'
                    ? 'bg-[#EFF5FF] border-[#2874F0] text-[#2874F0]'
                    : 'bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50' }}"
            >
                <span>Pending RTD</span>
                <span class="text-[11px] font-bold">{{ $stageCounts['pending_rtd'] }}</span>
            </a>
        </div>
    @endif

    <!-- SLA Pill + Smart Groups / Order ID View Switcher -->
    @if($showSmartToggle)
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex items-center gap-1.5 h-7 px-3 rounded-full bg-[#E8F0FE] dark:bg-blue-950/60 text-[#2874F0] dark:text-blue-300 text-[11px] font-semibold border border-blue-200">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>Dispatch by 12 PM, Tomorrow ({{ $orders->total() }})</span>
            </div>

            <div class="inline-flex rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-0.5 text-[11px] font-semibold">
                <a
                    href="{{ route('seller.orders.index', array_merge(request()->query(), ['view' => 'smart_groups'])) }}"
                    class="px-2.5 py-1 rounded transition inline-flex items-center gap-1 {{ $viewMode === 'smart_groups' ? 'bg-[#EFF5FF] text-[#2874F0] font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50' }}"
                >
                    <span>⭐ Smart Groups</span>
                </a>
                <a
                    href="{{ route('seller.orders.index', array_merge(request()->query(), ['view' => 'order_id'])) }}"
                    class="px-2.5 py-1 rounded transition inline-flex items-center gap-1 {{ $viewMode === 'order_id' ? 'bg-[#EFF5FF] text-[#2874F0] font-bold' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50' }}"
                >
                    <span>📦 Order ID</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Filter Toolbar & Orders Table Card -->
    <div class="bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 shadow-2xs">
        <div class="px-3.5 py-2.5 border-b border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2.5">
            <form method="GET" action="{{ route('seller.orders.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
                <input type="hidden" name="stage" value="{{ $stage }}">
                <input type="hidden" name="sub_tab" value="{{ $subTab }}">
                <input type="hidden" name="view" value="{{ $viewMode }}">
                @if($storeId)
                    <input type="hidden" name="store_id" value="{{ $storeId }}">
                @endif

                <select name="date_range" class="h-8 text-xs font-medium pl-2.5 pr-7 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                    <option value="all" {{ $dateRange === 'all' ? 'selected' : '' }}>Order Date Range</option>
                    <option value="today" {{ $dateRange === 'today' ? 'selected' : '' }}>Today</option>
                    <option value="7days" {{ $dateRange === '7days' ? 'selected' : '' }}>Last 7 Days</option>
                    <option value="30days" {{ $dateRange === '30days' ? 'selected' : '' }}>Last 30 Days</option>
                </select>

                <select name="logistics" class="h-8 text-xs font-medium pl-2.5 pr-7 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                    <option value="all" {{ $logistics === 'all' ? 'selected' : '' }}>Logistics Partner</option>
                    <option value="shiprocket" {{ $logistics === 'shiprocket' ? 'selected' : '' }}>Shiprocket</option>
                    <option value="allzone_cargo" {{ $logistics === 'allzone_cargo' ? 'selected' : '' }}>ALLZONE Cargo</option>
                </select>

                <div class="relative min-w-[180px] flex-1 max-w-[240px]">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search Order ID, SKU, AWB..."
                        class="w-full h-8 text-xs pl-7 pr-2.5 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:outline-none focus:border-[#2874F0]"
                    >
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <button type="submit" class="h-8 px-3 rounded-md bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold transition cursor-pointer">
                    Apply
                </button>

                @if($search || $dateRange !== 'all' || $logistics !== 'all')
                    <a href="{{ route('seller.orders.index', ['stage' => $stage, 'sub_tab' => $subTab, 'view' => $viewMode]) }}" class="text-xs font-medium text-slate-400 hover:text-slate-600">
                        Reset
                    </a>
                @endif

                <span class="text-xs text-slate-500 ml-1">
                    # Total {{ $orders->total() }} orders
                    <template x-if="selectedIds.length > 0">
                        <span class="text-[#2874F0] font-semibold" x-text="'(' + selectedIds.length + ' selected)'"></span>
                    </template>
                </span>
            </form>

            <!-- Right Bulk & Other Actions -->
            <div class="flex items-center gap-2">
                <div class="relative" @click.away="otherActionsOpen = false">
                    <button
                        type="button"
                        @click="otherActionsOpen = !otherActionsOpen"
                        class="h-8 px-3 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-[#2874F0] hover:bg-blue-50 transition inline-flex items-center gap-1 cursor-pointer"
                    >
                        <span>Other Actions</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div
                        x-show="otherActionsOpen"
                        x-transition
                        style="display: none;"
                        class="absolute right-0 mt-1 w-48 rounded-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-lg z-30 py-1 text-xs"
                    >
                        <a href="{{ route('seller.orders.export', ['stage' => $stage, 'sub_tab' => $subTab]) }}" class="block px-3 py-1.5 font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800">
                            Download Order List (.csv)
                        </a>
                        @if($showCheckboxes)
                            <button type="button" @click="submitBulk('cancel')" :disabled="selectedIds.length === 0" class="w-full text-left px-3 py-1.5 font-medium text-rose-600 hover:bg-rose-50 disabled:opacity-40 cursor-pointer">
                                Cancel Selected Orders
                            </button>
                        @endif
                    </div>
                </div>

                @if($bulkButtonLabel)
                    <button
                        type="button"
                        @click="submitBulk('{{ $bulkActionName }}')"
                        :disabled="selectedIds.length === 0"
                        class="h-8 px-3.5 rounded-md text-xs font-semibold transition cursor-pointer disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed bg-[#2874F0] hover:bg-[#1e60d5] text-white"
                    >
                        <span x-text="selectedIds.length > 0 ? '{{ $bulkButtonLabel }} ' + selectedIds.length + ' Orders' : '{{ $bulkButtonLabel }}'">{{ $bulkButtonLabel }}</span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Hidden Bulk Form -->
        <form x-ref="bulkForm" method="POST" action="{{ route('seller.orders.bulk_action') }}" class="hidden">
            @csrf
            <input type="hidden" name="action" x-ref="bulkActionInput" value="">
            <template x-for="id in selectedIds" :key="id">
                <input type="hidden" name="order_ids[]" :value="id">
            </template>
        </form>

        <!-- Table Content -->
        @if($orders->isEmpty())
            <div class="py-12 px-6 text-center space-y-2">
                <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-xl">📦</div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">No orders in {{ $stages[$stage]['label'] ?? 'this tab' }}</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto">Orders will appear here automatically as they progress through your fulfilment pipeline.</p>
            </div>
        @elseif($showSmartToggle && $viewMode === 'smart_groups')
            <!-- SMART GROUPS VIEW -->
            @php
                $allPageIds = $orders->pluck('id')->all();
            @endphp
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#FAFAFA] dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800 text-[11px] font-semibold text-slate-500">
                        <tr>
                            <th class="px-3.5 py-2.5 w-9">
                                <input
                                    type="checkbox"
                                    :checked="isGroupSelected({{ json_encode($allPageIds) }})"
                                    @change="toggleAll({{ json_encode($allPageIds) }}, $event.target.checked)"
                                    class="rounded border-slate-300 text-[#2874F0] focus:ring-[#2874F0]"
                                >
                            </th>
                            <th class="px-3.5 py-2.5">Smart Group</th>
                            <th class="px-3.5 py-2.5">Items to Pack in Each Order</th>
                            <th class="px-3.5 py-2.5">Sold At</th>
                            <th class="px-3.5 py-2.5">Order Details</th>
                            <th class="px-3.5 py-2.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($smartGroups as $group)
                            @php
                                $gIds = $group['order_ids'];
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition">
                                <td class="px-3.5 py-3 align-middle">
                                    <input
                                        type="checkbox"
                                        :checked="isGroupSelected({{ json_encode($gIds) }})"
                                        @change="toggleGroup({{ json_encode($gIds) }})"
                                        class="rounded border-slate-300 text-[#2874F0] focus:ring-[#2874F0]"
                                    >
                                </td>
                                <td class="px-3.5 py-3 align-middle font-semibold text-slate-800 dark:text-slate-200 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 border-b border-dashed border-slate-400 pb-0.5">
                                        📦 {{ $group['order_count'] }} {{ Str::plural('Order', $group['order_count']) }}
                                    </span>
                                </td>
                                <td class="px-3.5 py-3 align-middle">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-[11px] flex items-center justify-center shrink-0">
                                            {{ $group['total_qty'] }}
                                        </span>
                                        @if($group['image_url'])
                                            <img src="{{ $group['image_url'] }}" alt="" class="w-9 h-9 rounded object-cover border border-slate-200 shrink-0">
                                        @else
                                            <div class="w-9 h-9 rounded bg-slate-100 flex items-center justify-center text-slate-400 shrink-0">📷</div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-semibold text-slate-900 dark:text-white truncate max-w-xs">{{ $group['title'] }}</div>
                                            <div class="text-[11px] text-slate-500">SKU ID: <span class="font-mono">{{ $group['sku'] }}</span></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3.5 py-3 align-middle font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                    @if($group['min_price'] == $group['max_price'])
                                        ₹{{ number_format((float) $group['min_price'], 0) }}
                                    @else
                                        ₹{{ number_format((float) $group['min_price'], 0) }} – ₹{{ number_format((float) $group['max_price'], 0) }}
                                    @endif
                                </td>
                                <td class="px-3.5 py-3 align-middle text-[11px] text-slate-500">
                                    <div>Use ALLZONE packaging</div>
                                    <div class="text-slate-400">{{ $group['order_count'] }} package(s)</div>
                                </td>
                                <td class="px-3.5 py-3 align-middle text-right whitespace-nowrap space-x-1.5">
                                    @if($stage === 'to_pack' && $subTab === 'pending_rtd')
                                        <a href="{{ route('seller.orders.bulk_labels', ['ids' => implode(',', $gIds)]) }}" target="_blank" class="h-7 px-2.5 rounded border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold text-xs inline-flex items-center">
                                            Print Label
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('seller.orders.bulk_action') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="action" value="{{ $bulkActionName }}">
                                        @foreach($gIds as $gid)
                                            <input type="hidden" name="order_ids[]" value="{{ $gid }}">
                                        @endforeach
                                        <button type="submit" class="h-7 px-3 rounded border border-[#2874F0] text-[#2874F0] hover:bg-[#2874F0] hover:text-white font-semibold text-xs transition cursor-pointer">
                                            {{ $bulkButtonLabel }} {{ $group['order_count'] > 1 ? "({$group['order_count']})" : '' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- ORDER ID TABLE VIEW -->
            @php
                $allPageIds = $orders->pluck('id')->all();
            @endphp
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] border-collapse text-left text-xs">
                    <thead class="bg-[#F8FAFC] dark:bg-slate-800/60 border-y border-slate-200 dark:border-slate-800 text-[11px] font-semibold text-slate-500 uppercase tracking-wide">
                        <tr>
                            @if($showCheckboxes)
                                <th class="px-4 py-3 w-10">
                                    <input
                                        type="checkbox"
                                        :checked="isGroupSelected({{ json_encode($allPageIds) }})"
                                        @change="toggleAll({{ json_encode($allPageIds) }}, $event.target.checked)"
                                        class="rounded border-slate-300 text-[#2874F0] focus:ring-[#2874F0]"
                                    >
                                </th>
                            @endif
                            <th class="px-4 py-3 w-[180px]">Order ID</th>
                            <th class="px-4 py-3 min-w-[280px]">Items</th>
                            <th class="px-4 py-3 w-[110px]">Sold At</th>
                            @if($stage === 'upcoming')
                                <th class="px-4 py-3 w-[170px]">Dispatch After Date</th>
                            @elseif($stage === 'completed')
                                <th class="px-4 py-3 w-[160px]">Completed On</th>
                                <th class="px-4 py-3 w-[140px]">Status</th>
                            @elseif(in_array($stage, ['to_dispatch', 'in_transit', 'pending_service'], true))
                                <th class="px-4 py-3 w-[180px]">Tracking &amp; Logistics</th>
                                <th class="px-4 py-3 w-[160px]">Status</th>
                            @else
                                <th class="px-4 py-3 w-[190px]">Order Details</th>
                            @endif
                            <th class="px-4 py-3 w-[190px] text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @foreach($orders as $fo)
                            @php
                                $firstItem = $fo->items->first();
                                $totalQty = $fo->items->sum('qty');
                                $thumb = $firstItem?->variant?->product?->primary_image_url
                                    ?? $firstItem?->product?->primary_image_url
                                    ?? ($firstItem?->variant?->media?->first()?->path ? image_url($firstItem->variant->media->first()->path) : null);
                                $foStatus = strtolower((string) $fo->status);
                                $hasReturn = $fo->items->flatMap->returns->isNotEmpty();
                                $pm = $fo->order?->payment_method;
                                $isCod = strtolower($pm instanceof \BackedEnum ? (string) $pm->value : (string) ($pm ?? '')) === 'cod';
                            @endphp
                            <tr class="hover:bg-[#F8FBFF] dark:hover:bg-slate-800/40 transition">
                                @if($showCheckboxes)
                                    <td class="px-4 py-3.5 align-middle">
                                        <input
                                            type="checkbox"
                                            value="{{ $fo->id }}"
                                            :checked="selectedIds.includes({{ $fo->id }})"
                                            @change="toggleAll([{{ $fo->id }}], $event.target.checked)"
                                            class="rounded border-slate-300 text-[#2874F0] focus:ring-[#2874F0]"
                                        >
                                    </td>
                                @endif

                                <!-- Order ID -->
                                <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                    <a href="{{ route('seller.orders.show', $fo) }}" class="font-semibold text-slate-800 dark:text-white hover:text-[#2874F0] hover:underline font-mono text-[12px]">
                                        {{ $fo->fulfilment_order_number }}
                                    </a>
                                    <div class="text-[11px] text-slate-400 font-mono mt-0.5">
                                        #{{ $fo->order?->order_number }}
                                    </div>
                                    <div class="text-[10px] text-slate-400">{{ $fo->created_at->format('d M, h:i A') }}</div>
                                </td>

                                <!-- Items -->
                                <td class="px-4 py-3.5 align-middle">
                                    <div class="flex items-center gap-3">
                                        <span class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-[11px] flex items-center justify-center shrink-0">
                                            {{ $totalQty }}
                                        </span>
                                        @if($thumb)
                                            <img src="{{ $thumb }}" alt="" class="w-11 h-11 rounded-md object-contain bg-white border border-slate-200 p-0.5 shrink-0">
                                        @else
                                            <div class="w-11 h-11 rounded-md bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-400 shrink-0">📦</div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('seller.orders.show', $fo) }}" class="font-semibold text-slate-900 dark:text-white hover:text-[#2874F0] truncate block max-w-[270px]">
                                                {{ $firstItem?->title ?? 'Order Package' }}
                                                @if($fo->items->count() > 1)
                                                    <span class="text-slate-400 font-normal">(+{{ $fo->items->count() - 1 }} more)</span>
                                                @endif
                                            </a>
                                            <div class="text-[11px] text-slate-500 mt-0.5">
                                                SKU ID: <span class="font-mono text-slate-700 dark:text-slate-300">{{ $firstItem?->sku ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Sold At -->
                                <td class="px-4 py-3.5 align-middle font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span>₹{{ number_format((float) $fo->total_amount, 0) }}</span>
                                        <span class="w-2 h-2 rounded-full {{ $isCod ? 'bg-amber-500' : 'bg-emerald-500' }}" title="{{ $isCod ? 'Cash on Delivery' : 'Prepaid' }}"></span>
                                    </span>
                                </td>

                                <!-- Dynamic Stage Columns -->
                                @if($stage === 'upcoming')
                                    <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                                        <div class="font-medium text-slate-800 dark:text-slate-200">
                                            {{ ($fo->dispatch_after ?? $fo->estimated_delivery_at ?? $fo->created_at->addHours(4))->format('d F, h:i A') }}
                                        </div>
                                        <span class="text-[11px] font-semibold text-[#2874F0]">Upcoming</span>
                                    </td>
                                @elseif($stage === 'completed')
                                    <td class="px-3.5 py-3 align-middle whitespace-nowrap text-slate-700 dark:text-slate-300">
                                        {{ ($fo->delivered_at ?? $fo->cancelled_at ?? $fo->updated_at)->format('d F, h:i A') }}
                                    </td>
                                    <td class="px-3.5 py-3 align-middle whitespace-nowrap">
                                        @if($hasReturn)
                                            <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-medium">Return Requested</span>
                                        @elseif($foStatus === 'delivered')
                                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-medium">Delivered</span>
                                        @elseif($foStatus === 'cancelled')
                                            <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-medium">Cancelled</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-medium">{{ $fo->status_label }}</span>
                                        @endif
                                    </td>
                                @elseif(in_array($stage, ['to_dispatch', 'in_transit', 'pending_service'], true))
                                    <td class="px-4 py-3.5 align-middle">
                                        @if($fo->shipment)
                                            @php
                                                $latestTrack = $fo->shipment->tracking->sortByDesc('event_time')->first();
                                            @endphp
                                            <div class="font-mono font-bold text-slate-900 dark:text-white text-[12px]">
                                                <a href="{{ route('seller.shipments.show', $fo->shipment) }}" class="text-[#2874F0] hover:underline">
                                                    {{ $fo->shipment->awb ?? $fo->shipment->shipment_number }}
                                                </a>
                                            </div>
                                            <div class="text-[11px] text-slate-500 mt-0.5">
                                                {{ $fo->shipment->courier ?: ucfirst(str_replace('_', ' ', (string) $fo->shipment->provider)) }}
                                            </div>
                                            @if($latestTrack)
                                                <div class="text-[10px] text-slate-500 mt-0.5 truncate max-w-[185px]" title="{{ $latestTrack->location }}">
                                                    📍 {{ $latestTrack->location ?? 'In Transit' }} &bull; {{ \Carbon\Carbon::parse($latestTrack->event_time)->format('d M, h:i A') }}
                                                </div>
                                            @endif
                                            @if($stage === 'pending_service' && $fo->shipment->ndrCases->isNotEmpty())
                                                <div class="text-[11px] text-rose-600 font-medium mt-0.5 truncate max-w-[175px]" title="{{ $fo->shipment->ndrCases->first()->reason }}">
                                                    {{ $fo->shipment->ndrCases->first()->reason }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-[11px] text-amber-600 font-medium">Generating AWB / Rider Assign</span>
                                        @endif
                                    </td>
                                    <td class="px-3.5 py-3 align-middle whitespace-nowrap">
                                        @if($stage === 'to_dispatch')
                                            <span class="px-2.5 py-1 rounded bg-purple-50 text-purple-700 border border-purple-200 text-[11px] font-semibold">
                                                Awaiting Rider Pickup
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded bg-blue-50 text-[#2874F0] border border-blue-200 text-[11px] font-semibold">
                                                {{ $fo->status_label }}
                                            </span>
                                        @endif
                                    </td>
                                @else
                                    <td class="px-3.5 py-3 align-middle text-[11px] text-slate-500">
                                        <div class="font-medium text-slate-700 dark:text-slate-300">{{ $fo->order?->address_snapshot['city'] ?? 'Customer' }} ({{ $fo->order?->address_snapshot['pincode'] ?? '' }})</div>
                                        <div>Use ALLZONE packaging</div>
                                    </td>
                                @endif

                                <!-- Row Actions -->
                                <td class="px-4 py-3.5 align-middle text-right whitespace-nowrap">
                                    @if($stage === 'upcoming')
                                        <div class="inline-flex items-center gap-1.5">
                                            <form method="POST" action="{{ route('seller.orders.release_upcoming', $fo) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="h-7 px-3 rounded border border-[#2874F0] text-[#2874F0] hover:bg-[#2874F0] hover:text-white font-semibold text-xs transition cursor-pointer">
                                                    Move to Accept
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('seller.orders.cancel', $fo) }}" class="inline" onsubmit="return confirm('Cancel this upcoming order?')">
                                                @csrf
                                                <button type="submit" class="h-7 px-3 rounded border border-slate-200 text-slate-700 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 font-semibold text-xs transition cursor-pointer">
                                                    Cancel Order
                                                </button>
                                            </form>
                                        </div>
                                    @elseif($stage === 'to_accept')
                                        <div class="inline-flex items-center gap-1.5" x-data="{ rowMenu: false }">
                                            <form method="POST" action="{{ route('seller.orders.accept', $fo) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="h-7 px-3 rounded border border-[#2874F0] text-[#2874F0] hover:bg-[#2874F0] hover:text-white font-semibold text-xs transition cursor-pointer">
                                                    Accept Order
                                                </button>
                                            </form>
                                            <div class="relative" @click.away="rowMenu = false">
                                                <button type="button" @click="rowMenu = !rowMenu" class="h-7 w-7 rounded border border-slate-200 text-slate-500 hover:bg-slate-50 inline-flex items-center justify-center cursor-pointer">&#8942;</button>
                                                <div x-show="rowMenu" x-transition style="display: none;" class="absolute right-0 mt-1 w-36 rounded-md bg-white border border-slate-200 shadow-lg z-20 py-1 text-left">
                                                    <a href="{{ route('seller.orders.show', $fo) }}" class="block px-3 py-1.5 text-xs text-slate-700 hover:bg-slate-50">View Details</a>
                                                    <form method="POST" action="{{ route('seller.orders.cancel', $fo) }}" onsubmit="return confirm('Cancel this order?')">
                                                        @csrf
                                                        <button type="submit" class="w-full text-left px-3 py-1.5 text-xs text-rose-600 hover:bg-rose-50 cursor-pointer">Cancel Order</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($stage === 'to_pack' && $subTab === 'pending_label')
                                        <form method="POST" action="{{ route('seller.orders.pack_label', $fo) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="h-7 px-3 rounded border border-[#2874F0] text-[#2874F0] hover:bg-[#2874F0] hover:text-white font-semibold text-xs transition cursor-pointer">
                                                Print Labels
                                            </button>
                                        </form>
                                    @elseif($stage === 'to_pack' && $subTab === 'pending_rtd')
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('seller.orders.shipping_label', $fo) }}" target="_blank" class="h-7 px-2.5 rounded border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold text-xs inline-flex items-center">
                                                Print Label
                                            </a>
                                            <form method="POST" action="{{ route('seller.orders.mark_rtd', $fo) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="h-7 px-3 rounded border border-[#2874F0] text-[#2874F0] hover:bg-[#2874F0] hover:text-white font-semibold text-xs transition cursor-pointer">
                                                    Mark RTD
                                                </button>
                                            </form>
                                        </div>
                                    @elseif($stage === 'to_dispatch')
                                        <a href="{{ route('seller.orders.shipping_label', $fo) }}" target="_blank" class="h-7 px-2.5 rounded border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold text-xs inline-flex items-center">
                                            Label
                                        </a>
                                        <a href="{{ route('seller.orders.invoice', $fo) }}" target="_blank" class="h-7 px-2.5 rounded border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold text-xs inline-flex items-center">
                                            Invoice
                                        </a>
                                        <a href="{{ route('seller.orders.show', $fo) }}" class="h-7 px-2.5 rounded bg-slate-900 text-white font-semibold text-xs inline-flex items-center">
                                            Details
                                        </a>
                                    @else
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($fo->shipment)
                                                <a href="{{ route('seller.shipments.show', $fo->shipment) }}" class="h-7 px-3 rounded border border-[#2874F0] text-[#2874F0] hover:bg-[#2874F0] hover:text-white font-semibold text-xs inline-flex items-center transition">
                                                    Track
                                                </a>
                                            @endif
                                            <a href="{{ route('seller.orders.show', $fo) }}" class="h-7 px-3 rounded border border-slate-200 text-slate-700 hover:bg-slate-50 font-semibold text-xs inline-flex items-center">
                                                View Details
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Flipkart-style Pagination & Items/Page Footer -->
        <div class="px-3.5 py-2.5 border-t border-slate-100 dark:border-slate-800 bg-[#FAFAFA] dark:bg-slate-800/30 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div>
                @if($orders->hasPages())
                    {{ $orders->links() }}
                @else
                    <span class="text-slate-500">Showing {{ $orders->count() }} of {{ $orders->total() }} orders</span>
                @endif
            </div>

            <form method="GET" action="{{ route('seller.orders.index') }}" class="inline-flex items-center gap-2">
                @foreach(request()->except(['per_page', 'page']) as $k => $v)
                    @if(is_scalar($v))
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endif
                @endforeach
                <span class="text-slate-500">Items / page</span>
                <select name="per_page" onchange="this.form.submit()" class="h-7 pl-2.5 pr-7 rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-slate-700 dark:text-slate-200">
                    <option value="10" {{ $perPage === 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ $perPage === 20 ? 'selected' : '' }}>20</option>
                    <option value="50" {{ $perPage === 50 ? 'selected' : '' }}>50</option>
                </select>
            </form>
        </div>
    </div>
</div>
@endsection
