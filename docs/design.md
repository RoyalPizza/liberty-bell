# Liberty Bell Design

## Overview
Liberty Bell is a time tracking website for small companies. A company (organization) signs up for an account. Admins add employees and billing codes. Employees log time entries against billing codes. Admins run reports and bill customers from them.

Built to the [web standards](https://github.com/RoyalPizza/dev-standards/tree/main/web): static HTML pages, vanilla JS, a procedural PHP JSON API, and SQLite.

## Tenancy
Each organization account gets its own SQLite database file. A small shared database holds only what is needed to find an account: users' login emails, password hashes, and which account they belong to. The account number goes in the token, so each API call opens the right database without a lookup.

## Pages
| Page | Who | Purpose |
|------|-----|---------|
| Landing (`index.html`) | Public | What the product is, pricing, sign up / log in links |
| Register | Public | Create an organization account and its first admin |
| Login | Public | Log in |
| Home | Employee | Landing page after login |
| Time entry | Employee | Log and edit own time entries |
| Admin: employees | Admin | Add, edit, disable employees |
| Admin: billing codes | Admin | Add, edit, close billing codes |
| Admin: customers | Admin | Customer billing details |
| Reports | Admin | Time by employee, billing code, customer, date range |
| Account settings | Admin | Organization info, configuration, subscription |

# Authentication Design
## Tokens (JWT)
We will use stateless authentication with tokens. This avoids a database check on every transaction. This scales better and is rather simple to implement. But it does requrie two tokens: refresh token and access token.
    - refresh token: the long lived token. Last however long we want. 90 days. 180 days. whatever we want.
    - access token: refreshes every 15 minutes. This is basically reconfirms the user still has access to the system every 15 minutes. 

## Current Implementation
- Both tokens are HS256 JWTs (`sub` = user id, `exp`), stored in `HttpOnly` cookies named `accessToken` and `refreshToken`.
- Access token lifetime is 60 seconds (a testing value; the target is 15 minutes). Refresh token lifetime is 14 days.
- On a protected API call, if the access token is within 10 seconds of expiring and the refresh token is valid, the server issues a new access token.
- Known gaps are tracked in `TASKS.md` (refresh after expiry, signing secret, constant-time compare).

# DB Design
## Employee
| Database ID | Email                    | First Name | Middle Name | Last Name | Hourly Cost | Enabled | Current Employee | Password   | Account Creation Time | Last Login Time | Position Title        | Department | Role  |
|-------------|--------------------------|------------|-------------|-----------|-------------|---------|------------------|------------|-----------------------|-----------------|-----------------------|------------|-------|
| 83546354   | Joe.Blow@something.com   | Joe       |             | Blow      | 70         | TRUE   | TRUE             | secret123  | 2023-01-15 10:00      | 2025-11-02 14:30| Ruler of everything   |            | Admin |

## Billing Codes
| Database ID | Project Name             | Customer Key        | Created On   | Active | Billable | Notes              |
|-------------|--------------------------|---------------------|--------------|--------|----------|--------------------|
| 16548      | UCR 574 Big Doodad ENG   | Universal Creative  | 2024-03-20   | TRUE   | TRUE     | Don’ Trust Heather |
| 16549      | Widget Redesign Phase 2  | Acme Corp           | 2025-06-10   | TRUE   | FALSE    | Internal only      |

## Organization Information
| Database ID | Account ID Number | Billing Representative | Company Name   | Street Address     | City       | State | Zip Code | Phone Number   | Email Address          | Account Active |
|-------------|-------------------|-----------------------|----------------|--------------------|------------|-------|----------|----------------|------------------------|----------------|
| 456413251  | ACC-78901         | Jane Doe              | Something Inc. | 123 Main St        | Anytown    | CA    | 90210    | 555-1234       | billing@something.com  | TRUE           |

## Customer Information
| Database ID | Customer Billing Representative | Company Name   | Street Address     | City       | State | Zip Code | Phone Number   | Email Address          |
|-------------|---------------------------------|----------------|--------------------|------------|-------|----------|----------------|------------------------|
| 456413251  | John Smith                      | Something Inc. | 123 Main St        | Anytown    | CA    | 90210    | 555-1234       | contact@something.com  |

## Time Entries
| Database ID | Start Date Time     | End Date Time       | Billing Code Key | Description of Work      | Billable | Locked | Created Date Time   | Updated Date Time   |
|-------------|---------------------|---------------------|------------------|--------------------------|----------|--------|---------------------|---------------------|
| 987654     | 2025-11-01 09:00    | 2025-11-01 17:00    | 16548            | Designed big doodad      | TRUE     | FALSE  | 2025-11-01 17:05    | 2025-11-02 08:00    |
| 987655     | 2025-11-02 10:00    | 2025-11-02 12:00    | 16549            | Code review              | FALSE    | TRUE   | 2025-11-02 12:10    | 2025-11-02 12:10    |

## Subscription Info
| Database ID | Subscription Date | Interval | Auto Renew | Active |
|-------------|-------------------|----------|------------|--------|
| 112233     | 2025-01-01        | Monthly  | FALSE      | TRUE   |

## Payment History
| Database ID | Payment Amount | Taxes  | Fees  | Total   | Timestamp           | Processed |
|-------------|----------------|--------|-------|---------|---------------------|-----------|
| 445566     | $100.00        | $7.00 | $3.00 | $110.00 | 2025-01-05 14:22    | Pending   |
| 445567     | $100.00        | $7.00 | $3.00 | $110.00 | 2025-02-05 14:22    | Yes       |

## Configurations
| Database ID | Keyed                               | Value |
|-------------|-------------------------------------|-------|
| 654654     | Night Mode                          | TRUE  |
| 654654     | Auto locking time entries in days   | 14    |
| 654655     | Email reminder trial about to expire| TRUE  |
| 654656     | Email reminder account is about to renew | TRUE  |
| 654657     | Email receipt                       | FALSE |