@extends('layouts.app')

@section('title', 'BD Locations')

@section('content')
    <div class="page-head">
        <span class="pill">sanvalabs/bd-locations</span>
        <h1>BD Locations</h1>
        <p>All {{ $divisions->count() }} divisions, {{ $divisions->sum('districts_count') }} districts and {{ $divisions->sum('upazilas_count') }} upazilas of Bangladesh, with Bangla names, loaded by one command.</p>
    </div>

    <div class="grid-2">
        <section class="card">
            <h2>Dependent dropdown</h2>
            <p class="lead">Pick a division, then a district, then an upazila. Each list comes from the package's JSON routes.</p>

            <div class="field">
                <span class="legend">Language</span>
                <div class="options">
                    <label class="option"><input type="radio" name="lang" value="en" checked><span>English</span></label>
                    <label class="option"><input type="radio" name="lang" value="bn"><span class="bn">বাংলা</span></label>
                </div>
            </div>

            <div class="field">
                <label for="division">Division</label>
                <select id="division" class="input bn"><option value="">Loading…</option></select>
            </div>
            <div class="field">
                <label for="district">District</label>
                <select id="district" class="input bn" disabled><option value="">Choose a division first</option></select>
            </div>
            <div class="field" style="margin-bottom: 0">
                <label for="upazila">Upazila</label>
                <select id="upazila" class="input bn" disabled><option value="">Choose a district first</option></select>
            </div>
        </section>

        <section class="card">
            <h2>Selected address</h2>
            <p class="lead" id="selected-empty">Choose an upazila to see its full address.</p>

            <div id="selected" hidden>
                <p class="big" id="address" style="margin: 0 0 4px"></p>
                <p class="hint bn" id="address-other" style="margin: 0 0 20px"></p>

                <dl class="kv">
                    <dt>Upazila</dt>
                    <dd><span id="upazila-name" class="bn"></span> <span class="badge mono" id="upazila-code"></span></dd>
                    <dt>District</dt>
                    <dd><span id="district-name" class="bn"></span> <span class="badge mono" id="district-code"></span></dd>
                    <dt>Division</dt>
                    <dd><span id="division-name" class="bn"></span> <span class="badge mono" id="division-code"></span></dd>
                    <dt>Location</dt>
                    <dd class="mono"><a id="map-link" target="_blank" rel="noopener"></a></dd>
                </dl>
            </div>

            <h2 style="margin-top: 24px">API calls</h2>
            <p class="lead">Made by this page as you choose</p>
            <pre class="code" id="calls"></pre>
        </section>
    </div>

    <section class="card">
        <div class="card-head">
            <div>
                <h2>Find an upazila</h2>
                <p class="lead" style="margin: 0">Search in English or Bangla. The district and division come from the relationships.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('locations.index') }}" class="field">
            <div class="input-row">
                <input type="search" name="q" id="q" value="{{ $search }}" placeholder="Savar or সাভার" class="input bn" autocomplete="off">
                <button type="submit" class="btn">Search</button>
            </div>
            <div class="chips">
                @foreach (['Sadar', 'Savar', 'সাভার', 'Cox', 'নগর', 'Teknaf'] as $sample)
                    <a href="{{ route('locations.index', ['q' => $sample]) }}#q" class="chip bn">{{ $sample }}</a>
                @endforeach
            </div>
        </form>

        @if ($search !== '')
            @if ($results->isEmpty())
                <p class="empty">No upazila matches "<span class="bn">{{ $search }}</span>".</p>
            @else
                <p class="hint" style="margin: 0 0 8px">{{ $results->count() === 25 ? 'First 25 matches' : $results->count().' '.Str::plural('match', $results->count()) }}</p>
                <div class="table-wrap">
                    <table>
                        <tr><th>Upazila</th><th>District</th><th>Division</th><th>BBS code</th></tr>
                        @foreach ($results as $upazila)
                            <tr>
                                <td>{{ $upazila->name }} <span class="hint bn">{{ $upazila->name_bn }}</span></td>
                                <td>{{ $upazila->district->name }} <span class="hint bn">{{ $upazila->district->name_bn }}</span></td>
                                <td>{{ $upazila->district->division->name }}</td>
                                <td class="mono hint">{{ $upazila->bbs_code }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            @endif
        @endif
    </section>

    <section class="card">
        <h2>Divisions</h2>
        <p class="lead"><code>Division::withCount(['districts', 'upazilas'])</code>. Upazilas are counted through districts with <code>hasManyThrough</code>.</p>
        <div class="table-wrap">
            <table>
                <tr><th>Division</th><th>বিভাগ</th><th>Districts</th><th>Upazilas</th><th>BBS code</th></tr>
                @foreach ($divisions as $division)
                    <tr>
                        <td>{{ $division->name }}</td>
                        <td class="bn">{{ $division->name_bn }}</td>
                        <td>{{ $division->districts_count }}</td>
                        <td>{{ $division->upazilas_count }}</td>
                        <td class="mono hint">{{ $division->bbs_code }}</td>
                    </tr>
                @endforeach
                <tr class="total">
                    <td>Total</td>
                    <td class="bn">মোট</td>
                    <td>{{ $divisions->sum('districts_count') }}</td>
                    <td>{{ $divisions->sum('upazilas_count') }}</td>
                    <td></td>
                </tr>
            </table>
        </div>
    </section>

    <style>
        select.input { appearance: none; cursor: pointer; background-image: linear-gradient(45deg, transparent 50%, var(--muted) 50%), linear-gradient(135deg, var(--muted) 50%, transparent 50%); background-position: calc(100% - 20px) 50%, calc(100% - 15px) 50%; background-size: 5px 5px; background-repeat: no-repeat; padding-right: 40px; }
        select.input:disabled { opacity: .55; cursor: not-allowed; }
        a.chip { display: inline-block; text-decoration: none; }
        tr.total td { font-weight: 700; border-top: 2px solid var(--border); }
    </style>

    <script>
        const prefix = @json(url(config('bd-locations.routes.prefix')));
        const upazilaUrl = @json(route('locations.upazila', ['upazila' => '__id__']));
        const selects = {
            division: document.getElementById('division'),
            district: document.getElementById('district'),
            upazila: document.getElementById('upazila'),
        };
        const calls = document.getElementById('calls');
        const cache = {};

        const lang = () => document.querySelector('input[name=lang]:checked').value;
        const label = (item) => lang() === 'bn' ? item.name_bn : item.name;

        async function getJson(url) {
            calls.insertAdjacentHTML('beforeend', `${calls.innerHTML ? '\n' : ''}<span class="k">GET</span> ${url}`);
            cache[url] ??= await fetch(url, { headers: { Accept: 'application/json' } }).then((r) => r.json());
            return cache[url];
        }

        function fill(select, items, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
            for (const item of items) {
                select.add(new Option(label(item), item.id));
            }
            select.disabled = items.length === 0;
            select.dataset.items = JSON.stringify(items);
        }

        function reset(select, placeholder) {
            fill(select, [], placeholder);
        }

        async function loadDivisions() {
            fill(selects.division, await getJson(`${prefix}/divisions`), 'Choose a division');
        }

        selects.division.addEventListener('change', async () => {
            reset(selects.upazila, 'Choose a district first');
            showSelected(null);
            if (! selects.division.value) return reset(selects.district, 'Choose a division first');
            fill(selects.district, await getJson(`${prefix}/divisions/${selects.division.value}/districts`), 'Choose a district');
        });

        selects.district.addEventListener('change', async () => {
            showSelected(null);
            if (! selects.district.value) return reset(selects.upazila, 'Choose a district first');
            fill(selects.upazila, await getJson(`${prefix}/districts/${selects.district.value}/upazilas`), 'Choose an upazila');
        });

        selects.upazila.addEventListener('change', async () => {
            showSelected(selects.upazila.value ? await getJson(upazilaUrl.replace('__id__', selects.upazila.value)) : null);
        });

        let current = null;

        function showSelected(data) {
            current = data;
            document.getElementById('selected').hidden = ! data;
            document.getElementById('selected-empty').hidden = !! data;
            if (! data) return;

            const bn = lang() === 'bn';
            const name = (item) => bn ? item.name_bn : item.name;
            const other = (item) => bn ? item.name : item.name_bn;

            document.getElementById('address').textContent = `${name(data.upazila)}, ${name(data.district)}`;
            document.getElementById('address-other').textContent = `${other(data.upazila)}, ${other(data.district)}, ${other(data.division)}`;

            for (const level of ['upazila', 'district', 'division']) {
                document.getElementById(`${level}-name`).textContent = name(data[level]);
                document.getElementById(`${level}-code`).textContent = data[level].bbs_code;
            }

            const map = document.getElementById('map-link');
            map.textContent = `${data.upazila.lat}, ${data.upazila.lon}`;
            map.href = `https://www.google.com/maps?q=${data.upazila.lat},${data.upazila.lon}`;
        }

        // Switching language relabels the lists and keeps the current choice.
        document.querySelectorAll('input[name=lang]').forEach((radio) => radio.addEventListener('change', () => {
            for (const select of Object.values(selects)) {
                const items = JSON.parse(select.dataset.items || '[]');
                [...select.options].slice(1).forEach((option, i) => option.textContent = label(items[i]));
            }
            showSelected(current);
        }));

        loadDivisions();
    </script>
@endsection
