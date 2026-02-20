document.addEventListener('DOMContentLoaded', () => {
    // --- IMPORTANT ---
    // For local development, your backend server (running on port 3000) serves this frontend,
    // so a relative path '/api' works.
    //
    // AFTER DEPLOYING, you must change this to your backend's live URL.
    // Example: const API_BASE_URL = 'https://your-backend-app.onrender.com/api';
    const API_BASE_URL = 'https://infinity-bliss-backend.onrender.com/api';

    const eventsContainer = document.getElementById('events-container');

    async function fetchEvents() {
        try {
            const response = await fetch(`${API_BASE_URL}/events`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const events = await response.json();
            displayEvents(events);
        } catch (error) {
            console.error('Failed to fetch events:', error);
            eventsContainer.innerHTML = '<p>Could not load events. Please try again later.</p>';
        }
    }

    function displayEvents(events) {
        if (events.length === 0) {
            eventsContainer.innerHTML = '<p>No upcoming events.</p>';
            return;
        }

        eventsContainer.innerHTML = events.map(event => `
            <div class="event-card">
                <h3>${event.name}</h3>
                <p><strong>Date:</strong> ${new Date(event.event_date).toLocaleDateString()}</p>
                <p>${event.description}</p>
            </div>
        `).join('');
    }

    fetchEvents();
});