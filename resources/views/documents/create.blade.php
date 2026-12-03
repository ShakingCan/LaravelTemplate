@extends('layouts.org')
@section('title', 'Upload Document')

@section('content')
    <div class="doc-form-wrap">
        <div class="doc-form-header">
            <div>
                <span class="term-pill">FILE REPOSITORY</span>
                <h1 class="page-title">Upload New Document</h1>
                <p class="page-subtitle">Add minutes, resolutions, forms, or organization files to the repository.</p>
            </div>
            <div>
                <a href="{{ route('documents.index') }}" class="btn">&larr; Back to Documents</a>
            </div>
        </div>

        <section class="doc-form-card">
            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('partials.document-fields', ['document' => null])

                <div class="doc-form-footer">
                    <a href="{{ route('documents.index') }}" class="btn">Cancel</a>
                    <button type="submit" class="btn btn-primary">Upload Document</button>
                </div>
            </form>
        </section>
    </div>
@endsection