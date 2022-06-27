<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:currencies-list|currencies-create|currencies-edit|currencies-delete', ['only' => ['index','show']]);
         $this->middleware('permission:currencies-create', ['only' => ['create','store']]);
         $this->middleware('permission:currencies-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:currencies-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $currency = Currency::orderBy('id', 'DESC')->get();
        return view('admin.pages.settings.currency.index', compact('currency'));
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
        $this -> validate($request,[
            'code' => 'required',
            'currency_name' => 'required',
            'exchange_rate' => 'required',
            'symbol' => 'required',
        ]);

        // $auto_update=implode(',', input('auto_update'));

        $currency = [
            'code' => $request->code,
            'currency_name' => $request->currency_name,
            'exchange_rate' => $request->exchange_rate,
            'symbol' => $request->symbol,
            'auto_update' => $request->auto_update,
        ];
        

        Currency::create($currency);
        return redirect()->route('admin.currencies.index')->with('success','Currency Created Successfully!');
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
		    $currency = Currency::findOrFail($id);
            $view = view('admin.pages.settings.currency.updateform', compact('currency'))->render();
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
        // $this -> validate($request,[
        //     'code' => 'required',
        //     'currency_name' => 'required',
        //     'exchange_rate' => 'required',
        //     'symbol' => 'required',
        // ]);

        $currency = [
            'code' => $request->code,
            'currency_name' => $request->currency_name,
            'exchange_rate' => $request->exchange_rate,
            'symbol' => $request->symbol,
            // 'auto_update' => $request->auto_update(0,1),
        ];

        Currency::where('id', $id)->update($currency);
        return redirect()->route('admin.currencies.index')->with('info','Currency Updated Successfully!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $currency = Currency::findOrFail($id);
        Currency::destroy($id);
        return redirect()->back()->with('error','Currency Deleted successfully!');
    }
}
