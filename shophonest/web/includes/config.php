<?php
// Settings. These are the XAMPP defaults, so you normally don't change them.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'shophonest';
const DB_USER = 'root';
const DB_PASS = '';

// Address of the Python service (ml_service/app.py)
const ML_URL = 'http://127.0.0.1:5000/predict';

// Reviews scoring this or higher are labelled "Potentially suspicious"
const SUSPICIOUS_LIMIT = 0.5;
