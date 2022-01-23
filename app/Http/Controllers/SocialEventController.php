<?php

namespace App\Http\Controllers;

use App\Models\SocialEvent;
use Illuminate\Http\Request;
use App\Traits\ImageUpload;
use Illuminate\Support\Facades\Storage;

class SocialEventController extends Controller
{
    use ImageUpload;
    function __construct()
    {
         $this->middleware('permission:social_events-list|social_events-create|social_events-edit|social_events-delete', ['only' => ['index','store']]);
         $this->middleware('permission:social_events-create', ['only' => ['create','store']]);
         $this->middleware('permission:social_events-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:social_events-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $socialEvents = SocialEvent::orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.social_event.index', compact('socialEvents'));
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
        $this->validate($request, [
            'name' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'required',
        ]);

        if ($request->has('image')) {
            $image = $request->file('image');
            $folder = 'images/social_event';
            $imageName = $this->uploadLocal($image, null, $folder);
        }
        $socialEvent = [
            'name' => $request->name,
            'image' => $imageName,
            'url' => $request->url,
            'status' => 1,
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
    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $event = SocialEvent::find($id);
            $view = view('admin.pages.frontend.social_event.updateform', compact('event'))->render();
            return response()->json(['html' => $view]);
        }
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
        $this->validate($request, [
            'name' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'required',
        ]);
        $event = SocialEvent::find($id);
        if ($request->has('image')) {
            $image = $request->file('image');
            $folder = 'images/social_event';
            $oldfile = $event->image;

            $imageName = $this->uploadLocal($image, $oldfile, $folder);
        }
        $socialEvent = [
            'name' => $request->name,
            'image' => $imageName,
            'url' => $request->url,
            'status' => 1,
        ];
        // return $socialEvent;

        SocialEvent::where('id', $id)->update($socialEvent);
        return redirect()->route('admin.social_events.index')->with('info', 'Social Event Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $event = SocialEvent::find($id);
		if ($event->image) {
			Storage::delete('public/images/social_event/' . $event->image);
		}
        SocialEvent::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
}
