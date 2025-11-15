@extends('layouts.app')

@section('title','Superadmin — Dashboard')
@section('header','Superadmin Dashboard')

@section('content')
{{-- Admins --}}
<div class="mb-8 rounded-xl border bg-white shadow-sm">
  <div class="flex items-center justify-between border-b px-4 py-3">
    <h2 class="text-lg font-semibold">Admins</h2>
  </div>

  <div class="max-w-full overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50 text-gray-700">
        <tr>
          <th class="border-b px-3 py-2 text-left">ID</th>
          <th class="border-b px-3 py-2 text-left">Name</th>
          <th class="border-b px-3 py-2 text-left">Email</th>
          <th class="border-b px-3 py-2 text-left">Partner %</th>
          <th class="border-b px-3 py-2 text-center">Users</th>
          <th class="border-b px-3 py-2 text-center">Requests</th>
          <th class="border-b px-3 py-2 text-center">Logs</th>
          <th class="border-b px-3 py-2 text-center">PC Changes</th>
          <th class="border-b px-3 py-2 text-center">Transactions</th>
          <th class="border-b px-3 py-2 text-center">Expenses</th>
          <th class="border-b px-3 py-2 text-left">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
      @foreach($admins as $a)
        <tr class="hover:bg-gray-50/60">
          <td class="px-3 py-2">{{ $a->id }}</td>
          <td class="px-3 py-2">{{ $a->first_name }} {{ $a->last_name }}</td>
          <td class="px-3 py-2">{{ $a->email }}</td>

          <td class="px-3 py-2">
            <input form="rights-{{ $a->id }}" type="number" name="partner_percentage" min="0" max="100"
                   value="{{ (int)($a->partner_percentage ?? 0) }}"
                   class="w-24 rounded border px-2 py-1 text-sm">
          </td>

          <td class="px-3 py-2 text-center">
            <input form="rights-{{ $a->id }}" type="hidden" name="manage_users" value="0">
            <input form="rights-{{ $a->id }}" type="checkbox" name="manage_users" value="1"
                   {{ data_get($a->rights,'manage_users') ? 'checked' : '' }}>
          </td>
          <td class="px-3 py-2 text-center">
            <input form="rights-{{ $a->id }}" type="hidden" name="manage_requests" value="0">
            <input form="rights-{{ $a->id }}" type="checkbox" name="manage_requests" value="1"
                   {{ data_get($a->rights,'manage_requests') ? 'checked' : '' }}>
          </td>
          <td class="px-3 py-2 text-center">
            <input form="rights-{{ $a->id }}" type="hidden" name="manage_logs" value="0">
            <input form="rights-{{ $a->id }}" type="checkbox" name="manage_logs" value="1"
                   {{ data_get($a->rights,'manage_logs') ? 'checked' : '' }}>
          </td>
          <td class="px-3 py-2 text-center">
            <input form="rights-{{ $a->id }}" type="hidden" name="manage_pc_changes" value="0">
            <input form="rights-{{ $a->id }}" type="checkbox" name="manage_pc_changes" value="1"
                   {{ data_get($a->rights,'manage_pc_changes') ? 'checked' : '' }}>
          </td>

          <td class="px-3 py-2 text-center">
            <input form="rights-{{ $a->id }}" type="hidden" name="manage_accounting" value="0">
            <input form="rights-{{ $a->id }}" type="checkbox" name="manage_accounting" value="1"
                   {{ data_get($a->rights,'manage_accounting') ? 'checked' : '' }}>
          </td>
          <td class="px-3 py-2 text-center">
            <input form="rights-{{ $a->id }}" type="hidden" name="manage_expenses" value="0">
            <input form="rights-{{ $a->id }}" type="checkbox" name="manage_expenses" value="1"
                   {{ data_get($a->rights,'manage_expenses') ? 'checked' : '' }}>
          </td>

          <td class="px-3 py-2">
            <form id="rights-{{ $a->id }}" method="POST" action="{{ route('superadmin.admins.rights', $a) }}" class="inline">
              @csrf
              <button class="btn btn-outline">Save</button>
            </form>

            <form method="POST" action="{{ route('superadmin.admins.delete', $a) }}" class="inline"
                  onsubmit="return confirm('Delete this admin?')">
              @csrf
              <button class="btn btn-red">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>

  <div class="border-t bg-gray-50 px-4 py-2">
    {{ $admins->links() }}
  </div>
