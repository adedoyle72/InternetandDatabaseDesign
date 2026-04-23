@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="container py-4">

    <h1 class="mb-4 fw-bold">User Dashboard</h1>

    {{-- KPI CARDS --}}
    <div class="row mb-4">

        {{-- TOTAL PROJECTS --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3 text-center">
                <h5 class="fw-semibold">Total Projects</h5>
                <div class="display-6 fw-bold text-primary">
                    {{ $totalProjects }}
                </div>
            </div>
        </div>

        {{-- ACTIVE PROJECTS --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3 text-center">
                <h5 class="fw-semibold">Active Projects</h5>
                <div class="display-6 fw-bold text-warning">
                    {{ $activeProjects }}
                </div>
            </div>
        </div>

        {{-- COMPLETED PROJECTS --}}
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3 text-center">
                <h5 class="fw-semibold">Completed Projects</h5>
                <div class="display-6 fw-bold text-success">
                    {{ $completedProjects }}
                </div>
            </div>
        </div>

    </div>

    {{-- RECENT PROJECTS --}}
    <div class="card shadow-sm p-4">
        <h4 class="fw-bold mb-3">Recent Projects</h4>

        @if($recent->isEmpty())
            <p class="text-muted">You have no recent projects.</p>
        @else
            <ul class="list-group">
                @foreach($recent as $project)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $project->title }}</strong><br>
                            <small class="text-muted">
                                Started: {{ $project->start_date->format('d M Y') }}
                            </small>
                        </div>

                        <a href="{{ route('projects.show', $project->pid) }}"
                           class="btn btn-sm btn-outline-primary">
                            View
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

</div>
@endsection
