// FRONTEND app.js — posts to backend /api endpoints
// After deploying your backend to a service like Render,
// replace this with your backend's public URL.
const LIVE_URL = 'https://infinity-bliss-backend.onrender.com';
async function post(path, data){
  const url = (LIVE_URL || '') + path;
  const res = await fetch(url, {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    credentials: 'include', body: JSON.stringify(data)
  });
  return res.json();
}

document.getElementById('bookingForm')?.addEventListener('submit', async e=>{
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  const j = await post('/api/booking', data);
  if (j.id) { alert('Booking created'); e.target.reset(); } else alert(j.message || 'Error');
});
