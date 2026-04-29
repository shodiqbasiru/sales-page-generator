<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-gray-900">Generate Sales Page</h1>
            <p class="text-xs text-gray-500 mt-0.5 hidden sm:block">Fill in your product details below</p>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">

        @if ($errors->has('error'))
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                ❌ {{ $errors->first('error') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-2xl overflow-hidden border border-gray-100">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5">
                <h3 class="text-white text-lg sm:text-xl font-bold">✨ AI Sales Page Generator</h3>
                <p class="text-indigo-200 mt-1 text-xs sm:text-sm">Fill in your product details and let AI create a
                    stunning sales page</p>
            </div>

            <form method="POST" action="{{ route('sales.store') }}" onsubmit="handleSubmit()"
                class="px-5 sm:px-8 py-6 sm:py-8 space-y-5">
                @csrf

                {{-- Row 1 --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Product / Service Name <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="product_name" value="{{ old('product_name') }}"
                            placeholder="e.g. ProMax SEO Tool"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('product_name') border-red-400 @enderror">
                        @error('product_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Price <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="price" value="{{ old('price') }}" placeholder="e.g. $99/month"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('price') border-red-400 @enderror">
                        @error('price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Product Description <span
                            class="text-red-500">*</span></label>
                    <textarea name="description" rows="3" placeholder="Describe your product or service..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Key Features --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Key Features <span
                            class="text-red-500">*</span></label>
                    <textarea name="key_features" rows="2" placeholder="e.g. Auto keyword research, Competitor analysis..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none @error('key_features') border-red-400 @enderror">{{ old('key_features') }}</textarea>
                    <p class="text-gray-400 text-xs mt-1">Separate each feature with a comma</p>
                    @error('key_features')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row 2 --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Target Audience <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="target_audience" value="{{ old('target_audience') }}"
                            placeholder="e.g. Small business owners"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('target_audience') border-red-400 @enderror">
                        @error('target_audience')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tone <span
                                class="text-red-500">*</span></label>
                        <select name="tone"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white">
                            @foreach (['professional' => 'Professional', 'casual' => 'Casual & Friendly', 'persuasive' => 'Persuasive & Bold', 'luxury' => 'Luxury & Premium', 'urgent' => 'Urgent & FOMO'] as $val => $label)
                                <option value="{{ $val }}" {{ old('tone') == $val ? 'selected' : '' }}>
                                    {{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- USP --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Unique Selling Points <span
                            class="text-gray-400 font-normal">(optional)</span></label>
                    <textarea name="unique_selling_points" rows="2" placeholder="What makes your product stand out?"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition resize-none">{{ old('unique_selling_points') }}</textarea>
                </div>

                {{-- Template --}}
                <div x-data="{ selected: '{{ old('template', 'modern') }}' }">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Design Template <span
                            class="text-red-500">*</span></label>
                    <input type="hidden" name="template" :value="selected">
                    <div class="grid grid-cols-5 gap-2 sm:gap-3">
                        @foreach ([
        'modern' => ['layout-template', 'Modern', 'Clean'],
        'bold' => ['zap', 'Bold', 'Contrast'],
        'elegant' => ['crown', 'Elegant', 'Luxury'],
        'startup' => ['rocket', 'Startup', 'Dark'],
        'minimal' => ['minus-square', 'Minimal', 'Editorial'],
    ] as $val => $t)
                            <button type="button" @click="selected = '{{ $val }}'"
                                :class="selected === '{{ $val }}' ?
                                    'border-indigo-500 bg-indigo-50 scale-105 shadow-md' :
                                    'border-gray-200 bg-white hover:border-indigo-300'"
                                class="relative border-2 rounded-xl p-2 sm:p-4 text-center transition-all duration-200 cursor-pointer">
                                <span x-show="selected === '{{ $val }}'"
                                    class="absolute -top-2 -right-2 bg-indigo-600 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center shadow">✓</span>
                                <div class="flex justify-center mb-1">
                                    <i data-lucide="{{ $t[0] }}"
                                        class="w-6 h-6 sm:w-8 sm:h-8 text-indigo-600"></i>
                                </div>
                                <div class="text-xs font-bold text-gray-800">{{ $t[1] }}</div>
                                <div class="text-xs text-gray-400 mt-0.5 hidden sm:block">{{ $t[2] }}</div>
                            </button>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        Selected: <span class="font-semibold text-indigo-600"
                            x-text="{'modern':'✨ Modern','bold':'⚡ Bold','elegant':'👑 Elegant','startup':'🚀 Startup','minimal':'🤍 Minimal'}[selected]"></span>
                    </p>
                </div>

                {{-- Submit --}}
                <div class="pt-2">
                    <button type="submit" id="submitBtn"
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-xl transition flex items-center justify-center gap-3 text-sm sm:text-base">
                        <span id="btnText" class="flex items-center gap-2">
                            <i data-lucide="sparkles" class="w-5 h-5"></i>
                            Generate Sales Page
                        </span>
                        <span id="btnLoader" class="hidden flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 22 6.477 22 12h-4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Generating...
                        </span>
                    </button>
                    <p class="text-center text-gray-400 text-xs mt-3">⏱ Usually takes 10–20 seconds</p>
                </div>
            </form>
        </div>
    </div>

    {{-- Loading Overlay --}}
    <div id="loadingOverlay"
        class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full text-center shadow-2xl">
            <svg class="animate-spin h-12 w-12 text-indigo-600 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 22 6.477 22 12h-4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <h3 class="text-lg font-bold text-gray-800 mb-2">AI is Working...</h3>
            <p class="text-gray-500 text-sm">Creating your sales page. This may take 10–20 seconds.</p>
        </div>
    </div>

    <script>
        function handleSubmit() {
            document.getElementById('btnText').classList.add('hidden');
            document.getElementById('btnLoader').classList.remove('hidden');
            document.getElementById('loadingOverlay').classList.remove('hidden');
        }
    </script>
</x-app-layout>
