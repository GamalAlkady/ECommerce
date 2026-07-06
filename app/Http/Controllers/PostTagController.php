<?php

namespace App\Http\Controllers;

use App\Repositories\BaseRepository\IBaseRepository;
use App\Repositories\PostTag\IPostTagRepository;
use App\Repositories\PostTag\PostTagRepository;
use Illuminate\Http\Request;
use App\Models\PostTag;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostTagController extends Controller
{

    private IPostTagRepository $tagRepo;

    public function __construct(PostTagRepository $tagRepo)
    {
        $this->tagRepo = $tagRepo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $postTag=$this->tagRepo->withoutScopes('active')->paginate();
        return view('backend.posttag.index')->with('postTags',$postTag);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.posttag.create');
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
            'title'=>'string|required',
            'status'=>'required|in:active,inactive'
        ]);
        $data=$request->all();

        $status=$this->tagRepo->create($data);
        if($status){
            request()->session()->flash('success','Successfully added');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('post-tag.index');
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
    public function edit(PostTag $postTag)
    {
        return view('backend.posttag.create')->with('postTag',$postTag);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param PostTag $postTag
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, PostTag $postTag)
    {
        $data = $v = $request->validate([
            'title'=>['string','required',Rule::unique('post_categories')->ignore($postTag->id)],
            'status'=>'required|in:active,inactive',
        ]);
        try {
            $response = $this->tagRepo->save($postTag,$data);
            request()->session()->flash($response['status'], $response['msg']);
        }catch (\Throwable $throwable){
            request()->session()->flash('error','Error, Please try again');
        }
        return redirect()->route('post-tag.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $postTag=PostTag::findOrFail($id);

        $status=$postTag->delete();

        if($status){
            request()->session()->flash('success','Post Tag successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting post tag');
        }
        return redirect()->route('post-tag.index');
    }
}
