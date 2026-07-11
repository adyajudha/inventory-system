@if ($block)
    <div class="content-block content-block--{{ $blockKey }}">
        @if ($block->title)
            <h3 class="text-base font-semibold">{{ $block->title }}</h3>
        @endif

        @if ($block->body)
            <div class="prose prose-sm max-w-none dark:prose-invert">
                {!! $block->body !!}
            </div>
        @endif
    </div>
@endif
