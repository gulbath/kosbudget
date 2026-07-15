<?php

namespace App\Services;

use App\Models\FinancialGoal;

class GoalProjectionService
{
    public function getGoalsProgress(int $userId): array
    {
        $goals = FinancialGoal::where('user_id', $userId)->where('status', 'active')->get();
        
        $onTrack = 0;
        $behind = 0;
        $totalProgress = 0;
        $summary = [];

        foreach ($goals as $goal) {
            $progressPercentage = $goal->target_amount > 0 ? ($goal->current_amount / $goal->target_amount) * 100 : 0;
            $totalProgress += $progressPercentage;
            
            $status = 'on-track';
            if ($goal->deadline) {
                $daysTotal = \Carbon\Carbon::parse($goal->created_at)->diffInDays(\Carbon\Carbon::parse($goal->deadline));
                $daysElapsed = \Carbon\Carbon::parse($goal->created_at)->diffInDays(now());
                $timeElapsedPercentage = $daysTotal > 0 ? ($daysElapsed / $daysTotal) * 100 : 100;
                
                if ($timeElapsedPercentage > $progressPercentage) {
                    $status = 'behind';
                    $behind++;
                } else {
                    $onTrack++;
                }
            } else {
                $onTrack++;
            }

            $summary[] = [
                'goal' => $goal,
                'progress' => $progressPercentage,
                'status' => $status
            ];
        }

        $averageProgress = count($goals) > 0 ? $totalProgress / count($goals) : 0;

        return [
            'active_goals_count' => count($goals),
            'average_progress' => $averageProgress,
            'on_track_count' => $onTrack,
            'behind_count' => $behind,
            'goals_summary' => $summary
        ];
    }
}
