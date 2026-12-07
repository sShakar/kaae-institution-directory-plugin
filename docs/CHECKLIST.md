# Test Checklist

Tested on a local XAMPP site: WordPress 7.1.5, PHP 8.5, Secure Custom Fields, Twenty Twenty-Five (child theme).
`WP_DEBUG`, `WP_DEBUG_LOG` and `SCRIPT_DEBUG` were on during all tests.

Test accounts: `test-editor` (Editor), `test-author` (Author), `test-subscriber` (Subscriber) and the site Administrator.

## Permissions

| Check | Administrator | Editor | Author | Subscriber |
|---|---|---|---|---|
| Sees the **Institutions** menu | ✅ | ✅ | ❌ | ❌ |
| Creates a new institution | ✅ | ✅ | ❌ | ❌ |
| Edits a published institution | ✅ | ✅ | ❌ | ❌ |
| Publishes / deletes institutions | ✅ | ✅ | ❌ | ❌ |
| Reads private institutions | ✅ | ✅ | ❌ | ❌ |
| Manages Institution Types | ✅ | ✅ | ❌ | ❌ |
| Opening `edit.php?post_type=kaae_institution` | Allowed | Allowed | — | **403** "Sorry, you are not allowed to access this page." |
| Opening the AUK edit screen | Allowed | Allowed (saved successfully) | — | **403** "Sorry, you are not allowed to edit this item." |
| Updating AUK through the REST API | — | — | — | **403** `rest_cannot_edit` |

The ✅/❌ rows were checked with `user_can()` for each test account, and the 403 rows by logging in as `test-subscriber`. Anonymous REST create requests return **401**.

## Publication statuses

| Check | Result |
|---|---|
| Published records appear in the directory | ✅ AUK and CUE listed |
| Draft record appears in the directory | ❌ not listed (correct) |
| Private record appears in the directory | ❌ not listed, even for logged-in admins (correct) |
| Draft profile URL for a visitor | **404** |
| Private profile URL for a visitor | **404** |
| Private profile URL for a Subscriber | **404** |
| Public REST API (`/wp/v2/kaae_institution`) | Returns only the 2 published records |
| Editing a record in the dashboard updates the directory and profile | ✅ no code changes needed |

## Empty fields

| Check | Result |
|---|---|
| No contact email | The "Contact email" row is not printed |
| No website and no email | The whole "Contact Details" section is left out |
| No logo | No `<img>` printed, so no broken image |
| No phase status | The status badge and the date row are left out |
| Invalid website or email somehow stored | Not linked (validated with `wp_http_validate_url()` / `is_email()` before output) |
| Empty labels on the profile | 0 found |

## Validation and conditional logic

| Check | Result |
|---|---|
| Save without acronym, city or phase | Blocked; SCF shows "required" errors |
| Acronym `a u k!` | Blocked: "Use 2–15 characters: letters, numbers, "&" or "-", starting with a letter" |
| Contact email `not-an-email` | Blocked: "'not-an-email' is not a valid email address" |
| Website without `https://` | Blocked by the SCF URL field |
| Phase status empty | "Relevant accreditation date" hidden and not required |
| Phase status selected | Date field shown and required |
| Logo over 2 MB or wrong file type | Rejected by the image field |

## Accreditation history (Repeater)

| Check | Result |
|---|---|
| "Accreditation History" tab with the Repeater shows on the edit screen | ✅ (as test Editor) |
| Saving an empty row | Blocked: "Date value is required", "Action title value is required" |
| Adding a row (August 1, 2026, "Repeater test row") and saving | Shown on the public profile right away |
| Row order on the profile | Newest first (Aug 1 → Jul 7 → Mar 2), whatever order the rows were added in |
| Row with no description | Title and date shown; no empty description printed |
| Institution with no history rows | "Accreditation History" section not printed |
| Dates | Formatted with the site date format; `<time datetime="2026-07-07">` for machines |
| Kurdish/Arabic history row, RTL, 375px | Timeline line and dots move to the right side; no horizontal scroll |
| Re-running the sample import | Replaces the rows instead of adding duplicates (3 → 2 rows) |

## Responsive layout and right-to-left text

| Check | Result |
|---|---|
| Desktop (1400px) directory | Cards in a grid, several per row |
| Mobile (375px) directory | One card per row; page width 375px, no horizontal scroll |
| Mobile profile | Detail rows stack (label above value) |
| Long Arabic/Kurdish name and description (`rtl-test.json`) | Wraps cleanly; no overflow on mobile |
| Page switched to `dir="rtl"` | Layout mirrors (logical CSS properties); Arabic/Kurdish text right-aligned |
| Arabic/Kurdish text inside an English (LTR) page | Displays right-to-left thanks to `dir="auto"` |

## Debugging

| Check | Result |
|---|---|
| `wp-content/debug.log` after all tests | No notices, warnings or errors from this plugin |
| Plugin active without SCF | Directory and profiles still work; admin notice shown; no PHP errors |
