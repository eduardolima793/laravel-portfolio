<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Services\SubmitContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactController extends Controller
{
    public function __invoke(ContactRequest $request, SubmitContactMessage $submit): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'subject', 'message']);
        try {
            $submit->handle($data);
        } catch (Throwable) {
            Log::warning('Contact persistence failed');

            return back()->withInput($data)->withErrors(['submission' => __('site.error')]);
        }

        return to_route('contact', app()->getLocale())->with('received', true);
    }
}
