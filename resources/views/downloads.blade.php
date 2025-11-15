@extends('layouts.app')
@section('title', 'Downloads')
@section('header', 'Downloads')
@section('subheader', 'Get the latest versions of our products')

@section('content')
<section class="mx-auto max-w-6xl">
    <!-- Product Filter -->
    <div class="mb-8 rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Filter by Product</h3>
                <p class="mt-1 text-sm text-gray-600">Select a product to view its versions</p>
            </div>
            
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('downloads', ['product' => 'all']) }}" 
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ $selectedProduct === 'all' ? 'bg-blue-600 text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    All Products
                    <span class="rounded-full {{ $selectedProduct === 'all' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }} px-2 py-0.5 text-xs font-semibold">
                        {{ $versionsByProduct->sum(fn($v) => $v->count()) }}
                    </span>
                </a>
                
                @foreach($products as $product)
                    <a href="{{ route('downloads', ['product' => $product['app_name']]) }}" 
                       class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ $selectedProduct === $product['app_name'] ? 'bg-blue-600 text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                        {{ $product['display_name'] }}
                        <span class="rounded-full {{ $selectedProduct === $product['app_name'] ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }} px-2 py-0.5 text-xs font-semibold">
                            {{ $product['version_count'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if($versionsByProduct->isEmpty())
        <div class="rounded-2xl border border-gray-200/60 bg-white p-12 text-center shadow-sm">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
            </svg>
            <h3 class="mt-4 text-lg font-semibold text-gray-900">No versions available</h3>
            <p class="mt-1 text-sm text-gray-600">Check back later for updates.</p>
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
                    <h2 class="text-xl font-bold text-gray-900">{{ $productName }}</h2>
                    @if($productDescription)
                        <p class="mt-1 text-sm text-gray-600">{{ $productDescription }}</p>
                    @endif
                </div>
                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                    {{ $versions->count() }} {{ Str::plural('version', $versions->count()) }}
                </span>
            </div>

            <!-- Version Cards -->
            <div class="mb-10 space-y-4">
                @foreach($versions as $version)
                    <article class="group overflow-hidden rounded-2xl border border-gray-200/60 bg-white shadow-sm transition hover:shadow-md">
                        <!-- Header -->
                        <div class="flex items-center justify-between border-b border-gray-100 p-6">
                            <div class="flex items-center gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">
                                    <svg class="h-6 w-6 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            Version {{ $version->version }}
                                        </h3>
                                        @if($version->is_stable)
                                            <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700">
                                                Stable
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-yellow-50 px-2 py-0.5 text-xs font-medium text-yellow-700">
                                                Beta
                                            </span>
                                        @endif
                                        @if($loop->first)
                                            <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700">
                                                Latest
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-sm text-gray-600">
                                        Released {{ $version->released_at->format('F j, Y') }} · {{ $version->file_size_formatted }}
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <a href="{{ route('downloads.file', $version->id) }}" 
                                   class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-500">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Download
                                </a>
                                <button 
                                    type="button"
                                    onclick="toggleChangelog({{ $version->id }})"
                                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-600 transition hover:bg-gray-50"
                                    aria-label="Toggle changelog">
                                    <svg class="h-4 w-4 transition-transform" id="arrow-{{ $version->id }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Changelog (hidden by default) -->
                        <div id="changelog-{{ $version->id }}" class="hidden border-t border-gray-100 bg-gray-50/50 p-6">
                            <h4 class="mb-3 text-sm font-semibold text-gray-900">What's new in this version</h4>
                            @if(empty($version->changelog))
                                <p class="text-sm text-gray-600">No changelog available.</p>
                            @else
                                <ul class="space-y-2">
                                    @foreach($version->changelog as $change)
                                        <li class="flex items-start gap-2 text-sm text-gray-700">
                                            <span class="mt-1.5 inline-block h-1.5 w-1.5 flex-shrink-0 rounded-full bg-blue-600"></span>
                                            <span>{{ $change }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endforeach
    @endif

    <!-- System Requirements -->
    <div class="mt-8 rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-semibold text-gray-900">System Requirements</h3>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <h4 class="text-sm font-medium text-gray-900">Operating System</h4>
                <p class="mt-1 text-sm text-gray-600">Windows 10 or later (64-bit)</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-900">Dependencies</h4>
                <p class="mt-1 text-sm text-gray-600">.NET Framework 4.8 or later</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-900">Required Software</h4>
                <p class="mt-1 text-sm text-gray-600">Autodesk Robot Structural Analysis</p>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-900">Disk Space</h4>
                <p class="mt-1 text-sm text-gray-600">~50 MB available space</p>
            </div>
        </div>
    </div>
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
@endsection