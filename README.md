# MyChatApp

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A production‑ready real‑time chat application built with PHP and WebSocket support using **Ratchet**. 
It demonstrates modern PHP practices: PSR‑4 autoloading, dependency injection, environment configuration, logging, and unit testing.

---

## Features

- Real‑time bi‑directional communication via WebSockets
- Clean separation of concerns (configuration, logging, message handling)
- Environment based configuration (`.env`)
- Monolog integration for structured logs
- Comprehensive unit tests with PHPUnit
- Docker‑friendly (runs on any PHP 8.2+ server)

---

## Requirements

- PHP 8.2 or higher
- Composer
- Web server (e.g., Nginx) or CLI to run the WebSocket server
- `ext-sockets` enabled (required by Ratchet)

---

## Installation