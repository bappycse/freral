<?php

namespace App\Http\Controllers;

use App\Models\SocialEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helper\File;

class CustomerreviewController extends Controller
{
    //
	 public function index()
    {
        $socialEvents = SocialEvent::orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.social_event.index', compact('socialEvents'));
    }


    public function create(Request $request)
    {
        
		// $fileName = time().'.'.$request->file->getClientOriginalExtension();

        // $request->file->move(public_path('social_event/s'), $fileName);
		
        $if( $file = $request->file('image') ) {
            $path = 'social_event/s';
            $fileName = $this->file($file,$path,290,290);
        }
        $socialEvent = [
            'name' => $request->name,
            'image' => $fileName,
            'url' => $request->url,
            'status' => 0,
        ];
        // return $socialEvent;
        SocialEvent::create($socialEvent);
        return redirect()->route('admin.social_events.index')->with('success', 'Social Event Created successfully!');
    }


    public function store(Request $request)
    {
		
		if( $file = $request->file('image') ) {
            $path = 'social_event/s';
            $fileName = $this->file($file,$path,290,290);
        }
        $socialEvent = [
            'name' => $request->name,
            'image' => $fileName,
            'url' => $request->url,
            'status' => 0,
        ];
        // return $socialEvent;
        SocialEvent::create($socialEvent);
        return redirect()->route('admin.social_events.index')->with('success', 'Social Event Created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $event = SocialEvent::findOrFail($id);
            $view = view('admin.pages.frontend.social_event.updateform', compact('event'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        // $this->validate($request, [
        //     'name' => 'required',
        //     'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        //     'url' => 'required',
        // ]);

        $fileName = '';
		$old_img = SocialEvent::findOrFail($id);

        if( $file = $request->file('image') ) {

            if ($old_img->image) {
				Storage::delete('public' . $old_img->image);
			}

            $path = 'social_event/s';
            $fileName = $this->file($file,$path,290,290);

        }
        $socialEvent = [
            'name' => $request->name,
            'image' => $fileName,
            'url' => $request->url,
            'status' => 1,
        ];
        // return $socialEvent;

        SocialEvent::where('id', $id)->update($socialEvent);
        return redirect()->route('admin.social_events.index')->with('info', 'Social Event Updated Successfully!');
    }

    public function destroy($id)
    {
        // $event = SocialEvent::find($id);
		// if ($event->image) {
		// 	Storage::delete('public' . $event->image);
		// }
        SocialEvent::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
    public function activeInactive(Request $request,$id)
    {
        SocialEvent::findOrFail($id)->update(array('status' =>$request->status));
        return redirect()->back() ->with('info', 'Status change successfully');
    }
}
