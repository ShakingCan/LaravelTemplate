<?php

namespace App\Http\Controllers\Adviser;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\Event;
use App\Models\FinancialEntry;
use App\Models\IdDesign;
use App\Models\MemberProfile;
use App\Models\OfficerAssignment;
use App\Models\OfficerPosition;

/** FR-045: organization metrics, membership statistics and pending approvals. */
class AdviserDashboardController extends Controller
{
    public function index()
    {
        $term = AcademicTerm::current();

        // Students = every profile except advisers.
        $students = MemberProfile::query()
            ->where(fn ($q) => $q->whereNull('roles')->orWhere('roles', '!=', 'Adviser'));

        $byStatus = (clone $students)->selectRaw('student_status, COUNT(*) as total')
            ->groupBy('student_status')->pluck('total', 'student_status');

        $byProgram = (clone $students)->whereNotNull('course_year')->where('course_year', '!=', '')
            ->selectRaw('course_year, COUNT(*) as total')
            ->groupBy('course_year')->orderByDesc('total')->orderBy('course_year')->limit(6)
            ->pluck('total', 'course_year');

        $awaitingFinance = FinancialEntry::awaitingAdviser();
        $awaitingIds = IdDesign::awaitingAdviser();

        $officersThisTerm = $term
            ? OfficerAssignment::where('academic_term_id', $term->id)->distinct()->count('user_id')
            : 0;
        $filledSeats = $term ? OfficerAssignment::where('academic_term_id', $term->id)->count() : 0;
        $totalSeats = (int) OfficerPosition::where('is_active', true)->sum('max_holders');

        $validated = $term
            ? FinancialEntry::where('academic_term_id', $term->id)->where('status', FinancialEntry::VALIDATED)
                ->selectRaw('type, SUM(amount) as total')->groupBy('type')->pluck('total', 'type')
            : collect();

        $upcomingEvents = Event::whereIn('status', ['upcoming', 'active', 'ongoing'])
            ->where('starts_at', '>=', now())->orderBy('starts_at')->limit(5)->get();

        return view('adviser.dashboard', [
            'term' => $term,
            'stats' => [
                'Active Students' => (clone $students)->whereIn('student_status', ['Regular', 'Irregular'])->count(),
                'Officers This Term' => $officersThisTerm,
                'Pending Approvals' => (clone $awaitingFinance)->count() + (clone $awaitingIds)->count(),
                'Upcoming Events' => Event::whereIn('status', ['upcoming', 'active', 'ongoing'])
                    ->where('starts_at', '>=', now())->count(),
            ],
            'totalStudents' => (clone $students)->count(),
            'byStatus' => $byStatus,
            'byProgram' => $byProgram,
            'pendingFinance' => (clone $awaitingFinance)->latest('president_validated_at')->limit(5)->get(),
            'pendingFinanceCount' => (clone $awaitingFinance)->count(),
            'pendingDesigns' => (clone $awaitingIds)->latest('president_approved_at')->limit(5)->get(),
            'upcomingEvents' => $upcomingEvents,
            'seats' => ['filled' => $filledSeats, 'total' => $totalSeats],
            'daysLeft' => $term ? max(0, (int) now()->startOfDay()->diffInDays($term->ends_on, false)) : null,
            'inflow' => (float) ($validated['inflow'] ?? 0),
            'outflow' => (float) ($validated['outflow'] ?? 0),
        ]);
    }
}
