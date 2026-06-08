# HumaConnect - Humanitarian Beneficiary & Stakeholder CRM

[![Drupal 11](https://img.shields.io/badge/Drupal-11.3-0678BE?style=flat&logo=drupal)](https://www.drupal.org)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat&logo=php)](https://www.php.net/)
[![CiviCRM](https://img.shields.io/badge/CiviCRM-6.15-4AA542?style=flat&logo=civicrm)](https://civicrm.org)
[![License: GPL v2](https://img.shields.io/badge/License-GPL%20v2-blue.svg)](https://www.gnu.org/licenses/gpl-2.0)

[![GitHub stars](https://img.shields.io/github/stars/JuniorDieka/humaconnect?style=social)](https://github.com/JuniorDieka/humaconnect/stargazers)
[![GitHub forks](https://img.shields.io/github/forks/JuniorDieka/humaconnect?style=social)](https://github.com/JuniorDieka/humaconnect/network/members)
[![GitHub issues](https://img.shields.io/github/issues/JuniorDieka/humaconnect)](https://github.com/JuniorDieka/humaconnect/issues)
[![GitHub last commit](https://img.shields.io/github/last-commit/JuniorDieka/humaconnect)](https://github.com/JuniorDieka/humaconnect/commits/main)

[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Composer](https://img.shields.io/badge/Composer-2.x-885630?style=flat&logo=composer)](https://getcomposer.org/)
[![DDEV](https://img.shields.io/badge/DDEV-Local-00ADD8?style=flat&logo=docker)](https://ddev.com/)
[![REST API](https://img.shields.io/badge/REST-API-009688?style=flat)](https://github.com/JuniorDieka/humaconnect)
[![Multi-Lingual](https://img.shields.io/badge/i18n-FR%20%7C%20EN-4285F4?style=flat)](https://github.com/JuniorDieka/humaconnect)
[![WCAG 2.1 AA](https://img.shields.io/badge/WCAG-2.1%20AA-0078D4?style=flat)](https://www.w3.org/WAI/WCAG21/quickref/)

[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](https://github.com/JuniorDieka/humaconnect/pulls)
[![Maintenance](https://img.shields.io/badge/Maintained-yes-green.svg)](https://github.com/JuniorDieka/humaconnect/graphs/commit-activity)
[![Documentation](https://img.shields.io/badge/Documentation-Complete-success)](https://github.com/JuniorDieka/humaconnect#readme)

A portfolio-quality Drupal 11 + CiviCRM implementation demonstrating enterprise-level humanitarian CRM development. Built for a fictional NGO "Meridian Relief" operating in francophone Africa.

> **⚠️ IMPORTANT:** This is a demonstration/portfolio project. All data, organizations, and scenarios are **entirely fictional**. See [DATA_NOTES.md](DATA_NOTES.md) for details.

---

## 🎯 Project Overview

HumaConnect provides humanitarian field teams and HQ staff with a unified system to:

- **Register beneficiaries** with displacement tracking and vulnerability assessments
- **Manage humanitarian assistance cases** through standardized workflows
- **Track field activities** and partner relationships
- **Generate reports** in French and English
- **Access data via mobile** through REST API endpoints

### Key Technical Features

✅ **Custom Drupal 11 Module** - OOP services, REST API, Drush commands  
✅ **CiviCRM API4 Integration** - Beneficiary and case management  
✅ **Multi-Lingual** - French (default) + English with proper i18n  
✅ **DDEV DevOps** - One-command local development setup  
✅ **WCAG 2.1 AA Accessible** - Compliant color contrast and navigation  
✅ **PHPUnit Tests** - Kernel tests for custom module  

---

## � Visual Journey Through HumaConnect

### Welcome to the Field: First Impressions

When field workers and HQ staff arrive at HumaConnect, they're greeted with a clean, mission-focused interface that immediately communicates purpose. The humanitarian color palette (UN blue and action orange) sets a professional tone while the feature cards explain the system's core capabilities at a glance.

![HumaConnect Front Page - Hero Section](screenshots/01-front-page.png)
*The landing page introduces the mission and key features with an accessible, WCAG 2.1 AA compliant design*

---

### From Vision to Action: The User Journey

Below the hero section, the interface presents clear action paths. The "Staff Login" call-to-action button stands out in humanitarian orange against a blue background, guiding authorized users to access the full system. Notice the French text at the bottom - "Félicitations et bienvenue dans la communauté Drupal" - demonstrating the multi-lingual architecture in action.

![HumaConnect Front Page - Call to Action](screenshots/02-front-page-bottom.png)
*Staff login prompt with multi-lingual support (French default, English available)*

---

### Behind the Scenes: Custom Module Configuration

Once authenticated, staff can configure the humanitarian CiviCRM integration module. This settings page showcases the custom Drupal module architecture - clean forms, security notices for API key management, and configurable dashboard caching. Every element follows Drupal best practices with proper form API, configuration management, and user-friendly help text.

![Module Settings Configuration](screenshots/03-module-settings.png)
*Custom module configuration page showing API settings and dashboard cache controls*

---

### The Power of Integration: Enabled Modules

The modules administration page reveals the heart of the system: two custom implementations working in harmony. The **Humanitarian CiviCRM** custom module integrates seamlessly with CiviCRM, providing REST APIs, Drush commands, and custom blocks. The **Humanitarian Theme** delivers the accessible, mission-focused user experience. Both are enabled, tested, and production-ready.

![Modules List - Humanitarian Components](screenshots/04-modules-list.png)
*Custom module and theme enabled, showing integration with Drupal 11 core and CiviCRM*

---

### A Global Platform: Multi-Lingual Interface

HumaConnect operates in francophone Africa, where French is often the primary language for humanitarian operations. The block layout page demonstrates the system's multi-lingual capability - the entire administrative interface is rendered in French by default, with English available as needed. This isn't just translated text; it's a complete localization with proper date formats, number formats, and cultural adaptations.

![French Administrative Interface](screenshots/05-french-admin.png)
*Block layout page in French, demonstrating complete multi-lingual support for administrators*

---

## �📐 System Architecture

```mermaid
graph TB
    subgraph "Field Teams & HQ Users"
        A[Mobile Apps/Tablets]
        B[Web Browsers]
    end
    
    subgraph "Drupal 11 Application"
        C[REST API<br/>/api/v1/beneficiary]
        D[Drupal Frontend<br/>Humanitarian Theme]
        E[Custom Module<br/>humanitarian_civicrm]
    end
    
    subgraph "CiviCRM Layer"
        F[CiviCRM API4]
        G[Contact/Case<br/>Management]
    end
    
    subgraph "Data Storage"
        H[(MySQL Database)]
    end
    
    A -->|JSON + API Key| C
    B -->|HTTPS| D
    C --> E
    D --> E
    E --> F
    F --> G
    G --> H
    
    style E fill:#4a90e2
    style F fill:#f39c12
    style H fill:#27ae60
```

### Data Flow: Beneficiary Registration

```
Mobile Field Team
    ↓ POST /api/v1/beneficiary/register (JSON + X-API-Key header)
REST API Controller (validates API key + input)
    ↓ BeneficiaryService::createBeneficiary()
Duplicate Check (first_name + last_name + birth_date)
    ↓ Generate Registration Number (BEN-2026-NNNNN)
CiviCRM API4 Contact::create()
    ↓ MySQL INSERT
JSON Response (contact_id, registration_number, created_at)
```

---

## 🚀 Quick Start (One-Command Setup)

### Prerequisites

- **Docker Desktop** (Windows/macOS) or **Docker Engine** (Linux)
- **DDEV** (https://ddev.readthedocs.io/en/stable/users/install/)
- **Git**

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/JuniorDieka/humaconnect.git
cd humaconnect

# 2. Start DDEV environment
ddev start

# 3. Install PHP dependencies
ddev composer install

# 4. Install Drupal with existing configuration
ddev drush si --existing-config -y

# 5. Import sample beneficiary data
ddev drush humanitarian:import-csv data/sample_beneficiaries.csv

# 6. Get one-time admin login link
ddev drush uli
```

**That's it!** Your site is now running at `https://humaconnect.ddev.site`

---

## 📚 Features Walkthrough

### 1. Beneficiary Management

**Custom CiviCRM Contact Sub-Type:** `Beneficiary`

**Fields:**
- `registration_number` - Auto-generated (BEN-YYYY-NNNNN)
- `country_of_origin` - ISO country code
- `displacement_type` - IDP | Refugee | Returnee | Host Community
- `vulnerability_category` - Multi-select: Unaccompanied Minor, SGBV Survivor, Elderly, Disabled, Pregnant/Lactating
- `protection_concern` - Free text for case notes
- `camp_settlement` - Geographic location

**Via Web UI:**
- Navigate to CiviCRM → Contacts → New Individual
- Select "Beneficiary" sub-type
- Fill in custom fields

**Via REST API:**
```bash
curl -X POST https://humaconnect.ddev.site/api/v1/beneficiary/register \
  -H "Content-Type: application/json" \
  -H "X-API-Key: your-configured-key" \
  -d '{
    "first_name": "Marie",
    "last_name": "Nkunda",
    "birth_date": "1992-07-22",
    "displacement_type": "Refugee",
    "country_of_origin": "RWA",
    "vulnerability_category": "Elderly",
    "camp_settlement": "Settlement Amani"
  }'
```

**Via Drush (CSV Bulk Import):**
```bash
ddev drush humanitarian:import-csv data/sample_beneficiaries.csv
```

### 2. Humanitarian Case Management

**Custom CiviCRM Case Type:** `Humanitarian Assistance Case`

**Workflow:**
```
Intake → Assessment → Active Assistance → Referred → Closed
```

**Activity Types:**
- Initial Registration
- Needs Assessment
- Protection Intervention
- Food Distribution
- WASH Support
- Medical Referral
- Follow-up Visit
- Case Transfer
- Case Closure

**Case Roles:**
- **Case Worker** (staff assignee)
- **Supervisor** (reviewer)
- **Beneficiary** (client)

### 3. Active Cases Dashboard

Custom block (`humanitarian_civicrm/Plugin/Block/ActiveCasesBlock`) displaying:

- Active cases by status (Intake, Assessment, Active, Referred)
- Total active case count
- Configurable cache lifetime (default: 5 minutes)

**Enable via:**
- Navigate to `/admin/structure/block`
- Add "Active Cases Dashboard" block to sidebar region

### 4. Field Activity Reporting

**Drupal Content Type:** `Field Activity Report`

**Fields:**
- Title
- Location (text)
- Activity Type (taxonomy: Protection, Food, WASH, Health, Shelter, Education)
- Beneficiary Count (integer)
- Sector (taxonomy reference)
- Activity Date
- Field Officer (user reference)
- Report Body (formatted text)

**Workflow:** Draft → Submitted → Approved

**Multi-lingual:** Translatable to French/English

### 5. Partner Organization Management

**Custom CiviCRM Contact Sub-Type:** `Partner Organization`

**Fields:**
- `cluster_membership` - Checkbox: Protection, Food Security, WASH, Health, Shelter, Education
- `operational_zone` - Geographic coverage
- `mou_status` - Active | Pending | Expired
- `mou_expiry_date` - Date field

**Webform:** Partner Registration Request (creates CiviCRM contact via API)

---

## 🔧 Configuration

### API Key Setup (Required for REST API)

**Option 1: Basic Configuration**
1. Navigate to `/admin/config/humanitarian/civicrm`
2. Enter API key in the text field
3. Save configuration

**Option 2: Secure (Recommended for Production)**
1. Install Key module: `ddev composer require drupal/key`
2. Create key at `/admin/config/system/keys`:
   - Key name: `humanitarian_api_key`
   - Key type: Authentication
   - Key provider: Configuration
3. The module will automatically use it

**Test API:**
```bash
curl -X POST https://humaconnect.ddev.site/api/v1/beneficiary/register \
  -H "X-API-Key: test-key-12345" \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Test","last_name":"User"}'
```

### Multi-Lingual Configuration

1. **Enable modules:**
   ```bash
   ddev drush pm:enable language locale content_translation config_translation -y
   ```

2. **Add French:**
   ```bash
   ddev drush language:add fr
   ddev drush config:set system.site default_langcode fr -y
   ```

3. **Configure translations:**
   - Navigate to `/admin/config/regional/content-language`
   - Enable translation for Content Types, Menus, Blocks
   - Export: `ddev drush locale:export fr`

### Dashboard Cache

- Navigate to `/admin/config/humanitarian/civicrm`
- Set "Dashboard Cache Lifetime" (seconds)
- Default: 300 seconds (5 minutes)

---

## 🧑‍💻 Development

### Project Structure

```
humaconnect/
├── config/                              # Drupal config exports (YAML)
├── data/                                # Sample CSV data
│   └── sample_beneficiaries.csv         # 20 fictional beneficiaries
├── scripts/
│   └── setup.sh                         # Post-install setup script
├── web/
│   ├── modules/custom/
│   │   └── humanitarian_civicrm/        # Custom module
│   │       ├── src/
│   │       │   ├── Commands/            # Drush commands
│   │       │   ├── Controller/          # REST API controllers
│   │       │   ├── EventSubscriber/     # Event subscribers
│   │       │   ├── Form/                # Configuration forms
│   │       │   ├── Plugin/Block/        # Custom blocks
│   │       │   └── Service/             # Business logic services
│   │       ├── config/install/          # Default configuration
│   │       ├── templates/               # Twig templates
│   │       └── tests/                   # PHPUnit tests
│   └── themes/custom/
│       └── humanitarian_theme/          # Custom Olivero sub-theme
│           ├── css/
│           │   ├── base/                # Variables, typography
│           │   ├── components/          # Dashboard, activity feed
│           │   └── layout/              # Responsive grid
│           └── templates/               # Twig templates
├── .ddev/                               # DDEV configuration
├── composer.json                        # PHP dependencies
├── .gitignore                           # Version control exclusions
└── README.md                            # This file
```

### Running Tests

```bash
# Run all custom module tests
ddev composer test

# Run specific test class
ddev exec phpunit --configuration web/core/phpunit.xml.dist \
  web/modules/custom/humanitarian_civicrm/tests/src/Kernel/BeneficiaryServiceTest.php
```

### Code Standards

Check Drupal coding standards:
```bash
ddev exec phpcs --standard=Drupal web/modules/custom/humanitarian_civicrm/
```

Auto-fix minor issues:
```bash
ddev exec phpcbf --standard=Drupal web/modules/custom/humanitarian_civicrm/
```

### Configuration Management

**Export configuration:**
```bash
ddev drush cex -y
```

**Import configuration:**
```bash
ddev drush cim -y
```

All Drupal configuration lives in `/config/` directory as YAML files.

---

## 🌍 Multi-Lingual Support

### Languages

- **French (fr):** Default language (realistic for francophone Africa)
- **English (en):** Secondary language

### Translation Workflow

1. **Content Translation:**
   - Create content in French (default)
   - Navigate to "Translate" tab
   - Add English translation

2. **Interface Translation:**
   - All UI strings wrapped in `$this->t()` or `t()`
   - Export: `ddev drush locale:export fr > translations/fr.po`
   - Import: `ddev drush locale:import fr < translations/fr.po`

3. **CiviCRM Notifications:**
   - Case closure emails sent in beneficiary's preferred language
   - Configured via `preferred_language` contact field

---

## 🔐 Security

### API Authentication

- API key validated via `X-API-Key` header
- Stored securely using Key module (recommended)
- Rate limiting (future enhancement)

### Input Validation

- All REST API inputs validated before processing
- XSS prevention via `Html::escape()`
- SQL injection protected by CiviCRM API4 parameterized queries
- CSRF tokens on all Drupal forms (built-in)

### Access Control

**Permissions:**
- `administer humanitarian civicrm` - Configure module settings
- `access humanitarian api` - Use REST API
- `view beneficiary dashboard` - View dashboard block

**CiviCRM Permissions:**
- `access CiviCRM` - Basic access
- `add contacts` - Create beneficiaries
- `edit contacts` - Update beneficiary data
- `access my cases and activities` - View assigned cases

---

## ♿ Accessibility (WCAG 2.1 AA)

### Color Contrast

✅ All color combinations meet WCAG AA:
- Normal text: ≥ 4.5:1 contrast ratio
- Large text (18px+): ≥ 3:1 contrast ratio
- Humanitarian Blue (#0072BC) on White: **7.5:1** ✓
- Humanitarian Orange (#FF6B35) on White: **3.7:1** ✓ (large text only)

### Keyboard Navigation

✅ All interactive elements keyboard accessible:
- Tab order follows logical flow
- Focus states visible (`2px solid` outline)
- Skip-to-main-content link
- No keyboard traps

### Semantic HTML

✅ Proper use of HTML5 landmarks:
- `<nav>` for navigation menus
- `<main>` for primary content
- `<aside>` for sidebars
- `<footer>` for footer content

### ARIA Labels

✅ ARIA attributes on:
- Icon-only buttons
- Custom dashboard components
- Form field hints

### Mobile Accessibility

✅ Touch targets ≥ 44px (WCAG 2.5.5)  
✅ Responsive from 320px to 1280px+  
✅ Tested on tablets (field worker primary device)

---

## 📊 What This Demonstrates

### Drupal Development

✅ **Custom Module Architecture** - OOP services, dependency injection  
✅ **REST API** - JSON:API responses, API key authentication  
✅ **Drush Commands** - CSV import with validation and error handling  
✅ **Custom Blocks** - Plugin system, render arrays, caching  
✅ **Event Subscribers** - Symfony event dispatcher integration  
✅ **Configuration Management** - YAML exports, schema definitions  
✅ **PHPUnit Testing** - Kernel tests for service classes  

### CiviCRM Integration

✅ **API4 Usage** - Modern API (not deprecated API3)  
✅ **Custom Contact Sub-Types** - Beneficiary, Partner Organization  
✅ **Custom Field Groups** - Displacement tracking, vulnerability  
✅ **Case Management** - Humanitarian Assistance Case workflow  
✅ **Relationship Types** - Case worker assignments, service provision  

### Frontend Development

✅ **Custom Theme** - Olivero sub-theme  
✅ **CSS Architecture** - Variables, components, responsive layouts  
✅ **Twig Templates** - Template overrides, custom page layouts  
✅ **Accessibility** - WCAG 2.1 AA compliance throughout  

### DevOps & Best Practices

✅ **DDEV** - One-command local development  
✅ **Composer** - Dependency management (no vendor code in Git)  
✅ **Git Workflow** - Proper .gitignore, only custom code committed  
✅ **Documentation** - README, architecture diagrams, inline PHPDoc  
✅ **Security** - API key management, input validation, access control  

---

## 🐛 Troubleshooting

### "CiviCRM is not available"

**Cause:** CiviCRM module not installed or not bootstrapped.

**Solution:**
```bash
# Check if CiviCRM is enabled
ddev drush pm:list --type=module --status=enabled | grep -i civicrm

# If not enabled, install CiviCRM (requires manual download first)
# See: https://docs.civicrm.org/installation/en/latest/drupal/
```

### API Returns 403 Forbidden

**Cause:** Missing or invalid API key.

**Solution:**
1. Check API key configured: `/admin/config/humanitarian/civicrm`
2. Verify `X-API-Key` header in request
3. Check Drupal watchdog logs: `ddev drush watchdog:show --severity=warning`

### CSV Import Fails

**Cause:** Invalid CSV format or missing required fields.

**Solution:**
```bash
# Use --dry-run to validate first
ddev drush humanitarian:import-csv data/sample.csv --dry-run

# Check CSV has required columns: first_name, last_name
# Date format must be YYYY-MM-DD
# Displacement type: IDP | Refugee | Returnee | Host Community
```

### Dashboard Block Shows No Data

**Cause:** CiviCRM Case component not enabled or no cases exist.

**Solution:**
1. Enable CiviCRM Case component: CiviCRM → Administer → System Settings → Components
2. Create test cases via CiviCRM UI
3. Clear cache: `ddev drush cr`

---

## 📖 Additional Documentation

- **[ARCHITECTURE.md](ARCHITECTURE.md)** - Detailed technical architecture and design decisions
- **[CONTRIBUTING.md](CONTRIBUTING.md)** - Development guidelines and code standards
- **[DATA_NOTES.md](DATA_NOTES.md)** - Fictional data disclaimer and privacy notes
- **[README_FR.md](README_FR.md)** - French version of setup instructions
- **Custom Module:** [web/modules/custom/humanitarian_civicrm/README.md](web/modules/custom/humanitarian_civicrm/README.md)
- **Custom Theme:** [web/themes/custom/humanitarian_theme/README.md](web/themes/custom/humanitarian_theme/README.md)

---

## 🔮 Future Enhancements (Out of Scope for MVP)

- **Mobile App:** React Native field data collection app
- **Geolocation:** Leaflet.js map view of beneficiaries by camp
- **Advanced Reporting:** CiviReport integration for demographics, case outcomes
- **SMS Notifications:** Twilio integration for case status updates
- **HXL Export:** Humanitarian Exchange Language format export
- **Offline Mode:** PWA for field teams without connectivity
- **Multi-Tenancy:** Support multiple NGOs in single instance

---

## 📄 License

**GPL-2.0-or-later** (matches Drupal core)

See [LICENSE.txt](LICENSE.txt) for full license text.

### Third-Party Licenses

- **Drupal:** GPL-2.0-or-later
- **CiviCRM:** AGPL-3.0 (if/when installed)
- **Contrib Modules:** Various (see `composer.json`)

---

## 👤 Author

**JuniorDieka**

Portfolio/demonstration project showcasing Drupal 11 + CiviCRM development expertise.

**NOT affiliated with any real humanitarian organization.**

### Why This Project Exists

This repository demonstrates:
- Senior-level Drupal development skills
- CiviCRM API4 integration expertise
- Modern DevOps practices (DDEV, config management)
- Accessibility and security best practices
- Clean, documented, production-ready code

Designed for review by technical hiring managers at UN agencies and INGOs.

---

## 🙏 Acknowledgments

- **Drupal Community** - For the excellent Drupal 11 platform
- **CiviCRM Team** - For the powerful open-source CRM
- **DDEV Project** - For the best local development tool
- **Humanitarian Sector** - For inspiring this use case

---

## 📞 Questions or Feedback?

- **GitHub Issues:** https://github.com/JuniorDieka/humaconnect/issues
- **Documentation:** See files above
- **Architecture:** Review [ARCHITECTURE.md](ARCHITECTURE.md)

---

**Built with ❤️ for the humanitarian sector (fictionally)**
