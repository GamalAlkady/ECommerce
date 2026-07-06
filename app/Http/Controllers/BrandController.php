<?php

namespace App\Http\Controllers;

use App\Repositories\Brand\IBrandRepository;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    private IBrandRepository $brandRepo;

    public function __construct(
        IBrandRepository $brandRepo
    )
    {
        $this->brandRepo = $brandRepo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $brands=$this->brandRepo->withoutScopes('active')->paginate();
        return view('backend.brand.index')->with('brands',$brands);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.brand.create');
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
            'title'=>'string|required|unique:brands',
        ]);
        $data=$request->all();

        $status=$this->brandRepo->create($data);
        if($status){
            request()->session()->flash('success','Successfully created');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('brand.index');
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
     * @param Brand $brand
     * @return \Illuminate\Http\Response
     */
    public function edit(Brand $brand)
    {
        return view('backend.brand.create')->with('brand',$brand);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Brand $brand)
    {
        $data = $v = $request->validate([
            'title'=>['string','required',Rule::unique('brands')->ignore($brand->id)],
            'status'=>'required|in:active,inactive',
        ]);

        try {
                $response = $this->brandRepo->save($brand,$data);
                request()->session()->flash($response['status'], $response['msg']);
        }catch (\Throwable $throwable){
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('brand.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Brand $brand
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brand $brand)
    {
            $status=$brand->delete();
            if($status){
                request()->session()->flash('success','Successfully deleted');
            }
            else{
                request()->session()->flash('error','Error occurred, Please try again');
            }
            return redirect()->route('brand.index');
    }
}
