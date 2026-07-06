<?php

namespace App\Http\Controllers;

use App\Http\Requests\CurrencyRequest;
use App\Models\Currency;
use App\Models\Scopes\ActiveScope;
use App\Repositories\Currency\ICurrencyRepository;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CurrencyController extends Controller
{
    private ICurrencyRepository $currencyRepo;

    public function __construct(ICurrencyRepository $currencyRepo)
    {
        $this->currencyRepo = $currencyRepo;
    }

    public function index()
    {
        $currencies=$this->currencyRepo->withoutScopes('active')->paginate();
        return view('backend.currency.index',compact('currencies'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function create()
    {
        return view('backend.currency.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param CurrencyRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CurrencyRequest $request)
    {
        $data=$request->validated();
//        dd($data);
        $status=$this->currencyRepo->create($data);
        if($status){
            request()->session()->flash('success','Successfully added');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('currencies.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Currency $currency
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function edit(Currency $currency)
    {
        return view('backend.currency.create')->with('currency',$currency);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Currency $currency
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(CurrencyRequest $request,Currency $currency): \Illuminate\Http\RedirectResponse
    {
        $data=$request->validated();
        try {
        $response = $this->currencyRepo->update($currency,$data);
            request()->session()->flash($response['status'], $response['msg']);
        } catch (\Throwable $ex) {
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('currencies.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Currency $currency
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Currency $currency): \Illuminate\Http\RedirectResponse
    {
        $status=$this->currencyRepo->delete(model: $currency);
        if($status){
            request()->session()->flash('success','Successfully deleted');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('currencies.index');
    }
}
