# Invoice OCR & Parser

This project extracts text from invoices (PDF/Image),
parses structured data, and exports JSON.

## Features
- Upload PDF or Image
- OCR via Tesseract
- Automatic invoice detection
- Extract:
  - Invoice ID
  - Customer Email
  - Currency
  - Items
  - Total
- Pretty JSON output
- Download JSON

## Tech Stack
- Laravel
- Tesseract OCR
- smalot/pdfparser

## Installation

```bash
# Clone repository
git clone https://github.com/arshad6238/invoice-ocr-parser.git

# Enter project
cd invoice-ocr-parser

# Install PHP dependencies
composer install

# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run application
php artisan serve

