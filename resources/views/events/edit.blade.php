@extends('layouts.org')
@section('title', 'Create New Event')

@section('content')
    <style>
        .event-form-wrap {
            max-width: 960px;
            margin: 0 auto;
        }
        .event-form-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }
        .form-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 26px 28px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }
        .section-heading {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #2563eb;
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 1px solid #f1f5f9;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(220px, 1fr));
            gap: 16px 20px;
            margin-bottom: 24px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group.full {
            grid-column: 1 / -1;
        }
        .form-card label {
            font-size: 12px;
            font-weight: 700;
            color: #374151;
        }
        .req {
            color: #dc2626;
        }
        .form-card input[type="text"],
        .form-card input[type="number"],
        .form-card input[type="datetime-local"],
        .form-card input[type="file"],
        .form-card select,
        .form-card textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            color: #1f2937;
            background-color: #ffffff;
        }
        .form-card input:focus,
        .form-card select:focus,
        .form-card textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .form-card textarea {
            min-height: 100px;
            resize: vertical;
        }
        .hint {
            font-size: 11px;
            color: #6b7280;
        }
        .checkbox-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background-color: #f8fafc;
            cursor: pointer;
        }
        .checkbox-card input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #2563eb;
        }
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
        }
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="event-form-wrap">
        <div class="event-form-header">
            <div>
                <span class="term-pill">EVENTS &amp; CALENDAR</span>
                <h1 class="page-title">Create New Activity / Event</h1>
                <p class="page-subtitle">Schedule an organization workshop, assembly, hackathon, or draft proposal.</p>
            </div>

            <a href="{{ route('events.index') }}" class="btn">&larr; Back to Events</a>
        </div>

        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="form-card">
            @csrf

            <div class="section-heading">1. Event Identity &amp; Classification</div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Event Title <span class="req">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="e.g., SITE Annual Tech Summit 2026" required>
                </div>

                <div class="form-group">
                    <label for="code">Event Code</label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" placeholder="Leave blank to auto-generate (e.g., EVT-2026-A1B2)">
                    <span class="hint">Optional unique identifier for permits and attendance sheets.</span>
                </div>

                <div class="form-group">
                    <label for="category">Category <span class="req">*</span></label>
                    <select id="category" name="category" required>
                        @foreach (['General', 'Technical Skills', 'Constitutional', 'Product Design', 'Seminar / Talk', 'Social & Community'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', 'General') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Publication Status <span class="req">*</span></label>
                    <select id="status" name="status" required>
                        <option value="upcoming" {{ old('status', 'upcoming') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active / Registration Open</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft Proposal</option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label for="description">Description &amp; Agenda</label>
                    <textarea id="description" name="description" placeholder="Outline the event objectives, tracks, speakers, or clearance notes...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group full">
                    <label class="checkbox-card" for="is_featured">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                        <span>
                            <strong>Pin as Featured Flagship Event</strong>
                            <span class="hint" style="display: block;">Highlights this event in the top banner on the Events &amp; Calendar dashboard.</span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="section-heading">2. Schedule, Venue &amp; Capacity</div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="starts_at">Start Date &amp; Time <span class="req">*</span></label>
                    <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}" required>
                </div>

                <div class="form-group">
                    <label for="ends_at">End Date &amp; Time</label>
                    <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at') }}">
                </div>

                <div class="form-group">
                    <label for="venue">Assigned Venue</label>
                    <input type="text" id="venue" name="venue" value="{{ old('venue') }}" placeholder="e.g., Main Gymnasium / Computer Lab 4">
                </div>

                <div class="form-group">
                    <label for="capacity">Seat Capacity <span class="req">*</span></label>
                    <input type="number" id="capacity" name="capacity" min="1" max="10000" value="{{ old('capacity', 100) }}" required>
                </div>
            </div>

            <div class="section-heading">3. Coordinator &amp; Media</div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="organizer_name">Organizer / Lead Name</label>
                    <input type="text" id="organizer_name" name="organizer_name" value="{{ old('organizer_name', $currentUserProfileName) }}">
                </div>

                <div class="form-group">
                    <label for="organizer_role">Organizer Role / Committee</label>
                    <input type="text" id="organizer_role" name="organizer_role" value="{{ old('organizer_role', $currentUserRoles) }}">
                </div>

                <div class="form-group full">
                    <label for="cover_image">Cover Banner / Poster Image</label>
                    <input type="file" id="cover_image" name="cover_image" accept="image/png,image/jpeg,image/webp">
                    <span class="hint">Optional JPG, PNG, or WebP up to 2MB.</span>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('events.index') }}" class="btn">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Event</button>
            </div>
        </form>
    </div>
@endsection