<x-filament-panels::page>
    <div class="fi-section rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <label for="day-type" class="text-sm font-medium">Day type</label>
            <select id="day-type" class="rounded-lg border-gray-300 text-sm dark:bg-gray-800">
                <option value="normal">Normal day</option>
                <option value="event">Event day</option>
            </select>
        </div>

        <div id="qr-reader" style="width: 100%; max-width: 420px;"></div>

        <p id="scan-status" class="mt-4 text-sm text-gray-600 dark:text-gray-300">
            Point the camera at a volunteer's QR code. The first scan checks them in;
            scanning the same code again checks them out.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusEl = document.getElementById('scan-status');
            const dayTypeEl = document.getElementById('day-type');
            let busy = false;

            const scanner = new Html5Qrcode('qr-reader');

            function onScanSuccess(decodedText) {
                if (busy) return;
                busy = true;

                fetch('{{ route('attendance.scan') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        registration_id: decodedText,
                        day_type: dayTypeEl.value,
                    }),
                })
                    .then((response) => response.json().then((data) => ({ ok: response.ok, data })))
                    .then(({ ok, data }) => {
                        if (!ok) {
                            statusEl.textContent = data.error || 'That QR code did not match a volunteer.';
                            statusEl.className = 'mt-4 text-sm text-danger-600';
                            return;
                        }

                        const verb = data.action === 'checked_in' ? 'checked in' : 'checked out';
                        statusEl.textContent = `${data.volunteer.full_name} (${data.volunteer.registration_id}) ${verb}.`;
                        statusEl.className = 'mt-4 text-sm text-success-600 font-medium';
                    })
                    .catch(() => {
                        statusEl.textContent = 'Could not reach the server — check your connection and try again.';
                        statusEl.className = 'mt-4 text-sm text-danger-600';
                    })
                    .finally(() => {
                        // Short cooldown so the same code isn't scanned twice in one pass.
                        setTimeout(() => { busy = false; }, 2500);
                    });
            }

            Html5Qrcode.getCameras()
                .then((cameras) => {
                    if (!cameras || !cameras.length) {
                        statusEl.textContent = 'No camera found on this device.';
                        return;
                    }
                    scanner.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: 250 },
                        onScanSuccess,
                        () => {} // ignore per-frame "no QR found" errors
                    );
                })
                .catch(() => {
                    statusEl.textContent = 'Camera access was denied or is unavailable. Use "Log now" for manual entry instead.';
                    statusEl.className = 'mt-4 text-sm text-danger-600';
                });
        });
    </script>
</x-filament-panels::page>
