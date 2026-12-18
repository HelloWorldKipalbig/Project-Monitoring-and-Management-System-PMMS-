@extends('layouts.app')

@section('content')
<div class="max-w-4xl">
    <a href="{{ route('home') }}" class="mb-4 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"><span aria-hidden="true">←</span> Back to dashboard</a>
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
            <div id="project-location-autocomplete" class="relative mt-2">
                <input id="project-location-search" type="text" value="{{ old('location', $project->location) }}" class="w-full rounded-xl border px-3 py-3" placeholder="Search a Google Maps location" autocomplete="off">
                <div id="project-location-suggestions" class="absolute left-0 right-0 top-full z-50 mt-1 hidden overflow-hidden rounded-xl border bg-white shadow-xl"></div>
            </div>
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
        let autocompleteSessionToken;

        function initProjectMap() {
            const locationInput = document.getElementById('project-location');
            const locationSearch = document.getElementById('project-location-search');
            const locationAutocomplete = document.getElementById('project-location-autocomplete');
            const locationSuggestions = document.getElementById('project-location-suggestions');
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
                mapTypeId: 'satellite',
            });

            projectMarker = new google.maps.Marker({
                map: projectMap,
                position: defaultPosition,
                visible: Boolean(latitudeInput.value && longitudeInput.value),
            });
            projectGeocoder = new google.maps.Geocoder();

            google.maps.importLibrary('places').then(({ AutocompleteSessionToken, AutocompleteSuggestion }) => {
                autocompleteSessionToken = new AutocompleteSessionToken();
                let requestNumber = 0;
                let debounceTimer;

                const closeSuggestions = () => {
                    locationSuggestions.replaceChildren();
                    locationSuggestions.classList.add('hidden');
                };

                const chooseSuggestion = async (placePrediction) => {
                    const place = placePrediction.toPlace();
                    await place.fetchFields({ fields: ['displayName', 'formattedAddress', 'location'] });
                    if (!place.location) return;

                    const position = place.location;
                    const address = place.formattedAddress || place.displayName || placePrediction.text.toString();
                    locationSearch.value = address;
                    locationInput.value = address;
                    latitudeInput.value = position.lat();
                    longitudeInput.value = position.lng();
                    projectMap.setCenter(position);
                    projectMap.setZoom(16);
                    projectMarker.setPosition(position);
                    projectMarker.setVisible(true);
                    autocompleteSessionToken = new AutocompleteSessionToken();
                    closeSuggestions();
                };

                const loadSuggestions = async () => {
                    const query = locationSearch.value.trim();
                    locationInput.value = query;
                    if (query.length < 2) {
                        closeSuggestions();
                        return;
                    }

                    const currentRequest = ++requestNumber;
                    try {
                        const response = await AutocompleteSuggestion.fetchAutocompleteSuggestions({
                            input: query,
                            sessionToken: autocompleteSessionToken,
                            includedRegionCodes: ['ph'],
                            origin: defaultPosition,
                            language: 'en-US',
                            region: 'ph',
                        });
                        if (currentRequest !== requestNumber) return;
                        locationSuggestions.replaceChildren();
                        response.suggestions.forEach(({ placePrediction }) => {
                            if (!placePrediction) return;
                            const option = document.createElement('button');
                            option.type = 'button';
                            option.className = 'block w-full border-b px-4 py-3 text-left text-sm hover:bg-blue-50';
                            option.textContent = placePrediction.text.toString();
                            option.addEventListener('click', () => chooseSuggestion(placePrediction));
                            locationSuggestions.appendChild(option);
                        });
                        locationSuggestions.classList.toggle('hidden', !locationSuggestions.children.length);
                    } catch (error) {
                        closeSuggestions();
                        console.error('Google Maps location suggestions failed', error);
                    }
                };

                locationSearch.addEventListener('input', () => {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(loadSuggestions, 250);
                });
                locationSearch.addEventListener('focus', loadSuggestions);
                document.addEventListener('click', (event) => {
                    if (!locationAutocomplete.contains(event.target)) closeSuggestions();
                });
            }).catch((error) => console.error('Google Maps Places library failed', error));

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
                    locationSearch.value = address;
                    locationInput.value = address;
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
