<?php

namespace App\Notifications;

use Helper;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\WhatsApp\Component;
use NotificationChannels\WhatsApp\WhatsAppChannel;
use NotificationChannels\WhatsApp\WhatsAppTemplate;

class WhatsAppNotify extends Notification
{
    use Queueable;

    private $template,$data;
    private $for;
    private $templateInfo;
    private $order;

    /**
     * Create a new notification instance.
     */
    public function __construct($data,$templateInfo,$order)
    {
        $this->data=$data;
        $this->templateInfo= $templateInfo ;
        $this->order = $order;
//        dd($this->data);
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [WhatsAppChannel::class];
    }

    /**
     * Get the whatsapp representation of the notification.
     */
    public function toWhatsapp($notifiable)
    {
        $name=$this->templateInfo->template_name;
        $to=$this->data['to'];
        $lang=$this->templateInfo->language;

//        $header=$this->template['header'];
//        $body=$this->template['body'];
//        $buttons=$this->template['buttons']??[];

        $this->template = WhatsAppTemplate::create($to,$name,$lang); // Name of your configured template

         $this->parseComponent('header');
         $this->parseComponent('body');

         $this->parseButton();
//        $this->template->buttons(Component::urlButton(['home']));
//        $this->template->buttons(Component::quickReplyButton($this->template['replay']));

//        if (isset($this->template['url']))
//        $template->buttons(Component::urlButton($this->template['url'])); // List of url suffixes


        return $this->template;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }

    public  function parseComponent($type){
        $data_format=strtolower($this->templateInfo->{$type.'_data_format'}??'text');
        $params_count=$this->templateInfo->{$type.'_params_count'};
        $mapping=$this->templateInfo->template_map;
        $params=$mapping->{$type.'_params'};
//        dd($data_format);

        if (in_array('order_items',$params))
            $this->data['order_items']=$this->prepareOrderItems($this->order);

        foreach ($params as $param){
            $this->template->{$type}(Component::{$data_format}($this->data[$param]));
        }
    }

    public function parseButton()
    {
        $mapping=$this->templateInfo->template_map;
        $params=$mapping->{'button_params'};
        if (is_null($params)) return;
        foreach ($params as $param){
            $this->template->buttons(Component::{$param['type'].'Button'}([$param['value']]));
        }
    }

    private function prepareOrderItems($order){
        $items=$order->get();
        $order_items='';
        foreach ($items as $item) {
            $order_items .= $item->product->title . "\\n";
        }
        return $order_items;
    }


}
