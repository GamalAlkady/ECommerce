<?php

use App\Models\Message;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Order;
use App\Models\WhatsappTemplate;
use App\Models\Wishlist;
use App\Models\Shipping;
use App\Models\Cart;
use App\Repositories\Category\ICategoryRepository;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Http;
use NotificationChannels\WhatsApp\Component;

// use Auth;
class Helper
{
    public static function messageList()
    {
        return Message::whereNull('read_at')->orderBy('created_at', 'desc')->get();
    }

    public static function getAllCategory()
    {
        $category = new Category();
        $menu = $category->getAllParentWithChild();
        return $menu;
    }

    public static function getCategoriesHaveProducts()
    {
        $categoryRepo = app(ICategoryRepository::class);
        return $categoryRepo->getParents();
//        return $categoryRepo->getCategoriesHaveProducts();
    }

    public static function getCategoriesWithChilds()
    {
        $categoryRepo = app(ICategoryRepository::class);
        return $categoryRepo->getParentsWithChilds();

        if (!session()->has('categoriesWithChild')) {
            $categoryRepo = app(ICategoryRepository::class);
            session()->put('categoriesWithChild', $categoryRepo->getParentsWithChilds());
        }
        return session('categoriesWithChild');
    }

    public static function productCategoryList($option = 'all')
    {
        if ($option = 'all') {
            return Category::orderBy('id', 'DESC')->get();
        }
        return Category::has('products')->orderBy('id', 'DESC')->get();
    }

    public static function postTagList($option = 'all')
    {
        if ($option = 'all') {
            return PostTag::orderBy('id', 'desc')->get();
        }
        return PostTag::has('posts')->orderBy('id', 'desc')->get();
    }

    public static function postCategoryList($option = "all")
    {
        if ($option = 'all') {
            return PostCategory::orderBy('id', 'DESC')->get();
        }
        return PostCategory::has('posts')->orderBy('id', 'DESC')->get();
    }

    // Cart Count
    public static function cartCount($user_id = '')
    {

        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Cart::where('user_id', $user_id)->where('order_id', null)->sum('quantity');
        } else {
            return 0;
        }
    }

    // relationship cart with product
    public function product()
    {
        return $this->hasOne('App\Models\Product', 'id', 'product_id');
    }

    public static function getAllProductFromCart($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Cart::with('product')->where('user_id', $user_id)->where('order_id', null)->get();
        } else {
            return 0;
        }
    }

    // Total amount cart
    public static function totalCartPrice($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Cart::where('user_id', $user_id)->where('order_id', null)->sum('amount');
        } else {
            return 0;
        }
    }

    // Wishlist Count
    public static function wishlistCount($user_id = '')
    {

        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Wishlist::where('user_id', $user_id)->where('cart_id', null)->sum('quantity');
        } else {
            return 0;
        }
    }

    public static function getAllProductFromWishlist($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Wishlist::with('product')->where('user_id', $user_id)->where('cart_id', null)->get();
        } else {
            return 0;
        }
    }

    public static function totalWishlistPrice($user_id = '')
    {
        if (Auth::check()) {
            if ($user_id == "") $user_id = auth()->user()->id;
            return Wishlist::where('user_id', $user_id)->where('cart_id', null)->sum('amount');
        } else {
            return 0;
        }
    }

    // Total price with shipping and coupon
    public static function grandPrice($id, $user_id)
    {
        $order = Order::find($id);
//        dd($id);
        if ($order) {
            $shipping_price = (float)$order->shipping->price;
            $order_price = self::orderPrice($id, $user_id);
            return number_format((float)($order_price + $shipping_price), 2, '.', '');
        } else {
            return 0;
        }
    }


    // Admin home
    public static function earningPerMonth()
    {
        $month_data = Order::where('status', 'delivered')->get();
        // return $month_data;
        $price = 0;
        foreach ($month_data as $data) {
            $price = $data->cart_info->sum('price');
        }
        return number_format((float)($price), 2, '.', '');
    }

    public static function shipping()
    {
        return Shipping::orderBy('id', 'DESC')->get();
    }
    public static function getWhatsAppTemplate($where,$withoutMapping=false)
    {
        $templates=WhatsappTemplate::select('id','template_name', 'language', 'header_data_format', 'header_data_text',
            'body_data', 'footer_data', 'buttons_data', 'header_params_count',
            'body_params_count', 'footer_params_count');

        if ($withoutMapping==true){
            $templates->without('template_map')->where($where);
        }
        else {
            $templates->withWhereHas('template_map', function (Builder $builder) use ($where) {
                $builder->where($where);
//                $builder->select('template_id','send_to');
            });
        }
        return $templates->get();
    }

    public static function refreshWhatsappTemplates()
    {
        WhatsappTemplate::truncate();
        if (empty(config('services.whatsapp.from-phone-number-id')) && empty(config('services.whatsapp.token')) && empty(settings('phone'))) {
            return;
        }
        $whatsapp_business_account_id = config('services.whatsapp.whatsapp_business_account_id');
        $whatsapp_access_token = config('services.whatsapp.token');
        try {
            $response = Http::get('https://graph.facebook.com/v18.0/' . $whatsapp_business_account_id, [
                'fields' => 'id,name,message_templates',
                'access_token' => $whatsapp_access_token]);

            $response = $response->object();

//            return $response;
            $data = $response->message_templates->data;
            $insert_data = [];

            foreach ($data as $key => $template_data) {
                //only consider "APPROVED" templates
                if ('APPROVED' == $template_data->status) {
                    $insert_data[$key]['id'] = $template_data->id;
                    $insert_data[$key]['template_name'] = $template_data->name;
                    $insert_data[$key]['language'] = $template_data->language;

                    $insert_data[$key]['status'] = $template_data->status;
                    $insert_data[$key]['category'] = $template_data->category;

                    $components = array_column($template_data->components, null, 'type');

                    $insert_data[$key]['header_data_format'] = $components['HEADER']->format ?? '';
                    $insert_data[$key]['header_data_text'] = $components['HEADER']->text ?? null;
                    $insert_data[$key]['header_params_count'] = preg_match_all('/{{(.*?)}}/i', $components['HEADER']->text ?? '', $matches);

                    $insert_data[$key]['body_data'] = $components['BODY']->text ?? null;
                    $insert_data[$key]['body_params_count'] = preg_match_all('/{{(.*?)}}/i', $components['BODY']->text, $matches);

                    $insert_data[$key]['footer_data'] = $components['FOOTER']->text ?? null;
                    $insert_data[$key]['footer_params_count'] = preg_match_all('/{{(.*?)}}/i', $components['FOOTER']->text ?? null, $matches);

                    $insert_data[$key]['buttons_data'] = json_encode($components['BUTTONS'] ?? null);
                }
            }

            \App\Models\WhatsappTemplate::upsert($insert_data,['template_id']);
        } catch (\Illuminate\Http\Client\ConnectionException) {
            request()->session()->flush('error', "Couldn't download templates whatsapp. Be sure you have good connection");
        }
    }
}

