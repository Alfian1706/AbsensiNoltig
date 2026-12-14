<div class="w-full">
  @php
    use Illuminate\Support\Carbon;
  @endphp
  @pushOnce('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  @endpushOnce
  @pushOnce('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
      integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
      let currentMap = document.getElementById('currentMap');
      let map = document.getElementById('map');

      setTimeout(() => {
        toggleMap();
        toggleCurrentMap();
      }, 1000);

      function toggleCurrentMap() {
        const mapIsVisible = currentMap.style.display === "none";
        currentMap.style.display = mapIsVisible ? "block" : "none";
        document.querySelector('#toggleCurrentMap').innerHTML = mapIsVisible ?
          `<x-heroicon-s-chevron-up class="mr-1 h-5 w-5" />` :
          `<x-heroicon-s-chevron-down class="mr-1 h-5 w-5" />`;
        if (mapIsVisible && window.currentMapInstance) {
          setTimeout(() => window.currentMapInstance.invalidateSize(), 100);
        }
      }

      function toggleMap() {
        const mapIsVisible = map.style.display === "none";
        map.style.display = mapIsVisible ? "block" : "none";
      }
    </script>
  @endpushOnce

  @if (!$isAbsence)
    <script src="{{ url('/assets/js/html5-qrcode.min.js') }}"></script>
  @endif

  <div class="flex flex-col gap-4 md:flex-row">
    @if (!$isAbsence)
      <div class="flex flex-col gap-4">
        <div>
          <input type="hidden" id="shift" value="{{ $shift_id ?? '' }}" />
          <div
            class="flex items-center justify-between rounded-md border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-800 shadow-sm dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
            <div class="flex items-center gap-2">
              <x-heroicon-o-clock class="h-4 w-4 shrink-0 text-gray-500 dark:text-gray-400" />
              @if ($assignedShift)
                <span class="font-medium">
                  {{ $assignedShift->name . ' | ' . $assignedShift->start_time . ' - ' . $assignedShift->end_time }}
                </span>
              @else
                <span class="font-medium text-red-600 dark:text-red-400">
                  Shift belum ditentukan oleh admin
                </span>
              @endif
            </div>
            <span
              class="rounded bg-gray-200 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-400">
              Shift
            </span>
          </div>
        </div>
        <div class="flex justify-center outline outline-gray-100 dark:outline-slate-700" wire:ignore>
          <div id="scanner" class="min-h-72 sm:min-h-96 w-72 rounded-sm outline-dashed outline-slate-500 sm:w-96">
          </div>
        </div>
      </div>
    @endif
    <div class="w-full">
      <h4 id="scanner-error" class="mb-3 text-lg font-semibold text-red-500 dark:text-red-400 sm:text-xl" wire:ignore>
      </h4>
      <h4 id="scanner-result" class="mb-3 hidden text-lg font-semibold text-green-500 dark:text-green-400 sm:text-xl">
        {{ $successMsg }}
      </h4>
      <div id="latlng" class="mb-3 text-lg font-semibold text-gray-600 dark:text-gray-100 sm:text-xl">
        <div>{{ __('Date') . ': ' . now()->format('d/m/Y') }}</div>

        <div class="mt-1 flex flex-wrap items-center justify-between gap-2">
          <div class="min-w-0 flex-1">
            @if (!is_null($currentLiveCoords))
              <a href="{{ \App\Helpers::getGoogleMapsUrl($currentLiveCoords[0], $currentLiveCoords[1]) }}" target="_blank"
                class="underline hover:text-blue-400">
                {{ __('Your location') . ': ' . $currentLiveCoords[0] . ', ' . $currentLiveCoords[1] }}
              </a>
            @else
              <span>{{ __('Your location') . ': -, -' }}</span>
            @endif
          </div>

          <div class="flex shrink-0 items-center gap-2" wire:ignore>
            <button type="button" id="refreshLocationBtn" onclick="refreshLocation()"
              class="inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:opacity-60 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
              title="Refresh Lokasi">
              <x-heroicon-o-arrow-path id="refreshLocationIcon" class="h-4 w-4" />
              <span>Refresh Lokasi</span>
            </button>
            <button type="button" class="text-nowrap h-7 px-1" onclick="toggleCurrentMap()" id="toggleCurrentMap"
              title="Tampilkan/Sembunyikan Peta">
              <x-heroicon-s-chevron-down class="mr-1 h-5 w-5" />
            </button>
          </div>
        </div>
        <div class="my-6 h-72 w-full md:h-96" id="currentMap" wire:ignore></div>
      </div>
      <div class="grid grid-cols-2 gap-3 md:grid-cols-1 lg:grid-cols-2 xl:grid-cols-3">
        <div
          class="{{ $attendance?->status == 'late' ? 'bg-red-200 dark:bg-red-900' : 'bg-blue-200 dark:bg-blue-900' }} flex items-center justify-between rounded-md px-4 py-2 text-gray-800 dark:text-white dark:shadow-gray-700">
          <div>
            <h4 class="text-lg font-semibold md:text-xl">Absen Masuk</h4>
            <div class="flex flex-col sm:flex-row">
              <span>
                @if ($isAbsence)
                  {{ $attendance ? __("status_" . $attendance->status) : '-' }}
                @else
                  {{ $attendance?->time_in ? Carbon::parse($attendance?->time_in)->format('H:i:s') : 'Belum Absen' }}
                @endif
              </span>
              @if ($attendance?->status == 'late')
                <span class="mx-1 hidden sm:inline-block">|</span>
              @endif
              <span>{{ $attendance?->status == 'late' ? 'Terlambat: Ya' : '' }}</span>
            </div>
          </div>
          <x-heroicon-o-arrows-pointing-in class="h-5 w-5" />
        </div>
        <div
          class="flex items-center justify-between rounded-md bg-orange-200 px-4 py-2 text-gray-800 dark:bg-orange-900 dark:text-white dark:shadow-gray-700">
          <div>
            <h4 class="text-lg font-semibold md:text-xl">Absen Keluar</h4>
            @if ($isAbsence)
              {{ $attendance ? __("status_" . $attendance->status) : '-' }}
            @else
              {{ $attendance?->time_out ? Carbon::parse($attendance?->time_out)->format('H:i:s') : 'Belum Absen' }}
            @endif
          </div>
          <x-heroicon-o-arrows-pointing-out class="h-5 w-5" />
        </div>
        <button
          class="col-span-2 flex items-center justify-between rounded-md bg-purple-200 px-4 py-2 text-gray-800 dark:bg-purple-900 dark:text-white dark:shadow-gray-700 md:col-span-1 lg:col-span-2 xl:col-span-1"
          {{ is_null($attendance?->lat_lng) ? 'disabled' : 'onclick=toggleMap()' }} id="toggleMap">
          <div>
            <h4 class="text-lg font-semibold md:text-xl">Koordinat Absen</h4>
            @if (is_null($attendance?->lat_lng))
              Belum Absen
            @else
              <a href="{{ \App\Helpers::getGoogleMapsUrl($attendance?->latitude, $attendance?->longitude) }}"
                target="_blank" class="underline hover:text-blue-400">
                {{ $attendance?->latitude . ', ' . $attendance?->longitude }}
              </a>
            @endif
          </div>
          <x-heroicon-o-map-pin class="h-6 w-6" />
        </button>
      </div>

      <div class="my-6 h-52 w-full md:h-64" id="map" wire:ignore></div>

      <hr class="my-4">

      <div class="grid grid-cols-2 gap-3 md:grid-cols-2 lg:grid-cols-3" wire:ignore>
        <a href="{{ route('apply-leave') }}">
          <div
            class="flex flex-col-reverse items-center justify-center gap-2 rounded-md bg-amber-500 px-4 py-2 text-center font-medium text-white shadow-md shadow-gray-400 transition duration-100 hover:bg-amber-600 dark:shadow-gray-700 md:flex-row md:gap-3">
            Ajukan Izin
            <x-heroicon-o-envelope-open class="h-6 w-6 text-white" />
          </div>
        </a>
        <a href="{{ route('attendance-history') }}">
          <div
            class="flex flex-col-reverse items-center justify-center gap-2 rounded-md bg-blue-500 px-4 py-2 text-center font-medium text-white shadow-md shadow-gray-400 hover:bg-blue-600 dark:shadow-gray-700 md:flex-row md:gap-3">
            Riwayat Absen
            <x-heroicon-o-clock class="h-6 w-6 text-white" />
          </div>
        </a>
        <a href="{{ route('leave-history') }}">
          <div
            class="flex flex-col-reverse items-center justify-center gap-2 rounded-md bg-indigo-500 px-4 py-2 text-center font-medium text-white shadow-md shadow-gray-400 hover:bg-indigo-600 dark:shadow-gray-700 md:flex-row md:gap-3">
            Riwayat Izin
            <x-heroicon-o-document-text class="h-6 w-6 text-white" />
          </div>
        </a>
      </div>
    </div>
  </div>
</div>

@script
  <script>
    const errorMsg = document.querySelector('#scanner-error');
    let currentMapInstance = null;
    let currentLocationMarker = null;
    let locationAlertShown = false;

    const geoOptions = {
      enableHighAccuracy: true,
      timeout: 10000,
      maximumAge: 0,
    };

    function updatePosition(position) {
      const lat = Number(position.coords.latitude);
      const lng = Number(position.coords.longitude);
      $wire.$set('currentLiveCoords', [lat, lng]);

      if (currentMapInstance) {
        currentMapInstance.setView([lat, lng], 15);
        if (currentLocationMarker) {
          currentLocationMarker.setLatLng([lat, lng]);
        } else {
          currentLocationMarker = L.marker([lat, lng]).addTo(currentMapInstance);
        }
      }
    }

    function handleGeoError(err) {
      console.error(`ERROR(${err.code}): ${err.message}`);
      if (!locationAlertShown) {
        locationAlertShown = true;
        alert('{{ __('Please enable your location') }}');
      }
    }

    window.refreshLocation = function() {
      if (!navigator.geolocation) {
        errorMsg.innerHTML = 'Gagal mendeteksi lokasi';
        return;
      }

      const btn = document.querySelector('#refreshLocationBtn');
      const icon = document.querySelector('#refreshLocationIcon');
      if (btn) btn.disabled = true;
      if (icon) icon.classList.add('animate-spin');

      navigator.geolocation.getCurrentPosition(
        (position) => {
          updatePosition(position);
          if (btn) btn.disabled = false;
          if (icon) icon.classList.remove('animate-spin');
        },
        (err) => {
          locationAlertShown = false;
          handleGeoError(err);
          if (btn) btn.disabled = false;
          if (icon) icon.classList.remove('animate-spin');
        },
        geoOptions
      );
    };

    getLocation();

    async function getLocation() {
      if (navigator.geolocation) {
        currentMapInstance = L.map('currentMap');
        window.currentMapInstance = currentMapInstance;
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 21,
        }).addTo(currentMapInstance);
        navigator.geolocation.watchPosition(updatePosition, handleGeoError, geoOptions);
      } else {
        errorMsg.innerHTML = 'Gagal mendeteksi lokasi';
      }
    }

    if (!$wire.isAbsence) {
      const scanner = new Html5Qrcode('scanner');

      const config = {
        formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE],
        fps: 15,
        aspectRatio: 1,
        qrbox: {
          width: 280,
          height: 280
        },
        supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
      };

      async function startScanning() {
        if (scanner.getState() === Html5QrcodeScannerState.PAUSED) {
          return scanner.resume();
        }
        await scanner.start({
            facingMode: "environment"
          },
          config,
          onScanSuccess,
        );
      }

      async function onScanSuccess(decodedText, decodedResult) {
        console.log(`Code matched = ${decodedText}`, decodedResult);

        if (scanner.getState() === Html5QrcodeScannerState.SCANNING) {
          scanner.pause(true);
        }

        if (!(await checkTime())) {
          await startScanning();
          return;
        }

        const result = await $wire.scan(decodedText);

        if (result === true) {
          return onAttendanceSuccess();
        } else if (typeof result === 'string') {
          errorMsg.innerHTML = result;
        }

        setTimeout(async () => {
          await startScanning();
        }, 500);
      }

      async function checkTime() {
        const attendance = await $wire.getAttendance();

        if (attendance) {
          const timeIn = new Date(attendance.time_in).valueOf();
          const diff = (Date.now() - timeIn) / (1000 * 3600);
          const minAttendanceTime = 1;
          console.log(`Difference = ${diff}`);
          if (diff <= minAttendanceTime) {
            const timeIn = new Date(attendance.time_in).toLocaleTimeString([], {
              hour: 'numeric',
              minute: 'numeric',
              second: 'numeric',
              hour12: false,
            });
            const confirmation = confirm(
              `Anda baru saja absen pada ${timeIn}, apakah ingin melanjutkan untuk absen keluar?`
            );
            return confirmation;
          }
        }
        return true;
      }

      function onAttendanceSuccess() {
        scanner.stop();
        errorMsg.innerHTML = '';
        document.querySelector('#scanner-result').classList.remove('hidden');
      }

      const observer = new MutationObserver((mutationList, observer) => {
        const classes = ['text-white', 'bg-blue-500', 'dark:bg-blue-400', 'rounded-md', 'px-3', 'py-1'];
        for (const mutation of mutationList) {
          if (mutation.type === 'childList') {
            const startBtn = document.querySelector('#html5-qrcode-button-camera-start');
            const stopBtn = document.querySelector('#html5-qrcode-button-camera-stop');
            const fileBtn = document.querySelector('#html5-qrcode-button-file-selection');
            const permissionBtn = document.querySelector('#html5-qrcode-button-camera-permission');

            if (startBtn) {
              startBtn.classList.add(...classes);
              stopBtn.classList.add(...classes, 'bg-red-500');
              fileBtn.classList.add(...classes);
            }

            if (permissionBtn)
              permissionBtn.classList.add(...classes);
          }
        }
      });

      observer.observe(document.querySelector('#scanner'), {
        childList: true,
        subtree: true,
      });

      const shift = document.querySelector('#shift');
      const missingShiftMsg = 'Shift Anda belum ditentukan oleh admin.';
      setTimeout(() => {
        if (!shift || !shift.value) {
          errorMsg.innerHTML = missingShiftMsg;
        } else {
          startScanning();
        }
      }, 1000);

      const map = L.map('map').setView([
        Number({{ $attendance?->latitude }}),
        Number({{ $attendance?->longitude }}),
      ], 13);
      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 21,
      }).addTo(map);
      L.marker([
        Number({{ $attendance?->latitude }}),
        Number({{ $attendance?->longitude }}),
      ]).addTo(map);
    }
  </script>
@endscript
