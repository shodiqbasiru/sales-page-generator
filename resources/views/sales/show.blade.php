<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div class="min-w-0 flex items-center gap-3">
                <a href="{{ route('sales.index') }}"
                    class="text-gray-400 hover:text-gray-600 transition flex-shrink-0 p-1 rounded-lg hover:bg-gray-100">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-bold text-gray-900 truncate">{{ $salesPage->product_name }}</h1>
                    <p class="text-xs text-gray-500 hidden sm:block">Live Preview</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0 flex-wrap">
                <a href="{{ route('sales.edit', $salesPage->id) }}"
                    class="bg-purple-600 hover:bg-purple-700 text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 rounded-lg transition inline-flex items-center gap-1.5">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Re-generate</span>
                </a>
                <a href="{{ route('sales.export', $salesPage->id) }}"
                    class="bg-green-600 hover:bg-green-700 text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 rounded-lg transition inline-flex items-center gap-1.5">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Export HTML</span>
                </a>
                <a href="{{ route('sales.create') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 py-2 rounded-lg transition inline-flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Generate New</span>
                </a>
            </div>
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

        {{-- Meta Info --}}
        <div class="bg-white shadow-sm rounded-2xl px-4 sm:px-6 py-3 sm:py-4 border border-gray-100">
            <div class="flex flex-wrap gap-3 sm:gap-5 text-xs sm:text-sm text-gray-600">
                <span class="flex items-center gap-1.5">
                    <i data-lucide="tag" class="w-3.5 h-3.5 text-gray-400"></i>
                    <strong>{{ $salesPage->product_name }}</strong>
                </span>
                <span class="flex items-center gap-1.5">
                    <i data-lucide="dollar-sign" class="w-3.5 h-3.5 text-gray-400"></i>
                    {{ $salesPage->price }}
                </span>
                <span class="items-center gap-1.5 hidden sm:flex">
                    <i data-lucide="users" class="w-3.5 h-3.5 text-gray-400"></i>
                    {{ $salesPage->target_audience }}
                </span>
                <span class="flex items-center gap-1.5">
                    <i data-lucide="palette" class="w-3.5 h-3.5 text-gray-400"></i>
                    {{ ucfirst($salesPage->tone) }}
                </span>
                <span class="items-center gap-1.5 hidden sm:flex">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-gray-400"></i>
                    {{ $salesPage->created_at->diffForHumans() }}
                </span>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="bg-white shadow-sm rounded-2xl overflow-hidden border border-gray-100" x-data="{ tab: 'preview' }">
            <div class="border-b border-gray-100 flex">
                <button @click="tab = 'preview'"
                    :class="tab === 'preview' ? 'border-b-2 border-indigo-600 text-indigo-600 font-semibold' :
                        'text-gray-500 hover:text-gray-700'"
                    class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm transition flex items-center gap-2">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                    Live Preview
                </button>
                <button @click="tab = 'html'"
                    :class="tab === 'html' ? 'border-b-2 border-indigo-600 text-indigo-600 font-semibold' :
                        'text-gray-500 hover:text-gray-700'"
                    class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm transition flex items-center gap-2">
                    <i data-lucide="code" class="w-4 h-4"></i>
                    HTML Source
                </button>
            </div>

            <div x-show="tab === 'preview'">
                <div class="bg-gray-200 px-4 py-2 flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    <div
                        class="flex-1 bg-white rounded-md mx-2 sm:mx-4 px-3 py-1 text-xs text-gray-400 font-mono truncate">
                        {{ $salesPage->product_name }}
                    </div>
                </div>
                <iframe id="previewFrame" class="w-full bg-white" style="height:600px; border:none;"></iframe>
            </div>

            <div x-show="tab === 'html'" class="p-4 sm:p-6">
                <div class="flex justify-end mb-3">
                    <button onclick="copyHtml()"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2">
                        <i data-lucide="clipboard" class="w-3.5 h-3.5"></i>
                        <span id="copyText">Copy HTML</span>
                    </button>
                </div>
                <pre
                    class="bg-gray-900 text-green-400 text-xs p-4 rounded-xl overflow-auto max-h-80 font-mono leading-relaxed whitespace-pre-wrap">{{ $salesPage->generated_html }}</pre>
            </div>
        </div>

        {{-- Delete --}}
        <div class="flex justify-end">
            <form action="{{ route('sales.destroy', $salesPage->id) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this sales page?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="text-red-500 hover:text-red-700 text-sm font-semibold px-4 py-2 border border-red-200 rounded-lg hover:bg-red-50 transition inline-flex items-center gap-2">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    Delete This Page
                </button>
            </form>
        </div>

    </div>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            const iframe = document.getElementById('previewFrame');
            const doc = iframe.contentDocument || iframe.contentWindow.document;
            doc.open();
            doc.write(`{!! addslashes($salesPage->generated_html) !!}`);
            doc.close();
        });

        function copyHtml() {
            const html = `{!! addslashes($salesPage->generated_html) !!}`;
            navigator.clipboard.writeText(html).then(() => {
                document.getElementById('copyText').textContent = 'Copied!';
                setTimeout(() => {
                    document.getElementById('copyText').textContent = 'Copy HTML';
                }, 2000);
            });
        }
    </script>
</x-app-layout>
