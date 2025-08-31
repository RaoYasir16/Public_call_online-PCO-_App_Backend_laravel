<?php

namespace App\Services;

use App\Enums\User\UserTypeEnum;
use Carbon\Carbon;

class DashboardService
{
    /**
     * @var UserService $userService
     */
    private UserService $userService;

    /**
     * @var FreelancerCategoryService $freelancerCategoryService
     */
    private FreelancerCategoryService $freelancerCategoryService;

    /**
     * @var FreelancerRequestService $freelancerRequestService
     */
    private FreelancerRequestService $freelancerRequestService;

    /**
     * @var FreelancerProfileUpdateRequestService $freelancerProfileUpdateRequestService
     */
    private FreelancerProfileUpdateRequestService $freelancerProfileUpdateRequestService;

    /**
     * Constructor
     *
     * @param UserService $userService
     * @param FreelancerCategoryService $freelancerCategoryService
     * @param FreelancerRequestService $freelancerRequestService
     * @param FreelancerProfileUpdateRequestService $freelancerProfileUpdateRequestService
     */
    public function __construct(
        UserService $userService,
        FreelancerCategoryService $freelancerCategoryService,
        FreelancerRequestService $freelancerRequestService,
        FreelancerProfileUpdateRequestService $freelancerProfileUpdateRequestService
    ) {
        $this->userService = $userService;
        $this->freelancerCategoryService = $freelancerCategoryService;
        $this->freelancerRequestService = $freelancerRequestService;
        $this->freelancerProfileUpdateRequestService = $freelancerProfileUpdateRequestService;
    }

    /**
     * Get all dashboard data
     *
     * @return array Array containing all dashboard data
     */
    public function getDashboardData(): array
    {
        // Get current month and year for chart data
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Basic counters
        $counters = $this->getCounters();

        // Monthly chart data for the last 6 months
        $monthlyData = $this->getMonthlyChartData($currentMonth, $currentYear);

        // Revenue sources data (based on freelancer categories)
        $revenueData = $this->getRevenueChartData();

        // Recent activities from database
        $recentActivities = $this->getRecentActivities();

        // Quick stats
        $quickStats = $this->getQuickStats($currentMonth, $currentYear);

        return compact('counters', 'monthlyData', 'revenueData', 'recentActivities', 'quickStats');
    }

    /**
     * Get basic counters for dashboard
     *
     * @return array Array of basic counters
     */
    private function getCounters(): array
    {
        return [
            'Total Freelancers' => $this->userService->allWhere([['user_type', '=', UserTypeEnum::FREELANCER->value]])->count(),
            'Total Customers' => $this->userService->allWhere([['user_type', '=', UserTypeEnum::CUSTOMER->value]])->count(),
            'Total Categories' => $this->freelancerCategoryService->all()->count(),
            'Pending Requests' => $this->freelancerRequestService->allWhere([['status', '=', 'pending']])->count() +
                                 $this->freelancerProfileUpdateRequestService->allWhere([['status', '=', 'pending']])->count(),
        ];
    }

    /**
     * Get monthly chart data for the last 6 months
     *
     * @param int $currentMonth Current month number (1-12)
     * @param int $currentYear Current year
     * @return array Array containing labels and data for freelancers and customers
     */
    private function getMonthlyChartData(int $currentMonth, int $currentYear): array
    {
        $data = [];
        $labels = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::create($currentYear, $currentMonth, 1)->subMonths($i);
            $labels[] = $date->format('M');

            $month = $date->month;
            $year = $date->year;

            $freelancers = $this->userService->allWhere([
                ['user_type', '=', UserTypeEnum::FREELANCER->value]
            ])->filter(fn ($user) => $user->created_at->month === $month && $user->created_at->year === $year)->count();

            $customers = $this->userService->allWhere([
                ['user_type', '=', UserTypeEnum::CUSTOMER->value]
            ])->filter(fn ($user) => $user->created_at->month === $month && $user->created_at->year === $year)->count();

            $data['freelancers'][] = $freelancers;
            $data['customers'][] = $customers;
        }

