<?php
/**
 * Brand Asset Repository Interface
 *
 * Defines the contract for the Brand Asset Repository in the BilledHer system.
 * This service manages centralized brand assets, ensuring consistency across all platforms
 * while supporting efficient asset delivery and version control.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\Core\Interfaces;

interface BrandAssetRepositoryInterface
{
    /**
     * Initialize the brand asset repository
     *
     * @param array $config Configuration parameters
     * @return bool True if initialization successful
     */
    public function initialize(array $config): bool;
    
    /**
     * Store a brand asset in the repository
     *
     * @param string $assetType Type of asset (logo, icon, banner, font, color, etc.)
     * @param string $assetId Unique identifier for the asset
     * @param string $assetPath Path to the asset file or value for non-file assets
     * @param array $metadata Additional asset metadata
     * @return string Asset URL or reference ID
     */
    public function storeAsset(string $assetType, string $assetId, string $assetPath, array $metadata = []): string;
    
    /**
     * Retrieve a brand asset by its identifier
     *
     * @param string $assetType Type of asset
     * @param string $assetId Asset identifier
     * @param string $format Desired format (original, url, base64, etc.)
     * @return string|array Asset data or URL
     */
    public function getAsset(string $assetType, string $assetId, string $format = 'url'): string|array;
    
    /**
     * Update an existing brand asset
     *
     * @param string $assetType Type of asset
     * @param string $assetId Asset identifier
     * @param string $assetPath New asset path or value
     * @param array $metadata Updated metadata
     * @return bool Success status
     */
    public function updateAsset(string $assetType, string $assetId, string $assetPath, array $metadata = []): bool;
    
    /**
     * Delete a brand asset
     *
     * @param string $assetType Type of asset
     * @param string $assetId Asset identifier
     * @return bool Success status
     */
    public function deleteAsset(string $assetType, string $assetId): bool;
    
    /**
     * List all assets of a specific type
     *
     * @param string $assetType Type of asset
     * @return array List of assets with metadata
     */
    public function listAssets(string $assetType): array;
    
    /**
     * Create a brand theme from asset collections
     *
     * @param string $themeId Theme identifier
     * @param array $themeAssets Array of asset references by type
     * @param array $themeSettings Theme configuration settings
     * @return string Theme reference ID
     */
    public function createTheme(string $themeId, array $themeAssets, array $themeSettings): string;
    
    /**
     * Get a complete theme with all its assets
     *
     * @param string $themeId Theme identifier
     * @return array Theme data with assets
     */
    public function getTheme(string $themeId): array;
    
    /**
     * Update an existing theme
     *
     * @param string $themeId Theme identifier
     * @param array $themeAssets Updated asset references
     * @param array $themeSettings Updated theme settings
     * @return bool Success status
     */
    public function updateTheme(string $themeId, array $themeAssets, array $themeSettings): bool;
    
    /**
     * Delete a theme
     *
     * @param string $themeId Theme identifier
     * @return bool Success status
     */
    public function deleteTheme(string $themeId): bool;
    
    /**
     * Generate CSS for a theme
     *
     * @param string $themeId Theme identifier
     * @param string $format Output format (css, scss, less, json)
     * @return string Generated CSS or configuration
     */
    public function generateThemeCSS(string $themeId, string $format = 'css'): string;
    
    /**
     * Apply a theme to a platform
     *
     * @param string $themeId Theme identifier
     * @param string $platformId Platform identifier
     * @param array $options Application options
     * @return bool Success status
     */
    public function applyThemeToPlatform(string $themeId, string $platformId, array $options = []): bool;
    
    /**
     * Get URL for a CDN-served asset
     *
     * @param string $assetType Type of asset
     * @param string $assetId Asset identifier
     * @param array $transformations Optional image transformations
     * @return string CDN URL
     */
    public function getAssetCdnUrl(string $assetType, string $assetId, array $transformations = []): string;
    
    /**
     * Register a webhook for asset updates
     *
     * @param string $platformId Platform identifier
     * @param string $webhookUrl URL to notify on asset changes
     * @param array $assetTypes Types of assets to monitor
     * @return string Webhook ID
     */
    public function registerAssetWebhook(string $platformId, string $webhookUrl, array $assetTypes): string;
    
    /**
     * Version an asset (create a new version)
     *
     * @param string $assetType Type of asset
     * @param string $assetId Asset identifier
     * @param string $versionLabel Version label
     * @return string Version identifier
     */
    public function versionAsset(string $assetType, string $assetId, string $versionLabel): string;
    
    /**
     * Get asset version history
     *
     * @param string $assetType Type of asset
     * @param string $assetId Asset identifier
     * @return array Version history
     */
    public function getAssetVersions(string $assetType, string $assetId): array;
    
    /**
     * Revert to a previous asset version
     *
     * @param string $assetType Type of asset
     * @param string $assetId Asset identifier
     * @param string $versionId Version to revert to
     * @return bool Success status
     */
    public function revertAssetVersion(string $assetType, string $assetId, string $versionId): bool;
    
    /**
     * Create a customized brand theme for white-labeling
     *
     * @param string $baseThemeId Base theme identifier
     * @param string $customThemeId New custom theme identifier
     * @param array $customizations Customization parameters
     * @return string Custom theme ID
     */
    public function createCustomTheme(string $baseThemeId, string $customThemeId, array $customizations): string;
}
