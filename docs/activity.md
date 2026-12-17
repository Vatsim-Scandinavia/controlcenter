---
icon: material/pulse
---

# ATC Activity

Control Center tracks how much your Members and Visitors control, and uses it to decide who is **ATC active**. Being ATC active decides who may control and book positions, who shows as active on the rosters, and who your division's roster and endorsements sync with.

## Members and Visitors

- A **Member** is a controller in your division. In subdivision mode, this means your own subdivision plus the subdivisions under **Subdivisions accepted for training** in the settings.
- A **Visitor** is a controller outside your division with a current **Visiting** endorsement, one that is neither revoked nor expired.

Activity only counts in some areas:

- A Member's activity counts in every area.
- A Visitor's activity counts only in the areas their Visiting endorsement covers.

This page calls the hours in those areas **counted activity**. Hours in other areas are ignored.

Control Center applies these rules each time it needs them. If a Member leaves your division, or a Visiting endorsement is revoked or expires, their activity stops counting at once. If the Member comes back, or the Visitor gets a new Visiting endorsement, it counts again.

## What being ATC active affects

- **Controlling online**: a controller may control a position if they are ATC active in its area, have an active training in that area, or recently completed a standard training. With **Send inactive controller login warnings** turned on, Control Center emails a controller who logs on without meeting this, with a copy to area staff.
- **Visitors**: a Visiting endorsement alone does not let a Visitor control online or book. Visitors must be ATC active, like Members.
- **Creating bookings**: the user must be ATC active and rated S1 or above. Users with a training in Pre-Training or later, and staff who manage bookings, may also book.
- **Which positions**: users may book positions up to their rating. In **Per Area** mode, the position's area must be one where they are ATC active. In **Total Hours** mode, an ATC active user may book in any area where their activity counts: every area for a Member, only the endorsed areas for a Visitor. With **Allow inactive controlling** on, inactive users who may still book can do so in those areas too. A user in training may also book positions in their training's area.
- **Feedback**: the controller picker lists only controllers allowed to control online, and Control Center refuses others. Existing feedback may keep naming a controller who has since gone inactive.
- **Rosters**: each area's roster shows whether each controller is ATC active there. Visitors have a **Visiting** label.
- **User list**: the active flag shows for users rated S1 or above who are ATC active.
- **Division sync**: if configured, controllers who are not ATC active are removed from the division roster and their endorsements are not synced. See [Division Integrations](integrations/vateud.md).

## How Control Center decides

The rule depends on **Activity Mode**: the **Activity based on total hours** setting. Turned on, it is **Total Hours** mode; turned off, **Per Area** mode.

- **Total Hours**: a user is ATC active if they have enough counted activity summed across their areas, or a grace period running in any area where their activity counts. Their status is the same in each area where their activity counts.
- **Per Area**: each area stands alone. A user is ATC active in an area if they have enough hours there or a grace period running there.

"Enough" means at least the **Activity Requirement** (default: 10 hours) within the **Qualification Period** (default: 12 months).

The nightly check makes areas inactive, and only [reactivation](#3-reactivation) or a new grace period turns them back on. In **Per Area** mode, the user is inactive in that area until then. In **Total Hours** mode, one inactive area does not matter while another area that counts is active.

## Grace periods

A grace period keeps a user ATC active while they build up hours. It is set per area and ends on a fixed date.

- **Completing a training** gives a Member a grace period of **Grace Period** months (default: 12) in the training's area. Signing off one rating of a training does the same. In **Total Hours** mode, familiarisation trainings give no grace period.
- **Creating a Visiting endorsement** gives the Visitor 30 days of grace in each area it covers. This includes a new endorsement that replaces a revoked one.
- **The first data collection** in an endorsed area with no record yet gives a Visitor the same 30 days.

Only users rated S1 or above get the Visitor grace period. A Visitor with no rating gets none.

A new grace period never shortens one already running. Changing **Grace Period** only affects grace periods given after the change.

## How it works

A background job runs every night at 01:00. It collects hours, checks who has gone inactive, and, if allowed, reactivates users who have logged enough hours again. It then syncs with the division API and sends reminders, if those are turned on.

### 1. Data collection

- **Source**: the public **VATSIM Data API**, which needs no personal tokens.
- **Who**: Members and Visitors rated S1 or above. Users with no active area are left out, unless **Allow automatic re-activation of inactive controllers** is on. A Visitor with an endorsed area that has no record yet is always included.
- **Window**: sessions within the **Qualification Period**.
- **Areas**: only sessions on positions matching the callsigns of your areas count. For a Visitor, only the areas their Visiting endorsement covers.
- **Storage**: hours are stored per user and area.
- **New areas**: a Member gets a record in an area once they have hours there. That record starts inactive until reactivation or a grace period. In **Total Hours** mode its hours still count towards the total. A Visitor gets an active record in each endorsed area at once, with a 30-day grace period, even without hours.

### 2. Inactivity check

The check only looks at areas where the user's activity counts. Areas where it does not count are left as they are.

- **Total Hours**: if the user's counted activity falls short and no grace period is running in any of those areas, every area where their activity counts is made inactive. The user gets one **inactivity notification**.
- **Per Area**: each area with too few hours and no grace period is made inactive. The user gets one inactivity notification per area.

The notification tells the user whether they may still control. This depends on the **Allow inactive controlling** setting.

### 3. Reactivation

With **Allow automatic re-activation of inactive controllers** turned on, inactive areas are turned back on once the user has enough counted activity again: summed across areas in **Total Hours** mode, or in that area in **Per Area** mode. With it turned off, only a completed training (or, for a Visitor, a new Visiting endorsement) makes an inactive user active again.

### 4. Inactivity reminders

With **Inactivity Reminder** set above 0, Control Center warns users before they go inactive. It sends a reminder for each active area where:

- the user's activity counts,
- their hours there are below the **Inactivity Reminder** hours,
- no grace period is running, or it ends within 5 months (with the default 12-month **Grace Period**), and
- they have not had a reminder for that area in the last 30 days.

## Visitors on the roster

An area's roster lists its Visitors with a **Visiting** label and their status in that area. A Visitor stays listed after their endorsement expires, until it is revoked. Their activity stops counting when it expires, so they show as inactive.

## Settings

Change these in **Administration > Settings**:

- **Activity Requirement**: hours needed within the qualification period (default: 10).
- **Qualification Period**: how many months back hours count (default: 12).
- **Grace Period**: months of grace given for a completed training (default: 12). Changing it does not affect grace periods already running.
- **Inactivity Reminder**: hours below which a reminder is sent. Set 0 to turn reminders off.
- **Activity based on total hours**: on for **Total Hours** mode, off for **Per Area** mode.
- **Send inactive controller login warnings**: email inactive controllers who log on, with a copy to area staff.
- **Allow automatic re-activation of inactive controllers**: collect hours for inactive users too, and make them active again once they have enough. Data collection takes longer with this on.
- **Allow inactive controlling**: decides whether the inactivity notification tells the user they may still control.
