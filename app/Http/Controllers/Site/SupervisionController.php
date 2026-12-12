<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Supervision;
use Illuminate\Contracts\View\View;

class SupervisionController extends Controller
{
    public function __invoke(): View
    {
        return view('site.supervision', [
            'profile' => Profile::current(),
            'supervisions' => Supervision::query()->published()->orderBy('sort_order')->get(),
        ]);
    }
}
