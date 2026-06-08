# HumaConnect - Architecture & Technical Design

**Version:** 1.0  
**Date:** June 8, 2026  
**Project:** Humanitarian Beneficiary & Stakeholder CRM  
**Stack:** Drupal 11 + CiviCRM + DDEV

---

## 1. Executive Summary

HumaConnect is a portfolio-quality Drupal 11 + CiviCRM implementation designed for humanitarian field operations. The system demonstrates enterprise-level Drupal development practices, CiviCRM API4 integration, multi-lingual architecture, and modern DevOps workflows.

**Key Technical Differentiators:**
- Custom Drupal 11 module with OOP services, REST API, and Drush commands
- CiviCRM API4 integration for beneficiary and case management
- Multi-lingual (French/English) with proper i18n architecture
- One-command DDEV-based local development environment
- Complete Drupal configuration management workflow
- WCAG 2.1 AA accessibility compliance

---

## 2. System Architecture

### 2.1 High-Level Architecture Diagram

```mermaid
graph TB
    subgraph "Field Teams & HQ Users"
        A[Mobile Apps/Tablets]
        B[Web Browsers]
    end
    
    subgraph "Drupal 11 Application Layer"
        C[REST API Endpoint<br/>/api/v1/beneficiary/register]
        D[Drupal Frontend<br/>Olivero + Custom Theme]
        E[Custom Module Services<br/>humanitarian_civicrm]
        F[Event Subscribers<br/>Case Notifications]
    end
    
    subgraph "CiviCRM Integration Layer"
        G[CiviCRM API4]
        H[Contact Management<br/>Beneficiary/Partner]
        I[Case Management<br/>Humanitarian Cases]
        J[Activity Tracking]
    end
    
    subgraph "Data Layer"
        K[(MySQL Database)]
        L[Drupal Config<br/>YAML exports]
        M[CiviCRM Schema]
    end
    
    subgraph "CLI & Admin Tools"
        N[Drush Commands<br/>humanitarian:import-csv]
        O[Admin Interface<br/>Gin Theme]
    end
    
    A -->|JSON/API Key| C
    B -->|HTTPS| D
    C --> E
    D --> E
    E --> G
    F --> G
    G --> H
    G --> I
    G --> J
    H --> K
    I --> K
    J --> K
    E --> L
    N --> E
    O --> D
    
    style E fill:#4a90e2
    style G fill:#f39c12
    style K fill:#27ae60
```

### 2.2 Request Flow Examples

**Example 1: Field Team Beneficiary Registration (REST API)**
```
1. Mobile App → POST /api/v1/beneficiary/register (JSON + API Key)
2. BeneficiaryRegistrationController validates API key and input
3. BeneficiaryService::createBeneficiary() validates and deduplicates
4. CiviCRM API4::Contact::create() creates Beneficiary contact
5. Event dispatched → Logged to Drupal watchdog
6. JSON response returned to mobile app
```

**Example 2: Case Closure Workflow**
```
1. Case Worker updates case status to "Closed" in CiviCRM UI
2. CiviCRM API4 triggers Drupal event subscriber
3. CiviCrmEventSubscriber detects case closure
4. Service fetches contact's preferred language (FR/EN)
5. CiviCRM Activity created (email notification in correct language)
6. Activity logged to case timeline
```

**Example 3: Bulk CSV Import (Drush)**
```
1. Admin runs: ddev drush humanitarian:import-csv data/sample.csv
2. HumanitarianCommands::importCsv() reads file
3. Each row validated (required fields, data types)
4. BeneficiaryService::createBeneficiary() called per row
5. CiviCRM API4 batch contact creation
6. Console output: success/failure counts with detailed errors
```

---

## 3. Data Model & CiviCRM Schema

### 3.1 CiviCRM Contact Types Hierarchy

