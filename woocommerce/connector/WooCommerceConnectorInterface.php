<?php
/**
 * WooCommerce Connector Interface
 *
 * Defines the contract for the WooCommerce Connector module in the BilledHer system.
 * This connector handles bidirectional synchronization between WooCommerce and BilledHer,
 * with specific optimizations for Canadian tax compliance and business structure flexibility.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\WooCommerce\Connector;

interface WooCommerceConnectorInterface
{
    /**
     * Initialize the connector with configuration
     *
     * @param array $config Configuration parameters for the connector
     * @return bool True if initialization is successful
     */
    public function initialize(array $config): bool;
    
    /**
     * Synchronize a WooCommerce user with BilledHer identity service
     *
     * @param int $wcUserId WooCommerce user ID
     * @param array $userData WooCommerce user data
     * @return array Synchronization result with BilledHer user ID
     */
    public function syncUser(int $wcUserId, array $userData): array;
    
    /**
     * Synchronize a WooCommerce product with BilledHer product catalog
     *
     * @param int $wcProductId WooCommerce product ID
     * @param array $productData WooCommerce product data
     * @param string $businessLine Optional business line for segmentation
     * @return array Synchronization result with BilledHer product ID
     */
    public function syncProduct(int $wcProductId, array $productData, string $businessLine = 'default'): array;
    
    /**
     * Process a WooCommerce order in BilledHer
     *
     * @param int $wcOrderId WooCommerce order ID
     * @param array $orderData WooCommerce order data
     * @return array Processing result with BilledHer transaction IDs
     */
    public function processOrder(int $wcOrderId, array $orderData): array;
    
    /**
     * Process a WooCommerce subscription in BilledHer
     *
     * @param int $wcSubscriptionId WooCommerce subscription ID
     * @param array $subscriptionData WooCommerce subscription data
     * @return array Processing result with BilledHer subscription ID
     */
    public function processSubscription(int $wcSubscriptionId, array $subscriptionData): array;
    
    /**
     * Update a BilledHer subscription based on WooCommerce subscription changes
     *
     * @param int $wcSubscriptionId WooCommerce subscription ID
     * @param string $status New subscription status
     * @param array $changes Changes to the subscription
     * @return bool Success status
     */
    public function updateSubscription(int $wcSubscriptionId, string $status, array $changes): bool;
    
    /**
     * Calculate taxes for a WooCommerce cart/order using BilledHer tax engine
     *
     * @param array $items Cart/order items
     * @param array $customerData Customer tax information including province
     * @param array $businessData Business entity data for tax calculation
     * @return array Tax calculation result with breakdown by tax type (GST/HST/PST/QST)
     */
    public function calculateTaxes(array $items, array $customerData, array $businessData): array;
    
    /**
     * Generate a tax-compliant invoice for a WooCommerce order
     *
     * @param int $wcOrderId WooCommerce order ID
     * @param array $options Invoice generation options
     * @return string URL to the generated invoice
     */
    public function generateInvoice(int $wcOrderId, array $options = []): string;
    
    /**
     * Verify entitlements for a WooCommerce user
     *
     * @param int $wcUserId WooCommerce user ID
     * @param string $featureId Feature identifier to check
     * @return bool True if user has entitlement
     */
    public function verifyEntitlement(int $wcUserId, string $featureId): bool;
    
    /**
     * Get all entitlements for a WooCommerce user
     *
     * @param int $wcUserId WooCommerce user ID
     * @return array List of user entitlements
     */
    public function getUserEntitlements(int $wcUserId): array;
    
    /**
     * Process a refund in BilledHer based on WooCommerce refund
     *
     * @param int $wcOrderId WooCommerce order ID
     * @param int $wcRefundId WooCommerce refund ID
     * @param array $refundData Refund details
     * @return array Refund processing result
     */
    public function processRefund(int $wcOrderId, int $wcRefundId, array $refundData): array;
    
    /**
     * Register webhooks on a WooCommerce site
     *
     * @param string $siteUrl WooCommerce site URL
     * @param string $apiKey WooCommerce API key
     * @param string $apiSecret WooCommerce API secret
     * @return array Registered webhook IDs
     */
    public function registerWebhooks(string $siteUrl, string $apiKey, string $apiSecret): array;
    
    /**
     * Process incoming webhook event from WooCommerce
     *
     * @param array $webhookData Webhook payload
     * @return bool Success status
     */
    public function processWebhook(array $webhookData): bool;
    
    /**
     * Apply business entity configuration to WooCommerce store
     *
     * @param array $entityConfig Business entity configuration
     * @param int $wcStoreId WooCommerce store ID
     * @return bool Success status
     */
    public function applyBusinessEntityConfig(array $entityConfig, int $wcStoreId): bool;
    
    /**
     * Configure transfer pricing rules for inter-entity sales
     *
     * @param array $transferPricingRules Transfer pricing rules
     * @param int $wcStoreId WooCommerce store ID
     * @return bool Success status
     */
    public function configureTransferPricing(array $transferPricingRules, int $wcStoreId): bool;
    
    /**
     * Map WooCommerce product categories to business lines
     *
     * @param array $categoryMapping Category to business line mapping
     * @param int $wcStoreId WooCommerce store ID
     * @return bool Success status
     */
    public function mapCategoriesToBusinessLines(array $categoryMapping, int $wcStoreId): bool;
    
    /**
     * Generate business performance reports by line of business
     *
     * @param int $wcStoreId WooCommerce store ID
     * @param string $businessLine Business line identifier
     * @param \DateTime $startDate Report start date
     * @param \DateTime $endDate Report end date
     * @return array Business performance metrics
     */
    public function generateBusinessLineReport(int $wcStoreId, string $businessLine, \DateTime $startDate, \DateTime $endDate): array;
    
    /**
     * Apply theme and branding to WooCommerce store
     *
     * @param int $wcStoreId WooCommerce store ID
     * @param string $themeId Theme identifier in brand asset repository
     * @return bool Success status
     */
    public function applyTheme(int $wcStoreId, string $themeId): bool;
}
