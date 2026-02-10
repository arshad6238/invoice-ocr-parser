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
git clone <repo>
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