```
Contact (base CiviCRM entity)
├── Individual
│   └── Beneficiary (custom sub-type)
│       ├── registration_number (text, auto-generated)
│       ├── country_of_origin (country field)
│       ├── displacement_type (dropdown: IDP/Refugee/Returnee/Host)
│       ├── vulnerability_category (checkbox: multiple)
│       ├── protection_concern (textarea)
│       ├── registration_date (date)
│       └── camp_settlement (text)
│
└── Organization
    └── Partner Organization (custom sub-type)
        ├── cluster_membership (checkbox: Protection/Food/WASH/etc.)
        ├── operational_zone (text)
        ├── mou_status (dropdown: Active/Pending/Expired)
        └── mou_expiry_date (date)
```

### 3.2 CiviCRM Case Type: Humanitarian Assistance Case

**Case Workflow:**
```mermaid
stateDiagram-v2
    [*] --> Intake
    Intake --> Assessment: Needs assessed
    Assessment --> ActiveAssistance: Assistance approved
    ActiveAssistance --> Referred: External referral
    ActiveAssistance --> Closed: Assistance completed
    Referred --> Closed: Referral completed
    Assessment --> Closed: Not eligible
    Closed --> [*]
```

**Case Configuration:**
- **Statuses:** Intake → Assessment → Active Assistance → Referred → Closed
- **Activity Types:**
  - Initial Registration
  - Needs Assessment
  - Protection Intervention
  - Food Distribution
  - WASH Support
  - Medical Referral
  - Follow-up Visit
  - Case Transfer
  - Case Closure
- **Case Roles:**
  - Case Worker (staff assignee)
  - Supervisor (reviewer)
  - Beneficiary (client contact)

### 3.3 CiviCRM Relationship Types

| Relationship | Type A | Type B | Description |
|--------------|--------|--------|-------------|
| Assigned To | Beneficiary | Contact (Staff) | Case worker assignment |
| Serves | Partner Organization | Beneficiary | Service provision relationship |

### 3.4 Drupal Content Types

**Field Activity Report** (node type: `field_activity_report`)
- **Fields:**
  - Title (text, required)
  - Location (text, required)
  - Activity Type (taxonomy: Protection/Food/WASH/Health/Shelter/Education)
  - Beneficiary Count (integer)
  - Sector (taxonomy reference)
  - Activity Date (date, required)
  - Field Officer (entity reference: User)
  - Report Body (formatted text)
- **Workflow:** Draft → Submitted → Approved
- **Translation:** Enabled (FR/EN)

---

## 4. Custom Module Architecture: `humanitarian_civicrm`

### 4.1 Module Directory Structure

```
web/modules/custom/humanitarian_civicrm/
├── config/
│   ├── install/
│   │   └── humanitarian_civicrm.settings.yml
│   └── schema/
│       └── humanitarian_civicrm.schema.yml
├── src/
│   ├── Controller/
│   │   └── BeneficiaryRegistrationController.php
│   ├── Service/
│   │   ├── BeneficiaryService.php
│   │   └── CiviCrmApiService.php
│   ├── EventSubscriber/
│   │   └── CiviCrmEventSubscriber.php
│   ├── Plugin/
│   │   └── Block/
│   │       └── ActiveCasesBlock.php
│   ├── Commands/
│   │   └── HumanitarianCommands.php
│   └── Event/
│       └── CaseClosure Event.php
├── tests/
│   ├── src/
│   │   └── Kernel/
│   │       ├── BeneficiaryServiceTest.php
│   │       ├── CsvImportValidationTest.php
│   │       └── ActiveCasesBlockTest.php
│   └── fixtures/
│       └── test_beneficiaries.csv
├── humanitarian_civicrm.info.yml
├── humanitarian_civicrm.module
├── humanitarian_civicrm.services.yml
├── humanitarian_civicrm.routing.yml
├── humanitarian_civicrm.install
└── README.md
```

### 4.2 Service Class Design

#### BeneficiaryService.php

