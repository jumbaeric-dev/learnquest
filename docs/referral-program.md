# Referral program operations

The referral program is managed in the Filament admin panel at
`/admin/referrals` by accounts with the `manage referrals` permission (granted
to administrators by the role/permission seeders).

## Launch steps

1. Apply the migrations with `php artisan migrate`.
2. Run `php artisan db:seed --class=RolePermissionSeeder` to grant the new
   permission to the administrator role.
3. Open `/admin/referrals`, review and approve marketer applications, choose a
   global fixed amount or percentage, and enable the program.

The program is disabled until an administrator enables it. Rates are snapshotted
into each commission so changing the global settings does not change existing
earnings. Fixed amounts are entered in major currency units (for example
`500.00 KES`); percentage rates support up to two decimal places.

Marketers apply at `/marketer/register`, sign in at `/marketer/login`, and get a
referral link after approval. Each link click sets an encrypted, HTTP-only,
30-day last-click cookie. A parent is attributed when they complete account
registration during that window. Only successful payment settlement creates a
commission, and only on the referred parent's first successful payment.
Registration, trials, failed payments, and later renewals do not earn a
commission.

The marketer dashboard shows aggregate clicks, referred registrations, first
paid conversions, and payable/paid totals grouped by currency. Referred families
are shown with internal referral numbers rather than names. Administrators
record manual payouts in the commission ledger with an optional payout
reference/note; the app does not initiate transfers.
