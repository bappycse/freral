<?php

namespace App\Http\Controllers;

use App\Models\EurTube;
use Illuminate\Http\Request;

class EuTubeController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:eutube-list|eutube-create|eutube-edit|eutube-delete', ['only' => ['index','show']]);
         $this->middleware('permission:eutube-create', ['only' => ['create','store']]);
         $this->middleware('permission:eutube-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:eutube-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $eutubes = EurTube::orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.eutube.index', compact('eutubes'));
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
            'embeded_code' => 'required',
        ]);

        $eutube = [
            'embeded_code' => $request->embeded_code,
        ];
        // return $blog;
        EurTube::create($eutube);
        return redirect()->route('admin.eutube.index')->with('success', 'EuTube Created successfully!');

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
		    $eutube = EurTube::find($id);
            $view = view('admin.pages.frontend.eutube.updateform',compact('eutube'))->render();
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
            'embeded_code' => 'required',
        ]);

		$eutube = [
            'embeded_code' => $request->embeded_code,
            'status' => $request->status,
        ];

        // return $warehouseData;

        EurTube::where('id', $id)->update($eutube);

        return redirect()->route('admin.eutube.index')->with('info','EuTube Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $blog = EurTube::find($id);
        EurTube::destroy($id);
        return redirect()->back()->with('error','EuTube Deleted successfully!');
    }
}
