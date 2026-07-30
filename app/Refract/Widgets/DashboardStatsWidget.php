<?php

namespace App\Refract\Widgets;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Enums\PostStatus;
use Refract\Widgets\Stat;
use Refract\Widgets\StatsWidget;

class DashboardStatsWidget extends StatsWidget
{
    protected ?string $heading         = 'Dashboard Overview';
    protected ?string $description     = 'Key metrics at a glance';
    protected ?string $pollingInterval = '3s';
    // No outer card — the individual stat cards already provide their own
    // visual containment, so wrapping the whole row in a second card was
    // redundant chrome-on-chrome.
    protected bool     $card            = false;

    protected function getStats(): array
    {
        $totalUsers     = User::count();
        $newUsersWeek   = User::where('created_at', '>=', now()->subWeek())->count();
        $totalPosts     = Post::count();
        $publishedPosts = Post::where('status', PostStatus::Published)->count();
        $totalComments  = Comment::count();
        $draftPosts     = Post::where('status', PostStatus::Draft)->count();

        return [
            Stat::make('Total Users', number_format($totalUsers))
                ->description("+{$newUsersWeek} this week")
                ->descriptionColor('success')
                ->color('primary')
                ->trend($totalUsers > 0 ? round(($newUsersWeek / max($totalUsers, 1)) * 100, 1) : 0)
                ->chart($this->lastSevenDayCounts(User::class))
                ->icon('users')
                ->backgroundColor('#f5f3ff'),  // subtle violet tint

            Stat::make('Published Posts', number_format($publishedPosts))
                ->description("{$totalPosts} total · {$draftPosts} drafts")
                ->descriptionColor('info')
                ->color('success')
                ->chart($this->lastSevenDayCounts(Post::class))
                ->icon('file-text')
                // Semantic option: reuses ->color('success') automatically —
                // no separate hex value to keep in sync, and dark-mode-aware
                // by construction. See the other two cards for the raw-hex
                // ->backgroundColor() alternative (full manual control).
                ->tintedCard(),

            Stat::make('Comments', number_format($totalComments))
                ->description('Across all posts')
                ->color('warning')
                ->chart($this->lastSevenDayCounts(Comment::class))
                ->icon('message-circle')
                ->backgroundColor('#fffbeb'),  // subtle amber tint
        ];
    }

    private function lastSevenDayCounts(string $model): array
    {
        return collect(range(6, 0))
            ->map(fn ($d) => $model::whereDate('created_at', now()->subDays($d))->count())
            ->values()
            ->toArray();
    }
}
