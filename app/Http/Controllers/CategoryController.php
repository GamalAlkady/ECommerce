<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\UserResource;
use App\Repositories\Category\ICategoryRepository;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    private ICategoryRepository $repo;

    public function __construct(ICategoryRepository $repo)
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
        $category=$this->repo->withoutScopes('active')->paginate();
        return view('backend.category.index')->with('categories',$category);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parent_cats=$this->repo->getParents();
        return view('backend.category.create')->with('parent_cats',$parent_cats);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryRequest $request)
    {
        $data= $request->validated();
        $data['is_parent']=$request->input('is_parent',0);
        $status = $this->repo->create($data);
        if($status){
            request()->session()->flash('success','Successfully added');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again!');
        }
        return redirect()->route('category.index');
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
     * @param Category $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
//        return $category->id;
        $parent_cats=$this->repo->getParents($category->id);
//        $category=Category::findOrFail($id);
        return view('backend.category.create')->with('category',$category)->with('parent_cats',$parent_cats);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param CategoryRequest $request
     * @param Category $category
     */
    public function update(CategoryRequest $request, Category $category)
    {
        $data = $request->validated();
        if(isset($data['is_parent'])){
            $data['parent_id']=null;
        }

        try {
            $response = $this->repo->save($category,$data);
            request()->session()->flash($response['status'], $response['msg']);
        }catch(\Exception $ex){
//            request()->session()->flash('error',$ex->getMessage());
            request()->session()->flash('error','Error occurred, Please try again!');
        }
        return redirect()->route('category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Category $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        try {
            $this->repo->delete($category);
            request()->session()->flash('success','Successfully deleted');

        }catch (\Throwable){
            request()->session()->flash('error','Error occurred, Please try again');

        }
        return back();
    }

    public function getChildByParent(Request $request){
        // return $request->all();
        $category=Category::findOrFail($request->id);
        $child_cat=Category::getChildByParentID($request->id);
        // return $child_cat;
        if(count($child_cat)<=0){
            return response()->json(['status'=>false,'msg'=>'','data'=>null]);
        }
        else{
            return response()->json(['status'=>true,'msg'=>'','data'=>$child_cat]);
        }
    }
}
