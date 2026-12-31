Product Inventory API is a Laravel-based REST API for managing product catalogs, inventory, customers and order lifecycles. Designed as a modular commerce backend, it combines relational data modeling, transactional stock management and asynchronous business workflows.
Project status: In active development. The diagram below presents the intended architecture and feature set.

![Product Inventory API - przegląd projektu](project-overview.png)


Technology stack: Laravel · PHP 8.4 · Eloquent ORM · SQL · REST/JSON · Docker Compose

The target design separates HTTP handling, validation, business logic and data access, with events and background jobs supporting decoupled workflows. It emphasizes data integrity, maintainability and predictable API behavior.
