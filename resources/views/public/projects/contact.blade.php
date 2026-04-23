@extends('layouts.app')

@section('title', 'Contact Project Owner')

@section('content')
<div class="container-fluid py-4">

    {{-- LCP STABILISER: Reserve space so layout does not shift --}}
    <div style="min-height: 80px;">
        <h2 class="fw-bold mb-3"
            data-bs-toggle="tooltip"
            title="Send a message to the owner of this project">
            Contact Project Owner
        </h2>
    </div>

    <div class="card shadow-sm border-0 mx-2 mx-md-4">
        <div class="card-body p-4">

            {{-- LIGHTWEIGHT TEXT BLOCK --}}
            <p class="text-muted mb-4"
               data-bs-toggle="tooltip"
               title="You are about to send a message to the project owner">
                You are contacting <strong>{{ $project->user->username }}</strong>
                about the project <strong>{{ $project->title }}</strong>.
            </p>

            <form method="POST" action="{{ route('projects.public.contact.send', $project->pid) }}">
                @csrf

                {{-- NAME --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Enter your full name so the owner knows who is contacting them">
                        Your Name
                    </label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           required
                           autocomplete="name"
                           data-bs-toggle="tooltip"
                           title="Your full name">
                </div>

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Enter your email so the owner can reply to you">
                        Your Email
                    </label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           required
                           autocomplete="email"
                           data-bs-toggle="tooltip"
                           title="Your contact email address">
                </div>

                {{-- MESSAGE --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold"
                           data-bs-toggle="tooltip"
                           title="Write your message to the project owner">
                        Message
                    </label>
                    <textarea name="message"
                              class="form-control"
                              rows="5"
                              required
                              data-bs-toggle="tooltip"
                              title="Your message to the project owner"></textarea>
                </div>

                {{-- ACTION BUTTONS --}}
                <button class="btn btn-primary fw-semibold"
                        data-bs-toggle="tooltip"
                        title="Send your message to the project owner">
                    Send Message
                </button>

                <a href="{{ route('projects.public.show', $project->pid) }}"
                   class="btn btn-secondary fw-semibold ms-2"
                   data-bs-toggle="tooltip"
                   title="Cancel and return to the project details page">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
