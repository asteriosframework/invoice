<div align="center">

<a href="https://asteriosphp.de">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://www.asteriosphp.de/assets/images/asteriosphp-logo.png">
    <img alt="AsteriosPHP" src="https://www.asteriosphp.de/assets/images/asteriosphp-logo.png" width="320">
  </picture>
</a>

<h1 align="center">AsteriosPHP Invoice</h1>

### A native, framework-independent PHP library for electronic invoices.

Create, read, validate and render electronic invoices using modern PHP.

</div>

---

# Getting Started

Install AsteriosPHP Invoice using Composer:

```bash
composer require asterios/invoice
```

The library is designed to work independently of AsteriosPHP and can be integrated into any PHP application.

```php
<?php

use Asterios\Invoice\Invoice;

$invoice = new Invoice();
```

The public API is currently under development.

---

# Features

Planned capabilities:

- Native PHP invoice domain model
- Invoice creation and management
- Invoice calculation engine
- Tax and VAT handling
- Invoice validation
- XML invoice generation
- XML invoice reading
- PDF invoice generation
- Hybrid PDF/A-3 with embedded XML
- ZUGFeRD support
- Factur-X support
- XRechnung support
- EN 16931 invoice semantics
- Framework-independent architecture
- No third-party runtime packages

---

# Supported Standards

The library is designed to support the following standards and formats:

- EN 16931
- ZUGFeRD
- Factur-X
- XRechnung
- UN/CEFACT Cross Industry Invoice (CII)
- Universal Business Language (UBL)

Actual format, version and profile support will be documented as implementation progresses.

---

# Architecture

Asterios Invoice is built around a shared invoice domain model.

```text
Asterios Invoice
│
├── Model
│   ├── Invoice
│   ├── Party
│   ├── Item
│   ├── Tax
│   ├── Payment
│   └── Totals
│
├── Builder
├── Calculation
├── Validation
├── Reader
│   ├── XML
│   └── PDF
│
├── Writer
│   ├── XML
│   └── PDF
│
├── Profile
│   ├── EN16931
│   ├── XRechnung
│   ├── ZUGFeRD
│   └── Factur-X
│
└── Renderer
```

The domain model remains independent of individual invoice formats.

---

# Development

The project uses DDEV as its local development environment.

## Dependencies

```bash
ddev composer install
```

## Tests

Tests are written using **PEST PHP**.

```bash
ddev composer test
```

## Static Analysis

The project uses **PHPStan Level 9**.

```bash
ddev composer analyse
```

## Quality Checks

Run tests and static analysis together:

```bash
ddev composer check
```

---

# ⚙Development Philosophy

- Framework independence
- No third-party runtime dependencies
- Native PHP implementation
- Strict typing
- PSR-4 autoloading
- Clean architecture
- Test-driven development
- PEST PHP
- PHPStan Level 9
- Standards-compliant invoice generation
- Extensible and maintainable design

---

# Roadmap

Development is planned in the following phases:

1. Invoice domain model
2. Invoice builder and calculation engine
3. Domain validation
4. XML generation
5. XRechnung export
6. ZUGFeRD and Factur-X generation
7. XML and hybrid PDF reader
8. PDF/A-3 generation and XML embedding
9. CLI tooling
10. AsteriosPHP integration

---

# Requirements

- PHP 8.3+
- Composer

---

# License

MIT License

---

# AsteriosPHP

[https://asteriosphp.de](https://asteriosphp.de)

