@extends('layouts.app')

@section('title', 'All Projects')

@section('content')
<div class="container-fluid py-4">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mx-2 mx-md-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 px-2 px-md-4">
        <h1 class="fw-bold"
            data-bs-toggle="tooltip"
            title="View and manage all your private projects">
            All Projects
        </h1>

        <a href="{{ route('projects.create') }}"
           class="btn btn-primary fw-semibold"
           data-bs-toggle="tooltip"
           title="Create a new project and add it to your workspace">
            + Create Project
        </a>
    </div>

    {{-- SEARCH + FILTER BAR --}}
    <form method="GET" action="{{ route('projects.index') }}" class="px-2 px-md-4 mb-4">
        <div class="row g-3">

            {{-- TITLE SEARCH --}}
            <div class="col-md-4">
                <input type="text"
                       name="title"
                       value="{{ request('title') }}"
                       class="form-control"
                       placeholder="Search by title"
                       data-bs-toggle="tooltip"
                       title="Search projects by title">
            </div>

            {{-- START DATE SEARCH --}}
            <div class="col-md-3">
                <input type="date"
                       name="start_date"
                       value="{{ request('start_date') }}"
                       class="form-control"
                       data-bs-toggle="tooltip"
                       title="Search projects by start date">
            </div>

            {{-- DESCRIPTION SEARCH --}}
            <div class="col-md-3">
                <input type="text"
                     name="description"
                     value="{{ request('description') }}"
                     class="form-control"
                     placeholder="Search by description"
                     data-bs-toggle="tooltip"
                     title="Search projects by description text">
            </div>
                             
            {{-- PHASE FILTER --}}
            <div class="col-md-2">
                <select name="phase" class="form-select"
                        data-bs-toggle="tooltip"
                        title="Filter projects by phase">
                    <option value="">All Phases</option>
                    @foreach(['Planning','Design','Development','Testing','Deployment','Maintenance'] as $phase)
                        <option value="{{ $phase }}"
                            {{ request('phase') === $phase ? 'selected' : '' }}>
                            {{ $phase }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="mt-3">
            <button class="btn btn-primary"
                    data-bs-toggle="tooltip"
                    title="Apply search filters">
                Search
            </button>

            <a href="{{ route('projects.index') }}"
               class="btn btn-secondary"
               data-bs-toggle="tooltip"
               title="Clear all filters and show all projects">
                Reset
            </a>
        </div>
    </form>

    {{-- EMPTY STATE --}}
    @if($projects->isEmpty())
        <div class="alert alert-info mx-2 mx-md-4">
            No projects match your search.
        </div>
    @else

    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th data-bs-toggle="tooltip" title="Project title">Title</th>
                    <th data-bs-toggle="tooltip" title="Project start date">Start Date</th>
                    <th data-bs-toggle="tooltip" title="Current project phase">Phase</th>
                    <th data-bs-toggle="tooltip" title="Short project description">Description</th>
                    <th style="width: 120px;" data-bs-toggle="tooltip" title="Available actions">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($projects as $project)
                    <tr>

                        {{-- TITLE --}}
                        <td data-bs-toggle="tooltip"
                            title="Click to view full project details">
                            {{ $project->title }}
                        </td>

                        {{-- START DATE --}}
                        <td data-bs-toggle="tooltip"
                            title="Project start date">
                            {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                        </td>

                        {{-- PHASE --}}
                        <td class="text-capitalize"
                            data-bs-toggle="tooltip"
                            title="Current project phase">
                            {{ $project->phase }}
                        </td>

                        {{-- DESCRIPTION --}}
                        <td data-bs-toggle="tooltip"
                            title="Short project description">
                            {{ Str::limit($project->short_description, 120) }}
                        </td>

                        {{-- ACTION --}}
                        <td>
                            <a href="{{ route('projects.show', $project->pid) }}"
                               class="btn btn-outline-primary btn-sm"
                               data-bs-toggle="tooltip"
                               title="View full details for this project">
                                View
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted text-center">
                            No projects found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $projects->withQueryString()->links() }}
    </div>

@endif

</div>
@endsection
