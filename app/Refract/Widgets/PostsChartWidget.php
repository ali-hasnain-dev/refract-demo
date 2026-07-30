<?php

namespace App\Refract\Widgets;

use App\Models\Post;
use App\Enums\PostStatus;
use Refract\Widgets\ChartWidget;

class PostsChartWidget extends ChartWidget
{
    protected ?string $heading         = 'Posts Over Time';
    protected ?string $description     = 'Published vs Draft posts per month';
    protected string  $chartType       = 'bar';
    protected string  $color           = 'primary';
    protected bool    $isCollapsible   = true;
    protected ?string $pollingInterval = '5s';

    public function getFilters(): array
    {
        return [
            '3months'  => 'Last 3 months',
            '6months'  => 'Last 6 months',
            '12months' => 'Last 12 months',
        ];
    }

    public function getData(): array
    {
        $months = $this->activeFilter === '12months' ? 12
            : ($this->activeFilter === '3months' ? 3 : 6);

        $labels    = [];
        $published = [];
        $drafts    = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date        = now()->subMonths($i);
            $labels[]    = $date->format('M y');
            $published[] = Post::where('status', PostStatus::Published)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $drafts[]    = Post::where('status', PostStatus::Draft)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return [
            'chartType'          => $this->chartType,
            'color'              => $this->color,
            'labels'             => $labels,
            'datasets'           => [
                ['label' => 'Published', 'data' => $published, 'color' => '#10b981'],
                ['label' => 'Draft',     'data' => $drafts,    'color' => '#f59e0b'],
            ],
            'filterOptions'      => $this->getFilters(),
            'activeFilter'       => $this->activeFilter ?? '6months',
            'hasDeferredFilters' => false,
            'maxHeight'          => $this->maxHeight,
            'options'            => $this->getOptions(),
            'isCollapsible'      => $this->isCollapsible,
            'isCollapsed'        => $this->isCollapsed,
        ];
    }

    public function getType(): string { return 'chart'; }
}
