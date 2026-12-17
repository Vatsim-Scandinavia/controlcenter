---
icon: material/pulse
---

# ATC Activity

Control Center automatically tracks the controlling activity of your members and visitors to decide who is **active** as ATC. Being active decides who may control online, who may create bookings, who appears as active on the rosters, and who can be named in feedback. It can also affect API synchronizations and endorsement validity.

Control Center stores facts per user and area: the hours, the end of any grace period, and whether the nightly check has made the area inactive (`atc_active`). Whether a user is active is worked out from these facts each time it is needed, so changes such as a revoked Visiting endorsement take effect at once.

## Members and Visitors

- A **Member** is a controller in your division. In subdivision mode, this is your own subdivision and the other subdivisions accepted for training (**Subdivisions accepted for training** in the settings). A Member's activity counts in every area.
- A **Visitor** is a controller outside your division with a valid (not revoked, not expired) **Visiting** endorsement. A Visitor's activity only counts in the areas their Visiting endorsement covers.

A Visiting endorsement alone does not let a Visitor control online or create bookings. Visitors must be active, like Members.

If a Member leaves your division, their activity stops counting at once. If they come back, it counts again, and the nightly jobs judge it as usual.

## How it works

The activity tracking system runs in two distinct phases via background jobs.

### 1. Data Collection

This job runs periodically to fetch raw session data.

- **Source**: It queries the public **VATSIM Data API** to retrieve ATC sessions for your Members and Visitors rated S1 or above. No personal tokens are required for this.
- **Scope**: It looks back a configurable number of months defined by the `atcActivityQualificationPeriod`.
- **Filtering**: It filters sessions based on the **Callsigns** defined for your Areas (FIRs/ACCs). Only time spent on positions matching your facility's prefixes is counted. For a Visitor, only the areas their Visiting endorsement covers are collected.
- **Storage**: The accumulated hours are stored per user, per area. Because the API query is already scoped to the qualification window, the stored hours reflect activity within that period.
- **New areas**: A Member gets a record in an area once they have hours there. A Visitor gets a record in each endorsed area at once, with a 30-day grace period, even without hours.

### 2. Status Evaluation

This job checks the collected data and makes areas inactive where the user no longer qualifies. It only looks at areas where the user's activity counts.

A user is considered **Active** if they meet **either** of the following criteria:

1. **Grace Period**: The user has a `Grace Period` that has not yet ended. How this is evaluated depends on the **Activity Mode**:
    - **Total Hours**: if *any* area where the user's activity counts is in grace, the user is fully protected.
    - **Per Area**: each area's grace period is evaluated independently.
2. **Minimum Hours**: The user has accumulated enough controlling hours to meet the `atcActivityRequirement` (default: 10 hours) within the qualification period. In **Total Hours** mode, only hours in areas where the user's activity counts are added up.

If a user fails both checks:

- The area (or in **Total Hours** mode, every area where their activity counts) is made inactive.
- They receive an **inactivity notification**. In **Total Hours** mode, one notification is sent per user. In **Per Area** mode, a notification is sent for each area that goes inactive.
- If configured, they may be removed from external rosters (see [Division Integrations](integrations/vateud.md)) during the next synchronization.

## Grace periods

A grace period keeps a user active while they log hours. Control Center stores when it ends.

- **Completing a training** gives a Member a grace period of **Grace Period Duration** months in the training's area.
- **Creating a Visiting endorsement** gives the Visitor 30 days of grace in each area it covers. This also applies when an endorsement is replaced to change areas, and to a returning Visitor with old inactive areas.
- **The first data collection** for a Visitor in an endorsed area gives the same 30 days.

A new grace period never shortens one that is already running. Changing **Grace Period Duration** only affects grace periods given after the change.

## Visitors

- A Visitor's hours are only collected for the areas their Visiting endorsement covers, and only those hours count.
- When their Visiting endorsement is revoked or expires, their activity in its areas stops counting at once. Reactivation does not bring it back while no valid Visiting endorsement covers the area.
- The roster for an area lists its Visitors with a **Visiting** label and their status in that area. A Visitor stays listed after their endorsement expires, until it is revoked.

## Configuration

You can customize the activity logic in **Administration > Settings**:

- **ATC Activity Requirement**: Minimum hours required (default: 10).
- **ATC Activity Qualification Period**: How far back to count hours (default: 12 months).
- **Grace Period Duration**: Duration of the grace period given when a training is completed (default: 12 months). Changing it does not affect grace periods already running.
- **Activity Mode**: Whether activity is calculated based on **Total Hours** (sum of all areas where the user's activity counts) or **Per Area** (requiring hours in specific areas to remain active there).
- **Allow Reactivation**: When enabled, users whose areas are inactive are included in the data collection job, allowing them to regain active status by accumulating hours. When disabled, only currently-active users have their hours updated, plus Visitors with an endorsed area that has no record yet.
