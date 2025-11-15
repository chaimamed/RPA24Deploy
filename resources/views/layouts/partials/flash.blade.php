@if(session('status'))
    <div class="mb-4 rounded-md bg-green-50 p-3 text-green-700 text-sm">
        {{ session('status') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-4 rounded-md bg-red-50 p-3 text-red-700 text-sm">
        {{ session('error') }}
    </div>
@endif