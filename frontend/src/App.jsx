import React, { useEffect, useState } from 'react';
import SingleDevice from './component/SingleDevice';

function App() {
  const [devices, setDevices] = useState([]);

  useEffect(() => {
    fetch('http://localhost:8000/api/v1/devices')
      .then(res => res.json())
      .then(res => setDevices(res.data))
      .catch(err => console.error("API Error:", err));
  }, []);

  return (
    <div className="min-h-screen bg-slate-900 p-12">
      <div className="max-w-7xl mx-auto">
        <h1 className="text-white text-3xl font-bold mb-10 tracking-tight">DEVICES</h1>
        <div className="grid grid-cols-1 xl:grid-cols-2 gap-10">
          {devices.map((dev, index) => (
            <SingleDevice key={dev.device?.id || index} deviceData={dev} />
          ))}
        </div>
      </div>
    </div>
  );
}


export default App;
