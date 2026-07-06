<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use JetBrains\PhpStorm\Pure;

class Select extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $name,
        public  $options=[],
        public  $firstOption=null,
        public string $label='',
        public array $keys=['val'=>'id','label'=>'title'],
        public string $valueOption='id',
        public string $labelOption='title',
        public $selected=null,
    )
    {
        if (empty($this->label)) $this->label=$this->name;

//        foreach ($this->items as $item)
//            dd($item['id']);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.select');
    }

   public function isRequired(): string
    {
        $keys=['required','req'];
        foreach ($keys as $key)
            if ($this->attributes->has($key))
                return '<span class="text-danger">*</span>';
        return '';
    }
}
