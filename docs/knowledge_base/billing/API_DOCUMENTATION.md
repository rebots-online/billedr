# BilledHer API Documentation

## Overview

The BilledHer API provides programmatic access to the billing platform's core functionality. This RESTful API allows developers to integrate billing capabilities into their applications, manage user entitlements, process payments, and access billing data.

## Base URL

All API requests should be made to:

```
https://api.billedher.com/v1
```

## Authentication

The API uses OAuth 2.0 for authentication. To authenticate API requests, include an Authorization header with a valid access token:

```
Authorization: Bearer YOUR_ACCESS_TOKEN
```

Tokens can be obtained through the OAuth 2.0 authorization flow or using API keys for server-to-server communication.

## Rate Limiting

The API enforces rate limits to ensure system stability. Current limits are:
- 100 requests per minute for standard endpoints
- 20 requests per minute for resource-intensive endpoints

Rate limit information is included in response headers:
- `X-RateLimit-Limit`: The maximum number of requests allowed in the current period
- `X-RateLimit-Remaining`: The number of requests remaining in the current period
- `X-RateLimit-Reset`: The time at which the current rate limit window resets, in UTC epoch seconds

## API Endpoints

### Customers

#### Create Customer

```
POST /customers
```

Creates a new customer record in the billing system.

**Request Body:**
```json
{
  "email": "customer@example.com",
  "name": "Customer Name",
  "external_id": "optional-external-id",
  "metadata": {
    "custom_field": "custom value"
  },
  "tax_information": {
    "tax_id": "optional-tax-id",
    "business_name": "optional-business-name",
    "tax_region": "CA"
  }
}
```

**Response:**
```json
{
  "id": "cust_12345",
  "email": "customer@example.com",
  "name": "Customer Name",
  "created_at": "2025-03-21T14:32:10Z",
  "external_id": "optional-external-id",
  "metadata": {
    "custom_field": "custom value"
  },
  "tax_information": {
    "tax_id": "optional-tax-id",
    "business_name": "optional-business-name",
    "tax_region": "CA",
    "tax_rates": {
      "gst": 5,
      "pst": 0,
      "hst": 13
    }
  }
}
```

#### Retrieve Customer

```
GET /customers/{customer_id}
```

Retrieves a customer's details.

**Response:**
```json
{
  "id": "cust_12345",
  "email": "customer@example.com",
  "name": "Customer Name",
  "created_at": "2025-03-21T14:32:10Z",
  "external_id": "optional-external-id",
  "metadata": {
    "custom_field": "custom value"
  },
  "tax_information": {
    "tax_id": "optional-tax-id",
    "business_name": "optional-business-name",
    "tax_region": "CA",
    "tax_rates": {
      "gst": 5,
      "pst": 0,
      "hst": 13
    }
  }
}
```

#### Update Customer

```
PATCH /customers/{customer_id}
```

Updates a customer's information.

**Request Body:**
```json
{
  "name": "Updated Customer Name",
  "metadata": {
    "new_field": "new value"
  }
}
```

**Response:**
```json
{
  "id": "cust_12345",
  "email": "customer@example.com",
  "name": "Updated Customer Name",
  "created_at": "2025-03-21T14:32:10Z",
  "updated_at": "2025-03-22T09:15:30Z",
  "external_id": "optional-external-id",
  "metadata": {
    "custom_field": "custom value",
    "new_field": "new value"
  },
  "tax_information": {
    "tax_id": "optional-tax-id",
    "business_name": "optional-business-name",
    "tax_region": "CA",
    "tax_rates": {
      "gst": 5,
      "pst": 0,
      "hst": 13
    }
  }
}
```

### Subscriptions

#### Create Subscription

```
POST /customers/{customer_id}/subscriptions
```

Creates a subscription for a customer.

**Request Body:**
```json
{
  "plan_id": "plan_premium_monthly",
  "trial_days": 14,
  "metadata": {
    "source": "website",
    "promotion": "SPRING2025"
  },
  "quantity": 3,
  "tax_rates": {
    "gst": 5,
    "pst": 7,
    "hst": 0
  },
  "billing_cycle": {
    "start_date": "2025-04-01"
  },
  "payment_method_id": "pm_12345",
  "auto_collection": true
}
```

