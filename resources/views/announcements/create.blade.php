@extends('layouts.org')
@section('title', 'Create New Announcement')

@section('content')
    <div class="ann-form-wrap">
        <div class="ann-form-header">
            <div>
                <span class="term-pill">BULLETIN BOARD</span>
                <h1 class="page-title">Create New Announcement</h1>
                <p class="page-subtitle">Publish an organization notice, policy update, or draft bulletin.</p>
            </div>
            <div>
                <a href="{{ route('announcements.index') }}" class="btn">&larr; Back to Announcements</a>
            </div>
        </div>

        <section class="ann-form-card">
            <form action="{{ route('announcements.store') }}" method="POST">
                @csrf
                @include('partials.announcement-fields', ['announcement' => null])

                <div class="ann-form-footer">
                    <a href="{{ route('announcements.index') }}" class="btn">Cancel</a>
                    <button type="submit" class="btn btn-primary">Publish Announcement</button>
                </div>
            </form>
        </section>
    </div>
@endsection