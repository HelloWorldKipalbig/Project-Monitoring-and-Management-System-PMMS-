@extends('layouts.app')
@section('content')
@php
    $attachments = $project->attachments;
    $fileMeta = $fileMeta ?? [];
    $selectedFolder = $selectedFolder ?? null;
    $folderCounts = $folderCounts ?? [];
@endphp
<section class="card mt-5 max-h-80 overflow-y-auto rounded-2xl bg-white p-6" aria-labelledby="project-details-heading">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"><span aria-hidden="true">←</span> Back to dashboard</a>
        <div class="flex flex-wrap items-center gap-3">
            <h2 id="project-details-heading" class="text-xl font-black">Project details</h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"><span aria-hidden="true">✎</span> Edit project</a>
            @endif
        </div>
    </div>
    <dl class="mt-5 grid grid-cols-1 gap-x-8 gap-y-4 text-sm sm:grid-cols-2">
        <div><dt class="text-slate-500">Project name</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->name }}</dd></div>
        <div><dt class="text-slate-500">Client / organization</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->client ?: 'Not provided' }}</dd></div>
        <div><dt class="text-slate-500">General contractor</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->general_contractor ?: 'Not provided' }}</dd></div>
        <div><dt class="text-slate-500">Category</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->category }}</dd></div>
        <div><dt class="text-slate-500">Location</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->location }}</dd></div>
        @if($project->latitude !== null && $project->longitude !== null)
            <div><dt class="text-slate-500">Map coordinates</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->latitude }}, {{ $project->longitude }}</dd></div>
        @endif
        <div><dt class="text-slate-500">Project manager</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->manager ?: 'Not assigned' }}</dd></div>
        <div><dt class="text-slate-500">Budget</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->budget !== null ? number_format((float) $project->budget, 2) : 'Not provided' }}</dd></div>
        <div><dt class="text-slate-500">Start date</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->start_date?->format('M d, Y') ?? 'Not set' }}</dd></div>
        <div><dt class="text-slate-500">Target completion date</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->target_completion_date?->format('M d, Y') ?? 'Not set' }}</dd></div>
        <div><dt class="text-slate-500">Status</dt><dd class="mt-1 font-semibold text-slate-900">{{ ucfirst($project->status) }}</dd></div>
        <div><dt class="text-slate-500">Progress mode</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->progress_mode === 'manual' ? 'Manual actual + daily increment' : 'Automatic expected progress' }}</dd></div>
        <div><dt class="text-slate-500">Daily increment</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->daily_increment !== null ? number_format((float) $project->daily_increment, 2).'%' : 'Not set' }}</dd></div>
        <div><dt class="text-slate-500">Assigned engineers</dt><dd class="mt-1 font-semibold text-slate-900">{{ $project->engineers->pluck('name')->join(', ') ?: 'Unassigned' }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-slate-500">Description</dt><dd class="mt-1 whitespace-pre-wrap font-semibold text-slate-900">{{ $project->description ?: 'No description provided' }}</dd></div>
    </dl>
</section>
<div class="flex flex-wrap justify-between gap-4"><div><p class="mt-4 text-sm uppercase tracking-widest text-slate-400">{{ $project->category }} · {{ $project->location }}</p><h1 class="text-3xl font-black mt-1">{{ $project->name }}</h1><p class="text-slate-500 mt-2">{{ $project->description }}</p></div>@if(auth()->user()->isAdmin())<div class="flex gap-2"><form method="POST" action="{{ route('projects.destroy',$project) }}" onsubmit="return confirm('Delete this project?')">@csrf @method('DELETE')<button class="rounded-xl bg-red-600 px-4 py-2 font-semibold text-white">Delete</button></form></div>@endif</div>
@if(auth()->user()->isAdmin() && $project->status==='pending')<div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-purple-200 bg-purple-50 p-5"><div><p class="font-black text-purple-900">Awaiting admin approval</p><p class="text-sm text-purple-700">This project was submitted by an engineer.</p></div><div class="flex gap-2"><form method="POST" action="{{ route('projects.approve',$project) }}">@csrf<button class="rounded-xl bg-emerald-600 px-4 py-2 font-bold text-white">Approve project</button></form><form method="POST" action="{{ route('projects.decline',$project) }}">@csrf<button class="rounded-xl bg-orange-600 px-4 py-2 font-bold text-white">Decline project</button></form></div></div>@endif
<div class="grid lg:grid-cols-3 gap-5 mt-8"><div class="lg:col-span-2 card bg-white rounded-2xl p-6"><div class="flex justify-between"><h2 class="font-black text-xl">Progress control</h2><span class="rounded-full bg-blue-50 px-3 py-1 text-sm font-bold text-blue-700">{{ ucfirst(str_replace('-',' ',$project->classification())) }}</span></div><div class="grid grid-cols-2 gap-5 mt-6"><div><p class="text-sm text-slate-500">Actual progress</p><p class="text-4xl font-black">{{ number_format($project->actual_progress,0) }}%</p></div><div><p class="text-sm text-slate-500">Expected progress</p><p class="text-4xl font-black text-slate-400">{{ number_format($project->expected_progress,0) }}%</p></div></div><div class="mt-5 h-3 rounded-full bg-slate-100"><div class="h-3 rounded-full bg-blue-600" style="width:{{ $project->actual_progress }}%"></div></div>@if($project->status==='active' && auth()->user()->canUpdateProgress())<form method="POST" action="{{ route('projects.progress',$project) }}" class="mt-8 grid md:grid-cols-3 gap-3">@csrf<input name="actual_progress" type="number" min="0" max="100" step="0.01" value="{{ $project->actual_progress }}" class="rounded-xl border px-3 py-2" required><input name="remarks" placeholder="Progress remarks" class="rounded-xl border px-3 py-2"><button class="rounded-xl bg-slate-900 px-4 py-2 font-bold text-white">Update actual</button></form>@endif</div><div class="card bg-white rounded-2xl p-6"><h2 class="font-black text-xl">Schedule</h2><dl class="mt-5 space-y-4 text-sm"><div class="flex justify-between"><dt class="text-slate-500">Start</dt><dd>{{ $project->start_date->format('M d, Y') }}</dd></div><div class="flex justify-between"><dt class="text-slate-500">Target</dt><dd>{{ $project->target_completion_date->format('M d, Y') }}</dd></div><div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd>{{ ucfirst($project->status) }}</dd></div><div class="flex justify-between"><dt class="text-slate-500">Engineer</dt><dd>{{ $project->engineers->pluck('name')->join(', ') ?: 'Unassigned' }}</dd></div></dl></div></div>
<div class="card bg-white rounded-2xl p-6 mt-5"><div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="font-black text-xl">Project files</h2><p class="text-sm text-slate-500">Approved files are visible to every credential.</p></div>@if(auth()->user()->canUploadMedia())<form method="POST" action="{{ route('projects.attachments',$project) }}" enctype="multipart/form-data" class="flex flex-wrap gap-2">@csrf<select name="type" class="rounded-xl border px-3 py-2"><option value="project_file">Project File</option><option value="project_plan">Project Plan</option><option value="project_document">Project Document</option><option value="project_accomplishment">Project Accomplishment</option></select><input type="file" name="file" required class="max-w-xs rounded-xl border p-2"><button class="rounded-xl bg-blue-600 px-4 py-2 font-bold text-white">Upload</button></form>@endif</div><div class="mt-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">@forelse($attachments as $file)<div class="rounded-xl border bg-slate-50 p-3"><a href="{{ route('projects.attachments.view',[$project,$file]) }}" target="_blank" class="block"><div class="flex h-28 items-center justify-center overflow-hidden rounded-lg bg-white">@if($file->type==='photo' || str_starts_with((string) $file->mime_type,'image/'))<img src="{{ route('projects.attachments.view',[$project,$file]) }}" alt="{{ $file->original_name }}" class="h-full w-full object-cover">@else<span class="text-5xl">{{ str_contains(strtolower($file->mime_type),'pdf')?'📕':'📄' }}</span>@endif</div><p class="mt-2 truncate text-sm font-semibold" title="{{ $file->original_name }}">{{ $file->original_name }}</p><p class="text-xs font-semibold text-slate-500">{{ $file->categoryFolder() }}</p><p class="text-xs text-slate-400">Uploaded by {{ $file->user?->name ?? 'Unknown user' }}</p></a>@if(auth()->user()->isAdmin() && !$file->approved)<form method="POST" action="{{ route('projects.attachments.approve',[$project,$file]) }}" class="mt-2">@csrf<button class="rounded-lg bg-emerald-600 px-2 py-1 text-xs font-bold text-white">Approve file</button></form>@endif</div>@empty<p class="col-span-full rounded-xl bg-slate-50 p-8 text-center text-slate-500">No files uploaded yet.</p>@endforelse</div></div>
@if(auth()->user()->canManageMedia() && $attachments->isNotEmpty())
    <div class="mt-3 flex flex-wrap gap-2">
        @foreach($attachments as $file)
            <form method="POST" action="{{ route('projects.attachments.delete', [$project, $file]) }}" onsubmit="return confirm('Delete this uploaded file?')">
                @csrf @method('DELETE')
                <button class="rounded-lg bg-red-600 px-2 py-1 text-xs font-bold text-white">Delete {{ $file->original_name }}</button>
            </form>
        @endforeach
    </div>
@endif
@php
    $fileMeta = [];
    foreach ($attachments as $file) {
        $fileMeta[] = [
            'type' => $file->categoryKey(),
            'date' => optional($file->created_at)->timestamp ?? 0,
            'size' => (int) $file->size,
        ];
    }
@endphp
<script>
window.addEventListener('DOMContentLoaded', () => {
    const projectFileType = document.querySelector('select[name="type"]');
    if (projectFileType) {
        projectFileType.replaceChildren(
            new Option('Project File', 'project_file'),
            new Option('Project Plan', 'project_plan'),
            new Option('Project Document', 'project_document'),
            new Option('Project Accomplishment', 'project_accomplishment')
        );
    }
});
</script>
<script>
window.addEventListener('DOMContentLoaded', () => {
    const uploadForm = document.querySelector('input[type="file"]')?.closest('form');
    const filesHeader = uploadForm?.parentElement;
    const filesGrid = filesHeader?.nextElementSibling;
    if (!filesHeader || !filesGrid) return;

    const fileMeta = @json($fileMeta);
    const folderCounts = @json($folderCounts);
    const cards = [...filesGrid.children].filter((element) => element.matches('div'));
    const deleteForms = [...document.querySelectorAll('form input[name="_method"][value="DELETE"]')].map((input) => input.closest('form'));

    cards.forEach((card, index) => {
        const meta = fileMeta[index] || { type: 'file', date: 0, size: 0 };
        card.dataset.fileType = meta.type;
        card.dataset.fileDate = meta.date;
        card.dataset.fileSize = meta.size;
        card.classList.add('flex', 'flex-col');
        const deleteForm = deleteForms[index];
        if (deleteForm) {
            deleteForm.classList.add('mt-auto', 'pt-3');
            deleteForm.querySelector('button')?.classList.add('w-full', 'text-left');
            card.appendChild(deleteForm);
        }
    });
    deleteForms.filter((form) => !form.closest('[data-file-type]')).forEach((form) => form.remove());

    const folderBar = document.createElement('div');
    folderBar.className = 'mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4';
    folderBar.innerHTML = [
        ['project_file', 'Project File'],
        ['project_plan', 'Project Plan'],
        ['project_document', 'Project Document'],
        ['project_accomplishment', 'Project Accomplishment'],
    ].map(([key, label]) => `<button type="button" data-file-folder="${key}" class="rounded-xl border bg-slate-50 p-4 text-left hover:border-blue-400 hover:bg-blue-50"><span class="block text-3xl">📁</span><span class="mt-2 block text-sm font-bold text-slate-800">${label}</span><span class="mt-1 block text-xs text-slate-500">${folderCounts[key] || 0} file(s)</span></button>`).join('');
    filesGrid.parentElement.insertBefore(folderBar, filesGrid);

    let selectedFolder = 'project_file';
    const applyFileView = () => {
        const visibleCards = cards.filter((card) => card.dataset.fileType === selectedFolder);
        cards.forEach((card) => { card.hidden = !visibleCards.includes(card); });
        folderBar.querySelectorAll('[data-file-folder]').forEach((folder) => {
            folder.classList.toggle('border-blue-500', folder.dataset.fileFolder === selectedFolder);
            folder.classList.toggle('bg-blue-50', folder.dataset.fileFolder === selectedFolder);
        });
    };
    folderBar.querySelectorAll('[data-file-folder]').forEach((folder) => folder.addEventListener('click', () => {
        selectedFolder = folder.dataset.fileFolder;
        applyFileView();
    }));
    applyFileView();
});
</script>
<script>
window.addEventListener('DOMContentLoaded', () => {
    const folderButton = document.querySelector('[data-file-folder]');
    const folderBar = folderButton?.parentElement;
    const filesGrid = folderBar?.nextElementSibling;
    const cards = [...document.querySelectorAll('[data-file-type]')];
    if (!folderBar) return;

    const currentUrl = new URL(window.location.href);
    const selectedFolder = currentUrl.searchParams.get('folder');
    folderBar.querySelectorAll('[data-file-folder]').forEach((button) => {
        const folder = button.dataset.fileFolder;
        const link = document.createElement('a');
        link.href = `${window.location.pathname}?folder=${encodeURIComponent(folder)}`;
        link.target = '_blank';
        link.rel = 'noopener';
        link.className = button.className;
        link.innerHTML = button.innerHTML;
        button.replaceWith(link);
    });

    filesGrid?.remove();
});
</script>
@endsection
