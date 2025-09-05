<?php

namespace App\Http\Controllers\Site;
use Illuminate\Http\Request;
use Mail;
use App\Http\Controllers\Controller;

class SiteController extends Controller
{
    public function index()
    {
        return view('site.index');
    }

    public function about()
    {
        return view('site.about');
    }

    public function services()
    {
        return view('site.services');
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function sendContact(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email',
        'phone' => 'nullable|string|max:20',
        'project' => 'nullable|string|max:200',
        'subject' => 'required|string|max:200',
        'content' => 'required|string',  // changé de message -> content
    ]);

    try {
            \Mail::send('site.emailcontact', $validated, function ($mail) use ($validated) {
                $mail->to('hougnilab@gmail.com')
                    ->subject('Nouveau message de contact: ' . $validated['subject']);
            });

            return back()->with('success', '✅ Votre message a été envoyé avec succès !');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Une erreur est survenue : ' . $e->getMessage());
        }
    }


}