```php
namespace Drupal\humanitarian_civicrm\Service;

class BeneficiaryService implements BeneficiaryServiceInterface {
  
  /**
   * Constructor with dependency injection.
   */
  public function __construct(
    private readonly LoggerInterface $logger,
    private readonly CiviCrmApiService $civiApi,
    private readonly ConfigFactoryInterface $configFactory,
  ) {}
  
  /**
   * Create a new beneficiary contact.
   *
   * @param array $data
   *   Beneficiary data: first_name, last_name, displacement_type, etc.
   *
   * @return array
   *   CiviCRM API4 result with contact ID.
   *
   * @throws \Drupal\humanitarian_civicrm\Exception\ValidationException
   * @throws \Drupal\humanitarian_civicrm\Exception\DuplicateContactException
   */
  public function createBeneficiary(array $data): array;
  
  /**
   * Check for duplicate beneficiaries.
   *
   * @param string $first_name
   * @param string $last_name
   * @param string $birth_date
   *
   * @return array|null
   *   Matching contact or NULL.
   */
  public function checkDuplicate(string $first_name, string $last_name, string $birth_date): ?array;
  
  /**
   * Generate unique registration number.
   *
   * @return string
   *   Format: BEN-2026-00001
   */
  public function generateRegistrationNumber(): string;
  
  /**
   * Validate beneficiary data before creation.
   */
  private function validate(array $data): void;
}
```

#### CiviCrmApiService.php

```php
namespace Drupal\humanitarian_civicrm\Service;

/**
 * Wrapper service for CiviCRM API4 calls.
 */
class CiviCrmApiService {
  
  /**
   * Execute CiviCRM API4 query.
   *
   * @param string $entity
   *   CiviCRM entity (Contact, Case, Activity).
   * @param string $action
   *   API action (get, create, update, delete).
   * @param array $params
   *   Query parameters.
   *
   * @return array
   *   API4 result array.
   */
  public function execute(string $entity, string $action, array $params = []): array;
}
```

### 4.3 REST API Endpoint Design

**Endpoint:** `POST /api/v1/beneficiary/register`

**Authentication:** Custom API key in header
```
X-API-Key: {configured_api_key}
```

**Request Schema:**
```json
{
  "first_name": "string (required, max 100)",
  "last_name": "string (required, max 100)",
  "birth_date": "date (YYYY-MM-DD, optional)",
  "displacement_type": "enum (IDP|Refugee|Returnee|Host Community)",
  "country_of_origin": "string (ISO country code)",
  "vulnerability_category": ["array of strings (optional)"],
  "protection_concern": "string (optional, max 500)",
  "camp_settlement": "string (optional, max 200)"
}
```

**Success Response (201 Created):**
```json
{
  "status": "success",
  "data": {
    "contact_id": 12345,
    "registration_number": "BEN-2026-00123",
    "created_at": "2026-06-08T11:05:00Z"
  },
  "message": "Beneficiary registered successfully"
}
```

**Error Response (400 Bad Request):**
```json
{
  "status": "error",
  "errors": [
    {
      "field": "first_name",
      "message": "First name is required"
    }
  ],
  "message": "Validation failed"
}
```

### 4.4 Drush Command Design

**Command:** `drush humanitarian:import-csv [file_path]`

**CSV Format:**
```csv
first_name,last_name,birth_date,displacement_type,country_of_origin,vulnerability_category,camp_settlement
Jean,Kabila,1985-03-15,IDP,COD,"SGBV Survivor|Disabled",Camp Nguvu
Marie,Nkunda,1992-07-22,Refugee,RWA,Elderly,Settlement Amani
```

**Features:**
- Row-by-row validation with detailed error reporting
- Duplicate detection (skip or update mode)
- Progress bar for large files
- Final summary: `Imported: 18, Skipped: 2, Errors: 0`
- Dry-run mode: `--dry-run` flag

### 4.5 Custom Block: Active Cases Dashboard

**Block ID:** `active_cases_block`

**Configuration:**
- Geographic zone filter (configurable)
- Refresh interval (cache lifetime)
- Display limit (default: 10)

**Output:**
| Status | Protection | Food Security | WASH | Total |
|--------|-----------|---------------|------|-------|
| Intake | 12 | 8 | 5 | 25 |
| Assessment | 18 | 15 | 10 | 43 |
| Active | 45 | 52 | 38 | 135 |

### 4.6 Event Subscriber Architecture

**Event:** Custom Symfony event `humanitarian_civicrm.case_closed`

**Subscriber Logic:**
1. Listen to CiviCRM case status updates (via hook_civicrm_post)
2. When status changes to "Closed", dispatch custom event
3. Event subscriber:
   - Fetch beneficiary contact
   - Get preferred language (fr or en)
   - Create CiviCRM Activity: "Case Closure Notification"
   - Log to Drupal watchdog

