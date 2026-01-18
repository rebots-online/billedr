<?php
/**
 * Cross-Border Payment Interface
 *
 * Defines the contract for handling cross-border payments between United States and Canada,
 * with specific support for both banking systems, currencies, and routing mechanisms.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\Core\Payment;

interface CrossBorderPaymentInterface
{
    /**
     * Initialize the cross-border payment processor
     *
     * @param array $config Configuration including API keys and environment settings
     * @return bool True if initialization successful
     */
    public function initialize(array $config): bool;
    
    /**
     * Process an ACH payment in the US banking system
     *
     * @param array $paymentData Payment details including routing and account numbers
     * @param array $customerData Customer information
     * @param array $metadata Additional payment metadata
     * @return array Payment processing result including transaction IDs and status
     */
    public function processACHPayment(array $paymentData, array $customerData, array $metadata = []): array;
    
    /**
     * Process an EFT payment in the Canadian banking system
     *
     * @param array $paymentData Payment details including institution, transit, and account numbers
     * @param array $customerData Customer information
     * @param array $metadata Additional payment metadata
     * @return array Payment processing result including transaction IDs and status
     */
    public function processEFTPayment(array $paymentData, array $customerData, array $metadata = []): array;
    
    /**
     * Set up a US bank account for receiving payments
     *
     * @param string $bankName Bank name (e.g., "CIBC USA")
     * @param string $routingNumber ACH routing number
     * @param string $accountNumber Account number
     * @param array $accountDetails Additional account details
     * @return string Account identifier in the system
     */
    public function setupUSBankAccount(string $bankName, string $routingNumber, string $accountNumber, array $accountDetails = []): string;
    
    /**
     * Set up a Canadian bank account for receiving payments
     *
     * @param string $bankName Bank name
     * @param string $institutionNumber Institution number
     * @param string $transitNumber Transit number
     * @param string $accountNumber Account number
     * @param array $accountDetails Additional account details
     * @return string Account identifier in the system
     */
    public function setupCanadianBankAccount(string $bankName, string $institutionNumber, string $transitNumber, string $accountNumber, array $accountDetails = []): string;
    
    /**
     * Convert between currencies with real-time exchange rates
     *
     * @param float $amount Amount to convert
     * @param string $fromCurrency Source currency code (USD, CAD)
     * @param string $toCurrency Target currency code (USD, CAD)
     * @param bool $includeTransactionFees Whether to include typical transaction fees in calculation
     * @return array Conversion result with exchange rate and converted amount
     */
    public function convertCurrency(float $amount, string $fromCurrency, string $toCurrency, bool $includeTransactionFees = false): array;
    
    /**
     * Transfer funds between US and Canadian accounts
     *
     * @param string $sourceAccountId Source account identifier
     * @param string $destinationAccountId Destination account identifier
     * @param float $amount Amount to transfer
     * @param string $currency Currency of the transfer amount
     * @param array $transferDetails Additional transfer details
     * @return array Transfer result
     */
    public function transferCrossBorder(string $sourceAccountId, string $destinationAccountId, float $amount, string $currency, array $transferDetails = []): array;
    
    /**
     * Verify a US bank account through micro-deposits
     *
     * @param string $accountId Account identifier in the system
     * @param array $verificationAmounts Micro-deposit amounts for verification
     * @return bool Verification result
     */
    public function verifyUSBankAccount(string $accountId, array $verificationAmounts): bool;
    
    /**
     * Verify a Canadian bank account through micro-deposits
     *
     * @param string $accountId Account identifier in the system
     * @param array $verificationAmounts Micro-deposit amounts for verification
     * @return bool Verification result
     */
    public function verifyCanadianBankAccount(string $accountId, array $verificationAmounts): bool;
    
    /**
     * Get transaction fees for a specific payment method and currency
     *
     * @param string $paymentMethod Payment method (ACH, EFT, wire, etc.)
     * @param string $currency Currency code
     * @param float $amount Transaction amount
     * @param bool $isInternational Whether the transaction is international
     * @return array Fee structure breakdown
     */
    public function getTransactionFees(string $paymentMethod, string $currency, float $amount, bool $isInternational = true): array;
    
    /**
     * Get estimated settlement time for a transaction
     *
     * @param string $paymentMethod Payment method
     * @param string $sourceCountry Source country code
     * @param string $destinationCountry Destination country code
     * @return array Settlement time estimate in business days and detailed timeframe
     */
    public function getSettlementTimeEstimate(string $paymentMethod, string $sourceCountry, string $destinationCountry): array;
    
    /**
     * Process a wire transfer between US and Canadian accounts
     *
     * @param array $sourceAccountData Source account data
     * @param array $destinationAccountData Destination account data
     * @param float $amount Transfer amount
     * @param string $currency Currency code
     * @param array $transferDetails Additional transfer details
     * @return array Wire transfer result
     */
    public function processWireTransfer(array $sourceAccountData, array $destinationAccountData, float $amount, string $currency, array $transferDetails = []): array;
    
    /**
     * Validate routing information for a US bank account
     *
     * @param string $routingNumber ACH routing number
     * @return array Validation result with bank information
     */
    public function validateUSRoutingNumber(string $routingNumber): array;
    
    /**
     * Validate routing information for a Canadian bank account
     *
     * @param string $institutionNumber Institution number
     * @param string $transitNumber Transit number
     * @return array Validation result with bank information
     */
    public function validateCanadianRoutingInfo(string $institutionNumber, string $transitNumber): array;
    
    /**
     * Generate payment instructions for customers
     *
     * @param string $paymentMethod Payment method
     * @param string $currency Currency code
     * @param string $country Customer country
     * @return array Payment instructions
     */
    public function generatePaymentInstructions(string $paymentMethod, string $currency, string $country): array;
    
    /**
     * Set up scheduled transfers between accounts
     *
     * @param string $sourceAccountId Source account identifier
     * @param string $destinationAccountId Destination account identifier
     * @param float $amount Transfer amount
     * @param string $currency Currency code
     * @param string $frequency Transfer frequency (daily, weekly, monthly, etc.)
     * @param \DateTime $startDate Start date for recurring transfers
     * @param array $scheduleDetails Additional schedule details
     * @return string Schedule identifier
     */
    public function scheduleRecurringTransfer(string $sourceAccountId, string $destinationAccountId, float $amount, string $currency, string $frequency, \DateTime $startDate, array $scheduleDetails = []): string;
    
    /**
     * Generate reports for cross-border transactions
     *
     * @param \DateTime $startDate Report start date
     * @param \DateTime $endDate Report end date
     * @param array $filters Report filters
     * @return array Transaction report data
     */
    public function generateTransactionReport(\DateTime $startDate, \DateTime $endDate, array $filters = []): array;
}
