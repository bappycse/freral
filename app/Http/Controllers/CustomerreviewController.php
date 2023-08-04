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
        
		
    }


    public function store(Request $request)
    {
		
		$request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048'
        ]);

		$fileUpload = new SocialEvent;

		if($request->hasFile('image')) {
			$upload_path = public_path('social_event');
			$file_name = $request->file->getClientOriginalName();
			$generated_new_name = time() . '.' . $request->file->getClientOriginalExtension();
			$request->file->move($upload_path, $generated_new_name);
			//$file_path = $request->file('image')->storeAs('social_event', $file_name, 'public/');
			
			$socialEvent = [
				'name' => $file_name,
				'image' => $upload_path.'/'.$generated_new_name,
				'url' => "https://savershall.com/category/men-s-clothing",
				'status' => 0,
			];
			
		}else{
			return response()->json(['message' => 'No image uploaded'], 400);
		}
        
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
