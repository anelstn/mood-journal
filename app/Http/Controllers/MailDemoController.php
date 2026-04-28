<?php

namespace App\Http\Controllers;

use App\Mail\DemoEmail;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class MailDemoController extends Controller
{
    public function index()
    {
        return view('mail.demo');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'receiver_email' => 'required|email:rfc,dns|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if (config('mail.default') === 'resend' && empty(config('services.resend.key'))) {
            return back()->with('error', 'RESEND_KEY is missing in .env. Add your Resend API key to enable email sending.');
        }

        $sender = Auth::user();

        try {
            $senderEmail = filter_var($sender->email, FILTER_VALIDATE_EMAIL)
                ? $sender->email
                : (string) Config::get('mail.from.address');

            Mail::to($validated['receiver_email'])->send(
                new DemoEmail(
                    senderName: $sender->name,
                    senderEmail: $senderEmail,
                    receiverEmail: $validated['receiver_email'],
                    subjectText: $validated['subject'],
                    bodyText: $validated['message']
                )
            );

            return back()->with('success', 'Email has been sent successfully.');
        } catch (TransportExceptionInterface $e) {
            report($e);
            return back()->with(
                'error',
                'SMTP connection failed. Check internet/firewall access to smtp.gmail.com ports 587/465 and verify Gmail App Password.'
            );
        } catch (Throwable $e) {
            report($e);
            return back()->with('error', 'Email transport is unavailable now. Message sending was attempted and logged.');
        }
    }
}
