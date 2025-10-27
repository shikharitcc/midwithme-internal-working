# Payment Module

## What?

This module provides payment features to your baseplate-core application.
The payment module handles any stripe payment and payout transactions including stripe subscription.

## Prerequisites

* PHP 8.1
* baseplate-core (https://gitlab.com/appetiser/baseplate/backend/baseplate-core)


## Installation

1. Add the code below on ```lego-modules.json```
```json
{
    "name": "PaymentModule",
    "description": "Provides stripe cashier payments usage.",
    "repo": "git@gitlab.com:appetiser/baseplate/backend/payment-module.git",
    "doc": "https://gitlab.com/appetiser/baseplate/backend/payment-module/-/blob/main/readme.md"
}
```
2. Run: ```php artisan lego:install PaymentModule```
3. Run: ```php artisan migrate```
4. Run: ```php artisan cashier:webhook --url "https://your.domain/api/v1/stripe/webhook"``
5. Register ```StripeEventListener``` on ```app\Providers\EventServiceProvider.php```
```array
[
    WebhookReceived::class => [
        StripeEventListener::class
    ]
]
```
6. Add `Billable` trait on your User model.
```
use Laravel\Cashier\Billable;
 
class User extends Authenticatable
{
    use Billable;
}
```

## API Reference

### Add Card Payment Method
```http
    POST /auth/payment-methods
```
| Parameter | Type | Description                       |
| :--------- | :---- | :--------------------------------- |
| `source`    | `string` | **Required**. A token that is being returned from `Stripe.js` |

### Get List of Card Payment Methods
```http
    GET /auth/payment-methods
```

### Show Card Payment Method Details
```http
    GET /auth/payment-methods/{cardId}
```
| Parameter | Type | Description                       |
| :--------- | :---- | :--------------------------------- |
| `cardId` | `string` | **Required**. The card id that you get from the list of Payment Methods. |

### Delete Card Payment Method
```http
    DELETE /auth/payment-methods/{cardId}
```
| Parameter | Type | Description                       |
| :--------- | :---- | :--------------------------------- |
| `cardId` | `string` | **Required**. The card id that you get from the list of Payment Methods. |

## Subscription API (Stripe)

### Get Subscription Plans
```http
    GET /stripe/subscription/plans
```

### Show Specific Subscription Plan Details
```http
    GET /stripe/subscription/plans/{planId}
```
| Parameter | Type | Description                       |
| :--------- | :---- | :--------------------------------- |
| `planId` | `string` | **Required**. The id from the response of the List of Plans API Endpoint. |
   
### Subscribe A User
```http
    POST /stripe/subscription/subscribe
```
| Parameter | Type | Description                       |
| :--------- | :---- | :--------------------------------- |
| `customer_id` | `string` | **Required**. The customer id generated after adding a payment method. |
| `plan_id` | `string` | **Required**. The id from the response of the List of Plans API Endpoint. |

## Payout External Accounts API
### Create External Account
```http
    POST /auth/connect/external-accounts
```
| Parameter | Type | Description                       |
| :--------- | :---- | :--------------------------------- |
| `external_account` | `string` | **Required**. The external account token. |

### List All External Accounts
```http
    GET /auth/connect/external-accounts
```
### Delete External Accounts
```http
    DELETE /auth/connect/external-accounts/{externalAccountId}
```
| Parameter | Type | Description                       |
| :--------- | :---- | :--------------------------------- |
| `external_account` | `string` | **Required**. The external account token. |

### Update External Accounts
```http
    PUT /auth/connect/external-accounts/{externalAccountId}
```
| Parameter | Type | Description                       |
| :--------- | :---- | :--------------------------------- |
| `external_account` | `string` | **Required**. The external account token. |

# Under Development
## Payout Express (Stripe Connect Express)
### Express Accounts
### Generate Express OAuth
### Login Link
### Redirect to Payouts
### Redirect Refresh URL
### Get Payout Express Account
