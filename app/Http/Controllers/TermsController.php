<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TermsController extends Controller
{
    /**
     * Show the mandatory Terms and Conditions acceptance screen.
     */
    public function showAcceptance()
    {
        $user = Auth::user();
        $currentVersion = (string) config('terms.version', '1.0');
        $effectiveDate = (string) config('terms.effective_date', date('Y-m-d'));
        $isUpdatedVersion = !is_null($user->terms_accepted_at) && $user->terms_version !== $currentVersion;

        return view('terms.accept', compact(
            'user',
            'currentVersion',
            'effectiveDate',
            'isUpdatedVersion'
        ));
    }

    /**
     * Record user acceptance of the current Terms and Conditions version.
     */
    public function accept(Request $request)
    {
        $request->validate([
            'accept_terms' => ['accepted'],
        ], [
            'accept_terms.accepted' => 'You must tick the checkbox to accept the Terms and Conditions before continuing.',
        ]);

        $user = Auth::user();
        $currentVersion = (string) config('terms.version', '1.0');

        $user->terms_accepted_at = now();
        $user->terms_version = $currentVersion;
        $user->save();

        return redirect()->route('dashboard')
            ->with('success', "Terms and Conditions (Version {$currentVersion}) accepted. Welcome to SmartGate.");
    }

    /**
     * Display the Terms and Conditions page inside the dashboard navigation.
     */
    public function index()
    {
        $user = Auth::user();
        $currentVersion = (string) config('terms.version', '1.0');
        $effectiveDate = (string) config('terms.effective_date', date('Y-m-d'));

        return view('terms.index', compact(
            'user',
            'currentVersion',
            'effectiveDate'
        ));
    }
}
