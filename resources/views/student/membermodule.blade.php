@extends('layouts.student')
@section('title', 'Member Directory')

@push('styles')
<style>
    .student-members-header {
        margin-bottom: 22px;
    }

    .member-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .member-avatar {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        background-color: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }

    .member-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .member-name {
        font-weight: 700;
        color: #111827;
    }

    .member-email {
        font-size: 12px;
        color: #6b7280;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .stat-card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 18px 20px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
    }

    .stat-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        margin-bottom: 10px;
    }

    .stat-value-row {
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #111827;
    }

    .stat-note {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
    }

    .filter-card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px 18px;
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .filter-row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-search {
        flex: 1;
        min-width: 240px;
        padding: 9px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 13px;
    }

    .filter-select {
        padding: 9px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 13px;
        background-color: #ffffff;
        color: #374151;
        min-width: 170px;
    }

    .filter-search:focus,
    .filter-select:focus {
        outline: none;
        border-color: #2563eb;
    }

    .chip-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .chip {
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #e5e7eb;
        background-color: #f4f6f9;
        color: #374151;
        cursor: pointer;
    }

    .chip.active {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }

    .table-card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    thead {
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }

    th {
        padding: 12px 16px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        white-space: nowrap;
    }

    td {
        padding: 14px 16px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 13px;
        color: #374151;
        vertical-align: middle;
    }

    .empty-state {
        text-align: center;
        padding: 44px 20px;
        color: #6b7280;
        font-size: 14px;
    }

    .pagination-bar {
        padding: 12px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 12px;
        color: #6b7280;
        background-color: #ffffff;
    }

    .page-buttons {
        display: flex;
        gap: 6px;
    }

    .page-btn {
        padding: 5px 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background-color: #ffffff;
        color: #374151;
        font-size: 12px;
        cursor: pointer;
    }

    .page-btn.active {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
        font-weight: 700;
    }

    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(160px, 1fr));
        }
    }

    @media (max-width: 640px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    @php
        $memberRoute = \Illuminate\Support\Facades\Route::has('student.membermodule')
            ? 'student.membermodule'
            : 'membermodule';
    @endphp

    <div class="page-header student-members-header">
        <div>
            <span class="term-pill">STUDENT ROSTER</span>
            <h1 class="page-title">Member Directory &amp; Roster</h1>
            <p class="page-subtitle">Browse organization members, officers, programs, and profile details.</p>
        </div>
    </div>

    <section class="stats-grid" aria-label="Roster summary">
        <div class="stat-card">
            <div class="stat-label">Total Members</div>
            <div class="stat-value-row">
                <span class="stat-number">{{ $totalMembers ?? 0 }}</span>
                <span class="stat-note">Total</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Verified Members</div>
            <div class="stat-value-row">
                <span class="stat-number">{{ $totalVerifiedMembers ?? 0 }}</span>
                <span class="stat-note">Cleared</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Pending Verification</div>
            <div class="stat-value-row">
                <span class="stat-number">{{ $totalunverifiedMembers ?? 0 }}</span>
                <span class="stat-note">Review</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Officers &amp; Leads</div>
            <div class="stat-value-row">
                <span class="stat-number">{{ $totalHigherUps ?? 0 }}</span>
                <span class="stat-note">Assigned</span>
            </div>
        </div>
    </section>

    <section class="filter-card" aria-label="Member filters">
        <form action="{{ route($memberRoute) }}" method="GET">
            <div class="filter-row">
                <input
                    type="text"
                    id="memberSearchInput"
                    name="search"
                    class="filter-search"
                    placeholder="Search by name, student ID, program, or email..."
                    value="{{ $searchQuery ?? request('search', '') }}"
                >

                <button type="submit" class="btn btn-primary">Search</button>

                <select id="roleFilterSelect" class="filter-select" aria-label="Filter by unit or role">
                    <option value="">Role / Unit: All</option>
                    <option value="officers">Officers &amp; Leads</option>
                    <option value="treasurer">Treasurer</option>
                    <option value="members">Members</option>
                </select>
            </div>
        </form>

        <div class="chip-row">
            <button type="button" id="allMembers" class="chip active">All Members</button>
            <button type="button" id="officers" class="chip">Officers</button>
            <button type="button" id="treasurer" class="chip">Treasurer</button>
            <button type="button" id="members" class="chip">Members</button>
        </div>
    </section>

    <section class="table-card" aria-label="Members table">
        <table>
            <thead>
                <tr>
                    <th>Member Details</th>
                    <th>Student ID</th>
                    <th>Program &amp; Section</th>
                    <th>Position / Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($profiles as $profile)
                    @php
                        $memberName = $profile->user->name ?? 'Unknown User';
                        $rowInitials = collect(explode(' ', trim($memberName)))
                            ->filter()
                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                            ->take(2)
                            ->join('') ?: 'U';
                    @endphp
                    <tr data-role="{{ strtolower($profile->roles ?? 'member') }}">
                        <td>
                            <div class="member-cell">
                                <div class="member-avatar">
                                    @if (!empty($profile->avatar_path))
                                        <img src="{{ asset('storage/' . $profile->avatar_path) }}" alt="{{ $memberName }}">
                                    @else
                                        {{ $rowInitials }}
                                    @endif
                                </div>
                                <div>
                                    <div class="member-name">{{ $memberName }}</div>
                                    <div class="member-email">{{ $profile->user->email ?? 'No email' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $profile->student_number ?? '—' }}</td>
                        <td>{{ $profile->course_year ?? '—' }} {{ $profile->section ? '- ' . $profile->section : '' }}</td>
                        <td>{{ $profile->roles ?? 'Member' }}</td>
                        <td>Active</td>
                        <td>
                            <a href="{{ route('members.show', $profile->id) }}" class="btn">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            No member records found in <code>member_profiles</code>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-bar">
            <span>
                Showing {{ $profiles->firstItem() ?? 0 }}–{{ $profiles->lastItem() ?? 0 }}
                of {{ $profiles->total() }} results
                (Page {{ $profiles->currentPage() }} of {{ $profiles->lastPage() }})
            </span>

            <div class="page-buttons">
                @if ($profiles->onFirstPage())
                    <button type="button" class="page-btn" disabled>Previous</button>
                @else
                    <a href="{{ $profiles->previousPageUrl() }}" class="page-btn" style="text-decoration:none;">Previous</a>
                @endif

                @for ($page = 1; $page <= $profiles->lastPage(); $page++)
                    <a
                        href="{{ $profiles->url($page) }}"
                        class="page-btn {{ $page === $profiles->currentPage() ? 'active' : '' }}"
                        style="text-decoration:none;"
                    >{{ $page }}</a>
                @endfor

                @if ($profiles->hasMorePages())
                    <a href="{{ $profiles->nextPageUrl() }}" class="page-btn" style="text-decoration:none;">Next</a>
                @else
                    <button type="button" class="page-btn" disabled>Next</button>
                @endif
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const chips = document.querySelectorAll('.chip-row .chip');
    const searchInput = document.getElementById('memberSearchInput');
    const roleSelect = document.getElementById('roleFilterSelect');
    const rows = Array.from(document.querySelectorAll('section.table-card tbody tr'))
        .filter(row => !row.querySelector('.empty-state'));

    let activeRoleFilter = 'allMembers';

    const roleMatchers = {
        allMembers: () => true,
        officers: (role) => role.includes('officer') || role.includes('committee head') || role.includes('secretary'),
        treasurer: (role) => role.includes('treasurer'),
        members: (role) => role === 'member' || role.includes('member'),
    };

    function applyFilters() {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;

        rows.forEach(row => {
            const role = (row.dataset.role || 'member').toLowerCase();
            const text = row.textContent.toLowerCase();

            const matchesChip = roleMatchers[activeRoleFilter]
                ? roleMatchers[activeRoleFilter](role)
                : true;
            const matchesSearch = !query || text.includes(query);

            const show = matchesChip && matchesSearch;
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        const countLabel = document.querySelector('.pagination-bar span');
        if (countLabel) {
            countLabel.textContent = `Showing ${visibleCount} results`;
        }
    }

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            chips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            activeRoleFilter = chip.id;
            if (roleSelect) {
                roleSelect.value = chip.id === 'allMembers' ? '' : chip.id;
            }
            applyFilters();
        });
    });

    if (roleSelect) {
        roleSelect.addEventListener('change', () => {
            const mapped = roleSelect.value || 'allMembers';
            activeRoleFilter = mapped;
            chips.forEach(c => c.classList.toggle('active', c.id === mapped));
            applyFilters();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
});
</script>
@endpush