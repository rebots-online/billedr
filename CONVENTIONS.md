# BilledHer Project Conventions

Copyright (C)2025 Robin L. M. Cheung, MBA. All rights reserved.

## Code Style and Organization

### General
- Use clear, descriptive names for all files, classes, functions, and variables
- Follow the principle of single responsibility for modules and classes
- Document all public interfaces with comprehensive comments
- Maintain consistent indentation and formatting across all codebases

### Language-Specific

#### PHP (WordPress/WooCommerce)
- Follow WordPress Coding Standards for plugin development
- Use PHP 8.0+ features where appropriate
- Implement PSR-4 autoloading for non-WordPress components
- Use namespaces to avoid conflicts with WordPress core and other plugins

#### JavaScript
- Use ES6+ syntax and features
- Follow Airbnb JavaScript Style Guide
- Use TypeScript for complex components
- Implement modular design with clear import/export patterns

#### Database
- Use prepared statements for all database queries
- Follow consistent naming conventions for database tables and columns
- Include timestamps (created_at, updated_at) on all relevant tables
- Implement proper indexing strategy for performance

### API Design
- RESTful endpoints should follow resource-based URL patterns
- Use standard HTTP status codes appropriately
- Include version in API path (e.g., `/api/v1/resource`)
- Implement comprehensive error handling with clear error messages

## Git Workflow

### Branches
- `master` is the primary branch (not `main`)
- Feature branches should follow the pattern: `feature/short-description`
- Bug fix branches should follow the pattern: `bugfix/issue-identifier`
- Release branches should follow the pattern: `release/version-number`

### Commits
- Use clear, descriptive commit messages
- Begin commit messages with a verb in imperative form (e.g., "Add feature" not "Added feature")
- Reference issue numbers in commit messages when applicable
- Make atomic commits that focus on a single concern

### Pull Requests
- Provide comprehensive descriptions of changes
- Link to relevant issues
- Include testing steps and expected outcomes
- Ensure all automated tests pass before merging

## Documentation

### Architecture
- Keep architecture documentation in the `/architecture` directory
- Update diagrams when making significant changes to the system
- Use Mermaid for all diagrams to ensure they remain in code form
- Document all architectural decisions with rationales

### User Documentation
- Maintain clear, concise, and up-to-date user documentation
- Include screenshots and examples where helpful
- Structure documentation to be easily navigable
- Provide troubleshooting guides for common issues

## Testing

### Unit Testing
- Implement comprehensive unit tests for all core functionality
- Maintain at least 80% code coverage
- Mock external dependencies appropriately
- Test edge cases and failure scenarios

### Integration Testing
- Test integration between components
- Implement E2E tests for critical user flows
- Use realistic test data
- Automate integration tests in CI pipeline

## Security

### Authentication & Authorization
- Implement proper authentication for all protected endpoints
- Follow the principle of least privilege
- Use secure, HTTP-only cookies for sessions
- Implement CSRF protection

### Data Protection
- Never store sensitive data in plaintext
- Use proper encryption for all sensitive data
- Implement data anonymization for testing environments
- Follow GDPR and other relevant data protection regulations

### Payment Processing
- Follow PCI-DSS compliance requirements
- Use tokenization for payment information
- Implement proper audit logging for all payment transactions
- Regular security testing of payment flows

## Release Management

### Versioning
- Follow Semantic Versioning (SemVer) for all releases
- Document changes in CHANGELOG.md
- Tag releases in git repository
- Include version numbers in appropriate files

### Deployment
- Automate deployment process
- Implement staged deployments (dev, staging, production)
- Include rollback procedures
- Perform database migrations safely

## Developer Environment

### Setup
- Document complete setup process in README.md
- Use Docker for consistent development environments
- Include all necessary configuration files
- Automate environment setup where possible

### Dependencies
- Manage dependencies using appropriate tools (Composer, npm)
- Lock dependency versions
- Regularly update dependencies
- Audit dependencies for security vulnerabilities
