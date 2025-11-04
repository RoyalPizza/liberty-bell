CREATE TABLE accounts (
    Id INTEGER PRIMARY KEY,
    AccountNumber TEXT,
    Email TEXT,
    Company TEXT,
    Street TEXT,
    City TEXT,
    State TEXT,
    Zip TEXT,
    Phone TEXT,
    Active INTEGER,
    CreatedOn TEXT DEFAULT (datetime('now'))
);