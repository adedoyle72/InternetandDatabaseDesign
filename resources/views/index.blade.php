@extends('layouts.app')

@section('title', 'All Projects')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">All Projects</h1>

        <a href="{{ route('projects.create') }}" class="btn btn-primary fw-semibold">
            + Create Project
        </a>
    </div>

    <div class="card shadow-sm p-4">

        @if($projects->isEmpty())
            <p class="text-muted">You have no projects yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Phase</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th style="width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $project->title }}
                                </td>

                                <td>
                                    <span class="badge bg-primary text-uppercase">
                                        {{ $project->phase }}
                                    </span>
                                </td>

                                <td>
                                    {{ $project->start_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $project->end_date ? $project->end_date->format('d M Y') : 'Not set' }}
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        {{-- VIEW --}}
                                        <a href="{{ route('projects.show', $project->pid) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>

                                        {{-- EDIT --}}
                                        <a href="{{ route('projects.edit', $project->pid) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        {{-- DELETE --}}
                                        <form action="{{ route('projects.destroy', $project->pid) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this project?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

</div>
@endsection