class WhatsApp
{
    private $template,$mergeFields=[];


    public static function parseComponent($type,$data)
    {
        $templateInfo=self::getTemplateInfo(['category'=>'product']);
        $data_format=strtolower($templateInfo->{$type.'_data_format'});
        $params_count=$templateInfo->{$type.'_params_count'};
        $mapping=$templateInfo->template_map[0];
        $params=$mapping->{$type.'_params'};
        $buttons=$templateInfo->buttons_data;

        return [$templateInfo,'format'=>$data_format,'count'=>$params_count,
            'params'=>$params
//            'buttons'=>$buttons['buttons'][0]
        ];
    }
    public static function orderProduct($data, $items)
    {
        $template['name'] = 'order_products';
        $template['to'] = $data['phone'];
        if (app()->isLocale('ar')) $template['lang'] = 'ar';

        $template['header'] = Component::text("{$data['name']}");



        $currency = baseCurrency('name');
        $template['body'] = [
            Component::text($data['order_items']),
            Component::text($data['sub_total'] . " " . $currency),
            Component::text($data['shipping_charge'] . " " . $currency),
            Component::text($data['total_amount'] . " " . $currency),
            Component::text(settings('period_arrive_order', settings('period_arrive_order', 24))), //TODO: add {period_arrive_order} to settings
            Component::text(settings('type_period', 'ساعة')), //TODO: add {type_period} to settings
            Component::text(settings('phone', 967777555632))
        ];
        $template['buttons'] = [Component::urlButton(['home'])];
        return $template;
    }

    public static function getTemplateInfo($where)
    {
        $templates=WhatsappTemplate::select('id','template_name', 'language', 'header_data_format', 'header_data_text',
            'body_data', 'footer_data', 'buttons_data', 'header_params_count',
            'body_params_count', 'footer_params_count')
            ->withWhereHas('template_map',function (Builder $builder) use($where){
                $builder->where($where);

//                $builder->select('template_id','send_to');
            })->first();
        return $templates;
    }

    public function product(){

    }
    public static function getCustomUser($id=null,$as='client'){
        $user=\App\User::select(
            [
                "name as {$as}_name"
            ]);
        if ($id) return $user->firstWhere('id',$id);
        return $user->get();
    }

}

?>
