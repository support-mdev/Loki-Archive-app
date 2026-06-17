<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function failedAuthorization(): never {
        abort(403, 'Unauthorized Action');
    }
    
    public function rules(): array {
        return [
            'source' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'category' => 'required|string|in:Artifact,Norse Mythology,Variant Record,Timeline Event,Sacred Relic,Merchantry Object,Lore Entry',
            'origin' => 'required|string|max:255',
            'contact' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'tags' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ];
    }
    public function messages(): array {
        return [
            'website.url' => 'Please enter a valid URL (https://example.com)',
            'contact.email' => 'Please enter a valid email address (name@example.com)'
        ];
    }
}
