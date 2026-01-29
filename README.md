# Simple Document Generator (PHP)

Showcase project for generating business documents (Invoices, Delivery Notes) as PDF files.


## Features
- Invoice and Delivery Note modules
- Shared PDF abstraction layer
- Easy extension for new document types

## Installation & Local Setup

Clone the repository or copy the project locally.


## Project Structure
public/ # Webroot, contains index.php, example.php, and images
├─ img/
│ └─ logo.png
├─ index.php
└─ sample.php
src/ # Source code
├─ Application/
│ └─ PdfGenerator.php
├─ Domain/
│ ├─ Customer/Customer.php
│ └─ Supplier/Supplier.php
├─ Module/
│ ├─ Delivery/...
│ ├─ Document/...
│ └─ Invoice/...
├─ Shared/
│ ├─ Helpers/Translate.php #Contains translations
│ └─ Pdf/
│ ├─ fpdf/ # manually included FPDF library
│ ├─ BasePdf.php
│ ├─ Config.php
│ └─ IPdfDocument.php
autoload.php # custom autoload
README.md # this file


## Examples
- Public/index.php