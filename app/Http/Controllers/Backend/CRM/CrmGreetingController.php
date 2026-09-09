<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CrmGreetingController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $today = Carbon::today();
        $todayMonth = $today->format('m');
        $todayDay = $today->format('d');

        $customers = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();

        // 1. Birthdays Today
        $birthdayToday = $customers->filter(function ($c) use ($todayMonth, $todayDay) {
            if (!$c->birth_date) return false;
            $dt = Carbon::parse($c->birth_date);
            return $dt->format('m') === $todayMonth && $dt->format('d') === $todayDay;
        });

        // 2. Anniversaries Today
        $anniversaryToday = $customers->filter(function ($c) use ($todayMonth, $todayDay) {
            if (!$c->anni_date) return false;
            $dt = Carbon::parse($c->anni_date);
            return $dt->format('m') === $todayMonth && $dt->format('d') === $todayDay;
        });

        // 3. Upcoming within 7 days
        $upcomingCelebrations = $customers->filter(function ($c) use ($today) {
            $hasUpcoming = false;
            if ($c->birth_date) {
                $bdayThisYear = Carbon::create($today->year, Carbon::parse($c->birth_date)->month, Carbon::parse($c->birth_date)->day);
                if ($bdayThisYear->isBetween($today->copy()->addDay(), $today->copy()->addDays(7))) {
                    $c->celebration_type = 'Birthday';
                    $c->celebration_date = $bdayThisYear;
                    return true;
                }
            }
            if ($c->anni_date) {
                $anniThisYear = Carbon::create($today->year, Carbon::parse($c->anni_date)->month, Carbon::parse($c->anni_date)->day);
                if ($anniThisYear->isBetween($today->copy()->addDay(), $today->copy()->addDays(7))) {
                    $c->celebration_type = 'Anniversary';
                    $c->celebration_date = $anniThisYear;
                    return true;
                }
            }
            return false;
        });

        return view('backend.pages.crm.greetings.index', compact(
            'birthdayToday',
            'anniversaryToday',
            'upcomingCelebrations'
        ));
    }
}
