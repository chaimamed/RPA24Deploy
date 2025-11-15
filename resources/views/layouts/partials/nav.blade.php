<nav class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="font-semibold">{{ config('app.name', 'Laravel') }}</a>

        <div class="flex items-center gap-4">
            <a href="{{ route('downloads') }}" class="text-sm hover:underline">Downloads</a>
            <a href="{{ route('forum.index') }}" class="text-sm hover:underline">Forum</a>
            <a href="{{ route('help') }}" class="text-sm hover:underline">Help</a>
            @auth
                @php $role = auth()->user()->role; @endphp

                @if($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-sm hover:underline">Admin Dashboard</a>
                @elseif($role === 'superadmin')
                    <a href="{{ route('superadmin.dashboard') }}" class="text-sm hover:underline">Superadmin Dashboard</a>
                @else
                    <a href="{{ route('dashboard') }}" class="text-sm hover:underline">Dashboard</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-sm">Log in</a>
                <a href="{{ route('register') }}" class="text-sm">Register</a>
            @endauth
        </div>
    </div>
</nav>