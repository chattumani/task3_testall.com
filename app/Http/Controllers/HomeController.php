<?php
namespace App\Http\Controllers;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller {
  public function index(){
    
    return view('home');
  }
  public function about(){
        return view('about');
    }
	
  public function privacy(){
    return view('privacy-policy');
   }
   
  public function terms(){
    return view('terms');
   }
   
   public function contact(){
    return view('contact');
   }
   public function storeContact(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name'  => 'nullable|string|max:255',
        'email'      => 'required|email|max:255',
        'phone'      => 'nullable|string|max:20',
    ]);

    ContactSubmission::create($validated);
	 Mail::to('manish.chturvedi@gmail.com')->send(new ContactFormSubmitted($validated));

    return redirect()->back()->with('success', 'Thank you for contacting us! We will respond within 24 hours.');
}
public function thankyou()
{
    return view('frontend.en.thanku');
}

}
