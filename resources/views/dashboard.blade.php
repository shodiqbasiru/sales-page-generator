<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-bold text-gray-900 truncate">Dashboard</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Welcome back,
                    {{ Auth::user()->name }}!</p>
            </div>
            <a href="{{ route('sales.create') }}"
                class="flex-shrink-0 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-xs sm:text-sm font-semibold px-3 sm:px-5 py-2 sm:py-2.5 rounded-xl transition shadow-sm flex items-center gap-2">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Generate New</span>
                <span class="sm:hidden">New</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-5xl mx-auto">

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-3 sm:gap-6">
            <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-9 h-9 bg-indigo-50 rounded-xl flex items-center justify-center">
                        <i data-lucide="file-text" class="w-5 h-5 text-indigo-600"></i>
                    </div>
                    <span
                        class="text-xs font-semibold bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full hidden sm:block">All
                        Time</span>
                </div>
                <div class="text-2xl sm:text-3xl font-bold text-gray-900">{{ Auth::user()->salesPages()->count() }}
                </div>
                <div class="text-gray-500 text-xs sm:text-sm mt-1">Total</div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-9 h-9 bg-purple-50 rounded-xl flex items-center justify-center">
                        <i data-lucide="zap" class="w-5 h-5 text-purple-600"></i>
                    </div>
                    <span
                        class="text-xs font-semibold bg-purple-50 text-purple-600 px-2 py-0.5 rounded-full hidden sm:block">Today</span>
                </div>
                <div class="text-2xl sm:text-3xl font-bold text-gray-900">
                    {{ Auth::user()->salesPages()->whereDate('created_at', today())->count() }}</div>
                <div class="text-gray-500 text-xs sm:text-sm mt-1">Today</div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-9 h-9 bg-green-50 rounded-xl flex items-center justify-center">
                        <i data-lucide="calendar" class="w-5 h-5 text-green-600"></i>
                    </div>
                    <span
                        class="text-xs font-semibold bg-green-50 text-green-600 px-2 py-0.5 rounded-full hidden sm:block">Month</span>
                </div>
                <div class="text-2xl sm:text-3xl font-bold text-gray-900">
                    {{ Auth::user()->salesPages()->whereMonth('created_at', now()->month)->count() }}</div>
                <div class="text-gray-500 text-xs sm:text-sm mt-1">This Month</div>
            </div>
        </div>

        {{-- Banner --}}
        <div
            class="bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-2xl p-6 sm:p-8 text-white relative overflow-hidden">
            <div
                class="absolute top-0 right-0 w-48 sm:w-64 h-48 sm:h-64 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/4">
            </div>
            <div class="relative z-10">
                <h2 class="text-xl sm:text-2xl font-bold mb-2">Transform Your Product</h2>
                <p class="text-indigo-200 mb-5 text-sm max-w-md">Generate professional, conversion-optimized sales pages
                    powered by Llama AI.</p>
                <a href="{{ route('sales.create') }}"
                    class="inline-flex items-center gap-2 bg-white text-indigo-700 font-bold px-5 py-2.5 rounded-xl hover:bg-indigo-50 transition shadow-lg text-sm">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    Start Generating
                </a>
            </div>
        </div>

        {{-- Recent --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-900 text-sm sm:text-base">Recent Generations</h3>
                <a href="{{ route('sales.index') }}"
                    class="text-indigo-600 text-xs sm:text-sm font-medium hover:underline">View All →</a>
            </div>

            @php $recents = Auth::user()->salesPages()->latest()->take(5)->get(); @endphp

            @if ($recents->isEmpty())
                <div class="px-6 py-10 text-center">
                    <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="rocket" class="w-7 h-7 text-indigo-400"></i>
                    </div>
                    <p class="text-gray-500 text-sm">No generations yet.</p>
                    <a href="{{ route('sales.create') }}"
                        class="text-indigo-600 text-sm font-medium hover:underline mt-1 inline-block">Create your first
                        one!</a>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach ($recents as $page)
                        <div
                            class="px-4 sm:px-6 py-3 sm:py-4 flex items-center justify-between gap-3 hover:bg-gray-50 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="shopping-bag" class="w-4 h-4 text-indigo-600"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="font-semibold text-gray-900 text-xs sm:text-sm truncate">
                                        {{ $page->product_name }}</div>
                                    <div class="text-gray-400 text-xs mt-0.5">{{ $page->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <a href="{{ route('sales.export', $page->id) }}"
                                    class="text-green-600 text-xs font-semibold bg-green-50 hover:bg-green-100 px-2 sm:px-3 py-1.5 rounded-lg transition hidden sm:flex items-center gap-1">
                                    <i data-lucide="download" class="w-3 h-3"></i> Export
                                </a>
                                <a href="{{ route('sales.show', $page->id) }}"
                                    class="text-indigo-600 text-xs font-semibold bg-indigo-50 hover:bg-indigo-100 px-2 sm:px-3 py-1.5 rounded-lg transition flex items-center gap-1">
                                    <i data-lucide="eye" class="w-3 h-3"></i>
                                    <span class="hidden sm:inline">Preview</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
