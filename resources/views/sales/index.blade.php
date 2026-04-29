<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-bold text-gray-900">History</h1>
                <p class="text-xs text-gray-500 mt-0.5 hidden sm:block">All your generated sales pages</p>
            </div>
            <a href="{{ route('sales.create') }}"
                class="flex-shrink-0 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-xs sm:text-sm font-semibold px-3 sm:px-5 py-2 sm:py-2.5 rounded-xl transition shadow-sm flex items-center gap-2">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Generate New</span>
                <span class="sm:hidden">New</span>
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto space-y-5">

        @if (session('success'))
            <div
                class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm">
                <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($salesPages->isEmpty())
            <div class="bg-white shadow-sm rounded-2xl px-8 py-16 text-center border border-gray-100">
                <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="rocket" class="w-8 h-8 text-indigo-400"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">No sales pages yet</h3>
                <p class="text-gray-500 text-sm mb-6">Generate your first AI-powered sales page now!</p>
                <a href="{{ route('sales.create') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-xl transition inline-flex items-center gap-2 text-sm">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    Generate Sales Page
                </a>
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="bg-white shadow-sm rounded-2xl overflow-hidden border border-gray-100 hidden md:block">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="text-left px-5 py-4 font-semibold text-gray-500 w-8">#</th>
                            <th class="text-left px-5 py-4 font-semibold text-gray-500">Product</th>
                            <th class="text-left px-5 py-4 font-semibold text-gray-500 w-28">Price</th>
                            <th class="text-left px-5 py-4 font-semibold text-gray-500 w-28">Tone</th>
                            <th class="text-left px-5 py-4 font-semibold text-gray-500 w-28">Template</th>
                            <th class="text-left px-5 py-4 font-semibold text-gray-500 w-28">Created</th>
                            <th class="text-right px-5 py-4 font-semibold text-gray-500 w-44">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($salesPages as $page)
                            @php
                                $tmpl = $page->template ?? 'modern';
                                $tmplIcons = [
                                    'modern' => 'layout-template',
                                    'bold' => 'zap',
                                    'elegant' => 'crown',
                                    'startup' => 'rocket',
                                    'minimal' => 'minus-square',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="px-5 py-4 text-gray-400 text-xs">
                                    {{ $salesPages->firstItem() + $loop->index }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-9 h-9 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                            <i data-lucide="shopping-bag" class="w-4 h-4 text-indigo-600"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-gray-900 truncate max-w-xs">
                                                {{ $page->product_name }}</div>
                                            <div class="text-gray-400 text-xs mt-0.5 truncate max-w-xs">
                                                {{ Str::limit($page->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-gray-800 text-xs font-semibold">{{ $page->price }}</td>
                                <td class="px-5 py-4">
                                    <span
                                        class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full">{{ ucfirst($page->tone) }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span
                                        class="bg-purple-50 text-purple-700 text-xs font-semibold px-2.5 py-1 rounded-full inline-flex items-center gap-1">
                                        <i data-lucide="{{ $tmplIcons[$tmpl] ?? 'layout-template' }}"
                                            class="w-3 h-3"></i>
                                        {{ ucfirst($tmpl) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="text-gray-700 text-xs font-medium">
                                        {{ $page->created_at->format('d M Y') }}</div>
                                    <div class="text-gray-400 text-xs">{{ $page->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('sales.show', $page->id) }}"
                                            class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1.5 rounded-lg transition inline-flex items-center gap-1">
                                            <i data-lucide="eye" class="w-3 h-3"></i> Preview
                                        </a>
                                        <a href="{{ route('sales.edit', $page->id) }}"
                                            class="bg-purple-50 hover:bg-purple-100 text-purple-700 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition">
                                            <i data-lucide="refresh-cw" class="w-3 h-3"></i>
                                        </a>
                                        <a href="{{ route('sales.export', $page->id) }}"
                                            class="bg-green-50 hover:bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition">
                                            <i data-lucide="download" class="w-3 h-3"></i>
                                        </a>
                                        <form action="{{ route('sales.destroy', $page->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this sales page?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1.5 rounded-lg transition">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($salesPages->hasPages())
                    <div class="px-5 py-4 border-t border-gray-100">{{ $salesPages->links() }}</div>
                @endif
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden space-y-3">
                @foreach ($salesPages as $page)
                    @php
                        $tmpl = $page->template ?? 'modern';
                        $tmplIcons = [
                            'modern' => 'layout-template',
                            'bold' => 'zap',
                            'elegant' => 'crown',
                            'startup' => 'rocket',
                            'minimal' => 'minus-square',
                        ];
                    @endphp
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 space-y-3">
                        <div class="flex items-start gap-3">
                            <div
                                class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i data-lucide="shopping-bag" class="w-5 h-5 text-indigo-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-900 text-sm truncate">{{ $page->product_name }}</div>
                                <div class="text-gray-400 text-xs mt-0.5">{{ $page->price }} ·
                                    {{ $page->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span
                                class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full">{{ ucfirst($page->tone) }}</span>
                            <span
                                class="bg-purple-50 text-purple-700 text-xs font-semibold px-2.5 py-1 rounded-full inline-flex items-center gap-1">
                                <i data-lucide="{{ $tmplIcons[$tmpl] ?? 'layout-template' }}" class="w-3 h-3"></i>
                                {{ ucfirst($tmpl) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 pt-1 border-t border-gray-50">
                            <a href="{{ route('sales.show', $page->id) }}"
                                class="flex-1 text-center bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-2 rounded-lg transition flex items-center justify-center gap-1">
                                <i data-lucide="eye" class="w-3 h-3"></i> Preview
                            </a>
                            <a href="{{ route('sales.edit', $page->id) }}"
                                class="flex-1 text-center bg-purple-50 hover:bg-purple-100 text-purple-700 text-xs font-semibold px-3 py-2 rounded-lg transition flex items-center justify-center gap-1">
                                <i data-lucide="refresh-cw" class="w-3 h-3"></i> Edit
                            </a>
                            <a href="{{ route('sales.export', $page->id) }}"
                                class="flex-1 text-center bg-green-50 hover:bg-green-100 text-green-700 text-xs font-semibold px-3 py-2 rounded-lg transition flex items-center justify-center gap-1">
                                <i data-lucide="download" class="w-3 h-3"></i> Export
                            </a>
                            <form action="{{ route('sales.destroy', $page->id) }}" method="POST"
                                onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold px-3 py-2 rounded-lg transition flex items-center justify-center">
                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
                @if ($salesPages->hasPages())
                    <div class="pt-2">{{ $salesPages->links() }}</div>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
