<?php

namespace App\Http\Controllers;

use App\Repositories\PostCategory\IPostCategoryRepository;
use App\Repositories\PostCategory\PostCategoryRepository;
use Illuminate\Http\Request;
use App\Models\PostCategory;
use Illuminate\Validation\Rule;

class PostCategoryController extends Controller
{
    private IPostCategoryRepository $postCategoryRepo;

    public function __construct(PostCategoryRepository $postCategoryRepo)
    {
        $this->postCategoryRepo = $postCategoryRepo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $postCategory=$this->postCategoryRepo->withoutScopes('active')->paginate();
        return view('backend.postcategory.index')->with('postCategories',$postCategory);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.postcategory.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request,[
            'title'=>'string|required',
            'status'=>'required|in:active,inactive'
        ]);
        $data=$request->all();

        $status=$this->postCategoryRepo->create($data);
        if($status){
            request()->session()->flash('success','Successfully added');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('post-category.index');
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
     * @param PostCategory $postCategory
     * @return \Illuminate\Http\Response
     */
    public function edit(PostCategory $postCategory)
    {
        return view('backend.postcategory.create')->with('postCategory',$postCategory);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param PostCategory $postCategory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PostCategory $postCategory)
    {
        $data = $v = $request->validate([
            'title'=>['string','required',Rule::unique('post_categories')->ignore($postCategory->id)],
            'status'=>'required|in:active,inactive',
        ]);

        try {
            $response = $this->postCategoryRepo->save($postCategory,$data);
            request()->session()->flash($response['status'], $response['msg']);
        }catch (\Throwable $throwable){
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('post-category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $postCategory=PostCategory::findOrFail($id);

        $status=$postCategory->delete();

        if($status){
            request()->session()->flash('success','Successfully deleted');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again');
        }
        return redirect()->route('post-category.index');
    }
}