---

## 5. Custom Theme Architecture: `humanitarian_theme`

### 5.1 Theme Structure

```
web/themes/custom/humanitarian_theme/
├── config/
│   ├── install/
│   │   └── humanitarian_theme.settings.yml
│   └── schema/
│       └── humanitarian_theme.schema.yml
├── css/
│   ├── base/
│   │   ├── variables.css       (color palette, spacing)
│   │   └── typography.css
│   ├── components/
│   │   ├── dashboard.css
│   │   ├── activity-feed.css
│   │   └── case-summary.css
│   └── layout/
│       ├── header.css
│       └── responsive.css
├── templates/
│   ├── page--front.html.twig
│   ├── block--active-cases.html.twig
│   ├── views-view--activity-feed.html.twig
│   └── node--field-activity-report.html.twig
├── images/
│   └── logo-placeholder.svg
├── humanitarian_theme.info.yml
├── humanitarian_theme.libraries.yml
└── humanitarian_theme.theme
```

### 5.2 Color Palette (Humanitarian-Inspired)

```css
:root {
  /* Primary Colors */
  --color-humanitarian-blue: #0072BC;    /* UN-adjacent blue */
  --color-humanitarian-orange: #FF6B35;  /* Alert/action orange */
  --color-white: #FFFFFF;
  
  /* Neutral Grays */
  --color-gray-50: #F9FAFB;
  --color-gray-100: #F3F4F6;
  --color-gray-700: #374151;
  --color-gray-900: #111827;
  
  /* Semantic Colors */
  --color-success: #10B981;    /* Green */
  --color-warning: #F59E0B;    /* Amber */
  --color-error: #EF4444;      /* Red */
  
  /* Accessibility */
  --focus-outline: 2px solid var(--color-humanitarian-blue);
  --min-contrast-ratio: 4.5;   /* WCAG AA */
}
```

### 5.3 Accessibility Features

- **WCAG 2.1 AA Compliance:**
  - Color contrast ratios ≥ 4.5:1 for normal text
  - Color contrast ratios ≥ 3:1 for large text
  - All interactive elements keyboard navigable
  - Skip-to-main-content link
  - Semantic HTML5 landmarks (`<nav>`, `<main>`, `<aside>`)
  - ARIA labels on all icons and buttons
  
- **Mobile-First Responsive:**
  - Breakpoints: 320px, 768px, 1024px, 1280px
  - Touch-friendly (min 44px touch targets)
  - Optimized for tablets used in field

---

## 6. Multi-Lingual Architecture

### 6.1 Language Configuration

- **Default Language:** French (fr)
- **Secondary Language:** English (en)
- **Content Translation:** All content types, menus, blocks
- **Interface Translation:** All UI strings, field labels, messages
- **Configuration Translation:** Views, content type labels, site settings

### 6.2 Translation Workflow

**User-Facing Content:**
1. Content created in French (default)
2. Translation added via Translation tab
3. Language switcher in header

**CiviCRM Integration:**
- Contact field: `preferred_language` (fr|en)
- Email notifications sent in contact's preferred language
- Case closure email templates: `case_closure_fr.html.twig` and `case_closure_en.html.twig`

### 6.3 Translation Files

- `README_FR.md`: French version of setup instructions
- `config/language/fr/*.po`: Drupal interface translations
- CiviCRM templates: Language-specific email/PDF templates

---

## 7. Development & DevOps Architecture

### 7.1 DDEV Configuration

**File:** `.ddev/config.yaml`
```yaml
name: humaconnect
type: drupal11
docroot: web
php_version: "8.3"
webserver_type: nginx-fpm
router_http_port: "80"
router_https_port: "443"
xdebug_enabled: false
additional_hostnames: []
additional_fqdns: []
database:
  type: mariadb
  version: "10.11"
```

**One-Command Setup:**
```bash
git clone https://github.com/JuniorDieka/humaconnect
cd humaconnect
ddev start
ddev composer install
ddev drush si --existing-config -y
ddev drush humanitarian:import-csv data/sample_beneficiaries.csv
ddev drush uli
```

