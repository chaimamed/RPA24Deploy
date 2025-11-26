@extends('layouts.app')
@php use Illuminate\Support\Facades\Storage; @endphp
@section('title','Admin — Requests')
@section('header','Admin — Requests')

@section('content')
<div class="max-w-7xl mx-auto">
    @php $me = auth()->user(); $can = fn($k) => ($me->role==='superadmin') || data_get($me->rights,$k,false); @endphp

    @if($can('manage_requests'))
        {{-- Toolbar --}}
        <div class="mb-6 rounded-xl border bg-white/80 p-4 shadow-sm backdrop-blur">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-xl font-semibold">Requests</h2>
            </div>

            {{-- Filters --}}
            <div class="flex flex-wrap items-center gap-2">
                @php $statuses=['pending','approved','rejected','canceled','all']; @endphp
                @foreach($statuses as $s)
                    <a href="{{ route('admin.dashboard', ['status'=>$s,'type'=>request('type')]) }}"
                       class="chip {{ request('status','all')===$s ? 'chip-active' : '' }}">
                        {{ ucfirst($s) }}
                    </a>
                @endforeach

                <span class="mx-2 h-5 w-px bg-gray-200"></span>

                @php $types=['buy_license'=>'Buy License','buy_slots'=>'Buy Slots','extend_license'=>'Extend','renew_license'=>'Renew']; @endphp
                <a href="{{ route('admin.dashboard', ['status'=>request('status','all')]) }}"
                   class="chip {{ request('type') ? '' : 'chip-active' }}">All Types</a>
                @foreach($types as $value=>$label)
                    <a href="{{ route('admin.dashboard', ['status'=>request('status','pending'),'type'=>$value]) }}"
                       class="chip {{ request('type')===$value ? 'chip-active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="mb-4 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50/80 px-4 py-3 text-sm text-green-800">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M5 13l4 4L19 7"/></svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50/80 px-4 py-3 text-sm text-red-700">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="1.6" d="M12 9v4m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z"/></svg>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- Requests per-page selector --}}
        <form method="GET" class="mb-3 flex items-center gap-2">
        <input type="hidden" name="status" value="{{ request('status') }}" />
        <input type="hidden" name="type" value="{{ request('type') }}" />
        {{-- reset page for requests paginator --}}
        <input type="hidden" name="requests_page" value="1" />

        <label class="text-sm text-gray-600 mr-2">Show</label>
        <select name="requests_per_page" onchange="this.form.submit()" class="rounded border px-2 py-1 text-sm">
            @foreach([10,20,30,40] as $n)
            <option value="{{ $n }}" {{ (int)request('requests_per_page', 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
            @endforeach
        </select>
        <span class="text-sm text-gray-500 ml-2">entries</span>
        </form>

        {{-- Requests table --}}
        <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
            <div class="max-w-full overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border-b p-2 text-left">#</th>
                            <th class="border-b p-2 text-left">User</th>
                            <th class="border-b p-2 text-left">Product</th>
                            <th class="border-b p-2 text-left">Type</th>
                            <th class="border-b p-2 text-left">Payload</th>
                            <th class="border-b p-2 text-left">Total (DZD)</th>
                            <th class="border-b p-2 text-left">Receipt</th>
                            <th class="border-b p-2 text-left">Comment</th>
                            <th class="border-b p-2 text-left">Status</th>
                            <th class="border-b p-2 text-left">Created</th>
                            <th class="border-b p-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @forelse($requests as $r)
                        <tr class="hover:bg-gray-50/60">
                            <td class="p-2">{{ $r->id }}</td>
                            <td class="p-2">
                                @php $u = $r->user; @endphp
                                @if($u)
                                    <div>{{ $u->username }} - ID #{{ $u->id }}</div>
                                    <div class="text-xs text-gray-500">({{ $u->email }})</div>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="p-2">{{ $r->product->name ?? '—' }}</td>
                            <td class="p-2">
                                @php $type = $r->type instanceof \BackedEnum ? $r->type->value : (string)$r->type; @endphp
                                <span class="rounded border border-gray-200 bg-gray-100 px-2 py-0.5 text-xs">{{ $type }}</span>
                            </td>
                            <td class="p-2">
                                @php
                                    $pq = $r->payload['pack_quantities'] ?? [];
                                    $months = $r->payload['months'] ?? null;
                                    $remainingDays = $r->payload['remaining_days'] ?? null;
                                    $durationDays  = $r->payload['duration_days'] ?? null;
                                @endphp
                                <div class="space-y-0.5">
                                    @if(!is_null($months))
                                        <div>
                                            Months: <strong>{{ (int)$months }}</strong>
                                            @if(!is_null($remainingDays))
                                                <span class="text-gray-600">+ {{ (int)$remainingDays }} remaining days</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if(!is_null($durationDays))
                                        <div>Duration: <strong>{{ (int)$durationDays }} days</strong></div>
                                    @endif

                                    @foreach($pq as $pid => $qty)
                                        @if((int)$qty > 0)
                                            <div>
                                                {{ $packsById[$pid]->name ?? ('Pack #'.$pid) }} —
                                                <strong>{{ (int)$qty }}</strong> slot{{ (int)$qty>1 ? 's' : '' }}
                                            </div>
                                        @endif
                                    @endforeach

                                    @if(is_null($months) && is_null($durationDays) && empty($pq)) — @endif
                                </div>
                            </td>
                            <td class="p-2">
                                @php $total = ($r->payload['total_paid_dzd'] ?? 0); @endphp
                                {{ $total ? number_format($total) : '—' }}
                            </td>
                            <td class="p-2">
                                @php $path = $r->payload['receipt_path'] ?? null; @endphp
                                @if($path)
                                    @php
                                        $url = Storage::url($path);
                                        $isPdf = \Illuminate\Support\Str::endsWith(strtolower($path), '.pdf');
                                    @endphp

                                    @if($isPdf)
                                        <button class="thumb thumb-pdf" data-preview-pdf="{{ $url }}">PDF</button>
                                    @else
                                        <img class="thumb" src="{{ $url }}" alt="Receipt" data-preview-img="{{ $url }}">
                                    @endif
                                @else
                                    —
                                @endif
                            </td>
                            <td class="p-2">
                                {{ $r->payload['comment'] ?? '—' }}
                            </td>
                            <td class="p-2">
                                <span class="rounded px-2 py-0.5 text-xs
                                    @if($r->status->value==='pending') bg-amber-50 text-amber-700 border border-amber-200
                                    @elseif($r->status->value==='approved') bg-green-50 text-green-700 border border-green-200
                                    @elseif($r->status->value==='rejected') bg-red-50 text-red-700 border border-red-200
                                    @else bg-gray-100 text-gray-600 border border-gray-200 @endif">
                                    {{ $r->status->value }}
                                </span>
                            </td>
                            <td class="p-2">{{ $r->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="p-2">
                                @if($r->status->value === 'pending')
                                    <div class="flex flex-wrap items-center gap-2">
                                        <form method="POST" action="{{ route('admin.requests.approve', $r) }}">
                                            @csrf
                                            <button class="btn btn-green">Approve</button>
                                        </form>
                                        <button class="btn btn-red" data-reject-url="{{ route('admin.requests.reject', $r) }}">Reject</button>
                                    </div>
                                @else
                                    <div class="text-xs text-gray-700">
                                        @php
                                            $deciderEmail = optional($r->decider)->email ?? '—';
                                            $decidedAt = optional($r->decided_at);
                                            // format as: 2025-11-25 11:37 (change format if you prefer)
                                            $decidedAtStr = $decidedAt ? $decidedAt->format('Y-m-d H:i') : '—';
                                        @endphp

                                        @if($r->status->value === 'approved')
                                            Approved by {{ $deciderEmail }} on {{ $decidedAtStr }}
                                        @elseif($r->status->value === 'rejected')
                                            Rejected by {{ $deciderEmail }} on {{ $decidedAtStr }}
                                        @else
                                            —
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="p-4 text-center text-gray-500" colspan="11">No requests.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $requests->withQueryString()->links() }}
        </div>
    @endif

    <hr class="my-8">

    @if($can('manage_users'))
        <h2 class="mb-3 text-xl font-semibold">Users</h2>
        <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
            <div class="max-w-full overflow-x-auto">
                <form method="GET" class="mb-3 flex items-center gap-2">
                    <input type="hidden" name="users_page" value="1" />
                    <label class="text-sm text-gray-600 mr-2">Show</label>
                    <select name="users_per_page" onchange="this.form.submit()" class="rounded border px-2 py-1 text-sm">
                        @foreach([10,20,30,40] as $n)
                        <option value="{{ $n }}" {{ (int)request('users_per_page', 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                    <span class="text-sm text-gray-500 ml-2">entries</span>
                </form>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border-b px-2 py-2 text-left">ID</th>
                            <th class="border-b px-2 py-2 text-left">Registered</th>
                            <th class="border-b px-2 py-2 text-left">Name</th>
                            <th class="border-b px-2 py-2 text-left">Email</th>
                            <th class="border-b px-2 py-2 text-left">Phone</th>
                            <th class="border-b px-2 py-2 text-left">DOB</th>
                            <th class="border-b px-2 py-2 text-left">Occupation</th>
                            <th class="border-b px-2 py-2 text-left">Society</th>
                            <th class="border-b px-2 py-2 text-left">Licenses</th>
                            <th class="border-b px-2 py-2 text-left">Status</th>
                            <th class="border-b px-2 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $u)
                            <tr class="hover:bg-gray-50/60">
                                <td class="px-2 py-2">{{ $u->id }}</td>
                                <td class="px-2 py-2 text-xs text-gray-500">{{ $u->created_at?->format('Y-m-d') ?? '—' }}</td>
                                <td class="px-2 py-2">{{ $u->first_name }} {{ $u->last_name }}</td>
                                <td class="px-2 py-2">{{ $u->email }}</td>
                                <td class="px-2 py-2">{{ $u->phone ?? '—' }}</td>
                                <td class="px-2 py-2">{{ optional($u->date_of_birth)->format('Y-m-d') ?? '—' }}</td>
                                <td class="px-2 py-2">{{ $u->occupation ?? '—' }}</td>
                                <td class="px-2 py-2">{{ $u->society ?? '—' }}</td>
                                <td class="px-2 py-2">
                                    @php $list = $licenses[$u->id] ?? collect(); @endphp
                                    @if($list->isEmpty())
                                        —
                                    @else
                                        <div class="space-y-3">
                                            @foreach($list as $lic)
                                                @php $packs = $lic->slots->groupBy('pack_id')->map->count(); @endphp
                                                <div class="rounded-lg bg-gray-50 p-2">
                                                    <div class="font-medium">
                                                        {{ $lic->product->name ?? 'Product' }} — License {{ $lic->license_no }}
                                                    </div>
                                                    <div class="text-xs text-gray-600">
                                                        {{ optional($lic->start_date)->format('Y-m-d') }} → {{ optional($lic->end_date)->format('Y-m-d') }}
                                                    </div>
                                                    <ul class="ml-5 list-disc text-sm">
                                                        @foreach($packs as $packId => $cnt)
                                                            <li>{{ optional(optional($lic->slots->firstWhere('pack_id',$packId))->pack)->name }} {{ $cnt }} slot{{ $cnt>1?'s':'' }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <div class="mt-1 text-sm">
                                                        Price — {{ number_format((int)$lic->total_paid_dzd) }} DZD
                                                    </div>
                                                    <div class="mt-0.5 text-xs">
                                                        Status: <span class="uppercase">{{ $lic->status->value ?? '—' }}</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-2 py-2">
                                    <span class="rounded px-2 py-0.5 text-xs
                                        {{ $u->status === 'blocked' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-green-50 text-green-700 border border-green-200' }}">
                                        {{ ucfirst($u->status) }}
                                    </span>
                                </td>
                                <td class="px-2 py-2">
                                    <form method="POST" action="{{ route('admin.users.toggleBlock', $u) }}">
                                        @csrf
                                        <button class="btn {{ $u->status==='blocked' ? 'btn-green' : 'btn-red' }}">
                                            {{ $u->status==='blocked' ? 'Unblock' : 'Block' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t bg-gray-50 px-3 py-2">{{ $users->links() }}</div>
        </div>
    @endif

    <hr class="my-8">

    @if($can('manage_logs'))
        <h2 class="mb-3 text-xl font-semibold">Logs</h2>
        <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
            <div class="max-w-full overflow-x-auto">
                <form method="GET" class="mb-3 flex items-center gap-2">
                    <input type="hidden" name="logs_page" value="1" />
                    <label class="text-sm text-gray-600 mr-2">Show</label>
                    <select name="logs_per_page" onchange="this.form.submit()" class="rounded border px-2 py-1 text-sm">
                        @foreach([10,20,30,40] as $n)
                        <option value="{{ $n }}" {{ (int)request('logs_per_page', 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                    <span class="text-sm text-gray-500 ml-2">entries</span>
                </form>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border-b px-2 py-2 text-left">ID</th>
                            <th class="border-b px-2 py-2 text-left">When</th>
                            <th class="border-b px-2 py-2 text-left">Actor</th>
                            <th class="border-b px-2 py-2 text-left">Level</th>
                            <th class="border-b px-2 py-2 text-left">Action</th>
                            <th class="border-b px-2 py-2 text-left">Message</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($logs as $log)
                            <tr class="hover:bg-gray-50/60">
                                <td class="px-2 py-2">{{ $log->id }}</td>
                                <td class="px-2 py-2">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                <td class="px-2 py-2">{{ optional($log->actor)->email ?? '-' }}</td>
                                <td class="px-2 py-2">{{ $log->level }}</td>
                                <td class="px-2 py-2">{{ $log->action }}</td>
                                <td class="px-2 py-2">{{ $log->message }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t bg-gray-50 px-3 py-2">{{ $logs->links() }}</div>
        </div>
    @endif

    <hr class="my-8">

    @if($can('manage_pc_changes'))
        <h2 class="mb-3 text-xl font-semibold">PC Change Requests (resolved)</h2>
        <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
            <div class="max-w-full overflow-x-auto">
                <form method="GET" class="mb-3 flex items-center gap-2">
                    <input type="hidden" name="pcchanges_page" value="1" />
                    <label class="text-sm text-gray-600 mr-2">Show</label>
                    <select name="pcchanges_per_page" onchange="this.form.submit()" class="rounded border px-2 py-1 text-sm">
                        @foreach([10,20,30,40] as $n)
                        <option value="{{ $n }}" {{ (int)request('pcchanges_per_page', 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                    <span class="text-sm text-gray-500 ml-2">entries</span>
                </form>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700">
                        <tr>
                            <th class="border-b p-2 text-left">#</th>
                            <th class="border-b p-2 text-left">When</th>
                            <th class="border-b p-2 text-left">Requester</th>
                            <th class="border-b p-2 text-left">Owner</th>
                            <th class="border-b p-2 text-left">Slot</th>
                            <th class="border-b p-2 text-left">License #</th>
                            <th class="border-b p-2 text-left">Old Device</th>
                            <th class="border-b p-2 text-left">Old MAC</th>
                            <th class="border-b p-2 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pcChanges as $pc)
                            <tr class="hover:bg-gray-50/60">
                                <td class="p-2">{{ $pc->id }}</td>
                                <td class="p-2">{{ $pc->created_at->format('Y-m-d H:i') }}</td>
                                <td class="p-2">{{ $pc->requester->email ?? '—' }}</td>
                                <td class="p-2">{{ $pc->owner->email ?? '—' }}</td>
                                <td class="p-2">#{{ $pc->slot_id }}</td>
                                <td class="p-2">{{ optional($pc->slot->license)->license_no ?? '—' }}</td>
                                <td class="p-2">{{ optional(optional($pc->slot)->device)->machine_name ?: ($pc->old_device_name ?? '—') }}</td>
                                <td class="p-2"><span class="font-mono text-xs">{{ $pc->old_primary_mac ?? '—' }}</span></td>
                                <td class="p-2">
                                    <span class="rounded px-2 py-0.5 text-xs
                                        @if($pc->status==='approved' || $pc->status==='auto_approved') bg-green-50 text-green-700 border border-green-200
                                        @elseif($pc->status==='rejected') bg-red-50 text-red-700 border border-red-200
                                        @else bg-gray-100 text-gray-700 border border-gray-200 @endif">
                                        {{ str_replace('_',' ',$pc->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="p-4 text-center text-gray-500" colspan="9">No items.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t bg-gray-50 px-3 py-2">{{ $pcChanges->links() }}</div>
        </div>
    @endif

    <hr class="my-8">

    @if($can('manage_expenses'))
        <div class="rounded-xl border bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Add Expense</h2>
            <form method="POST" action="{{ route('admin.tx.expense.store') }}" class="mt-3 grid gap-3 sm:grid-cols-2">
                @csrf
                <label class="text-sm sm:col-span-2">
                    <span class="mb-1 block text-gray-600">Expense category</span>
                    <input name="expense_category" class="w-full rounded border px-3 py-2" required>
                </label>
                <label class="text-sm">
                    <span class="mb-1 block text-gray-600">Amount (DZD)</span>
                    <input name="total_amount" type="number" min="0" class="w-full rounded border px-3 py-2" required>
                </label>
                <label class="text-sm sm:col-span-2">
                    <span class="mb-1 block text-gray-600">Description (optional)</span>
                    <textarea name="description" rows="3" class="w-full rounded border px-3 py-2"></textarea>
                </label>
                <div class="sm:col-span-2">
                    <button class="btn btn-indigo">Add expense</button>
                </div>
            </form>
        </div>
    @endif

    <hr class="my-8">

    @if($showAccounting)
        <div class="rounded-xl border bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Transactions</h2>
            <div class="mt-3 overflow-hidden rounded-lg border">
                <div class="max-w-full overflow-x-auto">
                    <form method="GET" class="mb-3 flex items-center gap-2">
                        <input type="hidden" name="transactions_page" value="1" />
                        <label class="text-sm text-gray-600 mr-2">Show</label>
                        <select name="transactions_per_page" onchange="this.form.submit()" class="rounded border px-2 py-1 text-sm">
                            @foreach([10,20,30,40] as $n)
                            <option value="{{ $n }}" {{ (int)request('transactions_per_page', 10) === $n ? 'selected' : '' }}>{{ $n }}</option>
                            @endforeach
                        </select>
                        <span class="text-sm text-gray-500 ml-2">entries</span>
                    </form>
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="border-b p-2 text-left">ID</th>
                                <th class="border-b p-2 text-left">Date</th>
                                <th class="border-b p-2 text-left">Type</th>
                                <th class="border-b p-2 text-left">Client</th>
                                <th class="border-b p-2 text-left">Product</th>
                                <th class="border-b p-2 text-left">Pack</th>
                                <th class="border-b p-2 text-left">Qty</th>
                                <th class="border-b p-2 text-left">Unit (mo)</th>
                                <th class="border-b p-2 text-left">Unit (day)</th>
                                <th class="border-b p-2 text-left">Duration</th>
                                <th class="border-b p-2 text-left">Total</th>
                                <th class="border-b p-2 text-left">Expense cat.</th>
                                <th class="border-b p-2 text-left">Description</th>
                                <th class="border-b p-2 text-left">Your %</th>
                                <th class="border-b p-2 text-left">Your gain</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @php $gainSum = 0; @endphp
                            @foreach($transactions as $tx)
                                @php
                                    $isIncome = $tx->type === 'income';
                                    $pct = $myPercentage;
                                    $gain = $isIncome ? intval($tx->total_amount) * $pct / 100 : 0;
                                    $gainSum += $gain;
                                @endphp
                                <tr class="hover:bg-gray-50/60">
                                    <td class="p-2">#{{ $tx->id }}</td>
                                    <td class="p-2">{{ $tx->transaction_date?->format('Y-m-d H:i') }}</td>
                                    <td class="p-2">{{ ucfirst($tx->type) }}</td>
                                    <td class="p-2">{{ $tx->client?->email ?? '—' }}</td>
                                    <td class="p-2">{{ $tx->product?->name ?? '—' }}</td>
                                    <td class="p-2">{{ $tx->pack?->name ?? '—' }}</td>
                                    <td class="p-2">{{ $tx->quantity ?? '—' }}</td>
                                    <td class="p-2">{{ $tx->unit_price_monthly_dzd ? number_format($tx->unit_price_monthly_dzd) : '—' }}</td>
                                    <td class="p-2">{{ $tx->unit_price_daily_dzd ? number_format($tx->unit_price_daily_dzd) : '—' }}</td>
                                    <td class="p-2">
                                        @if($tx->duration_months) {{ $tx->duration_months }} mo @endif
                                        @if($tx->duration_days) ({{ $tx->duration_days }} d) @endif
                                        @if(!$tx->duration_months && !$tx->duration_days) — @endif
                                    </td>
                                    <td class="p-2">{{ number_format($tx->total_amount) }} DZD</td>
                                    <td class="p-2">{{ $tx->expense_category ?? '—' }}</td>
                                    <td class="p-2">{{ $tx->description ?? '—' }}</td>
                                    <td class="p-2">{{ $isIncome ? ($pct.'%') : '—' }}</td>
                                    <td class="p-2">{{ $isIncome ? number_format($gain) : '—' }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-gray-50 font-semibold">
                                <td class="p-2" colspan="12" align="right">Total gain</td>
                                <td class="p-2">{{ number_format((int)$gainSum) }} DZD</td>
                                <td class="p-2" colspan="2"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>
        </div>
    @endif
</div>

{{-- Reject modal (logic unchanged) --}}
<div id="reject-modal" class="modal hidden">
  <div class="modal-backdrop" data-close></div>
  <div class="modal-card">
    <div class="modal-head">
      <h3 class="font-semibold">Reject — confirm</h3>
      <button class="modal-x" data-close>&times;</button>
    </div>
    <form id="reject-form" method="POST" class="modal-body space-y-3">
      @csrf
      <p class="text-sm">Are you sure you want to reject this request? Please write a reason below.</p>
      <textarea name="reason" class="w-full rounded border px-2 py-1 text-sm" rows="4" required></textarea>
      <div class="modal-foot">
        <button class="btn btn-red">Confirm reject</button>
        <button type="button" class="btn btn-outline" data-close>Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Receipt viewer -->
<div id="viewer" class="viewer" tabindex="-1" aria-hidden="true">
  <div class="viewer-card" role="dialog" aria-modal="true">
    <div class="viewer-head">
      <div></div>
      <button id="viewer-close" class="btn btn-outline" aria-label="Close viewer">&times;</button>
    </div>
    <div id="viewer-body" class="viewer-body" style="display:flex;align-items:center;justify-content:center;background:#fff;"></div>
  </div>
</div>

<style>
/* Thumbs & viewer — style only */
.thumb{height:48px;border-radius:8px;cursor:zoom-in;border:1px solid #e5e7eb;box-shadow:0 1px 2px rgba(0,0,0,.04)}
.thumb-pdf{padding:4px 10px;border:1px solid #e5e7eb;border-radius:8px;background:#f8fafc;cursor:zoom-in}
.viewer{position:fixed;inset:0;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center;z-index:60}
.viewer.open{display:flex}
.viewer-card{background:white;max-width:92vw;max-height:92vh;border-radius:14px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.35)}
.viewer-head{display:flex;justify-content:space-between;align-items:center;padding:10px 14px;border-bottom:1px solid #eef2f7}
.viewer-body{padding:0;display:flex;align-items:center;justify-content:center}
.viewer-body img{display:block;max-width:92vw;max-height:82vh}
.viewer-body iframe{width:85vw;height:82vh;border:0}
</style>

<script>
/* Viewer (single, defensive implementation) */
(() => {
  const viewer = document.getElementById('viewer');
  const body   = document.getElementById('viewer-body');
  const close  = document.getElementById('viewer-close');

  function openWith(html){
    if (!body || !viewer) return;
    body.innerHTML = html;
    viewer.classList.add('open');
    viewer.setAttribute('aria-hidden', 'false');
    // focus for keyboard users
    try { viewer.focus(); } catch(e){}
  }
  function closeViewer(){
    if (!viewer || !body) return;
    viewer.classList.remove('open');
    viewer.setAttribute('aria-hidden', 'true');
    body.innerHTML = '';
  }

  // clicks for thumbnails / pdf buttons
  document.addEventListener('click', e => {
    // Reject modal buttons (keep your existing logic)
    const rejectBtn = e.target.closest('[data-reject-url]');
    if (rejectBtn) {
      e.preventDefault();
      const url = rejectBtn.getAttribute('data-reject-url');
      const m = document.getElementById('reject-modal');
      const f = document.getElementById('reject-form');
      if (f && url) f.setAttribute('action', url);
      if (m) m.classList.remove('hidden');
      return;
    }

    const imgBtn = e.target.closest('[data-preview-img]');
    if (imgBtn) {
      e.preventDefault();
      const url = imgBtn.getAttribute('data-preview-img');
      openWith(`<img src="${url}" alt="receipt">`);
      return;
    }
    const pdfBtn = e.target.closest('[data-preview-pdf]');
    if (pdfBtn) {
      e.preventDefault();
      const url = pdfBtn.getAttribute('data-preview-pdf');
      openWith(`<iframe src="${url}#view=FitH" title="PDF preview"></iframe>`);
      return;
    }

    // clicking outside viewer card closes it
    if (e.target === viewer) closeViewer();
  });

  // close button
  close?.addEventListener('click', (ev) => { ev.preventDefault(); closeViewer(); });

  // close on ESC
  document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape') closeViewer(); });

  // safety: if viewer elements are missing, do nothing (prevents console errors)
})();
</script>

@endsection
