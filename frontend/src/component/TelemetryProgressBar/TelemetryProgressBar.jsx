export function TelemetryProgressBar({
  label,
  percentage,
  daysRemaining,
  status = "healthy",
}) {
  const colorMap = {
    healthy:  { bar: "bg-green-500",  text: "text-green-600",  bg: "bg-green-50"  },
    warning:  { bar: "bg-yellow-400", text: "text-yellow-600", bg: "bg-yellow-50" },
    critical: { bar: "bg-red-500",    text: "text-red-600",    bg: "bg-red-50"    },
  };

  const colors = colorMap[status] || colorMap.healthy;

  return (
    <div className={`rounded-xl p-4 ${colors.bg} border border-opacity-20`}>
      <div className="flex justify-between items-center mb-2">
        <span className="text-sm font-semibold text-gray-700">{label}</span>
        <span className={`text-xs font-bold px-2 py-0.5 rounded-full ${colors.text} bg-white`}>
          {daysRemaining} days
        </span>
      </div>

      <div className="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
        <div
          className={`h-2.5 rounded-full transition-all duration-500 ${colors.bar}`}
          style={{ width: `${Math.min(percentage, 100)}%` }}
          role="progressbar"
          aria-valuenow={percentage}
          aria-valuemin={0}
          aria-valuemax={100}
        />
      </div>

      <div className="flex justify-between mt-1">
        <span className="text-xs text-gray-400">0%</span>
        <span className={`text-xs font-bold ${colors.text}`}>{percentage}%</span>
      </div>
    </div>
  );
}