<?php

namespace App\Providers\Refract;

use Refract\Panel;
use Refract\PanelProvider;
use Refract\Panels\Enums\GlobalSearchPlacement;
use Refract\Notifications\Enums\NotificationsLayout;
use Refract\Notifications\Enums\NotificationsSize;
use Refract\Notifications\Enums\NotificationsLoadMoreMode;
use Refract\Notifications\Enums\NotificationsInfiniteScrollLoader;
use App\Refract\Widgets\DashboardStatsWidget;
use App\Refract\Widgets\PostsChartWidget;
use App\Refract\Widgets\RecentPostsWidget;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->login()
            ->brand('Laravel')
            ->font('inter')
            ->theme('neutral')
            ->defaultThemeMode('light')
            ->registration()
            ->forgotPassword()
            ->widgets([
                DashboardStatsWidget::class,
                PostsChartWidget::class,
                RecentPostsWidget::class,
            ])
            ->sidebarCollapsibleOnDesktop()
            // ->topbar(false)
            ->globalSearch()
            // Center is the most visibly-distinct placement to eyeball —
            // Left is the new default (indistinguishable here from the old
            // behavior), Right only reads differently once breadcrumbs are
            // in the topbar header (->breadcrumbsPosition('header'), not set
            // in this demo). Swap to ::Left (or drop the call entirely) or
            // ::Right to compare.
            ->globalSearchPlacement(GlobalSearchPlacement::Center)
            ->notifications()
            ->notificationsLayout(NotificationsLayout::Dropdown)
            // Medium — a little larger than the Small default in both
            // directions. Try ::Large for the full jump, or drop the call to
            // go back to Small.
            ->notificationsSize(NotificationsSize::Large)
            // Lowered from the 20-default purely so the ~12-item seed set
            // below actually spans multiple pages — otherwise there'd be
            // nothing to load-more/infinite-scroll into and the two options
            // below would have nothing to demonstrate.
            ->notificationsPageSize(5)
            // Infinite — auto-loads the next page near the bottom instead of
            // a "Load more" button; Skeleton shows placeholder rows while it
            // fetches instead of a small spinner. Swap loadMoreMode back to
            // ::Button (the default) to compare.
            ->notificationsLoadMoreMode(NotificationsLoadMoreMode::Infinite)
            ->notificationsInfiniteScrollLoader(NotificationsInfiniteScrollLoader::Skeleton)
            // true is already the default — spelled out here so it's obvious
            // this is the setting to flip off if the arrival flash (see
            // ->notificationsQuery() below, which makes new-vs-existing
            // ordering visible) is ever distracting.
            ->notificationsAnimateNewItems(true)
            // ->notificationCategories([
            //     'posts'    => 'Posts',
            //     'comments' => 'Comments',
            //     'orders'   => 'Orders',
            //     'system'   => 'System',
            //     // Two extra categories purely to push the tab bar past what
            //     // fits in one row — demonstrates the "+N more" overflow
            //     // dropdown instead of the old horizontal-scroll behavior.
            //     'products' => 'Products',
            //     'users'    => 'Users',
            // ])
            // Demonstrates ->notificationsQuery(): unread notifications float
            // to the top regardless of age, then newest-first within each
            // group — NotificationSeeder's read/unread mix (see its "read"
            // column) makes this visibly different from the plain
            // newest-first default when you open the bell.
            ->notificationsQuery(function ($query) {
                $query->orderByRaw('read_at IS NOT NULL')->orderByDesc('created_at');
            });

        // Resources in app/Refract/ are auto-discovered — no need to list them here.
    }
}
