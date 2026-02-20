const mysql = require('mysql2/promise');
require('dotenv').config();

const pool = mysql.createPool({
  host: process.env.DB_HOST || '127.0.0.1',
  port: process.env.DB_PORT || 3306,
  user: process.env.DB_USER, // No fallback for production safety
  password: process.env.DB_PASS, // No fallback for production safety
  database: process.env.DB_NAME, // No fallback for production safety
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0
});

module.exports = pool;