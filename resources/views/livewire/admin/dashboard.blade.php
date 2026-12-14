@php
  $date = $today;
  $baseCount = max(1, $employeesCount);

  $kpiCards = [
      [
          'key' => 'present',
          'label' => __('status_present'),
          'sublabel' => 'Tepat waktu',
          'count' => $presentCount,
          'icon' => 'o-check-circle',
          'iconBg' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400',
          'ring' => 'ring-emerald-500 border-emerald-400 dark:border-emerald-500',
          'bar' => 'bg-emerald-500',
      ],
      [
          'key' => 'late',
          'label' => __('status_late'),
          'sublabel' => 'Masuk lewat jadwal',
          'count' => $lateCount,
          'icon' => 'o-clock',
          'iconBg' => 'bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400',
          'ring' => 'ring-amber-500 border-amber-400 dark:border-amber-500',
          'bar' => 'bg-amber-500',
      ],
      [
          'key' => 'excused',
          'label' => __('status_excused'),
          'sublabel' => 'Izin disetujui',
          'count' => $excusedCount,
          'icon' => 'o-document-text',
          'iconBg' => 'bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400',
          'ring' => 'ring-sky-500 border-sky-400 dark:border-sky-500',
          'bar' => 'bg-sky-500',
      ],
      [
          'key' => 'sick',
          'label' => __('status_sick'),
          'sublabel' => 'Keterangan sakit',
          'count' => $sickCount,
          'icon' => 'o-heart',
          'iconBg' => 'bg-purple-50 text-purple-600 dark:bg-purple-950/60 dark:text-purple-400',
          'ring' => 'ring-purple-500 border-purple-400 dark:border-purple-500',
          'bar' => 'bg-purple-500',
      ],
      [
          'key' => 'incomplete',
          'label' => __('status_incomplete'),
          'sublabel' => __('status_incomplete-early'),
          'count' => $incompleteCount,
          'icon' => 'o-exclamation-triangle',
          'iconBg' => 'bg-orange-50 text-orange-600 dark:bg-orange-950/60 dark:text-orange-400',
          'ring' => 'ring-orange-500 border-orange-400 dark:border-orange-500',
          'bar' => 'bg-orange-500',
      ],
      [
          'key' => 'absent',
          'label' => __('status_absent'),
          'sublabel' => __('status_absent-alpha'),
          'count' => $absentCount,
          'icon' => 'o-x-circle',
          'iconBg' => 'bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400',
          'ring' => 'ring-rose-500 border-rose-400 dark:border-rose-500',
          'bar' => 'bg-rose-500',
      ],
  ];

  $statusBadges = [
      'present' => [
          'label' => __('status_present'),
          'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300',
          'dot' => 'bg-emerald-500',
      ],
      'late' => [
          'label' => __('status_late'),
          'badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300',
          'dot' => 'bg-amber-500',
      ],
      'excused' => [
          'label' => __('status_excused'),
          'badge' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/60 dark:text-sky-300',
          'dot' => 'bg-sky-500',
      ],
      'sick' => [
          'label' => __('status_sick'),
          'badge' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/60 dark:text-purple-300',
          'dot' => 'bg-purple-500',
      ],
      'incomplete' => [
          'label' => __('status_incomplete'),
          'badge' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/60 dark:text-orange-300',
          'dot' => 'bg-orange-500',
      ],
      'absent' => [
          'label' => __('status_absent'),
          'badge' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/60 dark:text-rose-300',
          'dot' => 'bg-rose-500',
      ],
      '-' => [
          'label' => 'Belum Absen',
          'badge' => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300',
          'dot' => 'bg-gray-400',
      ],
  ];

  $hasActiveFilters = trim($search) !== '' || $statusFilter || $divisionFilter || $shiftFilter;
@endphp

