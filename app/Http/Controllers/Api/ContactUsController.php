<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort(403, "Listing not allowed");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
          'name' => 'string|required',
          'email' => 'email|required',
          'subject' => 'string|required',
          'message' => 'string|required',
          'meta' => 'nullable|array',
        ]);
        $input = $request->input();
        if ($input['meta']) {
          $input['meta'] = json_encode($input['meta']);
        }
        $new_contact = new ContactUs($input);
        if($request->user()) {
          $new_contact->user_id = $request->user()->id;
        }
        $new_contact->save();
        return response($new_contact, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ContactUs  $contact
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, String $id, ContactUs $contact)
    {
        return ContactUs::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ContactUs  $contact
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ContactUs $contact)
    {
        abort(403, "Update not allowed");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ContactUs  $contact
     * @return \Illuminate\Http\Response
     */
    public function destroy(ContactUs $contact)
    {
        abort(403, "This is a destruction-free zone");
    }
}
