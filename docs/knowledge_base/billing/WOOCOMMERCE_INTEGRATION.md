# WooCommerce Integration

## Overview

The WooCommerce integration is a critical component of the BilledHer billing platform, serving as the primary customer-facing portal for subscription management, product catalog display, and payment processing. This document details the integration architecture, data flows, and implementation details.

## Architecture

The integration follows a bidirectional connector pattern, with components on both the BilledHer platform and the WooCommerce site.

```mermaid
graph TB
    subgraph "BilledHer Platform"
        BE[Core Billing Engine]
        WCM[WooCommerce Connector Module]
        UIS[User Identity Service]
        PCS[Product Catalog Service]
        PEE[Permission & Entitlement Engine]
    end
    
    subgraph "WordPress Site"
        WC[WooCommerce]
        BHP[BilledHer Plugin]
        WPU[WordPress Users]
        WPS[WooCommerce Subscriptions]
        WPP[WooCommerce Products]
    end
    
    BE <--> WCM
    WCM <--> BHP
    UIS <--> WCM
    PCS <--> WCM
    PEE <--> WCM
    
    BHP <--> WC
    BHP <--> WPU
    BHP <--> WPS
    BHP <--> WPP
```

### Components

1. **WooCommerce Connector Module (BilledHer-side)**
   - Manages communication with WooCommerce sites
   - Handles data synchronization between platforms
   - Translates between BilledHer and WooCommerce data models
   - Implements security and authentication mechanisms

2. **BilledHer Plugin (WordPress-side)**
   - Integrates with WooCommerce hooks and filters
   - Provides admin configuration interface
   - Handles user session and authentication
   - Extends WooCommerce functionality for subscription management
   - Implements BilledHer-specific checkout flows

## Data Synchronization

### User Identity Mapping

The system maintains a bidirectional mapping between BilledHer users and WordPress users:

```mermaid
sequenceDiagram
    participant BilledHer
    participant Connector
    participant WordPress
    
    Note over BilledHer,WordPress: New User Registration in WooCommerce
    WordPress->>Connector: User Registration Event
    Connector->>BilledHer: Create Customer Request
    BilledHer->>Connector: Customer Created (ID: cust_123)
    Connector->>WordPress: Store BilledHer ID in User Meta
    
    Note over BilledHer,WordPress: User Login with Existing Account
    WordPress->>Connector: User Login Event
    Connector->>BilledHer: Validate Customer
    BilledHer->>Connector: Customer Validation Result
    Connector->>WordPress: Update User Session with Entitlements
```

User identity is synchronized in real-time to ensure consistent access across platforms.

### Product Catalog Synchronization

Products and subscriptions are defined in BilledHer and synchronized to WooCommerce:

```mermaid
sequenceDiagram
    participant BilledHer
    participant Connector
    participant WooCommerce
    
    Note over BilledHer,WooCommerce: Product Definition
    BilledHer->>Connector: New/Updated Product
    Connector->>WooCommerce: Create/Update WC Product
    WooCommerce->>Connector: Product Created/Updated
    Connector->>BilledHer: Update External Reference
    
    Note over BilledHer,WooCommerce: Price Update
    BilledHer->>Connector: Price Change Event
    Connector->>WooCommerce: Update Product Prices
    WooCommerce->>Connector: Price Update Confirmation
```

The synchronization process handles:
- Product details (name, description, images)
- Pricing (regular, sale, tax configuration)
- Subscription terms (billing period, trial period)
- Product categories and tags
- Feature availability

### Order Processing

WooCommerce orders are processed through BilledHer to ensure consistent billing and entitlement management:

```mermaid
sequenceDiagram
    participant Customer
    participant WooCommerce
    participant Plugin
    participant BilledHer
    
    Customer->>WooCommerce: Place Order
    WooCommerce->>Plugin: Order Created Hook
    Plugin->>BilledHer: Process Order
    BilledHer->>BilledHer: Apply Tax Rules
    BilledHer->>BilledHer: Process Payment
    BilledHer->>BilledHer: Create Subscription
    BilledHer->>BilledHer: Grant Entitlements
    BilledHer->>Plugin: Order Processed
    Plugin->>WooCommerce: Update Order Status
    WooCommerce->>Customer: Order Confirmation
```

## Single Sign-On Implementation

The BilledHer platform provides SSO capabilities for seamless user experience across multiple WordPress sites:

```mermaid
sequenceDiagram
    participant User
    participant Site1 as "WooCommerce Site 1"
    participant Site2 as "WooCommerce Site 2"
    participant BilledHer
    
    User->>Site1: Login
    Site1->>BilledHer: Authentication Request
    BilledHer->>Site1: Authentication Token
    Site1->>User: Set SSO Cookie
    
    User->>Site2: Visit
    Site2->>BilledHer: Validate SSO Cookie
    BilledHer->>Site2: User Identity Confirmation
    Site2->>User: Automatic Login
```

