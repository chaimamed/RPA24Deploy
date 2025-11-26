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

{{-- Products (manage create / edit / delete) --}}
<div class="mb-8 rounded-xl border bg-white shadow-sm">
  <div class="flex items-center justify-between border-b px-4 py-3">
    <h3 class="text-lg font-semibold">Products</h3>
  </div>

  <div class="p-4 space-y-4">
    {{-- Create new product --}}
    <div class="overflow-hidden rounded-lg border p-4">
      <h4 class="font-medium mb-2">Create product</h4>
      <form method="POST" action="{{ route('superadmin.products.create') }}" class="flex flex-wrap gap-2 items-center">
        @csrf
        <input name="name" required placeholder="Product name" class="rounded border px-3 py-2" />
        <input name="slug" placeholder="Slug (optional, auto-generated if empty)" class="rounded border px-3 py-2" />
        <button class="btn btn-green">Create</button>
      </form>
    </div>

    {{-- Existing products list --}}
    <div class="overflow-hidden rounded-lg border">
      <div class="border-b bg-gray-50 px-3 py-2 font-medium">Existing products</div>

      <div class="max-w-full overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-700">
            <tr>
              <th class="border-b p-2 text-left">ID</th>
              <th class="border-b p-2 text-left">Name</th>
              <th class="border-b p-2 text-left">Slug</th>
              <th class="border-b p-2 text-left">Packs</th>
              <th class="border-b p-2 text-left">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($products as $product)
              <tr class="hover:bg-gray-50/60">
                <td class="p-2">{{ $product->id }}</td>

                {{-- Update form for product --}}
                <td class="p-2">
                  <form method="POST" action="{{ route('superadmin.products.update', $product) }}" class="flex gap-2 items-center">
                    @csrf
                    <input name="name" value="{{ $product->name }}" required class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    <input name="slug" value="{{ $product->slug }}" class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                  @if($product->packs && $product->packs->isNotEmpty())
                    {{ $product->packs->pluck('name')->implode(', ') }}
                  @else
                    <span class="text-sm text-gray-500">No packs</span>
                  @endif
                </td>

                <td class="p-2">
                    <button class="btn btn-outline mr-2">Save</button>
                  </form>

                  {{-- Delete form --}}
                  <form method="POST" action="{{ route('superadmin.products.delete', $product) }}" class="inline"
                        onsubmit="return confirm('Delete product & all its packs/modules? This cannot be undone.')">
                    @csrf
                    <button class="btn btn-red">Delete</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <div class="border-t bg-gray-50 px-4 py-2">
    {{-- pagination not likely needed, but keep the same pattern --}}
    {{-- if $products is a collection, remove links() call; else if paginated, show it --}}
    @if(method_exists($products, 'links'))
      {{ $products->links() }}
    @endif
  </div>
</div>

{{-- Modules (manage create / edit / delete) --}}
<div class="mb-8 rounded-xl border bg-white shadow-sm">
  <div class="flex items-center justify-between border-b px-4 py-3">
    <h3 class="text-lg font-semibold">Modules</h3>
  </div>

  <div class="p-4 space-y-4">
    {{-- Create new module --}}
    <div class="overflow-hidden rounded-lg border p-4">
      <h4 class="font-medium mb-2">Create module</h4>
      <form method="POST" action="{{ route('superadmin.modules.create') }}" class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center">
        @csrf
        <input name="name" required placeholder="Module name" class="rounded border px-3 py-2" />
        <input name="slug" placeholder="Slug (optional, auto-generated if empty)" class="rounded border px-3 py-2" />
        <select name="product_id" required class="rounded border px-3 py-2">
          <option value="">-- Select product --</option>
          @foreach($products as $prod)
            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
          @endforeach
        </select>
        <div class="md:col-span-3">
          <button class="btn btn-green mt-2">Create Module</button>
        </div>
      </form>
    </div>

    {{-- Existing modules list --}}
    <div class="overflow-hidden rounded-lg border">
      <div class="border-b bg-gray-50 px-3 py-2 font-medium">Existing modules</div>

      <div class="max-w-full overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-700">
            <tr>
              <th class="border-b p-2 text-left">ID</th>
              <th class="border-b p-2 text-left">Name</th>
              <th class="border-b p-2 text-left">Slug</th>
              <th class="border-b p-2 text-left">Product</th>
              <th class="border-b p-2 text-left">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($modules as $module)
              <tr class="hover:bg-gray-50/60">
                <td class="p-2">{{ $module->id }}</td>

                <td class="p-2">
                  <form method="POST" action="{{ route('superadmin.modules.update', $module) }}" class="flex gap-2 items-center">
                    @csrf
                    <input name="name" value="{{ $module->name }}" required class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    <input name="slug" value="{{ $module->slug }}" class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    <select name="product_id" required class="rounded border px-2 py-1">
                      @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ $module->product_id === $prod->id ? 'selected' : '' }}>
                          {{ $prod->name }}
                        </option>
                      @endforeach
                    </select>
                </td>

                <td class="p-2">
                    <button class="btn btn-outline mr-2">Save</button>
                  </form>

                  <form method="POST" action="{{ route('superadmin.modules.delete', $module) }}" class="inline"
                        onsubmit="return confirm('Delete module? This will remove associations with packs.')">
                    @csrf
                    <button class="btn btn-red">Delete</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <div class="border-t bg-gray-50 px-4 py-2">
    {{-- modules is a collection; add pagination if you switch to paginate --}}
  </div>
