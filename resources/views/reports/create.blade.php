@extends('layouts.org')
@section('title', 'Generate Report')

@section('content')
    <style>
        .report-form-wrap {
            max-width: 920px;
            margin: 0 auto;
        }
        .report-form-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .report-form-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 26px 28px;
        }
        .form-section-title {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #2563eb;
            text-transform: uppercase;
            padding-bottom: 10px;
            margin: 0 0 18px;
            border-bottom: 1px solid #f1f5f9;
        }
        .form-section-title.spaced {
            margin-top: 28px;
        }
        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 20px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 16px;
        }
        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #1f2937;
        }
        .form-label .req {
            color: #dc2626;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            color: #111827;
            background: #ffffff;
            box-sizing: border-box;
        }
        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .form-hint {
            font-size: 11px;
            color: #6b7280;
        }
        .report-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
        }
        @media (max-width: 720px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="report-form-wrap">
        <div class="report-form-header">
            <div>
                <span class="term-pill">ANALYTICS &amp; EXPORTS</span>
                <h1 class="page-title">Generate Report</h1>
                <p class="page-subtitle">Create a snapshot of your organization records and export it as CSV.</p>
            </div>
            <div>
                <a href="{{ route('reports.index') }}" class="btn">&larr; Back to Reports</a>
            </div>
        </div>

        <section class="report-form-card">
            <form action="{{ route('reports.store') }}" method="POST">
                @csrf

                <h2 class="form-section-title">1. Report Configuration</h2>

                <div class="form-group">
                    <label class="form-label" for="title">Report Title <span class="req">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="form-control"
                        value="{{ old('title') }}"
                        placeholder="e.g., 1st Semester Member Roster Snapshot"
                        required
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="type">Report Type <span class="req">*</span></label>
                    <select id="type" name="type" class="form-control">
                        @foreach (\App\Models\Report::TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('type') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <h2 class="form-section-title spaced">2. Date Range</h2>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="date_from">Records Created From</label>
                        <input
                            type="date"
                            id="date_from"
                            name="date_from"
                            class="form-control"
                            value="{{ old('date_from') }}"
                        >
                        <span class="form-hint">Leave blank to start from the earliest record.</span>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="date_to">Records Created Until</label>
                        <input
                            type="date"
                            id="date_to"
                            name="date_to"
                            class="form-control"
                            value="{{ old('date_to') }}"
                        >
                        <span class="form-hint">Leave blank to include records up to generation time.</span>
                    </div>
                </div>

                <div class="report-form-footer">
                    <a href="{{ route('reports.index') }}" class="btn">Cancel</a>
                    <button type="submit" class="btn btn-primary">Generate Report</button>
                </div>
            </form>
        </section>
    </div>
@endsection