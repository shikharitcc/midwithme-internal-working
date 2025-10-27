<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FreeTierSubscriptionController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        // Check if the user is a free tier subscriber
        // TODO: Check if user has subscription to stripe (premium)
        if ($user->is_free_tier_subscription) {
            return response()->json([
                'message' => 'You are currently subscribed to the free tier.',
                'status' => 'success',
            ]);
        }

        $user->update([
            'is_free_tier_subscription' => true,
        ]);

        return response()->json([
            'message' => 'You have successfully subscribed to the free tier.',
        ], 200);
    }
}