### 7.2 Drupal Configuration Management

**Config Export Directory:** `/config/`

**Workflow:**
1. Make configuration changes in Drupal UI
2. Export: `ddev drush cex -y`
3. Commit YAML files to Git
4. On new install/deploy: `ddev drush cim -y`

**Config Files Include:**
- Core system settings
- Content types and field definitions
- Views and displays
- Webform configurations
- CiviCRM custom field definitions (exported via module)
- Language and translation settings
- User roles and permissions

### 7.3 Version Control Strategy

**.gitignore Strategy:**
```
# Exclude all Composer-installed code
/vendor/
/web/core/
/web/modules/contrib/
/web/themes/contrib/
/web/libraries/

# Exclude Drupal settings (contain credentials)
/web/sites/*/settings.php
/web/sites/*/services.yml
/web/sites/*/settings.local.php

# Exclude CiviCRM settings
/web/sites/*/civicrm.settings.php

# Exclude user-uploaded files
/web/sites/default/files/

# Include custom code
!/web/modules/custom/
!/web/themes/custom/

# Include configuration
!/config/
```

**What Lives in Git:**
- Custom module code (`web/modules/custom/humanitarian_civicrm/`)
- Custom theme code (`web/themes/custom/humanitarian_theme/`)
- Drupal configuration exports (`/config/`)
- Sample data files (`/data/`)
- Composer dependency declarations (`composer.json`, `composer.lock`)
- DDEV configuration (`.ddev/`)
- Documentation (`README.md`, `ARCHITECTURE.md`, etc.)

### 7.4 Testing Strategy

**PHPUnit Kernel Tests:**

**Location:** `web/modules/custom/humanitarian_civicrm/tests/src/Kernel/`

**Test Coverage:**
1. **BeneficiaryServiceTest.php**
   - `testDuplicateDetection()`: Verify duplicate logic works
   - `testRegistrationNumberGeneration()`: Check format and uniqueness
   - `testValidationRules()`: Required fields, data types

2. **CsvImportValidationTest.php**
   - `testValidRow()`: Valid CSV row imports successfully
   - `testMissingRequiredFields()`: Proper error handling
   - `testInvalidDataTypes()`: Date format, enum validation

3. **ActiveCasesBlockTest.php**
   - `testBlockRendering()`: Block output with mocked CiviCRM data
   - `testEmptyState()`: Graceful handling when no cases exist

**Run Tests:**
```bash
ddev composer test
# or
ddev exec phpunit web/modules/custom/humanitarian_civicrm/tests
```

---

## 8. Security Architecture

### 8.1 API Authentication

- **API Key Storage:** Drupal Key module (encrypted, not in codebase)
- **Key Validation:** Middleware checks `X-API-Key` header
- **Rate Limiting:** Consider `rate_limiter` contrib module (future enhancement)
- **HTTPS Only:** Enforce in production via `.htaccess`

### 8.2 Input Validation

- **REST Controller:** Validate all inputs against schema
- **XSS Prevention:** Use Drupal's `\Drupal\Component\Utility\Html::escape()`
- **SQL Injection:** CiviCRM API4 uses parameterized queries (built-in protection)
- **CSRF Tokens:** Drupal forms use CSRF tokens by default

### 8.3 Access Control

- **Drupal Permissions:**
  - `access humanitarian api`: Permission to use REST endpoint
  - `administer humanitarian settings`: Configure module settings
  - `view beneficiary dashboard`: Access admin dashboard block

- **CiviCRM Permissions:**
  - `access CiviCRM`: Basic CiviCRM access
  - `add contacts`: Create beneficiaries
  - `edit contacts`: Update beneficiary data
  - `access my cases and activities`: Case workers see assigned cases

---

## 9. Data Privacy & Compliance

### 9.1 Fictional Data Disclaimer

**File:** `DATA_NOTES.md`

> **IMPORTANT:** All data in this repository is entirely fictional. No real beneficiary data, operational locations, or organizational information is used. This is a demonstration project for technical portfolio purposes only.
> 
> - Fictional NGO: "Meridian Relief"
> - Fictional beneficiaries: Generated with Faker library
> - Fictional locations: Generic "Camp Nguvu", "Settlement Amani"
> - No real UN agencies, INGOs, or humanitarian operations referenced by name

