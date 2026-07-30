<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Refract\Notifications\Notification;
use Refract\Notifications\NotificationAction;

/**
 * Seeds realistic database notifications (the bell/notification-center
 * feed enabled via ->notifications() on AdminPanelProvider) for the seeded
 * admin user, so the notification UI has real data to test against instead
 * of an empty state.
 *
 * Uses Notification::sendToDatabase(), the same fluent API/wire shape a
 * real resource event would use (Notification::make(...)->success()->
 * sendToDatabase($user)) — deliberately not a raw DB insert, so this
 * doubles as a working example of the notification API. Read state and
 * timestamps are backdated afterwards (via the returned DatabaseNotification
 * record) purely for seed realism — a real caller only ever needs
 * ->sendToDatabase($notifiable).
 *
 * Idempotent: `sendToDatabase()` generates a fresh random UUID per call
 * unless the notification is given an explicit ->id() — without one, this
 * seeder would insert 10 brand-new duplicate rows on every single re-run
 * instead of replacing the previous batch. Clears this admin's existing
 * notifications first so running it repeatedly (e.g. after tweaking the
 * fixture list below) always leaves exactly this set, never a pile of
 * duplicates from every prior run.
 */
class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@test.com')->first();

        if (! $admin) {
            $this->command?->warn('NotificationSeeder: admin@test.com not found — skipping.');
            return;
        }

        $admin->notifications()->delete();

        // [title, body, status, icon override, minutes ago, read?, action, category]
        // `category` matches the keys registered via
        // AdminPanelProvider::notificationCategories() — anything left null
        // deliberately stays uncategorized to demonstrate that those still
        // show up under the built-in "All" tab.
        $notifications = [
            [
                'title'    => 'New comment awaiting moderation',
                'body'     => 'Sarah Chen commented on "Getting Started with Laravel 11".',
                'status'   => 'info',
                'icon'     => 'message-circle',
                'ago'      => 3,
                'read'     => false,
                'action'   => ['label' => 'Review comment', 'url' => '/admin/comments'],
                'category' => 'comments',
            ],
            [
                'title'    => 'Post published',
                'body'     => '"10 Tips for Better React Performance" is now live.',
                'status'   => 'success',
                'icon'     => 'file-text',
                'ago'      => 22,
                'read'     => false,
                'action'   => ['label' => 'View post', 'url' => '/admin/posts'],
                'category' => 'posts',
            ],
            [
                'title'    => 'Low stock warning',
                'body'     => 'Wireless Keyboard Pro has only 3 units left in stock.',
                'status'   => 'warning',
                'icon'     => 'package',
                'ago'      => 55,
                'read'     => false,
                'action'   => ['label' => 'View product', 'url' => '/admin/products'],
                'category' => 'orders',
            ],
            [
                'title'    => 'Invoice overdue',
                'body'     => 'Invoice #INV-1042 for Acme Corp is 5 days past due.',
                'status'   => 'danger',
                'icon'     => 'alert-circle',
                'ago'      => 130,
                'read'     => true,
                'action'   => ['label' => 'View invoice', 'url' => '/admin/invoices'],
                'category' => 'orders',
            ],
            [
                'title'    => 'New user registered',
                'body'     => 'marcus.reyes@example.com just created an account.',
                'status'   => 'info',
                'icon'     => 'user-plus',
                'ago'      => 240,
                'read'     => true,
                'action'   => ['label' => 'View user', 'url' => '/admin/users'],
                'category' => 'system',
            ],
            [
                'title'    => 'Comment marked as spam',
                'body'     => 'An automated filter flagged a comment on "Design Systems 101".',
                'status'   => 'warning',
                'icon'     => 'shield-x',
                'ago'      => 400,
                'read'     => true,
                'action'   => null,
                'category' => 'comments',
            ],
            [
                'title'    => 'Bulk delete completed',
                'body'     => '12 draft posts were deleted successfully.',
                'status'   => 'success',
                'icon'     => 'trash-2',
                'ago'      => 620,
                'read'     => true,
                'action'   => null,
                'category' => 'posts',
            ],
            [
                'title'    => 'Category created',
                'body'     => '"Lifestyle" was added to the blog category list.',
                'status'   => 'success',
                'icon'     => 'folder-plus',
                'ago'      => 900,
                'read'     => true,
                'action'   => null,
                'category' => null,
            ],
            [
                'title'    => 'Payment failed',
                'body'     => 'Invoice #INV-1038 payment could not be processed.',
                'status'   => 'danger',
                'icon'     => 'x-circle',
                'ago'      => 1500,
                'read'     => true,
                'action'   => ['label' => 'Retry payment', 'url' => '/admin/invoices'],
                'category' => 'orders',
            ],
            [
                'title'    => 'Weekly summary ready',
                'body'     => '42 new users, 18 posts published, 96 comments this week.',
                'status'   => 'info',
                'icon'     => 'bar-chart',
                'ago'      => 2880,
                'read'     => true,
                'action'   => null,
                'category' => 'system',
            ],
            // The two below (+ 'products'/'users' in
            // AdminPanelProvider::notificationCategories()) exist purely to
            // push the category tab bar to 6 entries — enough to overflow
            // the dropdown's row and exercise the "+N more" menu instead of
            // the old horizontal scrollbar.
            [
                'title'    => 'Product restocked',
                'body'     => 'Mechanical Keyboard Switches (Blue) is back in stock — 250 units.',
                'status'   => 'success',
                'icon'     => 'package-check',
                'ago'      => 75,
                'read'     => false,
                'action'   => ['label' => 'View product', 'url' => '/admin/products'],
                'category' => 'products',
            ],
            [
                'title'    => 'User role changed',
                'body'     => 'jordan.lee@example.com was promoted to editor.',
                'status'   => 'info',
                'icon'     => 'user-cog',
                'ago'      => 1800,
                'read'     => true,
                'action'   => ['label' => 'View user', 'url' => '/admin/users'],
                'category' => 'users',
            ],
        ];

        foreach ($notifications as $n) {
            $notification = Notification::make($n['title'])
                ->body($n['body'])
                ->status($n['status'])
                ->icon($n['icon'])
                ->category($n['category']);

            if ($n['action']) {
                $notification->actions([
                    NotificationAction::make('primary')
                        ->label($n['action']['label'])
                        ->url($n['action']['url']),
                ]);
            }

            $record = $notification->sendToDatabase($admin);

            if (! $record) {
                continue;
            }

            $createdAt = Carbon::now()->subMinutes($n['ago']);

            $record->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'read_at'    => $n['read'] ? $createdAt->clone()->addMinutes(2) : null,
            ])->save();
        }

        $this->command?->info('NotificationSeeder: seeded ' . count($notifications) . ' notifications for admin@test.com.');
    }
}