## WooCommerce Plugin Implementation

### Admin Configuration

The BilledHer WooCommerce plugin provides extensive configuration options:

1. **API Connection**
   - API key management
   - Connection status monitoring
   - Synchronization settings

2. **Product Display**
   - Product mapping configuration
   - Custom field display options
   - Pricing display options

3. **Checkout Flow**
   - Payment gateway selection
   - Checkout field customization
   - Order confirmation templates

4. **Subscription Management**
   - Subscription status display options
   - Renewal notification settings
   - Cancellation flow configuration

### Hooks and Filters

The plugin implements and leverages various WooCommerce hooks:

```php
// Product synchronization
add_action('billedher_product_sync', 'sync_products_from_billedher', 10, 2);
add_filter('woocommerce_product_get_price', 'billedher_modify_product_price', 10, 2);

// User management
add_action('user_register', 'billedher_create_customer', 10, 1);
add_action('wp_login', 'billedher_sync_user_session', 10, 2);

// Order processing
add_action('woocommerce_checkout_order_processed', 'billedher_process_order', 10, 3);
add_action('woocommerce_order_status_changed', 'billedher_update_order_status', 10, 4);

// Subscription handling
add_action('woocommerce_subscription_status_updated', 'billedher_sync_subscription', 10, 3);
add_filter('woocommerce_subscriptions_product_price', 'billedher_get_subscription_price', 10, 2);
```

## Theming and Brand Consistency

The integration includes a theming framework to ensure consistent branding across all touchpoints:

1. **Brand Asset Repository Integration**
   - Centralized storage of logos, images, and design elements
   - Version-controlled assets with caching
   - Automatic updates when brand assets change

2. **Theme Configuration System**
   - Color palette synchronization
   - Typography settings
   - Component styling
   - Responsive design elements

3. **White-Labeling Capabilities**
   - Client-specific branding options
   - Custom domain support
   - Email template customization

## Security Considerations

The WooCommerce integration implements multiple security measures:

1. **API Security**
   - OAuth 2.0 authentication
   - Mutual TLS for server-to-server communication
   - Rate limiting and request validation
   - IP whitelisting options

2. **Data Protection**
   - PCI-DSS compliant payment processing
   - Data encryption for sensitive information
   - Minimized data transfer between systems
   - Proper handling of personal information

3. **Audit Logging**
   - Comprehensive logging of all operations
   - User activity tracking
   - Security event monitoring
   - Compliance documentation

## Implementation Details

### Database Schema Extensions

The plugin extends the WordPress database with several custom tables:

1. **billedher_product_mapping**
   - Maps BilledHer product IDs to WooCommerce product IDs
   - Stores synchronization status and metadata

2. **billedher_user_mapping**
   - Maps WordPress user IDs to BilledHer customer IDs
   - Stores authentication tokens and session data

3. **billedher_order_processing**
   - Tracks order processing status and history
   - Stores transaction IDs and payment details

### API Client Implementation

The plugin includes a comprehensive API client for communication with BilledHer:

```php
class BilledHerAPIClient {
    // Core API methods
    public function authenticate();
    public function getCustomer($customerId);
    public function createCustomer($userData);
    public function getProduct($productId);
    public function getEntitlements($customerId);
    public function createSubscription($customerId, $planId, $metadata);
    
    // Webhook handling
    public function registerWebhooks();
    public function validateWebhookSignature($payload, $signature);
    
    // Utility methods
    public function handleApiError($response);
    public function buildRequestHeaders();
}
```

## Deployment and Maintenance

### Initial Setup

The initial integration process follows these steps:

1. Install and configure BilledHer WooCommerce plugin
2. Generate and configure API credentials
3. Initial product catalog synchronization
4. User identity mapping for existing users
5. Testing of checkout and subscription flows

### Ongoing Operations

The integration requires ongoing maintenance:

1. Regular synchronization health checks
2. Plugin updates as new features are released
3. Monitoring of error logs and failed synchronizations
4. Performance optimization as user base grows

### Troubleshooting

Common issues and their solutions:

1. **Synchronization Failures**
   - Check API connectivity
   - Verify webhook delivery
   - Review error logs for specific failure reasons

2. **User Identity Issues**
   - Manually repair user mappings
   - Re-synchronize specific users
   - Check for duplicated user accounts

3. **Payment Processing Errors**
   - Verify payment gateway configuration
   - Check tax calculation settings
   - Review order processing logs

[Timestamp: 2025-03-22 00h55 EST]
Copyright (C)2025 Robin L. M. Cheung, MBA. All rights reserved.
