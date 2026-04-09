<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscriberController extends Controller {
  public function store(Request $request){
    $validated = $request->validate([
      'name' => 'nullable|string|max:255',
      'email' => 'required|email|unique:subscribers,email',
      'phone' => 'nullable|string|max:20'
    ]);

    $subscriber = Subscriber::create(array_merge($validated, ['source' => $request->input('source','hero')]));

    // optional: send admin email, or add to mailing list
    // Mail::to(config('mail.admin'))->send(new NewSubscriberMail($subscriber));

    return back()->with('success','Thanks! We will contact you soon.');
  }
}
