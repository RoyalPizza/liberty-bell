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

# File/Folder Structure
- **.vscode/** - where all the vscode settings and configs go
- **src/** - where all the html, css, js, and php goes
- **src/api/** - php api files go here. (see more info below)
- **src/app/** - all html and js releated to pages that requrire an account go here
- **src/assets/** - all static assets (icons, images, etc..) go here
- **src/css/** - all css goes here
- **src/index.html** - entry point to the app
- **src/*.html/js** - all html and js that does not require an account go here (next to index.html)

## App Folder
The app folder is intended to act as a seperation of all web pages that require authentication via an account. This helps for logical seperation, and it means the url will always have to be: mywebsite.com/app/... for authenticated pages. So its easy for the server to ensure verification only on those.

## Api Folder
Whenever the client (browser) needs to request data from the server after the page has loaded, we need to call an "API". Typically this is a REST API, that return JSON. For this project, that is php code. It works like this

api/auth/login.php = mywebsite.com/api/auth/login
So the URL used to ask for data matches the folder structure.
login.php will have GET, PUSH, POST, and DELETE functions that let anyone on the internet (including our client) call. 

We code those .php files to return json so the client can load it via javascript easy.

# FAQ
- why is all code under a folder called src?
    - having the code under src is just a common trope among development. src for source code. bin for binaries. obj for objects/intermediate files. dist for distributions. man for manual. etc...
    - it also serves as a seperator to ensure only things under src are actually considered part of the project to build/deploy.
- what is server side rendering?
    - server side rendering means that the server processes some code and returns HTML to the client. So if you have a table of users on a page, the server would need to generate HTML for that table BEFORE giving it to the client.
    - the pro of this is that there are no public endpoints. Meaning no one can see "oh, here is how I get all employees as raw data". 
    - the con is that if the server takes a while to respond, the browser will show a blank page until it finishes loading.
- what is client side rendering?
    - client side rendering means the client asks the server for data and builds the HTML themselves. So the client would say "give me all users please", get json back from the server, and then loop through it and add table rows to the table.
    - the pros are that you can do thigns like popups, or display the page immediatley and then load data in the background.
    - the cons are that you need public endpionts so that our client can ask for data. Which means anyone can.
- what is PHP and how does it work?
    - ...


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






## Registration
Account registration will need ot be go through multiple steps. The are as follows:
- select a subscription (monthly vs anual)
- enter email and company name
- verify email with 2 factor
- process payment
- once payment confirmed, create database and account

Chose the subscription first so its clear what is desired.

For verifying the email, we will have to have some database to retain "email & code". That way we can confirm it when receiving a response. This is also how we prevent excessive retries and such. 

After an email is verified, they are sent to the payment processing page. This will require external communication and I am not sure how we will handle this yet. As at this point we will likely need a table to say "this email and company  name had this pending transaction with this id". Until we know the API with stripe or whoever we use, we will not know this.

Once payment is processed, the database can be created and the account information filled out. All other data up till now was temporary and can be deleted. Though techincally we need to retain this transaction history in the new database.

**Below is some example code for this in php**
```php
$payload = @file_get_contents('php://input');
$sig = $_SERVER['HTTP_STRIPE_SIGNATURE'];
$event = null;

try {
  $event = \Stripe\Webhook::constructEvent($payload, $sig, $endpoint_secret);
} catch (Exception $e) {
  http_response_code(400); exit();
}

if ($event->type == 'checkout.session.completed') {
  $session = $event->data->object;
  $session_id = $session->id;
  $sub_id = $session->subscription; // permanent ID

  // fetch pending row by $session_id
  $pending = $db->fetch("SELECT * FROM pending WHERE stripe_session=?", [$session_id]);

  if ($pending && $session->payment_status === 'paid') {
    // create real DB/account
    createAccount($pending['email'], $pending['company'], $sub_id);

    // copy tx history, delete pending
    $db->delete("DELETE FROM pending WHERE id=?", [$pending['id']]);
  }
}

http_response_code(200);
```
Based on the above example code, we will for sure need a table that represents "account creation" and its process. What the email and company name is, the session id, the return subscription id, etc.. And now our client will have to keep checking until this process is complete because its an external provider.

I also found out that stripe works off callback urls. So basically we will need to use the callback id to lookup information entered so far. So yes, a master database with this pending information will have to be provided.

## NOTES
Having a master db is a choke point in the sense that every register and refresh token will need to check if its valid.
I see no way around this beause I need account emails to be unique, but each org gets their own db. So because of that,
I think I need a master db that holds a list of accounts. 