@extends('layouts.org')
@section('title', 'Edit Document')

@section('content')
    <div class="doc-form-wrap">
        <div class="doc-form-header">
            <div>
                <span class="term-pill">FILE REPOSITORY</span>
                <h1 class="page-title">Edit Document</h1>
                <p class="page-subtitle">Update document title, category, description, or visibility.</p>
            </div>
            <div>
                <a href="{{ route('documents.index') }}" class="btn">&larr; Back to Documents</a>
            </div>
        </div>

        <section class="doc-form-card">
            <form action="{{ route('documents.update', $document) }}" method="POST">
                @csrf
                @method('PUT')
                @include('partials.document-fields', ['document' => $document])

                <div class="doc-form-footer">
                    <a href="{{ route('documents.index') }}" class="btn">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </section>
    </div>
@endsection