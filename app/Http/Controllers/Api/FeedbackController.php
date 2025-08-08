<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'reservation_id' => 'nullable|exists:reservations,id',
            'feedback_text' => 'nullable|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);
        
        $feedback = Feedback::create($validated);
        
        return response()->json([
            'status' => true,
            'message' => 'Feedback berhasil disimpan',
            'data' => $feedback
        ]);
    }

    public function statistics()
    {
        try {
            \Log::info('📊 Feedback statistics request received');
            
            // Total feedback
            $totalFeedback = Feedback::count();
            \Log::info('📊 Total feedback count: ' . $totalFeedback);
            
            // Average rating
            $avgRating = Feedback::avg('rating');
            $avgRating = $avgRating ? round($avgRating, 2) : 0;
            \Log::info('📊 Average rating: ' . $avgRating);
            
            // Rating distribution
            $ratingDistribution = [];
            for ($i = 1; $i <= 5; $i++) {
                $count = Feedback::where('rating', $i)->count();
                $ratingDistribution[$i] = $count;
                \Log::info("📊 Rating {$i} count: {$count}");
            }
            
            // Recent feedback (last 10)
            $recentFeedback = Feedback::with(['guest'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($feedback) {
                    return [
                        'id' => $feedback->id,
                        'guest_name' => $feedback->guest->nama ?? 'Unknown',
                        'rating' => $feedback->rating,
                        'feedback_text' => $feedback->feedback_text,
                        'created_at' => $feedback->created_at->format('Y-m-d H:i:s'),
                        'created_at_human' => $feedback->created_at->diffForHumans()
                    ];
                });
            
            \Log::info('📊 Recent feedback count: ' . $recentFeedback->count());
            
            // Feedback by month (last 6 months)
            $monthlyFeedback = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $count = Feedback::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count();
                $monthlyFeedback[] = [
                    'month' => $date->format('M Y'),
                    'count' => $count
                ];
            }
            
            $responseData = [
                'status' => true,
                'message' => 'Statistik feedback berhasil diambil',
                'data' => [
                    'total' => $totalFeedback,
                    'avg_rating' => $avgRating,
                    'rating_distribution' => $ratingDistribution,
                    'recent_feedback' => $recentFeedback,
                    'monthly_feedback' => $monthlyFeedback
                ]
            ];
            
            \Log::info('📊 Sending response data: ' . json_encode($responseData));
            
            return response()->json($responseData);
            
        } catch (\Exception $e) {
            \Log::error('❌ Feedback statistics error: ' . $e->getMessage());
            \Log::error('❌ Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil statistik feedback',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
