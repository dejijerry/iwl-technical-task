import React from 'react';

const SingleDevice = ({ deviceData }) => {
  if (!deviceData) return null;

  const { device, location, telemetry, subscription, replacement_order } = deviceData;
  const isSensorWarning = telemetry?.sensor?.status === 'warning';
  const isBatteryLow = telemetry?.battery?.percentage < 20;

  return (
    <div className="w-[500px] h-[250px] bg-indigo-900 rounded-xl overflow-hidden shadow-2xl flex flex-col text-white font-sans border border-indigo-700">
      
      {/* UPPER PART (60%) */}
      <div className="h-[60%] p-6 flex flex-col justify-between">
        <div className="flex justify-between items-start">
          <div className="max-w-[70%]">
            <div className="flex items-center gap-2 text-[12px] mb-1">
              <i className="fa fa-map-marker"></i>
              <span className="tracking-widest truncate">{location?.name}</span>
            </div>
            <h2 className="text-2xl text-gray-400 font-bold leading-tight">{device?.model}</h2>
          </div>
          
          <div className="flex gap-4 pt-1 text-lg">
            <i className={`fa fa-battery-half ${isBatteryLow ? 'text-red-500' : 'text-green-400'}`}></i>
            <i className={`fa fa-microchip ${isBatteryLow ? 'text-red-500' : 'text-green-400'}`}></i>
            <i className={`fa fa-feed ${isBatteryLow ? 'text-red-500' : 'text-green-400'}`}></i>
          </div>
        </div>

        <div className="grid grid-cols-2 gap-8 mb-2">
          <div>
            <div className="flex justify-between text-[10px] mb-1 text-indigo-200">
              <span className="font-semibold tracking-tighter">BATTERY CHARGE</span>
              <span>{telemetry?.battery?.days_remaining} DAYS</span>
            </div>
            <div className="w-full bg-indigo-950 h-1.5 rounded-full">
              <div 
                className="h-full bg-green-400 rounded-full" 
                style={{ width: `${telemetry?.battery?.percentage}%` }}
              ></div>
            </div>
          </div>

          <div>
            <div className="flex justify-between text-[10px] mb-1 text-indigo-200">
              <span className="font-semibold tracking-tighter">SENSOR PACK</span>
              <span className={isSensorWarning ? 'text-orange-400 font-bold' : ''}>
                {telemetry?.sensor?.days_remaining} DAYS
              </span>
            </div>
            <div className="w-full bg-indigo-950 h-1.5 rounded-full">
              <div 
                className={`h-full rounded-full ${isSensorWarning ? 'bg-orange-400' : 'bg-green-400'}`} 
                style={{ width: `${telemetry?.sensor?.lifespan_percentage}%` }}
              ></div>
            </div>
          </div>
        </div>
      </div>
      {/* LOWER PART (40%) */}
      <div className="h-[40%] bg-indigo-950/40 p-5 flex flex-col justify-between border-t border-indigo-800">
        
        {/* Top Row: Plan & Subscription Badge */}
        <div className="flex justify-between items-center">
          <div className="flex flex-col">
            <span className="text-sm font-bold">{subscription?.plan_name || 'SondeCare+'}</span>
          </div>          
          <span className={`text-[10px] font-bold px-2 py-0.5 rounded border uppercase ${subscription ? 'border-green-500/50 text-green-400 bg-green-500/5' : 'border-red-500/50 text-red-400 bg-red-500/5'}`}>
            {subscription ? 'Subscribed' : 'Not Subscribed'}
          </span>
        </div>

        {/* --- HORIZONTAL DIVIDER --- */}
        <div className="h-[3px] w-full bg-indigo-800/60 my-1"></div>

        {/* Bottom Row: Replacement Status & Button */}
        <div className="flex justify-between items-center">
          <div className="flex flex-col">
            <p className="text-[12px] font-bold  tracking-widest">Replacement Status</p>            
          </div>

          {replacement_order ? (
              <span className="text-indigo-100 font-medium">Delivered on {replacement_order.date}</span>
            ) : (
              <button className="bg-blue-600 hover:bg-blue-500 text-white px-2 rounded text-[10px] font-black uppercase tracking-wider transition-all shadow-lg active:scale-95">
              ORDER NOW
              </button>
            )}

        </div>        
      </div>
    </div>
  );
};

export default SingleDevice;
