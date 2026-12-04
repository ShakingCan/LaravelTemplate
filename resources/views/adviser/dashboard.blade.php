@extends('layouts.org')
@section('title', 'Adviser Dashboard')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">{{ $term ? strtoupper($term->label) : 'NO ACTIVE TERM' }}</span>
            <h1 class="page-title">Adviser Dashboard</h1>
            <p class="page-subtitle">Organization metrics, membership statistics and items waiting for your approval.</p>
        </div>
    </div>

    @include('partials.stats')

    <div class="two-col">
        <section class="table-card">
            <h2 class="card-title">Pending Approvals</h2>
            @forelse ($pendingFinance as $entry)
                <div class="row-link">
                    <span><strong>{{ ucfirst($entry->type) }}</strong> · {{ $entry->description }}<div class="muted">{{ number_format($entry->amount, 2) }} · {{ $entry->entry_date->format('M d, Y') }}</div></span>
                    <a class="btn" href="{{ route('adviser.finance.index', ['status' => 'president_validated', 'term' => '']) }}">Review</a>
                </div>
            @empty
            @endforelse
            @if ($pendingFinanceCount > $pendingFinance->count())
                <div class="row-link"><span class="muted">+ {{ $pendingFinanceCount - $pendingFinance->count() }} more financial entries</span></div>
            @endif
            @foreach ($pendingDesigns as $design)
                <div class="row-link">
                    <span><strong>ID design</strong> · {{ $design->label }}<div class="muted">Approved by president {{ $design->president_approved_at?->diffForHumans() }}</div></span>
                    <a class="btn" href="{{ route('adviser.id-designs.index') }}">Review</a>
                </div>
            @endforeach
            @if ($pendingFinance->isEmpty() && $pendingDesigns->isEmpty())
                <div class="empty-state">Nothing is waiting for you.</div>
            @endif
        </section>

        <section class="table-card">
            <h2 class="card-title">Current Term</h2>
            <div class="panel-body">
                @if ($term)
                    <p><strong>{{ $term->label }}</strong></p>
                    <p class="muted">{{ $term->starts_on->format('M d, Y') }} to {{ $term->ends_on->format('M d, Y') }} · {{ $daysLeft }} day(s) left</p>
                    <p>Officer seats filled: <strong>{{ $seats['filled'] }}</strong> of {{ $seats['total'] }}</p>
                    <p>Validated inflow: <span class="in">{{ number_format($inflow, 2) }}</span> · outflow: <span class="out">{{ number_format($outflow, 2) }}</span> · balance: <strong>{{ number_format($inflow - $outflow, 2) }}</strong></p>
                @else
                    <p>No term is active yet.</p>
                    <a class="btn btn-primary" href="{{ route('adviser.terms.index') }}">Set up academic terms</a>
                @endif
            </div>
        </section>
    </div>

    <div class="two-col">
        <section class="table-card">
            <h2 class="card-title">Membership by Status ({{ $totalStudents }} students)</h2>
            <div class="panel-body">
                @foreach (['Regular', 'Irregular', 'Dropped', 'Alumni'] as $status)
                    @php($n = $byStatus[$status] ?? 0)
                    <div class="bar-row"><span>{{ $status }}</span><div class="bar"><span style="width: {{ $totalStudents ? round($n / $totalStudents * 100) : 0 }}%"></span></div><span class="num">{{ $n }}</span></div>
                @endforeach
                @if (($byStatus[''] ?? 0) > 0)
                    <div class="bar-row"><span>Not set</span><div class="bar"><span style="width: {{ round($byStatus[''] / max($totalStudents, 1) * 100) }}%"></span></div><span class="num">{{ $byStatus[''] }}</span></div>
                @endif
            </div>
        </section>

        <section class="table-card">
            <h2 class="card-title">Top Programs</h2>
            <div class="panel-body">
                @forelse ($byProgram as $program => $n)
                    <div class="bar-row"><span>{{ $program }}</span><div class="bar"><span style="width: {{ $totalStudents ? round($n / $totalStudents * 100) : 0 }}%"></span></div><span class="num">{{ $n }}</span></div>
                @empty
                    <p class="muted">No program data yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="table-card">
        <h2 class="card-title">Upcoming Events</h2>
        <table>
            <tbody>
                @forelse ($upcomingEvents as $event)
                    <tr>
                        <td><strong>{{ $event->title }}</strong><div class="muted">{{ $event->venue ?? 'No venue' }}</div></td>
                        <td>{{ $event->starts_at->format('M d, Y h:i A') }}</td>
                        <td><span class="badge badge-info">{{ ucfirst($event->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td class="empty-state">No upcoming events.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
