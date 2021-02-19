<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ContactUs;

class ContactUsController extends Controller
{
    public function getIndex() {
      return view('contact-us');
    }

    public function postIndex(Request $request) {
      $contact_info = $request->input();
      $contact_info['meta'] = json_encode([
        'referer' => $request->header('user-referer'),
        'user_agent' => $request->header('user-agent'),
      ]);

      ContactUs::create($contact_info);
      $request->session()->flash('status', 'Your message has been sent!');
      return view('contact-us');
    }
}
