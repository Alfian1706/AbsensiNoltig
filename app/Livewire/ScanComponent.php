<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Models\Barcode;
use App\Models\Shift;
use Ballen\Distical\Calculator as DistanceCalculator;
use Ballen\Distical\Entities\LatLong;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ScanComponent extends Component
{
    public ?Attendance $attendance = null;
    public $shift_id = null;
    public ?array $currentLiveCoords = null;
    public string $successMsg = '';
    public bool $isAbsence = false;

    public function scan(string $barcode)
    {
        if (is_null($this->currentLiveCoords)) {
            return __('Invalid location');
        }

        $user = Auth::user();
        if (!$user) {
            return 'Invalid barcode';
        }

        // Enforce server-side shift assignment from existing attendance or admin-assigned employee shift.
        $effectiveShiftId = $this->attendance?->shift_id ?? $user->fresh()?->shift_id;
        $shift = $effectiveShiftId ? Shift::find($effectiveShiftId) : null;
        if (!$shift) {
            return 'Shift Anda belum ditentukan oleh admin.';
        }
        $this->shift_id = $shift->id;

        /** @var Barcode|null */
        $barcode = Barcode::firstWhere('value', $barcode);
        if (!$barcode) {
            return 'Invalid barcode';
        }

        $barcodeLocation = new LatLong($barcode->latLng['lat'], $barcode->latLng['lng']);
        $userLocation = new LatLong($this->currentLiveCoords[0], $this->currentLiveCoords[1]);

        if (($distance = $this->calculateDistance($userLocation, $barcodeLocation)) > $barcode->radius) {
            return __('Location out of range') . ": $distance" . "m. Max: $barcode->radius" . "m";
        }

        /** @var Attendance|null */
        $existingAttendance = Attendance::where('user_id', $user->id)
            ->where('date', date('Y-m-d'))
            ->where('barcode_id', $barcode->id)
            ->first();

        if (!$existingAttendance) {
            $attendance = $this->createAttendance($barcode, $shift);
            $this->successMsg = __('Attendance In Successful');
        } else {
            $attendance = $existingAttendance;
            $attendanceShift = $attendance->shift ?? $shift;
            $now = Carbon::now();
            $status = $attendance->status;

            if ($attendanceShift && $attendanceShift->end_time && $now->lt($now->copy()->setTimeFromTimeString($attendanceShift->end_time))) {
                $status = 'incomplete';
            }

            $attendance->update([
                'time_out' => $now->format('H:i:s'),
                'status' => $status,
            ]);
            $this->successMsg = __('Attendance Out Successful');
        }

        if ($attendance) {
            $this->setAttendance($attendance->fresh());
            Attendance::clearUserAttendanceCache($user, Carbon::parse($attendance->date));
            return true;
        }
    }

    public function calculateDistance(LatLong $a, LatLong $b)
    {
        $distanceCalculator = new DistanceCalculator($a, $b);
        return floor($distanceCalculator->get()->asKilometres() * 1000);
    }

    /** @return Attendance */
    public function createAttendance(Barcode $barcode, ?Shift $shift = null)
    {
        $now = Carbon::now();
        $date = $now->format('Y-m-d');
        $timeIn = $now->format('H:i:s');
        $shift = $shift ?? Shift::find($this->shift_id);
        $status = Carbon::now()->setTimeFromTimeString($shift->start_time)->lt($now) ? 'late' : 'present';

        return Attendance::create([
            'user_id' => Auth::user()->id,
            'barcode_id' => $barcode->id,
            'date' => $date,
            'time_in' => $timeIn,
            'time_out' => null,
            'shift_id' => $shift->id,
            'latitude' => doubleval($this->currentLiveCoords[0]),
            'longitude' => doubleval($this->currentLiveCoords[1]),
            'status' => $status,
            'note' => null,
            'attachment' => null,
        ]);
    }

    protected function setAttendance(Attendance $attendance)
    {
        $this->attendance = $attendance;
        $this->shift_id = $attendance->shift_id;
        $this->isAbsence = !in_array($attendance->status, ['present', 'late', 'incomplete']);
    }

    public function getAttendance()
    {
        if (is_null($this->attendance)) {
            return null;
        }
        return [
            'time_in' => $this->attendance?->time_in,
            'time_out' => $this->attendance?->time_out,
        ];
    }

    public function mount()
    {
        $user = Auth::user();

        /** @var Attendance|null */
        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', date('Y-m-d'))
            ->first();

        if ($attendance) {
            $this->setAttendance($attendance);
        } else {
            $this->shift_id = $user->shift_id;
        }
    }

    public function render()
    {
        $assignedShift = $this->shift_id
            ? Shift::find($this->shift_id)
            : Auth::user()?->shift;

        return view('livewire.scan', [
            'assignedShift' => $assignedShift,
        ]);
    }
}
