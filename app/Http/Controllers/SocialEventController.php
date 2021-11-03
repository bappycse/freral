<?php

namespace App\Http\Controllers;

use App\Models\SocialEvent;
use Illuminate\Http\Request;
use App\Traits\ImageUpload;

class SocialEventController extends Controller
{
   use ImageUpload;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $socialEvents = SocialEvent::orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.social_event.index',compact('socialEvents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
        if ($request->has('image')) {
            $image = $request->file('image');
            $folder = 'images/social_event';
            $imageName = $this->uploadLocal($image, $folder, 'public');
        }
        $socialEvent = [
            'name' => $request->name,
            'image' => $imageName,
            'url' => $request->url,
            'status' =>1,
        ];
        // return $socialEvent;
        SocialEvent::create($socialEvent);
        return redirect()->route('admin.social_events.index')->with('success', 'Social Event Created successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
