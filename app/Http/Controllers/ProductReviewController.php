<?php

namespace App\Http\Controllers;

use App\Repositories\ProductReview\IProductReviewRepository;
use App\Repositories\ProductReview\ProductReviewRepository;
use Illuminate\Http\Request;
use App\Models\Product;
use Notification;
use App\Notifications\StatusNotification;
use App\User;
use App\Models\ProductReview;
class ProductReviewController extends Controller
{
    private IProductReviewRepository $productReviewRepo;

    public function __construct(ProductReviewRepository $productReviewRepo)
    {
        $this->productReviewRepo = $productReviewRepo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
//        $reviews=ProductReview::getAllReview();
        $reviews=$this->productReviewRepo->paginate();

        return view('backend.review.index')->with('reviews',$reviews);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,Product $product)
    {
        $this->validate($request,[
            'rate'=>'required|numeric|min:1'
        ]);

        //  return $product_info;
        // return $request->all();
        $data=$request->all();
        $data['product_id']=$product->id;
        $data['user_id']=$request->user()->id;
        $data['status']='active';
        // dd($data);
//        $status=ProductReview::create($data);
        $status=$this->productReviewRepo->create($data);

//        $user=User::where('role','admin')->get();
        $details=[
            'title'=>'New Product Rating!',
            'actionURL'=>route('product-detail',$product->slug),
            'fas'=>'fa-star'
        ];
        Notification::send($request->user(),new StatusNotification($details));
        if($status){
            request()->session()->flash('success','Thank you for your feedback');
        }
        else{
            request()->session()->flash('error','Something went wrong! Please try again!!');
        }
        return redirect()->back();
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
     * @param ProductReview $review
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductReview $review)
    {
        // return $review;
        return view('backend.review.edit')->with('review',$review);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param ProductReview $review
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProductReview $review)
    {
            // $product_info=Product::getProductBySlug($request->slug);
            //  return $product_info;
            $data=$request->all();
            $status=$this->productReviewRepo->save($review,$data);

            // $user=User::where('role','admin')->get();
            // return $user;
            // $details=[
            //     'title'=>'Update Product Rating!',
            //     'actionURL'=>route('product-detail',$product_info->id),
            //     'fas'=>'fa-star'
            // ];
            // Notification::send($user,new StatusNotification($details));
            if($status){
                request()->session()->flash('success','Review Successfully updated');
            }
            else{
                request()->session()->flash('error','Something went wrong! Please try again!!');
            }


        return redirect()->route('review.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param ProductReview $review
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductReview $review)
    {
        $status=$review->delete();
        if($status){
            request()->session()->flash('success','Successfully deleted review');
        }
        else{
            request()->session()->flash('error','Something went wrong! Try again');
        }
        return redirect()->route('review.index');
    }
}
