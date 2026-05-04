import { TelemetryProgressBar } from "./TelemetryProgressBar";

export default {
  title:     "Components/TelemetryProgressBar",
  component: TelemetryProgressBar,
  tags:      ["autodocs"],
};

export const BatteryHealthy = {
  args: { label: "Battery", percentage: 79, daysRemaining: 79, status: "healthy" },
};

export const BatteryWarning = {
  args: { label: "Battery", percentage: 22, daysRemaining: 22, status: "warning" },
};

export const BatteryCritical = {
  args: { label: "Battery", percentage: 8,  daysRemaining: 8,  status: "critical" },
};

export const SensorHealthy = {
  args: { label: "Sensor Lifespan", percentage: 75, daysRemaining: 90, status: "healthy" },
};

export const SensorCritical = {
  args: { label: "Sensor Lifespan", percentage: 15, daysRemaining: 15, status: "critical" },
};