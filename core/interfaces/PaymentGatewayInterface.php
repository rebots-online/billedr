<?php
/**
 * Payment Gateway Interface
 *
 * Defines the contract for all payment gateway adapters in the BilledHer system.
 * This ensures consistent interaction with different payment processors.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\Core\Interfaces;

interface PaymentGatewayInterface
{
    /**
     * Initialize the payment gateway with configuration
     *
     * @param array $config Configuration parameters for the gateway
     * @return bool True if initialization is successful
     */
    public function initialize(array $config): bool;

    /**
     * Process a payment transaction
     *
     * @param array $paymentData Array containing payment details
     * @param array $customerData Array containing customer information
     * @param array $metadata Optional metadata for the transaction
     * @return array Transaction result with status and transaction ID
     */
    public function processPayment(array $paymentData, array $customerData, array $metadata = []): array;

    /**
     * Authorize a payment without capturing funds
     *
     * @param array $paymentData Array containing payment details
     * @param array $customerData Array containing customer information
     * @param array $metadata Optional metadata for the transaction
     * @return array Authorization result with status and authorization ID
     */
    public function authorizePayment(array $paymentData, array $customerData, array $metadata = []): array;

    /**
     * Capture previously authorized payment
     *
     * @param string $authorizationId ID of the previous authorization
     * @param float $amount Amount to capture (can be partial)
     * @param array $metadata Optional metadata for the capture
     * @return array Capture result with status and transaction ID
     */
    public function capturePayment(string $authorizationId, float $amount, array $metadata = []): array;

    /**
     * Process a refund
     *
     * @param string $transactionId ID of the transaction to refund
     * @param float|null $amount Amount to refund (null for full refund)
     * @param string $reason Reason for the refund
     * @return array Refund result with status and refund ID
     */
    public function processRefund(string $transactionId, ?float $amount, string $reason): array;

    /**
     * Create a subscription
     *
     * @param array $subscriptionData Subscription details
     * @param array $customerData Customer information
     * @param array $paymentData Payment method details
     * @return array Subscription creation result
     */
    public function createSubscription(array $subscriptionData, array $customerData, array $paymentData): array;

    /**
     * Update an existing subscription
     *
     * @param string $subscriptionId ID of the subscription to update
     * @param array $updateData Changes to apply to the subscription
     * @return array Update result with status
     */
    public function updateSubscription(string $subscriptionId, array $updateData): array;

    /**
     * Cancel a subscription
     *
     * @param string $subscriptionId ID of the subscription to cancel
     * @param bool $immediately Whether to cancel immediately or at period end
     * @return array Cancellation result with status
     */
    public function cancelSubscription(string $subscriptionId, bool $immediately = false): array;

    /**
     * Store payment method for future use
     *
     * @param array $paymentData Payment method details
     * @param array $customerData Customer information
     * @return array Result with payment method token/ID
     */
    public function storePaymentMethod(array $paymentData, array $customerData): array;

    /**
     * Remove stored payment method
     *
     * @param string $paymentMethodId ID of the payment method to remove
     * @param array $customerData Customer information
     * @return bool True if removal is successful
     */
    public function removePaymentMethod(string $paymentMethodId, array $customerData): bool;

    /**
     * Check if this gateway supports a specific feature
     *
     * @param string $feature Feature identifier
     * @return bool True if the feature is supported
     */
    public function supportsFeature(string $feature): bool;

    /**
     * Get gateway-specific settings
     *
     * @return array Array of setting definitions
     */
    public function getSettings(): array;

    /**
     * Validate webhook/IPN request
     *
     * @param array $requestData Data received from the webhook/IPN
     * @return bool True if the request is valid
     */
    public function validateWebhook(array $requestData): bool;

    /**
     * Process webhook/IPN notification
     *
     * @param array $requestData Data received from the webhook/IPN
     * @return array Processed event data
     */
    public function processWebhook(array $requestData): array;
}
