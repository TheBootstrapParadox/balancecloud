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
        'ip_address' => $request->ip(),
        'referer' => $request->header('user-referer'),
        'user_agent' => $request->header('user-agent'),
      ]);

      ContactUs::create($contact_info);
      return view('contact-us')->with('status', 'Your message has been sent!');
    }
}
