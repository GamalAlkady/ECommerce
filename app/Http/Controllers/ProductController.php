<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductsRequest;
use App\Repositories\Brand\IBrandRepository;
use App\Repositories\Category\ICategoryRepository;
use App\Repositories\Currency\ICurrencyRepository;
use App\Repositories\Product\IProductRepository;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{

    private IProductRepository $productRepo;
    private IBrandRepository $brandRepo;
    private ICategoryRepository $categoryRepo;
    private ICurrencyRepository $currencyRepo;

    public function __construct(
        IProductRepository  $productRepo,
        IBrandRepository    $brandRepo,
        ICategoryRepository $categoryRepo,
        ICurrencyRepository $currencyRepo
    )
    {
        $this->productRepo = $productRepo;
        $this->brandRepo = $brandRepo;
        $this->categoryRepo = $categoryRepo;
        $this->currencyRepo = $currencyRepo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function index()
    {
//        $products=Product::getAllProduct();
        $products = $this->productRepo->withoutScopes('active')->paginate();
        return view('backend.product.index')->with('products', $products);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function create()
    {
        $brands = $this->brandRepo->get();
        $categories = $this->categoryRepo->getParents();
        $currencies = $this->currencyRepo->getArray();
        return view('backend.product.create', compact('currencies', 'categories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ProductsRequest $request)
    {
        $data = $request->validated();
        $status = $this->productRepo->create($data);
        if ($status) {
            request()->session()->flash('success', 'Successfully added');
        } else {
            request()->session()->flash('error', 'Please try again!!');
        }
        return redirect()->route('product.index');

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function show(Product $product)
    {
        return view('backend.product.show')->with('product_detail', $product);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application
     */
    public function edit(Product $product)
    {
        $brands = $this->brandRepo->get();
        $categories = $this->categoryRepo->getParents();
        $currencies = $this->currencyRepo->getArray();
        return view('backend.product.create', compact('product', 'brands', 'categories', 'currencies'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ProductsRequest $request, Product $product)
    {
        $data = $request->all();
        $data['is_featured'] = $request->boolean('is_featured');
//        return $data;
        try {
            $response = $this->productRepo->update($product,$data);
            request()->session()->flash($response['status'], $response['msg']);
        } catch (\Throwable) {
            request()->session()->flash('error', 'Please try again!!');
        }
        return redirect()->route('product.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Product $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Product $product)
    {
        $status = $product->delete();
        if ($status) {
            request()->session()->flash('success', 'Product successfully deleted');
        } else {
            request()->session()->flash('error', 'Error while deleting product');
        }
        return redirect()->route('product.index');
    }
}
