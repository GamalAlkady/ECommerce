<?php

namespace App\Http\Controllers;

use App\Http\Requests\BannerRequest;
use App\Repositories\Banner\IBannerRepository;
use App\Models\Banner;
class BannerController extends Controller
{

    private IBannerRepository $repo;

    public function __construct(IBannerRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
//        $banner=Banner::orderBy('id','DESC')->paginate(10);
        $banner=$this->repo->withoutScopes('active')->paginate();
        return view('backend.banner.index')->with('banners',$banner);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.banner.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param BannerRequest $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function store(BannerRequest $request)
    {
        $data=$request->validated();
        $status = $this->repo->create($data);
        if($status){
            request()->session()->flash('success','Successfully added');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again ');
        }
        return redirect()->route('banner.index');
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
     * @param Banner $banner
     * @return \Illuminate\Http\Response
     */
    public function edit(Banner $banner)
    {
//        $banner=Banner::findOrFail($id);
        return view('backend.banner.create')->with('banner',$banner);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param BannerRequest $request
     * @param Banner $banner
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(BannerRequest $request, Banner $banner): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validated();
        try {
            $response = $this->repo->save($banner,$data);
            request()->session()->flash($response['status'], $response['msg']);

        }catch (\Throwable $th){
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('banner.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Banner $banner
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Banner $banner)
    {
        $status = $banner->delete();
        if($status){
            request()->session()->flash('success','Successfully deleted');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('banner.index');
    }
}
