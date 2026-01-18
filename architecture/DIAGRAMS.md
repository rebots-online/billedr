# BilledHer System Diagrams

## System Architecture Overview

```mermaid
graph TD
    subgraph "BilledHer Core"
        BE[Billing Engine] --> PGM[Payment Gateway Manager]
        BE <--> UIS[User Identity Service]
        BE <--> PCS[Product Catalog Service]
        BE <--> PEE[Permission & Entitlement Engine]
        BE <--> WES[Webhook & Event System]
        BE <--> ARS[Analytics & Reporting Service]
        
        PGM --> PG1[Payment Gateway Adapter 1]
        PGM --> PG2[Payment Gateway Adapter 2]
        PGM --> PG3[Crypto Payment Adapter]
        
        WES <--> AP[Admin Portal]
        
        CRS[Contribution & Reward System] <--> BE
        CRS <--> UIS
    end
    
    subgraph "Integration Layer"
        API[REST API Gateway] <--> BE
        API <--> UIS
        API <--> PEE
        API <--> PCS
        
        SDK1[PHP SDK] <--> API
        SDK2[JavaScript SDK] <--> API
        SDK3[Mobile SDKs] <--> API
        
        WH[Webhook Dispatcher] <--> WES
    end
    
    subgraph "Client Platforms"
        WC[WooCommerce Sites] <--> SDK1
        WC <--> WH
        
        WP[WordPress Sites] <--> SDK1
        WP <--> WH
        
        MOB[Mobile Apps] <--> SDK3
        MOB <--> WH
        
        SPA[Single Page Apps] <--> SDK2
        SPA <--> WH
    end
    
    subgraph "Payment Processors"
        PP1[Stripe] <--> PG1
        PP2[PayPal] <--> PG2
        CP[Bitcoin/Lightning] <--> PG3
    end
```

## Entity Relationship Diagram

```mermaid
erDiagram
    USER {
        string id PK
        string email
        string name
        datetime created_at
        datetime updated_at
        object metadata
    }
    
    ORGANIZATION {
        string id PK
        string name
        string billing_email
        string billing_address
        datetime created_at
    }
    
    PRODUCT {
        string id PK
        string name
        string description
        boolean active
        datetime created_at
    }
    
    PLAN {
        string id PK
        string product_id FK
        string name
        string interval
        integer interval_count
        decimal amount
        string currency
        boolean active
    }
    
    FEATURE {
        string id PK
        string name
        string description
        string type
        string unit
    }
    
    SUBSCRIPTION {
        string id PK
        string user_id FK
        string plan_id FK
        string status
        datetime start_date
        datetime end_date
        datetime trial_end
        decimal tax_rate
    }
    
    INVOICE {
        string id PK
        string subscription_id FK
        string user_id FK
        decimal amount
        decimal tax_amount
        string currency
        string status
        datetime due_date
        datetime paid_date
    }
    
    PAYMENT {
        string id PK
        string invoice_id FK
        string payment_method_id FK
        decimal amount
        string currency
        string status
        string provider_id
        datetime created_at
    }
    
    PAYMENT_METHOD {
        string id PK
        string user_id FK
        string type
        string provider
        string token
        boolean default
        datetime created_at
    }
    
    ENTITLEMENT {
        string id PK
        string user_id FK
        string feature_id FK
        string source
        string source_id
        integer quantity
        datetime expires_at
    }
    
    CONTRIBUTION {
        string id PK
        string user_id FK
        string type
        decimal value
        datetime created_at
        string status
        object metadata
    }
    
    CREDIT {
        string id PK
        string user_id FK
        decimal amount
        string source
        string status
        datetime expires_at
        datetime created_at
    }
    
    PLATFORM {
        string id PK
        string name
        string type
        string url
        string api_key
        boolean active
    }
    
    USER_PLATFORM_ACCOUNT {
        string id PK
        string user_id FK
        string platform_id FK
        string external_id
        datetime linked_at
    }
    
    USER ||--o{ SUBSCRIPTION : has
    USER ||--o{ PAYMENT_METHOD : has
    USER ||--o{ ENTITLEMENT : has
    USER ||--o{ CONTRIBUTION : makes
    USER ||--o{ CREDIT : receives
    USER }o--o{ ORGANIZATION : belongs_to
    USER ||--o{ USER_PLATFORM_ACCOUNT : has
    
    ORGANIZATION ||--o{ SUBSCRIPTION : owns
    
    PRODUCT ||--o{ PLAN : has
    PRODUCT ||--o{ FEATURE : includes
    
    PLAN ||--o{ SUBSCRIPTION : purchased_as
    
    SUBSCRIPTION ||--o{ INVOICE : generates
    
    INVOICE ||--o{ PAYMENT : receives
    
    PAYMENT }o--|| PAYMENT_METHOD : uses
    
    PLATFORM ||--o{ USER_PLATFORM_ACCOUNT : hosts
```