        return [
            'labels' => $labels,
            'freelancers' => $data['freelancers'],
            'customers' => $data['customers']
        ];
    }

    /**
     * Get revenue chart data based on freelancer categories
     *
     * @return array Array containing labels, data, and colors for the chart
     */
    private function getRevenueChartData(): array
    {
        // Get categories with count of freelancer requests instead of direct freelancer count
        $categories = $this->freelancerCategoryService->all();

        $labels = [];
        $data = [];
        $colors = [
            'rgb(255, 99, 132)',
            'rgb(54, 162, 235)',
            'rgb(255, 205, 86)',
            'rgb(75, 192, 192)',
            'rgb(153, 102, 255)',
            'rgb(255, 159, 64)'
        ];

        foreach ($categories as $index => $category) {
            $labels[] = $category->name;
            // Count freelancer requests for this category
            $requestCount = $this->freelancerRequestService->allWhere([
                ['data->category_id', '=', $category->id]
            ])->count();
            $data[] = $requestCount;
        }

        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => array_slice($colors, 0, count($labels))
        ];
    }

    /**
     * Get recent activities from database
     *
     * @return array Array of recent activities with type, title, description, time, color, and icon
     */
    private function getRecentActivities(): array
    {
        $activities = [];

        // Recent freelancer registrations
        $recentFreelancers = $this->userService->allWhere([
            ['user_type', '=', UserTypeEnum::FREELANCER->value]
        ])->sortByDesc('created_at')->take(3);

        foreach ($recentFreelancers as $freelancer) {
            // Get the freelancer request to find category
            $freelancerRequest = $this->freelancerRequestService->firstWhere([
                ['user_id', '=', $freelancer->id]
            ]);
            $categoryName = $freelancerRequest && $freelancerRequest->category ? $freelancerRequest->category->name : 'a freelancer';

            $activities[] = [
                'type' => 'freelancer_registration',
                'title' => 'New Freelancer Registration',
                'description' => $freelancer->name . ' registered as ' . $categoryName,
                'time' => $freelancer->created_at->diffForHumans(),
                'color' => 'primary',
                'icon' => 'ti ti-users'
            ];
        }

        // Recent customer registrations
        $recentCustomers = $this->userService->allWhere([
            ['user_type', '=', UserTypeEnum::CUSTOMER->value]
        ])->sortByDesc('created_at')->take(2);

        foreach ($recentCustomers as $customer) {
            $activities[] = [
                'type' => 'customer_registration',
                'title' => 'New Customer Registration',
                'description' => $customer->name . ' joined the platform',
                'time' => $customer->created_at->diffForHumans(),
                'color' => 'success',
                'icon' => 'ti ti-user-heart'
            ];
        }

        // Recent pending requests
        $recentRequests = $this->freelancerRequestService->allWhere([
            ['status', '=', 'pending']
        ])->sortByDesc('created_at')->take(2);

        foreach ($recentRequests as $request) {
            $categoryName = $request->category ? $request->category->name : 'unknown category';
            $activities[] = [
                'type' => 'pending_request',
                'title' => 'New Freelancer Request',
                'description' => 'Request from ' . $request->user->name . ' for ' . $categoryName,
                'time' => $request->created_at->diffForHumans(),
                'color' => 'warning',
                'icon' => 'ti ti-clock'
            ];
        }

        // Sort activities by creation time (most recent first)
        usort($activities, fn ($a, $b) => strtotime($b['time']) - strtotime($a['time']));

        return array_slice($activities, 0, 5); // Return top 5 activities
    }

    /**
     * Get quick stats for dashboard
     *
     * @param int $currentMonth Current month
     * @param int $currentYear Current year
     * @return array Array of quick statistics
     */
    private function getQuickStats(int $currentMonth, int $currentYear): array
    {
        return [
            'new_this_month' => $this->userService->allWhere([
                ['created_at', '>=', Carbon::now()->startOfMonth()],
                ['created_at', '<=', Carbon::now()->endOfMonth()]
            ])->count(),
            'pending_approvals' => $this->freelancerRequestService->allWhere([['status', '=', 'pending']])->count(),
        ];
    }
}
