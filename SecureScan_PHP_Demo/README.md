# SecureScan AI - Intentionally Vulnerable PHP Demo

**Training/scan-only code. Do not host, deploy, or run these PHP endpoints.**

Contains exactly **20 small PHP files** and **25 intentionally planted vulnerability examples** for a static-analysis demo. Some snippets intentionally omit database setup because they are scanner fixtures, not a runnable application.

## Demo narrative
1. Scan the directory or push the files to a **private demo Git repository** and scan its URL.
2. Open `01_customer_lookup.php` to explain how untrusted input can affect a customer database query.
3. Open `11_admin_ping.php` to explain the risk of passing user input to a shell command.
4. Show AI-suggested fixes: parameterized SQL, command execution avoidance/allowlists, output encoding, validated file paths and secure uploads.
5. Show dashboard, remediation and notification workflow.

`FINDINGS_MANIFEST.json` lists the **25 planted cases**. The scanner may report a different count due to its detection rules, grouping, and false positives. This is synthetic demo code, not findings from a real organization.

**Safety:** no actual webshell is included; `11_admin_ping.php` and `12_backup_tool.php` illustrate PHP-to-shell command injection as static code examples.
