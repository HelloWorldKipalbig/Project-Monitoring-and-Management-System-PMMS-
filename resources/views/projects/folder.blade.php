@extends('layouts.app')
@section('content')
<main class="mx-auto max-w-6xl">
    <a href="{{ route('projects.show', $project) }}" class="mb-5 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"><span aria-hidden="true">←</span> Back to project folders</a>
    <h1 class="mb-6 text-2xl font-black">{{ \App\Models\ProjectAttachment::CATEGORY_FOLDERS[$selectedFolder] }}</h1>

    @if($project->attachments->isEmpty())
        <p class="rounded-xl border border-dashed bg-white p-10 text-center text-slate-500">This folder is empty.</p>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @foreach($project->attachments as $file)
                <article class="flex flex-col rounded-xl border bg-white p-3">
                    <a href="{{ route('projects.attachments.view', [$project, $file]) }}" target="_blank" rel="noopener" class="block">
                        <div class="flex h-36 items-center justify-center overflow-hidden rounded-lg bg-slate-50">
                            @if(str_starts_with((string) $file->mime_type, 'image/'))
                                <img src="{{ route('projects.attachments.view', [$project, $file]) }}" alt="{{ $file->original_name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-5xl">{{ str_contains(strtolower((string) $file->mime_type), 'pdf') ? '📕' : '📄' }}</span>
                            @endif
                        </div>
                        <p class="mt-2 truncate text-sm font-semibold" title="{{ $file->original_name }}">{{ $file->original_name }}</p>
                        <p class="text-xs text-slate-400">Uploaded by {{ $file->user?->name ?? 'Unknown user' }}</p>
                    </a>
                    @if(auth()->user()->canManageMedia())
                        <form method="POST" action="{{ route('projects.attachments.delete', [$project, $file]) }}" class="mt-auto pt-3" onsubmit="return confirm('Delete this uploaded file?')">
                            @csrf @method('DELETE')
                            <button class="w-full rounded-lg bg-red-600 px-3 py-2 text-sm font-bold text-white">Delete</button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</main>
@endsection