</div>

{{-- Create / Promote --}}
<div class="mb-8 grid gap-6 md:grid-cols-2">
  <div class="rounded-xl border bg-white p-5 shadow-sm">
    <h3 class="text-lg font-semibold">Create Admin</h3>
    <form method="POST" action="{{ route('superadmin.admins.create') }}" class="mt-3 space-y-3">
      @csrf
      <div>
        <input name="first_name" class="w-full rounded border px-3 py-2" placeholder="First name" required>
      </div>
      <div>
        <input name="last_name" class="w-full rounded border px-3 py-2" placeholder="Last name" required>
      </div>
      <div>
        <input name="email" type="email" class="w-full rounded border px-3 py-2" placeholder="Email" required>
      </div>
      <div>
        <input name="password" type="password" class="w-full rounded border px-3 py-2" placeholder="Password (min 8)" required>
      </div>
      <button class="btn btn-indigo">Create</button>
    </form>
  </div>

  <div class="rounded-xl border bg-white p-5 shadow-sm">
    <h3 class="text-lg font-semibold">Promote Existing User to Admin</h3>
    <form method="POST" action="{{ route('superadmin.admins.promote') }}" class="mt-3 space-y-3">
      @csrf
      <select name="user_id" class="w-full rounded border px-3 py-2" required>
        <option value="">-- Select user --</option>
        @foreach($users as $u)
          <option value="{{ $u->id }}">{{ $u->email }}</option>
        @endforeach
      </select>
      <button class="btn btn-green">Promote</button>
    </form>
  </div>
</div>

{{-- Pack prices --}}
<div class="mb-8 rounded-xl border bg-white shadow-sm">
  <div class="flex items-center justify-between border-b px-4 py-3">
    <h3 class="text-lg font-semibold">Adjust Pack Prices</h3>
  </div>

  <form method="POST" action="{{ route('superadmin.packs.prices') }}" class="space-y-6 p-4">
    @csrf

    @forelse($productsForPricing as $prod)
      <div class="overflow-hidden rounded-lg border">
        <div class="border-b bg-gray-50 px-3 py-2 font-medium">{{ $prod->name }}</div>
        <div class="max-w-full overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-700">
              <tr>
                <th class="border-b p-2 text-left">Pack</th>
                <th class="border-b p-2 text-left">Current price (DZD / month)</th>
                <th class="border-b p-2 text-left">New price</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @foreach($prod->packs as $pk)
              <tr class="hover:bg-gray-50/60">
                <td class="p-2">{{ $pk->name }}</td>
                <td class="p-2">{{ number_format((int)$pk->price_monthly_dzd) }}</td>
                <td class="p-2">
                  <input type="number" min="0" name="packs[{{ $pk->id }}]"
                         value="{{ (int)$pk->price_monthly_dzd }}"
                         class="w-40 rounded border px-2 py-1 text-sm">
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @empty
      <div class="text-sm text-gray-600">No products.</div>
    @endforelse

    <button class="btn btn-green">Save all price changes</button>
  </form>
</div>

{{-- Exports --}}
<div class="rounded-xl border bg-white p-5 shadow-sm">
  <h3 class="text-lg font-semibold">Exports</h3>
  <div class="mt-3 flex flex-wrap gap-3">
    <a class="btn btn-gray" href="{{ route('superadmin.export.users') }}">Download Users CSV</a>
    <a class="btn btn-gray" href="{{ route('superadmin.export.logs') }}">Download Logs CSV</a>
  </div>
</div>
@endsection
