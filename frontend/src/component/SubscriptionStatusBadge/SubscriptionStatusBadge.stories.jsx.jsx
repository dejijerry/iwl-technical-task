import { SubscriptionStatusBadge } from "./SubscriptionStatusBadge";

export default {
  title:     "Components/SubscriptionStatusBadge",
  component: SubscriptionStatusBadge,
  tags:      ["autodocs"],
};

export const Active = {
  args: { status: "active", planName: "Professional", expiresAt: "2027-01-15", daysUntilExpiry: 365 },
};

export const ExpiringSoon = {
  args: { status: "expiring_soon", planName: "Standard", expiresAt: "2026-05-20", daysUntilExpiry: 17 },
};

export const Expired = {
  args: { status: "expired", planName: "Basic", expiresAt: "2026-03-01", daysUntilExpiry: -60 },
};

export const Cancelled = {
  args: { status: "cancelled", planName: "Enterprise", expiresAt: "2026-02-28", daysUntilExpiry: -90 },
};