<div wire:poll.30s class="space-y-6">
  @pushOnce('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  @endpushOnce

  {{-- Pending Leave Requests --}}
  <div class="flex justify-end">
    <a href="{{ route('admin.leave-requests') }}"
      class="{{ $pendingLeaveCount > 0
          ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 dark:border-amber-700 dark:bg-amber-950/60 dark:text-amber-200 dark:hover:bg-amber-900/60'
          : 'border-gray-200/80 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700' }} inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold shadow-sm transition">
      <x-heroicon-o-bell class="h-4 w-4" />
      <span>Izin Menunggu: {{ $pendingLeaveCount }}</span>
      <x-heroicon-o-arrow-right class="h-4 w-4" />
    </a>
  </div>

  {{-- 6 Interactive KPI Cards --}}
  <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-3 xl:grid-cols-6">
    @foreach ($kpiCards as $card)
      @php
        $isActive = $statusFilter === $card['key'];
        $pct = $employeesCount > 0 ? round(($card['count'] / $baseCount) * 100) : 0;
      @endphp
      <button type="button" wire:click="toggleStatusFilter('{{ $card['key'] }}')"
        class="{{ $isActive ? 'ring-2 ' . $card['ring'] : 'border-gray-200/80 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600' }} group relative flex flex-col justify-between overflow-hidden rounded-xl border bg-white p-4 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:bg-gray-800">
        <div class="flex items-start justify-between gap-2">
          <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
              {{ $card['label'] }}
            </p>
            <p class="mt-0.5 text-[11px] text-gray-400 dark:text-gray-500">
              {{ $card['sublabel'] }}
            </p>
          </div>
          <span class="{{ $card['iconBg'] }} inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg">
            <x-dynamic-component :component="'heroicon-' . $card['icon']" class="h-5 w-5" />
          </span>
        </div>

        <div class="mt-3 flex items-baseline justify-between">
          <span class="text-2xl font-bold tabular-nums text-gray-900 dark:text-white">
            {{ $card['count'] }}
          </span>
          <span class="text-xs font-medium tabular-nums text-gray-400 dark:text-gray-500">
            {{ $pct }}%
          </span>
        </div>
        <span class="{{ $card['bar'] }} absolute inset-x-0 bottom-0 h-1 opacity-75"></span>
      </button>
    @endforeach
  </div>

  {{-- Middle Analytics Row: 7-Day Trend + Recent Activity --}}
  <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    {{-- 7-Day Attendance Trend --}}
    <div
      class="rounded-xl border border-gray-200/80 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 lg:col-span-7">
      <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h4 class="text-sm font-semibold text-gray-900 dark:text-white">
            Tren Kehadiran 7 Hari Terakhir
          </h4>
          <p class="text-xs text-gray-500 dark:text-gray-400">
            Proporsi harian terhadap total {{ $employeesCount }} karyawan
          </p>
        </div>
        <div class="flex flex-wrap items-center gap-3 text-[11px] text-gray-500 dark:text-gray-400">
          <span class="inline-flex items-center gap-1">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Hadir
          </span>
          <span class="inline-flex items-center gap-1">
            <span class="h-2 w-2 rounded-full bg-amber-500"></span> Terlambat
          </span>
          <span class="inline-flex items-center gap-1">
            <span class="h-2 w-2 rounded-full bg-sky-500"></span> Izin/Sakit
          </span>
          <span class="inline-flex items-center gap-1">
            <span class="h-2 w-2 rounded-full bg-orange-500"></span> Tdk Tuntas
          </span>
        </div>
      </div>

      <div class="grid grid-cols-7 items-end gap-2 sm:gap-3">
        @foreach ($weeklyTrend as $item)
          <div class="flex flex-col items-center gap-1.5"
            title="{{ $item['day'] }} ({{ $item['date'] }}) — Hadir: {{ $item['present'] }}, Terlambat: {{ $item['late'] }}, Izin/Sakit: {{ $item['leave'] }}, Tdk Tuntas: {{ $item['incomplete'] }}">
            <div
              class="flex h-36 w-full max-w-[38px] flex-col-reverse overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700/70">
              @if ($item['presentPct'] > 0)
                <div class="w-full bg-emerald-500 transition-all" style="height: {{ $item['presentPct'] }}%"></div>
              @endif
              @if ($item['latePct'] > 0)
                <div class="w-full bg-amber-500 transition-all" style="height: {{ $item['latePct'] }}%"></div>
              @endif
              @if ($item['leavePct'] > 0)
                <div class="w-full bg-sky-500 transition-all" style="height: {{ $item['leavePct'] }}%"></div>
              @endif
              @if ($item['incompletePct'] > 0)
                <div class="w-full bg-orange-500 transition-all" style="height: {{ $item['incompletePct'] }}%"></div>
              @endif
            </div>
            <div class="text-center leading-tight">
              <span
                class="{{ $item['isToday'] ? 'font-bold text-indigo-600 dark:text-indigo-400' : 'font-medium text-gray-600 dark:text-gray-300' }} block text-xs">
                {{ $item['day'] }}
              </span>
              <span class="block text-[10px] tabular-nums text-gray-400 dark:text-gray-500">
                {{ $item['date'] }}
              </span>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Recent Activity --}}
    <div
      class="flex flex-col rounded-xl border border-gray-200/80 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 lg:col-span-5">
      <div class="mb-4 flex items-center justify-between">
        <div>
          <h4 class="text-sm font-semibold text-gray-900 dark:text-white">
            Aktivitas Terbaru Hari Ini
          </h4>
          <p class="text-xs text-gray-500 dark:text-gray-400">
            Update absensi masuk &amp; keluar terakhir
          </p>
        </div>
        <a href="{{ route('admin.attendances') }}"
          class="text-xs font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
          Lihat semua &rarr;
        </a>
      </div>

      @if ($recentAttendances->isEmpty())
        <div
          class="flex flex-1 flex-col items-center justify-center rounded-lg border border-dashed border-gray-200 py-8 text-center dark:border-gray-700">
          <x-heroicon-o-calendar-days class="mb-2 h-8 w-8 text-gray-300 dark:text-gray-600" />
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Belum ada aktivitas absensi</p>
          <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">Data akan muncul otomatis saat karyawan absen.</p>
        </div>
      @else
        <ul class="divide-y divide-gray-100 dark:divide-gray-700/70">
          @foreach ($recentAttendances as $recent)
            @php
              $recentUser = $recent->user;
              $initials = collect(explode(' ', $recentUser?->name ?? 'U'))
                  ->filter()
                  ->take(2)
                  ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                  ->implode('');
              $recentStyle = $statusBadges[$recent->status] ?? $statusBadges['-'];
            @endphp
            <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
              <div class="flex min-w-0 items-center gap-3">
                <div
                  class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-semibold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                  {{ $initials }}
                </div>
                <div class="min-w-0">
                  <p class="truncate text-sm font-medium text-gray-900 dark:text-white">
                    {{ $recentUser?->name ?? '-' }}
                  </p>
                  <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                    {{ $recent->shift?->name ?? 'Tanpa Shift' }}
                    &bull;
                    <span class="tabular-nums">
                      {{ $recent->time_in?->format('H:i') ?? '--:--' }}
                      @if ($recent->time_out)
                        &ndash; {{ $recent->time_out->format('H:i') }}
                      @endif
                    </span>
                  </p>
                </div>
              </div>
              <span
                class="{{ $recentStyle['badge'] }} inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium">
                <span class="{{ $recentStyle['dot'] }} h-1.5 w-1.5 rounded-full"></span>
                {{ $recentStyle['label'] }}
              </span>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>

  {{-- Employee Attendance Table Card --}}
  <div class="rounded-xl border border-gray-200/80 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
    <div class="border-b border-gray-200/80 p-5 dark:border-gray-700">
      <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap items-center gap-2">
          <h4 class="text-base font-semibold text-gray-900 dark:text-white">
            Daftar Kehadiran Karyawan
          </h4>
          @if ($statusFilter && isset($statusBadges[$statusFilter]))
            <span
              class="{{ $statusBadges[$statusFilter]['badge'] }} inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium">
              Filter: {{ $statusBadges[$statusFilter]['label'] }}
              <button type="button" wire:click="toggleStatusFilter('{{ $statusFilter }}')"
                class="ml-0.5 hover:opacity-75" title="Hapus filter status">
                <x-heroicon-o-x-mark class="h-3.5 w-3.5" />
              </button>
            </span>
          @endif
        </div>

        {{-- Search & Filters --}}
        <div class="flex flex-wrap items-center gap-2">
          <div class="relative w-full sm:w-56">
            <x-heroicon-o-magnifying-glass
              class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
            <x-input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama..."
              class="w-full py-1.5 pl-9 pr-3 text-sm" />
          </div>

          <x-select wire:model.live="divisionFilter" class="py-1.5 text-sm">
            <option value="">Semua Divisi</option>
            @foreach ($divisions as $division)
              <option value="{{ $division->id }}">{{ $division->name }}</option>
            @endforeach
          </x-select>

          <x-select wire:model.live="shiftFilter" class="py-1.5 text-sm">
            <option value="">Semua Shift</option>
            @foreach ($shifts as $shift)
              <option value="{{ $shift->id }}">{{ $shift->name }}</option>
            @endforeach
          </x-select>

          <x-select wire:model.live="statusFilter" class="py-1.5 text-sm">
            <option value="">Semua Status</option>
            <option value="present">{{ __('status_present') }}</option>
            <option value="late">{{ __('status_late') }}</option>
            <option value="excused">{{ __('status_excused') }}</option>
            <option value="sick">{{ __('status_sick') }}</option>
            <option value="incomplete">{{ __('status_incomplete') }}</option>
            <option value="absent">{{ __('status_absent') }}</option>
          </x-select>

          @if ($hasActiveFilters)
            <button type="button" wire:click="resetFilters"
              class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
              <x-heroicon-o-x-mark class="h-3.5 w-3.5" />
              Reset
            </button>
          @endif
        </div>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50/80 dark:bg-gray-900/60">
          <tr>
            <th scope="col"
              class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
              {{ __('Name') }}
            </th>
            <th scope="col"
              class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
              {{ __('Division') }} &amp; {{ __('Job Title') }}
            </th>
            <th scope="col"
              class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
              {{ __('Shift') }}
            </th>
            <th scope="col"
              class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
              Status
            </th>
            <th scope="col"
              class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
              {{ __('Time In') }}
            </th>
            <th scope="col"
              class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
              {{ __('Time Out') }}
            </th>
            <th scope="col" class="px-5 py-3 text-right">
              <span class="sr-only">Actions</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-700/70 dark:bg-gray-800">
          @forelse ($employees as $employee)
            @php
              $attendance = $employee->attendance;
              $timeIn = $attendance?->time_in?->format('H:i:s');
              $timeOut = $attendance?->time_out?->format('H:i:s');
              $isWeekend = $date->isWeekend();
              $status = $attendance?->status ?? ($isWeekend || !$date->isPast() ? '-' : 'absent');
              $badgeStyle = $statusBadges[$status] ?? $statusBadges['-'];
              $initials = collect(explode(' ', $employee->name))
                  ->filter()
                  ->take(2)
                  ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                  ->implode('');
            @endphp
            <tr wire:key="employee-{{ $employee->id }}"
              class="transition hover:bg-gray-50/80 dark:hover:bg-gray-700/40">
              <td class="whitespace-nowrap px-5 py-3.5">
                <div class="flex items-center gap-3">
                  <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                    {{ $initials }}
                  </div>
                  <div>
                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                      {{ $employee->name }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                      {{ $employee->email }}
                    </div>
                  </div>
                </div>
              </td>
              <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-700 dark:text-gray-300">
                <div>{{ $employee->division?->name ?? '-' }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $employee->jobTitle?->name ?? '-' }}</div>
              </td>
              <td class="whitespace-nowrap px-4 py-3.5 text-sm text-gray-700 dark:text-gray-300">
                {{ $attendance?->shift?->name ?? '-' }}
              </td>
              <td class="whitespace-nowrap px-4 py-3.5 text-center">
                <span
                  class="{{ $badgeStyle['badge'] }} inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium">
                  <span class="{{ $badgeStyle['dot'] }} h-1.5 w-1.5 rounded-full"></span>
                  {{ $badgeStyle['label'] }}
                </span>
              </td>
              <td class="whitespace-nowrap px-4 py-3.5 text-sm tabular-nums text-gray-700 dark:text-gray-300">
                {{ $timeIn ?? '-' }}
              </td>
              <td class="whitespace-nowrap px-4 py-3.5 text-sm tabular-nums text-gray-700 dark:text-gray-300">
                {{ $timeOut ?? '-' }}
              </td>
              <td class="whitespace-nowrap px-5 py-3.5 text-right text-sm">
                @if ($attendance && ($attendance->attachment || $attendance->note || $attendance->lat_lng))
                  <x-button type="button" wire:click="show({{ $attendance->id }})"
                    onclick="setLocation({{ $attendance->latitude ?? 0 }}, {{ $attendance->longitude ?? 0 }})"
                    class="px-3 py-1.5 text-xs">
                    {{ __('Detail') }}
                  </x-button>
                @else
                  <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-5 py-10 text-center">
                <div class="flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                  <x-heroicon-o-funnel class="mb-2 h-8 w-8" />
                  <p class="text-sm font-medium text-gray-600 dark:text-gray-300">
                    Tidak ada data karyawan yang sesuai filter
                  </p>
                  @if ($hasActiveFilters)
                    <button type="button" wire:click="resetFilters"
                      class="mt-2 text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                      Tampilkan semua karyawan
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($employees->hasPages())
      <div class="border-t border-gray-200/80 px-5 py-3 dark:border-gray-700">
        {{ $employees->links() }}
      </div>
    @endif
  </div>

  <x-attendance-detail-modal :current-attendance="$currentAttendance" />
  @stack('attendance-detail-scripts')
</div>
