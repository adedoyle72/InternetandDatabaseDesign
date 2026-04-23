@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="container py-4">

    <h1 class="mb-4 fw-bold"
        data-bs-toggle="tooltip"
        title="Modify the details of this project">
        Edit Project
    </h1>

    <div class="card shadow-sm p-4">

        <form method="POST" action="{{ route('projects.update', $project->pid) }}">
            @csrf
            @method('PUT')

            {{-- TITLE --}}
            <div class="mb-3">
                <label class="form-label fw-semibold"
                       data-bs-toggle="tooltip"
                       title="Update the project title">
                    Title
                </label>

                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $project->title) }}"
                       required
                       maxlength="255"
                       data-bs-toggle="tooltip"
                       title="Project title (max 255 characters)">

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- START DATE --}}
            <div class="mb-3">
                <label class="form-label fw-semibold"
                       data-bs-toggle="tooltip"
                       title="Update the date this project begins">
                    Start Date
                </label>

                <input type="date"
                       name="start_date"
                       class="form-control @error('start_date') is-invalid @enderror"
                       value="{{ old('start_date', $project->start_date->format('Y-m-d')) }}"
                       required
                       data-bs-toggle="tooltip"
                       title="Project start date">

                @error('start_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- END DATE --}}
            <div class="mb-3">
                <label class="form-label fw-semibold"
                       data-bs-toggle="tooltip"
                       title="Update the expected completion date (optional)">
                    End Date
                </label>

                <input type="date"
                       name="end_date"
                       class="form-control @error('end_date') is-invalid @enderror"
                       value="{{ old('end_date', optional($project->end_date)->format('Y-m-d')) }}"
                       data-bs-toggle="tooltip"
                       title="Project end date (optional)">

                @error('end_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- SHORT DESCRIPTION --}}
            <div class="mb-3">
                <label class="form-label fw-semibold"
                       data-bs-toggle="tooltip"
                       title="Update the short summary of the project">
                    Short Description
                </label>

                <textarea name="short_description"
                          class="form-control @error('short_description') is-invalid @enderror"
                          rows="4"
                          required
                          data-bs-toggle="tooltip"
                          title="Short project summary (minimum 10 characters)">{{ old('short_description', $project->short_description) }}</textarea>

                @error('short_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- PHASE ENUM --}}
            <div class="mb-3">
                <label class="form-label fw-semibold"
                       data-bs-toggle="tooltip"
                       title="Update the current phase of the project">
                    Phase
                </label>

                <select name="phase"
                        class="form-select @error('phase') is-invalid @enderror"
                        required
                        data-bs-toggle="tooltip"
                        title="Choose the project phase">
                    <option value="">Select phase</option>

                    <option value="design" {{ old('phase', $project->phase) == 'design' ? 'selected' : '' }}>Design</option>
                    <option value="development" {{ old('phase', $project->phase) == 'development' ? 'selected' : '' }}>Development</option>
                    <option value="testing" {{ old('phase', $project->phase) == 'testing' ? 'selected' : '' }}>Testing</option>
                    <option value="deployment" {{ old('phase', $project->phase) == 'deployment' ? 'selected' : '' }}>Deployment</option>
                    <option value="complete" {{ old('phase', $project->phase) == 'complete' ? 'selected' : '' }}>Complete</option>
                </select>

                @error('phase')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- SAVE + CANCEL BUTTONS --}}
            <div class="mt-4 d-flex gap-2">

                <button type="submit"
                        class="btn btn-primary fw-semibold px-4"
                        data-bs-toggle="tooltip"
                        title="Save your updated project details">
                    Update Project
                </button>

                <a href="{{ route('projects.index') }}"
                   class="btn btn-secondary px-4"
                   data-bs-toggle="tooltip"
                   title="Cancel and return to your project list">
                    Cancel
                </a>

            </div>

        </form>

    </div>
</div>
@endsection
