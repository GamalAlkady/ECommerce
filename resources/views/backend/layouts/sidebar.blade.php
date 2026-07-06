<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('admin')}}">
      <div class="sidebar-brand-icon rotate-n-15">
{{--        <i class="fas fa-laugh-wink"></i>--}}
      </div>
      <div class="sidebar-brand-text mx-3">{{settings('app_name')}}</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
      <a class="nav-link" href="{{route('admin')}}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>{{__('Dashboard')}}</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        {{__('Banner')}}
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('file-manager')}}">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>{{trans('File Manager')}}</span></a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
        <i class="fas fa-image"></i>
        <span>{{trans('Banners')}}</span>
      </a>
      <div id="collapseTwo" @class(['collapse','show'=>Request::routeIs('banner.*')]) aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
          <h6 class="collapse-header">{{__('Banners Options')}}</h6>
          <a @class(['collapse-item','active'=>Request::routeIs('banner.index')]) href="{{route('banner.index')}}">{{trans('Banners')}}</a>
          <a @class(['collapse-item','active'=>Request::routeIs('banner.create')]) href="{{route('banner.create')}}">{{trans('Add Banner')}}</a>
        </div>
      </div>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">
        <!-- Heading -->
        <div class="sidebar-heading">
            {{trans('Shopping')}}
        </div>

    <!-- Categories -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#categoryCollapse" aria-expanded="true" aria-controls="categoryCollapse">
          <i class="fas fa-sitemap"></i>
          <span>{{trans('Categories')}}</span>
        </a>
        <div id="categoryCollapse" @class(['collapse','show'=>Request::routeIs('category.*')]) aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">{{trans('Categories Options')}}</h6>
            <a @class(['collapse-item','active'=>Request::routeIs('category.index')]) href="{{route('category.index')}}">{{trans('Categories')}}</a>
            <a @class(['collapse-item','active'=>Request::routeIs('category.create')]) href="{{route('category.create')}}">{{trans('Add Category')}}</a>
          </div>
        </div>
    </li>
    {{-- Products --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#productCollapse" aria-expanded="true" aria-controls="productCollapse">
          <i class="fas fa-cubes"></i>
          <span>{{trans('Products')}}</span>
        </a>
        <div id="productCollapse" @class(['collapse','show'=>Request::routeIs('product.*')]) aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">{{trans('Products Options')}}</h6>
            <a @class(['collapse-item','active'=>Request::routeIs('product.index')]) href="{{route('product.index')}}">{{trans('Products')}}</a>
            <a @class(['collapse-item','active'=>Request::routeIs('product.create')]) href="{{route('product.create')}}">{{trans('Add Product')}}</a>
          </div>
        </div>
    </li>

    {{-- Brands --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#brandCollapse" aria-expanded="true" aria-controls="brandCollapse">
          <i class="fas fa-table"></i>
          <span>{{__('Brands')}}</span>
        </a>
        <div id="brandCollapse" @class(['collapse','show'=>Request::routeIs('brand.*')]) aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">{{__('Brands Options')}}</h6>
            <a @class(['collapse-item','active'=>Request::routeIs('brand.index')]) href="{{route('brand.index')}}">{{__('Brands')}}</a>
            <a @class(['collapse-item','active'=>Request::routeIs('brand.create')]) href="{{route('brand.create')}}">{{__('Add Brand')}}</a>
          </div>
        </div>
    </li>

    {{-- Shipping --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#shippingCollapse" aria-expanded="true" aria-controls="shippingCollapse">
          <i class="fas fa-truck"></i>
          <span>{{__('Shipping')}}</span>
        </a>
        <div id="shippingCollapse" @class(['collapse','show'=>Request::routeIs('shipping.*')]) aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">{{__('Shipping Options')}}</h6>
            <a @class(['collapse-item','active'=>Request::routeIs('shipping.index')]) href="{{route('shipping.index')}}">{{__('Shipping')}}</a>
            <a @class(['collapse-item','active'=>Request::routeIs('shipping.create')]) href="{{route('shipping.create')}}">{{__('Add Shipping')}}</a>
          </div>
        </div>
    </li>

    <!--Orders -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('order.index')}}">
            <i class="fas fa-hammer fa-chart-area"></i>
            <span>{{__('Orders')}}</span>
        </a>
    </li>

    <!-- Reviews -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('review.index')}}">
            <i class="fas fa-comments"></i>
            <span>{{__('Reviews')}}</span></a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      {{__('Posts')}}
    </div>

    <!-- Posts -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#postCollapse" aria-expanded="true" aria-controls="postCollapse">
        <i class="fas fa-fw fa-folder"></i>
        <span>{{__('Posts')}}</span>
      </a>
      <div id="postCollapse" @class(['collapse','show'=>Request::routeIs('post.*')]) aria-labelledby="headingPages" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
          <h6 class="collapse-header">{{__('Posts Options')}}</h6>
          <a @class(['collapse-item','active'=>Request::routeIs('post.index')]) href="{{route('post.index')}}">{{__('Posts')}}</a>
          <a @class(['collapse-item','active'=>Request::routeIs('post.create')]) href="{{route('post.create')}}">{{__('Add Post')}}</a>
        </div>
      </div>
    </li>

     <!-- Category -->
     <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#postCategoryCollapse" aria-expanded="true" aria-controls="postCategoryCollapse">
          <i class="fas fa-sitemap fa-folder"></i>
          <span>{{__('Categories')}}</span>
        </a>
        <div id="postCategoryCollapse" @class(['collapse','show'=>Request::routeIs('post-category.*')]) aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">{{__('Categories Options')}}</h6>
            <a @class(['collapse-item','active'=>Request::routeIs('post-category.index')]) href="{{route('post-category.index')}}">{{__('Category')}}</a>
            <a @class(['collapse-item','active'=>Request::routeIs('post-category.create')]) href="{{route('post-category.create')}}">{{__('Add Category')}}</a>
          </div>
        </div>
      </li>

      <!-- Tags -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#tagCollapse" aria-expanded="true" aria-controls="tagCollapse">
            <i class="fas fa-tags fa-folder"></i>
            <span>{{__('Tags')}}</span>
        </a>
        <div id="tagCollapse" @class(['collapse','show'=>Request::routeIs('post-tag.*')]) aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">{{__('Tags Options')}}</h6>
            <a @class(['collapse-item','active'=>Request::routeIs('post-tag.index')]) href="{{route('post-tag.index')}}">{{__('Tags')}}</a>
            <a @class(['collapse-item','active'=>Request::routeIs('post-tag.create')]) href="{{route('post-tag.create')}}">{{__('Add Tag')}}</a>
            </div>
        </div>
    </li>

      <!-- Comments -->
      <li class="nav-item">
        <a class="nav-link" href="{{route('comment.index')}}">
            <i class="fas fa-comments fa-chart-area"></i>
            <span>{{__('Comments')}}</span>
        </a>
      </li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
     <!-- Heading -->
    <div class="sidebar-heading">
        {{__('General Settings')}}
    </div>
    <li class="nav-item">
{{--        currencies  --}}
      <a class="nav-link" href="{{route('currencies.index')}}">
          <i class="fas fa-table"></i>
          <span>{{__('Currency')}}</span></a>
    </li>
{{--    coupon  --}}
    <li class="nav-item">
      <a class="nav-link" href="{{route('coupon.index')}}">
          <i class="fas fa-table"></i>
          <span>{{__('Coupon')}}</span></a>
    </li>
     <!-- Users -->
     <li class="nav-item">
        <a class="nav-link" href="{{route('users.index')}}">
            <i class="fas fa-users"></i>
            <span>{{__('Users')}}</span></a>
    </li>

    <!-- WhatsApp Templates -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#whatsappCollapse" aria-expanded="true" aria-controls="whatsappCollapse">
            <i class="fas fa-tags fa-folder"></i>
            <span>{{__('WhatsApp')}}</span>
        </a>
        <div id="whatsappCollapse" @class(['collapse','show'=>Request::routeIs('whatsapp.*')]) aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">{{__('WhatsApp Options')}}</h6>
                <a @class(['collapse-item','active'=>Request::routeIs('whatsapp.index')]) href="{{route('whatsapp.index')}}">{{__('Templates')}}</a>
                <a @class(['collapse-item','active'=>Request::routeIs('whatsapp.mapping')]) href="{{route('whatsapp.mapping')}}">{{__('Templates Mapping')}}</a>
            </div>
        </div>
    </li>

     <li class="nav-item">
        <a class="nav-link" href="{{route('whatsapp.index')}}">
            <i class="fas fa-cog"></i>
            <span>{{__('WhatsApp')}}</span></a>
    </li>

    <!-- General settings -->
     <li class="nav-item">
        <a class="nav-link" href="{{route('settings')}}">
            <i class="fas fa-cog"></i>
            <span>{{__('Settings')}}</span></a>
    </li>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
