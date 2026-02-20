require('dotenv').config();
const express = require('express');
const session = require('express-session');
const cors = require('cors');
const path = require('path');

// NOTE: You will need to create the following route files in `backend/routes/`
// to support your login, register, and dashboard pages.
const authRoutes = require('./routes/auth');
// const contactRoutes = require('./routes/contact');
const bookingRoutes = require('./routes/booking');
// const adminRoutes = require('./routes/admin');
// const customerRoutes = require('./routes/customer');
const eventRoutes = require('./routes/events');

const app = express();
const PORT = process.env.PORT || 3000;

// --- Middleware ---
app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Session configuration
app.use(session({
    secret: process.env.SESSION_SECRET,
    resave: false,
    saveUninitialized: false,
    cookie: {
        secure: process.env.NODE_ENV === 'production', // Only send cookie over HTTPS in production
        maxAge: 1000 * 60 * 60 * 24 // 1 day
    }
}));

// --- API Routes ---
app.use('/api/auth', authRoutes);
// app.use('/api/contact', contactRoutes);
app.use('/api/booking', bookingRoutes);
// app.use('/api/admin', adminRoutes);
// app.use('/api/customer', customerRoutes);
app.use('/api', eventRoutes);

// --- Frontend Serving ---
const frontendPath = path.join(__dirname, '..', 'frontend');
app.use(express.static(frontendPath));

// Handle direct navigation to frontend pages (e.g., /login, /register)
app.get('/login', (req, res) => res.sendFile(path.join(frontendPath, 'login.html')));
app.get('/register', (req, res) => res.sendFile(path.join(frontendPath, 'register.html')));
app.get('/admin-dashboard', (req, res) => res.sendFile(path.join(frontendPath, 'admin-dashboard.html')));
app.get('/customer-dashboard', (req, res) => res.sendFile(path.join(frontendPath, 'customer-dashboard.html')));

// All other GET requests not handled by API or static routes should serve the main index.html
app.get('*', (req, res) => {
    res.sendFile(path.join(frontendPath, 'index.html'));
});

// --- Error Handling ---
app.use((err, req, res, next) => {
    console.error(err.stack);
    res.status(500).json({ message: 'Something went wrong!' });
});

// --- Start Server ---
app.listen(PORT, () => {
  console.log(`Server is running on http://localhost:${PORT}`);
});