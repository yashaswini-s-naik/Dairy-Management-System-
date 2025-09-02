const express = require('express');
const sqlite3 = require('sqlite3').verbose();
const bodyParser = require('body-parser');

// Initialize Express app
const app = express();

// Middleware for parsing JSON data
app.use(bodyParser.json());

// Initialize SQLite database (file-based)
const db = new sqlite3.Database('./dms-app.db', (err) => {
  if (err) {
    console.error('Error opening database:', err.message);
  } else {
    console.log('Connected to SQLite database');
  }
});

// Create admin table if it doesn't exist
db.run(`
  CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    phone TEXT NOT NULL,
    address TEXT NOT NULL,
    dob TEXT NOT NULL,
    qualification TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL
  )
`);

// API endpoint to register an admin
app.post('/register', (req, res) => {
  const { name, phone, address, dob, qualification, email, password } = req.body;

  // Check if email already exists in the database
  db.get('SELECT * FROM admins WHERE email = ?', [email], (err, row) => {
    if (row) {
      return res.status(400).json({ message: 'Email already exists' });
    }

    // Insert the new admin record into SQLite
    db.run(
      `INSERT INTO admins (name, phone, address, dob, qualification, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)`,
      [name, phone, address, dob, qualification, email, password],
      function (err) {
        if (err) {
          return res.status(500).json({ message: 'Error registering admin', error: err.message });
        }
        res.status(201).json({ message: 'Registration successful', adminId: this.lastID });
      }
    );
  });
});

// Start the server
const port = 3000;
app.listen(port, () => {
  console.log(`Server is running on http://localhost:${port}`);
});
