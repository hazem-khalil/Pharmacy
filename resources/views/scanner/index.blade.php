@extends('layouts.app')

@section('title', __('app.scanner.title'))

@section('content')
    <div class="page-head">
        <h1>{{ __('app.scanner.title') }}</h1>
        <a href="{{ route('movements.index') }}" class="btn secondary">{{ __('app.scanner.history') }}</a>
    </div>

    <div class="grid" style="grid-template-columns: 1fr 1fr; align-items: start;">
        <div class="card">
            <h2>{{ __('app.scanner.camera') }}</h2>
            <div id="reader" style="width: 100%; min-height: 240px; background: #0f172a; border-radius: 10px; overflow: hidden;"></div>

            <div class="actions" style="margin-top: 12px;">
                <button id="startBtn" type="button" class="btn">{{ __('app.scanner.start') }}</button>
                <button id="stopBtn" type="button" class="btn secondary" disabled>{{ __('app.scanner.stop') }}</button>
            </div>

            <div class="field" style="margin-top: 16px;">
                <label for="manualCode">{{ __('app.scanner.manual_label') }}</label>
                <div class="toolbar" style="margin: 0;">
                    <input type="text" id="manualCode" placeholder="{{ __('app.scanner.manual_placeholder') }}" style="flex: 1;">
                    <button id="manualBtn" type="button" class="btn secondary">{{ __('app.scanner.lookup') }}</button>
                </div>
            </div>

            <div id="scanMsg" class="muted" style="margin-top: 8px;">{{ __('app.scanner.point') }}</div>
        </div>

        <div class="card" id="resultCard" style="display: none;">
            <h2 id="rName">&mdash;</h2>
            <div id="rSub" class="muted"></div>

            <div class="grid cols-4" style="margin: 12px 0;">
                <div class="stat">
                    <div class="label">{{ __('app.col.in_stock') }}</div>
                    <div class="value" id="rStock">0</div>
                </div>
                <div class="stat">
                    <div class="label">{{ __('app.scanner.batch') }}</div>
                    <div class="value" id="rBatch" style="font-size: 18px;">&mdash;</div>
                </div>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="qty">{{ __('app.scanner.quantity') }}</label>
                    <input type="number" id="qty" min="1" value="1">
                </div>
                <div class="field">
                    <label for="batchNumber">{{ __('app.scanner.batch_number') }}</label>
                    <input type="text" id="batchNumber">
                </div>
                <div class="field">
                    <label for="expiry">{{ __('app.scanner.expiry') }}</label>
                    <input type="date" id="expiry">
                </div>
            </div>

            <div class="actions">
                <button id="sellBtn" type="button" class="btn" style="background: #b91c1c;">{{ __('app.scanner.sell') }}</button>
                <button id="receiveBtn" type="button" class="btn" style="background: #15803d;">{{ __('app.scanner.receive') }}</button>
                <button id="rescanBtn" type="button" class="btn secondary">{{ __('app.scanner.rescan') }}</button>
            </div>

            <div id="resultMsg" style="margin-top: 12px;"></div>
        </div>
    </div>

    @php
        $scannerLang = [
            'looking_up' => __('app.scanner.js.looking_up'),
            'no_match' => __('app.scanner.js.no_match'),
            'matched_batch' => __('app.scanner.js.matched_batch'),
            'matched_medicine' => __('app.scanner.js.matched_medicine'),
            'found' => __('app.scanner.js.found'),
            'something_wrong' => __('app.scanner.js.something_wrong'),
            'new_stock' => __('app.scanner.js.new_stock'),
            'scanning' => __('app.scanner.js.scanning'),
            'library_error' => __('app.scanner.js.library_error'),
            'camera_error' => __('app.scanner.js.camera_error'),
        ];
    @endphp

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const urls = {
            lookup: @json(route('scan.lookup')),
            sell: @json(route('scan.sell')),
            receive: @json(route('scan.receive')),
        };
        const lang = @json($scannerLang);

        let medicine = null;
        let batch = null;
        let scanner = null;
        let running = false;

        const $ = (id) => document.getElementById(id);

        async function post(url, body) {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(body),
            });
            const data = await response.json();
            return { ok: response.ok, data };
        }

        function firstError(data) {
            if (data.errors) {
                return Object.values(data.errors)[0][0];
            }
            return data.message || lang.something_wrong;
        }

        async function lookup(code) {
            if (!code) {
                return;
            }

            $('scanMsg').textContent = lang.looking_up.replace(':code', code);
            const { ok, data } = await post(urls.lookup, { code });

            if (!ok || !data.found) {
                $('resultCard').style.display = 'none';
                $('scanMsg').textContent = data.message || lang.no_match;
                return;
            }

            medicine = data.medicine;
            batch = data.batch;

            $('rName').textContent = data.medicine.name;
            const matchedLabel = data.matched === 'batch' ? lang.matched_batch : lang.matched_medicine;
            $('rSub').textContent = matchedLabel.replace(':unit', data.medicine.unit);
            $('rStock').textContent = data.medicine.stock;
            $('rBatch').textContent = data.batch ? data.batch.batch_number : '—';
            $('batchNumber').value = data.batch ? data.batch.batch_number : '';
            $('expiry').value = data.batch ? data.batch.expiry_date : '';
            $('qty').value = 1;
            $('resultMsg').innerHTML = '';
            $('resultCard').style.display = 'block';
            $('scanMsg').textContent = lang.found.replace(':name', data.medicine.name);
        }

        function refreshStock(value) {
            $('rStock').textContent = value;
            if (medicine) {
                medicine.stock = value;
            }
        }

        $('sellBtn').addEventListener('click', async () => {
            if (!medicine) {
                return;
            }

            const { ok, data } = await post(urls.sell, {
                medicine_id: medicine.id,
                batch_id: batch ? batch.id : null,
                quantity: parseInt($('qty').value, 10) || 1,
            });

            if (ok) {
                refreshStock(data.stock);
                $('resultMsg').innerHTML = '<div class="alert success">' + data.message + lang.new_stock.replace(':stock', data.stock) + '</div>';
            } else {
                $('resultMsg').innerHTML = '<div class="alert" style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca">' + firstError(data) + '</div>';
            }
        });

        $('receiveBtn').addEventListener('click', async () => {
            if (!medicine) {
                return;
            }

            const { ok, data } = await post(urls.receive, {
                medicine_id: medicine.id,
                batch_number: $('batchNumber').value,
                quantity: parseInt($('qty').value, 10) || 1,
                expiry_date: $('expiry').value,
            });

            if (ok) {
                refreshStock(data.stock);
                $('resultMsg').innerHTML = '<div class="alert success">' + data.message + lang.new_stock.replace(':stock', data.stock) + '</div>';
            } else {
                $('resultMsg').innerHTML = '<div class="alert" style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca">' + firstError(data) + '</div>';
            }
        });

        $('manualBtn').addEventListener('click', () => lookup($('manualCode').value.trim()));
        $('manualCode').addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                lookup($('manualCode').value.trim());
            }
        });

        async function onScanSuccess(decodedText) {
            await stopCamera();
            $('manualCode').value = decodedText;
            lookup(decodedText);
        }

        async function startCamera() {
            if (running) {
                return;
            }

            if (typeof Html5Qrcode === 'undefined') {
                $('scanMsg').textContent = lang.library_error;
                return;
            }

            scanner = scanner || new Html5Qrcode('reader');

            try {
                await scanner.start(
                    { facingMode: 'environment' },
                    {
                        fps: 10,
                        qrbox: { width: 260, height: 160 },
                        formatsToSupport: [
                            Html5QrcodeSupportedFormats.QR_CODE,
                            Html5QrcodeSupportedFormats.EAN_13,
                            Html5QrcodeSupportedFormats.EAN_8,
                            Html5QrcodeSupportedFormats.CODE_128,
                            Html5QrcodeSupportedFormats.CODE_39,
                            Html5QrcodeSupportedFormats.UPC_A,
                            Html5QrcodeSupportedFormats.UPC_E,
                            Html5QrcodeSupportedFormats.ITF,
                        ],
                    },
                    onScanSuccess,
                    () => {}
                );
                running = true;
                $('startBtn').disabled = true;
                $('stopBtn').disabled = false;
                $('scanMsg').textContent = lang.scanning;
            } catch (error) {
                $('scanMsg').textContent = lang.camera_error.replace(':error', error);
            }
        }

        async function stopCamera() {
            if (!running || !scanner) {
                return;
            }

            try {
                await scanner.stop();
            } catch (error) {
                // ignore
            }

            running = false;
            $('startBtn').disabled = false;
            $('stopBtn').disabled = true;
        }

        $('startBtn').addEventListener('click', startCamera);
        $('stopBtn').addEventListener('click', stopCamera);
        $('rescanBtn').addEventListener('click', () => {
            $('resultCard').style.display = 'none';
            $('resultMsg').innerHTML = '';
            medicine = null;
            batch = null;
            startCamera();
        });
    </script>
@endsection
