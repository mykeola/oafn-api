<?php

namespace Modules\Certification\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Certification\Services\PgsService;

class PgsController extends Controller
{
    public function __construct(protected PgsService $pgsService) {}

    public function publicProfiles()
    {
        $profiles = \Modules\Directory\Models\DirectoryProfile::with(['products' => function($query) {
            $query->withCount('pgsAssessments as reviews_count');
            $query->withSum('pgsAssessments as total_score', 'score');
        }])->whereHas('memberProfile', function($query) {
            $query->where('certification_status', 'pgs_certified');
        })->get();

        $farmers = $profiles->map(function ($profile) {
            $totalReviews = $profile->products->sum('reviews_count');
            $totalScore = $profile->products->sum('total_score');
            
            // Calculate an average score, out of 100
            $averageScore = $totalReviews > 0 ? round($totalScore / $totalReviews) : 0;

            return [
                'id' => $profile->id,
                'farm_name' => $profile->farm_name,
                'state' => $profile->state,
                'category' => $profile->category,
                'total_reviews' => $totalReviews,
                'average_score' => $averageScore,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $farmers
        ]);
    }

    public function getEligibleFarmers(Request $request)
    {
        // Get all directory profiles that have products, excluding the current user.
        $profiles = \Modules\Directory\Models\DirectoryProfile::with('products')
            ->where('user_id', '!=', $request->user()->id)
            ->whereHas('products')
            ->whereHas('memberProfile')
            ->get();
            
        return response()->json([
            'status' => 'success',
            'data' => $profiles
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'directory_profile_id' => 'required|exists:directory_profiles,id',
            'product_id'           => 'required|exists:products,id',
            'score'                => 'required|integer|min:0|max:100',
            'status'               => 'required|in:pending,approved,rejected',
            'reviewer_comments'    => 'required|string',
        ]);

        $directoryProfile = \Modules\Directory\Models\DirectoryProfile::findOrFail($validated['directory_profile_id']);
        $memberProfile = $directoryProfile->memberProfile;

        if (!$memberProfile) {
            return response()->json(['message' => 'Member profile not found for this farmer.'], 404);
        }

        $validated['member_id'] = $memberProfile->id;

        // $request->user()->id represents the logged-in Peer Reviewer
        $assessment = $this->pgsService->submitAssessment($validated, $request->user()->id);

        return response()->json([
            'status'  => 'success',
            'message' => 'PGS Assessment submitted successfully.',
            'data'    => $assessment
        ], 201);
    }
}