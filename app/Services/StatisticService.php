<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Class StatisticService
 *
 * Handles data aggregation and statistics generation for the dashboard.
 *
 * @package App\Services
 */
class StatisticService
{
    /**
     * Get key statistics for the dashboard.
     *
     * @return array<string, mixed>
     */
    public function getDashboardStatistics(): array
    {
        return [];
    }

    /**
     * Get data for income vs expense charts.
     *
     * @return array<string, mixed>
     */
    public function getIncomeExpenseChartData(): array
    {
        return [];
    }

    /**
     * Get data for category distribution charts.
     *
     * @return array<string, mixed>
     */
    public function getCategoryChartData(): array
    {
        return [];
    }
}
