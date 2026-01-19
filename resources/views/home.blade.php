<x-guest-layout>
    <div class="space-y-4">
        <h1 class="text-3xl font-bold text-gray-900">Home Page</h1>
        <p class="text-gray-600">Selamat datang.</p>

        <div class="flex items-center gap-3">
            @if (Route::has('login'))
                <a href="{{ route('login') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md
                          font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700
                          focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2
                          focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Login
                </a>
            @endif

            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="inline-flex items-center px-4 py-2 border rounded-md font-semibold text-xs
                          text-gray-700 uppercase tracking-widest hover:bg-gray-50
                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                          transition ease-in-out duration-150">
                    Register
                </a>
            @endif
        </div>
    </div>
</x-guest-layout>
