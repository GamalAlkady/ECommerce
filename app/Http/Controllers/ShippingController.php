<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShippingRequest;
use App\Repositories\Currency\ICurrencyRepository;
use App\Repositories\Shipping\IShippingRepository;
use App\Repositories\Shipping\ShippingRepository;
use Illuminate\Http\Request;
use App\Models\Shipping;

class ShippingController extends Controller
{

    private IShippingRepository $shippingRepo;
    private ICurrencyRepository $currencyRepo;

    public function __construct(
        ShippingRepository $shippingRepo,
        ICurrencyRepository $currencyRepo
    )
    {
        $this->shippingRepo = $shippingRepo;
        $this->currencyRepo = $currencyRepo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $shipping = $this->shippingRepo->paginate();
        return view('backend.shipping.index')->with('shippings', $shipping);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $currencies=$this->currencyRepo->getArray();
        return view('backend.shipping.create',compact('currencies'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ShippingRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(ShippingRequest $request)
    {
        $data = $request->validated();
        // return $data;
        $status = $this->shippingRepo->create($data);
        if ($status) {
            request()->session()->flash('success', 'Successfully created');
        } else {
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('shipping.index');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Shipping $shipping
     * @return \Illuminate\Http\Response
     */
    public function edit(Shipping $shipping)
    {
        $currencies=$this->currencyRepo->getArray();
        return view('backend.shipping.create',compact('shipping','currencies'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ShippingRequest $request
     * @param Shipping $shipping
     * @return \Illuminate\Http\Response
     */
    public function update(ShippingRequest $request, Shipping $shipping)
    {
        $data = $request->validated();
        try {
            $response = $this->shippingRepo->save($shipping, $data);
            request()->session()->flash($response['status'], $response['msg']);
        } catch (\Throwable) {
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('shipping.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Shipping $shipping
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shipping $shipping)
    {
        $status = $shipping->delete();
        if ($status) {
            request()->session()->flash('success', 'Successfully deleted');
        } else {
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('shipping.index');
    }
}
