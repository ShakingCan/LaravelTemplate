@extends('layouts.org')
@section('title', 'ID Design Approval')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">ADVISER</span>
            <h1 class="page-title">ID Design Approval</h1>
            <p class="page-subtitle">Designs the president has approved wait here. The active design stays in use until you approve a replacement.</p>
        </div>
    </div>

    @include('partials.stats', ['stats' => [
        'Awaiting My Approval' => $queue->count(),
        'Awaiting President' => $waitingOnPresident,
        'Active Design' => $active ? 'Yes' : 'None',
        'Past Designs' => $history->total(),
    ]])

    <section class="table-card">
        <h2 class="card-title">Currently Active</h2>
        @if ($active)
            <div class="id-card">
                <div><strong>{{ $active->label }}</strong> <span class="badge badge-success">Active</span>
                    <div class="muted">Since {{ $active->activated_at?->format('M d, Y') }}</div></div>
                @include('adviser._id-images', ['design' => $active])
            </div>
        @else
            <div class="empty-state">No design has been approved yet.</div>
        @endif
    </section>

    <section class="table-card">
        <h2 class="card-title">Waiting for My Approval</h2>
        @forelse ($queue as $design)
            <div class="id-card">
                <div><strong>{{ $design->label }}</strong>
                    <div class="muted">Submitted by {{ $design->submitter->name ?? 'Unknown' }} · president approved {{ $design->president_approved_at?->diffForHumans() }}</div></div>
                @include('adviser._id-images', ['design' => $design])
                <div class="actions">
                    <form action="{{ route('adviser.id-designs.approve', $design) }}" method="POST" onsubmit="return confirm('Approve this design? It will replace the active design.')">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-primary">Approve &amp; Activate</button>
                    </form>
                    <form class="reason" action="{{ route('adviser.id-designs.reject', $design) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="text" name="rejection_reason" placeholder="Reason for rejecting" maxlength="500" required>
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">No designs are waiting for you.</div>
        @endforelse
    </section>

    <section class="table-card">
        <h2 class="card-title">History</h2>
        <table>
            <thead><tr><th>Design</th><th>Submitted by</th><th>Outcome</th></tr></thead>
            <tbody>
                @forelse ($history as $design)
                    <tr>
                        <td><strong>{{ $design->label }}</strong></td>
                        <td>{{ $design->submitter->name ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $design->status === 'rejected' ? 'badge-danger' : '' }}">{{ \App\Models\IdDesign::STATUS_LABELS[$design->status] }}</span>
                            @if ($design->rejection_reason)<div class="muted">{{ $design->rejection_reason }}</div>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty-state">No past designs.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.pagination', ['items' => $history])
    </section>
@endsection
