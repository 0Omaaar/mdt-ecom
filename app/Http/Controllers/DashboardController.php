<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visit;
use App\Models\PageView;
use App\Models\ContactSubmission;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const MONTHLY_METRICS = [
        'visits' => 'Visites',
        'visitors' => 'Visiteurs uniques',
        'pages' => 'Pages consultées',
    ];

    public function analytics(Request $request)
    {
        [$startDate, $endDate] = $this->dateRange($request);
        $year = (int) now()->year;
        $firstVisit = Visit::min('visit_date');
        $years = range($year, $firstVisit ? min($year, Carbon::parse($firstVisit)->year) : $year);
        $monthly = $this->monthlyReport($request, $years);

        // Basic Stats
        $totalVisits = Visit::whereBetween('visit_date', [$startDate, $endDate])->count();
        $uniqueVisitors = Visit::whereBetween('visit_date', [$startDate, $endDate])
            ->distinct('visitor_id')
            ->count('visitor_id');
            
        $totalPageViews = PageView::whereHas('visit', function($q) use ($startDate, $endDate) {
            $q->whereBetween('visit_date', [$startDate, $endDate]);
        })->count();

        // Real-time online (Visits updated in last 5 mins)
        $onlineVisitors = Visit::where('updated_at', '>=', Carbon::now()->subMinutes(5))->count();

        $todayVisits = Visit::where('visit_date', Carbon::today()->toDateString())->count();
        $thisWeekVisits = Visit::whereBetween('visit_date', [Carbon::now()->startOfWeek()->toDateString(), Carbon::now()->endOfWeek()->toDateString()])->count();
        $thisMonthVisits = Visit::whereBetween('visit_date', [Carbon::now()->startOfMonth()->toDateString(), Carbon::now()->endOfMonth()->toDateString()])->count();

        // Submissions count
        $totalSubmissions = ContactSubmission::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])->count();

        // Chart Data: Visits over time
        $visitsOverTime = Visit::select('visit_date', DB::raw('count(*) as count'))
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->groupBy('visit_date')
            ->orderBy('visit_date', 'asc')
            ->get();

        $chartDates = $visitsOverTime->pluck('visit_date')->map(function($date) {
            return Carbon::parse($date)->locale('fr')->translatedFormat('d M');
        })->toArray();
        $chartVisits = $visitsOverTime->pluck('count')->toArray();

        // Chart Data: Visits by Country
        $visitsByCountry = Visit::select('country', DB::raw('count(*) as count'))
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->groupBy('country')
            ->orderByDesc('count')
            ->take(10)
            ->get();
            
        $countryLabels = $visitsByCountry->pluck('country')->toArray();
        $countryData = $visitsByCountry->pluck('count')->toArray();

        $topPages = $this->analyticsFeed('top_pages', $startDate, $endDate);
        $recentVisitors = $this->analyticsFeed('visitors', $startDate, $endDate);

        return view('admin.analytics', compact(
            'startDate', 'endDate',
            'totalVisits', 'uniqueVisitors', 'totalPageViews',
            'onlineVisitors', 'todayVisits', 'thisWeekVisits', 'thisMonthVisits',
            'totalSubmissions',
            'chartDates', 'chartVisits',
            'countryLabels', 'countryData',
            'topPages', 'recentVisitors', 'years', 'monthly'
        ) + ['metrics' => self::MONTHLY_METRICS]);
    }

    public function analyticsRows(Request $request, string $feed)
    {
        [$startDate, $endDate] = $this->dateRange($request);
        $rows = $this->analyticsFeed($feed, $startDate, $endDate);

        return response()->json([
            'html' => view('admin.analytics.rows', compact('feed', 'rows'))->render(),
            'next' => $rows->nextPageUrl(),
        ]);
    }

    public function analyticsYear(Request $request)
    {
        $monthly = $this->monthlyReport($request);

        return response()->json([
            'html' => view('admin.analytics.months', compact('monthly'))->render(),
        ]);
    }

    private function dateRange(Request $request): array
    {
        $filters = $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d',
        ]);

        return [
            $filters['start_date'] ?? now()->subDays(30)->toDateString(),
            $filters['end_date'] ?? now()->toDateString(),
        ];
    }

    private function analyticsFeed(string $feed, string $startDate, string $endDate)
    {
        $query = match ($feed) {
            'top_pages' => PageView::select('url', 'page_title', DB::raw('count(*) as views'))
                ->whereHas('visit', fn ($query) => $query->whereBetween('visit_date', [$startDate, $endDate]))
                ->groupBy('url', 'page_title')
                ->orderByDesc('views')->orderBy('url')->orderBy('page_title'),
            'visitors' => Visit::withCount('pageViews')->orderByDesc('created_at')->orderByDesc('id'),
        };

        return $query->simplePaginate(11, ['*'], $feed)
            ->withPath(route('admin.analytics.rows', $feed))
            ->appends(['start_date' => $startDate, 'end_date' => $endDate]);
    }

    private function monthlyReport(Request $request, ?array $years = null): array
    {
        $currentYear = (int) now()->year;
        $filters = $request->validate([
            'year' => 'nullable|integer|min:1|max:' . $currentYear,
            'metric' => 'nullable|in:' . implode(',', array_keys(self::MONTHLY_METRICS)),
        ]);
        $year = (int) ($filters['year'] ?? $currentYear);
        if ($years !== null && !in_array($year, $years, true)) {
            $year = $currentYear;
        }
        $metric = $filters['metric'] ?? 'visits';
        $month = "substr(visits.visit_date, 6, 2)";
        $count = $metric === 'visitors' ? 'count(distinct visits.visitor_id)' : 'count(*)';
        $query = $metric === 'pages'
            ? PageView::query()->join('visits', 'visits.id', '=', 'page_views.visit_id')
            : Visit::query();
        $start = Carbon::create($year, 1, 1);
        $counts = $query->whereBetween('visits.visit_date', [$start->toDateString(), $start->copy()->endOfYear()->toDateString()])
            ->selectRaw("$month as month, $count as total")->groupByRaw($month)->pluck('total', 'month');

        $months = [];
        for ($number = 1; $number <= 12; $number++) {
            $date = $start->copy()->month($number)->locale('fr');
            $months[] = [
                'label' => ucfirst($date->translatedFormat('F')),
                'short' => rtrim($date->translatedFormat('M'), '.'),
                'count' => (int) $counts->get($date->format('m'), 0),
            ];
        }

        return [
            'year' => $year,
            'metric' => $metric,
            'label' => self::MONTHLY_METRICS[$metric],
            'months' => $months,
        ];
    }

    public function exportCsv(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        $visits = Visit::withCount('pageViews')
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();

        $fileName = 'analytics_' . $startDate . '_to_' . $endDate . '.csv';

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('ID', 'Visitor ID', 'IP', 'Country', 'City', 'Browser/OS', 'Date', 'Page Views');

        $callback = function() use($visits, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($visits as $visit) {
                $row['ID']  = $visit->id;
                $row['Visitor ID'] = $visit->visitor_id;
                $row['IP'] = $visit->ip_address;
                $row['Country'] = $visit->country;
                $row['City'] = $visit->city;
                $row['Browser/OS'] = $visit->user_agent;
                $row['Date'] = $visit->created_at;
                $row['Page Views'] = $visit->page_views_count;

                fputcsv($file, array($row['ID'], $row['Visitor ID'], $row['IP'], $row['Country'], $row['City'], $row['Browser/OS'], $row['Date'], $row['Page Views']));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
