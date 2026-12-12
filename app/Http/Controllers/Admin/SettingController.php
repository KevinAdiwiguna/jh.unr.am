<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * @return array<int, string>
     */
    private function keys(): array
    {
        return [
            'meta_title',
            'meta_description',
            'og_image',
            'footer_note',
            'contact_note',
            'collaboration_note',
            'social_google_scholar',
            'social_orcid',
            'social_linkedin',
            'social_researchgate',
        ];
    }

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'values' => collect($this->keys())
                ->mapWithKeys(fn (string $key) => [$key => Setting::get($key, '')])
                ->all(),
            'keys' => $this->keys(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'footer_note' => ['nullable', 'string', 'max:300'],
            'contact_note' => ['nullable', 'string', 'max:600'],
            'collaboration_note' => ['nullable', 'string', 'max:600'],
            'social_google_scholar' => ['nullable', 'url', 'max:255'],
            'social_orcid' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_researchgate' => ['nullable', 'url', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::put($key, $value);
        }

        return back()->with('status', 'Settings saved.');
    }
}
