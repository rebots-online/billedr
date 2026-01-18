<?php
/**
 * Canadian Tax Engine
 *
 * Implements tax calculation and compliance for Canadian-based transactions,
 * supporting GST, HST, PST, and QST requirements for all provinces and territories.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\Core\Tax;

class CanadianTaxEngine implements TaxEngineInterface
{
    /** @var array Configuration settings */
    private array $config;
    
    /** @var array Provincial tax rates cache */
    private array $provincialTaxRates = [];
    
    /** @var array Special tax rules by province */
    private array $specialRules = [];
    
    /** @var array Tax exemption certificates */
    private array $exemptionCertificates = [];
    
    /**
     * Initialize the Canadian Tax Engine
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
     * Load current tax rates for all provinces and territories
     */
    private function loadTaxRates(): void
    {
        // Default GST/HST rates
        $this->provincialTaxRates = [
            // HST provinces
            'ON' => ['type' => 'HST', 'rate' => 0.13],  // Ontario
            'NB' => ['type' => 'HST', 'rate' => 0.15],  // New Brunswick
            'NS' => ['type' => 'HST', 'rate' => 0.15],  // Nova Scotia
            'PE' => ['type' => 'HST', 'rate' => 0.15],  // Prince Edward Island
            'NL' => ['type' => 'HST', 'rate' => 0.15],  // Newfoundland and Labrador
            
            // GST + PST provinces
            'BC' => [
                'type' => 'GST+PST', 
                'gst' => 0.05, 
                'pst' => 0.07
            ],  // British Columbia
            'SK' => [
                'type' => 'GST+PST', 
                'gst' => 0.05, 
                'pst' => 0.06
            ],  // Saskatchewan
            'MB' => [
                'type' => 'GST+PST', 
                'gst' => 0.05, 
                'pst' => 0.07
            ],  // Manitoba
            
            // GST + QST province
            'QC' => [
                'type' => 'GST+QST', 
                'gst' => 0.05, 
                'qst' => 0.09975
            ],  // Quebec
            
            // GST-only territories and province
            'AB' => ['type' => 'GST', 'rate' => 0.05],  // Alberta
            'YT' => ['type' => 'GST', 'rate' => 0.05],  // Yukon
            'NT' => ['type' => 'GST', 'rate' => 0.05],  // Northwest Territories
            'NU' => ['type' => 'GST', 'rate' => 0.05],  // Nunavut
        ];
        
        // Special rules by province
        $this->specialRules = [
            'BC' => [
                'exempt_categories' => ['basic_groceries', 'prescription_drugs', 'medical_devices'],
                'reduced_rate_categories' => [],
            ],
            'ON' => [
                'exempt_categories' => ['basic_groceries', 'prescription_drugs', 'medical_devices'],
                'point_of_sale_rebates' => [
                    'children_clothing' => 0.08,
                    'children_footwear' => 0.08,
                    'books' => 0.08,
                ],
            ],
            'QC' => [
                'exempt_categories' => ['basic_groceries', 'prescription_drugs', 'medical_devices'],
                // QST is calculated on price + GST
                'qst_on_gst' => true,
            ],
        ];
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
                'gst' => 0,
                'hst' => 0,
                'pst' => 0,
                'qst' => 0,
            ],
            'tax_by_jurisdiction' => [],
            'exempt_amounts' => 0,
        ];
        
        // Check if business is registered for taxes
        $isRegistered = $this->isBusinessRegistered($businessData);
        
        if (!$isRegistered) {
            return $result;
        }
        
        // Check for tax exemption
        $isExempt = $this->isCustomerExempt($customerData);
        
        if ($isExempt) {
            $result['exempt_reason'] = $customerData['exemption_reason'] ?? 'Customer has valid exemption certificate';
            return $result;
        }
        
        // Get customer province
        $province = $customerData['province'] ?? '';
        
        if (empty($province) || !isset($this->provincialTaxRates[$province])) {
            // Default to Ontario if province not specified or invalid
            $province = 'ON';
        }
        
        // Calculate taxes for each item
        foreach ($items as $item) {
            $itemTax = $this->calculateItemTax($item, $province, $customerData);
            $result['total_tax'] += $itemTax['total'];
            
            // Add to tax type breakdown
            $result['breakdown']['gst'] += $itemTax['gst'] ?? 0;
            $result['breakdown']['hst'] += $itemTax['hst'] ?? 0;
            $result['breakdown']['pst'] += $itemTax['pst'] ?? 0;
            $result['breakdown']['qst'] += $itemTax['qst'] ?? 0;
            
            // Add exempt amounts if applicable
            if (isset($itemTax['exempt']) && $itemTax['exempt'] > 0) {
                $result['exempt_amounts'] += $itemTax['exempt'];
            }
            
            // Add to jurisdiction breakdown
            if (!isset($result['tax_by_jurisdiction'][$province])) {
                $result['tax_by_jurisdiction'][$province] = 0;
            }
            $result['tax_by_jurisdiction'][$province] += $itemTax['total'];
        }
        
        // Add tax registration numbers
        $result['registration_numbers'] = [
            'gst_hst' => $businessData['tax_numbers']['gst_hst'] ?? '',
            'qst' => $businessData['tax_numbers']['qst'] ?? '',
            'pst_bc' => $businessData['tax_numbers']['pst_bc'] ?? '',
            'pst_sk' => $businessData['tax_numbers']['pst_sk'] ?? '',
            'pst_mb' => $businessData['tax_numbers']['pst_mb'] ?? '',
        ];
        
        return $result;
    }
    
    /**
     * Calculate tax for a single item
     *
     * @param array $item Item data
     * @param string $province Province code
     * @param array $customerData Additional customer data
     * @return array Item tax breakdown
     */
    private function calculateItemTax(array $item, string $province, array $customerData = []): array
    {
        $result = [
            'total' => 0,
            'gst' => 0,
            'hst' => 0,
            'pst' => 0,
            'qst' => 0,
            'exempt' => 0,
        ];
        
        $taxableAmount = $item['price'] * $item['quantity'];
        $itemCategory = $item['category'] ?? '';
        
        // Check if item is exempt
        if ($this->isCategoryExempt($itemCategory, $province)) {
            $result['exempt'] = $taxableAmount;
            return $result;
        }
        
        // Get provincial tax info
        $taxInfo = $this->provincialTaxRates[$province];
        
        switch ($taxInfo['type']) {
            case 'HST':
                $result['hst'] = $taxableAmount * $taxInfo['rate'];
                $result['total'] = $result['hst'];
                break;
                
            case 'GST+PST':
                $result['gst'] = $taxableAmount * $taxInfo['gst'];
                $result['pst'] = $taxableAmount * $taxInfo['pst'];
                $result['total'] = $result['gst'] + $result['pst'];
                break;
                
            case 'GST+QST':
                $result['gst'] = $taxableAmount * $taxInfo['gst'];
                
                // QST is calculated on price + GST in Quebec
                if ($this->specialRules['QC']['qst_on_gst'] ?? false) {
                    $result['qst'] = ($taxableAmount + $result['gst']) * $taxInfo['qst'];
                } else {
                    $result['qst'] = $taxableAmount * $taxInfo['qst'];
                }
                
                $result['total'] = $result['gst'] + $result['qst'];
                break;
                
            case 'GST':
                $result['gst'] = $taxableAmount * $taxInfo['rate'];
                $result['total'] = $result['gst'];
                break;
        }
        
        // Apply point-of-sale rebates if applicable (e.g., Ontario books)
        if (isset($this->specialRules[$province]['point_of_sale_rebates'][$itemCategory])) {
            $rebateRate = $this->specialRules[$province]['point_of_sale_rebates'][$itemCategory];
            $rebateAmount = $taxableAmount * $rebateRate;
            
            // Subtract rebate from total and HST
            $result['hst'] -= $rebateAmount;
            $result['total'] -= $rebateAmount;
            
            // Add rebate info
            $result['rebate'] = $rebateAmount;
        }
        
        return $result;
    }
    
    /**
     * Check if a category is tax exempt in a province
     *
     * @param string $category Product category
     * @param string $province Province code
     * @return bool True if exempt
     */
    private function isCategoryExempt(string $category, string $province): bool
    {
        if (empty($category)) {
            return false;
        }
        
        // GST/HST zero-rated or exempt categories (federal)
        $federalExemptCategories = [
            'basic_groceries',
            'prescription_drugs',
            'medical_devices',
            'agricultural_products',
            'financial_services',
        ];
        
        if (in_array($category, $federalExemptCategories)) {
            return true;
        }
        
        // Check provincial special rules
        if (isset($this->specialRules[$province]['exempt_categories']) && 
            in_array($category, $this->specialRules[$province]['exempt_categories'])) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Check if business is registered for Canadian taxes
     *
     * @param array $businessData Business entity data
     * @return bool True if registered
     */
    private function isBusinessRegistered(array $businessData): bool
    {
        // At minimum, business should have a GST/HST number
        return !empty($businessData['tax_numbers']['gst_hst'] ?? '');
    }
    
    /**
     * Check if customer has valid tax exemption
     *
     * @param array $customerData Customer information
     * @return bool True if customer is exempt
     */
    private function isCustomerExempt(array $customerData): bool
    {
        // First Nations status with valid band number and purchasing on reserve
        if (($customerData['first_nations_status'] ?? false) && 
            !empty($customerData['band_number']) &&
            ($customerData['delivery_on_reserve'] ?? false)) {
            return true;
        }
        
        // Check for business exemption certificates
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
            'provinces' => $exemptionData['provinces'] ?? [],
            'type' => $exemptionData['type'] ?? 'business',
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
        // Implementation for generating tax reports for GST/HST and provincial tax filings
        return [
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d')
            ],
            'summary' => [
                'total_sales' => 0,
                'total_taxable' => 0,
                'total_exempt' => 0,
                'total_zero_rated' => 0,
                'total_collected' => [
                    'gst' => 0,
                    'hst' => 0,
                    'pst' => 0,
                    'qst' => 0,
                ],
                'by_province' => []
            ],
            'filing_deadlines' => [
                'gst_hst' => $this->calculateFilingDeadline($endDate, 'gst_hst'),
                'qst' => $this->calculateFilingDeadline($endDate, 'qst'),
                'pst_bc' => $this->calculateFilingDeadline($endDate, 'pst_bc'),
                'pst_sk' => $this->calculateFilingDeadline($endDate, 'pst_sk'),
                'pst_mb' => $this->calculateFilingDeadline($endDate, 'pst_mb'),
            ],
            'transactions' => []
        ];
    }
    
    /**
     * Calculate filing deadline based on reporting period end date
     *
     * @param \DateTime $periodEndDate End date of reporting period
     * @param string $taxType Type of tax
     * @return string Deadline date in Y-m-d format
     */
    private function calculateFilingDeadline(\DateTime $periodEndDate, string $taxType): string
    {
        $deadline = clone $periodEndDate;
        
        // Most Canadian sales taxes are due at the end of the month following the reporting period
        $deadline->modify('last day of next month');
        
        return $deadline->format('Y-m-d');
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
        
        // CRA forms
        if (!empty($businessData['tax_numbers']['gst_hst'])) {
            $requiredForms[] = 'GST34 - GST/HST Return';
        }
        
        // QC forms
        if (!empty($businessData['tax_numbers']['qst'])) {
            $requiredForms[] = 'VD-471 - QST Return';
        }
        
        // BC forms
        if (!empty($businessData['tax_numbers']['pst_bc'])) {
            $requiredForms[] = 'FIN-400 - BC PST Return';
        }
        
        // SK forms
        if (!empty($businessData['tax_numbers']['pst_sk'])) {
            $requiredForms[] = 'PST-3 - SK PST Return';
        }
        
        // MB forms
        if (!empty($businessData['tax_numbers']['pst_mb'])) {
            $requiredForms[] = 'RST-1 - MB RST Return';
        }
        
        // Income tax forms
        switch ($entityType) {
            case 'sole_proprietorship':
                $requiredForms[] = 'T1 - Individual Income Tax Return';
                $requiredForms[] = 'T2125 - Statement of Business Activities';
                break;
                
            case 'partnership':
                $requiredForms[] = 'T5013 - Partnership Information Return';
                break;
                
            case 'corporation':
                $requiredForms[] = 'T2 - Corporation Income Tax Return';
                break;
        }
        
        return $requiredForms;
    }
}
