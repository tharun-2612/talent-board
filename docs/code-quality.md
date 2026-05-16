# Code Quality

This project is configured for WordPress Coding Standards through PHPCS.

## Install

```bash
composer install
npm install
```

## Run Checks

```bash
composer run lint:php
npm run format:check
```

## Auto Fix

```bash
composer run fix:php
npm run format
```

Rules are defined in `phpcs.xml` and scan the custom plugin and theme only.
