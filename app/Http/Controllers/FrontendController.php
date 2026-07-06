<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Post;
use App\Models\Cart;
use App\Models\Brand;
use App\Repositories\Banner\IBannerRepository;
use App\Repositories\Brand\IBrandRepository;
use App\Repositories\Category\ICategoryRepository;
use App\Repositories\Post\IPostRepository;
use App\Repositories\Product\IProductRepository;
use App\User;
use Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Session;
use DB;
use Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Spatie\Newsletter\Facades\Newsletter;

class FrontendController extends Controller
{

    private ICategoryRepository $categoryRepo;
    private IProductRepository $productRepo;
    private IBrandRepository $brandRepo;
    private IPostRepository $postRepo;

    public function __construct(
        ICategoryRepository $categoryRepo,
        IProductRepository  $productRepo,
        IBrandRepository    $brandRepo,
        IPostRepository     $postRepo
    )
    {
        $this->categoryRepo = $categoryRepo;
        $this->productRepo = $productRepo;
        $this->brandRepo = $brandRepo;
        $this->postRepo = $postRepo;
    }

    public function index(Request $request)
    {
//        dd($request->user()->role);
        return redirect()->route($request->user()->role);
    }

    public function home(IBannerRepository $bannerRepo)
    {
//        return $this->categoryRepo->getParentsWithChilds();

//        $categoryRepo=app(ICategoryRepository::class);
//        return $categoryRepo->getParentsWithChilds();
        //        $featured=Product::where('status','active')->where('is_featured',1)->orderBy('price','DESC')->get();
//        $banners=Banner::where('status','active')->limit(3)->orderBy('id','DESC')->get();
//        $$category=Category::where('status','active')->limit(3)->get();
//        $posts=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
//        $products=Product::where('status','active')->orderBy('id','DESC')->limit(8)->get();
//        $data['featuredProducts']=$this->productRepo->new()->featured()->get();
        $data['banners'] = $bannerRepo->limit(settings('countBannerInFrontEnd', 3));// TODO: add count banner to config settings
//        return $latestProducts;
        $data['products'] = $this->productRepo->with('cat_info')->get();
//        $data['trendingProducts']=$this->productRepo->trend()->get();
//        $data['trendingProducts']=$this->productRepo->trend()->get();
//        $data['featuredProducts']=$data['products']->where('condition','hot');
//        return $data['featuredProducts'];
        $data['categories'] = $this->categoryRepo->select('photo')->getParents();
        $data['posts'] = $this->postRepo->limit(3);
//        $products=Product::
//         return $data['products'];
//         return $data['products'];
        return view('frontend.index', $data);
//                ->with('featured',$featured)
//                ->with('posts',$posts)
//                ->with('banners',$banners)
//                ->with('product_lists',$products)
//                ->with('category_lists',$category);
    }

    public function aboutUs()
    {
        return view('frontend.pages.about-us');
    }

    public function contact()
    {
        return view('frontend.pages.contact');
    }

    public function productDetails($slug)
    {
        $product_detail = $this->productRepo->getBySlug($slug);
//        $product_detail = Product::getProductBySlug($slug);
//        return $product_detail;
        // dd($product_detail);
        return view('frontend.pages.products.details')->with('product_detail', $product_detail);
    }

    private function prepareProducts(Request $request){
        if ($request->has('search')){
            $this->productRepo->search($request->search);
        }
        if ($request->has('price')) {
            $this->productRepo->priceBetween(explode('-', $request->query('price')));
        }

        if ($request->has('category')) {
            $this->productRepo->whereCategorySlug($request->query('category'));
        }

        if ($request->has('subCategory')) {
            $this->productRepo->whereRelationHas('subCategory',$request->query('subCategory'));
        }

        if ($request->has('category')) {
            $this->productRepo->whereCategorySlug($request->query('category'));
        }

        if ($request->has('brand')) {
            $this->productRepo->whereBrandSlug($request->query('brand'));
        }
        $data['products'] = $this->productRepo->getAll($request->query(), perPage: $request->query('show', 10));
        $data['recent_products'] = $this->productRepo->new()->orderBy('created_at')->limit(3);
        $data['brands'] = $this->brandRepo->orderBy(['title', 'asc'])->get();
        return $data;
    }
    public function products(Request $request)
    {
        $data=$this->prepareProducts($request);
//        return $data;
        return view('frontend.pages.products.index', $data);
    }

