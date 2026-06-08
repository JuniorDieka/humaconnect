# Screenshot Guide for GitHub Portfolio

This guide shows you exactly which screenshots to take and where to take them for maximum portfolio impact.

---

## 📸 Required Screenshots (Minimum 6)

### 1. **Front Page** (Humanitarian Theme)
**URL:** `https://humaconnect.ddev.site/`

**Shows:**
- Custom humanitarian theme
- Mission statement
- Feature cards
- Professional layout

**Filename:** `screenshots/01-front-page.png`

---

### 2. **Module Configuration Page** (Settings Working)
**URL:** `https://humaconnect.ddev.site/admin/config/humanitarian/civicrm`

**Shows:**
- Custom module settings form
- API key configuration
- Dashboard cache settings

**Filename:** `screenshots/02-module-settings.png`

---

### 3. **French Interface** (Multi-Lingual)
**URL:** `https://humaconnect.ddev.site/admin/structure/block`

**Shows:**
- French as default language
- "Mise en page des blocs" instead of "Block layout"
- Multi-lingual capability

**Filename:** `screenshots/03-french-interface.png`

---

### 4. **Module List** (Custom Module Enabled)
**URL:** `https://humaconnect.ddev.site/admin/modules`

**Shows:**
- Humanitarian CiviCRM module enabled
- CiviCRM integration
- Module description

**Filename:** `screenshots/04-modules-list.png`

---

### 5. **Theme Block Layout** (Humanitarian Theme Active)
**URL:** `https://humaconnect.ddev.site/admin/structure/block`

**Shows:**
- Humanitarian Theme tab selected
- Block regions available
- Theme customization

**Filename:** `screenshots/05-theme-blocks.png`

---

### 6. **REST API Response** (Postman/Insomnia)

**Use Postman or terminal:**
```bash
curl -X POST https://humaconnect.ddev.site/api/v1/beneficiary/register \
  -H "Content-Type: application/json" \
  -H "X-API-Key: humanitarian-2026-dev-key" \
  -d '{
    "first_name": "Marie",
    "last_name": "Nkunda"
  }'
```

**Shows:**
- REST API validation working
- JSON error response
- API authentication

**Filename:** `screenshots/06-api-validation.png`

---

## 📸 Bonus Screenshots (Nice to Have)

### 7. **Permissions Page**
**URL:** `https://humaconnect.ddev.site/admin/people/permissions`

Search for: "humanitarian"

**Shows:**
- Custom permissions defined
- Access control

**Filename:** `screenshots/07-permissions.png`

---

### 8. **Site Status Report** (In French)
**URL:** `https://humaconnect.ddev.site/admin/reports/status`

**Shows:**
- Drupal 11 version
- PHP 8.3
- System health
- Multi-lingual UI

**Filename:** `screenshots/08-status-report.png`

---

### 9. **Code Screenshot** (VS Code/IDE)

**Show:** `web/modules/custom/humanitarian_civicrm/src/Service/BeneficiaryService.php`

**Highlight:**
- Clean OOP code
- PHPDoc comments
- Service architecture

**Filename:** `screenshots/09-code-quality.png`

---

### 10. **Terminal Output** (Drush Commands)

```bash
ddev drush humanitarian:import-csv data/sample_beneficiaries.csv --dry-run
```

**Shows:**
- Custom Drush command working
- CSV validation
- Professional CLI tool

**Filename:** `screenshots/10-drush-command.png`

---

## 🎨 Screenshot Tips

### **Tools:**
- **Windows:** Snipping Tool, ShareX, Greenshot
- **Linux:** Flameshot, GNOME Screenshot
- **Browser:** Full Page Screenshot extension

### **Best Practices:**
1. **Use full browser window** (not just portion)
2. **Show URL in address bar**
3. **Consistent browser zoom** (100%)
4. **Clean browser** (close extra tabs, bookmarks)
5. **Good resolution** (1920x1080 minimum)
6. **PNG format** (better quality than JPG)

### **What to Show:**
✅ Working features
✅ Professional UI
✅ French language
✅ Clean code
✅ Configuration pages

### **What to Avoid:**
❌ Error messages (unless demonstrating validation)
❌ Debug toolbars
❌ Personal info in browser
❌ Cluttered screen

---

## 📁 Directory Structure for Screenshots

Create this in your project:

```bash
mkdir -p screenshots
```

Then save all screenshots there:
```
humaconnect/
├── screenshots/
│   ├── 01-front-page.png
│   ├── 02-module-settings.png
│   ├── 03-french-interface.png
│   ├── 04-modules-list.png
│   ├── 05-theme-blocks.png
│   ├── 06-api-validation.png
│   ├── 07-permissions.png
│   ├── 08-status-report.png
│   ├── 09-code-quality.png
│   └── 10-drush-command.png
└── README.md
```

---

## 📝 Update README with Screenshots

After taking screenshots, update `README.md`:

```markdown
## Screenshots

### Front Page
![Front Page](screenshots/01-front-page.png)

### Custom Module Configuration
![Module Settings](screenshots/02-module-settings.png)

### Multi-Lingual Interface (French)
![French Interface](screenshots/03-french-interface.png)

### REST API Validation
![API Response](screenshots/06-api-validation.png)
```

---

## ✅ Pre-Screenshot Checklist

Before taking screenshots, run:

```bash
# 1. Clear cache
ddev drush cr

# 2. Set API key
# Visit: https://humaconnect.ddev.site/admin/config/humanitarian/civicrm
# Set key: humanitarian-2026-dev-key

# 3. Verify French is default
ddev drush config:get system.site default_langcode
# Should show: fr

# 4. Verify modules enabled
ddev drush pm:list | grep humanitarian

# 5. Test REST API
curl -X POST https://humaconnect.ddev.site/api/v1/beneficiary/register \
  -H "Content-Type: application/json" \
  -H "X-API-Key: humanitarian-2026-dev-key" \
  -d '{"first_name":"Test"}'
```

---

## 🚀 Ready to Take Screenshots?

1. ✅ Clear browser cache
2. ✅ Log in as admin
3. ✅ Set browser to 100% zoom
4. ✅ Open screenshot tool
5. ✅ Follow the list above
6. ✅ Save to `screenshots/` folder
7. ✅ Update README.md with images

**Then your portfolio is ready for GitHub!** 🎉
