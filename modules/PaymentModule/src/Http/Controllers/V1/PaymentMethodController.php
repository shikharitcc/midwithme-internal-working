<?php

namespace Appetiser\Payment\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use Appetiser\Auth\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Laravel\Cashier\PaymentMethod;
use Stripe\PaymentMethod as StripePaymentMethod;

class PaymentMethodController extends Controller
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        /** @var User */
        $user = $request->user();

        $collection = $user->paymentMethods();

        /** @var StripePaymentMethod */
        $defaultPaymentMethod = $user->defaultPaymentMethod();

        /**
         * We are going to map the data to easily identify which is the a default payment method.
         */
        $paymentMethods = $collection->map(function (PaymentMethod $paymentMethod) use ($defaultPaymentMethod) {
            $stripePaymentMethod = $paymentMethod->asStripePaymentMethod();

            if ($defaultPaymentMethod) {
                $stripePaymentMethod->is_default = ($defaultPaymentMethod->id === $stripePaymentMethod->id);
            } else {
                $stripePaymentMethod->is_default = false;
            }

            return $stripePaymentMethod;
        });

        return JsonResource::collection($paymentMethods);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'source' => ['required', 'string'],
        ]);

        /** @var User */
        $user = $request->user();

        if (! $user->stripe_id) {
            $user->createAsStripeCustomer();
        }

        $paymentMethod = StripePaymentMethod::create([
            'type' => 'card',
            'card' => [
                'token' => $request->input('source'),
            ],
        ], config('cashier.stripe'));

        $paymentMethodExists = $user->paymentMethods()->contains(
            fn ($matchingPaymentMethod) => $matchingPaymentMethod->card->fingerprint == $paymentMethod->card->fingerprint
        );

        throw_if($paymentMethodExists, ValidationException::withMessages(['Card already exists.']));

        $user->addPaymentMethod($paymentMethod);

        return JsonResource::make($paymentMethod);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        /** @var User */
        $user = $request->user();

        /** @var PaymentMethod */
        $paymentMethod = $user->findPaymentMethod($id);

        return JsonResource::make(optional($paymentMethod)->asStripePaymentMethod());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        /** @var User */
        $user = $request->user();

        /** @var PaymentMethod */
        $paymentMethod = $user->findPaymentMethod($id);

        $paymentMethod->delete();

        return response()->json([], Response::HTTP_OK);
    }

    /**
     * Handle request of marking a card as default.
     *
     * @param [type] $id
     * @return void
     */
    public function markAsDefault(Request $request, $id)
    {
        /** @var User */
        $user = $request->user();

        $user->updateDefaultPaymentMethod($id);

        return response()->json([], Response::HTTP_OK);
    }
}
