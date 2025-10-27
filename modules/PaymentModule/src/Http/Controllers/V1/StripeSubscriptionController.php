<?php

namespace Appetiser\Payment\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use Appetiser\Auth\Models\User;
use Appetiser\Payment\Http\Resources\SubscriptionPlansResource;
use Appetiser\Payment\Support\Subscription\SubscriptionObject;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Subscription;

class StripeSubscriptionController extends Controller
{
    protected $stripeClient;

    public function __construct()
    {
        $this->middleware('auth');
        $this->stripeClient = Cashier::stripe();
    }

    public function getPlans(Request $request)
    {
        $plans = $this->stripeClient->plans->all(['active' => true]);
        $productIds = Arr::pluck($plans->data, 'product');
        $products = $this->stripeClient->products->all(['ids' => $productIds]);
        $coupons = $this->stripeClient->coupons->all(['limit' => 100]);

        foreach ($plans->data as $plan) {
            $product = Arr::first($products->data, fn ($product) => $product['id'] == $plan['product']);
            $plan['product_name'] = $product['name'];

            $productCoupons = array_values(array_filter(
                $coupons->data,
                fn ($coupon) => isset($coupon->metadata['productId']) && $coupon->metadata['productId'] === $plan['product']
            ));

            $plan['coupons'] = count($productCoupons) > 0 ? $productCoupons[0] : null;
        }

        return SubscriptionPlansResource::collection($plans->data);
    }

    public function showPlan(string $planId)
    {
        $plan = $this->stripeClient->plans->retrieve($planId);
        $product = $this->stripeClient->products->retrieve($plan['product']);

        $plan['product_name'] = $product['name'];

        return SubscriptionPlansResource::make($plan);
    }

    public function subscribe(Request $request): JsonResource
    {
        /** @var User $user */
        $user = auth()->user();

        if (! $user->stripe_id) {
            // check if there is already a stripe customer id.
            $user->createAsStripeCustomer();
        }

        $paymentMethod = is_null($request->payment_method_id) ? $user->defaultPaymentMethod()->id : $request->payment_method_id;

        $subscribe = $user->newSubscription('default', $request->price_id)
            ->allowPromotionCodes()
            ->create($paymentMethod);

        return JsonResource::make([
            'data' => $subscribe,
        ]);
    }

    public function checkout(Request $request): JsonResource
    {
        $request->validate([
            'price_id' => ['required', 'string'],
            'success_url' => 'required|url',
            'cancel_url' => 'required|url',
        ]);

        /** @var User $user */
        $user = auth()->user();

        /** @var Subscription $subscription */
        $subscription = $user->subscription('default');

        Gate::authorize('subscribe', $user);

        if (! $user->stripe_id) {
            $user->createAsStripeCustomer();
        }

        if ($subscription?->incomplete()) {
            $user->expireIncompleteSubscription();
        }

        $subscribe = $user->newSubscription('default', $request->price_id)
            ->allowPromotionCodes()
            ->checkout([
                'success_url' => $request->input('success_url'),
                'cancel_url' => $request->input('cancel_url'),
            ]);

        return JsonResource::make([
            'url' => $subscribe->url,
        ]);
    }

    public function cancelSubscription(Request $request): JsonResource
    {
        /** @var User $user */
        $user = $request->user();

        $sub = $user->subscription('default');

        abort_if(blank($sub), Response::HTTP_BAD_REQUEST, 'You currently don\'t have a subscription.');

        $sub->cancel();

        return JsonResource::make([
            'message' => 'Subscription cancelled',
        ]);
    }

    public function resumeSubscription(Request $request): JsonResource|JsonResponse
    {
        /** @var User */
        $user = $request->user();

        $sub = $user->subscription('default');

        abort_if(blank($sub), Response::HTTP_BAD_REQUEST, 'You currently don\'t have a subscription.');

        try {
            $sub->resume();
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }

        return JsonResource::make([
            'message' => 'Subscription renewed',
        ]);
    }

    public function getCurrentSubscription(): JsonResource
    {
        /** @var User $user */
        $user = auth()->user();

        $subscription = $user->subscription('default');

        $subsDetails = null;

        if ($subscription) {
            $stripeSubscription = $this->stripeClient->subscriptions->retrieve($subscription->stripe_id, [
                'expand' => ['latest_invoice.payment_intent', 'plan.product', 'schedule.phases.items.plan'],
            ]);

            if ($stripeSubscription) {
                $subsDetails = new SubscriptionObject($stripeSubscription);
            }
        }

        return JsonResource::make([
            'data' => [
                'subscribed' => $user->subscribed(),
                'is_expired' => $subscription ? $subscription->canceled() : false,
                'is_incomplete' => $subscription ? $subscription->incomplete() : false,
                'details' => $subsDetails,
            ],
        ]);
    }

    public function billingPortal(Request $request): JsonResource
    {
        $request->validate([
            'return_url' => 'required|url',
        ]);

        /** @var User */
        $user = auth()->user();

        $stripeCustomer = $user->createOrGetStripeCustomer();

        $response = $this->stripeClient->billingPortal->sessions->create([
            'customer' => $stripeCustomer->id,
            'return_url' => $request->return_url,
        ]);

        return JsonResource::make([
            'url' => $response->url,
        ]);
    }

    public function switchPlan(Request $request): JsonResource
    {
        $request->validate([
            'price_id' => ['required', 'string'],
        ]);

        /** @var User $user */
        $user = auth()->user();

        Gate::authorize('switchPlan', [$user, $request->input('price_id')]);

        $user->switchPlanUsingSubscriptionSchedule(
            priceId: $request->input('price_id')
        );

        return JsonResource::make([
            'message' => 'Subscription changed',
        ]);
    }

    public function cancelSwitchedPlan(Request $request): JsonResource
    {
        /** @var User $user */
        $user = auth()->user();

        Gate::authorize('cancelSwitchedPlan', $user);

        $user->releaseSubscriptionSchedule();

        return JsonResource::make([
            'message' => 'Subscription switch cancelled',
        ]);
    }
}
