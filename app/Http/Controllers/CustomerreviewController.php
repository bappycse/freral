<?php

namespace App\Http\Controllers;

use App\Models\SocialEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helper\File;

class CustomerreviewController extends Controller
{
    //
	use File;
	function __construct()
    {
         $this->middleware('permission:social_events-list|social_events-create|social_events-edit|social_events-delete', ['only' => ['index','show']]);
         $this->middleware('permission:social_events-create', ['only' => ['create','store']]);
         $this->middleware('permission:social_events-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:social_events-delete', ['only' => ['destroy']]);
    }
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

		if( $file = $request->file('image') ) {
            $path = 'social_event/s';
            $fileName = $this->file($file,$path,290,290);
			$socialEvent = [
				'name' => $request->name,
				'customer_id' => $request->id,
				'image' => $fileName,
				'url' => '',
				'web_id' => 1,
				'status' => 0,
			];
			SocialEvent::create($socialEvent);
			return response()->json(['message' => 'Image uploaded successfully']);
        }else{
			return response()->json(['message' => 'No image uploaded'], 400);
		}
    
    }

    // public function store(Request $request)
    // {
		
		// $request->validate([
            // 'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048'
        // ]);

		// if($request->hasFile('image')) {
            // $path = 'social_event/s';
			// $file = $request->file('image');
            // $fileName = $this->file($file,$path,290,290);
			// $socialEvent = [
				// 'name' => $request->name,
				// 'customer_id' => $request->id,
				// 'image' => $fileName,
				// 'url' => '',
				// 'web_id' => 1,
				// 'status' => 0,
			// ];
			// return response()->json(['message' => 'Image uploaded successfully']);
        // }else{
			// return response()->json(['message' => 'No image uploaded'], 400);
		// }
        
       
    // }
	
	// public function imageupload(Request $request)
    // {
        // $request->validate([
            // 'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048'
        // ]);

        // if ($request->hasFile('image')) {
            // $image = $request->file('image');
            // $imageName = time() . '.' . $image->getClientOriginalExtension();
            // $image->move(public_path('images'), $imageName);

            // return response()->json(['message' => 'Image uploaded successfully']);
        // } else {
            // return response()->json(['message' => 'No image uploaded'], 400);
//         }
//     }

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
