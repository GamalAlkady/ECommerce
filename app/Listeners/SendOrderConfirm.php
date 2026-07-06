<?php

namespace App\Listeners;

use App\Events\OrderConfirm;
use App\Notifications\WhatsAppNotify;
use App\Repositories\Whatsapp\IWhatsappRepository;
use App\Repositories\WhatsappMapping\IWhatsappMappingRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderConfirm
{

    private IWhatsappRepository $whatsappRepos;
    private $data;

    public function __construct(IWhatsappRepository $whatsappRepos)
    {
        $this->whatsappRepos = $whatsappRepos;
    }

    /**
     * Handle the event.
     */
    public function handle(OrderConfirm $event): void
    {
        $this->data=$event->data;
        $templates=$this->whatsappRepos->getTemplateWithMapping(['category'=>'order','active'=>1]);
        $for_customer=$templates->where('template_map.send_to','client');
        $for_admin=$templates->where('template_map.send_to','admin');
//        dd($for_customer->first()->template_map->send_to);
        $this->order($event->order);

        $this->data['to']=auth()->user()->userInfo->phone;
        $this->data['order_link']=route('user.order.show',$event->order->id);
//        dd($this->data);
        foreach ($for_customer as $template)
            auth()->user()->notify(new WhatsAppNotify($this->data,$template,$event->order));

        $this->data['to']=settings('phone');
        $this->data['order_link']=route('order.show',$event->order->id);
        foreach ($for_admin as $template)
            auth()->user()->notify(new WhatsAppNotify($this->data,$template,$event->order));
    }
    private function prepareSettingsField(){
        $this->data['staff_phone']=settings('phone');
        $this->data['period_arrive_order']=settings('period_arrive_order',24);
        $this->data['type_period']=settings('type_period','ساعة');
    }

    private function order($order){
        $this->data['client_name']=auth()->user()->name;
        $this->data['date_order']=$order->updated_at;
//        $this->data['order_link']=\request()->url().'/order/'.$order->order_number;
        $this->prepareSettingsField();

    }

}