### 9.2 Production Considerations (Not Implemented Here)

If this were a real deployment, implement:
- GDPR/data protection compliance mechanisms
- Data encryption at rest
- Audit logging for all data access
- Data retention and deletion policies
- Consent management workflows
- PII anonymization for non-production environments

---

## 10. Performance Optimization

### 10.1 Caching Strategy

- **Drupal Render Cache:** Blocks and Views cached with appropriate tags
- **CiviCRM Query Cache:** Beneficiary count queries cached (5-minute TTL)
- **CDN:** Static assets (CSS/JS/images) cacheable for 1 year
- **Database Query Optimization:** Use `addSelect()` in API4 to fetch only required fields

### 10.2 Scalability Considerations

- **Database Indexing:** CiviCRM custom fields indexed for search performance
- **Views Pagination:** All data tables paginated (50 items/page)
- **Batch Processing:** CSV import uses batches of 100 rows
- **Queue Workers:** Email notifications via Drupal Queue API (async processing)

---

## 11. Deployment Architecture (Future)

### 11.1 Production Hosting Recommendations

- **Platform:** Platform.sh, Pantheon, or Acquia (Drupal-optimized hosting)
- **Database:** Separate database servers for Drupal and CiviCRM (optional, for scale)
- **Caching:** Redis for session/cache storage
- **Search:** Apache Solr for advanced beneficiary search (future enhancement)
- **CDN:** Cloudflare or AWS CloudFront for static assets

### 11.2 CI/CD Pipeline (Future Enhancement)

```yaml
# Example GitHub Actions workflow
name: HumaConnect CI

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - name: Install DDEV
        run: curl -LO https://ddev.com/install.sh | bash
      - name: Start DDEV
        run: ddev start
      - name: Install dependencies
        run: ddev composer install
      - name: Run tests
        run: ddev composer test
      - name: Check coding standards
        run: ddev exec phpcs --standard=Drupal web/modules/custom/
```

---

## 12. Implementation Milestones

### Phase 1: Infrastructure (Days 1-2)
- ✅ DDEV configuration
- ✅ Composer dependencies (CiviCRM, contrib modules)
- ✅ Directory structure
- ✅ .gitignore and version control setup

### Phase 2: CiviCRM Configuration (Days 3-4)
- ✅ CiviCRM installation and integration
- ✅ Custom contact sub-types (Beneficiary, Partner)
- ✅ Custom fields and groups
- ✅ Case type: Humanitarian Assistance Case
- ✅ Relationship types

### Phase 3: Custom Module Core (Days 5-7)
- ✅ Module scaffold (info.yml, services, routing)
- ✅ BeneficiaryService with API4 integration
- ✅ CiviCrmApiService wrapper
- ✅ REST API controller
- ✅ API key authentication
- ✅ Input validation and error handling

### Phase 4: CLI & Automation (Day 8)
- ✅ Drush command: humanitarian:import-csv
- ✅ CSV validation logic
- ✅ Sample data generation (20 beneficiaries)

### Phase 5: UI Components (Days 9-10)
- ✅ ActiveCasesBlock plugin
- ✅ Event subscriber for case closures
- ✅ Custom theme scaffold
- ✅ Twig template overrides

### Phase 6: Content & Configuration (Days 11-12)
- ✅ Content type: Field Activity Report
- ✅ Views: Activity Feed, Beneficiary Dashboard
- ✅ Webform: Partner Registration
- ✅ Multi-lingual setup (FR/EN)
- ✅ Configuration export

### Phase 7: Testing & QA (Days 13-14)
- ✅ PHPUnit Kernel tests
- ✅ Manual testing (WCAG compliance check)
- ✅ One-command setup verification

### Phase 8: Documentation (Day 15)
- ✅ README.md (complete setup guide, architecture diagram)
- ✅ README_FR.md (French translation)
- ✅ CONTRIBUTING.md
- ✅ DATA_NOTES.md
- ✅ Inline code documentation (PHPDoc)

