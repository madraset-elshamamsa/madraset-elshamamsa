# Security Architecture & Data Protection

This article outlines the security framework of **Madraset El Shamamsa**. Our security strategy balances user privacy, data integrity, and robust protection against common web vulnerabilities, all while operating within the technical constraints of a shared hosting environment.

## 1. Security Philosophy

We prioritize a "Privacy-First" approach. By minimizing the collection of sensitive data and utilizing modern cryptographic standards, we ensure that even in the unlikely event of a breach, user impact is strictly limited.

Key principles include:

- **Zero Plaintext**: No passwords or sensitive identifiers are ever stored in readable format.
- **Session-Based Identity**: Using secure, short-lived session tokens instead of persistent user IDs in cookies.
- **Edge-First Defense**: Leveraging Cloudflare for bulk traffic filtering and DDoS mitigation.

---

## 2. User Authentication & Session Management

We have transitioned from legacy authentication methods to a secure, modern system that protects user credentials and prevents session hijacking.

### Password Security (Bcrypt)

Passwords are never stored directly. We use **Bcrypt**, which includes a unique per-user salt and a configurable work factor (cost) to protect against rainbow table and brute-force attacks.

**Legacy Migration Path:**
To ensure a smooth transition for long-time users without forcing a password reset, we implemented a "Hash-on-Login" strategy:

1. User logs in with an old plaintext password.
2. System verifies the plaintext against the legacy column.
3. System immediately generates a Bcrypt hash and updates the database.
4. The legacy plaintext entry is wiped.

### Secure Sessions

We replaced simple cookie-based `UserID` tracking with a robust database-backed session manager.

- **Tokens**: Sessions are identified by a **UUID v4** (randomly generated).
- **Storage**: Session metadata (IP address, User Agent, Expiry, Revocation status) is stored in the `sessions` table.
- **Cookies**: The session ID is stored in a cookie with the following security flags:
  - `HttpOnly`: Prevents JavaScript from accessing the cookie (mitigates XSS).
  - `Secure`: Ensures the cookie is only sent over HTTPS.
  - `SameSite=Lax`: Protects against Cross-Site Request Forgery (CSRF).

```mermaid
sequenceDiagram
    participant User
    participant App as Browser
    participant Server as PHP Backend
    participant DB as MySQL

    User->>App: Submits Login Form
    App->>Server: POST /api/auth/login
    Server->>DB: Verify Bcrypt Hash
    DB-->>Server: Match Found
    Server->>Server: Generate UUID v4
    Server->>DB: Store Session (IP, UserAgent, Expire)
    Server-->>App: Set-Cookie: session_id=uuid; HttpOnly; Secure
    App-->>User: Redirect to Dashboard
```

---

## 3. Infrastructure & Network Security

Our network layer is designed to filter out malicious traffic before it ever reaches our primary backend.

### Cloudflare Edge Protection

- **SSL/TLS**: All traffic is encrypted in transit using modern TLS protocols.
- **DDoS Mitigation**: Cloudflare automatically absorbs and mitigates volumetric attacks.
- **Rate Limiting**: We enforce rate limits on our `/api/*` routes to prevent credential stuffing and API abuse.

### CORS & Security Headers

We control cross-origin access and enforce browser-level security policies through our `.htaccess` configuration.

- **CORS**: We only allow requests from trusted subdomains (e.g., `al7an`, `manhag`) and local development environments.
- **HSTS**: Forces the browser to communicate only over HTTPS for a year (`max-age=31536000`).
- **X-Frame-Options**: Set to `DENY` to prevent clickjacking attacks.
- **X-Content-Type-Options**: Set to `nosniff` to prevent MIME-type sniffing.

---

## 4. Application-Level Defense

We implement defense-in-depth within our PHP code to neutralize common OWASP Top 10 vulnerabilities.

### SQL Injection Protection

We exclusively use **PDO (PHP Data Objects)** with real prepared statements. By disabling emulation (`ATTR_EMULATE_PREPARES => false`), we ensure that user input is never parsed as part of the SQL command.

```php
// Example of secure database interaction
$db = Database::getInstance();
$user = $db->selectOne(
    "SELECT * FROM BasicInfo WHERE Mail = ?",
    [$userInputEmail]
);
```

### XSS Mitigation

Cross-Site Scripting (XSS) is prevented through a two-step process:

1. **Input Sanitization**: Filters out dangerous tags and scripts from user-submitted data.
2. **Context-Aware Output Escaping**: All data rendered in HTML is passed through `htmlspecialchars` to ensure it is treated as text, not code.

### CSRF Protection

Sensitive actions (like login, password reset, and profile updates) are protected by site-wide CSRF tokens. Each restricted route requires a valid token that matches the user's current session.

---

## 5. Deployment Constraints & Solutions

As we are currently hosted on **Awardspace**, we face certain environment limitations, such as the lack of a secure way to manage environment variables outside of the project root.

**Mitigation:**

- **File Protection**: We use `.htaccess` rules to explicitly block access to `config.php`, `.env`, and other sensitive files.
- **Database Access**: Periodic rotation of database credentials and IP-restricted access where supported.

---

## 6. Future Roadmap

- **OAuth 2.0 Integration**: Enabling "Login with Google" to reduce our reliance on managing user passwords.
- **Magic Links**: Implementing passwordless login via email for enhanced convenience and security.
- **Content Security Policy (CSP) Hardening**: Moving away from inline scripts/styles to allow for a strict CSP without `'unsafe-inline'`.
- **Advanced Rate Limiting**: Implementing custom backend rate limiting based on IP and UserID to augment Cloudflare's edge protection.