</div>

{{-- Packs (manage create / edit / delete) --}}
<div class="mb-8 rounded-xl border bg-white shadow-sm">
  <div class="flex items-center justify-between border-b px-4 py-3">
    <h3 class="text-lg font-semibold">Packs</h3>
  </div>

  <div class="p-4 space-y-4">
    {{-- Create new pack --}}
    <div class="overflow-hidden rounded-lg border p-4">
      <h4 class="font-medium mb-2">Create pack</h4>
      <form method="POST" action="{{ route('superadmin.packs.create') }}" class="grid grid-cols-1 md:grid-cols-4 gap-2 items-center">
        @csrf
        <input name="name" required placeholder="Pack name" class="rounded border px-3 py-2" />
        <input name="slug" placeholder="Slug (optional, auto-generated if empty)" class="rounded border px-3 py-2" />
        <input name="price_monthly_dzd" type="number" min="0" step="1" placeholder="Monthly price (DZD)" class="rounded border px-3 py-2" />
        <select name="product_id" required class="rounded border px-3 py-2">
          <option value="">-- Select product --</option>
          @foreach($products as $prod)
            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
          @endforeach
        </select>

        <div class="md:col-span-4">
          <label class="block text-sm font-medium mb-1">Modules (optional — check to attach)</label>
          <div class="flex flex-wrap gap-2">
            @foreach($modules as $m)
              <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="modules[]" value="{{ $m->id }}">
                <span>{{ $m->name }} ({{ optional($m->product)->name ?? '—' }})</span>
              </label>
            @endforeach
          </div>
        </div>

        <div class="md:col-span-4">
          <button class="btn btn-green mt-2">Create Pack</button>
        </div>
      </form>
    </div>

    {{-- Existing packs list --}}
    <div class="overflow-hidden rounded-lg border">
      <div class="border-b bg-gray-50 px-3 py-2 font-medium">Existing packs</div>

      <div class="max-w-full overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-700">
            <tr>
              <th class="border-b p-2 text-left">ID</th>
              <th class="border-b p-2 text-left">Name</th>
              <th class="border-b p-2 text-left">Slug</th>
              <th class="border-b p-2 text-left">Price (DZD / month)</th>
              <th class="border-b p-2 text-left">Product</th>
              <th class="border-b p-2 text-left">Modules</th>
              <th class="border-b p-2 text-left">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($packs as $pack)
              <tr class="hover:bg-gray-50/60">
                <td class="p-2">{{ $pack->id }}</td>

                <td class="p-2">
                  <form method="POST" action="{{ route('superadmin.packs.update', $pack) }}" class="flex flex-col gap-2">
                    @csrf
                    <input name="name" value="{{ $pack->name }}" required class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    <input name="slug" value="{{ $pack->slug }}" class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    <input name="price_monthly_dzd" type="number" min="0" step="1" value="{{ (int)$pack->price_monthly_dzd }}" class="w-32 rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    <select name="product_id" required class="rounded border px-2 py-1">
                      @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ $pack->product_id === $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                      @endforeach
                    </select>
                </td>

                <td class="p-2">
                  <div class="flex flex-wrap gap-1 max-w-xl">
                    @foreach($modules as $m)
                      <label class="inline-flex items-center gap-1 text-xs mr-2">
                        <input type="checkbox" name="modules[]" value="{{ $m->id }}" {{ $pack->modules->contains($m->id) ? 'checked' : '' }}>
                        <span class="whitespace-nowrap">{{ $m->name }}</span>
                      </label>
                    @endforeach
                  </div>
                </td>

                <td class="p-2">
                    <div class="flex gap-2">
                      <button class="btn btn-outline">Save</button>
                      </form>

                      <form method="POST" action="{{ route('superadmin.packs.delete', $pack) }}" class="inline"
                            onsubmit="return confirm('Delete pack? This will remove associated module relations and any slots/licenses linked to this pack if your DB cascades.')">
                        @csrf
                        <button class="btn btn-red">Delete</button>
                      </form>
                    </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <div class="border-t bg-gray-50 px-4 py-2">
    {{-- packs is a collection; add pagination if you switch to paginate --}}
  </div>
</div>

