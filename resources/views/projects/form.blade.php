@extends('layouts.app')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('home') }}" class="text-sm text-blue-600">← Back to dashboard</a>
    <h1 class="text-3xl font-black mt-3">{{ $project->exists ? 'Edit project' : 'Create project' }}</h1>

    <form method="POST" action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}" class="mt-6 card bg-white rounded-2xl p-6 grid md:grid-cols-2 gap-5">
        @csrf
        @if($project->exists) @method('PUT') @endif

        <label class="block text-sm font-semibold">
            Project name
            <input name="name" type="text" value="{{ old('name', $project->name) }}" class="mt-2 w-full rounded-xl border px-3 py-2" required>
        </label>

        <label class="block text-sm font-semibold">
            Client / organization
            <input name="client" type="text" value="{{ old('client', $project->client) }}" class="mt-2 w-full rounded-xl border px-3 py-2">
        </label>

        <label class="block text-sm font-semibold">
            General Contractor by
            <input name="general_contractor" type="text" value="{{ old('general_contractor', $project->general_contractor) }}" class="mt-2 w-full rounded-xl border px-3 py-2" placeholder="Contractor or company name">
        </label>

        <label class="block text-sm font-semibold">
            Category
            <input name="category" type="text" value="{{ old('category', $project->category) }}" class="mt-2 w-full rounded-xl border px-3 py-2" required>
        </label>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold" for="project-location">Location</label>
            <div id="project-location-autocomplete" class="mt-2"></div>
            <input id="project-location" name="location" type="hidden" value="{{ old('location', $project->location) }}" required>
            <input id="project-latitude" name="latitude" type="hidden" value="{{ old('latitude', $project->latitude) }}">
            <input id="project-longitude" name="longitude" type="hidden" value="{{ old('longitude', $project->longitude) }}">
            <div id="project-map" class="mt-3 h-64 w-full rounded-xl border bg-slate-100"></div>
            <p id="project-map-help" class="mt-2 text-xs text-slate-500">Search for a location, select a result, or click the map to set the project location.</p>
        </div>

        <label class="block text-sm font-semibold">
            Project manager
            <input name="manager" type="text" value="{{ old('manager', $project->manager) }}" class="mt-2 w-full rounded-xl border px-3 py-2">
        </label>

        <label class="block text-sm font-semibold">
            Budget
            <input name="budget" type="number" step="0.01" min="0" value="{{ old('budget', $project->budget) }}" class="mt-2 w-full rounded-xl border px-3 py-2">
        </label>

        <label class="block text-sm font-semibold">
            Start date
            <input name="start_date" type="date" value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}" class="mt-2 w-full rounded-xl border px-3 py-2" required>
        </label>

        <label class="block text-sm font-semibold">
            Target completion date
            <input name="target_completion_date" type="date" value="{{ old('target_completion_date', optional($project->target_completion_date)->format('Y-m-d')) }}" class="mt-2 w-full rounded-xl border px-3 py-2" required>
        </label>

        <label class="md:col-span-2 block text-sm font-semibold">
            Description
            <textarea name="description" rows="4" class="mt-2 w-full rounded-xl border px-3 py-2">{{ old('description', $project->description) }}</textarea>
        </label>

        <label class="text-sm font-semibold">
            Progress mode
            <select name="progress_mode" class="mt-2 w-full rounded-xl border px-3 py-2">
                <option value="automatic" @selected(old('progress_mode', $project->progress_mode ?: 'automatic') === 'automatic')>Automatic expected progress</option>
                <option value="manual" @selected(old('progress_mode', $project->progress_mode) === 'manual')>Manual actual + daily increment</option>
            </select>
        </label>

        <label class="text-sm font-semibold">
            Daily increment (%)
            <input name="daily_increment" type="number" step="0.01" min="0" max="100" value="{{ old('daily_increment', $project->daily_increment) }}" class="mt-2 w-full rounded-xl border px-3 py-2">
        </label>

        <div class="md:col-span-2">
            <p class="text-sm font-black mb-2">Assigned engineers</p>
            <div class="flex flex-wrap gap-3">
                @foreach($engineers as $engineer)
                    <label class="rounded-xl border px-3 py-2 text-sm">
                        <input type="checkbox" name="engineers[]" value="{{ $engineer->id }}" @checked($project->engineers->contains($engineer))>
                        {{ $engineer->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <button class="md:col-span-2 rounded-xl bg-blue-600 py-3 font-bold text-white hover:bg-blue-700">
            {{ $project->exists ? 'Save changes' : 'Create project' }}
        </button>
    </form>
</div>

@php($googleMapsKey = config('services.google_maps.key'))
@if($googleMapsKey)
    <script>
        let projectMap;
        let projectMarker;
        let projectGeocoder;
        let projectAutocomplete;

        function initProjectMap() {
            const locationInput = document.getElementById('project-location');
            const locationAutocomplete = document.getElementById('project-location-autocomplete');
            const latitudeInput = document.getElementById('project-latitude');
            const longitudeInput = document.getElementById('project-longitude');
            const defaultPosition = {
                lat: parseFloat(latitudeInput.value) || 14.5995,
                lng: parseFloat(longitudeInput.value) || 120.9842,
            };

            projectMap = new google.maps.Map(document.getElementById('project-map'), {
                center: defaultPosition,
                zoom: latitudeInput.value && longitudeInput.value ? 15 : 12,
                mapTypeControl: false,
                streetViewControl: false,
            });

            projectMarker = new google.maps.Marker({
                map: projectMap,
                position: defaultPosition,
                visible: Boolean(latitudeInput.value && longitudeInput.value),
            });
            projectGeocoder = new google.maps.Geocoder();

            google.maps.importLibrary('places').then(({ PlaceAutocompleteElement }) => {
                projectAutocomplete = new PlaceAutocompleteElement();
                projectAutocomplete.placeholder = 'Search for a project location';
                projectAutocomplete.value = locationInput.value;
                projectAutocomplete.includedRegionCodes = ['ph'];
                projectAutocomplete.locationBias = {
                    radius: 300000,
                    center: defaultPosition,
                };
                locationAutocomplete.appendChild(projectAutocomplete);

                projectAutocomplete.addEventListener('input', () => {
                    locationInput.value = projectAutocomplete.value;
                });

                projectAutocomplete.addEventListener('gmp-select', async ({ placePrediction }) => {
                    const place = placePrediction.toPlace();
                    await place.fetchFields({
                        fields: ['displayName', 'formattedAddress', 'location'],
                    });
                    if (!place.location) return;

                    const position = place.location;
                    locationInput.value = place.formattedAddress || place.displayName || projectAutocomplete.value;
                    projectAutocomplete.value = locationInput.value;
                    latitudeInput.value = position.lat();
                    longitudeInput.value = position.lng();
                    projectMap.setCenter(position);
                    projectMap.setZoom(16);
                    projectMarker.setPosition(position);
                    projectMarker.setVisible(true);
                });
            }).catch(() => {
                locationAutocomplete.innerHTML = '<input type="text" value="" placeholder="Enter a project location" class="w-full rounded-xl border px-3 py-2">';
                const fallbackInput = locationAutocomplete.querySelector('input');
                fallbackInput.value = locationInput.value;
                fallbackInput.addEventListener('input', () => { locationInput.value = fallbackInput.value; });
            });

            projectMap.addListener('click', (event) => {
                const position = event.latLng;
                latitudeInput.value = position.lat();
                longitudeInput.value = position.lng();
                projectMarker.setPosition(position);
                projectMarker.setVisible(true);
                projectGeocoder.geocode({ location: position }, (results, status) => {
                    if (status !== 'OK' || !results?.[0]) return;
                    const address = results[0].formatted_address;
                    locationInput.value = address;
                    if (projectAutocomplete) projectAutocomplete.value = address;
                    projectMap.setCenter(position);
                });
            });
        }

        window.initProjectMap = initProjectMap;
    </script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ urlencode($googleMapsKey) }}&v=weekly&libraries=places&callback=initProjectMap"></script>
@else
    <script>
        document.getElementById('project-map').innerHTML = '<div class="flex h-full items-center justify-center p-6 text-center text-sm text-slate-500">Add GOOGLE_MAPS_API_KEY in the deployment environment to enable map search.</div>';
    </script>
@endif
@endsection
