<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:sliders-list|sliders-create|sliders-edit|sliders-delete', ['only' => ['index','store']]);
         $this->middleware('permission:sliders-create', ['only' => ['create','store']]);
         $this->middleware('permission:sliders-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:sliders-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $sliders = Slider::orderBy('id','DESC')->get();
        return view('admin.pages.frontend.slider.index', compact('sliders'));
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
       
        $file = $request->file('photo');
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('public/images/slider/', $fileName);

        $slider = [
            'title' => $request->title,
            'photo' => $fileName,
            'photo_alt' => $request->photo_alt,
            'photo_description' => $request->photo_description,
            'url' => $request->url,
        ];
       //return $slider;
        Slider::create($slider);
        return redirect()->route('admin.sliders.index')->with('success', 'Slider Created successfully!');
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
            $slider = Slider::find($id);
            $view = view('admin.pages.frontend.slider.updateform', compact('slider'))->render();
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
            // 'title' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'photo_alt' => 'required',
            // 'url' => 'required',
            // 'phone' => 'required',
        ]);

        $fileName = '';
        $slider = Slider::find($id);
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/images/slider/', $fileName);
            if ($slider->photo) {
                Storage::delete('public/images/slider/' . $slider->photo);
            }
        } else {
            $fileName = $request->photo;
        }

        $sliderData = [
            'title' => $request->title,
            'photo' => $fileName,
            'photo_alt' => $request->photo_alt,
            'photo_description' => $request->photo_description,
            'url' => $request->url,
        ];

        //return $sliderData;

        Slider::where('id', $id)->update($sliderData);

        return redirect()->route('admin.sliders.index')->with('info','Slider Updated Successfully!');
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