    public function productsList(Request $request)
    {
        $data=$this->prepareProducts($request);
         return view('frontend.pages.products.lists', $data);
    }

    public function productsCategory(Request $request)
    {
        $data=$this->prepareProducts($request);
         return view('frontend.pages.category_products', $data);
    }

    public function productFilter(Request $request)
    {
//        dd(app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName());
//        dd(app('router')->getRoutes()->match(app('request')->create(URL::previous()))->getName());
//        dd( url()->previous() == \route('products.list'));
//        dd( Route::currentRouteName());
//        $requestParams
        $params = [];
        if ($request->filled('show')) {
            $params[] = 'show=' . $request->show;
        }

        if ($request->filled('sortBy')) {
            $params[] = 'sortBy=' . $request->sortBy;
        }

        if ($request->filled('category')) {
            $params[] = 'category=' . $request->category;
        }

        if ($request->filled('brand')) {
            $params[] = 'brand=' . $request->brand;
        }

        if ($request->filled('price_range')) {
            $params[] = 'price=' . $request->price_range;
        }

        if ($request->filled('search')) {
            $params[] = 'search=' . $request->search;
        }

        $route=app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName();
         return redirect()->route($route, $params);
//                return redirect()->route('product-lists',$catURL.$brandURL.$priceRangeURL.$showURL.$sortByURL);
    }

