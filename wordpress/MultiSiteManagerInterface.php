<?php
/**
 * Multi-Site Manager Interface
 *
 * Defines the contract for the WordPress Multi-Site Manager in the BilledHer system.
 * This service manages multiple WordPress sites with consistent branding and configuration,
 * leveraging the WordPress MCP server for programmatic management.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\WordPress;

interface MultiSiteManagerInterface
{
    /**
     * Initialize the multi-site manager with configuration
     *
     * @param array $config Configuration parameters
     * @return bool True if initialization successful
     */
    public function initialize(array $config): bool;
    
    /**
     * Load site configuration from wp-sites.json
     *
     * @param string $configPath Path to wp-sites.json file
     * @return array Loaded site configurations
     */
    public function loadSiteConfigurations(string $configPath): array;
    
    /**
     * Add a new WordPress site to the configuration
     *
     * @param array $siteData Site configuration data
     * @return string Site identifier
     */
    public function addSite(array $siteData): string;
    
    /**
     * Update an existing WordPress site configuration
     *
     * @param string $siteId Site identifier
     * @param array $siteData Updated site configuration
     * @return bool Success status
     */
    public function updateSite(string $siteId, array $siteData): bool;
    
    /**
     * Remove a WordPress site from management
     *
     * @param string $siteId Site identifier
     * @return bool Success status
     */
    public function removeSite(string $siteId): bool;
    
    /**
     * Apply brand theme to a WordPress site
     *
     * @param string $siteId Site identifier
     * @param string $themeId Theme identifier from brand asset repository
     * @param array $options Theme application options
     * @return bool Success status
     */
    public function applyTheme(string $siteId, string $themeId, array $options = []): bool;
    
    /**
     * Apply theme to all managed WordPress sites
     *
     * @param string $themeId Theme identifier from brand asset repository
     * @param array $options Theme application options
     * @return array Results by site ID
     */
    public function applyThemeToAllSites(string $themeId, array $options = []): array;
    
    /**
     * Configure WooCommerce for a WordPress site
     *
     * @param string $siteId Site identifier
     * @param array $wooConfig WooCommerce configuration
     * @param array $businessConfig Business entity configuration
     * @return bool Success status
     */
    public function configureWooCommerce(string $siteId, array $wooConfig, array $businessConfig): bool;
    
    /**
     * Configure BilledHer integration for a WordPress site
     *
     * @param string $siteId Site identifier
     * @param array $billedHerConfig BilledHer plugin configuration
     * @return bool Success status
     */
    public function configureBilledHerPlugin(string $siteId, array $billedHerConfig): bool;
    
    /**
     * Sync content between WordPress sites
     *
     * @param string $sourceSiteId Source site identifier
     * @param string $targetSiteId Target site identifier
     * @param array $contentTypes Content types to sync
     * @return array Sync results
     */
    public function syncContent(string $sourceSiteId, string $targetSiteId, array $contentTypes): array;
    
    /**
     * Deploy plugin across multiple WordPress sites
     *
     * @param string $pluginZipUrl URL to plugin ZIP file
     * @param array $siteIds Array of site identifiers (empty for all sites)
     * @param bool $activate Whether to activate the plugin after installation
     * @return array Deployment results by site ID
     */
    public function deployPlugin(string $pluginZipUrl, array $siteIds = [], bool $activate = true): array;
    
    /**
     * Deploy the BilledHer WordPress plugin to sites
     *
     * @param array $siteIds Array of site identifiers (empty for all sites)
     * @param array $pluginConfig Configuration for the plugin
     * @return array Deployment results by site ID
     */
    public function deployBilledHerPlugin(array $siteIds = [], array $pluginConfig = []): array;
    
    /**
     * Configure site layouts based on templates
     *
     * @param string $siteId Site identifier
     * @param string $layoutTemplate Layout template identifier
     * @param array $customizations Layout customizations
     * @return bool Success status
     */
    public function configureLayout(string $siteId, string $layoutTemplate, array $customizations = []): bool;
    
    /**
     * Document site design elements
     *
     * @param string $siteId Site identifier
     * @return array Documented design elements (colors, fonts, layouts, etc.)
     */
    public function documentDesignElements(string $siteId): array;
    
    /**
     * Set up default pages for a WordPress site
     *
     * @param string $siteId Site identifier
     * @param array $pageTemplates Page templates to create
     * @return array Created page IDs
     */
    public function setupDefaultPages(string $siteId, array $pageTemplates): array;
    
    /**
     * Set up menu structure for a WordPress site
     *
     * @param string $siteId Site identifier
     * @param array $menuStructure Menu structure definition
     * @return array Created menu IDs
     */
    public function setupMenus(string $siteId, array $menuStructure): array;
    
    /**
     * Configure BilledHer tax settings for a site
     *
     * @param string $siteId Site identifier
     * @param array $taxConfig Tax configuration
     * @return bool Success status
     */
    public function configureTaxSettings(string $siteId, array $taxConfig): bool;
    
    /**
     * Get site status and health information
     *
     * @param string $siteId Site identifier
     * @return array Site status information
     */
    public function getSiteStatus(string $siteId): array;
    
    /**
     * Create a business entity configuration for a site
     *
     * @param string $siteId Site identifier
     * @param string $entityType Entity type (sole_proprietorship, corporation, etc.)
     * @param array $entityDetails Entity specific details
     * @return array Created entity configuration
     */
    public function createBusinessEntity(string $siteId, string $entityType, array $entityDetails): array;
    
    /**
     * Configure transfer pricing between sites
     *
     * @param string $sourceSiteId Source site identifier
     * @param string $targetSiteId Target site identifier
     * @param array $transferPricingRules Transfer pricing rules
     * @return bool Success status
     */
    public function configureTransferPricing(string $sourceSiteId, string $targetSiteId, array $transferPricingRules): bool;
}
