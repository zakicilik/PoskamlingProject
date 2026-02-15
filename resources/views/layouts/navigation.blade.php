<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <div>
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-600">
                    Sistem Pengaduan
                </a>
            </div>

            <!-- Menu -->
            <div class="flex items-center space-x-6">

                {

                    <a href="{{ route('pengaduan.create') }}"
                       class="text-gray-700 hover:text-blue-600">
                        Buat Pengaduan
                    </a>

                @endif


                <!-- Nama User -->
                <span class="text-gray-600 font-medium">
                    {{ Auth::user()->name }}
                </span>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </div>
</nav>
