# HMS

These project rules take precedence over the general Laravel guidelines wherever they differ.

## Doctrine, not Eloquent

- HMS uses Doctrine ORM through laravel-doctrine. Do not create Eloquent models, or use Eloquent casts, scopes or model factories. The only Eloquent models are the read-only ones in `app/HMS/Views`, which sit on top of database views.
- Entities are plain PHP classes in `app/HMS/Entities`, without mapping attributes or annotations.
- Mappings are XML files in `app/HMS/Mappings`, one per entity, named after the class, such as `HMS.Entities.Tools.Booking.dcm.xml`.
- Each repository has an interface in `app/HMS/Repositories` and an implementation in the `Doctrine` folder beside it. List new ones in `config/repositories.php` so that they are bound. Inject the interface, not the implementation.
- `app/HMS/Factories` holds classes that build new entities for the application. They are not Laravel model factories.

## Gedmo soft deletes and timestamps

- Soft deletes and timestamps come from the `gedmo:` elements in the XML mappings, with the `SoftDeletable` and `Timestampable` traits from `HMS\Traits\Entities` on the entity.
- Never change the `xmlns:gedmo="http://gediminasm.org/schemas/orm/doctrine-extensions-mapping"` declaration. Gedmo matches that exact string. Without it, timestamps stop and soft deletes silently become real deletes.
- Doctrine's own XSD rejects the `gedmo:` elements, so `AppServiceProvider` registers the XML driver with XSD validation off. Keep that override.

## Migrations

- Schema changes go in Doctrine migrations in `database/migrations_doctrine`. Use `php artisan doctrine:migrations:generate` or `doctrine:migrations:diff`, not `make:migration`.
- Read the output of `doctrine:migrations:diff` before using it. It also proposes dropping tables that have no Doctrine mapping, such as the Passport, Telescope and failed jobs tables. Remove those statements.
- Never run `doctrine:schema:update`, `doctrine:schema:drop`, `doctrine:migrations:refresh` or `doctrine:migrations:reset`.

## No automated tests

- HMS does not use automated tests. Do not write, scaffold or run them unless asked, and ignore the testing advice elsewhere in these guidelines.
- Check a change by running the affected page, command or query instead.
