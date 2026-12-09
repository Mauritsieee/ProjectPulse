<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function calculateEstimatedMinutes($hours, $minutes = 0)
    {
        if (!$hours && !$minutes) {
            return null;
        }
        return ($hours * 60) + ($minutes ?? 0);
    }

    protected function convertMinutesToHoursAndMinutes($totalMinutes)
    {
        if (!$totalMinutes) {
            return ['hours' => 0, 'minutes' => 0];
        }
        return [
            'hours' => intdiv($totalMinutes, 60),
            'minutes' => $totalMinutes % 60,
        ];
    }
}