**Response:**
```json
{
  "id": "sub_12345",
  "customer_id": "cust_12345",
  "plan_id": "plan_premium_monthly",
  "status": "active",
  "current_period_start": "2025-04-01T00:00:00Z",
  "current_period_end": "2025-05-01T00:00:00Z",
  "quantity": 3,
  "created_at": "2025-03-22T09:20:15Z",
  "metadata": {
    "source": "website",
    "promotion": "SPRING2025"
  },
  "trial_start": "2025-03-22T09:20:15Z",
  "trial_end": "2025-04-05T09:20:15Z",
  "tax_rates": {
    "gst": 5,
    "pst": 7,
    "hst": 0
  },
  "payment_method_id": "pm_12345",
  "auto_collection": true
}
```

#### Retrieve Subscription

```
GET /subscriptions/{subscription_id}
```

Retrieves the details of a subscription.

**Response:**
```json
{
  "id": "sub_12345",
  "customer_id": "cust_12345",
  "plan_id": "plan_premium_monthly",
  "status": "active",
  "current_period_start": "2025-04-01T00:00:00Z",
  "current_period_end": "2025-05-01T00:00:00Z",
  "quantity": 3,
  "created_at": "2025-03-22T09:20:15Z",
  "metadata": {
    "source": "website",
    "promotion": "SPRING2025"
  },
  "trial_start": "2025-03-22T09:20:15Z",
  "trial_end": "2025-04-05T09:20:15Z",
  "tax_rates": {
    "gst": 5,
    "pst": 7,
    "hst": 0
  },
  "payment_method_id": "pm_12345",
  "auto_collection": true
}
```

#### Update Subscription

```
PATCH /subscriptions/{subscription_id}
```

Updates a subscription.

**Request Body:**
```json
{
  "plan_id": "plan_premium_annual",
  "quantity": 5,
  "prorate": true
}
```

**Response:**
```json
{
  "id": "sub_12345",
  "customer_id": "cust_12345",
  "plan_id": "plan_premium_annual",
  "status": "active",
  "current_period_start": "2025-04-01T00:00:00Z",
  "current_period_end": "2026-04-01T00:00:00Z",
  "quantity": 5,
  "created_at": "2025-03-22T09:20:15Z",
  "updated_at": "2025-03-22T10:05:20Z",
  "metadata": {
    "source": "website",
    "promotion": "SPRING2025"
  },
  "tax_rates": {
    "gst": 5,
    "pst": 7,
    "hst": 0
  },
  "payment_method_id": "pm_12345",
  "auto_collection": true
}
```

#### Cancel Subscription

```
POST /subscriptions/{subscription_id}/cancel
```

Cancels a subscription.

**Request Body:**
```json
{
  "cancellation_reason": "switching_plans",
  "cancel_at_period_end": true
}
```

**Response:**
```json
{
  "id": "sub_12345",
  "customer_id": "cust_12345",
  "plan_id": "plan_premium_annual",
  "status": "active",
  "cancel_at_period_end": true,
  "canceled_at": "2025-03-22T10:15:30Z",
  "current_period_start": "2025-04-01T00:00:00Z",
  "current_period_end": "2026-04-01T00:00:00Z",
  "quantity": 5,
  "cancellation_reason": "switching_plans"
}
```

### Products & Plans

#### List Products

```
GET /products
```

Lists all products.

**Query Parameters:**
- `active` (boolean): Filter by active status
- `type` (string): Filter by product type
- `limit` (integer): Maximum number of products to return
- `offset` (integer): Pagination offset

**Response:**
```json
{
  "data": [
    {
      "id": "prod_analytics",
      "name": "Analytics Platform",
      "description": "Advanced analytics and reporting tools",
      "active": true,
      "created_at": "2025-01-10T08:30:00Z",
      "metadata": {
        "category": "business_intelligence"
      }
    },
    {
      "id": "prod_crm",
      "name": "CRM Suite",
      "description": "Customer relationship management system",
      "active": true,
      "created_at": "2025-01-15T11:45:00Z",
      "metadata": {
        "category": "sales"
      }
    }
  ],
  "pagination": {
    "total": 12,
    "limit": 10,
    "offset": 0,
    "has_more": true
  }
}
```

#### Create Product

```
POST /products
```

Creates a new product.

**Request Body:**
```json
{
  "id": "prod_inventory",
  "name": "Inventory Management",
  "description": "Comprehensive inventory tracking and management",
  "active": true,
  "metadata": {
    "category": "operations"
  }
}
```

