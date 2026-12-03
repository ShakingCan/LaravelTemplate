@extends('layouts.org')
@section('title', 'Edit Announcement')

@section('content')
    <div class="ann-form-wrap">
        <div class="ann-form-header">
            <div>
                <span class="term-pill">BULLETIN BOARD</span>
                <h1 class="page-title">Edit Announcement</h1>
                <p class="page-subtitle">Update notice content, target audience, or publication schedule.</p>
            </div>
            <div>
                <a href="{{ route('announcements.index') }}" class="btn">&larr; Back to Announcements</a>
            </div>
        </div>

        <section class="ann-form-card">
            <form action="{{ route('announcements.update', $announcement) }}" method="POST">
                @csrf
                @method('PUT')
                @include('partials.announcement-fields', ['announcement' => $announcement])

                <div class="ann-form-footer">
                    <a href="{{ route('announcements.index') }}" class="btn">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </section>
    </div>
@endsection