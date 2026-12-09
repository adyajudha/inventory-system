<?php

namespace App\View\Components;

use App\Models\ContentBlock as ContentBlockModel;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ContentBlock extends Component
{
    public ?ContentBlockModel $block;

    /**
     * Note: the prop is named `blockKey`, not `key` — `key` is a reserved
     * attribute intercepted by Livewire/Alpine for DOM diffing and is not
     * passed through to the component as a normal prop.
     */
    public function __construct(public string $blockKey)
    {
        $this->block = config('features.content_blocks')
            ? ContentBlockModel::findByKey($blockKey)
            : null;
    }

    public function render(): View|Closure|string
    {
        return view('components.content-block');
    }
}
