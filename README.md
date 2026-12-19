<p align="center">
  <img src="docs/assets/banner.png" alt="RentHub banner" width="100%">
</p>

# RentHub

RentHub is a multi-shop rental platform that connects people who need to rent items with shops offering cameras, camping gear, game consoles, tools, and event equipment.

The project covers the full rental lifecycle: finding items, choosing dates, booking, paying deposits, handing over items, returning them, and refunding deposits.

## Planned Features

- **Browse rentals:** Search and filter by category, shop, price, and available dates.
- **Booking:** View quotes, choose rental periods, hold items, and track order status.
- **Payments:** Manage rental fees, deposits, additional charges, and refunds.
- **Handover and return:** Record item condition, handover photos, and inspection results on return.
- **Shop management:** Manage branches, item catalogs, individual units in inventory, maintenance schedules, and staff.
- **Engagement:** Save favorites, leave reviews after rentals, send messages, and receive notifications.
- **Platform administration:** Approve shops, moderate content, handle disputes, and monitor reports.

## Users

| Role          | Needs                                                           |
| ------------- | --------------------------------------------------------------- |
| Customer      | Find suitable items, book rentals, and manage their own orders  |
| Shop owner    | List items for rent, manage inventory, staff, and revenue       |
| Staff         | Process orders, handle handovers and returns within assigned permissions |
| Administrator | Manage overall platform activity                                |

## Planned Technology

- **Backend:** Laravel 12, JSON API, and Laravel Sanctum.
- **Frontend:** Vue 3, TypeScript, and Vite.
- **Database:** MySQL.
- **Background jobs and realtime:** Laravel Queue, Scheduler, Notifications, and Reverb.
- **Cache and queues:** Redis when scaling is needed.
- **Development environment:** Docker and Docker Compose.

## Project Goals

RentHub is a hands-on project for practicing Laravel through real-world problems: data relationships, authentication and authorization, preventing double bookings, payment transactions, background jobs, and application operations.

Full business rules and the development roadmap are in the [project documentation](docs/roadmap.md).
