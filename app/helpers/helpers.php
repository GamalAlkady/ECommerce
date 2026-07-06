<?php

use Illuminate\Support\Facades\DB;

if (! function_exists('settings')) {
    function settings($key, $default = null)
    {
        if (is_null($key)) {
            return new \App\Models\Setting();
        }

        if (is_array($key)) {
            return \App\Models\Setting::set($key[0], $key[1]);
        }

        $value = \App\Models\Setting::get($key);
        return is_null($value) ? value($default) : $value;
    }
}

if (!function_exists('baseCurrency')){
    function baseCurrency($column='id',bool $forget=false){
        if ($forget) {
            \App\Models\Currency::where('base',1)->update(['base'=>0]);
            session()->forget('currency');
            return null;
        }

        if (!session()->has('currency')){
            $model=\App\Models\Currency::getBase();
            if ($model)
                session()->put('currency',$model);
            else return null;
        }

        return $column==null?session('currency'):session('currency')[$column];
    }
}
if (!function_exists('setEnv')){
    function setEnv($key, $value)
    {
        if (env($key)==$value) return false;
        file_put_contents(app()->environmentFilePath(), str_replace(
            $key . '=' . env($key),
            $key . '=' . $value,
            file_get_contents(app()->environmentFilePath())
        ));
        \Illuminate\Support\Facades\Cache::forget('settings.all');
        return true;
    }
}

if (!function_exists('setEnvs')){
    function setEnvs(array $variables){
        $isChange=false;
        foreach ($variables as $key=>$value){
           if(setEnv($key,$value))$isChange=true;
        }
        return $isChange;
    }
}

if (!function_exists('currentRoute')){
    function currentRoute(): ?string
    {
        return \Illuminate\Support\Facades\Route::currentRouteName();
    }
}
if (!function_exists('get_template_list')){
    function get_template_list(){
        $result=\App\Models\WhatsappTemplate::select(DB::raw("CONCAT(template_name,' | ',language) as title"),'id')->get();
        return $result;
    }
}

if (!function_exists('getCategoryListForTemplates')){
    function getCategoryListForTemplates(){
        return ['order'];
    }
}

if (!function_exists('getListSendTo')){
    function getListSendTo(){
        return ['client','admin'];
    }
}

if (!function_exists('getMergeFields')){
    function getMergeFields(){
        return [
            ['label'=>__('Client Name'),'value'=>'client_name'],
            ['label'=>__('Client Address'),'value'=>'client_address'],
            ['label'=>__('Code Track'),'value'=>'code_track'],
            ['label'=>__('Order Items'),'value'=>'order_items'],
            ['label'=>__('Order Number'),'value'=>'order_number'],
            ['label'=>__('Order Link'),'value'=>'order_link'],
            ['label'=>__('Date Order'),'value'=>'date_order'],
            ['label'=>__('Cost'),'value'=>'sub_total'],
            ['label'=>__('Charge'),'value'=>'shipping_charge'],
            ['label'=>__('Total'),'value'=>'total_amount'],
            ['label'=>__('Period Arrive Order'),'value'=>'period_arrive_order'],
            ['label'=>__('Type Period'),'value'=>'type_period'],
            ['label'=>__('Staff Phone'),'value'=>'staff_phone'],
        ];
    }
}
