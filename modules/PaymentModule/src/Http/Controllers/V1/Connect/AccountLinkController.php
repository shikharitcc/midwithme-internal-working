<?php

namespace Appetiser\Payment\Http\Controllers\V1\Connect;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Stripe\AccountLink;

class AccountLinkController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Handle the incoming request.
     *
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $params = $request->validate([
            'return_url' => ['sometimes', 'string'],
            'type' => ['sometimes', 'string'],
            'collect' => ['sometimes', 'string'],
        ]);

        /** @var User */
        $user = request()->user();

        if ($user->hasStripeConnectId()) {
            $account = $user->stripeConnectId();
        } else {
            $account = $user->createOrGetStripeConnectAccount()->id;
        }

        $defaultParams = [
            'account' => $account,
            'refresh_url' => route('payment.account_link'),
            'return_url' => route('homepage'),
            'type' => 'account_onboarding',
        ];

        $result = AccountLink::create(array_merge($defaultParams, $params), config('cashier.stripe'));

        return JsonResource::make($result);
    }
}
