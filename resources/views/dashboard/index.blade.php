@extends('layouts.app')
@section('title','Dashboard')
@section('header','Your Dashboard')
@section('subheader','Manage your profile, licenses, slots, and requests')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50/80 px-4 py-3 text-sm text-green-800">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M5 13l4 4L19 7"/></svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/80 px-4 py-3 text-sm text-red-700">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M12 9v4m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z"/></svg>
            <div>{{ session('error') }}</div>
        </div>
    @endif
    @if(session('show_token'))
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50/80 px-4 py-3 text-sm text-blue-800">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M16 12H8m8-4H8m8 8H8M4 6a2 2 0 012-2h12a2 2 0 012 2v12l-4-3H6a2 2 0 01-2-2V6z"/></svg>
            <div>
                Master key for <strong>{{ session('show_token.pack_name') }}</strong>:
                <button type="button" class="ml-1 font-mono underline decoration-dotted" data-copy="{{ session('show_token.token') }}">
                    {{ session('show_token.token') }}
                </button>
                <span class="ml-1 text-gray-600">(copy and share with the recipient)</span>
            </div>
        </div>
    @endif

    {{-- Profile --}}
    <div class="card card-soft p-5">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Profile information</h2>
            <a href="{{ route('profile.edit') }}" class="btn btn-outline">Edit profile</a>
        </div>
        <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
           <div><span class="text-slate-500">First name:</span> {{ auth()->user()->first_name }}</div>
           <div><span class="text-slate-500">Last name:</span> {{ auth()->user()->last_name }}</div>
           <div><span class="text-slate-500">Username:</span> {{ auth()->user()->username }}</div>
           <div><span class="text-slate-500">Email:</span> {{ auth()->user()->email }}</div>
           <div><span class="text-slate-500">Phone:</span> {{ auth()->user()->phone ?? '—' }}</div>
           <div><span class="text-slate-500">Date of birth:</span> {{ optional(auth()->user()->date_of_birth)->format('Y-m-d') ?? '—' }}</div>
           <div><span class="text-slate-500">Occupation:</span> {{ auth()->user()->occupation ?? '—' }}</div>
           <div><span class="text-slate-500">Society / Company:</span> {{ auth()->user()->society ?? '—' }}</div>
        </div>
    </div>

    {{-- Rejected notification --}}
    @if(!empty($rejectedNotif))
    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        Your request to <strong>{{ data_get($rejectedNotif->payload,'request_type') }}</strong> was rejected:
        <div class="mt-1 italic">“{{ data_get($rejectedNotif->payload,'reason') }}”</div>
        <form class="mt-3" method="POST" action="{{ route('usernotif.dismiss', $rejectedNotif->id) }}">
            @csrf
            <button class="btn btn-outline">Okay</button>
        </form>
    </div>
    @endif

    {{-- Products --}}
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($products as $p)
            <div class="card p-5">
                <div class="flex items-center justify-between">
                    <div class="font-semibold text-slate-900">{{ $p['product']['name'] }}</div>
                    @if($p['license'])
                        <span class="chip">{{ strtoupper($p['license']['status']) }}</span>
                    @endif
                </div>

                @if($p['license'])
                    <div class="mt-3 grid gap-1 text-sm text-slate-700">
                        <div>License # <span class="font-medium">{{ $p['license']['license_no'] }}</span></div>
                        <div>Start: {{ $p['license']['start_date'] }}</div>
                        <div>End: {{ $p['license']['end_date'] }}</div>
                    </div>

                    @if(!empty($p['pack_summaries']))
                        <div class="mt-4 space-y-2 text-sm">
                            @foreach($p['pack_summaries'] as $ps)
                                <div class="rounded-lg border border-slate-100 bg-slate-50 px-3 py-2">
                                    <span class="font-medium">{{ $ps['name'] }}</span>
                                    <span class="mx-2 text-slate-500">•</span>
                                    {{ $ps['total'] }} slots
                                    <span class="text-slate-500">(</span>
                                    {{ $ps['assigned'] }} assigned, {{ $ps['active'] }} active, {{ $ps['free'] }} free, {{ $ps['blocked'] }} blocked
                                    <span class="text-slate-500">)</span>
                                    <span class="mx-2 text-slate-300">|</span>
                                    master key:
                                    @if(!empty($ps['key']))
                                        <button type="button" class="font-mono text-blue-700 underline decoration-dotted" title="Copy" data-copy="{{ $ps['key'] }}">
                                            {{ $ps['key'] }}
                                        </button>
                                    @else
                                        <span class="font-mono text-slate-400">—</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Banner + actions --}}
                    @if($p['license']['banner'])
                        <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800">
                            {{ $p['license']['banner']['text'] }}
                        </div>

                        @if($p['license']['banner']['type']==='expired')
                            @if($p['pending_renew'])
                                <div class="mt-2 text-sm text-amber-700">
                                    Your renew request was sent to admins. You can cancel anytime.
                                </div>
                                <form class="mt-2 inline" method="POST" action="{{ route('userreq.cancel', ['adminRequest' => $p['pending_renew']->id]) }}">
                                    @csrf
                                    <button class="btn btn-outline">Cancel request</button>
                                </form>
                            @else
                                <button data-open="#modal-renew-{{ $p['product']['id'] }}" class="btn btn-dark mt-3">Renew license</button>
                            @endif
                        @else
                            @if($p['pending_extend'])
                                <div class="mt-2 text-sm text-amber-700">
                                    Your extend request was sent to admins. You can cancel anytime.
                                </div>
                                <form class="mt-2 inline" method="POST" action="{{ route('userreq.cancel', ['adminRequest' => $p['pending_extend']->id]) }}">
                                    @csrf
                                    <button class="btn btn-outline">Cancel request</button>
                                </form>
                            @else
                                @if($p['has_on_expiry_change'])
                                    <p class="mt-2 text-sm font-medium text-red-600">
                                        Your extension request is approved and will apply when your license ends.
                                    </p>
                                @else
                                    <button class="btn btn-outline mt-3" data-open="#modal-extend-{{ $p['product']['id'] }}">
                                        Extend license
                                    </button>
                                @endif
                            @endif
                        @endif
                    @endif

                    @if($p['has_on_expiry_change'])
                        <p class="mt-2 text-sm font-medium text-red-600">
                            Your extension request is approved and will apply when your license ends.
                        </p>
                    @endif

                    {{-- Buy slots --}}
                    @if($p['pending_buy_slots'])
                        <div class="mt-3 text-sm text-amber-700">
                            Request to buy slots was sent to admin. You can cancel anytime.
                        </div>
                        <form class="mt-2 inline" method="POST" action="{{ route('userreq.cancel', ['adminRequest' => $p['pending_buy_slots']->id]) }}">
                            @csrf
                            <button class="btn btn-outline">Cancel request</button>
                        </form>
                    @else
                        @if(($p['license']['status'] ?? '') !== 'expired')
                            <button data-open="#modal-buy-slots-{{ $p['product']['id'] }}" class="btn btn-primary mt-3">
                                Buy slots
                            </button>
                        @endif
                    @endif
                @else
                    <p class="mt-2 text-sm text-slate-700">You don't have a license for this product yet.</p>
                    @if($p['pending_buy_license'])
                        <div class="mt-3 text-sm text-amber-700">
                            Your request to buy a {{ $p['product']['name'] }} license was sent to admins. You can cancel anytime.
                        </div>
                        <form class="mt-2 inline" method="POST" action="{{ route('userreq.cancel', ['adminRequest' => $p['pending_buy_license']->id]) }}">
                            @csrf
                            <button class="btn btn-outline">Cancel request</button>
                        </form>
                    @else
                        <button data-open="#modal-buy-license-{{ $p['product']['id'] }}" class="btn btn-primary mt-3">Buy license</button>
                    @endif
                @endif
            </div>

            {{-- BUY LICENSE modal --}}
            <div id="modal-buy-license-{{ $p['product']['id'] }}" class="modal hidden">
                <div class="modal-backdrop" data-close></div>
                <div class="modal-card" data-mode="buylicense">
                    <div class="modal-head">
                        <h3 class="font-semibold">Buy license — {{ $p['product']['name'] }}</h3>
                        <button class="modal-x" data-close>&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="js-form-error mb-3 hidden rounded-md bg-red-50 p-2 text-sm text-red-700"></div>

                        <label class="label text-xs">Months</label>
                        <input type="number" form="form-buy-license-{{ $p['product']['id'] }}" name="months" min="1" max="24" value="12" class="js-months input w-28 !py-1 text-sm" data-product="{{ $p['product']['id'] }}">

                        <div class="mt-3 rounded-md bg-amber-50 p-3 text-sm text-amber-800">
                            🎉 Don’t miss our promotion — get started today!
                        </div>

                        @php $hasPro = collect($p['packs'])->pluck('slug')->contains('pro-pack'); @endphp
                        @if($hasPro)
                            <div class="mt-3 rounded-2xl border border-amber-300 bg-amber-50 p-3 text-amber-900 shadow-md">
                                <div class="font-semibold">Pre-order Pro Pack — 2000 DZD/year</div>
                                <div class="text-sm mt-1">Pre-order now for <strong>2000 DZD/year</strong> or buy later for <strong>5000 DZD/year</strong>.</div>
                            </div>
                        @endif

                        @foreach($p['packs'] as $pack)
                            @php
                                $isPro = ($pack['slug'] ?? '') === 'pro-pack';
                                $daily = ($pack['price'] ?? 0) / 30;
                            @endphp
                            <div class="mt-3 rounded-lg border border-slate-100 p-3">
                                <div class="flex items-center justify-between">
                                    <div class="font-medium">{{ $pack['name'] }}</div>
                                </div>

                                <div class="text-xs text-slate-500">
                                    Price / slot / month:
                                    <strong>{{ number_format($pack['price'] ?? 0) }} DZD</strong>
                                </div>

                                <label class="label mt-2 text-xs">Slots to buy</label>

                                <input
                                    type="number"
                                    form="form-buy-license-{{ $p['product']['id'] }}"
                                    name="packs[{{ $pack['id'] }}]"
                                    min="0"
                                    value="0"
                                    class="js-pack-qty input w-28 !py-1 text-sm"
                                    data-price="{{ $pack['price'] ?? 0 }}"
                                    data-daily="{{ number_format($daily, 2, '.', '') }}"
                                >
                            </div>
                        @endforeach

                        <div class="mt-3 rounded-md bg-slate-50 p-3 text-sm">
                            <strong>Total (months × Σ slots × price):</strong>
                            <span class="js-total-months-{{ $p['product']['id'] }}">0</span> DZD
                        </div>

                        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                            <label class="block text-sm font-medium text-gray-900 mb-2">
                                Payment Receipt (PDF / Image)
                            </label>

                            <!-- Payment info box -->
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-700 leading-relaxed">
                                <p class="font-semibold text-gray-800 mb-2">Payment Details</p>
                                
                                <div class="space-y-1">
                                    <p><span class="font-medium text-gray-800">BaridiMob:</span> 00799999000415292611</p>
                                    <p><span class="font-medium text-gray-800">Compte CCP:</span> 0004152926 11</p>
                                    <p><span class="font-medium text-gray-800">Name:</span> Mr BOUZNAD Walid</p>
                                    <p><span class="font-medium text-gray-800">Address:</span> Cite Beraidia, Heuraoua</p>
                                    <p><span class="font-medium text-gray-800">ZIP:</span> 16116 Heraoua</p>
                                </div>
                            </div>

                            <!-- Upload box -->
                            <div class="mt-4">
                                <input 
                                    form="form-buy-license-{{ $p['product']['id'] }}" 
                                    type="file" 
                                    name="receipt"
                                    accept="application/pdf,image/*"
                                    class="block w-full rounded-xl border border-gray-300 bg-white text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-blue-500 transition"
                                >
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="label">Comment (optional)</label>
                            <textarea form="form-buy-license-{{ $p['product']['id'] }}" name="comment" class="input h-24"></textarea>
                        </div>
                    </div>

                    <div class="modal-foot">
                        <form id="form-buy-license-{{ $p['product']['id'] }}" class="js-req-form" novalidate method="POST" action="{{ route('userreq.buyLicense') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $p['product']['id'] }}">
                            <button class="btn btn-primary">Send</button>
                            <button type="button" class="btn btn-outline" data-close>Cancel</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- BUY SLOTS modal --}}
            <div id="modal-buy-slots-{{ $p['product']['id'] }}" class="modal hidden">
                <div class="modal-backdrop" data-close></div>
                <div class="modal-card" data-mode="buyslots" data-days-left="{{ (int)($p['license']['days_left'] ?? 0) }}">
                    <div class="modal-head">
                        <h3 class="font-semibold">Buy slots — {{ $p['product']['name'] }}</h3>
                        <button class="modal-x" data-close>&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="js-form-error mb-3 hidden rounded-md bg-red-50 p-2 text-sm text-red-700"></div>

                        <div class="mb-2 text-sm text-slate-700">
                            Remaining time on your license:
                            <strong>{{ (int)($p['license']['days_left'] ?? 0) }}</strong> days
                        </div>

                        @php $hasPro = collect($p['packs'])->pluck('slug')->contains('pro-pack'); @endphp
                        @if($hasPro)
                            <div class="mt-3 rounded-2xl border border-amber-300 bg-amber-50 p-3 text-amber-900 shadow-md">
                                <div class="font-semibold">Pre-order Pro Pack — 2000 DZD/year</div>
                                <div class="text-sm mt-1">Pre-order now for <strong>2000 DZD/year</strong> or buy later for <strong>5000 DZD/year</strong>.</div>
                            </div>
                        @endif

                        @foreach($p['packs'] as $pack)
                            @php $isPro = ($pack['slug'] ?? '') === 'pro-pack'; $daily = ($pack['price'] ?? 0) / 30; @endphp
                            <div class="mt-3 rounded-lg border border-slate-100 p-3">
                                <div class="flex items-center justify-between">
                                    <div class="font-medium">{{ $pack['name'] }}</div>
                                </div>
                                <div class="text-xs text-slate-500">
                                    Price / slot / day: <strong>{{ number_format($daily,2) }} DZD</strong>
                                    <span class="ml-2 text-slate-400">(~{{ number_format($pack['price']) }} / month)</span>
                                </div>
                                <label class="label mt-2 text-xs">Additional slots</label>
                                <input
                                    type="number"
                                    form="form-buy-slots-{{ $p['product']['id'] }}"
                                    name="packs[{{ $pack['id'] }}]"
                                    min="0"
                                    value="0"
                                    class="js-pack-qty input w-28 !py-1 text-sm"
                                    data-daily="{{ number_format($daily, 2, '.', '') }}"
                                >
                            </div>
                        @endforeach

                        <div class="mt-3 rounded-md bg-slate-50 p-3 text-sm">
                            <strong>Total (days left × Σ daily × slots):</strong>
                            <span class="js-total-months-{{ $p['product']['id'] }}">0</span> DZD
                        </div>

                        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                            <label class="block text-sm font-medium text-gray-900 mb-2">
                                Payment Receipt (PDF / Image)
                            </label>

                            <!-- Payment info box -->
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-700 leading-relaxed">
                                <p class="font-semibold text-gray-800 mb-2">Payment Details</p>
                                
                                <div class="space-y-1">
                                    <p><span class="font-medium text-gray-800">BaridiMob:</span> 00799999000415292611</p>
                                    <p><span class="font-medium text-gray-800">Compte CCP:</span> 0004152926 11</p>
                                    <p><span class="font-medium text-gray-800">Name:</span> Mr BOUZNAD Walid</p>
                                    <p><span class="font-medium text-gray-800">Address:</span> Cite Beraidia, Heuraoua</p>
                                    <p><span class="font-medium text-gray-800">ZIP:</span> 16116 Heraoua</p>
                                </div>
                            </div>

                            <!-- Upload box -->
                            <div class="mt-4">
                                <input 
                                    form="form-buy-slots-{{ $p['product']['id'] }}" 
                                    type="file" 
                                    name="receipt"
                                    accept="application/pdf,image/*"
                                    class="block w-full rounded-xl border border-gray-300 bg-white text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-blue-500 transition"
                                >
                            </div>
                        </div>


                        <div class="mt-3">
                            <label class="label">Comment (optional)</label>
                            <textarea form="form-buy-slots-{{ $p['product']['id'] }}" name="comment" class="input h-24"></textarea>
                        </div>
                    </div>
                    <div class="modal-foot">
                        <form id="form-buy-slots-{{ $p['product']['id'] }}" class="js-req-form" novalidate method="POST" action="{{ route('userreq.buySlots') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $p['product']['id'] }}">
                            <button class="btn btn-primary">Send</button>
                            <button type="button" class="btn btn-outline" data-close>Cancel</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- EXTEND modal --}}
            <div id="modal-extend-{{ $p['product']['id'] }}" class="modal hidden">
                <div class="modal-backdrop" data-close></div>
                <div class="modal-card" data-mode="extend" data-days-left="{{ (int)($p['license']['days_left'] ?? 0) }}">
                    <div class="modal-head">
                        <h3 class="font-semibold">Extend license — {{ $p['product']['name'] }}</h3>
                        <button class="modal-x" data-close>&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="js-form-error mb-3 hidden rounded-md bg-red-50 p-2 text-sm text-red-700"></div>

                        <div class="mb-4 rounded-lg bg-slate-50 p-3">
                            <div class="mb-2 text-sm">
                                <strong>Period remaining:</strong> {{ (int)($p['license']['days_left'] ?? 0) }} days
                            </div>

                            <div class="text-sm">
                                <div class="mb-1 font-medium">Current slots</div>
                                <ul class="ml-5 list-disc">
                                    @foreach($p['pack_summaries'] as $ps)
                                        @php
                                            $row = collect($p['packs'])->firstWhere('id', $ps['id']);
                                            $priceForPack = is_array($row) ? ($row['price'] ?? 0) : ($row->price ?? 0);
                                        @endphp
                                        <li>{{ $ps['name'] }} — {{ $ps['total'] }} slots @ {{ number_format($priceForPack) }} DZD / month</li>
                                    @endforeach
                                </ul>
                            </div>

                            @php
                                $totalPaid = (int)($p['license']['total_paid_dzd'] ?? 0);
                                $byId   = collect($p['pack_summaries'])->mapWithKeys(fn($ps) => [$ps['id'] => (int)($ps['total'] ?? 0)]);
                                $prices = collect($p['packs'])->mapWithKeys(fn($pk) => [$pk['id'] => (int)($pk['price'] ?? 0)]);
                                $monthlyNow = $byId->reduce(fn($acc,$cnt,$pid) => $acc + $cnt * ($prices[$pid] ?? 0), 0);
                                $yearlyNow  = $monthlyNow * 12;
                            @endphp
                            <div class="space-y-0.5 text-sm">
                                <div><strong>Total paid so far:</strong> {{ number_format($totalPaid) }} DZD</div>
                                <div><strong>Current license price:</strong> {{ number_format($monthlyNow) }} DZD / month
                                    <span class="ml-2 text-slate-500">({{ number_format($yearlyNow) }} / year)</span>
                                </div>
                            </div>
                        </div>

                        <label class="label text-xs">Months</label>
                        <input type="number" form="form-extend-{{ $p['product']['id'] }}" name="months" min="1" max="24" value="12" class="js-months input w-28 !py-1 text-sm" data-product="{{ $p['product']['id'] }}">

                        <div class="mt-4">
                            <div class="mb-2 font-medium">Desired slots (after extend)</div>
                            @php $hasPro = collect($p['packs'])->pluck('slug')->contains('pro-pack'); @endphp
                            @if($hasPro)
                                <div class="mt-3 rounded-2xl border border-amber-300 bg-amber-50 p-3 text-amber-900 shadow-md">
                                    <div class="font-semibold">Pre-order Pro Pack — 2000 DZD/year</div>
                                    <div class="text-sm mt-1">Pre-order now for <strong>2000 DZD/year</strong> or buy later for <strong>5000 DZD/year</strong>.</div>
                                </div>
                            @endif

                            @foreach($p['packs'] as $pack)
                                @php
                                    $isPro = ($pack['slug'] ?? '') === 'pro-pack';
                                    $daily = ($pack['price'] ?? 0) / 30;
                                    $byId = collect($p['pack_summaries'])->mapWithKeys(fn($ps) => [$ps['id'] => $ps]);
                                @endphp
                                <div class="mb-3 rounded-lg border border-slate-100 p-3">
                                    <div class="flex items-center justify-between">
                                        <div class="font-medium">{{ $pack['name'] }}</div>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Price / slot: <strong>{{ number_format($pack['price']) }} DZD / month</strong>
                                        <span class="ml-2">(~{{ number_format($daily,2) }} DZD / day)</span>
                                    </div>
                                    <label class="label mt-2 text-xs">Desired slots</label>
                                    <input
                                        type="number"
                                        form="form-extend-{{ $p['product']['id'] }}"
                                        name="packs[{{ $pack['id'] }}]"
                                        min="0"
                                        value="{{ $byId[$pack['id']]['total'] ?? 0 }}"
                                        class="js-pack-qty input w-28 !py-1 text-sm"
                                        data-price="{{ (int)$pack['price'] }}"
                                        data-daily="{{ number_format($daily, 2, '.', '') }}"
                                        data-current="{{ $byId[$pack['id']]['total'] ?? 0 }}"
                                    >
                                    <script type="application/json" class="js-pack-slots" data-pack-id="{{ $pack['id'] }}">
                                        {!! json_encode($byId[$pack['id']]['slots'] ?? []) !!}
                                    </script>

                                    <div class="js-decrease-container mt-2 hidden" data-pack="{{ $pack['id'] }}">
                                        <div class="mb-1 text-xs text-slate-600">
                                            You decreased this pack. Choose which slot(s) to delete:
                                        </div>
                                        <div class="js-decrease-picks space-y-1"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3 rounded-md bg-slate-50 p-3 text-sm">
                            <div class="mb-1 font-medium">When should the change apply?</div>
                            <label class="mr-6 inline-flex items-center gap-2">
                                <input type="radio" name="apply_mode" value="now" form="form-extend-{{ $p['product']['id'] }}" checked>
                                <span>Apply now</span>
                            </label>
                            <label class="inline-flex items-center gap-2">
                                <input type="radio" name="apply_mode" value="on_expiry" form="form-extend-{{ $p['product']['id'] }}">
                                <span>Apply when my license expires</span>
                            </label>
                        </div>

                        <div class="mt-3 rounded-md bg-slate-50 p-3 text-sm">
                            <strong>Total (months × monthly + remaining days × daily):</strong>
                            <span class="js-total-months-{{ $p['product']['id'] }}">0</span> DZD
                        </div>

                        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                            <label class="block text-sm font-medium text-gray-900 mb-2">
                                Payment Receipt (PDF / Image)
                            </label>

                            <!-- Payment info box -->
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-700 leading-relaxed">
                                <p class="font-semibold text-gray-800 mb-2">Payment Details</p>
                                
                                <div class="space-y-1">
                                    <p><span class="font-medium text-gray-800">BaridiMob:</span> 00799999000415292611</p>
                                    <p><span class="font-medium text-gray-800">Compte CCP:</span> 0004152926 11</p>
                                    <p><span class="font-medium text-gray-800">Name:</span> Mr BOUZNAD Walid</p>
                                    <p><span class="font-medium text-gray-800">Address:</span> Cite Beraidia, Heuraoua</p>
                                    <p><span class="font-medium text-gray-800">ZIP:</span> 16116 Heraoua</p>
                                </div>
                            </div>

                            <!-- Upload box -->
                            <div class="mt-4">
                                <input 
                                    form="form-extend-{{ $p['product']['id'] }}" 
                                    type="file" 
                                    name="receipt"
                                    accept="application/pdf,image/*"
                                    class="block w-full rounded-xl border border-gray-300 bg-white text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-blue-500 transition"
                                >
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="label">Comment (optional)</label>
                            <textarea form="form-extend-{{ $p['product']['id'] }}" name="comment" class="input h-24"></textarea>
                        </div>
                    </div>
                    <div class="modal-foot">
                        <form id="form-extend-{{ $p['product']['id'] }}" method="POST" class="js-req-form" novalidate action="{{ route('userreq.extend') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $p['product']['id'] }}">
                            <button class="btn btn-outline">Send</button>
                            <button type="button" class="btn btn-outline" data-close>Cancel</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- RENEW modal --}}
            <div id="modal-renew-{{ $p['product']['id'] }}" class="modal hidden">
                <div class="modal-backdrop" data-close></div>
                <div class="modal-card" data-mode="renew">
                    <div class="modal-head">
                        <h3 class="font-semibold">Renew license — {{ $p['product']['name'] }}</h3>
                        <button class="modal-x" data-close>&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="js-form-error mb-3 hidden rounded-md bg-red-50 p-2 text-sm text-red-700"></div>

                        <div class="mb-4 rounded-lg bg-slate-50 p-3">
                            <div class="mb-2 text-sm">
                                <strong>Period remaining:</strong> {{ (int)($p['license']['days_left'] ?? 0) }} days
                            </div>

                            <div class="text-sm">
                                <div class="mb-1 font-medium">Current slots</div>
                                <ul class="ml-5 list-disc">
                                    @foreach($p['pack_summaries'] as $ps)
                                        @php
                                            $row = collect($p['packs'])->firstWhere('id', $ps['id']);
                                            $priceForPack = is_array($row) ? ($row['price'] ?? 0) : ($row->price ?? 0);
                                        @endphp
                                        <li>{{ $ps['name'] }} — {{ $ps['total'] }} slots @ {{ number_format($priceForPack) }} DZD / month</li>
                                    @endforeach
                                </ul>
                            </div>

                            @php
                                $totalPaid = (int)($p['license']['total_paid_dzd'] ?? 0);
                                $byId   = collect($p['pack_summaries'])->mapWithKeys(fn($ps) => [$ps['id'] => (int)($ps['total'] ?? 0)]);
                                $prices = collect($p['packs'])->mapWithKeys(fn($pk) => [$pk['id'] => (int)($pk['price'] ?? 0)]);
                                $monthlyNow = $byId->reduce(fn($acc,$cnt,$pid) => $acc + $cnt * ($prices[$pid] ?? 0), 0);
                                $yearlyNow  = $monthlyNow * 12;
                            @endphp
                            <div class="space-y-0.5 text-sm">
                                <div><strong>Total paid so far:</strong> {{ number_format($totalPaid) }} DZD</div>
                                <div><strong>Current license price:</strong> {{ number_format($monthlyNow) }} DZD / month
                                    <span class="ml-2 text-slate-500">({{ number_format($yearlyNow) }} / year)</span>
                                </div>
                            </div>
                        </div>

                        <label class="label text-xs">Months</label>
                        <input type="number" form="form-renew-{{ $p['product']['id'] }}" name="months" min="1" max="24" value="12" class="js-months input w-28 !py-1 text-sm" data-product="{{ $p['product']['id'] }}">

                        <div class="mt-4">
                            <div class="mb-2 font-medium">Desired slots (after renew)</div>
                            @php $hasPro = collect($p['packs'])->pluck('slug')->contains('pro-pack'); @endphp
                            @if($hasPro)
                                <div class="mt-3 rounded-2xl border border-amber-300 bg-amber-50 p-3 text-amber-900 shadow-md">
                                    <div class="font-semibold">Pre-order Pro Pack — 2000 DZD/year</div>
                                    <div class="text-sm mt-1">Pre-order now for <strong>2000 DZD/year</strong> or buy later for <strong>5000 DZD/year</strong>.</div>
                                </div>
                            @endif

                            @foreach($p['packs'] as $pack)
                                @php
                                    $isPro = ($pack['slug'] ?? '') === 'pro-pack';
                                    $byId = collect($p['pack_summaries'])->mapWithKeys(fn($ps) => [$ps['id'] => $ps]);
                                @endphp
                                <div class="mb-3 rounded-lg border border-slate-100 p-3">
                                    <div class="flex items-center justify-between">
                                        <div class="font-medium">{{ $pack['name'] }}</div>
                                    </div>
                                    <div class="text-xs text-slate-500">Price / slot / month: <strong>{{ number_format($pack['price']) }} DZD</strong></div>
                                    <label class="label mt-2 text-xs">Desired slots</label>
                                    <input
                                        type="number"
                                        form="form-renew-{{ $p['product']['id'] }}"
                                        name="packs[{{ $pack['id'] }}]"
                                        min="0"
                                        value="{{ $byId[$pack['id']]['total'] ?? 0 }}"
                                        class="js-pack-qty input w-28 !py-1 text-sm"
                                        data-price="{{ (int)$pack['price'] }}"
                                        data-current="{{ $byId[$pack['id']]['total'] ?? 0 }}"
                                    >
                                    <script type="application/json" class="js-pack-slots" data-pack-id="{{ $pack['id'] }}">
                                        {!! json_encode($p['pack_summaries'][array_search($pack['id'], array_column($p['pack_summaries'],'id'))]['slots'] ?? []) !!}
                                    </script>
                                </div>
                                <div class="js-decrease-container mt-2 hidden" data-pack="{{ $pack['id'] }}">
                                    <div class="mb-1 text-xs text-slate-600">You decreased this pack. Choose which slot(s) to delete:</div>
                                    <div class="js-decrease-picks space-y-1"></div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3 rounded-md bg-slate-50 p-3 text-sm">
                            <strong>Total (months × Σ desired_slots × price):</strong>
                            <span class="js-total-months-{{ $p['product']['id'] }}">0</span> DZD
                        </div>

                        <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                            <label class="block text-sm font-medium text-gray-900 mb-2">
                                Payment Receipt (PDF / Image)
                            </label>

                            <!-- Payment info box -->
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-700 leading-relaxed">
                                <p class="font-semibold text-gray-800 mb-2">Payment Details</p>
                                
                                <div class="space-y-1">
                                    <p><span class="font-medium text-gray-800">BaridiMob:</span> 00799999000415292611</p>
                                    <p><span class="font-medium text-gray-800">Compte CCP:</span> 0004152926 11</p>
                                    <p><span class="font-medium text-gray-800">Name:</span> Mr BOUZNAD Walid</p>
                                    <p><span class="font-medium text-gray-800">Address:</span> Cite Beraidia, Heuraoua</p>
                                    <p><span class="font-medium text-gray-800">ZIP:</span> 16116 Heraoua</p>
                                </div>
                            </div>

                            <!-- Upload box -->
                            <div class="mt-4">
                                <input 
                                    form="form-renew-{{ $p['product']['id'] }}" 
                                    type="file" 
                                    name="receipt"
                                    accept="application/pdf,image/*"
                                    class="block w-full rounded-xl border border-gray-300 bg-white text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-blue-500 transition"
                                >
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="label">Comment (optional)</label>
                            <textarea form="form-renew-{{ $p['product']['id'] }}" name="comment" class="input h-24"></textarea>
                        </div>
                    </div>

                    <div class="modal-foot">
                        <form id="form-renew-{{ $p['product']['id'] }}" method="POST" class="js-req-form" novalidate action="{{ route('userreq.renew') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $p['product']['id'] }}">
                            <button class="btn btn-dark">Send</button>
                            <button type="button" class="btn btn-outline" data-close>Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Master Key submission --}}
    <div class="card mt-10 p-5">
        <h2 class="text-lg font-semibold">Have a Master Key?</h2>
        <p class="mt-1 text-sm text-slate-600">
            Paste the master key you received to request a free slot from its owner. You can cancel while it’s pending.
        </p>
        <form id="form-masterkey" class="mt-3 flex flex-wrap items-end gap-3" method="POST" action="{{ route('share.submitKey') }}">
            @csrf
            <input id="input-masterkey-token" type="text" name="token" placeholder="Paste master key here" class="input w-full text-sm sm:w-96">
            <button class="btn btn-primary">Send request</button>
        </form>

        <!-- client-side error box for master key form -->
        <div id="form-masterkey-error" class="js-form-error hidden mt-2 rounded-md bg-red-50 p-2 text-sm text-red-700"></div>

        @if($outgoing->count())
            <div class="mt-5 overflow-hidden rounded-lg border">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-700">
                            <tr>
                                <th class="border-b p-2 text-left">Owner</th>
                                <th class="border-b p-2 text-left">Product</th>
                                <th class="border-b p-2 text-left">Pack</th>
                                <th class="border-b p-2 text-left">Created</th>
                                <th class="border-b p-2 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($outgoing as $sr)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="p-2">{{ $sr->shareKey->owner->fullname }} <span class="text-xs text-slate-500">({{ $sr->shareKey->owner->email }})</span></td>
                                    <td class="p-2">{{ $sr->shareKey->pack->product->name ?? '—' }}</td>
                                    <td class="p-2">{{ $sr->shareKey->pack->name }}</td>
                                    <td class="p-2">{{ $sr->created_at?->format('Y-m-d H:i') }}</td>
                                    <td class="p-2">
                                        <form method="POST" action="{{ route('share.cancel', $sr) }}">
                                            @csrf
                                            <button class="btn btn-outline">Cancel</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- Slots --}}
    <div class="mt-10">
        <h2 class="text-lg font-semibold">Your Slots</h2>

        {{-- product filter --}}
        <div class="mt-3 flex flex-wrap gap-2">
            @php $activeProduct = $productFilter ?? 'all'; @endphp
            <a href="{{ route('dashboard', ['product'=>'all']) }}" class="chip {{ $activeProduct==='all' ? 'chip-active' : '' }}">All Products</a>
            @foreach($allProducts as $prod)
                <a href="{{ route('dashboard', ['product'=>$prod->id]) }}" class="chip {{ (string)$activeProduct===(string)$prod->id ? 'chip-active' : '' }}">{{ $prod->name }}</a>
            @endforeach
        </div>

        {{-- pack filter --}}
        @if($activeProduct !== 'all')
            @php $selProduct = $allProducts->firstWhere('id', (int)$activeProduct); @endphp
            @if($selProduct && $selProduct->packs->count())
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('dashboard', ['product'=>$selProduct->id]) }}" class="chip {{ empty($packFilter) ? 'chip-active' : '' }}">All Packs</a>
                    @foreach($selProduct->packs as $pk)
                        <a href="{{ route('dashboard', ['product'=>$selProduct->id,'pack'=>$pk->id]) }}" class="chip {{ (string)$packFilter===(string)$pk->id ? 'chip-active' : '' }}">{{ $pk->name }}</a>
                    @endforeach
                </div>
            @endif
        @endif

        {{-- table --}}
        <div class="mt-4 overflow-hidden rounded-xl border bg-white">
            <div class="max-w-full overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="border-b p-2 text-left">ID</th>
                            <th class="border-b p-2 text-left">License #</th>
                            <th class="border-b p-2 text-left">Product</th>
                            <th class="border-b p-2 text-left">Pack</th>
                            <th class="border-b p-2 text-left">Owner</th>
                            <th class="border-b p-2 text-left">Assignee</th>
                            <th class="border-b p-2 text-left">Status</th>
                            <th class="border-b p-2 text-left">Device</th>
                            <th class="border-b p-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($slots as $slot)
                            <tr class="hover:bg-slate-50/60">
                                <td class="p-2">{{ $slot->id }}</td>
                                <td class="p-2">{{ $slot->license->license_no ?? '—' }}</td>
                                <td class="p-2">{{ $slot->pack->product->name ?? '—' }}</td>
                                <td class="p-2">{{ $slot->pack->name }}</td>
                                <td class="p-2">{{ $slot->owner?->fullname ?? '—' }}</td>
                                <td class="p-2">
                                    @if($slot->assignee)
                                        {{ $slot->assignee->fullname }} <span class="text-xs text-slate-500">({{ $slot->assignee->email }})</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="p-2">
                                    <span class="rounded px-2 py-0.5 text-xs
                                        @if($slot->status->value === 'free') bg-green-50 text-green-700 border border-green-200
                                        @elseif($slot->status->value === 'assigned') bg-blue-50 text-blue-700 border border-blue-200
                                        @elseif($slot->status->value === 'active') bg-purple-50 text-purple-700 border border-purple-200
                                        @else bg-slate-100 text-slate-600 border border-slate-200 @endif">
                                        {{ $slot->status->value }}
                                    </span>
                                </td>
                                <td class="p-2">
                                    @if($slot->device) {{ $slot->device->machine_name ?? '—' }} @else — @endif
                                </td>
                                <td class="p-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if($slot->owner_user_id === auth()->id())
                                            @if($slot->status->value === 'blocked')
                                                <span class="text-xs text-slate-500">Actions disabled — license expired</span>
                                            @else
                                                @if($slot->status->value === 'free')
                                                    <button data-open="#modal-assign-{{ $slot->id }}" class="btn btn-primary">Assign</button>
                                                @endif
                                                @if(in_array($slot->status->value, ['assigned','active'], true))
                                                    <form method="POST" action="{{ route('share.revokeSlot', $slot) }}">
                                                        @csrf
                                                        <button class="btn btn-outline">Revoke</button>
                                                    </form>
                                                @endif
                                            @endif
                                        @else
                                            @if($slot->status->value === 'active')
                                                @if(($slot->my_pc_pending_count ?? 0) > 0)
                                                    <form method="POST" action="{{ route('pcchange.cancel', $slot) }}">
                                                        @csrf
                                                        <button class="btn btn-outline">Cancel Request</button>
                                                    </form>
                                                    <div class="mt-1 text-xs text-amber-700">PC change request is pending owner approval.</div>
                                                @else
                                                    <form method="POST" action="{{ route('pcchange.request', $slot) }}">
                                                        @csrf
                                                        <button class="btn btn-outline">Change PC</button>
                                                    </form>
                                                @endif
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            {{-- ASSIGN modal --}}
                            <div id="modal-assign-{{ $slot->id }}" class="modal hidden">
                                <div class="modal-backdrop" data-close></div>
                                <div class="modal-card">
                                    <div class="modal-head">
                                        <h3 class="font-semibold">Assign slot #{{ $slot->id }} — {{ $slot->pack->name }}</h3>
                                        <button class="modal-x" data-close>&times;</button>
                                    </div>
                                    <div class="modal-body space-y-4">
                                        <div class="rounded-lg border border-slate-100 p-3">
                                            <div class="mb-1 font-medium">Assign to me</div>
                                            <p class="mb-2 text-sm text-slate-600">This will reserve the slot for your account.</p>
                                            <form method="POST" action="{{ route('share.assignMe', $slot) }}">
                                                @csrf
                                                <button class="btn btn-primary">Assign to me</button>
                                            </form>
                                        </div>

                                        <div class="rounded-lg border border-slate-100 p-3">
                                            <div class="mb-1 font-medium">Share with another user</div>
                                            <p class="mb-2 text-sm text-slate-600">
                                                Copy the master key for <strong>{{ $slot->pack->name }}</strong> and send it to the recipient.
                                                They’ll submit it and you can approve.
                                            </p>
                                            <div class="text-sm">
                                                Master key:
                                                @php $mk = $ownerKeys[$slot->pack_id] ?? null; @endphp
                                                @if($mk)
                                                    <button type="button" class="font-mono text-blue-700 underline decoration-dotted" title="Copy" data-copy="{{ $mk }}">
                                                        {{ $mk }}
                                                    </button>
                                                @else
                                                    <span class="font-mono text-slate-400">—</span>
                                                @endif
                                            </div>
                                            <p class="mt-2 text-xs text-slate-500">The master key is tied to this pack and your account.</p>
                                        </div>
                                    </div>
                                    <div class="modal-foot">
                                        <button type="button" class="btn btn-outline" data-close>Close</button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr><td class="p-4 text-center text-slate-500" colspan="9">No slots yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Incoming share requests --}}
    <div class="card mt-10 p-5">
        <h2 class="text-lg font-semibold">Incoming Slot Requests</h2>
        @if($incoming->count())
            <div class="mt-3 overflow-hidden rounded-lg border">
                <div class="max-w-full overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-700">
                            <tr>
                                <th class="border-b p-2 text-left">Requester</th>
                                <th class="border-b p-2 text-left">Product</th>
                                <th class="border-b p-2 text-left">Pack</th>
                                <th class="border-b p-2 text-left">Created</th>
                                <th class="border-b p-2 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($incoming as $sr)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="p-2">{{ $sr->requester->username }} <span class="text-xs text-slate-500">({{ $sr->requester->email }})</span></td>
                                    <td class="p-2">{{ $sr->shareKey->pack->product->name ?? '—' }}</td>
                                    <td class="p-2">{{ $sr->shareKey->pack->name }}</td>
                                    <td class="p-2">{{ $sr->created_at?->format('Y-m-d H:i') }}</td>
                                    <td class="p-2">
                                        <div class="flex items-center gap-2">
                                            <form method="POST" action="{{ route('share.approve', $sr) }}">
                                                @csrf
                                                <button class="btn btn-primary">Approve</button>
                                            </form>
                                            <button class="btn btn-outline" data-reject-url="{{ route('share.reject', $sr) }}">Reject</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <p class="mt-2 text-sm text-slate-600">No incoming requests.</p>
        @endif
    </div>

    {{-- PC change requests to approve --}}
    @if($pcIncoming->count())
    <div class="card mt-10 p-5">
        <h2 class="text-lg font-semibold">PC change requests (pending)</h2>
        <div class="mt-3 overflow-hidden rounded-lg border">
            <div class="max-w-full overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="border-b p-2 text-left">When</th>
                            <th class="border-b p-2 text-left">Requester</th>
                            <th class="border-b p-2 text-left">Slot</th>
                            <th class="border-b p-2 text-left">License #</th>
                            <th class="border-b p-2 text-left">Old Device</th>
                            <th class="border-b p-2 text-left">Old MAC</th>
                            <th class="border-b p-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pcIncoming as $pc)
                            <tr class="hover:bg-slate-50/60">
                                <td class="p-2">{{ $pc->created_at?->format('Y-m-d H:i') }}</td>
                                <td class="p-2">{{ optional($pc->requester)->email ?? '—' }}</td>
                                <td class="p-2">#{{ $pc->slot_id }}</td>
                                <td class="p-2">{{ optional($pc->slot->license)->license_no ?? '—' }}</td>
                                <td class="p-2">{{ optional(optional($pc->slot)->device)->machine_name ?: ($pc->old_device_name ?? '—') }}</td>
                                <td class="p-2"><span class="font-mono text-xs">{{ $pc->old_primary_mac ?? '—' }}</span></td>
                                <td class="p-2">
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('pcchange.approve', $pc) }}">
                                            @csrf
                                            <button class="btn btn-primary">Approve</button>
                                        </form>
                                        <button class="btn btn-outline" data-reject-url="{{ route('pcchange.reject', $pc) }}">Reject</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

