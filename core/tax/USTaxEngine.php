<?php
/**
 * US Tax Engine
 *
 * Implements tax calculation and compliance for US-based transactions,
 * supporting federal, state, and local tax requirements for the IRS.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\Core\Tax;

class USTaxEngine implements TaxEngineInterface
{
    /** @var array Configuration settings */
    private array $config;
    
    /** @var array State tax rates cache */
    private array $stateTaxRates = [];
    
    /** @var array Local tax rates cache */
    private array $localTaxRates = [];
    
    /** @var array Tax exemption certificates */
    private array $exemptionCertificates = [];
    
    /**
     * Initialize the US Tax Engine
     *
     * @param array $config Configuration parameters
     * @return bool True if initialization successful
     */
    public function initialize(array $config): bool
    {
        $this->config = $config;
        $this->loadTaxRates();
        return true;
    }
    
    /**
     * Load current tax rates for all states and localities
     */
    private function loadTaxRates(): void
    {
        // Implementation to load tax rates from database or API
    }
    
    /**
     * Calculate applicable taxes for a transaction
     *
     * @param array $items Transaction items
     * @param array $customerData Customer tax information
     * @param array $businessData Business entity data
     * @return array Tax calculation result
     */
    public function calculateTaxes(array $items, array $customerData, array $businessData): array
    {
        $result = [
            'total_tax' => 0,
            'breakdown' => [
                'federal' => 0,
                'state' => 0,
                'local' => 0,
            ],
            'tax_by_jurisdiction' => [],
            'exempt_amounts' => 0,
        ];
        
        // Tax nexus determination
        $nexus = $this->determineNexus($businessData, $customerData['state'] ?? '');
        
        if (!$nexus) {
            return $result;
        }
        
        // Check for tax exemption
        $isExempt = $this->isCustomerExempt($customerData);
        
        if ($isExempt) {
            $result['exempt_reason'] = $customerData['exemption_reason'] ?? 'Customer has valid exemption certificate';
            return $result;
        }
        
        // Calculate taxes for each item
        foreach ($items as $item) {
            $itemTax = $this->calculateItemTax($item, $customerData, $businessData);
            $result['total_tax'] += $itemTax['total'];
            $result['breakdown']['state'] += $itemTax['state'];
            $result['breakdown']['local'] += $itemTax['local'];
            
            // Add to jurisdiction breakdown
            $state = $customerData['state'];
            $locality = $customerData['locality'] ?? '';
            
            if (!isset($result['tax_by_jurisdiction'][$state])) {
                $result['tax_by_jurisdiction'][$state] = 0;
            }
            $result['tax_by_jurisdiction'][$state] += $itemTax['state'];
            
            if ($locality && $itemTax['local'] > 0) {
                $jurisdictionKey = "$state-$locality";
                if (!isset($result['tax_by_jurisdiction'][$jurisdictionKey])) {
                    $result['tax_by_jurisdiction'][$jurisdictionKey] = 0;
                }
                $result['tax_by_jurisdiction'][$jurisdictionKey] += $itemTax['local'];
            }
        }
        
        return $result;
    }
    
    /**
     * Calculate tax for a single item
     *
     * @param array $item Item data
     * @param array $customerData Customer information
     * @param array $businessData Business information
     * @return array Item tax breakdown
     */
    private function calculateItemTax(array $item, array $customerData, array $businessData): array
    {
        $result = [
            'total' => 0,
            'state' => 0,
            'local' => 0,
        ];
        
        $state = $customerData['state'] ?? '';
        $locality = $customerData['locality'] ?? '';
        $zipCode = $customerData['zip_code'] ?? '';
        
        // Skip tax calculation if no valid state
        if (empty($state)) {
            return $result;
        }
        
        // Get applicable rates
        $stateRate = $this->getStateTaxRate($state, $item['type'] ?? 'physical');
        $localRate = $this->getLocalTaxRate($state, $locality, $zipCode, $item['type'] ?? 'physical');
        
        // Calculate taxes
        $taxableAmount = $item['price'] * $item['quantity'];
        $result['state'] = $taxableAmount * $stateRate;
        $result['local'] = $taxableAmount * $localRate;
        $result['total'] = $result['state'] + $result['local'];
        
        return $result;
    }
    
    /**
     * Get state tax rate for an item type
     *
     * @param string $state State code
     * @param string $itemType Item type (physical, digital, service)
     * @return float Tax rate as a decimal
     */
    private function getStateTaxRate(string $state, string $itemType): float
    {
        if (isset($this->stateTaxRates[$state][$itemType])) {
            return $this->stateTaxRates[$state][$itemType];
        }
        
        // Default to physical goods rate if specific type not found
        return $this->stateTaxRates[$state]['physical'] ?? 0;
    }
    
    /**
     * Get local tax rate based on state, locality and/or zip code
     *
     * @param string $state State code
     * @param string $locality Locality name
     * @param string $zipCode ZIP code
     * @param string $itemType Item type
     * @return float Tax rate as a decimal
     */
    private function getLocalTaxRate(string $state, string $locality, string $zipCode, string $itemType): float
    {
        // First try by specific locality
        if (!empty($locality) && isset($this->localTaxRates[$state][$locality][$itemType])) {
            return $this->localTaxRates[$state][$locality][$itemType];
        }
        
        // Then try by ZIP code
        if (!empty($zipCode) && isset($this->localTaxRates[$state]['zip'][$zipCode][$itemType])) {
            return $this->localTaxRates[$state]['zip'][$zipCode][$itemType];
        }
        
        return 0;
    }
    
    /**
     * Determine if business has tax nexus in the customer's state
     *
     * @param array $businessData Business entity data
     * @param string $customerState Customer's state
     * @return bool True if nexus exists
     */
    private function determineNexus(array $businessData, string $customerState): bool
    {
        // Physical nexus - business has physical presence
        if (in_array($customerState, $businessData['physical_presence'] ?? [])) {
            return true;
        }
        
        // Economic nexus - based on revenue or transaction thresholds
        $stateRevenue = $businessData['state_revenues'][$customerState] ?? 0;
        $stateTransactions = $businessData['state_transactions'][$customerState] ?? 0;
        
        // Most states have thresholds like $100,000 or 200 transactions
        $revenueThreshold = $this->config['nexus_thresholds'][$customerState]['revenue'] ?? 100000;
        $transactionThreshold = $this->config['nexus_thresholds'][$customerState]['transactions'] ?? 200;
        
        if ($stateRevenue >= $revenueThreshold || $stateTransactions >= $transactionThreshold) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Check if customer has valid tax exemption
     *
     * @param array $customerData Customer information
     * @return bool True if customer is exempt
     */
    private function isCustomerExempt(array $customerData): bool
    {
        $exemptionNumber = $customerData['exemption_number'] ?? '';
        
        if (empty($exemptionNumber)) {
            return false;
        }
        
        // Check if exemption certificate is valid
        return isset($this->exemptionCertificates[$exemptionNumber]) && 
               $this->exemptionCertificates[$exemptionNumber]['valid_until'] > time();
    }
    
    /**
     * Register a tax exemption certificate
     *
     * @param string $customerID Customer identifier
     * @param array $exemptionData Exemption certificate data
     * @return bool Success status
     */
    public function registerExemptionCertificate(string $customerID, array $exemptionData): bool
    {
        $certificateNumber = $exemptionData['certificate_number'] ?? '';
        
        if (empty($certificateNumber)) {
            return false;
        }
        
        $this->exemptionCertificates[$certificateNumber] = [
            'customer_id' => $customerID,
            'valid_until' => strtotime($exemptionData['valid_until']),
            'states' => $exemptionData['states'] ?? [],
            'type' => $exemptionData['type'] ?? 'resale',
            'document_url' => $exemptionData['document_url'] ?? ''
        ];
        
        return true;
    }
    
    /**
     * Generate a tax report for a specified period
     *
     * @param \DateTime $startDate Report start date
     * @param \DateTime $endDate Report end date
     * @param array $filters Report filters
     * @return array Report data
     */
    public function generateTaxReport(\DateTime $startDate, \DateTime $endDate, array $filters = []): array
    {
        // Implementation for generating tax reports for IRS and state filings
        return [
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ],
            'summary' => [
                'total_sales' => 0,
                'total_taxable' => 0,
                'total_tax_collected' => 0,
                'by_state' => []
            ],
            'transactions' => []
        ];
    }
    
    /**
     * Get applicable tax forms for a business entity
     *
     * @param array $businessData Business entity data
     * @param int $taxYear Tax year
     * @return array List of required tax forms
     */
    public function getRequiredTaxForms(array $businessData, int $taxYear): array
    {
        $entityType = $businessData['entity_type'] ?? 'sole_proprietorship';
        $requiredForms = [];
        
        switch ($entityType) {
            case 'sole_proprietorship':
                $requiredForms[] = '1040';
                $requiredForms[] = 'Schedule C';
                $requiredForms[] = 'Schedule SE';
                break;
                
            case 'llc_single_member':
                $requiredForms[] = '1040';
                $requiredForms[] = 'Schedule C';
                $requiredForms[] = 'Schedule SE';
                break;
                
            case 'llc_multi_member':
                $requiredForms[] = '1065';
                $requiredForms[] = 'Schedule K-1';
                break;
                
            case 'corporation':
                $requiredForms[] = '1120';
                break;
                
            case 's_corporation':
                $requiredForms[] = '1120-S';
                $requiredForms[] = 'Schedule K-1';
                break;
        }
        
        // Add state-specific forms
        if (!empty($businessData['registered_states'])) {
            foreach ($businessData['registered_states'] as $state) {
                $requiredForms[] = $this->getStateFilingCode($state, $entityType);
            }
        }
        
        return $requiredForms;
    }
    
    /**
     * Get state tax filing code
     *
     * @param string $state State code
     * @param string $entityType Entity type
     * @return string State filing code
     */
    private function getStateFilingCode(string $state, string $entityType): string
    {
        // Simplified implementation - would contain a full mapping in production
        return $state . '-' . str_replace('_', '-', $entityType);
    }
}
