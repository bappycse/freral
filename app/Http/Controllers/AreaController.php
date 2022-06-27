<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\District;
use Illuminate\Http\Request;

class AreaController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:areas-list|areas-create|areas-edit|areas-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:areas-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:areas-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:areas-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 20;
        $keyword = $request->keyword;
        $district_id = $request->district_id;

        $areas = Area::orderBy('id', 'DESC')
            ->withFilters($request->keyword,$request->district_id)
            ->paginate($per_page)
            ->withPath('areas?keyword=' . $request->keyword);

        $districts = District::orderby('district_name', 'ASC')->get();

        return view('admin.pages.settings.location.area.index', compact('areas', 'districts', 'per_page', 'keyword','district_id'));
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
            'district_id' => 'required',
            'name' => 'required',
        ]);

        $areas = Area::Create([
            'district_id' => $request->district_id,
            'name' => $request->name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ]);

        return redirect()->route('admin.areas.index')->with('success', 'Area Created successfully!');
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
            $area = Area::findOrFail($id);
            $district = District::orderBy('id', 'ASC')->get();
            $view = view('admin.pages.settings.location.area.updateform', compact('area', 'district'))->render();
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
            'district_id' => 'required',
            'name' => 'required',
        ]);

        $areaData = [
            'district_id' => $request->district_id,
            'name' => $request->name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ];
        Area::where('id', $id)->update($areaData);

        return redirect()->route('admin.areas.index')->with('info', 'Area Updated successfully!');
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
