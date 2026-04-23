@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            {{-- PROJECT TITLE --}}
            <h2 class="fw-bold mb-3"
                data-bs-toggle="tooltip"
                title="Project title">
                {{ $project->title }}
            </h2>

            {{-- PROJECT PHASE --}}
            <p class="mb-2">
                <span class="fw-semibold">Phase:</span>
                <span class="badge bg-primary"
                      data-bs-toggle="tooltip"
                      title="Current project phase">
                    {{ $project->phase }}
                </span>
            </p>

            {{-- PROJECT OWNER --}}
            <p class="mb-3">
                <span class="fw-semibold">Project Owner:</span>
                <span data-bs-toggle="tooltip"
                      title="Username of the project owner">
                    {{ $project->user->username }}
                </span>
            </p>

            {{-- START DATE --}}
            <p class="mb-2">
                <span class="fw-semibold">Start Date:</span>
                <span data-bs-toggle="tooltip"
                      title="Project start date">
                    {{ $project->start_date ? $project->start_date->format('d M Y') : 'N/A' }}
                </span>
            </p>

            {{-- END DATE --}}
            <p class="mb-3">
                <span class="fw-semibold">End Date:</span>
                <span data-bs-toggle="tooltip"
                      title="Project end date (if provided)">
                    {{ $project->end_date ? $project->end_date->format('d M Y') : 'N/A' }}
                </span>
            </p>

            {{-- SHORT DESCRIPTION --}}
            <h5 class="fw-semibold mt-4"
                data-bs-toggle="tooltip"
                title="Brief summary of the project">
                Short Description
            </h5>
            <p data-bs-toggle="tooltip"
               title="Short project description">
                {{ $project->short_description }}
            </p>

            {{-- FULL DESCRIPTION --}}
            @if($project->full_description)
                <h5 class="fw-semibold mt-4"
                    data-bs-toggle="tooltip"
                    title="Detailed project description">
                    Full Description
                </h5>
                <p data-bs-toggle="tooltip"
                   title="Full project description">
                    {{ $project->full_description }}
                </p>
            @endif

            {{-- ACTION BUTTONS --}}
            <div class="mt-4 d-flex gap-2">

                {{-- CONTACT OWNER --}}
                <a href="{{ route('projects.public.contact', $project->pid) }}"
                   class="btn btn-primary"
                   data-bs-toggle="tooltip"
                   title="Send a message to the project owner">
                    Contact Project Owner
                </a>

                {{-- BACK --}}
                <a href="{{ route('projects.public.index') }}"
                   class="btn btn-secondary"
                   data-bs-toggle="tooltip"
                   title="Return to the public project list">
                    Back to Projects
                </a>

            </div>

        </div>
    </div>

</div>
@endsection
