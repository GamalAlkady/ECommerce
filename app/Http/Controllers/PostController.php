<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Repositories\Post\IPostRepository;
use App\Repositories\Post\PostRepository;
use App\Repositories\PostCategory\IPostCategoryRepository;
use App\Repositories\PostCategory\PostCategoryRepository;
use App\Repositories\PostTag\IPostTagRepository;
use App\Repositories\PostTag\PostTagRepository;
use App\Repositories\User\IUserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\User;

class PostController extends Controller
{

    private IPostRepository $postRepo;
    private IPostCategoryRepository $postCategoryRepo;
    private IPostTagRepository $postTagRepo;
    private IUserRepository $userRepo;

    public function __construct(
        PostRepository $postRepo,
        PostCategoryRepository $postCategoryRepo,
        PostTagRepository $postTagRepo,
        IUserRepository $userRepo
    )
    {
        $this->postRepo = $postRepo;
        $this->postCategoryRepo = $postCategoryRepo;
        $this->postTagRepo = $postTagRepo;
        $this->userRepo = $userRepo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
//        $posts=Post::getAllPost();
        $posts=$this->postRepo->paginate();
//        return $posts->first()->author_info;
        return view('backend.post.index')->with('posts',$posts);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories=$this->postCategoryRepo->get();
        $tags=$this->postTagRepo->get();
        $users=$this->userRepo->get();
        return view('backend.post.create')->with('users',$users)->with('categories',$categories)->with('tags',$tags);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PostRequest $request)
    {
        $data=$request->validated();
        $status=$this->postRepo->store($data);
        if($status){
            request()->session()->flash('success','Post Successfully added');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('post.index');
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
     * @param Post $post
     * @return \Illuminate\Http\Response
     */
    public function edit(Post $post)
    {
        $categories=$this->postCategoryRepo->get();
        $tags=$this->postTagRepo->get();
        $users=$this->userRepo->get();
        return view('backend.post.create')->with('categories',$categories)->with('users',$users)->with('tags',$tags)->with('post',$post);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Post $post
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Validation\ValidationException
     * @throws \Throwable
     */
    public function update(PostRequest $request, Post $post)
    {
        $data=$request->validated();
        try {
            $response = $this->postRepo->save($post,$data);
            request()->session()->flash($response['status'], $response['msg']);
        } catch (\Throwable) {
            request()->session()->flash('error', 'Please try again!!');
        }
        return redirect()->route('post.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post=Post::findOrFail($id);

        $status=$post->delete();

        if($status){
            request()->session()->flash('success','Post successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting post ');
        }
        return redirect()->route('post.index');
    }
}
