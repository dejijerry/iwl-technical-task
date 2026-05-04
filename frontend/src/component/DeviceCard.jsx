import React from 'react';

const DeviceCard = ({ device }) => {
  const isCritical = device.telemetry.sensor.days_remaining <= 2;

  return (
    <div className="w-[500px] h-[250px] bg-indigo-900 rounded-xl overflow-hidden flex flex-col text-white shadow-2xl font-sans">
      {/* UPPER PART (60%) */}
      <div className="h-[60%] p-6 flex flex-col justify-between">
        <div className="flex justify-between items-start">
          <div>
            <p className="text-[10px] text-indigo-300 uppercase tracking-widest">{device.location.name}</p>
            <h2 className="text-2xl font-bold">{device.device.type}</h2>
          </div>
          <div className="flex gap-2">
             {/* Simple Status Dots */}
             <div className="w-3 h-3 rounded-full bg-green-400"></div>
             <div className="w-3 h-3 rounded-full bg-green-400"></div>
             <div className={`w-3 h-3 rounded-full ${device.telemetry.battery.percentage < 20 ? 'bg-red-500' : 'bg-green-400'}`}></div>
          </div>
        </div>

        <div className="grid grid-cols-2 gap-6">
          <div>
            <div className="flex justify-between text-[10px] mb-1">
              <span>BATTERY CHARGE</span>
              <span>{device.telemetry.battery.days_remaining} DAYS</span>
            </div>
            <div className="h-1.5 w-full bg-indigo-800 rounded-full">
              <div className="h-full bg-green-400 rounded-full" style={{ width: `${device.telemetry.battery.percentage}%` }}></div>
            </div>
          </div>
          <div>
            <div className="flex justify-between text-[10px] mb-1">
              <span>SENSOR PACK</span>
              <span className={isCritical ? 'text-red-400' : ''}>{device.telemetry.sensor.days_remaining} DAYS</span>
            </div>
            <div className="h-1.5 w-full bg-indigo-800 rounded-full">
              <div className={`h-full rounded-full ${isCritical ? 'bg-red-500' : 'bg-green-400'}`} style={{ width: `${device.telemetry.sensor.percentage}%` }}></div>
            </div>
          </div>
        </div>
      </div>

      {/* LOWER PART (40%) */}
      <div className="h-[40%] bg-indigo-950/60 p-6 flex justify-between items-center border-t border-indigo-800">
        <div>
          <p className="text-[10px] text-indigo-400 uppercase tracking-widest">Device Plan</p>
          <div className="flex items-center gap-2">
            <span className="font-semibold">{device.subscription.plan_name}</span>
            <span className="text-[9px] border border-green-500/50 text-green-400 px-1 rounded">SUBSCRIBED</span>
          </div>
        </div>
        <div className="text-right">
           <p className="text-[10px] text-indigo-400 uppercase tracking-widest mb-1">Replacement Status</p>
           {device.replacement_order ? (
             <span className="text-sm">Delivered on {device.replacement_order.date}</span>
           ) : (
             <button className="bg-blue-600 px-4 py-2 rounded text-xs font-bold uppercase tracking-tighter">Order Now</button>
           )}
        </div>
      </div>
    </div>
  );
};

export default DeviceCard;