---

## 13. Success Criteria

### Technical Validation
- [ ] Fresh clone → 5 commands → working site with sample data
- [ ] All PHPUnit tests pass
- [ ] REST API `/api/v1/beneficiary/register` accepts valid POST requests
- [ ] Drush command `humanitarian:import-csv` successfully imports 20 sample records
- [ ] CiviCRM Dashboard shows Beneficiary contacts with custom fields
- [ ] Case workflow transitions work correctly
- [ ] Multi-lingual switcher works (FR ↔ EN)
- [ ] Active Cases block displays aggregated data

### Code Quality Validation
- [ ] All custom PHP follows Drupal coding standards (PSR-2 + Drupal)
- [ ] Typed PHP 8.3 (return types, property types, constructor promotion)
- [ ] Dependency injection (no static service container calls)
- [ ] PHPDoc on all public methods
- [ ] No hardcoded values (use config, constants)

### Accessibility Validation
- [ ] WCAG 2.1 AA color contrast ratios
- [ ] Keyboard navigation works on all interactive elements
- [ ] ARIA labels on icons and custom components
- [ ] Semantic HTML5 (landmarks, headings hierarchy)
- [ ] Mobile-responsive (tested at 320px, 768px, 1024px)

### Documentation Validation
- [ ] README includes architecture diagram (Mermaid)
- [ ] README explains why `/vendor/` is excluded from Git
- [ ] README has clear one-command setup instructions
- [ ] REST API endpoint fully documented (request/response schemas)
- [ ] French README (`README_FR.md`) covers setup essentials

---

## 14. Risk Mitigation

| Risk | Impact | Mitigation |
|------|--------|-----------|
| CiviCRM-Drupal 11 compatibility issues | High | Use latest stable CiviCRM Drupal integration package; test early |
| CiviCRM API4 learning curve | Medium | Reference official API4 documentation; start with simple Contact queries |
| DDEV setup failures on Windows | Medium | Test WSL2 setup; provide troubleshooting section in README |
| Multi-lingual complexity | Medium | Use core Translation modules; test language switcher early |
| Config export/import failures | High | Test `drush cex/cim` cycle frequently; validate YAML syntax |
| WCAG compliance verification | Medium | Use automated tools (axe DevTools); manual keyboard navigation tests |

---

## 15. Future Enhancements (Out of Scope for MVP)

- **Mobile App:** React Native field data collection app
- **Geolocation:** Map view of beneficiaries by camp/settlement (Leaflet.js)
- **Advanced Reporting:** Custom CiviReport integration (beneficiary demographics, case outcomes)
- **SMS Notifications:** Twilio integration for case status updates
- **Data Export:** Humanitarian Exchange Language (HXL) format export
- **Role-Based Dashboards:** Custom landing pages per user role (Case Worker, Supervisor, Admin)
- **Activity Timeline:** Interactive timeline visualization (D3.js)
- **Offline Mode:** Progressive Web App (PWA) for field teams without connectivity

---

## 16. References & Resources

- [Drupal 11 Documentation](https://www.drupal.org/docs/11)
- [CiviCRM Developer Guide](https://docs.civicrm.org/dev/en/latest/)
- [CiviCRM API4 Reference](https://docs.civicrm.org/dev/en/latest/api/v4/)
- [DDEV Documentation](https://ddev.readthedocs.io/)
- [Drupal Configuration Management](https://www.drupal.org/docs/configuration-management)
- [WCAG 2.1 Guidelines](https://www.w3.org/WAI/WCAG21/quickref/)
- [Humanitarian Data Exchange (HDX)](https://data.humdata.org/)
- [Sphere Humanitarian Standards](https://spherestandards.org/)

---

## 17. License & Attribution

- **License:** MIT (permissive, suitable for portfolio/open-source)
- **Attribution:** Fictional data generated for demonstration purposes
- **Third-Party Licenses:**
  - Drupal: GPL-2.0-or-later
  - CiviCRM: AGPL-3.0
  - Contrib modules: Various (see composer.json)

---

**Document Status:** ✅ Complete  
**Next Step:** Begin Phase 1 implementation (DDEV setup, composer dependencies)
