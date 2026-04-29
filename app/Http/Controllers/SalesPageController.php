<?php

namespace App\Http\Controllers;

use App\Models\SalesPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SalesPageController extends Controller
{
    public function create()
    {
        return view('sales.create');
    }

    public function store(Request $request)
    {
        Log::info('Store method hit!', $request->all());
        $request->validate([
            'product_name'          => 'required|string|max:255',
            'description'           => 'required|string',
            'key_features'          => 'required|string',
            'target_audience'       => 'required|string|max:255',
            'price'                 => 'required|string|max:100',
            'unique_selling_points' => 'nullable|string',
            'tone'                  => 'required|string',
            'template'              => 'required|string',
        ]);

        $prompt = $this->buildPrompt($request);

        try {
            $apiKey = config('services.groq.api_key');
            $model  = config('services.groq.model');

            Log::info('Groq request starting...', ['model' => $model]);

            $response = Http::timeout(120)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role'    => 'system',
                            'content' => 'You are an expert copywriter and sales page designer. Generate complete, persuasive sales pages in clean HTML with inline CSS styles. Return ONLY the HTML content starting with <div. No markdown, no code blocks, no explanation whatsoever.',
                        ],
                        [
                            'role'    => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'max_tokens'  => 4000,
                    'temperature' => 0.8,
                ]);

            Log::info('Groq response status: ' . $response->status());

            if (!$response->successful()) {
                Log::error('Groq API failed', ['body' => $response->body()]);
                throw new \Exception('Groq API error: ' . $response->body());
            }

            $data          = $response->json();
            $generatedHtml = $data['choices'][0]['message']['content'] ?? null;

            Log::info('Generated HTML length: ' . strlen($generatedHtml ?? ''));

            if (!$generatedHtml) {
                throw new \Exception('No content returned from Groq.');
            }

            // Bersihkan markdown code block jika ada
            $generatedHtml = preg_replace('/^```html\s*/i', '', $generatedHtml);
            $generatedHtml = preg_replace('/^```\s*/i', '', $generatedHtml);
            $generatedHtml = preg_replace('/\s*```$/i', '', $generatedHtml);
            $generatedHtml = trim($generatedHtml);

            // Simpan ke database
            $salesPage = SalesPage::create([
                'user_id'               => Auth::id(),
                'product_name'          => $request->product_name,
                'description'           => $request->description,
                'key_features'          => $request->key_features,
                'target_audience'       => $request->target_audience,
                'price'                 => $request->price,
                'unique_selling_points' => $request->unique_selling_points,
                'tone'                  => $request->tone,
                'template'              => $request->template,
                'generated_html'        => $generatedHtml,
                'generated_raw'         => $generatedHtml,
                'status'                => 'generated',
            ]);

            Log::info('SalesPage saved with ID: ' . $salesPage->id);

            return redirect()->route('sales.show', $salesPage->id)
                ->with('success', 'Sales page generated successfully!');
        } catch (\Exception $e) {
            Log::error('Generation error: ' . $e->getMessage());
            return back()->withInput()
                ->withErrors(['error' => 'AI generation failed: ' . $e->getMessage()]);
        }
    }

    public function show(SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);
        return view('sales.show', compact('salesPage'));
    }

    public function index()
    {
        $salesPages = SalesPage::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('sales.index', compact('salesPages'));
    }

    public function destroy(SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);
        $salesPage->delete();

        return redirect()->route('sales.index')
            ->with('success', 'Sales page deleted successfully!');
    }

    public function export(SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);

        $filename = str()->slug($salesPage->product_name) . '-sales-page.html';

        return response($salesPage->generated_html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    // Halaman edit / re-generate
    public function edit(SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);
        return view('sales.edit', compact('salesPage'));
    }

    // Proses re-generate
    public function regenerate(Request $request, SalesPage $salesPage)
    {
        abort_if($salesPage->user_id !== Auth::id(), 403);

        $request->validate([
            'product_name'          => 'required|string|max:255',
            'description'           => 'required|string',
            'key_features'          => 'required|string',
            'target_audience'       => 'required|string|max:255',
            'price'                 => 'required|string|max:100',
            'unique_selling_points' => 'nullable|string',
            'tone'                  => 'required|string',
            'template' => 'required|string',
        ]);

        $prompt = $this->buildPrompt($request);

        try {
            $apiKey = config('services.groq.api_key');
            $model  = config('services.groq.model');

            Log::info('Groq regenerate starting...', ['id' => $salesPage->id]);

            $response = Http::timeout(120)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role'    => 'system',
                            'content' => 'You are an expert copywriter and sales page designer. Generate complete, persuasive sales pages in clean HTML with inline CSS styles. Return ONLY the HTML content starting with <div. No markdown, no code blocks, no explanation whatsoever.',
                        ],
                        [
                            'role'    => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'max_tokens'  => 4000,
                    'temperature' => 0.8,
                ]);

            if (!$response->successful()) {
                throw new \Exception('Groq API error: ' . $response->body());
            }

            $data          = $response->json();
            $generatedHtml = $data['choices'][0]['message']['content'] ?? null;

            if (!$generatedHtml) {
                throw new \Exception('No content returned from Groq.');
            }

            // Bersihkan markdown
            $generatedHtml = preg_replace('/^```html\s*/i', '', $generatedHtml);
            $generatedHtml = preg_replace('/^```\s*/i', '', $generatedHtml);
            $generatedHtml = preg_replace('/\s*```$/i', '', $generatedHtml);
            $generatedHtml = trim($generatedHtml);

            // Update record yang sudah ada
            $salesPage->update([
                'product_name'          => $request->product_name,
                'description'           => $request->description,
                'key_features'          => $request->key_features,
                'target_audience'       => $request->target_audience,
                'price'                 => $request->price,
                'unique_selling_points' => $request->unique_selling_points,
                'tone'                  => $request->tone,
                'template'              => $request->template,
                'generated_html'        => $generatedHtml,
                'generated_raw'         => $generatedHtml,
                'status'                => 'regenerated',
            ]);

            Log::info('SalesPage regenerated ID: ' . $salesPage->id);

            return redirect()->route('sales.show', $salesPage->id)
                ->with('success', 'Sales page regenerated successfully!');
        } catch (\Exception $e) {
            Log::error('Regenerate error: ' . $e->getMessage());
            return back()->withInput()
                ->withErrors(['error' => 'AI regeneration failed: ' . $e->getMessage()]);
        }
    }

    private function buildPrompt(Request $request): string
    {
        $templateStyle = $this->getTemplateStyle($request->template);

        return "Create a complete, persuasive sales page for the following product:

Product Name: {$request->product_name}
Description: {$request->description}
Key Features: {$request->key_features}
Target Audience: {$request->target_audience}
Price: {$request->price}
Unique Selling Points: {$request->unique_selling_points}
Tone: {$request->tone}

The sales page MUST include these sections:
1. Hero section with compelling headline & sub-headline
2. Product description section
3. Key benefits section with emoji icons
4. Features breakdown section
5. Social proof / testimonials placeholder section
6. Pricing display section
7. Strong Call-To-Action (CTA) section

{$templateStyle}

CRITICAL: Return ONLY raw HTML starting with <div. Absolutely no markdown, no code fences, no explanation.";
    }

    private function getTemplateStyle(string $template): string
    {
        $styles = [
            'modern' => "
DESIGN TEMPLATE: Modern & Clean
- White background with soft gray sections (#f8f9fa)
- Primary color: Indigo/Purple (#6366f1)
- Clean sans-serif typography, large bold headings
- Rounded cards with subtle box shadows
- Gradient hero section (indigo to purple)
- Pill-shaped CTA buttons with hover effects
- Grid layout for features (2 or 3 columns)
- Minimal, spacious feel with generous padding",

            'bold' => "
DESIGN TEMPLATE: Bold & Vibrant
- Dark background hero (#0f172a) with electric accent (#f59e0b yellow or #ef4444 red)
- High contrast black and white sections alternating
- Extra large typography, dramatic headlines
- Sharp corners, no border radius
- Full-width sections with strong visual separation
- Oversized CTA button that demands attention
- Bold feature icons with colored backgrounds
- Aggressive, energetic feel",

            'elegant' => "
DESIGN TEMPLATE: Elegant & Luxury
- Cream/ivory background (#fefce8 or #fffbf0)
- Gold accent color (#d4af37) with deep charcoal text (#1c1c1c)
- Serif font styling for headings (use font-family: Georgia, serif inline)
- Thin borders and refined spacing
- Centered layouts with generous whitespace
- Understated CTA with gold border style
- Testimonials in elegant quote boxes
- Sophisticated, premium feel",

            'startup' => "
DESIGN TEMPLATE: Startup & Tech
- Dark mode: near-black background (#0d0d0d or #111827)
- Neon accent: bright green (#00ff88) or cyan (#00d4ff)
- Monospace or futuristic font for highlights
- Glowing effects using box-shadow with accent color
- Terminal/code-style feature boxes
- Animated gradient text effect using background-clip CSS
- Grid-based bento box layout for features
- Cutting-edge, developer-focused feel",

            'minimal' => "
DESIGN TEMPLATE: Minimal & Editorial
- Pure white background (#ffffff) with black text (#000000)
- Single accent color: coral (#ff6b6b) or sage green (#87a878)
- Large typography as the main design element
- Lots of negative space, minimal decorations
- Simple underline-style section dividers
- Text-focused layout, less reliance on icons
- Small, refined CTA button
- Clean, editorial magazine feel",
        ];

        return $styles[$template] ?? $styles['modern'];
    }
}
