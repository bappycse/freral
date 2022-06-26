<?php

namespace App\Http\Controllers;

use App\Models\Division;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:divisions-list|divisions-create|divisions-edit|divisions-delete', ['only' => ['index','show']]);
         $this->middleware('permission:divisions-create', ['only' => ['create','store']]);
         $this->middleware('permission:divisions-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:divisions-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $divisions = Division::orderBy('id', 'ASC')->get();
        return view('admin.pages.settings.location.division.index', compact('divisions'));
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
        $this->validate($request,[
            'division_name' => 'required',
        ]);

        $divisions = Division::Create([
            'division_name' => $request->division_name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ]) ;

        return redirect()->route('admin.divisions.index')->with('success','Division Created successfully!');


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
            $division = Division::findOrFail($id);
            $view = view('admin.pages.settings.location.division.updateform', compact('division'))->render();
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
        $this-> validate($request,[
            'division_name' => 'required',
        ]);

        $divisionData = [
            'division_name' => $request->division_name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ] ;
        Division::where('id', $id)->update($divisionData);

        return redirect()->route('admin.divisions.index')->with('info','Division Updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Division::destroy($id);
        // return redirect()->back()->with('error','Division Deleted successfully!');
    }
}
