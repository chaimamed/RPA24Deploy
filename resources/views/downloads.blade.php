@extends('layouts.app')
@section('title', 'Downloads')
@section('header', 'Downloads')
@section('subheader', 'Get the latest versions of our products')

@section('content')
<div class="min-h-screen p-4" style="background-color: var(--bg-body); color: var(--text-main)">
<section class="mx-auto max-w-6xl">
    <!-- Product Filter -->
    <div class="mb-8 rounded-2xl border p-6 shadow-sm" style="border-color: var(--border-color); background-color: var(--bg-card)">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="text-lg font-semibold" style="color: var(--text-main)">Filter by Product</h3>
                <p class="mt-1 text-sm" style="color: var(--text-muted)">Select a product to view its versions</p>
            </div>
            
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('downloads', ['product' => 'all']) }}" 
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ $selectedProduct === 'all' ? 'bg-blue-600 text-white shadow-sm' : 'border text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700' }}" style="{{ $selectedProduct !== 'all' ? 'border-color: var(--border-color); background-color: var(--bg-card); color: var(--text-main)' : '' }}">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    All Products
                    <span class="rounded-full {{ $selectedProduct === 'all' ? 'bg-white/20 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300' }} px-2 py-0.5 text-xs font-semibold">
                        {{ $products->sum('version_count') }}
                    </span>
                </a>
                
                @foreach($products as $product)
                    <a href="{{ route('downloads', ['product' => $product['app_name']]) }}" 
                       class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ $selectedProduct === $product['app_name'] ? 'bg-blue-600 text-white shadow-sm' : 'border' }}" style="{{ $selectedProduct !== $product['app_name'] ? 'border-color: var(--border-color); background-color: var(--bg-card); color: var(--text-main)' : '' }}">
                        {{ $product['display_name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if($versionsByProduct->isEmpty())
        <div class="rounded-2xl border p-12 text-center shadow-sm" style="border-color: var(--border-color); background-color: var(--bg-card)">
            <svg class="mx-auto h-12 w-12" style="color: var(--text-muted)" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
            </svg>
            <h3 class="mt-4 text-lg font-semibold" style="color: var(--text-main)">No versions available</h3>
            <p class="mt-1 text-sm" style="color: var(--text-muted)">Check back later for updates.</p>
        </div>
    @else
        @foreach($versionsByProduct as $appName => $versions)
            @php
                $firstVersion = $versions->first();
                $productName = $firstVersion->product_name;
                $productDescription = $firstVersion->product_description;
            @endphp
            
            <!-- Product Section Header -->
            <div class="mb-4 flex items-center gap-4">
                <div class="flex-1">
                    <h2 class="text-xl font-bold" style="color: var(--text-main)">{{ $productName }}</h2>
                    @if($productDescription)
                        <p class="mt-1 text-sm" style="color: var(--text-muted)">{{ $productDescription }}</p>
                    @endif
                </div>
                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                    {{ $versions->count() }} {{ Str::plural('version', $versions->count()) }}
                </span>
            </div>

            <!-- Version Cards -->
            <div class="mb-10 space-y-4">
                @php 
                    $latestVersion = $versions->first(); 
                @endphp
                
                @if($latestVersion)
                    <article class="group overflow-hidden rounded-2xl border shadow-md transition hover:shadow-lg" style="border-color: var(--border-color); background-color: var(--bg-card)">
                        <!-- Header -->
                        <a href="{{ route('downloads.file', $latestVersion->id) }}" class="block border-b p-6 transition" style="border-color: var(--border-color); hover:background-color: var(--bg-surface)">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                                        <svg class="h-6 w-6 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                        <h3 class="text-lg font-semibold" style="color: var(--text-main)">
                                                Version {{ $latestVersion->version }}
                                            </h3>
                                            @if($latestVersion->is_stable)
                                                <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700">
                                                    Stable
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-yellow-50 px-2 py-0.5 text-xs font-medium text-yellow-700">
                                                    Beta
                                                </span>
                                            @endif
                                            <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700">
                                                New
                                            </span>
                                        </div>
                                        <p class="mt-1 text-sm" style="color: var(--text-muted)">
                                            Released {{ $latestVersion->released_at->format('F j, Y') }} · {{ $latestVersion->file_size_formatted }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('help') }}#downloads" class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-300 text-gray-600 transition hover:bg-gray-100 dark:border-gray-600 dark:text-gray-400 dark:hover:bg-gray-700" title="Help">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </a>
                                    @if($latestVersion->telegram_link)
                                        <a href="{{ $latestVersion->telegram_link }}" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-xl border border-blue-200 bg-blue-50 text-blue-600 transition hover:bg-blue-100 dark:border-blue-800 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50" title="Join Telegram Support">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69a.2.2 0 00-.05-.18c-.06-.05-.14-.06-.21-.04-.09.02-1.49.95-4.22 2.79-.4.27-.76.41-1.08.4-.36-.01-1.04-.2-1.55-.37-.63-.2-1.12-.31-1.08-.66.02-.18.27-.36.74-.55 2.92-1.27 4.86-2.11 5.83-2.51 2.78-1.16 3.35-1.36 3.73-1.36.08 0 .27.02.39.12.1.08.13.19.14.27-.01.06.01.24 0 .24z"/></svg>
                                        </a>
                                    @endif
                                    @if($latestVersion->youtube_link || ($latestVersion->product && $latestVersion->product->youtube_link))
                                        <a href="{{ $latestVersion->youtube_link ?: $latestVersion->product->youtube_link }}" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-600 transition hover:bg-red-100 dark:border-red-800 dark:bg-red-900/30 dark:text-red-400 dark:hover:bg-red-900/50" title="Watch Tutorial Video">
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('downloads.file', $latestVersion->id) }}" 
                                       class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-500">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        Download
                                    </a>
                                    <button 
                                        type="button"
                                        onclick="toggleChangelog({{ $latestVersion->id }})"
                                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-600 text-gray-600 transition hover:bg-gray-700"
                                        aria-label="Toggle changelog">
                                        <svg class="h-4 w-4 transition-transform" id="arrow-{{ $latestVersion->id }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </a>

                        <!-- Accumulated Changelog (hidden by default) -->
                        <div id="changelog-{{ $latestVersion->id }}" class="hidden border-t p-6" style="border-color: var(--border-color); background-color: var(--bg-surface)">
                            <div class="max-w-4xl mx-auto">
                                {{-- System Requirements (one line, gray style) --}}
                                <div class="mb-6 rounded-lg bg-gray-100 border border-gray-600 p-3 flex flex-wrap items-center gap-4 text-xs text-gray-600">
                                    <span class="font-semibold text-gray-700 uppercase tracking-wider text-[10px] mr-2">System Requirements:</span>
                                    <span class="flex items-center gap-1"><span class="font-medium text-gray-500">OS:</span> {{ $latestVersion->system_requirements['os'] ?? 'Windows 10+' }}</span>
                                    <span class="text-gray-300">|</span>
                                    <span class="flex items-center gap-1"><span class="font-medium text-gray-500">Deps:</span> {{ $latestVersion->system_requirements['dependencies'] ?? '.NET 4.8+' }}</span>
                                    <span class="text-gray-300">|</span>
                                    <span class="flex items-center gap-1"><span class="font-medium text-gray-500">Soft:</span> {{ $latestVersion->system_requirements['software'] ?? 'Robot Structural Analysis' }}</span>
                                    <span class="text-gray-300">|</span>
                                    <span class="flex items-center gap-1"><span class="font-medium text-gray-500">Disk:</span> {{ $latestVersion->system_requirements['disk_space'] ?? '~50 MB' }}</span>
                                </div>

                                <h4 class="mb-3 text-sm font-semibold text-gray-100">What's new</h4>
                                
                                <div class="space-y-6">
                                @foreach($versions as $v)
                                    @if(!empty($v->changelog))
                                        <div>
                                            <div class="mb-2 flex items-center gap-2">
                                                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Version {{ $v->version }}</span>
                                                @if($v->file_size_formatted)
                                                    <span class="text-xs font-medium text-blue-600">{{ $v->file_size_formatted }}</span>
                                                @endif
                                                <span class="text-xs text-gray-400">({{ $v->released_at->format('M j, Y') }})</span>
                                                @if($loop->first)
                                                    <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 text-[10px] font-medium text-green-700">New</span>
                                                @endif
                                            </div>
                                            <ul class="space-y-2">
                                                @foreach($v->changelog as $change)
                                                    <li class="flex items-start gap-2 text-sm text-gray-700">
                                                        <span class="mt-1.5 inline-block h-1.5 w-1.5 flex-shrink-0 rounded-full bg-blue-600"></span>
                                                        <span>{{ $change }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            </div>
                        </div>
                    </article>
                @endif
            </div>
        @endforeach
    @endif


</section>

<script>
function toggleChangelog(id) {
    const changelog = document.getElementById(`changelog-${id}`);
    const arrow = document.getElementById(`arrow-${id}`);
    
    if (changelog.classList.contains('hidden')) {
        changelog.classList.remove('hidden');
        arrow.style.transform = 'rotate(180deg)';
    } else {
        changelog.classList.add('hidden');
        arrow.style.transform = 'rotate(0deg)';
    }
}


</script>
</section>
</div>
@endsection
