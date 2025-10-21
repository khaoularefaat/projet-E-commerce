<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
{
    $contacts = Contact::all();
    return view('contacts.index', compact('contacts'));
}

public function create()
{
    return view('contacts.create');
}

public function store(Request $request)
{
    $request->validate([
        'phone'   => 'required|string|max:20',
        'subject' => 'required|string|max:255',
        'message' => 'required|string|max:255',
    ]);

    Contact::create([
        'user_id' => Auth::id(),
        'phone'   => $request->phone,
        'subject' => $request->subject,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Message sent successfully!');
}

public function destroy(Contact $contact)
{
    $contact->delete();
    return back()->with('success', 'Message deleted successfully!');
}


}
