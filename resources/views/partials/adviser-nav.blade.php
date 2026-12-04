{{-- Include once in layouts/org.blade.php, inside the sidebar <ul class="nav-list">. --}}
@can('adviser')
    <li class="nav-section-label" style="margin-top:14px;">Adviser</li>
    <li><a href="{{ route('adviser.dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('adviser.dashboard')])>Adviser Dashboard</a></li>
    <li><a href="{{ route('adviser.students.index') }}" @class(['nav-link', 'active' => request()->routeIs('adviser.students.*')])>Student Records</a></li>
    <li><a href="{{ route('adviser.terms.index') }}" @class(['nav-link', 'active' => request()->routeIs('adviser.terms.*')])>Academic Terms</a></li>
    <li><a href="{{ route('adviser.positions.index') }}" @class(['nav-link', 'active' => request()->routeIs('adviser.positions.*')])>Officer Positions</a></li>
    <li><a href="{{ route('adviser.assignments.index') }}" @class(['nav-link', 'active' => request()->routeIs('adviser.assignments.*')])>Officer Assignments</a></li>
    <li><a href="{{ route('adviser.finance.index') }}" @class(['nav-link', 'active' => request()->routeIs('adviser.finance.*')])>Finance Review</a></li>
    <li><a href="{{ route('adviser.id-designs.index') }}" @class(['nav-link', 'active' => request()->routeIs('adviser.id-designs.*')])>ID Design Approval</a></li>
@endcan
<li><a href="{{ route('governance.index') }}" @class(['nav-link', 'active' => request()->routeIs('governance.*', 'adviser.governance.*')])>Constitution &amp; Bylaws</a></li>
