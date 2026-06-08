#!/usr/bin/env bash

##
# HumaConnect - Post-Installation Setup Script
#
# This script runs after Drupal installation to configure CiviCRM
# and import sample data.
#
# Usage: ddev exec bash scripts/setup.sh
##

set -e

echo "============================================"
echo "HumaConnect Post-Installation Setup"
echo "============================================"
echo ""

# Check if Drupal is installed
if ! drush status bootstrap | grep -q "Successful"; then
  echo "❌ Error: Drupal is not installed. Run 'drush si' first."
  exit 1
fi

echo "✓ Drupal installation detected"
echo ""

# Enable required contributed modules
echo "→ Enabling contributed modules..."
drush pm:enable -y \
  admin_toolbar \
  admin_toolbar_tools \
  gin \
  gin_toolbar \
  key \
  metatag \
  pathauto \
  webform \
  webform_ui \
  language \
  locale \
  content_translation \
  config_translation

echo "✓ Contributed modules enabled"
echo ""

# Set Gin as admin theme
echo "→ Setting Gin as admin theme..."
drush config:set -y system.theme admin gin
drush config:set -y node.settings use_admin_theme 1

echo "✓ Admin theme configured"
echo ""

# Enable French language
echo "→ Configuring multi-lingual setup (French + English)..."
drush language:add fr
drush config:set -y system.site default_langcode fr

echo "✓ Multi-lingual configured"
echo ""

# Enable custom module (if exists)
if [ -d "web/modules/custom/humanitarian_civicrm" ]; then
  echo "→ Enabling humanitarian_civicrm module..."
  drush pm:enable -y humanitarian_civicrm
  echo "✓ Custom module enabled"
  echo ""
fi

# Enable custom theme (if exists)
if [ -d "web/themes/custom/humanitarian_theme" ]; then
  echo "→ Enabling humanitarian_theme..."
  drush theme:enable -y humanitarian_theme
  drush config:set -y system.theme default humanitarian_theme
  echo "✓ Custom theme enabled"
  echo ""
fi

# Import sample beneficiary data (if custom module and CSV exist)
if [ -f "data/sample_beneficiaries.csv" ] && drush pm:list --status=enabled --field=name | grep -q humanitarian_civicrm; then
  echo "→ Importing sample beneficiary data..."
  drush humanitarian:import-csv data/sample_beneficiaries.csv
  echo "✓ Sample data imported"
  echo ""
fi

# Clear all caches
echo "→ Clearing caches..."
drush cr

echo ""
echo "============================================"
echo "✅ Setup Complete!"
echo "============================================"
echo ""
echo "Next steps:"
echo "  1. Visit your site: ddev launch"
echo "  2. Get admin login: ddev drush uli"
echo ""
echo "Default credentials (if not using uli):"
echo "  Username: admin"
echo "  Password: (set during install)"
echo ""