**Response:**
```json
{
  "id": "prod_inventory",
  "name": "Inventory Management",
  "description": "Comprehensive inventory tracking and management",
  "active": true,
  "created_at": "2025-03-22T10:30:45Z",
  "metadata": {
    "category": "operations"
  }
}
```

#### List Plans

```
GET /products/{product_id}/plans
```

Lists all plans for a product.

**Response:**
```json
{
  "data": [
    {
      "id": "plan_inventory_basic",
      "product_id": "prod_inventory",
      "name": "Basic",
      "description": "Essential inventory management features",
      "billing_period": "month",
      "interval_count": 1,
      "trial_period_days": 14,
      "active": true,
      "prices": [
        {
          "id": "price_inventory_basic_cad",
          "currency": "CAD",
          "unit_amount": 2999,
          "billing_scheme": "per_unit"
        },
        {
          "id": "price_inventory_basic_usd",
          "currency": "USD",
          "unit_amount": 2499,
          "billing_scheme": "per_unit"
        }
      ]
    },
    {
      "id": "plan_inventory_premium",
      "product_id": "prod_inventory",
      "name": "Premium",
      "description": "Advanced inventory management with analytics",
      "billing_period": "month",
      "interval_count": 1,
      "trial_period_days": 14,
      "active": true,
      "prices": [
        {
          "id": "price_inventory_premium_cad",
          "currency": "CAD",
          "unit_amount": 5999,
          "billing_scheme": "per_unit"
        },
        {
          "id": "price_inventory_premium_usd",
          "currency": "USD",
          "unit_amount": 4999,
          "billing_scheme": "per_unit"
        }
      ]
    }
  ]
}
```

### Entitlements

#### Check Entitlements

```
GET /customers/{customer_id}/entitlements
```

Checks what features a customer is entitled to use.

**Query Parameters:**
- `feature_id` (string): Optional specific feature to check

**Response:**
```json
{
  "customer_id": "cust_12345",
  "entitlements": [
    {
      "feature_id": "analytics_dashboard",
      "entitled": true,
      "quantity": 5,
      "source": "subscription",
      "source_id": "sub_12345",
      "expires_at": "2026-04-01T00:00:00Z"
    },
    {
      "feature_id": "data_export",
      "entitled": true,
      "quantity": null,
      "source": "subscription",
      "source_id": "sub_12345",
      "expires_at": "2026-04-01T00:00:00Z"
    },
    {
      "feature_id": "ai_analysis",
      "entitled": false
    }
  ]
}
```

#### Grant Entitlement

```
POST /customers/{customer_id}/entitlements
```

Manually grants an entitlement to a customer.

**Request Body:**
```json
{
  "feature_id": "ai_analysis",
  "quantity": 10,
  "expires_at": "2025-06-30T00:00:00Z",
  "source": "manual",
  "source_reference": "promo_summer_2025",
  "metadata": {
    "granted_by": "admin_user_123",
    "reason": "customer feedback program"
  }
}
```

**Response:**
```json
{
  "id": "ent_12345",
  "customer_id": "cust_12345",
  "feature_id": "ai_analysis",
  "entitled": true,
  "quantity": 10,
  "source": "manual",
  "source_reference": "promo_summer_2025",
  "created_at": "2025-03-22T11:20:15Z",
  "expires_at": "2025-06-30T00:00:00Z",
  "metadata": {
    "granted_by": "admin_user_123",
    "reason": "customer feedback program"
  }
}
```

#### Revoke Entitlement

```
DELETE /customers/{customer_id}/entitlements/{entitlement_id}
```

Revokes a manually granted entitlement.

**Response:**
```json
{
  "id": "ent_12345",
  "customer_id": "cust_12345",
  "feature_id": "ai_analysis",
  "entitled": false,
  "revoked_at": "2025-03-22T12:10:45Z"
}
```

### Invoices

#### List Invoices

```
GET /customers/{customer_id}/invoices
```

Lists a customer's invoices.

**Query Parameters:**
- `status` (string): Filter by invoice status
- `limit` (integer): Maximum number of invoices to return
- `offset` (integer): Pagination offset

