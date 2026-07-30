<?php

namespace App\Refract\Widgets;

use App\Models\Post;
use Refract\Widgets\TableWidget;

class RecentPostsWidget extends TableWidget
{
    protected ?string $heading         = 'Recent Posts';
    protected ?string $description     = 'Latest content activity';
    // 15 (not 5) so the widget's new per-page selector (5 or 10) and
    // prev/next pagination actually have something to page through —
    // with only 5 rows, pagination controls would never appear at all.
    protected int     $limit           = 15;
    // Same interval as PostsChartWidget on purpose — the two sit side by
    // side on the dashboard, so this demonstrates the polling coordinator
    // folding their recurring polls into one _widgets/batch-data request
    // instead of two separate _widgets/data requests every 5s.
    protected ?string $pollingInterval = '5s';

    public function __construct()
    {
        parent::__construct();
        // Pairs with PostsChartWidget (columnSpan 6) to fill the 12-column
        // dashboard row evenly — 1 (one-twelfth) was far too narrow for a
        // 4-column table.
        $this->columnSpan = 6;
    }

    public function getData(): array
    {
        $rows = Post::with('category')
            ->latest()
            ->take($this->limit)
            ->get()
            ->map(fn ($p) => [
                $p->title,
                $p->status->getLabel() ?? $p->status->name,
                $p->category?->name ?? '—',
                $p->created_at->diffForHumans(),
            ])
            ->toArray();

        return [
            'columns' => ['Title', 'Status', 'Category', 'Created'],
            'rows'    => $rows,
        ];
    }

    public function getType(): string { return 'table'; }
}
