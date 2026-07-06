<?php

namespace App\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;
use JetBrains\PhpStorm\Pure;
use function view;

class Input extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $name,
        public string $type='text',
        public string $label='',
        public $value=null,
        public string $placeHolder='',
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form.input');
    }

    #[Pure] public function isRequired(): string
    {
        $keys=['required','req'];
        foreach ($keys as $key)
            if ($this->attributes->has($key))
                return '<span class="text-danger">*</span>';
        return '';
    }
}
