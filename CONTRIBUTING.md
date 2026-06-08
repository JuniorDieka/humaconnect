# Contributing to HumaConnect

Thank you for your interest in contributing to HumaConnect! This is a portfolio/demonstration project showcasing Drupal 11 + CiviCRM development best practices.

## Development Setup

### Prerequisites

- **Docker Desktop** (Windows/macOS) or **Docker Engine** (Linux)
- **DDEV** (https://ddev.readthedocs.io/en/stable/users/install/)
- **Git**

### Quick Start

```bash
# Clone the repository
git clone https://github.com/JuniorDieka/humaconnect.git
cd humaconnect

# Start DDEV environment
ddev start

# Install dependencies
ddev composer install

# Install Drupal with existing configuration
ddev drush si --existing-config -y

# Import sample beneficiary data
ddev drush humanitarian:import-csv data/sample_beneficiaries.csv

# Get one-time login link
ddev drush uli
```

## Code Standards

### PHP Code Standards

This project follows **Drupal Coding Standards** (PSR-2 + Drupal-specific conventions).

**Key Requirements:**
- PHP 8.3+ typed properties and return types
- Constructor property promotion where appropriate
- Dependency injection (no `\Drupal::service()` in custom code)
- PHPDoc blocks on all public methods
- Strict typing (`declare(strict_types=1);`)

**Check Coding Standards:**
```bash
ddev exec phpcs --standard=Drupal web/modules/custom/humanitarian_civicrm/
```

**Auto-fix Minor Issues:**
```bash
ddev exec phpcbf --standard=Drupal web/modules/custom/humanitarian_civicrm/
```

### CiviCRM Integration

- **Use API4, not API3** (API3 is deprecated)
- Always wrap API calls in try-catch blocks
- Use fluent chaining: `\Civi\Api4\Contact::get()->addWhere(...)->execute()`
- Validate all inputs before passing to CiviCRM API

### Drupal Best Practices

- **Configuration Management:** Always export config after UI changes (`ddev drush cex -y`)
- **Services:** Define services in `*.services.yml`, inject via constructor
- **Routing:** Use `*.routing.yml` for all custom routes
- **Permissions:** Define granular permissions in `*.permissions.yml`
- **Translations:** Wrap all user-facing strings in `$this->t()` or `t()`

## Testing

### Running Tests

```bash
# Run all custom module tests
ddev composer test

# Run specific test file
ddev exec phpunit --configuration web/core/phpunit.xml.dist web/modules/custom/humanitarian_civicrm/tests/src/Kernel/BeneficiaryServiceTest.php
```

### Writing Tests

- **Location:** `web/modules/custom/humanitarian_civicrm/tests/src/Kernel/`
- **Type:** Drupal Kernel tests (not full browser tests)
- **Coverage:** Aim for >80% coverage on service classes
- **Fixtures:** Use `tests/fixtures/` for test data (CSV, JSON)

**Example Test Structure:**
```php
<?php

namespace Drupal\Tests\humanitarian_civicrm\Kernel;

use Drupal\KernelTests\KernelTestBase;

class BeneficiaryServiceTest extends KernelTestBase {

  protected static $modules = ['humanitarian_civicrm'];

  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['humanitarian_civicrm']);
  }

  public function testDuplicateDetection(): void {
    // Test logic here
  }
}
```

## Accessibility

All UI changes must maintain **WCAG 2.1 AA compliance**:

- Color contrast ratios ≥ 4.5:1 (normal text)
- Keyboard navigable (tab order, focus states)
- ARIA labels on icons and custom components
- Semantic HTML5 (use `<nav>`, `<main>`, `<aside>`, etc.)

**Test with:**
- axe DevTools browser extension
- Manual keyboard navigation (tab, enter, space, arrows)

## Multi-Lingual

- **Default Language:** French (fr)
- **Secondary Language:** English (en)

**Adding Translatable Strings:**
```php
// In PHP code
$output = $this->t('Beneficiary registered successfully');

// In Twig templates
{{ 'Field Activity Report'|t }}
```

**Export Translations:**
```bash
ddev drush locale:export fr
ddev drush locale:export en
```

## Git Workflow

### Branch Naming

- `feature/issue-description` - New features
- `bugfix/issue-description` - Bug fixes
- `docs/description` - Documentation updates

### Commit Messages

Follow the **Conventional Commits** specification:

```
type(scope): Brief description

Longer explanation if needed.

Fixes #issue-number
```

**Types:** `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`

**Examples:**
```
feat(module): Add duplicate beneficiary detection to BeneficiaryService

Implements fuzzy matching on first_name + last_name + birth_date
to prevent duplicate registrations.

Fixes #42
```

### Pull Request Checklist

- [ ] Code follows Drupal coding standards (run `phpcs`)
- [ ] All tests pass (`ddev composer test`)
- [ ] New features have test coverage
- [ ] Drupal configuration exported (`ddev drush cex -y`)
- [ ] User-facing strings are translatable (`$this->t()`)
- [ ] Accessibility checked (WCAG AA)
- [ ] Documentation updated (README, PHPDoc, inline comments)

## Project Structure

```
humaconnect/
├── config/                    # Drupal config exports (YAML)
├── data/                      # Sample CSV data
├── scripts/                   # Setup scripts
├── web/
│   ├── modules/custom/
│   │   └── humanitarian_civicrm/    # Custom module
│   └── themes/custom/
│       └── humanitarian_theme/      # Custom theme
├── .ddev/                     # DDEV configuration
├── composer.json              # PHP dependencies
└── README.md                  # Main documentation
```

## Documentation

### PHPDoc Requirements

All public methods must have PHPDoc blocks:

```php
/**
 * Create a new beneficiary contact in CiviCRM.
 *
 * @param array $data
 *   Beneficiary data with keys: first_name, last_name, displacement_type, etc.
 *
 * @return array
 *   CiviCRM API4 result with contact ID and registration number.
 *
 * @throws \Drupal\humanitarian_civicrm\Exception\ValidationException
 *   When required fields are missing or invalid.
 * @throws \Drupal\humanitarian_civicrm\Exception\DuplicateContactException
 *   When a duplicate beneficiary is detected.
 */
public function createBeneficiary(array $data): array {
  // Implementation
}
```

### README Updates

When adding new features, update:
- `README.md` - Main setup and usage documentation
- `README_FR.md` - French version (at minimum, translate the key sections)
- `ARCHITECTURE.md` - If architectural changes are made

## CiviCRM Development

### Custom Fields

Define custom fields in `humanitarian_civicrm.install`:

```php
/**
 * Implements hook_install().
 */
function humanitarian_civicrm_install() {
  // Create custom field group
  $result = \Civi\Api4\CustomGroup::create()
    ->addValue('title', 'Beneficiary Information')
    ->addValue('extends', 'Individual')
    ->execute();
}
```

### Case Types

Export case type XML to `config/install/civicrm.case_type.humanitarian_assistance.xml`

## Security

### Never Commit

- API keys or passwords
- Database credentials
- Real beneficiary data (even anonymized)
- `settings.php` or `civicrm.settings.php`

### API Key Management

API keys must be stored using the **Key module**:

```php
// Retrieve API key securely
$key_repository = \Drupal::service('key.repository');
$api_key = $key_repository->getKey('humanitarian_api_key')->getKeyValue();
```

## Questions?

For technical questions about this project:
- Open an issue: https://github.com/JuniorDieka/humaconnect/issues
- Review the architecture: `ARCHITECTURE.md`

---

**Note:** This is a demonstration/portfolio project. All data is fictional. See `DATA_NOTES.md` for details.
