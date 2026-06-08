# Humanitarian CiviCRM Module

Custom Drupal 11 module providing integration between Drupal and CiviCRM for humanitarian beneficiary and case management.

## Features

### 1. REST API
- **Endpoint:** `POST /api/v1/beneficiary/register`
- **Authentication:** API key via `X-API-Key` header
- **Purpose:** Allows mobile field teams to register beneficiaries remotely

**Request Example:**
```bash
curl -X POST https://humaconnect.ddev.site/api/v1/beneficiary/register \
  -H "Content-Type: application/json" \
  -H "X-API-Key: your-api-key-here" \
  -d '{
    "first_name": "Jean",
    "last_name": "Kabila",
    "birth_date": "1985-03-15",
    "displacement_type": "IDP",
    "country_of_origin": "COD",
    "vulnerability_category": "SGBV Survivor|Disabled",
    "camp_settlement": "Camp Nguvu"
  }'
```

**Response (201 Created):**
```json
{
  "status": "success",
  "data": {
    "contact_id": 123,
    "registration_number": "BEN-2026-00123",
    "created_at": "2026-06-08T15:30:00+00:00"
  },
  "message": "Beneficiary registered successfully."
}
```

### 2. Drush Commands

**Import beneficiaries from CSV:**
```bash
drush humanitarian:import-csv data/sample_beneficiaries.csv

# Dry-run mode (validate without importing)
drush humanitarian:import-csv data/sample.csv --dry-run

# Skip duplicates instead of failing
drush humanitarian:import-csv data/sample.csv --skip-duplicates
```

**CSV Format:**
```csv
first_name,last_name,birth_date,displacement_type,country_of_origin,vulnerability_category,protection_concern,camp_settlement
Jean,Kabila,1985-03-15,IDP,COD,SGBV Survivor|Disabled,,Camp Nguvu
```

### 3. Active Cases Dashboard Block

Provides a configurable block showing:
- Active cases by status (Intake, Assessment, Active Assistance, Referred, Closed)
- Active cases by geographic zone
- Total case count

**Cache:** Configurable cache lifetime (default: 5 minutes)

### 4. Event Subscriber

Listens for:
- API endpoint access (logging)
- Case closure events (sends email notifications in beneficiary's preferred language)

## Installation

1. **Enable the module:**
   ```bash
   drush pm:enable humanitarian_civicrm -y
   ```

2. **Configure API key:**
   - Navigate to `/admin/config/humanitarian/civicrm`
   - Set your API key (or use Key module for secure storage)

3. **Place the Active Cases block:**
   - Go to `/admin/structure/block`
   - Add "Active Cases Dashboard" block to desired region

## Configuration

### API Key (Required for REST API)

**Option 1: Basic (less secure)**
- Go to `/admin/config/humanitarian/civicrm`
- Enter API key in the text field

**Option 2: Secure (recommended)**
- Install Key module: `composer require drupal/key`
- Create a key at `/admin/config/system/keys`
- Name it `humanitarian_api_key`
- The module will automatically use it

### Dashboard Cache

Configure cache lifetime:
- Go to `/admin/config/humanitarian/civicrm`
- Set "Dashboard Cache Lifetime" (in seconds)
- Default: 300 seconds (5 minutes)

## Permissions

- **Administer Humanitarian CiviCRM:** Configure module settings
- **Access Humanitarian REST API:** Use the beneficiary registration API
- **View Beneficiary Dashboard:** View the Active Cases block

## Services

### BeneficiaryService

```php
// Inject via dependency injection
$beneficiary_service = \Drupal::service('humanitarian_civicrm.beneficiary_service');

// Create beneficiary
$result = $beneficiary_service->createBeneficiary([
  'first_name' => 'Marie',
  'last_name' => 'Nkunda',
  'birth_date' => '1992-07-22',
  'displacement_type' => 'Refugee',
]);

// Check for duplicates
$duplicate = $beneficiary_service->checkDuplicate('Jean', 'Kabila', '1985-03-15');

// Generate registration number
$reg_number = $beneficiary_service->generateRegistrationNumber();
```

### CiviCrmApiService

```php
// Inject via dependency injection
$civicrm_api = \Drupal::service('humanitarian_civicrm.civicrm_api');

// Execute CiviCRM API4 call
$result = $civicrm_api->execute('Contact', 'get', [
  'addWhere' => [['contact_type', '=', 'Individual']],
  'setLimit' => 10,
]);

// Get contact by ID
$contact = $civicrm_api->getContact(123);
```

## Requirements

- **Drupal:** 11.x
- **PHP:** 8.3+
- **CiviCRM:** Latest stable (Drupal integration)
- **Drupal Modules:**
  - `key` (recommended for secure API key storage)
  - `rest` (core)
  - `serialization` (core)

## Testing

PHPUnit tests are located in `tests/src/Kernel/`.

**Run tests:**
```bash
ddev composer test

# Or specifically:
ddev exec phpunit --configuration web/core/phpunit.xml.dist web/modules/custom/humanitarian_civicrm/tests
```

## Architecture

```
humanitarian_civicrm/
├── config/
│   ├── install/              # Default configuration
│   └── schema/               # Configuration schema
├── src/
│   ├── Commands/             # Drush commands
│   ├── Controller/           # REST API controllers
│   ├── EventSubscriber/      # Event subscribers
│   ├── Form/                 # Configuration forms
│   ├── Plugin/Block/         # Custom blocks
│   └── Service/              # Business logic services
├── templates/                # Twig templates
└── tests/                    # PHPUnit tests
```

## Troubleshooting

### "CiviCRM is not available" error

Ensure CiviCRM is installed and enabled:
```bash
drush pm:list --type=module --status=enabled | grep -i civicrm
```

### API returns 403 Forbidden

Check:
1. API key is configured at `/admin/config/humanitarian/civicrm`
2. Request includes `X-API-Key` header
3. API key matches configured value

### CSV import fails

Check:
1. CSV has required columns: `first_name`, `last_name`
2. Date format is YYYY-MM-DD
3. Displacement type is one of: IDP, Refugee, Returnee, Host Community

## License

GPL-2.0-or-later (matches Drupal core)

## Author

JuniorDieka - Portfolio/demonstration project