    public function productSearch(Request $request)
    {
//        return $this->productRepo->search($request->search)->get();
//        $query=Product::search($request->search)->get();
//        return $query->get();
//        dd($request->search);
        $data=$this->prepareProducts($request);

        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $products = Product::orwhere('title', 'like', '%' . $request->search . '%')
            ->orwhere('slug', 'like', '%' . $request->search . '%')
            ->orwhere('description', 'like', '%' . $request->search . '%')
            ->orwhere('summary', 'like', '%' . $request->search . '%')
            ->orwhere('price', 'like', '%' . $request->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate('9');
        return view('frontend.pages.products.index',$data);
    }

    public function productBrand(Request $request)
    {
        $products = Brand::getProductByBrand($request->slug);
        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        if (request()->is('e-shop.loc/product-grids')) {
            return view('frontend.pages.product-grids')->with('products', $products->products)->with('recent_products', $recent_products);
        } else {
            return view('frontend.pages.products.lists')->with('products', $products->products)->with('recent_products', $recent_products);
        }

    }

    public function productCat(Request $request, $slug)
    {

//        dd(\Illuminate\Support\Facades\Route::currentRouteName());
//        return \Illuminate\Support\Facades\Route::getCurrentRoute();
;
//        $this->categoryRepo->with('products')->getBySlug($slug);
//        $category = Category::getProductByCat($request->slug, true);
        $category = $this->categoryRepo->with('products')->getBySlug($slug);
//         return $category;
        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

//        return $category->products[2]->rate;
        if (request()->is('e-shop.loc/product-grids')) {
            return view('frontend.pages.products.index')->with('products', $category->products)->with('recent_products', $recent_products);
        } else {
            return view('frontend.pages.products.lists')->with('products', $category->products)->with('recent_products', $recent_products);
        }

    }

    public function productSubCat(Request $request)
    {
        $products = Category::getProductBySubCat($request->sub_slug);
        // return $products;
        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        if (request()->is('e-shop.loc/product-grids')) {
            return view('frontend.pages.product-grids')->with('products', $products->sub_products)->with('recent_products', $recent_products);
        } else {
            return view('frontend.pages.products.lists')->with('products', $products->sub_products)->with('recent_products', $recent_products);
        }

    }

    public function blog()
    {
        $post = Post::query();

        if (!empty($_GET['category'])) {
            $slug = explode(',', $_GET['category']);
            // dd($slug);
            $cat_ids = PostCategory::select('id')->whereIn('slug', $slug)->pluck('id')->toArray();
            return $cat_ids;
            $post->whereIn('post_cat_id', $cat_ids);
            // return $post;
        }
        if (!empty($_GET['tag'])) {
            $slug = explode(',', $_GET['tag']);
            // dd($slug);
            $tag_ids = PostTag::select('id')->whereIn('slug', $slug)->pluck('id')->toArray();
            // return $tag_ids;
            $post->where('post_tag_id', $tag_ids);
            // return $post;
        }

        if (!empty($_GET['show'])) {
            $post = $post->where('status', 'active')->orderBy('id', 'DESC')->paginate($_GET['show']);
        } else {
            $post = $post->where('status', 'active')->orderBy('id', 'DESC')->paginate(9);
        }
        // $post=Post::where('status','active')->paginate(8);
        $rcnt_post = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog')->with('posts', $post)->with('recent_posts', $rcnt_post);
    }

    public function blogDetail($slug)
    {
        $post = Post::getPostBySlug($slug);
        $rcnt_post = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        // return $post;
        return view('frontend.pages.blog-detail')->with('post', $post)->with('recent_posts', $rcnt_post);
    }

    public function blogSearch(Request $request)
    {
        // return $request->all();
        $rcnt_post = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $posts = Post::orwhere('title', 'like', '%' . $request->search . '%')
            ->orwhere('quote', 'like', '%' . $request->search . '%')
            ->orwhere('summary', 'like', '%' . $request->search . '%')
            ->orwhere('description', 'like', '%' . $request->search . '%')
            ->orwhere('slug', 'like', '%' . $request->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate(8);
        return view('frontend.pages.blog')->with('posts', $posts)->with('recent_posts', $rcnt_post);
    }

    public function blogFilter(Request $request)
    {
        $data = $request->all();
        // return $data;
        $catURL = "";
        if (!empty($data['category'])) {
            foreach ($data['category'] as $category) {
                if (empty($catURL)) {
                    $catURL .= '&category=' . $category;
                } else {
                    $catURL .= ',' . $category;
                }
            }
        }

        $tagURL = "";
        if (!empty($data['tag'])) {
            foreach ($data['tag'] as $tag) {
                if (empty($tagURL)) {
                    $tagURL .= '&tag=' . $tag;
                } else {
                    $tagURL .= ',' . $tag;
                }
            }
        }
        // return $tagURL;
        // return $catURL;
        return redirect()->route('blog', $catURL . $tagURL);
    }

    public function blogByCategory(Request $request)
    {
        $post = PostCategory::getBlogByCategory($request->slug);
        $rcnt_post = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog')->with('posts', $post->post)->with('recent_posts', $rcnt_post);
    }

    public function blogByTag(Request $request)
    {
        // dd($request->slug);
        $post = Post::getBlogByTag($request->slug);
        // return $post;
        $rcnt_post = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog')->with('posts', $post)->with('recent_posts', $rcnt_post);
    }

    // Login
    public function login()
    {
//                dd(request()->session()->get('previousRoute'));
//        request()->session()->keep(['previousRoute']);

        return view('frontend.pages.login');
    }

    public function loginSubmit(Request $request)
    {
        $data = $request->all();
        if (Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'status' => 'active'])) {
            Session::put('user', $data['email']);
            request()->session()->flash('success', 'Successfully login');
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin');
            } else {
                return redirect()->route('user');
            }
        } else {
            request()->session()->flash('error', 'Invalid email and password pleas try again!');
            return redirect('/login');
        }
    }

    public function logout()
    {
        Session::forget('user');
        Auth::logout();
        request()->session()->flash('success', 'Logout successfully');
        return back();
    }

    public function register()
    {
        return view('frontend.pages.register');
    }

    public function registerSubmit(Request $request)
    {
        // return $request->all();
        $this->validate($request, [
            'name' => 'string|required|min:2',
            'email' => 'string|required|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);
        $data = $request->all();
        // dd($data);
        $check = $this->create($data);
        Session::put('user', $data['email']);
        if ($check) {
            request()->session()->flash('success', 'Successfully registered');
            return redirect()->route('home');
        } else {
            request()->session()->flash('error', 'Please try again!');
            return back();
        }
    }

    public function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'status' => 'active'
        ]);
    }

    // Reset password
    public function showResetForm()
    {
        return view('auth.passwords.old-reset');
    }

    public function subscribe(Request $request)
    {
        if (!Newsletter::isSubscribed($request->email)) {
            Newsletter::subscribePending($request->email);
            if (Newsletter::lastActionSucceeded()) {
                request()->session()->flash('success', 'Subscribed! Please check your email');
                return redirect()->route('home');
            } else {
                Newsletter::getLastError();
                return back()->with('error', 'Something went wrong! please try again');
            }
        } else {
            request()->session()->flash('error', 'Already Subscribed');
            return back();
        }
    }

}
