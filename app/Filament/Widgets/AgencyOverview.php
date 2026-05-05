<?php

namespace App\Filament\Widgets;

use App\Models\Download;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Project;
use App\Models\ResourceDownload;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AgencyOverview extends BaseWidget
{
    protected ?string $heading = 'Agency Overview';

    protected function getStats(): array
    {
        $monthStart = now()->startOfMonth();

        $revenue = Order::query()
            ->where('payment_status', 'paid')
            ->where('paid_at', '>=', $monthStart)
            ->sum('total');

        return [
            Stat::make('New leads this week', Lead::query()->where('created_at', '>=', now()->subWeek())->count())
                ->description('Fresh enquiries to review')
                ->color('info'),
            Stat::make('Pending follow-ups', Lead::query()->whereNotNull('follow_up_at')->where('follow_up_at', '<=', now()->addWeek())->whereNotIn('status', ['won', 'lost'])->count())
                ->description('Due within 7 days')
                ->color('warning'),
            Stat::make('Overdue follow-ups', Lead::query()->dueForFollowUp()->count())
                ->description('Need attention now')
                ->color('danger'),
            Stat::make('Open projects', Project::query()->open()->count())
                ->description('Delivery pipeline')
                ->color('primary'),
            Stat::make('Pending orders', Order::query()->where('payment_status', 'pending')->count())
                ->description('Awaiting manual confirmation')
                ->color('warning'),
            Stat::make('Revenue this month', '$'.number_format((float) $revenue, 2))
                ->description('Paid product orders')
                ->color('success'),
            Stat::make('Resource downloads', ResourceDownload::query()->where('created_at', '>=', $monthStart)->count())
                ->description('This month')
                ->color('info'),
            Stat::make('Product downloads', Download::query()->where('last_downloaded_at', '>=', $monthStart)->sum('download_count'))
                ->description('This month')
                ->color('success'),
        ];
    }
}