{{-- App Versions (manage create / edit / delete) --}}
<div class="mb-8 rounded-xl border bg-white shadow-sm">
  <div class="flex items-center justify-between border-b px-4 py-3">
    <h3 class="text-lg font-semibold">App Versions</h3>
  </div>

  <div class="p-4 space-y-4">
    {{-- Create new app version --}}
    <div class="overflow-hidden rounded-lg border p-4">
      <h4 class="font-medium mb-2">Create app version</h4>
      <form method="POST" action="{{ route('superadmin.appversions.create') }}" class="grid grid-cols-1 md:grid-cols-3 gap-2" enctype="multipart/form-data">
        @csrf
        <input name="version" required placeholder="Version (e.g. 5.0.1.0)" class="rounded border px-3 py-2" />
        <input name="app_name" required placeholder="App name (internal)" class="rounded border px-3 py-2" />
        <input name="product_display_name" placeholder="Product display name (optional)" class="rounded border px-3 py-2" />

        <label class="col-span-3 block">
          <span class="text-sm font-medium">Product description</span>
          <textarea name="product_description" rows="3" class="mt-1 w-full rounded border px-3 py-2" placeholder="A short product description"></textarea>
        </label>

        <label class="col-span-3 block">
          <span class="text-sm font-medium">Changelog (one line per item)</span>
          <textarea name="changelog" rows="3" class="mt-1 w-full rounded border px-3 py-2" placeholder="Fix bug A&#10;Improve B"></textarea>
        </label>

        <div>
          <label class="block text-sm">Upload file</label>
          <input type="file" name="file" class="rounded border px-3 py-2" />
        </div>

        <label class="inline-flex items-center gap-2">
          <input type="checkbox" name="is_stable" value="1" class="rounded" />
          <span>Is stable release</span>
        </label>

        <div class="md:col-span-3">
          <button class="btn btn-green mt-2">Create App Version</button>
        </div>
      </form>
    </div>

    {{-- Existing app versions --}}
    <div class="overflow-hidden rounded-lg border">
      <div class="border-b bg-gray-50 px-3 py-2 font-medium">Existing app versions</div>

      <div class="max-w-full overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-700">
            <tr>
              <th class="border-b p-2 text-left">ID</th>
              <th class="border-b p-2 text-left">Version</th>
              <th class="border-b p-2 text-left">App</th>
              <th class="border-b p-2 text-left">Display name</th>
              <th class="border-b p-2 text-left">Released at</th>
              <th class="border-b p-2 text-left">Stable</th>
              <th class="border-b p-2 text-left">File</th>
              <th class="border-b p-2 text-left">Changelog</th>
              <th class="border-b p-2 text-left">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($appVersions as $av)
              <tr class="hover:bg-gray-50/60">
                <td class="p-2">{{ $av->id }}</td>

                <td class="p-2">
                  <form method="POST" action="{{ route('superadmin.appversions.update', $av) }}" class="grid grid-cols-1 gap-2" enctype="multipart/form-data">
                    @csrf
                    <input name="version" value="{{ $av->version }}" required class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    <input name="app_name" value="{{ $av->app_name }}" required class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    <input name="product_display_name" value="{{ $av->product_display_name }}" class="rounded border px-2 py-1" />
                </td>

                <td class="p-2">
                    {{ optional($av->released_at)->format('Y-m-d H:i') }}
                </td>

                <td class="p-2">
                    <input type="checkbox" name="is_stable" value="1" {{ $av->is_stable ? 'checked' : '' }}>
                </td>

                <td class="p-2">
                  @if($av->file_path)
                    <div class="text-sm">
                      {{ $av->file_path }}
                      @if($av->file_size) ({{ number_format($av->file_size) }} bytes) @endif
                    </div>
                  @else
                    <div class="text-sm text-gray-500">No file</div>
                  @endif

                  <div class="mt-2">
                    <label class="block text-xs">Replace file</label>
                    <input type="file" name="file" class="rounded border px-2 py-1" />
                  </div>
                </td>

                <td class="p-2">
                  <textarea name="changelog" rows="3" class="rounded border px-2 py-1 w-80">{{ is_array($av->changelog) ? implode("\n", $av->changelog) : (string)$av->changelog }}</textarea>

                  <label class="block text-sm mt-1">Product description</label>
                  <textarea name="product_description" rows="2" class="rounded border px-2 py-1 w-80">{{ $av->product_description }}</textarea>
                </td>

                <td class="p-2">
                    <div class="flex gap-2">
                      <button class="btn btn-outline">Save</button>
                      </form>

                      <form method="POST" action="{{ route('superadmin.appversions.delete', $av) }}" class="inline"
                            onsubmit="return confirm('Delete this app version? This cannot be undone.')">
                        @csrf
                        <button class="btn btn-red">Delete</button>
                      </form>
                    </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>

  <div class="border-t bg-gray-50 px-4 py-2">
    {{-- appVersions is a collection; change to paginate() if needed --}}
  </div>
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
