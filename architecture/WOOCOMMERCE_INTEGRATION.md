# WooCommerce Integration for BilledHer

## Overview

This document outlines how the BilledHer platform integrates with WooCommerce to provide a unified customer portal experience while maintaining the flexibility to work with multiple payment processors and platforms.

## Integration Architecture

The integration follows a bidirectional synchronization pattern where WooCommerce serves as the primary customer-facing interface, while BilledHer handles the core billing logic, payment processing abstraction, and cross-platform entitlements.

### Components

1. **WooCommerce Connector Module**
   - Dedicated adapter in BilledHer that handles all WooCommerce-specific logic
   - Bidirectional sync of customer data, subscriptions, and orders
   - Mapping between WooCommerce products and BilledHer product catalog

2. **BilledHer WooCommerce Plugin**
   - WordPress plugin installed on WooCommerce sites
   - Acts as the client-side integration point
   - Provides hooks for BilledHer services
   - Extends WooCommerce's default behaviors

3. **SSO Integration**
   - Allows customers to use the same login across all platforms
   - WooCommerce becomes a federated identity provider or consumer
   - Profile data synchronization

4. **Subscription & Order Sync**
   - Maps WooCommerce subscription objects to BilledHer subscriptions
   - Handles subscription lifecycle events in both systems
   - Reconciles orders and payments

## Data Flow

### User Registration & Authentication
1. Customer registers on WooCommerce store
2. BilledHer plugin captures the registration
3. User identity is created/updated in BilledHer Identity Service
4. SSO tokens are generated for cross-platform authentication

### Purchase Flow
1. Customer makes a purchase on WooCommerce store
2. BilledHer plugin intercepts the checkout process
3. Order is created in WooCommerce
4. BilledHer Billing Engine processes the payment through appropriate payment adapter
5. On successful payment, BilledHer updates entitlements
6. Webhooks notify all connected platforms about new entitlements

### Subscription Management
1. Customer manages subscriptions through WooCommerce My Account page
2. Actions (cancel, pause, upgrade, downgrade) are captured by BilledHer plugin
3. BilledHer processes changes to subscription status
4. Updates are synchronized back to WooCommerce
5. Entitlement changes are propagated to all platforms

## WooCommerce as Customer Portal

### User Experience Benefits
- Familiar shopping cart experience for customers
- Professional checkout process
- Self-service account management
- Order history and subscription management

### Leveraging WooCommerce Features
- Product display and categorization
- Discount and coupon management
- Tax calculation and handling
- Shipping integration (for physical products)
- Email notifications
- Customer reviews and feedback

## Technical Implementation

### BilledHer WooCommerce Plugin

The plugin implements several key functionalities:

1. **Custom API Endpoints**
   - `billedher/v1/sync` - Synchronization endpoint
   - `billedher/v1/webhooks` - Webhook receiver
   - `billedher/v1/auth` - Authentication endpoints

2. **WooCommerce Hooks**
   - Intercepts user registration/login (`woocommerce_created_customer`, `woocommerce_login_credentials`)
   - Monitors checkout process (`woocommerce_checkout_order_processed`)
   - Watches subscription status changes (`woocommerce_subscription_status_updated`)

3. **Admin Interface Extensions**
   - BilledHer settings page in WooCommerce admin
   - Connection status and synchronization tools
   - Mapping interface for products and subscriptions

4. **Customer Account Extensions**
   - Enhanced "My Account" section
   - Cross-platform entitlement display
   - Access to services on other platforms

### WooCommerce Connector (BilledHer Side)

The connector handles:

1. **Data Mapping**
   - Maps WooCommerce customer data to BilledHer user schema
   - Translates between WooCommerce products and BilledHer product catalog
   - Converts between WooCommerce orders and BilledHer transactions

2. **Synchronization Logic**
   - Periodic reconciliation of data between systems
   - Conflict resolution strategies
   - Handling of retroactive changes

3. **Webhook Management**
   - Registers webhooks on WooCommerce sites
   - Processes incoming webhook events
   - Sends webhook events to WooCommerce

## Payment Processor Abstraction

A key advantage of this architecture is that WooCommerce sites don't need to directly integrate with payment processors. Instead:

1. **Payment Gateway Plugins**
   - BilledHer plugin registers custom payment gateways in WooCommerce
   - These gateways delegate actual processing to BilledHer payment adapters
   - Customer payment details are collected by WooCommerce but processed by BilledHer

2. **Processor Switching**
   - Changing payment processors requires no changes to WooCommerce configuration
   - BilledHer handles the routing to appropriate payment adapter
   - Transaction history and subscription continuity are maintained

3. **Multi-Processor Support**
   - Can route different transactions to different processors based on rules
   - Fallback processors can be configured
   - A/B testing of payment processors is possible

## Multi-Site Considerations

For WordPress/WooCommerce multisite installations:

1. **Central Configuration**
   - Single BilledHer connection for all sites
   - Site-specific settings where needed

2. **Shared Customer Database**
   - Users can login to any site with same credentials
   - Purchase history available across all sites

3. **Cross-Site Entitlements**
   - Purchases on one site can unlock features on another
   - Subscription bundles can span multiple sites

## Cryptocurrency & Alternative Payments

Integration of cryptocurrency and alternative payment methods:

1. **Custom Payment Gateways**
   - BilledHer plugin adds cryptocurrency payment options to WooCommerce checkout
   - Payments are processed through BilledHer's crypto adapters

2. **Contribution Credits**
   - Credit system exposed in WooCommerce as store credit
   - Credits can be applied at checkout
   - Credit balance displayed in customer account

## Reporting & Analytics Integration

1. **Enhanced WooCommerce Reports**
   - BilledHer analytics data exposed in WooCommerce reporting interface
   - Cross-platform metrics available to store administrators

2. **Data Warehouse Integration**
   - WooCommerce data exported to BilledHer analytics service
   - Combined with data from other platforms for unified reporting

## Implementation Phases

### Phase 1: Basic Integration
- User identity synchronization
- Simple product mapping
- Order processing through BilledHer

### Phase 2: Enhanced Functionality
- Full subscription management
- Multiple payment method support
- Improved admin interfaces

### Phase 3: Advanced Features
- Cryptocurrency payment gateways
- Contribution credit system
- Cross-platform bundles

### Phase 4: Enterprise Capabilities
- Multi-site architecture
- Advanced analytics
- High-volume optimization
