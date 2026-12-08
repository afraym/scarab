# Scarab Tours Egypt

Laravel 13 + Filament 5 travel site with MySQL and a full admin panel.

## URLs

- Website: http://localhost/scarap/public/
- Admin: http://localhost/scarap/public/admin

## Admin login

- Email: `admin@scarabtours.com`
- Password: `password`

## Database

- Name: `scarab_tours`
- User: `root`
- Password: empty (XAMPP default)

## Useful commands

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan make:filament-user
```

## What the admin manages

Tours, Nile boat types, monuments, destinations, itineraries, activities, blog posts, bookings/messages, and site settings.
