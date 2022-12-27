<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsNew;
use Illuminate\Http\Request;

class WhatsNewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('dashboard.whats-new.index', [
            'whatsNew' => WhatsNew::orderBy('created_at','desc')->paginate(50)
          ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.whats-new.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $nw = WhatsNew::create($request->input());
        return view('dashboard.whats-new.show', [
            'whatsNew' => $nw
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\WhatsNew  $whatsNew
     * @return \Illuminate\Http\Response
     */
    public function show(WhatsNew $whatsNew)
    {
        return view('dashboard.whats-new.show', [
            'whatsNew' => $whatsNew
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\WhatsNew  $whatsNew
     * @return \Illuminate\Http\Response
     */
    public function edit(WhatsNew $whatsNew)
    {
        return view('dashboard.whats-new.edit', [
            'whatsNew' => $whatsNew
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\WhatsNew  $whatsNew
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, WhatsNew $whatsNew)
    {
        $whatsNew->saveupdate($request->input());
        return $this->index($request);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\WhatsNew  $whatsNew
     * @return \Illuminate\Http\Response
     */
    public function destroy(WhatsNew $whatsNew)
    {
        $whatsNew->delete();
        return [
            'message' => 'success'
        ];
    }
}
