<?php

namespace App\Filament\Widgets;

use App\Models\ContentBlock;
use Filament\Widgets\Widget;

class AnnouncementBannerWidget extends Widget
{
    protected string $view = 'filament.widgets.announcement-banner-widget';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return (bool) ContentBlock::findByKey('dashboard-banner');
    }

    public function getContentBlockKey(): string
    {
        return 'dashboard-banner';
    }
}
