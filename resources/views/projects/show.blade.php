@extends('layouts.app')
@section('content')
@php
    $attachments = $project->attachments;
    $fileMeta = $fileMeta ?? [];
@endphp
<div class="flex flex-wrap justify-between gap-4"><div><a href="{{ route('home') }}" class="text-sm text-blue-600">← Dashboard</a><p class="mt-4 text-sm uppercase tracking-widest text-slate-400">{{ $project->category }} · {{ $project->location }}</p><h1 class="text-3xl font-black mt-1">{{ $project->name }}</h1><p class="text-slate-500 mt-2">{{ $project->description }}</p></div>@if(auth()->user()->isAdmin())<div class="flex gap-2"><a href="{{ route('projects.edit',$project) }}" class="h-fit rounded-xl border px-4 py-2 font-semibold">Edit</a><form method="POST" action="{{ route('projects.destroy',$project) }}" onsubmit="return confirm('Delete this project?')">@csrf @method('DELETE')<button class="rounded-xl bg-red-600 px-4 py-2 font-semibold text-white">Delete</button></form></div>@endif</div>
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
    ].map(([key, label]) => `<button type="button" data-file-folder="${key}" class="rounded-xl border bg-slate-50 p-4 text-left hover:border-blue-400 hover:bg-blue-50"><span class="block text-3xl">📁</span><span class="mt-2 block text-sm font-bold text-slate-800">${label}</span><span class="mt-1 block text-xs text-slate-500">${fileMeta.filter((file) => file.type === key).length} file(s)</span></button>`).join('');
    filesGrid.parentElement.insertBefore(folderBar, filesGrid);

    const toolbar = document.createElement('div');
    toolbar.className = 'mt-5 grid gap-3 rounded-xl bg-slate-50 p-3 sm:grid-cols-2';
    toolbar.innerHTML = '<select id="project-file-filter" class="rounded-xl border px-3 py-2"><option value="all">All project files</option><option value="project_file">Project File</option><option value="project_plan">Project Plan</option><option value="project_document">Project Document</option><option value="project_accomplishment">Project Accomplishment</option></select><select id="project-file-sort" class="rounded-xl border px-3 py-2"><option value="date-desc">Sort by date (newest)</option><option value="date-asc">Sort by date (oldest)</option><option value="size-desc">Sort by file size (largest)</option><option value="size-asc">Sort by file size (smallest)</option></select>';
    filesGrid.parentElement.insertBefore(toolbar, filesGrid);

    const applyFileView = () => {
        const filter = toolbar.querySelector('#project-file-filter').value;
        const sort = toolbar.querySelector('#project-file-sort').value;
        const visibleCards = cards.filter((card) => filter === 'all' || card.dataset.fileType === filter);
        cards.forEach((card) => { card.hidden = !visibleCards.includes(card); });
        visibleCards.sort((a, b) => {
            const [field, direction] = sort.split('-');
            const result = Number(a.dataset[`file${field[0].toUpperCase()}${field.slice(1)}`]) - Number(b.dataset[`file${field[0].toUpperCase()}${field.slice(1)}`]);
            return direction === 'asc' ? result : -result;
        }).forEach((card) => filesGrid.appendChild(card));
    };
    toolbar.querySelectorAll('select').forEach((select) => select.addEventListener('change', applyFileView));
    folderBar.querySelectorAll('[data-file-folder]').forEach((folder) => folder.addEventListener('click', () => {
        toolbar.querySelector('#project-file-filter').value = folder.dataset.fileFolder;
        applyFileView();
    }));
});
</script>
@endsection
