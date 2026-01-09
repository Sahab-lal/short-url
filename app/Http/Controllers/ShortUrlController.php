<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ShortUrlController extends Controller
{
    /**
     * Show the form for creating a new short URL.
     */
    public function create()
    {
        if (!in_array(auth()->user()->role_id, [2, 3])) {
            abort(403, 'Unauthorized action.');
        }

        return view('short-url.create');
    }

    /**
     * Store a newly created short URL in storage.
     */
    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role_id, [2, 3])) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
        ]);

        // Generate short code if not provided
        if (empty($validated['short_code'])) {
            $validated['short_code'] = $this->generateUniqueShortCode(10);
        }

        // Create the short URL
        $shortUrl = ShortUrl::create([
            'original_url' => $validated['original_url'],
            'short_code' => $validated['short_code'],
            'user_id' => auth()->id(),
            'company_id' => auth()->user()->company_id,
            'clicks' => 0,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Short URL created successfully! Your short URL is: ' . url($shortUrl->short_code));
    }


    public function old_store(Request $request)
    {
        // Only Admin (role_id = 2) or Member (role_id = 3) can create URLs
        if (!in_array(auth()->user()->role_id, [2, 3])) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
            'short_code' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9-_]+$/',
                Rule::unique('short_urls', 'short_code')
            ],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'expires_at' => ['nullable', 'date', 'after:now'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Generate short code if not provided
        if (empty($validated['short_code'])) {
            $validated['short_code'] = $this->generateUniqueShortCode();
        }

        // Create the short URL
        $shortUrl = ShortUrl::create([
            'original_url' => $validated['original_url'],
            'short_code' => $validated['short_code'],
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
            'user_id' => auth()->id(),
            'company_id' => auth()->user()->company_id,
            'clicks' => 0,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Short URL created successfully! Your short URL is: ' . url($shortUrl->short_code));
    }

    /**
     * Redirect to the original URL from a short code.
     */
    public function redirect($shortCode)
    {
        $shortUrl = ShortUrl::where('short_code', $shortCode)->firstOrFail();

        // Check if the URL is accessible (active and not expired)
        if (!$shortUrl->isAccessible()) {
            abort(404, 'This short URL is no longer available.');
        }

        // Increment click count
        $shortUrl->incrementClicks();

        // Redirect to the original URL
        return redirect($shortUrl->original_url);
    }

    /**
     * Generate a unique short code.
     */
    private function generateUniqueShortCode($length = 6)
    {
        do {
            $shortCode = Str::random($length);
        } while (ShortUrl::where('short_code', $shortCode)->exists());

        return $shortCode;
    }
}
