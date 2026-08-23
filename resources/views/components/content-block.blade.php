@if ($block)
    <div class="content-block content-block--{{ $blockKey }}">
        @if ($block->title)
            <h3 class="fs-6 fw-semibold">{{ $block->title }}</h3>
        @endif

        @if ($block->body)
            <div>
                {!! $block->body !!}
            </div>
        @endif
    </div>
@endif
