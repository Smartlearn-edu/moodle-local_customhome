### 📋 Prompt to Implement Moodle Login Detection on the External Site

**Context:**
We have a Moodle LMS instance and a separate external website. We want the external website's navigation bar to dynamically change based on whether the user is logged into Moodle. 
- If the user is logged in, hide the "Login" button and show a "Dashboard" button.
- If the user is NOT logged in, show the "Login" button and hide the "Dashboard" button.

**What is already done:**
I have already placed a PHP endpoint named `login_status.php` in the root directory of the Moodle installation. This script returns a JSON response: `{"loggedin": true}` or `{"loggedin": false}` based on the Moodle session.

**Your Task:**
Write the frontend JavaScript code and HTML structure for the external website to consume this endpoint.

**Requirements:**
1.  **HTML Structure:** Define two buttons with IDs `login-btn` and `dashboard-btn`. Ensure `dashboard-btn` is hidden by default using CSS (e.g., `display: none;`).
2.  **JavaScript Fetch Logic:** Write a `fetch` request that runs when the DOM is fully loaded.
3.  **Endpoint URL:** The fetch request must target `https://[YOUR_MOODLE_DOMAIN]/login_status.php`. *(Note to dev: Replace placeholder with actual domain).*
4.  **Credentials (CRITICAL):** The `fetch` request MUST include `credentials: 'include'` in its options. This ensures that the browser sends the Moodle session cookies along with the request. Without this, Moodle will always think the user is logged out.
5.  **UI Updating:** 
    *   If `data.loggedin` is true, change `login-btn` display to `none` and `dashboard-btn` display to `block` (or `flex` depending on the CSS framework).
    *   If `data.loggedin` is false (or if the fetch request fails/errors out), ensure `login-btn` is visible and `dashboard-btn` is hidden.
6.  **CORS Handling Note:** Please advise on what domains both sites are running on. If they are on different root domains (e.g., `siteA.com` and `moodleB.com`), we need to configure Cross-Origin Resource Sharing (CORS) headers in the PHP script, and potentially adjust Moodle's cookie settings (SameSite=None) to allow cross-site cookies. If they are on subdomains (e.g., `www.site.com` and `moodle.site.com`), the integration is much simpler.
