@extends('layouts.app')

@section('title', 'Create New Project')

@section('content')
<div class="container py-4">

    <h1 class="mb-4 fw-bold"
        data-bs-toggle="tooltip"
        title="Create a new project and add it to your workspace">
        Create New Project
    </h1>

    <div class="card shadow-sm p-4">

        <form method="POST" action="{{ route('projects.store') }}">
            @csrf

            {{-- TITLE --}}
            <div class="mb-3">
                <label class="form-label fw-semibold"
                       data-bs-toggle="tooltip"
                       title="Enter a clear and descriptive project title">
                    Title
                </label>

                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}"
                       required
                       maxlength="255"
                       placeholder="Enter project title"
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
                       title="Select the date this project begins">
                    Start Date
                </label>

                <input type="date"
                       name="start_date"
                       class="form-control @error('start_date') is-invalid @enderror"
                       value="{{ old('start_date') }}"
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
                       title="Select the expected completion date (optional)">
                    End Date
                </label>

                <input type="date"
                       name="end_date"
                       class="form-control @error('end_date') is-invalid @enderror"
                       value="{{ old('end_date') }}"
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
                       title="Provide a brief summary of the project">
                    Short Description
                </label>

                <textarea name="short_description"
                          class="form-control @error('short_description') is-invalid @enderror"
                          rows="4"
                          required
                          minlength="10"
                          placeholder="Brief summary of the project"
                          data-bs-toggle="tooltip"
                          title="Short project summary (minimum 10 characters)">{{ old('short_description') }}</textarea>

                @error('short_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- PHASE ENUM --}}
            <div class="mb-3">
                <label class="form-label fw-semibold"
                       data-bs-toggle="tooltip"
                       title="Select the current phase of the project">
                    Phase
                </label>

                <select name="phase"
                        class="form-select @error('phase') is-invalid @enderror"
                        required
                        data-bs-toggle="tooltip"
                        title="Choose the project phase">
                    <option value="">Select phase</option>

                    <option value="design" {{ old('phase')=='design' ? 'selected' : '' }}>Design</option>
                    <option value="development" {{ old('phase')=='development' ? 'selected' : '' }}>Development</option>
                    <option value="testing" {{ old('phase')=='testing' ? 'selected' : '' }}>Testing</option>
                    <option value="deployment" {{ old('phase')=='deployment' ? 'selected' : '' }}>Deployment</option>
                    <option value="complete" {{ old('phase')=='complete' ? 'selected' : '' }}>Complete</option>
                </select>

                @error('phase')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- SAVE BUTTON --}}
            <div class="mt-4">
                <button type="submit"
                        class="btn btn-primary fw-semibold px-4"
                        data-bs-toggle="tooltip"
                        title="Save this project and add it to your project list">
                    Save Project
                </button>
            </div>

        </form>

    </div>
</div>
@endsection


