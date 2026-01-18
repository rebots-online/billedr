<?php
/**
 * User Identity Interface
 *
 * Defines the contract for the User Identity Service in the BilledHer system.
 * This service manages user accounts, authentication, and profile information across platforms.
 *
 * Copyright (C)2025 Robin L. M. Cheung, MBA
 */

namespace BilledHer\Core\Interfaces;

interface UserIdentityInterface
{
    /**
     * Create a new user account
     *
     * @param array $userData User profile data
     * @param string $source Platform source of user creation
     * @return array Created user data with ID
     */
    public function createUser(array $userData, string $source): array;
    
    /**
     * Update an existing user's profile
     *
     * @param string $userId User identifier
     * @param array $userData Updated user data
     * @return array Updated user profile
     */
    public function updateUser(string $userId, array $userData): array;
    
    /**
     * Get a user by ID
     *
     * @param string $userId User identifier
     * @return array|null User data or null if not found
     */
    public function getUser(string $userId): ?array;
    
    /**
     * Get a user by email address
     *
     * @param string $email User email address
     * @return array|null User data or null if not found
     */
    public function getUserByEmail(string $email): ?array;
    
    /**
     * Get a user by external platform identifier
     *
     * @param string $platformId Platform identifier
     * @param string $externalId External user ID on the platform
     * @return array|null User data or null if not found
     */
    public function getUserByExternalId(string $platformId, string $externalId): ?array;
    
    /**
     * Authenticate a user with credentials
     *
     * @param string $identifier Username or email
     * @param string $password User password
     * @return array|false Authentication result with token or false if failed
     */
    public function authenticateUser(string $identifier, string $password): array|false;
    
    /**
     * Generate an SSO token for cross-platform authentication
     *
     * @param string $userId User identifier
     * @param array $scopes Permission scopes for the token
     * @param int $expiration Token expiration time in seconds
     * @return string Generated SSO token
     */
    public function generateSsoToken(string $userId, array $scopes, int $expiration): string;
    
    /**
     * Validate an SSO token
     *
     * @param string $token SSO token to validate
     * @return array|false User data if valid or false if invalid
     */
    public function validateSsoToken(string $token): array|false;
    
    /**
     * Link a user account to an external platform
     *
     * @param string $userId BilledHer user ID
     * @param string $platformId Platform identifier
     * @param string $externalId User ID on the external platform
     * @param array $metadata Additional linking metadata
     * @return bool Success status
     */
    public function linkExternalAccount(string $userId, string $platformId, string $externalId, array $metadata = []): bool;
    
    /**
     * Unlink a user account from an external platform
     *
     * @param string $userId BilledHer user ID
     * @param string $platformId Platform identifier
     * @return bool Success status
     */
    public function unlinkExternalAccount(string $userId, string $platformId): bool;
    
    /**
     * Get all platforms linked to a user
     *
     * @param string $userId User identifier
     * @return array List of linked platforms with external IDs
     */
    public function getLinkedPlatforms(string $userId): array;
    
    /**
     * Add a user to an organization
     *
     * @param string $userId User identifier
     * @param string $organizationId Organization identifier
     * @param string $role Role in the organization
     * @return bool Success status
     */
    public function addToOrganization(string $userId, string $organizationId, string $role): bool;
    
    /**
     * Remove a user from an organization
     *
     * @param string $userId User identifier
     * @param string $organizationId Organization identifier
     * @return bool Success status
     */
    public function removeFromOrganization(string $userId, string $organizationId): bool;
    
    /**
     * Get organizations for a user
     *
     * @param string $userId User identifier
     * @return array List of organizations with roles
     */
    public function getUserOrganizations(string $userId): array;
}