## WooCommerce Integration Flow

```mermaid
graph TD
    subgraph "WooCommerce Store"
        WCP[BilledHer Plugin] <--> WC[WooCommerce Core]
        WC <--> WCDB[(WooCommerce DB)]
        WCP <--> WCUI[WooCommerce UI]
    end
    
    subgraph "BilledHer Platform"
        WCC[WooCommerce Connector] <--> BE[Billing Engine]
        BE <--> BHDB[(BilledHer DB)]
        BE <--> PGM[Payment Gateway Manager]
    end
    
    subgraph "Other Platforms"
        OP1[WordPress Site 1]
        OP2[Custom Web App]
        OP3[Mobile App]
    end
    
    WCP <--> WCC
    BE <--> OP1
    BE <--> OP2
    BE <--> OP3
    
    PGM <--> PP1[Payment Processor 1]
    PGM <--> PP2[Payment Processor 2]
    PGM <--> PP3[Crypto Processing]
```

## Subscription Purchase Sequence Diagram

```mermaid
sequenceDiagram
    participant C as Customer
    participant WC as WooCommerce Store
    participant BHP as BilledHer Plugin
    participant BHC as BilledHer Core
    participant PGM as Payment Gateway Manager
    participant PP as Payment Processor
    participant OPS as Other Platforms
    
    C->>WC: Browse products
    C->>WC: Add subscription to cart
    C->>WC: Proceed to checkout
    WC->>BHP: Intercept checkout process
    BHP->>BHC: Create pending subscription
    BHC->>BHP: Return subscription token
    BHP->>WC: Add metadata to order
    C->>WC: Enter payment details
    WC->>BHP: Process payment
    BHP->>BHC: Forward payment request
    BHC->>PGM: Process payment
    PGM->>PP: Authorize payment
    PP->>PGM: Payment authorized
    PGM->>BHC: Payment successful
    BHC->>BHC: Activate subscription
    BHC->>BHC: Create entitlements
    BHC->>WC: Update order status
    BHC->>OPS: Send entitlement webhooks
    WC->>C: Display order confirmation
    OPS->>OPS: Update user permissions
```

## Payment Processor Switching Flow

```mermaid
graph TD
    subgraph "Before Switch"
        C1[Customer] -->|Makes payment| WC1[WooCommerce]
        WC1 -->|Processes via| BH1[BilledHer]
        BH1 -->|Routes to| PP1[Payment Processor A]
    end
    
    subgraph "Configuration Change"
        A[Admin] -->|Updates processor config| BH2[BilledHer Admin]
        BH2 -->|Updates routing rules| BHDB[(BilledHer DB)]
    end
    
    subgraph "After Switch"
        C2[Customer] -->|Makes payment| WC2[WooCommerce]
        WC2 -->|Processes via| BH3[BilledHer]
        BH3 -->|Routes to| PP2[Payment Processor B]
    end
    
    WC1 -.->|No changes needed| WC2
```

## User Authentication Flow 

```mermaid
sequenceDiagram
    participant U as User
    participant WC as WooCommerce Site
    participant BHP as BilledHer Plugin
    participant BHS as BilledHer SSO Service
    participant OP as Other Platform
    
    U->>WC: Attempts login
    WC->>BHP: Intercepts login request
    BHP->>BHS: Validate credentials
    BHS->>BHP: Return identity token
    BHP->>WC: Create local session
    BHP->>U: Set cross-platform cookie/token
    
    Note over U,OP: Later, on different platform
    
    U->>OP: Visits with token
    OP->>BHS: Validate token
    BHS->>OP: Confirm user identity
    OP->>U: Automatically logged in
```

## Contribution Credit Flow

```mermaid
graph TD
    subgraph "Contribution Sources"
        C1[Training Data]
        C2[Bug Reports]
        C3[Feature Testing]
        C4[Content Creation]
    end
    
    subgraph "BilledHer Platform"
        CS[Contribution Service]
        CRE[Credit Engine]
        WES[Webhook Event System]
    end
    
    subgraph "Redemption Options"
        R1[Discount on Purchase]
        R2[Feature Unlocks]
        R3[Subscription Extension]
        R4[Premium Content Access]
    end
    
    C1 -->|Tracked by| CS
    C2 -->|Tracked by| CS
    C3 -->|Tracked by| CS
    C4 -->|Tracked by| CS
    
    CS -->|Evaluates| CRE
    CRE -->|Assigns credits| CHDB[(Credit Database)]
    CRE -->|Notifies| WES
    
    WES -->|Updates| WC[WooCommerce Store]
    WES -->|Updates| OP[Other Platforms]
    
    CHDB -->|Available for| R1
    CHDB -->|Available for| R2
    CHDB -->|Available for| R3
    CHDB -->|Available for| R4
```
