<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Arr;

use App\Models\ContactUs;

class ContactUsController extends Controller
{
    public function getIndex() {
        return view('contact-us')->with('status', [
          'message' => 'We look forward to hearing from you.',
          'type' => 'info'
        ]);
    }

    public function postIndex(Request $request) {
        $contact_info = $request->input();
      if (Arr::has($contact_info, 'generated')) {
        $generated = new Carbon((int)round($contact_info['generated']/1000));
        $now = CarbonImmutable::now();
        $diff = $now->diffInSeconds($generated);
        if ($diff < 60) {
          $contact_info['meta'] = json_encode([
            'ip_address' => $request->ip(),
            'referer' => $request->header('referer'),
            'user_agent' => $request->header('user-agent'),
          ]);
    
          // ContactUs::create($contact_info);

          return view('contact-us')->with('status', [
            'message' => 'Your message has been sent!',
            'type' => 'success'
          ]);
        }
      }
      return view('contact-us')->with('status', [
        'message' => 'Your message has not been sent!',
        'type' => 'dark'
      ]);;
    }
}
