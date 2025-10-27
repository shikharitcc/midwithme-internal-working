<?php

namespace Appetiser\Payment\Http\Controllers\V1\Connect;

use App\Http\Controllers\Controller;
use Appetiser\Auth\Models\User;
use Appetiser\Payment\Enums\StripeAccountStatus;
use Appetiser\Payment\Http\Requests\PayoutRequest;
use Appetiser\Payment\Http\Requests\TopUpRequest;
use Appetiser\Payment\Services\Stripe\Account as StripeAccountService;
use Appetiser\Payment\Services\Stripe\Dto\LinkAccountDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class StripeConnectController extends Controller
{
    private $connectService;

    public function __construct(StripeAccountService $connectService)
    {
        $this->connectService = $connectService;
    }

    public function create(Request $request)
    {
        $user = $request->user();
        try {
            $account = $this->getUserStripeAccount($user, $request->type);
            $link = $this->linkUserStripeAccount($account);
        } catch (\Exception $e) {
            return $this->respondWithError('AccountCreationFailed', 401, $e->getMessage());
        }

        return response()->json(['data' => $link]);
    }

    private function getUserStripeAccount(User $user, string $type)
    {
        $stripeAccount = app(StripeAccountService::class)->create($type);

        $user->update([
            'stripe_connect_id' => $stripeAccount->id,
            'stripe_connect_status' => StripeAccountStatus::PENDING,
        ]);

        return $user;
    }

    private function linkUserStripeAccount($user)
    {
        $refreshUrl = URL::signedRoute('payment.stripe.account.refresh', [
            'account_id' => $user->stripe_connect_id,
        ]);

        $returnUrl = URL::signedRoute('payment.stripe.account.return', [
            'account_id' => $user->stripe_connect_id,
        ]);

        return app(StripeAccountService::class)->link(
            LinkAccountDTO::create(
                accountId: $user->stripe_connect_id,
                refreshUrl: $refreshUrl,
                returnUrl: $returnUrl
            )
        );
    }

    public function handleReturn(Request $request, StripeAccountService $stripeAccountService)
    {
        $accountId = $request->get('account_id');

        $stripeAccountDetails = $stripeAccountService->retrieve($accountId);
        $stripeAccount = User::where('stripe_connect_id', $accountId)->first();

        if (
            $stripeAccount && $stripeAccountDetails->details_submitted
            && $stripeAccountDetails->charges_enabled
            && $stripeAccountDetails->payouts_enabled
        ) {
            $stripeAccount->update([
                'charges_enabled' => true,
                'payouts_enabled' => true,
                'stripe_connect_status' => StripeAccountStatus::ACTIVE,
            ]);
        }

        return redirect(config('app.connect.web_app_url').config('app.connect.redirect_url'));
    }

    public function handleRefresh(Request $request)
    {
        $accountId = $request->get('account_id');
        // the route name specified on the /routes/web.php for the /refresh route
        $refreshUrl = URL::signedRoute('stripe.account.refresh', [
            'account_id' => $accountId,
        ]);
        // the route name specified on the /routes/web.php for the /return route
        $returnUrl = URL::signedRoute('stripe.account.return', [
            'account_id' => $accountId,
        ]);

        $link = app(StripeAccountService::class)->link(
            LinkAccountDTO::create(
                accountId: $accountId,
                refreshUrl: $refreshUrl,
                returnUrl: $returnUrl
            )
        );

        return redirect($link->url);
    }

    public function login(Request $request, StripeAccountService $stripeAccountService)
    {
        $accountId = $request->get('account_id');

        $link = $stripeAccountService->loginLink($accountId);

        return redirect($link->url);
    }

    /**
     * Top-up to your platforms bank account
     */
    public function topup(TopUpRequest $request, StripeAccountService $stripeAccountService)
    {
        $topUpResponse = $stripeAccountService->topUp(
            $request->amount,
            $request->currency,
            $request->source,
            $request->description);

        return response()->json(['data' => $topUpResponse]);
    }

    /**
     * Pay/Transfer amount to a connected account
     */
    public function payout(PayoutRequest $request, StripeAccountService $stripeAccountService)
    {
        $payOutResponse = $stripeAccountService->payOut(
            $request->amount,
            $request->currency,
            $request->connected_account_id);

        return response()->json(['data' => $payOutResponse]);
    }
}
