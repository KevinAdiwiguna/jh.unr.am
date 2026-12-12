<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('site.contact', [
            'profile' => Profile::current(),
        ]);
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create([
            ...$request->safe()->only(['name', 'email', 'organization', 'subject', 'message']),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('status', 'Your message has been sent. You will receive a reply at the address provided.');
    }
}
