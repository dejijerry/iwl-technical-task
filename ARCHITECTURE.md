# IWL Backend Developer Technical Task — Architecture Documentation

## System Overview

This system supports a multi-tenant SaaS platform for monitoring IoT devices
(Intellisonde DI) deployed across various client locations.

## Multi-Tenancy Strategy

Tenant isolation is implemented using a **shared database, separate rows** approach,
enforced at the application layer. Every resource (locations, devices, subscriptions,
orders) carries a `tenant_id` foreign key. The `DeviceService` validates tenant ownership
on every request before returning data, ensuring no cross-tenant data leakage.

## Entity Relationships


Tenant (1) ──< Location (N)
Tenant (1) ──< Device (N)
Location (1) ──< Device (N)
Device (1) ──< TelemetryRecord (N)   — time-series, one per reading
Device (1) ──< Subscription (N)      — history preserved
Device (1) ──< Order (N)             — replacement/repair history


## Key Design Decisions

| Decision | Rationale |
|----------|-----------|
| Shared DB, row-level isolation | Simpler ops at scale vs schema-per-tenant |
| TelemetryRecord as append-only time series | Preserves full history for analytics |
| Service Pattern | Keeps controllers thin, business logic testable in isolation |
| SQLite for demo | Zero-config setup for reviewers |
| `latestOfMany()` relationships | Efficient single-query access to current state |
| Soft deletes on Tenant/Location/Device | Audit trail preserved, safe deletion |

## API Design

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/api/v1/devices` | GET | Returns all devices widget payload |

| `/api/v1/devices/{id}/status` | GET | Returns full widget payload |

| `/api/v1/devices/{id}/telemetry` | POST | Simulates IoT webhook |

## Assumptions

- Tenant identification via `X-Tenant-ID` header (production would use JWT claims)
- One active subscription per device at a time
- Telemetry arrives frequently; only latest record powers the UI widget
- Sensor lifespan % of 15 (red in Figma) = critical status threshold


