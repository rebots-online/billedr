<?php
/**
 * Tax Engine Interface
 *
 * Defines the contract for tax calculation engines in the BilledHer system.
 * This interface enables multi-jurisdiction tax compliance with extensibility
 * for various tax regimes across countries.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\Core\Tax;

interface TaxEngineInterface
{
    /**
     * Initialize the tax engine with configuration
     *
     * @param array $config Configuration parameters
     * @return bool True if initialization successful
     */
    public function initialize(array $config): bool;
    
    /**
     * Calculate applicable taxes for a transaction
     *
     * @param array $items Transaction items
     * @param array $customerData Customer tax information
     * @param array $businessData Business entity data
     * @return array Tax calculation result
     */
    public function calculateTaxes(array $items, array $customerData, array $businessData): array;
    
    /**
     * Register a tax exemption certificate
     *
     * @param string $customerID Customer identifier
     * @param array $exemptionData Exemption certificate data
     * @return bool Success status
     */
    public function registerExemptionCertificate(string $customerID, array $exemptionData): bool;
    
    /**
     * Generate a tax report for a specified period
     *
     * @param \DateTime $startDate Report start date
     * @param \DateTime $endDate Report end date
     * @param array $filters Report filters
     * @return array Report data
     */
    public function generateTaxReport(\DateTime $startDate, \DateTime $endDate, array $filters = []): array;
    
    /**
     * Get applicable tax forms for a business entity
     *
     * @param array $businessData Business entity data
     * @param int $taxYear Tax year
     * @return array List of required tax forms
     */
    public function getRequiredTaxForms(array $businessData, int $taxYear): array;
}
