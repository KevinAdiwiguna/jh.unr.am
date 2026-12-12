<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'title' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:180'],
            'office_phone' => ['nullable', 'string', 'max:60'],
            'mobile_phone' => ['nullable', 'string', 'max:60'],
            'fax' => ['nullable', 'string', 'max:60'],
            'office_address' => ['nullable', 'string', 'max:600'],
            'office_address_secondary' => ['nullable', 'string', 'max:600'],
            'bio_short' => ['nullable', 'string', 'max:1200'],
            'bio_extended' => ['nullable', 'string', 'max:2500'],
            'bio_full' => ['nullable', 'string'],
            'research_summary' => ['nullable', 'string', 'max:1200'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'cv' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'cv_version' => ['nullable', 'string', 'max:120'],
            'cv_updated_at' => ['nullable', 'date'],
            'orcid' => ['nullable', 'string', 'max:60'],
            'google_scholar_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'string'],
        ];
    }

    public function edit(): View
    {
        return view('admin.profile.edit', [
            'profile' => Profile::current(),
            'statuses' => ContentStatus::options(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrNew([]);
        $validated = $request->validate($this->rules());

        unset($validated['photo'], $validated['cv']);

        if ($request->boolean('remove_photo')) {
            $this->deleteFile($profile->photo_path);
            $validated['photo_path'] = null;
        }

        if ($request->boolean('remove_cv')) {
            $this->deleteFile($profile->cv_path);
            $validated['cv_path'] = null;
        }

        if ($request->hasFile('photo')) {
            $this->deleteFile($profile->photo_path);
            $validated['photo_path'] = $request->file('photo')->store('media', 'public');
        }

        if ($request->hasFile('cv')) {
            $this->deleteFile($profile->cv_path);
            $validated['cv_path'] = $request->file('cv')->store('documents', 'public');
        }

        $profile->fill($validated);

        if ($profile->status === ContentStatus::Published->value) {
            $profile->status = ContentStatus::Published;
        }

        $profile->save();

        return back()->with('status', 'Profile saved.');
    }

    private function deleteFile(?string $path): void
    {
        if (filled($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
