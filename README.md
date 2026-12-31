Product Inventory API
Product Inventory API is a hands-on backend project built with Laravel and PHP, focused on inventory management, relational data, REST APIs and reliable business operations. It is developed incrementally as part of my 100 Days of Laravel learning journey, with the goal of evolving into a small commerce backend.

![Product Inventory API - przegląd projektu](project-overview.png)

Current capabilities
- Create, retrieve and update products, with SKU uniqueness and price filtering.
- Record stock receipts and withdrawals using Eloquent relationships.
- Retrieve stock balances and movement history through JSON API endpoints.
- Reject withdrawals that would result in negative stock; protect stock updates with database transactions and row-level locking.
- Structure the API using Form Requests, Actions, dependency injection, route model binding and API Resources.
Roadmap
The next stages will extend the project with product categories, customer records, orders and order items, simulated payment workflows, authorization, event-driven processing, background jobs, caching, logging and focused automated tests.

Technology stack: Laravel · PHP 8.4 · Eloquent ORM · SQL · REST/JSON · Docker Compose

Project status: In active development — a practical learning and portfolio project, not a production-ready inventory system.