</div>

{{-- Keep JS logic exactly as-is (just presentational changes above) --}}
<script>
/* (unchanged) */
document.addEventListener('DOMContentLoaded', () => {
  function formatInt(n){ return new Intl.NumberFormat().format(Math.round(+n || 0)); }
  function closeAllModals(){ document.querySelectorAll('.modal').forEach(m => m.classList.add('hidden')); }
  function inForm(form, selector) {
    const inside = Array.from(form.querySelectorAll(selector));
    const outside = form.id ? Array.from(document.querySelectorAll(`${selector}[form="${form.id}"]`)) : [];
    return Array.from(new Set([...inside, ...outside]));
  }
  function oneInForm(form, selector){ return inForm(form, selector)[0] || null; }
  function recalcTotal(card){
    if (!card) return;
    const mode      = (card.dataset.mode || '').toLowerCase();
    const daysLeft  = parseInt(card.dataset.daysLeft || '0', 10);
    const monthsInp = card.querySelector('.js-months');
    const months    = monthsInp ? parseInt(monthsInp.value || '0', 10) : 0;
    const productId = monthsInp ? (monthsInp.dataset.product || '') : (card.querySelector('[data-product]')?.dataset.product || '');
    const totalEl   = productId
      ? (card.querySelector(`.js-total-months-${productId}`) || card.querySelector('[class*="js-total-"]'))
      : card.querySelector('[class*="js-total-"]');
    if (!totalEl) return;
    let perMonth = 0, perDay = 0;
    card.querySelectorAll('.js-pack-qty').forEach(inp => {
      const qty = parseInt(inp.value || '0', 10);
      const monthP = parseFloat(inp.dataset.price || '0');
      const dayP   = parseFloat(inp.dataset.daily || (monthP/30));
      if (qty > 0){ perMonth += monthP * qty; perDay += dayP * qty; }
    });
    let total = 0;
    switch ((mode)) {
      case 'extend': total = Math.max(0, months) * perMonth + Math.max(0, daysLeft) * perDay; break;
      case 'buyslots': total = Math.max(0, daysLeft) * perDay; break;
      case 'buylicense':
      case 'renew':
      default: total = Math.max(0, months) * perMonth; break;
    }
    totalEl.textContent = formatInt(total);
    // hide/show file inputs inside this modal-card if total === 0
    try {
        const fInputs = card.querySelectorAll('input[type="file"]');
        fInputs.forEach(fi => {
            const container = fi.closest('div') || fi.parentElement;
            if (container) container.style.display = total === 0 ? 'none' : '';
        });
    } catch(e){}
  }
  document.body.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-open]');
    if (opener) {
      const sel = opener.getAttribute('data-open');
      const modal = document.querySelector(sel);
      if (modal) {
        modal.classList.remove('hidden');
        const card = modal.querySelector('.modal-card');
        setTimeout(() => recalcTotal(card), 30);
        updateDecreasePickers(card);
      }
      return;
    }
    if (e.target.matches('[data-close]') || e.target.classList.contains('modal-backdrop')) {
      const m = e.target.closest('.modal'); if (m) m.classList.add('hidden'); return;
    }
  });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAllModals(); });
  document.body.addEventListener('input', (e) => {
    const qty = e.target.closest('.js-pack-qty');
    const mnt = e.target.closest('.js-months');
    if (qty) { const card = qty.closest('.modal-card'); recalcTotal(card); updateDecreasePickers(card, qty); }
    else if (mnt) { const card = mnt.closest('.modal-card'); recalcTotal(card); }
  });
  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) { return navigator.clipboard.writeText(text); }
    return new Promise((resolve, reject) => {
      try { const ta = document.createElement('textarea'); ta.value = text; ta.style.position='fixed'; ta.style.left='-9999px'; ta.style.top='-9999px'; document.body.appendChild(ta); ta.focus(); ta.select(); const ok = document.execCommand('copy'); document.body.removeChild(ta); ok ? resolve() : reject(new Error('execCommand failed')); } catch(e){ reject(e); }
    });
  }
  document.body.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-copy]'); if (!btn) return;
    const text = btn.getAttribute('data-copy') || '';
    copyText(text).then(() => {
      btn.classList.add('text-green-700'); const orig = btn.textContent; btn.textContent = 'Copied!';
      setTimeout(() => { btn.textContent = orig; btn.classList.remove('text-green-700'); }, 1200);
    }).catch(() => {
      btn.classList.add('text-red-700'); const orig = btn.textContent; btn.textContent = 'Copy failed';
      setTimeout(() => { btn.textContent = orig; btn.classList.remove('text-red-700'); }, 1200);
    });
  });
    document.body.addEventListener('submit', (e) => {
        const form = e.target.closest('.js-req-form'); if (!form) return;
        const modal = form.closest('.modal'); const card = modal ? modal.querySelector('.modal-card') : null;
        const errorBox = card ? card.querySelector('.js-form-error') : null;
        const monthsInput = oneInForm(form, '.js-months'); const fileInputs = inForm(form, 'input[type="file"]');
        const qtyInputs   = card ? Array.from(card.querySelectorAll('.js-pack-qty')) : [];
        const hasReceipt  = fileInputs.some(fi => fi.files && fi.files.length > 0);
        const months      = monthsInput ? parseInt(monthsInput.value || '0', 10) : null;
        let totalSlots = 0; qtyInputs.forEach(inp => { totalSlots += Math.max(0, parseInt(inp.value || '0', 10)); });
        const url  = (form.getAttribute('action') || '').toLowerCase();
        const isBuyLicense = url.endsWith('/buy-license') || /userreq\.buylicense$/.test(url);
        const isRenew      = url.endsWith('/renew')       || /userreq\.renew$/.test(url);
        const isExtend     = url.endsWith('/extend')      || /userreq\.extend$/.test(url);
        const isBuySlots   = url.endsWith('/buy-slots')   || /userreq\.buyslots$/.test(url);

        // read displayed total money (remove non-digits)
        let totalMoney = 0;
        const productId = monthsInput ? (monthsInput.dataset.product || '') : (card ? card.querySelector('[data-product]')?.dataset.product : '');
        const totalEl = productId ? (card.querySelector(`.js-total-months-${productId}`) || card.querySelector('[class*="js-total-"]')) : card.querySelector('[class*="js-total-"]');
        if (totalEl) {
            const digits = (totalEl.textContent || '').replace(/[^\d]/g,'');
            totalMoney = digits ? parseInt(digits, 10) : 0;
        }

        // hide/show file inputs depend on money
        if (card) {
            card.querySelectorAll('input[type="file"]').forEach(fi => {
            const container = fi.closest('div') || fi.parentElement;
            if (container) container.style.display = totalMoney === 0 ? 'none' : '';
            });
        }

        let message = null;
        if ((isBuyLicense || isRenew || isExtend)) {
            if (!months || months < 1) message = 'Please enter a valid number of months.';
            else if (totalSlots < 1)   message = 'You must select at least 1 slot.';
            else if (totalMoney > 0 && !hasReceipt) message = 'You must attach a payment receipt (PDF/Image).';
        } else if (isBuySlots) {
            if (totalSlots < 1) message = 'You must select at least 1 additional slot.';
            else if (totalMoney > 0 && !hasReceipt) message = 'You must attach a payment receipt (PDF/Image).';
        }
        if (message) {
            e.preventDefault();
            if (errorBox) { errorBox.textContent = message; errorBox.classList.remove('hidden'); errorBox.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); }
            return;
        }
        if (errorBox) { errorBox.classList.add('hidden'); errorBox.textContent = ''; }
    }, true);
});
document.addEventListener('click', (e) => {
  const btn = e.target.closest('[data-reject-url]'); if (!btn) return;
  e.preventDefault(); const url = btn.getAttribute('data-reject-url'); const m = document.getElementById('reject-modal'); const f = document.getElementById('reject-form'); if (f) f.setAttribute('action', url); if (m) m.classList.remove('hidden');
});
document.addEventListener('click', (e) => {
  if (e.target.matches('[data-close]') || e.target.classList.contains('modal-backdrop')) {
    const m = document.getElementById('reject-modal'); if (m) m.classList.add('hidden');
  }
});
function updateDecreasePickers(card, changedInp = null){
  if (!card) return;
  const packIdsToUpdate = new Set();
  if (changedInp) { const m = changedInp.name.match(/packs\[(\d+)\]/); if (m) packIdsToUpdate.add(m[1]); }
  else { card.querySelectorAll('.js-pack-qty').forEach(inp => { const m = inp.name.match(/packs\[(\d+)\]/); if (m) packIdsToUpdate.add(m[1]); }); }
  packIdsToUpdate.forEach(packId => {
    const inp = card.querySelector(`.js-pack-qty[name="packs[${packId}]"]`); if (!inp) return;
    const cur  = parseInt(inp.getAttribute('data-current') || '0', 10);
    const want = parseInt(inp.value || '0', 10);
    const diff = cur - want;
    const box  = card.querySelector(`.js-decrease-container[data-pack="${packId}"]`); if (!box) return;
    const picks = box.querySelector('.js-decrease-picks');
    const prevSelected = Array.from(picks?.querySelectorAll('select') || []).map(sel => sel.value).filter(v => v);
    const script = card.querySelector(`.js-pack-slots[data-pack-id="${packId}"]`);
    let slots = []; try { slots = script ? JSON.parse(script.textContent || '[]') : []; } catch(e){ slots = []; }
    function optionLabel(s) {
      const who = s.assignee_username ? ` — assignee: ${s.assignee_username}${s.assignee_email ? ' ('+s.assignee_email+')' : ''}` : '';
      const dev = s.device ? ` — device: ${s.device}` : '';
      const st  = s.prev_status || s.status;
      return `#${s.id} — ${st}${who}${dev}`;
    }
    if (diff > 0){
      const formEl = card.querySelector('.modal-foot form'); const formId = formEl && formEl.id ? formEl.id : null;
      picks.innerHTML = '';
      for (let i=0; i<diff; i++){
        const sel = document.createElement('select');
        sel.name = `delete_slot_ids[${packId}][]`; if (formId) sel.setAttribute('form', formId);
        sel.className = 'border rounded px-2 py-1 text-sm w-full';
        const opt0 = document.createElement('option'); opt0.value = ''; opt0.textContent = `Select slot to delete (${i+1}/${diff})`; sel.appendChild(opt0);
        slots.forEach(s => { const o = document.createElement('option'); o.value = s.id; o.textContent = optionLabel(s); sel.appendChild(o); });
        if (prevSelected[i]) { sel.value = prevSelected[i]; }
        picks.appendChild(sel);
      }
      box.classList.remove('hidden');
    } else {
      box.classList.add('hidden'); const picks = box.querySelector('.js-decrease-picks'); if (picks) picks.innerHTML = '';
    }
  });
}
/* Master Key client-side validation */
(function(){
  const form = document.getElementById('form-masterkey');
  const input = document.getElementById('input-masterkey-token');
  const errBox = document.getElementById('form-masterkey-error');

  if (!form || !input || !errBox) return;

  form.addEventListener('submit', function(ev){
    // clear previous
    errBox.textContent = '';
    errBox.classList.add('hidden');

    const val = (input.value || '').trim();
    // server expects min:10 — mirror that client-side
    if (!val || val.length < 10) {
      ev.preventDefault();
      errBox.textContent = 'Please paste a valid master key (at least 10 characters).';
      errBox.classList.remove('hidden');
      errBox.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
      input.focus();
      return false;
    }
    // otherwise allow submit (no extra client-side changes)
    return true;
  }, { passive: false });
})();
</script>
@endsection
