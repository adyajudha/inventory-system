<?php

namespace App\Filament\Resources\ItemRequests\Widgets;

use App\Models\ContentBlock;
use Filament\Widgets\Widget;

class RequestPageNoticeWidget extends Widget
{
    protected string $view = 'filament.widgets.announcement-banner-widget';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return (bool) ContentBlock::findByKey('request-page-notice');
    }

    public function getContentBlockKey(): string
    {
        return 'request-page-notice';
    }
}
