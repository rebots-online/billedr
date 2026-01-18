# BilledHer: Unified Billing Platform

## Introduction

BilledHer is a comprehensive billing platform designed to abstract payment processing complexities, centralize user management, and provide consistent billing services across multiple SaaS products. The system serves as a central hub for all billing operations, with WooCommerce serving as the primary customer portal interface.

This knowledge base documents the architecture, design patterns, implementation details, and integration points of the BilledHer platform.

## Core Value Proposition

BilledHer solves several critical challenges for multi-product SaaS businesses:

1. **Payment Processor Independence**: Easily switch between payment processors without code changes or customer disruption
2. **Unified Customer Experience**: Provide a consistent billing interface regardless of the product or service
3. **Centralized User Management**: Manage customer accounts, entitlements, and billing information in one place
4. **Cross-Platform Entitlements**: Purchase on one platform, use across many connected platforms
5. **Canadian Business Optimization**: Built-in support for Canadian tax requirements and business structures
6. **Flexible Licensing Models**: Support for subscription, perpetual, and hybrid licensing approaches
7. **Alternative Payment Methods**: Accept traditional payments, cryptocurrency, and contribution credits

## High-Level Architecture

BilledHer employs a microservices architecture with the following key components:

```mermaid
graph TD
    Client[Client Platforms] ---> API[BilledHer API Layer]
    API ---> BE[Core Billing Engine]
    BE ---> PGM[Payment Gateway Manager]
    BE ---> UIS[User Identity Service]
    BE ---> PCS[Product Catalog Service] 
    BE ---> PEE[Permission & Entitlement Engine]
    BE ---> TXM[Tax Management System]
    BE ---> TPM[Transfer Pricing Module]
    PGM ---> PG1[Payment Gateway 1]
    PGM ---> PG2[Payment Gateway 2]
    PGM ---> PG3[Crypto Gateway]
```

Each component is designed to be:
- **Independent**: Can be developed, tested, and deployed separately
- **Replaceable**: Any component can be swapped for an alternative implementation
- **Scalable**: Can scale horizontally to handle increased load
- **Resilient**: Continues functioning despite partial system failures

## System Boundaries and Integration Points

The BilledHer platform integrates with various systems:

1. **WooCommerce**: Primary customer-facing portal for managing subscriptions and viewing billing history
2. **SaaS Products**: Various products that provide services based on BilledHer entitlements
3. **Payment Processors**: External payment processing services (Stripe, PayPal, etc.)
4. **Tax Services**: For tax rate determination and compliance
5. **Authentication Providers**: For federated identity (optional)

## Data Flow Overview

The general flow of data through the system follows these patterns:

### New Purchase Flow

```mermaid
sequenceDiagram
    Customer->>WooCommerce: Selects product/plan
    WooCommerce->>BilledHer API: Create checkout session
    BilledHer API->>Product Catalog: Validate product/plan
    Product Catalog->>BilledHer API: Product details
    BilledHer API->>Tax Manager: Calculate applicable taxes
    Tax Manager->>BilledHer API: Tax calculation
    BilledHer API->>WooCommerce: Complete checkout information
    Customer->>WooCommerce: Complete payment
    WooCommerce->>BilledHer API: Process payment
    BilledHer API->>Payment Gateway: Process transaction
    Payment Gateway->>BilledHer API: Payment result
    BilledHer API->>Billing Engine: Create subscription/license
    Billing Engine->>Entitlement Engine: Grant entitlements
    BilledHer API->>WooCommerce: Confirmation
    WooCommerce->>Customer: Receipt/confirmation
```

### Entitlement Verification Flow

```mermaid
sequenceDiagram
    SaaS Product->>BilledHer API: Check user entitlements
    BilledHer API->>Identity Service: Validate user
    Identity Service->>BilledHer API: User validation
    BilledHer API->>Entitlement Engine: Get user entitlements
    Entitlement Engine->>BilledHer API: Entitlement details
    BilledHer API->>SaaS Product: Entitlement response
    SaaS Product->>Customer: Access granted/denied
```

## Key Technology Decisions

| Component | Technology Choice |
|-----------|-------------------|
| Core API Layer | Node.js with Express |
| Database | PostgreSQL for transactional data |
| Identity Service | OAuth 2.0 / OpenID Connect |
| Cache Layer | Redis |
| Message Queue | RabbitMQ |
| Search | Elasticsearch |
| API Layer | RESTful API + GraphQL |

## Compliance and Security

BilledHer is designed with security and compliance as core principles:

1. **PCI Compliance**: Payment card information is never stored directly; all processing is delegated to PCI-compliant processors
2. **Data Protection**: Personal information is encrypted at rest and in transit
3. **Audit Trails**: Comprehensive logging of all billing activities
4. **Canadian Tax Compliance**: Built-in support for HST/GST/PST/QST requirements
5. **Transfer Pricing Documentation**: Automated documentation for inter-entity transactions

Copyright (C)2025 Robin L. M. Cheung, MBA. All rights reserved.
