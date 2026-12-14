<?php

namespace App\Livewire\Admin;

use App\Livewire\Traits\AttendanceDetailTrait;
use App\Models\Attendance;
use App\Models\Division;
use App\Models\LeaveRequest;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class DashboardComponent extends Component
{
    use AttendanceDetailTrait;
    use WithPagination;

    public string $search = '';
    public ?string $statusFilter = null;
    public ?string $divisionFilter = null;
    public ?string $shiftFilter = null;

    public function updating($property): void
    {
        if (in_array($property, ['search', 'statusFilter', 'divisionFilter', 'shiftFilter'], true)) {
            $this->resetPage();
        }
    }

    public function toggleStatusFilter(string $status): void
    {
        $this->statusFilter = $this->statusFilter === $status ? null : $status;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'statusFilter', 'divisionFilter', 'shiftFilter']);
        $this->resetPage();
    }

    public function render()
    {
        $today = Carbon::today();
        $todayDate = $today->toDateString();

        $employeeIds = User::where('group', 'user')->pluck('id');
        $employeesCount = $employeeIds->count();

        $attendances = Attendance::with(['shift', 'user', 'barcode'])
            ->where('date', $todayDate)
            ->whereIn('user_id', $employeeIds)
            ->get();

        $presentCount = $attendances->where('status', 'present')->count();
        $lateCount = $attendances->where('status', 'late')->count();
        $excusedCount = $attendances->where('status', 'excused')->count();
        $sickCount = $attendances->where('status', 'sick')->count();
        $incompleteCount = $attendances->where('status', 'incomplete')->count();

        $recordedUserIds = $attendances->pluck('user_id')->unique();
        $absentCount = max(0, $employeesCount - $recordedUserIds->count());
        $checkedInCount = $presentCount + $lateCount + $incompleteCount;
        $hadirRate = $employeesCount > 0
            ? (int) round((($presentCount + $lateCount) / $employeesCount) * 100)
            : 0;
        $pendingLeaveCount = LeaveRequest::where('status', 'pending')->count();

        $filteredQuery = User::with(['division', 'jobTitle'])
            ->where('group', 'user')
            ->when(trim($this->search) !== '', function (Builder $query) {
                $term = '%' . trim($this->search) . '%';
                $query->where('name', 'like', $term);
            })
            ->when($this->divisionFilter, fn (Builder $query) => $query->where('division_id', $this->divisionFilter))
            ->when($this->shiftFilter, function (Builder $query) use ($attendances) {
                $shiftUserIds = $attendances->where('shift_id', $this->shiftFilter)->pluck('user_id');
                $query->whereIn('id', $shiftUserIds);
            })
            ->when($this->statusFilter, function (Builder $query) use ($attendances, $recordedUserIds) {
                if ($this->statusFilter === 'absent') {
                    $query->whereNotIn('id', $recordedUserIds);
                    return;
                }
                $statusUserIds = $attendances->where('status', $this->statusFilter)->pluck('user_id');
                $query->whereIn('id', $statusUserIds);
            })
            ->orderBy('name');

        $attendanceByUser = $attendances->keyBy('user_id');

        $employees = $filteredQuery
            ->paginate(15)
            ->through(function (User $user) use ($attendanceByUser) {
                return $user->setAttribute('attendance', $attendanceByUser->get($user->id));
            });

        $weeklyTrend = $this->buildWeeklyTrend($today, $employeeIds, $employeesCount);

        $recentAttendances = $attendances
            ->sortByDesc(fn (Attendance $attendance) => $attendance->updated_at ?? $attendance->created_at)
            ->take(5)
            ->values();

        return view('livewire.admin.dashboard', [
            'today' => $today,
            'employees' => $employees,
            'employeesCount' => $employeesCount,
            'presentCount' => $presentCount,
            'lateCount' => $lateCount,
            'excusedCount' => $excusedCount,
            'sickCount' => $sickCount,
            'incompleteCount' => $incompleteCount,
            'absentCount' => $absentCount,
            'checkedInCount' => $checkedInCount,
            'hadirRate' => $hadirRate,
            'pendingLeaveCount' => $pendingLeaveCount,
            'weeklyTrend' => $weeklyTrend,
            'recentAttendances' => $recentAttendances,
            'divisions' => Division::orderBy('name')->get(),
            'shifts' => Shift::orderBy('name')->get(),
        ]);
    }

    /**
     * Build 7-day attendance breakdown for the dashboard trend chart.
     */
    private function buildWeeklyTrend(Carbon $today, $employeeIds, int $employeesCount): array
    {
        $startDate = $today->copy()->subDays(6);
        $weekAttendances = Attendance::whereBetween('date', [$startDate->toDateString(), $today->toDateString()])
            ->whereIn('user_id', $employeeIds)
            ->get()
            ->groupBy(fn (Attendance $attendance) => Carbon::parse($attendance->date)->toDateString());

        $trend = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $startDate->copy()->addDays($i);
            $key = $day->toDateString();
            $dayItems = $weekAttendances->get($key, collect());

            $present = $dayItems->where('status', 'present')->count();
            $late = $dayItems->where('status', 'late')->count();
            $leave = $dayItems->whereIn('status', ['excused', 'sick'])->count();
            $incomplete = $dayItems->where('status', 'incomplete')->count();
            $recorded = $dayItems->pluck('user_id')->unique()->count();
            $absent = $day->isWeekend() ? 0 : max(0, $employeesCount - $recorded);

            $base = max(1, $employeesCount);
            $trend[] = [
                'day' => $day->copy()->locale('id')->isoFormat('ddd'),
                'date' => $day->format('d/m'),
                'isToday' => $day->isToday(),
                'isWeekend' => $day->isWeekend(),
                'present' => $present,
                'late' => $late,
                'leave' => $leave,
                'incomplete' => $incomplete,
                'absent' => $absent,
                'presentPct' => round(($present / $base) * 100, 1),
                'latePct' => round(($late / $base) * 100, 1),
                'leavePct' => round(($leave / $base) * 100, 1),
                'incompletePct' => round(($incomplete / $base) * 100, 1),
            ];
        }

        return $trend;
    }
}
