<?php

namespace App\Http\Controllers\Adviser;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\IdDesign;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** FR-036 / FR-037: final (adviser) approval of membership ID designs. */
class IdDesignReviewController extends Controller
{
    public function index()
    {
        return view('adviser.id-designs', [
            'active' => IdDesign::where('status', IdDesign::ACTIVE)->latest('activated_at')->first(),
            'queue' => IdDesign::awaitingAdviser()->with('submitter')->orderBy('president_approved_at')->orderBy('id')->get(),
            'waitingOnPresident' => IdDesign::where('status', IdDesign::PENDING_PRESIDENT)->count(),
            'history' => IdDesign::whereIn('status', [IdDesign::RETIRED, IdDesign::REJECTED])
                ->with('submitter')->latest('updated_at')->orderByDesc('id')
                ->paginate(Setting::perPage())->withQueryString(),
        ]);
    }

    /** The new design becomes active; the previous active one is retired in the same transaction. */
    public function approve(Request $request, IdDesign $design)
    {
        $approved = DB::transaction(function () use ($request, $design) {
            $changed = IdDesign::whereKey($design->id)->awaitingAdviser()->update([
                'status' => IdDesign::ACTIVE,
                'adviser_approved_by' => $request->user()->id,
                'adviser_approved_at' => now(),
                'activated_at' => now(),
            ]);

            if ($changed) {
                IdDesign::where('status', IdDesign::ACTIVE)->whereKeyNot($design->id)
                    ->update(['status' => IdDesign::RETIRED, 'retired_at' => now()]);
            }

            return $changed;
        });

        if (! $approved) {
            return back()->withErrors(['design' => 'This design is not waiting for adviser approval.']);
        }

        ActivityLog::record('ID Designs', "Approved ID design \"{$design->label}\" — now active");

        return back()->with('success', 'Design approved and now active.');
    }

    public function reject(Request $request, IdDesign $design)
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);

        $changed = IdDesign::whereKey($design->id)->awaitingAdviser()->update([
            'status' => IdDesign::REJECTED,
            'rejected_by' => $request->user()->id,
            'rejected_at' => now(),
            'rejection_reason' => $data['rejection_reason'],
        ]);

        if (! $changed) {
            return back()->withErrors(['design' => 'This design is not waiting for adviser approval.']);
        }

        ActivityLog::record('ID Designs', "Rejected ID design \"{$design->label}\"");

        return back()->with('success', 'Design rejected. The current active design is unchanged.');
    }
}
