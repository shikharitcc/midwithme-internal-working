<?php

namespace Appetiser\Payment\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Gate;
use Appetiser\Auth\Models\User;
use Laravel\Cashier\Cashier;

class IncompleteSubscriptionController extends Controller
{
    protected $stripeClient;

    public function __construct()
    {
        $this->middleware('auth');
        $this->stripeClient = Cashier::stripe();
    }

    public function pay(): JsonResource
    {
        /** @var User $user */
        $user = auth()->user();

        Gate::authorize('payIncompleteSubscription', $user);

        $subscription = $user->subscription('default');

        $stripeSubscription = $this->stripeClient->subscriptions->retrieve($subscription->stripe_id, [
            'expand' => ['latest_invoice.payment_intent'],
        ]);

        return JsonResource::make([
            'url' => $stripeSubscription->latest_invoice->hosted_invoice_url,
        ]);
    }

    public function cancel(): JsonResource
    {
        /** @var User $user */
        $user = auth()->user();

        Gate::authorize('cancelIncompleteSubscription', $user);

        $user->expireIncompleteSubscription();

        return JsonResource::make([
            'message' => 'Incomplete subscription cancelled',
        ]);
    }
}