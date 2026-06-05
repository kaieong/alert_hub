# AlertHub — Bug Resolution Report

This report documents the root causes and fixes for bugs identified in the legacy `AlertMetrics` module.

---

### **AH-101: Metrics dashboard shows wrong numbers**
| Field | Description |
|-------|-------------|
| **Ticket** | AH-101 |
| **Root Cause** | `MetricsAggregator.php` (lines 17, 34, 60, 74) lacked project-level scoping. Queries for daily counts and hourly breakdowns were performed globally across all organizations, and cache keys were shared between projects. |
| **Fix Applied** | Updated `getDailyAlertCount`, `getHourlyBreakdown`, and `getAlertCountForWindow` to accept a `projectId`. Scoped the underlying Eloquent queries to the project and included the project ID in all cache keys. |
| **Regression Test** | Create alerts in two different projects on the same day. Verify that `getDailyAlertCount` for Project A returns only its own alerts and doesn't change after alerts are added to Project B. |
| **Prevention** | Mandatory code reviews for any metrics-related logic to ensure multi-tenancy scoping is consistently applied to both DB queries and cache keys. |

---

### **AH-102: Webhooks create duplicate subscribers**
| Field | Description |
|-------|-------------|
| **Ticket** | AH-102 |
| **Root Cause** | `SubscriberResolver.php` (lines 33, 44) only checked for existing subscribers by `email`. Monitoring webhooks without emails failed to find existing records. Furthermore, the cache lock key used `email`, causing collisions for all email-less webhooks. |
| **Fix Applied** | Enhanced lookup to check for `external_id` first, then `email`. Updated the lock key to include the project ID and a hash of the identifier (`external_id` or `email`) to ensure uniqueness across projects and identification methods. |
| **Regression Test** | Send multiple concurrent webhooks for the same `external_id` (without email). Verify that only one subscriber record is created and all subsequent webhooks resolve to that record. |
| **Prevention** | Use unique database constraints on `(project_id, external_id)` and `(project_id, email)` as a final line of defense against race conditions. |

---

### **AH-103: Alert digests missing delivery window**
| Field | Description |
|-------|-------------|
| **Ticket** | AH-103 |
| **Root Cause** | `AppServiceProvider.php` (lines 64-66) registered listeners in the wrong order. `CalculateDigestWindow` requires the `reference_id` set by `GenerateDigestId`, but it was executing first. |
| **Fix Applied** | Reordered the listeners in the `DigestScheduled` event mapping so that `GenerateDigestId` runs before `CalculateDigestWindow`. |
| **Regression Test** | Trigger the digest scheduler and inspect the `DigestScheduled` event object. Verify that `scheduledWindow` is populated with a value (e.g., "immediate" or "next_batch"). |
| **Prevention** | Use listener priority or documentation to clearly define dependencies between listeners in a pipeline. |

---

### **AH-104: Only first alert digest processed per subscriber**
| Field | Description |
|-------|-------------|
| **Ticket** | AH-104 |
| **Root Cause** | `ProcessAlertDigest.php` (line 77) used a `uniqueId` consisting only of `subscriberId` and `date`. Combined with `$uniqueFor = 10`, this prevented multiple distinct batches of alerts from being processed within the same 10-second window. |
| **Fix Applied** | Updated `uniqueId()` to include a hash of the `alertIds` array, ensuring that distinct batches for the same subscriber are queued and processed separately. |
| **Regression Test** | Dispatch 3 digest jobs for the same subscriber within 10 seconds, each with a different set of alert IDs. Verify that all 3 jobs are successfully queued and executed. |
| **Prevention** | Always include all parameters that define a unique unit of work in the `uniqueId()` method of unique jobs. |

---

### **AH-105: Inconsistent engagement scores**
| Field | Description |
|-------|-------------|
| **Ticket** | AH-105 |
| **Root Cause** | `EngagementScorer.php` (line 27) used a cache key `engagement::{$subscriberId}` that did not differentiate between "realtime" and "digest" contexts. The last calculated score for any context would overwrite the cache for all contexts. |
| **Fix Applied** | Updated the cache key to include the context: `engagement::{$subscriberId}::{$context}`. |
| **Regression Test** | Calculate a "realtime" score, then a "digest" score for the same subscriber. Verify that the scores remain distinct and don't overwrite each other in the cache. |
| **Prevention** | Ensure cache keys are sufficiently granular to account for all input parameters that affect the output. |