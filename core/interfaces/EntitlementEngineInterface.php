<?php
/**
 * Entitlement Engine Interface
 *
 * Defines the contract for the Permission & Entitlement Engine in the BilledHer system.
 * This engine controls feature access across platforms based on user subscriptions and purchases.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\Core\Interfaces;

interface EntitlementEngineInterface
{
    /**
     * Create a new entitlement for a user
     *
     * @param string $userId User identifier
     * @param string $featureId Feature identifier
     * @param string $source Source of entitlement (subscription, purchase, etc.)
     * @param string $sourceId ID of the source (subscription ID, order ID, etc.)
     * @param int|null $quantity Quantity of the entitlement (e.g., number of seats)
     * @param \DateTime|null $expiresAt Expiration date (null for perpetual)
     * @param array $metadata Additional entitlement metadata
     * @return string Created entitlement ID
     */
    public function createEntitlement(
        string $userId, 
        string $featureId, 
        string $source, 
        string $sourceId, 
        ?int $quantity = null, 
        ?\DateTime $expiresAt = null, 
        array $metadata = []
    ): string;
    
    /**
     * Update an existing entitlement
     *
     * @param string $entitlementId Entitlement identifier
     * @param array $updateData Updates to apply
     * @return bool Success status
     */
    public function updateEntitlement(string $entitlementId, array $updateData): bool;
    
    /**
     * Revoke an entitlement
     *
     * @param string $entitlementId Entitlement identifier
     * @param string $reason Reason for revocation
     * @return bool Success status
     */
    public function revokeEntitlement(string $entitlementId, string $reason): bool;
    
    /**
     * Check if a user has a specific entitlement
     *
     * @param string $userId User identifier
     * @param string $featureId Feature identifier
     * @param array $context Additional context for evaluation
     * @return bool True if entitled
     */
    public function hasEntitlement(string $userId, string $featureId, array $context = []): bool;
    
    /**
     * Get entitlement details
     *
     * @param string $userId User identifier
     * @param string $featureId Feature identifier
     * @return array|null Entitlement details or null if not entitled
     */
    public function getEntitlementDetails(string $userId, string $featureId): ?array;
    
    /**
     * Get all entitlements for a user
     *
     * @param string $userId User identifier
     * @param bool $includeExpired Whether to include expired entitlements
     * @return array List of user entitlements
     */
    public function getUserEntitlements(string $userId, bool $includeExpired = false): array;
    
    /**
     * Get all users with a specific entitlement
     *
     * @param string $featureId Feature identifier
     * @param bool $activeOnly Whether to include only active entitlements
     * @return array List of entitled users
     */
    public function getUsersWithEntitlement(string $featureId, bool $activeOnly = true): array;
    
    /**
     * Create entitlements based on a subscription
     *
     * @param string $userId User identifier
     * @param string $subscriptionId Subscription identifier
     * @param string $planId Plan identifier
     * @return array Created entitlement IDs
     */
    public function createEntitlementsFromSubscription(string $userId, string $subscriptionId, string $planId): array;
    
    /**
     * Create entitlements based on a one-time purchase
     *
     * @param string $userId User identifier
     * @param string $orderId Order identifier
     * @param array $productIds Product identifiers
     * @return array Created entitlement IDs
     */
    public function createEntitlementsFromPurchase(string $userId, string $orderId, array $productIds): array;
    
    /**
     * Update entitlements when a subscription changes
     *
     * @param string $subscriptionId Subscription identifier
     * @param string $status New subscription status
     * @return bool Success status
     */
    public function updateEntitlementsFromSubscriptionChange(string $subscriptionId, string $status): bool;
    
    /**
     * Consume usage-based entitlement
     *
     * @param string $userId User identifier
     * @param string $featureId Feature identifier
     * @param int $quantity Quantity to consume
     * @return bool Success status
     */
    public function consumeUsage(string $userId, string $featureId, int $quantity): bool;
    
    /**
     * Get remaining usage for a usage-based entitlement
     *
     * @param string $userId User identifier
     * @param string $featureId Feature identifier
     * @return int|null Remaining usage or null if not applicable
     */
    public function getRemainingUsage(string $userId, string $featureId): ?int;
    
    /**
     * Generate a license key for an entitlement
     *
     * @param string $entitlementId Entitlement identifier
     * @param array $options License generation options
     * @return string Generated license key
     */
    public function generateLicenseKey(string $entitlementId, array $options = []): string;
    
    /**
     * Validate a license key
     *
     * @param string $licenseKey License key to validate
     * @return array|false Entitlement details if valid or false if invalid
     */
    public function validateLicenseKey(string $licenseKey): array|false;
}
