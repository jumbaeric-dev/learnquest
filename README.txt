LearnQuest Pricing Update — December 2026

This patch updates the premium PlanSeeder prices and billing-page test expectations.

New prices:
- 1 month: KES 2,000 / USD 20.00
- 3 months: KES 6,000 / USD 60.00
- 12 months: KES 18,000 / USD 180.00

USD preserves the app's existing displayed conversion (KES 100 = USD 1).
Amounts are stored in minor units (KES cents / USD cents).

Apply the two files to the LearnQuest source repository, commit and deploy as usual.
Then, on the production VPS, run:

  cd /var/www/learnquest
  sudo -u learnquest php artisan db:seed --class=PlanSeeder --force

The seeder uses updateOrCreate on the existing premium price rows. Historical Payment amounts and existing subscription dates are not rewritten. Do not run the full DatabaseSeeder for this pricing change.
