<?php

namespace Appetiser\Payment\Services\Stripe;

use Appetiser\Payment\Services\Stripe\Dto\LinkAccountDTO;
use PhpParser\Node\Expr\Cast\Double;
use Stripe\StripeClient;
use Stripe\Transfer;

final class Account
{
    public function __construct(private StripeClient $stripeClient)
    {
        //
    }

    /**
     * Creates a new Stripe Express, Standard, Custom account for the user
     *
     * @link https://stripe.com/docs/api/accounts/create
     */
    public function create(string $type = 'standard'): \Stripe\Account
    {
        switch ($type) {
            case 'express':
                return $this->stripeClient->accounts->create([
                    'type' => $type,
                    'capabilities' => [
                        'card_payments' => ['requested' => true],
                    ],
                ]);
                break;
            case 'standard':
                return $this->stripeClient->accounts->create([
                    'type' => $type,
                ]);
                break;
        }
    }

    /**
     * Creates an AccountLink object that includes a
     * single-use Stripe URL that the platform
     * can redirect their user to in order
     * to take them through the
     * Connect Onboarding flow.
     *
     * @link https://stripe.com/docs/api/account_links/create
     */
    public function link(LinkAccountDTO $data, string $type = 'account_onboarding'): \Stripe\AccountLink
    {
        return $this->stripeClient->accountLinks->create([
            'account' => $data->accountId,
            'refresh_url' => $data->refreshUrl,
            'return_url' => $data->returnUrl,
            'type' => $type,
        ]);
    }

    /**
     * Retrieves the details of an existing account.
     *
     * @link https://stripe.com/docs/api/accounts/retrieve
     */
    public function retrieve(string $accountId): \Stripe\Account
    {
        return $this->stripeClient->accounts->retrieve($accountId);
    }

    /**
     * Creates a LoginLink object that includes
     * a single-use login link for an
     * Express account to access
     * their Stripe dashboard.
     *
     * @link https://stripe.com/docs/api/accounts/create_login_link
     */
    public function loginLink(string $accountId): \Stripe\LoginLink
    {
        return $this->stripeClient->accounts->createLoginLink($accountId);
    }

    /**
     * Add funds to your account balance
     * When you transfer funds, a statement descriptor appears on your banking statement for the transaction.
     * The default statement descriptor is Top-up.
     * You can customize the statement descriptor and internal description for the top-up.
     *
     * @link https://stripe.com/docs/connect/add-and-pay-out-guide?integration=with-code#with-code-create-top-up
     */
    public function topUp(Double $amount, string $currency, ?string $source = null, string $description = 'Top-up')
    {
        return $this->stripeClient->topups->create([
            'amount' => $amount,
            'currency' => $currency,
            'description' => $description,
            'source' => $source,
        ]);
    }

    /**
     * Send Funds from platform to connected accounts
     * You can transfer available funds to a connected account using this function
     *
     * @param  float  $amount  - The amount for the payout
     * @param  string  $currency  - currency for the payout
     * @param  string  $destination  - The connected stripe account id
     *
     * @link https://stripe.com/docs/connect/add-and-pay-out-guide?integration=with-code#with-code-pay-out-to-user
     */
    public function payOut(Double $amount, string $currency, string $destination)
    {
        $payOut = Transfer::create([
            'amount' => $amount,
            'currency' => $currency,
            'destination' => $destination,
        ]);

        return $payOut;
    }
}
