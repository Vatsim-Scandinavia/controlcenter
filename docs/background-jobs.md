---
icon: material/table-refresh
---

To support all the functionality, Control Center relies on scheduled background jobs for certain tasks.
These tasks must run regularly for Control Center to work as expected.

## Scheduled tasks

A selection of important scheduled tasks include:

- All trainings with status In Queue or Pre-Training are given a continued interest request each month, and a reminder after a week.
- [ATC activity](./activity.md) for Members and Visitors is refreshed every night at 01:00 with data from the VATSIM Data API. It counts hours within the qualification period, back from today.
- Daily member cleanup: if a Member leaves the division, Control Center closes their trainings. The same goes for mentors. This does not apply to Visitors. The job does not change ATC activity, since a Member's activity stops counting as soon as they leave.
- Member data, including the VATSIM rating held, is refreshed daily at 04:00 from your OAuth provider. A rating upgrade granted by VATSIM can therefore take up to a day to show in Control Center.
- Roster sync keeps the Division roster in step with your active members. Members with a recently completed [rating upgrade task](./concepts/tasks.md) are never removed, since their local rating is only waiting to catch up. See [Roster Sync](./integrations/vateud.md#roster-sync) for the exact window.
