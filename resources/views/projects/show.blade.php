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

            {{-- PROJECT PHASE (Larger Font) --}}
            <p class="mb-3">
                <span class="fw-semibold" style="font-size: 1.15rem;"
                      data-bs-toggle="tooltip"
                      title="Label for the current project phase">
                    Phase:
                </span>

                <span class="badge bg-primary" style="font-size: 1rem;"
                      data-bs-toggle="tooltip"
                      title="Current project phase">
                    {{ $project->phase }}
                </span>
            </p>

            {{-- PROJECT OWNER --}}
            <p class="mb-3">
                <span class="fw-semibold"
                      data-bs-toggle="tooltip"
                      title="The user who owns this project">
                    Project Owner:
                </span>

                <span data-bs-toggle="tooltip"
                      title="Owner's username">
                    {{ $project->user->username }}
                </span>
            </p>

            {{-- START DATE --}}
            <p class="mb-2">
                <span class="fw-semibold"
                      data-bs-toggle="tooltip"
                      title="The date this project started">
                    Start Date:
                </span>

                <span data-bs-toggle="tooltip"
                      title="Project start date">
                    {{ $project->start_date ? $project->start_date->format('d M Y') : 'N/A' }}
                </span>
            </p>

            {{-- END DATE --}}
            <p class="mb-4">
                <span class="fw-semibold"
                      data-bs-toggle="tooltip"
                      title="The date this project ended or is expected to end">
                    End Date:
                </span>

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

                {{-- EDIT --}}
                <a href="{{ route('projects.edit', $project->pid) }}"
                   class="btn btn-warning"
                   data-bs-toggle="tooltip"
                   title="Edit this project">
                    Edit Project
                </a>

                {{-- DELETE (Triggers Modal) --}}
                <button type="button"
                        class="btn btn-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteModal"
                        data-bs-toggle="tooltip"
                        title="Delete this project permanently">
                    Delete
                </button>

                {{-- BACK --}}
                <a href="{{ route('projects.index') }}"
                   class="btn btn-primary ms-auto"
                   data-bs-toggle="tooltip"
                   title="Return to your full project list">
                    Back to All Projects
                </a>
            </div>

        </div>
    </div>

</div>

{{-- DELETE CONFIRMATION MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold"
                    data-bs-toggle="tooltip"
                    title="Confirm permanent deletion of this project">
                    Confirm Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        data-bs-toggle="tooltip"
                        title="Close this dialog"></button>
            </div>

            <div class="modal-body">
                <p class="mb-0"
                   data-bs-toggle="tooltip"
                   title="This action cannot be undone">
                    Are you sure you want to delete this project
                    <strong>permanently</strong>?  
                    This action cannot be undone.
                </p>
            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                        data-bs-toggle="tooltip"
                        title="Cancel deletion and return to the project page">
                    Cancel
                </button>

                <form id="deleteForm"
                      action="{{ route('projects.destroy', $project->pid) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger"
                            data-bs-toggle="tooltip"
                            title="Permanently delete this project">
                        Delete Project
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>

@endsection
