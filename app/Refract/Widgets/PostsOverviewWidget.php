<?php

namespace App\Refract\Widgets;

use App\Enums\PostStatus;
use Refract\Widgets\ResourceWidget;

/**
 * Resource Widget demo: renders in the header zone of the Posts list page,
 * scoped to the Post resource/model it's registered against (getModel()).
 */
class PostsOverviewWidget extends ResourceWidget
{
    protected ?string $heading = 'Posts Overview';

    public function getData(): array
    {
        $model     = $this->getModel();
        $total     = $model::count();
        $published = $model::where('status', PostStatus::Published)->count();

        return [
            'total'     => $total,
            'published' => $published,
            'draft'     => $total - $published,
        ];
    }
}
