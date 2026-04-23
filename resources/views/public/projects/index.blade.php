@extends('layouts.app')

@section('title', 'All Public Projects')

@section('content')
<div class="container py-4">

    {{-- PAGE HEADER --}}
    <h2 class="mb-3" data-bs-toggle="tooltip" title="Welcome">
        Welcome to the Project Management Repository for Digital & AI Transformation
    </h2>

    <p class="text-muted mb-4" data-bs-toggle="tooltip" title="Mission Statement">
        This website aims to become a central repository for all projects using digital and AI transformation to deliver secure, efficient, and user‑centric services.
    </p>

    {{-- CHARTS SECTION --}}
    <div class="row mt-4">

        {{-- Phase Distribution --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header text-center fw-bold">
                    Project Phase Distribution
                </div>
                <div class="card-body">
                    <canvas id="phaseChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Active vs Completed --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header text-center fw-bold">
                    Active vs Completed Projects
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

    </div>


    <h2 class="mb-3" data-bs-toggle="tooltip" title="Browse all publicly available projects">
        All Public Projects
    </h2>

    <p class="text-muted mb-4" data-bs-toggle="tooltip" title="Use the filters below to refine your search results">
        Browse all public projects. Use the filters below to refine your search.
    </p>

    {{-- SEARCH + FILTER FORM --}}
    <h4 class="mb-3" data-bs-toggle="tooltip" title="Search and filter public projects">
        Search Projects
    </h4>

    <form method="GET" action="#results" class="row g-3 mb-4">
>

        {{-- Title --}}
        <div class="col-md-4">
            <input type="text"
                   name="title"
                   class="form-control"
                   placeholder="Search by title"
                   value="{{ request('title') }}"
                   data-bs-toggle="tooltip"
                   title="Search projects by title">
        </div>

        {{-- Start Date --}}
        <div class="col-md-3">
            <input type="date"
                   name="start_date"
                   class="form-control"
                   value="{{ request('start_date') }}"
                   data-bs-toggle="tooltip"
                   title="Search projects by start date">
        </div>

        {{-- Description --}}
        <div class="col-md-3">
            <input type="text"
                   name="description"
                   class="form-control"
                   placeholder="Search by description"
                   value="{{ request('description') }}"
                   data-bs-toggle="tooltip"
                   title="Search projects by description text">
        </div>

        {{-- Phase --}}
        <div class="col-md-3">
            <select name="phase"
                    class="form-select"
                    data-bs-toggle="tooltip"
                    title="Filter projects by phase">
                <option value="">Filter by phase</option>
                <option value="design" {{ request('phase')=='design' ? 'selected' : '' }}>Design</option>
                <option value="development" {{ request('phase')=='development' ? 'selected' : '' }}>Development</option>
                <option value="testing" {{ request('phase')=='testing' ? 'selected' : '' }}>Testing</option>
                <option value="deployment" {{ request('phase')=='deployment' ? 'selected' : '' }}>Deployment</option>
                <option value="complete" {{ request('phase')=='complete' ? 'selected' : '' }}>Complete</option>
            </select>
        </div>

        {{-- Search Button --}}
        <div class="d-flex gap-2 mt-2">
            <button type="submit"
                    class="btn btn-primary"
                    data-bs-toggle="tooltip"
                    title="Apply search filters">
                Search
            </button>

            <a href="{{ route('projects.public.index') }}#results"
               class="btn btn-secondary"
               data-bs-toggle="tooltip"
               title="Clear all filters and show all public projects">
                Reset
            </a>
        </div>

    </form>

    {{-- TABLE --}}
    <a id="results"></a>
    <div class="table-responsive mt-4">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th data-bs-toggle="tooltip" title="Project title">Title</th>
                    <th data-bs-toggle="tooltip" title="Project start date">Start Date</th>
                    <th data-bs-toggle="tooltip" title="Current project phase">Phase</th>
                    <th data-bs-toggle="tooltip" title="Short project description">Description</th>
                    <th style="width: 120px;" data-bs-toggle="tooltip" title="View project details">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($projects as $project)
                    <tr>

                        {{-- TITLE --}}
                        <td data-bs-toggle="tooltip" title="Click to view full project details">
                            {{ $project->title }}
                        </td>

                        {{-- START DATE --}}
                        <td data-bs-toggle="tooltip" title="Project start date">
                            {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                        </td>

                        {{-- PHASE --}}
                        <td class="text-capitalize" data-bs-toggle="tooltip" title="Current project phase">
                            {{ $project->phase }}
                        </td>

                        {{-- DESCRIPTION --}}
                        <td data-bs-toggle="tooltip" title="Short project description">
                            {{ Str::limit($project->short_description, 120) }}
                        </td>

                        {{-- VIEW BUTTON --}}
                        <td>
                            <a href="{{ route('projects.public.show', $project->pid) }}"
                               class="btn btn-outline-primary btn-sm"
                               data-bs-toggle="tooltip"
                               title="View full details for this public project">
                                View
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted text-center"
                            data-bs-toggle="tooltip"
                            title="No projects match your search criteria">
                            No projects found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $projects->withQueryString()->fragment('results')->links() }}
    </div>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Phase Distribution Chart
    const phaseCtx = document.getElementById('phaseChart').getContext('2d');
    new Chart(phaseCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($phaseCounts->keys()) !!},
            datasets: [{
                data: {!! json_encode($phaseCounts->values()) !!},
                backgroundColor: [
                    '#4e79a7', '#f28e2b', '#e15759',
                    '#76b7b2', '#59a14f'
                ],
            }]
        }
    });

    // Active vs Completed Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: ['Active', 'Completed'],
            datasets: [{
                data: [{{ $activeCount }}, {{ $completedCount }}],
                backgroundColor: ['#f28e2b', '#59a14f'],
            }]
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
    Chart.register(ChartDataLabels);

    // Helper: Convert raw values to percentages
    function percentageFormatter(value, ctx) {
        let dataArr = ctx.chart.data.datasets[0].data;
        let total = dataArr.reduce((a, b) => a + b, 0);
        let percentage = ((value / total) * 100).toFixed(1);
        return percentage + '%';
    }

    // Phase Distribution Chart
    new Chart(document.getElementById('phaseChart'), {
        type: 'pie',
        data: {
            labels: {!! json_encode($phaseCounts->keys()) !!},
            datasets: [{
                data: {!! json_encode($phaseCounts->values()) !!},
                backgroundColor: [
                    '#4e79a7', '#f28e2b', '#e15759',
                    '#76b7b2', '#59a14f'
                ],
            }]
        },
        options: {
            plugins: {
                datalabels: {
                    color: '#fff',
                    formatter: percentageFormatter,
                    font: { weight: 'bold' }
                },
                legend: { position: 'bottom' }
            }
        }
    });

    // Active vs Completed Chart
    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: ['Active', 'Completed'],
            datasets: [{
                data: [{{ $activeCount }}, {{ $completedCount }}],
                backgroundColor: ['#f28e2b', '#59a14f'],
            }]
        },
        options: {
            plugins: {
                datalabels: {
                    color: '#fff',
                    formatter: percentageFormatter,
                    font: { weight: 'bold' }
                },
                legend: { position: 'bottom' }
            }
        }
    });
</script>

@endsection
