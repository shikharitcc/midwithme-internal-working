<?php

namespace Appetiser\Auth\Policies;

use Appetiser\Admin\Models\Admin;
use Appetiser\Auth\Enums\Permission;
use Appetiser\Auth\Enums\Role;
use Appetiser\Auth\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    use HandlesAuthorization;

    public function before(User|Admin $user, $ability): ?bool
    {
        if ($user->hasRole(Role::ADMIN) || $user instanceof Admin) {
            return true;
        }

        return null;
    }

    public function viewAny(User|Admin $user): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user->hasPermissionTo(Permission::VIEW_USERS);
    }

    public function update(User|Admin $user, User $model): bool
    {
        return $user->getKey() === $model->getKey();
    }

    public function view(User|Admin $user, User $model): bool
    {
        return true;
    }

    public function delete(User|Admin $user, User $model): bool
    {
        return false;
    }

    public function subscribe(User $user): Response
    {
        if (! $user->isStudentMidwife()) {
            return Response::deny('Only student midwife can subscribe.');
        }

        if ($user->subscribed()) {
            return Response::deny('You already have an existing subscription.');
        }

        return Response::allow();
    }

    public function switchPlan(User $user, User $secondParamUser, string $stripePriceId): Response
    {
        $hasExistingActiveSubscription = $user->activeSubscriptions()
            ->where('stripe_price', $stripePriceId)
            ->exists();

        if (! $user->isStudentMidwife()) {
            return Response::deny('Only student midwife can switch subscription.');
        }

        if (! $user->subscribed()) {
            return Response::deny('You don\'t have an active subscription yet.');
        }

        if ($hasExistingActiveSubscription) {
            return Response::deny('You already have an existing subscription for this plan.');
        }

        return Response::allow();
    }

    public function cancelSwitchedPlan(User $user): Response
    {
        $subscription = $user->subscription('default');

        if (blank($subscription->stripe_subscription_schedule_id)) {
            return Response::deny('You don\'t have any subscription schedule to cancel.');
        }

        return Response::allow();
    }

    public function payIncompleteSubscription(User $user): Response
    {
        $subscription = $user->subscription('default');

        if (! $subscription) {
            return Response::deny('You don\'t have a subscription yet.');
        }

        if (! $subscription->incomplete()) {
            return Response::deny('You don\'t have a subscription that is incomplete.');
        }

        return Response::allow();
    }

    public function cancelIncompleteSubscription(User $user): Response
    {
        $subscription = $user->subscription('default');

        if (! $subscription) {
            return Response::deny('You don\'t have a subscription yet.');
        }

        if (! $subscription->incomplete()) {
            return Response::deny('You don\'t have a subscription that is incomplete.');
        }

        return Response::allow();
    }
}
