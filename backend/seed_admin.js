require('dotenv').config();
const pool = require('./db');
const bcrypt = require('bcryptjs');

// Use environment variables for admin credentials, with a fallback for local setup.
// For production, set ADMIN_PASSWORD as a secure environment variable.
const ADMIN_EMAIL = process.env.ADMIN_EMAIL || 'admin@infinitybliss.com';
const ADMIN_PASSWORD = process.env.ADMIN_PASSWORD || 'supersecretpassword';

async function seedAdmin() {
  console.log('Checking for and seeding admin user if necessary...');
  let connection;
  try {
    connection = await pool.getConnection();

    const [rows] = await connection.query('SELECT id FROM users WHERE email = ?', [ADMIN_EMAIL]);
    if (rows.length > 0) {
      console.log('Admin user already exists.');
      return;
    }

    const hash = await bcrypt.hash(ADMIN_PASSWORD, 10);
    const [result] = await connection.query(
      'INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)',
      ['Admin', ADMIN_EMAIL, hash, 'N/A', 'admin']
    );

    console.log(`Admin user created successfully with ID: ${result.insertId}`);
  } catch (err) {
    console.error('Error seeding admin user:', err);
  } finally {
    if (connection) connection.release();
    await pool.end();
    console.log('Seeding process finished.');
  }
}

seedAdmin();