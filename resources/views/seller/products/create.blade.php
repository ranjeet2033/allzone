@extends('layouts.dashboard', ['portal' => 'seller', 'title' => 'Add New Product'])

@section('content')
@php
    $oldVariants = old('variants', []);
    $oldSpecs = old('specifications', [
        ['group' => 'General', 'key' => 'Brand Origin', 'value' => 'India']
    ]);
@endphp

<div class="space-y-6" x-data="sellerProductWizard({
    isEdit: false,
    initialStep: 1,
    productType: @js(old('product_type', 'simple')),
    title: @js(old('title', '')),
    shortDesc: @js(old('short_desc', '')),
    description: @js(old('description', '')),
    categoryId: @js(old('category_id', $categories[0]['id'] ?? '')),
    brandId: @js(old('brand_id', '')),
    metaTitle: @js(old('meta_title', '')),
    metaDesc: @js(old('meta_description', '')),
    initialSku: @js(old('simple_sku', '')),
    initialMrp: {{ old('simple_mrp') !== null ? (float) old('simple_mrp') : 999 }},
    initialPrice: {{ old('simple_selling_price') !== null ? (float) old('simple_selling_price') : 499 }},
    initialCost: {{ old('simple_cost_price') !== null ? (float) old('simple_cost_price') : 250 }},
    initialStock: {{ old('simple_stock') !== null ? (int) old('simple_stock') : 100 }},
    initialVariants: @js($oldVariants),
    initialSpecs: @js($oldSpecs),
    checkSkuUrl: '{{ route("seller.products.check_sku") }}'
})">

    <!-- ALLZONE Royal Blue Hero Banner (Matching Reference Design 1, 2, 3, 4, 5) -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0044A8] via-[#0056D2] to-[#1D74F5] p-5 sm:p-6 text-white shadow-md shadow-blue-700/15">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shrink-0 shadow-inner">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white">Add a New Product</h1>
                    <p class="text-xs sm:text-sm text-blue-100 font-medium mt-0.5">List your products in just a few simple steps and reach millions of customers.</p>
                </div>
            </div>

            <div class="flex flex-wrap md:flex-col gap-2 md:gap-1.5 text-xs font-semibold text-white/95">
                <div class="flex items-center space-x-2 bg-white/10 backdrop-blur-xs px-3 py-1 rounded-full border border-white/15">
                    <span class="w-4 h-4 rounded-full bg-emerald-400 text-slate-900 flex items-center justify-center text-[10px] font-black">✓</span>
                    <span>Reach More Customers</span>
                </div>
                <div class="flex items-center space-x-2 bg-white/10 backdrop-blur-xs px-3 py-1 rounded-full border border-white/15">
                    <span class="w-4 h-4 rounded-full bg-emerald-400 text-slate-900 flex items-center justify-center text-[10px] font-black">✓</span>
                    <span>Manage Your Inventory</span>
                </div>
                <div class="flex items-center space-x-2 bg-white/10 backdrop-blur-xs px-3 py-1 rounded-full border border-white/15">
                    <span class="w-4 h-4 rounded-full bg-emerald-400 text-slate-900 flex items-center justify-center text-[10px] font-black">✓</span>
                    <span>Grow Your Sales</span>
                </div>
            </div>
        </div>

        <!-- Decorative background glow and lines -->
        <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-blue-400/20 blur-2xl pointer-events-none"></div>
    </div>

    <!-- 6-Step Horizontal Progress Stepper (Pixel-Perfect Reference Match) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 px-4 py-4 shadow-2xs overflow-x-auto">
        <div class="flex items-center justify-between min-w-[760px] gap-2 text-xs">
            @foreach([
                ['num' => 1, 'label' => 'Select Category'],
                ['num' => 2, 'label' => 'Image Addition'],
                ['num' => 3, 'label' => 'Price, Stock & Shipping Info'],
                ['num' => 4, 'label' => 'Product Description'],
                ['num' => 5, 'label' => 'Additional Description'],
                ['num' => 6, 'label' => 'Variant Addition'],
            ] as $step)
                <button 
                    type="button" 
                    @click="goToStep({{ $step['num'] }})"
                    class="flex flex-col items-center group shrink-0 transition text-center focus:outline-hidden"
                >
                    <div class="flex items-center space-x-2 mb-1.5">
                        <span 
                            class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all shadow-2xs"
                            :class="currentStep === {{ $step['num'] }} 
                                ? 'bg-[#0056D2] text-white ring-4 ring-blue-100' 
                                : (currentStep > {{ $step['num'] }} ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500 border border-slate-200 group-hover:bg-blue-50 group-hover:text-[#0056D2]')"
                        >
                            <span x-show="currentStep <= {{ $step['num'] }}">{{ $step['num'] }}</span>
                            <span x-show="currentStep > {{ $step['num'] }}" x-cloak>✓</span>
                        </span>
                    </div>
                    <span 
                        class="text-[11px] font-bold transition"
                        :class="currentStep === {{ $step['num'] }} 
                            ? 'text-[#0056D2]' 
                            : (currentStep > {{ $step['num'] }} ? 'text-slate-800' : 'text-slate-500 group-hover:text-slate-800')"
                    >
                        {{ $step['label'] }}
                    </span>
                </button>
                @if(!$loop->last)
                    <div 
                        class="flex-1 h-0.5 mx-2 rounded-full transition-colors"
                        :class="currentStep > {{ $step['num'] }} ? 'bg-emerald-500' : 'bg-slate-200'"
                    ></div>
                @endif
            @endforeach
        </div>
    </div>

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-2xs">
            <div class="font-bold mb-1.5 flex items-center space-x-1.5">
                <svg class="w-4 h-4 shrink-0 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span>Please fix the following validation errors:</span>
            </div>
            <ul class="list-disc pl-6 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- MAIN FORM: Encapsulates all steps so full payload is submitted seamlessly -->
    <form 
        id="product-form"
        method="POST" 
        action="{{ route('seller.products.store') }}" 
        enctype="multipart/form-data"
        @submit="handleFormSubmit($event)"
        class="space-y-6 pb-24"
    >
        @csrf
        <input type="hidden" name="submit_action" x-model="submitAction" value="save_draft" />

        <!-- ============================================================== -->
        <!-- STEP 1: SELECT CATEGORY & BASIC PRODUCT DETAILS (Images 1 & 5) -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Left: Category Browser & Icon Grid (Image 5 & 1) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
                        <div class="flex items-center space-x-2 text-[#0056D2] font-bold text-sm mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                            <span>Select Category</span>
                        </div>

                        <!-- Category Search Input -->
                        <div class="relative mb-4">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                            <input 
                                type="text" 
                                x-model="categorySearch" 
                                placeholder="Search Category..." 
                                class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-[#F4F7FB] border border-slate-200 focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
                            />
                        </div>

                        <!-- Category Vertical List with Icons -->
                        <div class="space-y-1.5 max-h-[480px] overflow-y-auto pr-1">
                            @foreach($categories as $cat)
                                @php
                                    $catName = is_array($cat) ? ($cat['name'] ?? $cat['title'] ?? 'Category') : $cat->name;
                                    $catId = is_array($cat) ? $cat['id'] : $cat->id;
                                    $catPath = is_array($cat) ? ($cat['path'] ?? $catName) : ($cat->path ?? $catName);
                                    $catImg = is_array($cat) ? ($cat['image_url'] ?? (!empty($cat['image']) ? asset('storage/' . $cat['image']) : asset('storage/categories/refrigerators-freezers.svg'))) : ($cat->image_url ?? asset('storage/' . ($cat->image ?? 'categories/refrigerators-freezers.svg')));
                                @endphp
                                <button 
                                    type="button" 
                                    @click="selectCategory('{{ $catId }}', '{{ addslashes($catName) }}', '{{ addslashes($catPath) }}', '{{ $catImg }}')"
                                    class="w-full flex items-center justify-between p-2.5 rounded-xl text-left text-xs font-semibold transition cursor-pointer"
                                    :class="selectedCategoryId == '{{ $catId }}' ? 'bg-[#EBF3FF] text-[#0056D2] font-bold border border-blue-200 shadow-2xs' : 'text-slate-700 hover:bg-slate-50 border border-transparent'"
                                >
                                    <div class="flex items-center space-x-2.5 truncate">
                                        <img 
                                            src="{{ $catImg }}" 
                                            alt="{{ $catName }}" 
                                            class="w-8 h-8 rounded-lg object-contain bg-white p-0.5 border border-slate-200/80 shrink-0 shadow-2xs"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                        />
                                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-[#0056D2] hidden items-center justify-center shrink-0 text-sm font-bold shadow-2xs">
                                            📦
                                        </span>
                                        <span class="truncate font-semibold">{!! $catPath !!}</span>
                                    </div>
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right: Product Details & Basic Image Card (Images 1 & 5) -->
                <div class="lg:col-span-8 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs">
                        <!-- Card Header -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-100 gap-2 mb-5">
                            <div class="flex items-center space-x-2.5 text-slate-900 font-extrabold text-sm">
                                <template x-if="selectedCategoryImg">
                                    <img :src="selectedCategoryImg" class="w-8 h-8 rounded-lg object-contain bg-white p-0.5 border border-slate-200 shrink-0 shadow-2xs" alt="Category Icon">
                                </template>
                                <template x-if="!selectedCategoryImg">
                                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-sm font-bold shadow-2xs">📦</span>
                                </template>
                                <div>
                                    <span class="block leading-tight">Product Details</span>
                                    <span class="block text-[10px] text-slate-400 font-medium" x-text="selectedCategoryName ? ('Category: ' + selectedCategoryName) : ''"></span>
                                </div>
                            </div>
                            <div class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-[11px] font-bold">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                <span>Select category to see relevant fields for your product</span>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <!-- Category and Subcategory Dropdowns -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Main Category <span class="text-rose-500">*</span>
                                    </label>
                                    <select 
                                        name="category_id" 
                                        x-model="selectedCategoryId"
                                        required 
                                        @change="markDirty()"
                                        class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 text-slate-900 font-medium focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
                                    >
                                        <option value="">Select Category...</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat['id'] }}" {{ old('category_id') == $cat['id'] ? 'selected' : '' }}>
                                                {!! $cat['path'] !!}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Brand <span class="text-rose-500">*</span>
                                    </label>
                                    <select 
                                        name="brand_id" 
                                        x-model="brandId"
                                        @change="markDirty()"
                                        class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 text-slate-900 font-medium focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
                                    >
                                        <option value="">Select Brand (or Generic)</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }} {{ $brand->is_verified ? '✓ Verified' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Product Name / Title -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-xs font-bold text-slate-700">
                                        Product Name / Title <span class="text-rose-500">*</span>
                                    </label>
                                    <span class="text-[10px] font-mono text-slate-400" x-text="`${title.length}/200`"></span>
                                </div>
                                <input 
                                    type="text" 
                                    name="title" 
                                    x-model="title"
                                    @input="markDirty()"
                                    maxlength="200"
                                    placeholder="Enter Product Title... e.g. Musical Tumbling Monkey Toy with Voice Response"
                                    required
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 text-slate-900 font-medium focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
                                />
                            </div>

                            <!-- Seller SKU ID with Auto Generate -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-xs font-bold text-slate-700">
                                        Seller SKU ID <span class="text-rose-500">*</span>
                                    </label>
                                    <button type="button" @click="suggestSkuAction()" class="text-[11px] text-[#0056D2] font-bold hover:underline cursor-pointer">
                                        Auto Generate
                                    </button>
                                </div>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        name="simple_sku" 
                                        x-model="simpleSku"
                                        @input="markDirty(); checkSkuLive()"
                                        placeholder="Enter SKU ID... e.g. OXM-001" 
                                        required
                                        class="w-full p-2.5 text-xs rounded-xl uppercase font-mono bg-white border border-slate-200 text-slate-900 font-bold focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition"
                                    />
                                </div>
                                <p class="text-[10px] mt-1 font-semibold" :class="skuAvailable ? 'text-emerald-600' : 'text-rose-500'" x-text="skuMessage"></p>
                            </div>

                            <!-- Product Images (Min. 5 images recommended) Box (Image 1) -->
                            <div class="pt-3 border-t border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-1.5 text-xs font-bold text-slate-700">
                                        <svg class="w-4 h-4 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Product Images (Min. 5 images recommended)</span>
                                    </div>
                                    <span class="text-[11px] text-slate-400">Supported: JPG, PNG | Min Size: 1100 × 1100 px</span>
                                </div>

                                <div class="flex flex-wrap items-center gap-3">
                                    <!-- Drag & Drop / Upload Trigger Box -->
                                    <div 
                                        @click="$refs.fileInput.click()"
                                        @dragover.prevent="isDragging = true"
                                        @dragleave.prevent="isDragging = false"
                                        @drop.prevent="isDragging = false; handleDrop($event)"
                                        class="w-56 h-32 rounded-xl border-2 border-dashed flex flex-col items-center justify-center p-3 text-center cursor-pointer transition"
                                        :class="isDragging ? 'border-[#0056D2] bg-blue-50/50' : 'border-slate-300 hover:border-[#0056D2] bg-[#F8FAFC]'"
                                    >
                                        <svg class="w-7 h-7 text-[#0056D2] mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                        <div class="text-[11px] font-bold text-slate-700">Drag &amp; Drop Images Here</div>
                                        <span class="text-[10px] text-slate-400">or</span>
                                        <div class="mt-1 px-3 py-1 rounded-lg bg-[#0056D2] text-white text-[10px] font-bold shadow-2xs hover:bg-[#0044A8] transition">
                                            Choose Images
                                        </div>
                                    </div>

                                    <!-- Uploaded Thumbnails Preview Row -->
                                    <template x-for="(m, mIdx) in mediaFiles" :key="mIdx">
                                        <div class="relative w-28 h-32 rounded-xl border border-slate-200 overflow-hidden bg-white shadow-2xs group flex flex-col items-center justify-center p-1.5">
                                            <img :src="m.url" class="w-full h-24 object-contain" />
                                            <button 
                                                type="button" 
                                                @click="removeMedia(mIdx)"
                                                class="absolute top-1 right-1 w-5 h-5 rounded-full bg-slate-800/80 hover:bg-rose-600 text-white flex items-center justify-center text-[10px] font-bold shadow-xs transition cursor-pointer"
                                            >
                                                &times;
                                            </button>
                                            <div class="text-[9px] text-slate-500 truncate w-full text-center mt-1" x-text="m.name"></div>
                                        </div>
                                    </template>

                                    <!-- Add More Button -->
                                    <button 
                                        type="button"
                                        @click="$refs.fileInput.click()"
                                        class="w-24 h-32 rounded-xl border border-dashed border-slate-300 hover:border-[#0056D2] hover:bg-blue-50/30 flex flex-col items-center justify-center text-slate-500 hover:text-[#0056D2] transition cursor-pointer"
                                    >
                                        <span class="text-xl font-bold">+</span>
                                        <span class="text-[11px] font-bold mt-0.5">Add More</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 2: IMAGE ADDITION (FULL GALLERY VIEW)                     -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 2" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Upload &amp; Manage Product Images</h2>
                        <p class="text-xs text-slate-500 mt-0.5">High-quality packaging and demonstration photos significantly increase conversion rates.</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-[#0056D2] text-xs font-bold">
                        <span x-text="mediaFiles.length"></span> Images Added
                    </span>
                </div>

                <!-- Drag & Drop Big Box -->
                <div 
                    class="p-8 rounded-2xl border-2 border-dashed transition-all text-center cursor-pointer bg-[#F8FAFC]"
                    :class="isDragging ? 'border-[#0056D2] bg-blue-50/50' : 'border-slate-300 hover:border-[#0056D2]'"
                    @dragover.prevent="isDragging = true"
                    @dragleave.prevent="isDragging = false"
                    @drop.prevent="isDragging = false; handleDrop($event)"
                    @click="$refs.fileInput.click()"
                >
                    <div class="w-12 h-12 mx-auto rounded-full bg-blue-100 text-[#0056D2] flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </div>
                    <div class="text-sm font-bold text-slate-800">
                        Drag and drop product photos or <span class="text-[#0056D2] underline">browse your device</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">Recommended: 1100 × 1100 px. Supports JPG, PNG, WebP up to 10MB each.</p>
                </div>

                <!-- Uploaded Images Grid -->
                <template x-if="mediaFiles.length > 0">
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4">
                        <template x-for="(m, mIdx) in mediaFiles" :key="mIdx">
                            <div class="relative group rounded-2xl border border-slate-200 overflow-hidden bg-white aspect-square shadow-2xs p-2 flex flex-col items-center justify-center">
                                <img :src="m.url" class="w-full h-full object-contain cursor-pointer" @click="openPreview(m.url)" />
                                
                                <template x-if="mIdx === 0">
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-[#0056D2] text-white text-[9px] font-black uppercase tracking-wider shadow-xs">
                                        Primary
                                    </span>
                                </template>

                                <button 
                                    type="button" 
                                    @click="removeMedia(mIdx)"
                                    class="absolute top-2 right-2 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs font-black shadow-md transition cursor-pointer"
                                >
                                    &times;
                                </button>
                                
                                <div class="absolute bottom-1 inset-x-1 bg-white/95 rounded-lg px-2 py-1 text-[10px] text-slate-600 truncate font-mono text-center border border-slate-100 shadow-2xs">
                                    <span x-text="m.name"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 3: PRICE, STOCK & SHIPPING INFORMATION (Image 2)          -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 3" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Left: Product Image Preview (Matching Image 2) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Product Image Preview</h3>
                            <span class="px-2 py-0.5 rounded-md bg-[#0056D2] text-white text-[10px] font-black">
                                <span x-text="mediaFiles.length > 0 ? '1/' + mediaFiles.length : '0/0'"></span>
                            </span>
                        </div>

                        <!-- Main Preview Card -->
                        <div class="relative rounded-2xl border border-slate-100 bg-[#F8FAFC] aspect-square flex items-center justify-center p-4 overflow-hidden mb-3">
                            <template x-if="mediaFiles.length > 0">
                                <img :src="mediaFiles[0].url" class="w-full h-full object-contain" />
                            </template>
                            <template x-if="mediaFiles.length === 0">
                                <div class="text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-xs font-semibold">No images added yet</span>
                                </div>
                            </template>
                        </div>

                        <!-- Thumbnails Row -->
                        <div class="flex items-center space-x-2 overflow-x-auto pb-2">
                            <template x-for="(m, mIdx) in mediaFiles.slice(0, 4)" :key="mIdx">
                                <div class="w-12 h-12 rounded-lg border border-slate-200 overflow-hidden bg-white shrink-0 p-0.5">
                                    <img :src="m.url" class="w-full h-full object-contain" />
                                </div>
                            </template>
                            <button 
                                type="button" 
                                @click="currentStep = 2" 
                                class="w-12 h-12 rounded-lg border border-dashed border-slate-300 hover:border-[#0056D2] flex items-center justify-center text-slate-400 hover:text-[#0056D2] shrink-0 text-lg font-bold"
                            >
                                +
                            </button>
                        </div>

                        <button 
                            type="button" 
                            @click="currentStep = 2"
                            class="w-full py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-[#0056D2] flex items-center justify-center space-x-1.5 transition cursor-pointer mt-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Change Images</span>
                        </button>

                        <div class="mt-3 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold flex items-center space-x-2">
                            <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                            <span>Images Uploaded Successfully (<span x-text="mediaFiles.length"></span> Images)</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Price, Stock and Shipping Information Form (Matching Image 2) -->
                <div class="lg:col-span-8 space-y-5">
                    <!-- Price & Stock Card -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs space-y-4">
                        <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm pb-3 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">📊</span>
                            <span>Price, Stock and Shipping Information</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- MRP -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    MRP <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 font-bold text-xs">₹</span>
                                    <input 
                                        type="number" 
                                        step="0.01" 
                                        min="0.01"
                                        name="simple_mrp" 
                                        x-model="simpleMrp"
                                        @input="markDirty()"
                                        placeholder="999" 
                                        required
                                        class="w-full pl-7 pr-3 py-2.5 text-xs rounded-xl font-bold bg-white border border-slate-200 focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20"
                                    />
                                </div>
                            </div>

                            <!-- Selling Price -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Selling Price <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 font-bold text-xs">₹</span>
                                    <input 
                                        type="number" 
                                        step="0.01" 
                                        min="0.01"
                                        name="simple_selling_price" 
                                        x-model="simplePrice"
                                        @input="markDirty()"
                                        placeholder="499" 
                                        required
                                        class="w-full pl-7 pr-3 py-2.5 text-xs rounded-xl font-bold bg-white border border-slate-200 focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20"
                                    />
                                </div>
                            </div>

                            <!-- Discount % (Auto calculated) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Discount (%)
                                </label>
                                <div class="relative">
                                    <input 
                                        type="text" 
                                        readonly 
                                        :value="discountPercent"
                                        class="w-full pr-8 pl-3 py-2.5 text-xs rounded-xl font-bold bg-[#F8FAFC] border border-slate-200 text-emerald-600"
                                    />
                                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 font-bold text-xs">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Purchase Price / Cost Price -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Purchase Price / Cost Price
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 font-bold text-xs">₹</span>
                                    <input 
                                        type="number" 
                                        step="0.01" 
                                        name="simple_cost_price" 
                                        x-model="simpleCost"
                                        @input="markDirty()"
                                        placeholder="250" 
                                        class="w-full pl-7 pr-3 py-2.5 text-xs rounded-xl bg-white border border-slate-200 font-bold"
                                    />
                                </div>
                            </div>

                            <!-- Stock Quantity -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Stock Quantity <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    step="1" 
                                    min="0"
                                    name="simple_stock" 
                                    x-model="simpleStock"
                                    @input="markDirty()"
                                    placeholder="100" 
                                    required
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-bold"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Minimum Order Quantity -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    Minimum Order Quantity
                                </label>
                                <input 
                                    type="number" 
                                    step="1" 
                                    min="1"
                                    value="1" 
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-medium"
                                />
                            </div>

                            <!-- SKU Display -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    SKU <span class="text-rose-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    readonly 
                                    :value="simpleSku" 
                                    class="w-full p-2.5 text-xs rounded-xl font-mono bg-[#F8FAFC] border border-slate-200 text-slate-800 font-bold"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- HSN Code -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    HSN Code
                                </label>
                                <input 
                                    type="text" 
                                    name="hsn_code" 
                                    value="{{ old('hsn_code', '950300') }}"
                                    placeholder="e.g. 950300" 
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-mono"
                                />
                            </div>

                            <!-- GST / Tax Rate -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    GST / Tax Rate <span class="text-rose-500">*</span>
                                </label>
                                <select 
                                    name="tax_percent" 
                                    class="w-full p-2.5 text-xs rounded-xl bg-white border border-slate-200 font-medium"
                                >
                                    <option value="0.00" {{ old('tax_percent') == '0.00' ? 'selected' : '' }}>0% GST</option>
                                    <option value="5.00" {{ old('tax_percent') == '5.00' ? 'selected' : '' }}>5% GST</option>
                                    <option value="12.00" {{ old('tax_percent') == '12.00' ? 'selected' : '' }}>12% GST</option>
                                    <option value="18.00" {{ old('tax_percent', '18.00') == '18.00' ? 'selected' : '' }}>18% GST</option>
                                    <option value="28.00" {{ old('tax_percent') == '28.00' ? 'selected' : '' }}>28% GST</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Package Details Card (Image 2) -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-3">
                        <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm pb-2 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">🚚</span>
                            <span>Package Details</span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Package Length</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="simple_length" value="{{ old('simple_length', 15) }}" class="w-full pr-8 p-2 text-xs rounded-xl border border-slate-200 font-bold" />
                                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 text-xs">cm</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Package Width</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="simple_width" value="{{ old('simple_width', 10) }}" class="w-full pr-8 p-2 text-xs rounded-xl border border-slate-200 font-bold" />
                                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 text-xs">cm</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Package Height</label>
                                <div class="relative">
                                    <input type="number" step="0.1" name="simple_height" value="{{ old('simple_height', 5) }}" class="w-full pr-8 p-2 text-xs rounded-xl border border-slate-200 font-bold" />
                                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 text-xs">cm</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Package Weight</label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="simple_weight_grams" value="{{ old('simple_weight_grams', 500) }}" class="w-full pr-8 p-2 text-xs rounded-xl border border-slate-200 font-bold" />
                                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 text-xs">g</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping & Delivery + Return Policy (Image 2) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-2xs space-y-3">
                            <div class="flex items-center space-x-2 text-slate-900 font-bold text-xs pb-1 border-b border-slate-100">
                                <span>📦</span>
                                <span>Shipping &amp; Delivery</span>
                            </div>
                            <div class="space-y-2">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-0.5">Shipping Method</label>
                                    <select class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-white">
                                        <option>Standard Shipping</option>
                                        <option>Express Shipping</option>
                                        <option>Hyperlocal 15-30m Delivery</option>
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-0.5">Availability</label>
                                        <select class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-white">
                                            <option>All India</option>
                                            <option>State Only</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-0.5">Dispatch Time</label>
                                        <select class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-white">
                                            <option>1-2 Days</option>
                                            <option>Same Day</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-2xs space-y-3">
                            <div class="flex items-center space-x-2 text-slate-900 font-bold text-xs pb-1 border-b border-slate-100">
                                <span>🔄</span>
                                <span>Return / Replacement Policy</span>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-0.5">Policy Window</label>
                                <select name="return_window_days" class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-white">
                                    <option value="7" selected>7 Days Return</option>
                                    <option value="10">10 Days Replacement</option>
                                    <option value="30">30 Days Return</option>
                                    <option value="0">No Returns Allowed</option>
                                </select>
                            </div>
                            <div class="p-2 rounded-xl bg-blue-50 border border-blue-200 text-[#0056D2] text-[10px] font-semibold flex items-center space-x-1.5">
                                <span>ℹ️</span>
                                <span>Customer can return the product within selected window.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 4: PRODUCT DESCRIPTION & LIVE PREVIEW (Image 4)           -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 4" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Left: Product Description Form (Image 4) -->
                <div class="lg:col-span-8 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs space-y-4">
                        <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm pb-3 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">📝</span>
                            <span>Product Description</span>
                        </div>

                        <!-- Product Title -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-slate-700">
                                    Product Title <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[10px] font-mono text-slate-400" x-text="`${title.length}/200`"></span>
                            </div>
                            <input 
                                type="text" 
                                x-model="title" 
                                @input="markDirty()" 
                                maxlength="200" 
                                class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white font-medium focus:border-[#0056D2]"
                            />
                        </div>

                        <!-- Short Description -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-slate-700">
                                    Short Description <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[10px] font-mono text-slate-400" x-text="`${shortDesc.length}/200`"></span>
                            </div>
                            <input 
                                type="text" 
                                name="short_desc" 
                                x-model="shortDesc" 
                                @input="markDirty()" 
                                maxlength="200" 
                                placeholder="A fun musical toy for kids with clapping and high-five features."
                                class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white font-medium focus:border-[#0056D2]"
                            />
                        </div>

                        <!-- Full Product Description with Visual Toolbar -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-slate-700">
                                    Full Product Description <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[10px] font-mono text-slate-400" x-text="`${description.length}/5000`"></span>
                            </div>

                            <!-- Visual Editor Toolbar (Matching Image 4) -->
                            <div class="flex items-center space-x-1 p-2 bg-[#F8FAFC] border border-b-0 border-slate-200 rounded-t-xl text-xs text-slate-600">
                                <button type="button" class="p-1 hover:bg-white rounded font-black w-6 h-6">B</button>
                                <button type="button" class="p-1 hover:bg-white rounded italic w-6 h-6">I</button>
                                <button type="button" class="p-1 hover:bg-white rounded underline w-6 h-6">U</button>
                                <div class="h-4 w-px bg-slate-300 mx-1"></div>
                                <button type="button" class="p-1 hover:bg-white rounded text-[11px] font-mono">≡</button>
                                <button type="button" class="p-1 hover:bg-white rounded text-[11px]">≣</button>
                                <button type="button" class="p-1 hover:bg-white rounded text-[11px]">⋮≡</button>
                                <div class="h-4 w-px bg-slate-300 mx-1"></div>
                                <button type="button" class="p-1 hover:bg-white rounded text-xs">🔗</button>
                                <button type="button" class="p-1 hover:bg-white rounded text-xs">🖼️</button>
                                <button type="button" class="p-1 hover:bg-white rounded text-xs">▶️</button>
                            </div>

                            <textarea 
                                name="description" 
                                rows="6" 
                                x-model="description"
                                @input="markDirty()"
                                placeholder="Detailed description of features, materials, highlights, safety certifications..."
                                class="w-full p-3 text-xs rounded-b-xl border border-slate-200 bg-white font-sans focus:border-[#0056D2] focus:ring-0"
                            ></textarea>
                        </div>

                        <!-- Key Features & Specs Chips (Image 4) -->
                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Key Features <span class="text-[10px] text-slate-400 font-normal">(Separate with comma)</span>
                                </label>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-xs font-bold border border-blue-200">Music</span>
                                    <span class="px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-xs font-bold border border-blue-200">Clapping</span>
                                    <span class="px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-xs font-bold border border-blue-200">Tumbling</span>
                                    <span class="px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-xs font-bold border border-blue-200">Talking</span>
                                    <button type="button" class="px-2.5 py-1 rounded-full border border-dashed border-slate-300 text-slate-500 hover:text-[#0056D2] text-xs font-bold">+</button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Product Specifications <span class="text-[10px] text-slate-400 font-normal">(Separate with comma)</span>
                                </label>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-xs font-bold border border-blue-200">Plastic</span>
                                    <span class="px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-xs font-bold border border-blue-200">Battery Operated</span>
                                    <span class="px-3 py-1 rounded-full bg-[#EBF3FF] text-[#0056D2] text-xs font-bold border border-blue-200">Safe for Kids</span>
                                    <button type="button" class="px-2.5 py-1 rounded-full border border-dashed border-slate-300 text-slate-500 hover:text-[#0056D2] text-xs font-bold">+</button>
                                </div>
                            </div>
                        </div>

                        <!-- Video URL & Metadata fields (Image 4) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Video URL (YouTube/MP4)</label>
                                <input type="url" placeholder="https://www.youtube.com/watch?v=..." class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white" />
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Country of Origin</label>
                                <select class="w-full p-2.5 text-xs rounded-xl border border-slate-200 bg-white font-medium">
                                    <option>India</option>
                                    <option>United States</option>
                                    <option>Germany</option>
                                    <option>Japan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Live Storefront Preview Card (Pixel-Perfect Image 4 Match) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-4">
                        <div class="flex items-center space-x-2 text-[#0056D2] font-extrabold text-xs uppercase tracking-wider">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>Live Preview</span>
                        </div>

                        <!-- Storefront Card Simulation -->
                        <div class="rounded-2xl border border-slate-100 bg-[#F8FAFC] p-4 text-center">
                            <div class="h-44 flex items-center justify-center overflow-hidden mb-3">
                                <template x-if="mediaFiles.length > 0">
                                    <img :src="mediaFiles[0].url" class="max-h-full max-w-full object-contain" />
                                </template>
                                <template x-if="mediaFiles.length === 0">
                                    <div class="text-slate-300">
                                        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                </template>
                            </div>

                            <h4 class="text-xs font-bold text-slate-900 line-clamp-2 text-left" x-text="title || 'Product Title on Storefront'"></h4>

                            <!-- Stars & Reviews -->
                            <div class="flex items-center space-x-1.5 mt-2 text-left">
                                <span class="text-amber-400 text-xs">★★★★★</span>
                                <span class="text-xs font-bold text-slate-800">4.3</span>
                                <span class="text-[11px] text-slate-400">(1,245 reviews)</span>
                            </div>

                            <!-- Selling Price & Discount -->
                            <div class="flex items-baseline space-x-2 mt-2 text-left">
                                <span class="text-base font-black text-[#0056D2]">₹<span x-text="simplePrice || 499"></span></span>
                                <span class="text-xs text-slate-400 line-through">₹<span x-text="simpleMrp || 999"></span></span>
                                <span class="text-[10px] font-bold text-emerald-600" x-text="`${discountPercent}% OFF`"></span>
                            </div>

                            <!-- Green Check Benefits -->
                            <div class="mt-3 space-y-1.5 text-left text-xs font-semibold text-slate-700">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                                    <span>Fun Musical Toy for Kids</span>
                                </div>
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                                    <span>Clapping &amp; High-Five Features</span>
                                </div>
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                                    <span>Safe &amp; Durable Material</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 5: ADDITIONAL DESCRIPTION (Image 3)                       -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 5" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Left: Category Details Summary Card (Image 3) -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs space-y-3">
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Category Details</h3>

                        <div class="space-y-2 text-xs">
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold">Main Category</span>
                                <span class="font-bold text-slate-800" x-text="selectedCategoryName || 'Toys & Baby'"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold">Subcategory</span>
                                <span class="font-bold text-slate-800">Musical Toys</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold">Product Name / Title</span>
                                <span class="font-bold text-slate-800 truncate block" x-text="title || 'Product Title'"></span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px] font-bold">Seller SKU ID</span>
                                <span class="font-mono font-bold text-[#0056D2]" x-text="simpleSku || 'OXM-001'"></span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold flex items-center justify-between">
                                <div>
                                    <span class="block">✓ Selected Category</span>
                                    <span class="text-[10px] text-emerald-600 font-normal" x-text="selectedCategoryName || 'Toys & Baby'"></span>
                                </div>
                                <button type="button" @click="currentStep = 1" class="text-[10px] text-[#0056D2] underline font-bold cursor-pointer">
                                    Change
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Detailed Specifications Subsections (Image 3) -->
                <div class="lg:col-span-8 space-y-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs space-y-6">
                        <div class="flex items-center space-x-2 text-slate-900 font-extrabold text-sm pb-3 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-[#0056D2] flex items-center justify-center text-xs">⚙️</span>
                            <span>Additional Description &amp; Technical Attributes</span>
                        </div>

                        <!-- 1. Product Details Subsection -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">1</span>
                                <span>Product Details</span>
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Maximum Age</label>
                                    <input type="text" placeholder="36 Month" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">EAN / UPC / Barcode</label>
                                    <input type="text" name="simple_barcode" value="{{ old('simple_barcode', '8901234567890') }}" placeholder="8901234567890" class="w-full p-2 text-xs rounded-xl border border-slate-200 font-mono" />
                                </div>
                            </div>
                        </div>

                        <!-- 2. Power Requirements Subsection (Image 3) -->
                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">2</span>
                                <span>Power Requirements</span>
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Powered By</label>
                                    <input type="text" placeholder="AAA Battery" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Rechargeable</label>
                                    <select class="w-full p-2 text-xs rounded-xl border border-slate-200 bg-white">
                                        <option>No</option>
                                        <option>Yes</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Dimensions Subsection (Image 3) -->
                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">3</span>
                                <span>Dimensions</span>
                            </h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Depth (inch)</label>
                                    <input type="number" step="0.1" value="4" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Box Width (cm)</label>
                                    <input type="number" step="0.1" value="15" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Box Depth (cm)</label>
                                    <input type="number" step="0.1" value="10" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Box Weight (g)</label>
                                    <input type="number" step="1" value="500" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                            </div>
                        </div>

                        <!-- 4. Additional Features Subsection (Image 3) -->
                        <div class="space-y-2 pt-3 border-t border-slate-100">
                            <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">4</span>
                                <span>Additional Features</span>
                            </h4>
                            <textarea rows="3" placeholder="Enter other special features..." class="w-full p-2.5 text-xs rounded-xl border border-slate-200"></textarea>
                        </div>

                        <!-- 5. Warranty Subsection (Image 3) -->
                        <div class="space-y-3 pt-3 border-t border-slate-100">
                            <h4 class="text-xs font-black text-[#0056D2] uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-5 h-5 rounded-md bg-[#0056D2] text-white flex items-center justify-center text-[10px]">5</span>
                                <span>Warranty</span>
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Domestic Warranty</label>
                                    <input type="text" placeholder="1 Year Manufacturer Warranty" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Warranty Service Type</label>
                                    <input type="text" placeholder="Carry-in to service center" class="w-full p-2 text-xs rounded-xl border border-slate-200" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP 6: VARIANT ADDITION (MATRIX BUILDER)                       -->
        <!-- ============================================================== -->
        <div x-show="currentStep === 6" x-cloak x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-2xs space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-100 gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Product Variations &amp; SKU Matrix</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Toggle between a single standalone item or generate multi-attribute variations (Size, Color, Weight).</p>
                    </div>

                    <!-- Simple vs Variable Pill Switcher -->
                    <div class="inline-flex p-1 bg-slate-100 rounded-xl border border-slate-200 text-xs font-bold">
                        <button 
                            type="button" 
                            @click="productType = 'simple'; markDirty()"
                            class="px-4 py-1.5 rounded-lg transition"
                            :class="productType === 'simple' ? 'bg-[#0056D2] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        >
                            Simple Product
                        </button>
                        <button 
                            type="button" 
                            @click="productType = 'variable'; markDirty()"
                            class="px-4 py-1.5 rounded-lg transition"
                            :class="productType === 'variable' ? 'bg-[#0056D2] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        >
                            Variable Product
                        </button>
                    </div>
                </div>

                <input type="hidden" name="product_type" :value="productType" />

                <!-- Simple Product Notification -->
                <template x-if="productType === 'simple'">
                    <div class="p-5 rounded-2xl bg-blue-50 border border-blue-200 text-slate-800 text-xs space-y-2">
                        <div class="font-extrabold text-[#0056D2] flex items-center space-x-1.5">
                            <span>✓</span>
                            <span>Simple Product Selected</span>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            This item uses the single primary SKU, pricing, and stock details configured in <strong>Step 3 (Price, Stock &amp; Shipping Info)</strong>.
                            You do not need to create variant combinations. You can proceed directly to submit for approval!
                        </p>
                    </div>
                </template>

                <!-- Variable Product Builder -->
                <template x-if="productType === 'variable'">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Variation Options</span>
                            <button type="button" @click="addOption()" class="px-3 py-1 rounded-lg bg-blue-50 text-[#0056D2] text-xs font-bold hover:bg-blue-100 transition cursor-pointer">
                                + Add Option (e.g. Size, Color)
                            </button>
                        </div>

                        <template x-for="(opt, optIdx) in options" :key="optIdx">
                            <div class="p-3.5 rounded-xl border border-slate-200 bg-[#F8FAFC] flex flex-col sm:flex-row sm:items-center gap-3">
                                <div class="w-full sm:w-1/3">
                                    <input type="text" x-model="opt.name" placeholder="Option Name (e.g. Size)" @input="markDirty()" class="w-full p-2 text-xs rounded-lg border border-slate-200 bg-white font-bold" />
                                </div>
                                <div class="w-full sm:w-2/3 flex items-center space-x-2">
                                    <input type="text" x-model="opt.values" placeholder="Comma-separated values (e.g. S, M, L, XL)" @input="markDirty()" class="w-full p-2 text-xs rounded-lg border border-slate-200 bg-white" />
                                    <button type="button" @click="removeOption(optIdx)" class="text-rose-500 hover:text-rose-700 text-sm font-bold px-2 cursor-pointer">&times;</button>
                                </div>
                            </div>
                        </template>

                        <div class="flex items-center justify-between pt-2">
                            <p class="text-[11px] text-slate-400">Values must be separated by commas. Example: <code class="text-[#0056D2]">Red, Blue, Green</code></p>
                            <button 
                                type="button" 
                                @click="generateVariantsMatrix()"
                                class="px-4 py-2 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] text-white font-bold text-xs shadow-md transition cursor-pointer flex items-center space-x-1.5"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                <span>Generate Variants Matrix &darr;</span>
                            </button>
                        </div>

                        <!-- Generated Matrix Table -->
                        <template x-if="variants.length > 0">
                            <div class="overflow-x-auto border border-slate-200 rounded-xl shadow-2xs">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-[#F8FAFC] text-[10px] uppercase font-bold text-slate-500">
                                        <tr>
                                            <th class="p-2.5">Variant Combination</th>
                                            <th class="p-2.5">SKU *</th>
                                            <th class="p-2.5">MRP (₹) *</th>
                                            <th class="p-2.5">Selling Price (₹) *</th>
                                            <th class="p-2.5">Stock</th>
                                            <th class="p-2.5 text-right">&times;</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <template x-for="(v, vIdx) in variants" :key="vIdx">
                                            <tr class="hover:bg-slate-50 transition">
                                                <td class="p-2.5 font-bold text-slate-900 whitespace-nowrap">
                                                    <span x-text="v.name"></span>
                                                    <input type="hidden" :name="`variants[${vIdx}][name]`" :value="v.name" />
                                                    <input type="hidden" :name="`variants[${vIdx}][attributes]`" :value="JSON.stringify(v.attributes)" />
                                                </td>
                                                <td class="p-2.5">
                                                    <input type="text" :name="`variants[${vIdx}][sku]`" x-model="v.sku" required class="w-28 p-1 text-xs font-mono uppercase rounded border border-slate-200 bg-white" />
                                                </td>
                                                <td class="p-2.5">
                                                    <input type="number" step="0.01" :name="`variants[${vIdx}][mrp]`" x-model="v.mrp" required class="w-20 p-1 text-xs font-mono rounded border border-slate-200 bg-white" />
                                                </td>
                                                <td class="p-2.5">
                                                    <input type="number" step="0.01" :name="`variants[${vIdx}][selling_price]`" x-model="v.selling_price" required class="w-20 p-1 text-xs font-mono rounded border bg-white" />
                                                </td>
                                                <td class="p-2.5">
                                                    <input type="number" step="1" :name="`variants[${vIdx}][stock]`" x-model="v.stock" class="w-16 p-1 text-xs font-mono rounded border border-slate-200 bg-white" />
                                                </td>
                                                <td class="p-2.5 text-right">
                                                    <button type="button" @click="variants.splice(vIdx, 1); markDirty()" class="text-rose-500 hover:text-rose-700 font-bold">&times;</button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <!-- Hidden input containers for SEO, logistics & standard features -->
        <input type="hidden" name="meta_title" x-model="metaTitle" />
        <input type="hidden" name="meta_description" x-model="metaDesc" />
        <input type="hidden" name="is_quick_capable" value="1" />
        <input type="hidden" name="is_returnable" value="1" />
        <input type="hidden" name="is_cod_allowed" value="1" />
        <input type="file" id="product-media-input" x-ref="fileInput" name="media[]" multiple accept="image/jpeg,image/png,image/webp,video/mp4" @change="handleFileSelect($event)" class="hidden" />

        <!-- ============================================================== -->
        <!-- BOTTOM STICKY ACTION BAR (Pixel-Perfect Reference Match)       -->
        <!-- ============================================================== -->
        <div class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 py-3.5 px-4 sm:px-8 shadow-lg">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <!-- Left: Previous / Save & Go Back Button -->
                <div>
                    <button 
                        type="button" 
                        x-show="currentStep > 1"
                        @click="prevStep()"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center space-x-1.5 cursor-pointer"
                    >
                        <span>&larr; Save &amp; Go Back</span>
                    </button>
                    <a 
                        href="{{ route('seller.products.index') }}" 
                        x-show="currentStep === 1"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-bold transition inline-flex items-center space-x-1.5"
                    >
                        <span>&larr; Go to Dashboard</span>
                    </a>
                </div>

                <!-- Right: Save as Draft, Preview Listing, Save & Go Next / Submit for Approval -->
                <div class="flex items-center space-x-3 shrink-0">
                    <!-- Save as Draft (White button with blue border/text) -->
                    <button 
                        type="button" 
                        @click="submitForm('save_draft')"
                        :disabled="isSubmitting"
                        class="px-4 py-2.5 rounded-xl border border-[#0056D2] bg-white hover:bg-blue-50 text-[#0056D2] text-xs font-bold transition flex items-center space-x-1.5 cursor-pointer shadow-2xs"
                    >
                        <svg class="w-4 h-4 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        <span>Save as Draft</span>
                    </button>

                    <!-- Preview Listing -->
                    <button 
                        type="button" 
                        @click="currentStep = 4"
                        class="px-4 py-2.5 rounded-xl border border-[#0056D2] bg-white hover:bg-blue-50 text-[#0056D2] text-xs font-bold transition hidden sm:flex items-center space-x-1.5 cursor-pointer shadow-2xs"
                    >
                        <svg class="w-4 h-4 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <span>Preview Listing</span>
                    </button>

                    <!-- Next Step Button (when step < 6) -->
                    <button 
                        type="button" 
                        x-show="currentStep < 6"
                        @click="nextStep()"
                        class="px-6 py-2.5 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] active:scale-95 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition cursor-pointer flex items-center space-x-2"
                    >
                        <span>Save &amp; Go Next &rarr;</span>
                    </button>

                    <!-- Submit for Approval (when step === 6 or ready) -->
                    <button 
                        type="button" 
                        x-show="currentStep === 6"
                        @click="submitForm('submit_review')"
                        :disabled="isSubmitting"
                        class="px-6 py-2.5 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] active:scale-95 text-white text-xs font-bold shadow-md shadow-blue-600/25 transition cursor-pointer flex items-center space-x-2"
                    >
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        <span>Submit for Approval</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Image Lightbox Modal -->
    <div 
        x-show="previewModalUrl" 
        @click="closePreview()" 
        x-cloak 
        class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 transition-all"
    >
        <div class="relative max-w-3xl max-h-[90vh] bg-white rounded-3xl overflow-hidden shadow-2xl p-2" @click.stop>
            <button 
                type="button" 
                @click="closePreview()" 
                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-slate-900/80 hover:bg-slate-900 text-white flex items-center justify-center text-base font-bold shadow-md cursor-pointer z-10"
            >
                &times;
            </button>
            <img :src="previewModalUrl" class="w-full max-h-[80vh] object-contain rounded-2xl" alt="Product Preview" />
        </div>
    </div>
</div>

<script>
function sellerProductWizard(config) {
    return {
        currentStep: config.initialStep || 1,
        isDirty: false,
        isSubmitting: false,
        isDragging: false,
        productType: config.productType || 'simple',
        title: config.title || '',
        shortDesc: config.shortDesc || '',
        description: config.description || '',
        selectedCategoryId: config.categoryId || '',
        selectedCategoryName: '',
        selectedCategoryImg: @js(!empty($categories[0]['image_url']) ? $categories[0]['image_url'] : asset('storage/categories/refrigerators-freezers.svg')),
        categorySearch: '',
        brandId: config.brandId || '',
        metaTitle: config.metaTitle || '',
        metaDesc: config.metaDesc || '',
        submitAction: 'save_draft',
        simpleSku: config.initialSku || 'OXM-001',
        simpleMrp: config.initialMrp || 999,
        simplePrice: config.initialPrice || 499,
        simpleCost: config.initialCost || 250,
        simpleStock: config.initialStock || 100,
        skuAvailable: true,
        skuMessage: '',

        // Media files
        mediaFiles: [],
        previewModalUrl: null,

        // Options for variable product
        options: [
            { name: 'Size', values: 'Small, Medium, Large' },
            { name: 'Color', values: 'Red, Blue' }
        ],
        variants: config.initialVariants || [],
        bulkMrp: 0,
        bulkPrice: 0,
        bulkStock: 50,

        init() {
            if (this.simpleSku) {
                this.checkSkuLive();
            }
        },

        goToStep(step) {
            this.currentStep = step;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        nextStep() {
            if (this.currentStep < 6) {
                this.currentStep++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        selectCategory(id, name, path, imageUrl) {
            this.selectedCategoryId = id;
            this.selectedCategoryName = name;
            if (imageUrl) this.selectedCategoryImg = imageUrl;
            this.markDirty();
        },

        markDirty() {
            this.isDirty = true;
        },

        get discountPercent() {
            const mrp = Number(this.simpleMrp) || 0;
            const price = Number(this.simplePrice) || 0;
            if (mrp > 0 && price > 0 && price < mrp) {
                return Math.round(((mrp - price) / mrp) * 100);
            }
            return 0;
        },

        openPreview(url) {
            this.previewModalUrl = url;
        },

        closePreview() {
            this.previewModalUrl = null;
        },

        handleFileSelect(event) {
            const files = Array.from(event.target.files || []);
            this.addFiles(files);
        },

        handleDrop(event) {
            const files = Array.from(event.dataTransfer.files || []);
            this.addFiles(files);
        },

        addFiles(newFiles) {
            newFiles.forEach(file => {
                const isVideo = file.type.startsWith('video/');
                const url = URL.createObjectURL(file);
                this.mediaFiles.push({
                    file: file,
                    url: url,
                    name: file.name,
                    size: (file.size / 1024 / 1024).toFixed(2) + ' MB',
                    isVideo: isVideo
                });
            });
            this.syncFileInput();
            this.markDirty();
        },

        removeMedia(index) {
            if (this.mediaFiles[index] && this.mediaFiles[index].url) {
                URL.revokeObjectURL(this.mediaFiles[index].url);
            }
            this.mediaFiles.splice(index, 1);
            this.syncFileInput();
            this.markDirty();
        },

        syncFileInput() {
            const input = document.getElementById('product-media-input');
            if (!input) return;
            try {
                const dt = new DataTransfer();
                this.mediaFiles.forEach(item => {
                    if (item.file) dt.items.add(item.file);
                });
                input.files = dt.files;
            } catch (err) {}
        },

        suggestSkuAction() {
            const base = (this.title || 'OXM').replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 4) || 'OXM';
            const rand = Math.floor(100 + Math.random() * 900);
            this.simpleSku = `${base}-${rand}`;
            this.markDirty();
            this.checkSkuLive();
        },

        async checkSkuLive() {
            if (!this.simpleSku) {
                this.skuMessage = '';
                return;
            }
            try {
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const res = await fetch(config.checkSkuUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : ''
                    },
                    body: JSON.stringify({ sku: this.simpleSku })
                });
                if (res.ok) {
                    const data = await res.json();
                    this.skuAvailable = data.available;
                    this.skuMessage = data.message;
                }
            } catch (e) {}
        },

        addOption() {
            this.options.push({ name: '', values: '' });
            this.markDirty();
        },

        removeOption(idx) {
            this.options.splice(idx, 1);
            this.markDirty();
        },

        generateVariantsMatrix() {
            const validOptions = this.options.filter(o => o.name && o.name.trim() && o.values && o.values.trim());
            if (validOptions.length === 0) {
                alert('Please enter variation options (e.g. Size: S, M, L).');
                return;
            }
            const optionSets = validOptions.map(o => {
                return o.values.split(',').map(v => ({ option: o.name.trim(), value: v.trim() })).filter(v => v.value);
            });
            const cartesian = (arr) => arr.reduce((a, b) => a.flatMap(d => b.map(e => [d, e].flat())));
            const combinations = optionSets.length === 1 ? optionSets[0].map(item => [item]) : cartesian(optionSets);
            const generated = [];
            const prefix = (this.title || 'PROD').replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 4) || 'VAR';

            combinations.forEach((combo, index) => {
                const attributesObj = {};
                const nameParts = [];
                combo.forEach(c => {
                    attributesObj[c.option] = c.value;
                    nameParts.push(c.value);
                });
                generated.push({
                    name: `${this.title || 'Product'} - ${nameParts.join(' / ')}`,
                    attributes: attributesObj,
                    sku: `${prefix}-${index + 1}`,
                    mrp: Number(this.simpleMrp) || 999,
                    selling_price: Number(this.simplePrice) || 499,
                    stock: 50,
                    is_active: true
                });
            });
            this.variants = generated;
            this.markDirty();
        },

        submitForm(action) {
            this.submitAction = action;
            const form = document.getElementById('product-form');
            if (form) {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }
        },

        handleFormSubmit(event) {
            this.isSubmitting = true;
            return true;
        }
    };
}
</script>
@endsection
