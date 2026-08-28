<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kurs;

class PageController extends Controller
{

    public function home()
    {
        return view('home');
    }

    public function kurse()
    {

        $kurse = Kurs::all(['kurs', 'bezeichnung']);
        return view('kurse', compact('kurse'));
    }

    public function anmeldung()
    {
        $kurse = Kurs::all(['kurs']);

        return view('anmeldung', compact('kurse'));
    }

    public function anmeldungSpeichern(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|min:3',
            'email'         => 'required|email',
            'kurs'          => 'required',
            'teilnahmeart'  => 'required',
            'datenschutz'   => 'required',
        ], [
            'name.required'         => 'Bitte geben Sie Ihren Namen ein.',
            'name.min'              => 'Der Name muss mindestens :min Zeichen lang sein.',

            'email.required'        => 'Bitte geben Sie Ihre E-Mail-Adresse ein.',
            'email'                 => 'Bitte geben Sie eine gültige E-Mail-Adresse ein.',

            'kurs.required'         => 'Bitte wählen Sie einen Kurs aus.',

            'teilnahmeart.required' => 'Bitte wählen Sie eine Teilnahmeart aus.',
            'teilnahmeart'          => 'Bitte wählen Sie „Vor Ort" oder „Online" aus.',

            'datenschutz'           => 'Sie müssen der Datenschutzerklärung zustimmen.',
        ]);


        return redirect('/danke')->with($validated);
    }

    public function KursAnfrage(Request $request)
    {
        $request->validate([
            'kurs' => 'required',
            'bezeichnung' => 'required',
        ]);

        return view('kurse');
    }
public function danke(){
        return view('danke');
}

}
