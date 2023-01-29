<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helper\File;

class SliderController extends Controller
{
    use File;
    function __construct()
    {
        $this->middleware('permission:sliders-list|sliders-create|sliders-edit|sliders-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:sliders-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:sliders-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:sliders-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $sliders = Slider::orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.slider.index', compact('sliders'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {

        $this->validate($request, [
            // 'title' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'photo_alt' => 'required',
            // 'url' => 'required',
            // 'phone' => 'required',
        ]);

        if ($file = $request->file('photo')) {
            $path = 'slider/s';
            $fileName = $this->file($file, $path, NUll, NUll);
        }

        $slider = [
            'title' => $request->title,
            'web_id' => $request->web_id,
            'photo' => $fileName,
            'photo_alt' => $request->photo_alt,
            'photo_description' => $request->photo_description,
            'url' => $request->url,
        ];
        //return $slider;
        Slider::create($slider);
        return redirect()->route('admin.sliders.index')->with('success', 'Slider Created successfully!');
    }


    public function show($id)
    {
        //
    }


    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $slider = Slider::findOrFail($id);
            $view = view('admin.pages.frontend.slider.updateform', compact('slider'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            // 'title' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'photo_alt' => 'required',
            // 'url' => 'required',
            // 'phone' => 'required',
        ]);

        $fileName = '';
        $old_img = Slider::find($id);

        if ($file = $request->file('photo')) {

            if ($old_img->photo) {
                Storage::delete('public' . $old_img->photo);
            }

            $path = 'slider/s';
            $fileName = $this->file($file, $path, NUll, NUll);
        } else {
            $fileName = $request->photo;
        }

        $sliderData = [
            'title' => $request->title,
            'web_id' => $request->web_id,
            'photo' => $fileName,
            'photo_alt' => $request->photo_alt,
            'photo_description' => $request->photo_description,
            'url' => $request->url,
        ];

        // return $sliderData;

        Slider::where('id', $id)->update($sliderData);

        return redirect()->route('admin.sliders.index')->with('info', 'Slider Updated Successfully!');
    }


    public function destroy($id)
    {
        //
    }

    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Slider::findOrFail($request->slider_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Slider Status change successfully');
    }
}