**Response:**
```json
{
  "data": [
    {
      "id": "inv_12345",
      "customer_id": "cust_12345",
      "subscription_id": "sub_12345",
      "status": "paid",
      "currency": "CAD",
      "amount_due": 6838,
      "amount_paid": 6838,
      "tax_amount": 839,
      "created_at": "2025-04-01T00:00:10Z",
      "paid_at": "2025-04-01T00:05:30Z",
      "period_start": "2025-04-01T00:00:00Z",
      "period_end": "2025-05-01T00:00:00Z",
      "line_items": [
        {
          "description": "Analytics Platform - Premium (Apr 1 - Apr 30, 2025)",
          "amount": 5999,
          "quantity": 1,
          "unit_amount": 5999,
          "tax_amount": 839,
          "period": {
            "start": "2025-04-01T00:00:00Z",
            "end": "2025-05-01T00:00:00Z"
          }
        }
      ],
      "taxes": [
        {
          "tax_type": "hst",
          "rate": 0.13,
          "amount": 839,
          "display_name": "HST",
          "tax_identification": "12345 6789 RT0001"
        }
      ]
    }
  ],
  "pagination": {
    "total": 3,
    "limit": 10,
    "offset": 0,
    "has_more": false
  }
}
```

#### Generate Invoice PDF

```
GET /invoices/{invoice_id}/pdf
```

Generates a PDF version of the invoice.

**Response:**
Binary PDF file with appropriate content-type headers.

### Webhooks

#### Register Webhook

```
POST /webhooks
```

Registers a new webhook endpoint to receive event notifications.

**Request Body:**
```json
{
  "url": "https://example.com/webhooks/billedher",
  "events": [
    "subscription.created",
    "subscription.updated",
    "invoice.payment_succeeded",
    "invoice.payment_failed"
  ],
  "description": "Production webhook endpoint",
  "secret": "whsec_12345678"
}
```

**Response:**
```json
{
  "id": "wh_12345",
  "url": "https://example.com/webhooks/billedher",
  "events": [
    "subscription.created",
    "subscription.updated",
    "invoice.payment_succeeded",
    "invoice.payment_failed"
  ],
  "description": "Production webhook endpoint",
  "created_at": "2025-03-22T13:05:10Z",
  "secret": "whsec_12345678"
}
```

## Webhook Events

BilledHer sends webhook events for important system occurrences. Each webhook payload includes:

```json
{
  "id": "evt_12345",
  "type": "subscription.created",
  "created_at": "2025-03-22T14:15:30Z",
  "data": {
    "object": {
      // The full object data relevant to the event
    }
  }
}
```

### Event Types

| Event Type | Description |
|------------|-------------|
| `customer.created` | A new customer was created |
| `customer.updated` | A customer's information was updated |
| `subscription.created` | A new subscription was created |
| `subscription.updated` | A subscription was updated |
| `subscription.canceled` | A subscription was canceled |
| `subscription.renewed` | A subscription renewed for a new period |
| `invoice.created` | A new invoice was created |
| `invoice.payment_succeeded` | An invoice payment succeeded |
| `invoice.payment_failed` | An invoice payment failed |
| `entitlement.granted` | An entitlement was granted to a customer |
| `entitlement.revoked` | An entitlement was revoked from a customer |
| `entitlement.expired` | An entitlement expired naturally |

## Error Handling

The API uses standard HTTP status codes to indicate the success or failure of requests:

- `200 OK`: The request was successful
- `201 Created`: A new resource was successfully created
- `400 Bad Request`: The request was invalid
- `401 Unauthorized`: Authentication failed
- `403 Forbidden`: The authenticated user doesn't have permission
- `404 Not Found`: The requested resource doesn't exist
- `409 Conflict`: The request conflicts with the current state
- `422 Unprocessable Entity`: The request was well-formed but has semantic errors
- `429 Too Many Requests`: Rate limit exceeded
- `500 Internal Server Error`: An error occurred on the server

Error responses follow this format:

```json
{
  "error": {
    "code": "resource_not_found",
    "message": "The requested subscription could not be found",
    "request_id": "req_12345"
  }
}
```

## Pagination

List endpoints support pagination through `limit` and `offset` parameters:

- `limit`: Number of items to return (default: 10, max: 100)
- `offset`: Number of items to skip (default: 0)

Pagination metadata is included in responses:

```json
{
  "data": [...],
  "pagination": {
    "total": 45,
    "limit": 10,
    "offset": 20,
    "has_more": true
  }
}
```

## Versioning

The API uses a date-based versioning scheme. The current version is accessible at `/v1`. When we make backwards-incompatible changes, we'll release a new version while maintaining the old ones for a deprecation period.

[Timestamp: 2025-03-22 00h51 EST]
Copyright (C)2025 Robin L. M. Cheung, MBA. All rights reserved.
