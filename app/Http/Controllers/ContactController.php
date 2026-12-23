<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use App\Services\NotifyContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactController extends Controller
{
    public function __invoke(ContactRequest $request, NotifyContact $notify): RedirectResponse
    {
        try {
            $message = ContactMessage::create($request->safe()->only(['name', 'email', 'subject', 'message']) + ['privacy_ack_at' => now()]);
        } catch (Throwable) {
            Log::warning('Contact persistence failed');

            return back()->withInput($request->safe()->only(['name', 'email', 'subject', 'message']))->withErrors(['submission' => __('site.error')]);
        }
        $notify->send($message);

        return to_route('contact', app()->getLocale())->with('received', true);
    }
}
