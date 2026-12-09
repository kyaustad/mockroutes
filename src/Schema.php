<?php
declare(strict_types=1);

namespace Mock;

/**
 * Entity metadata: src/schema.json (generated from the cached Swagger spec + KB articles
 * by scripts/build_schema.py) plus the hand-maintained behavior below.
 */
final class Schema
{
    private static ?array $schema = null;

    /** Read actions count against read limits; everything else is a write. */
    public const READ_ACTIONS = ['search', 'get', '[id]', 'summary', 'getInitialAddOns', 'getAddOns', 'swagger', 'schema', 'usage', 'endpoints'];

    /**
     * Search parameters whose name differs from the record field they filter.
     * Source: KB "Search / List" articles.
     */
    public const ALIASES = [
        // "the search parameter is named active, but the same field is returned as status"
        'customer' => ['active' => 'status', 'employeeID' => 'addedByID'],
        // "dateCreated: Filter by creation date (alias of timeCreated)"
        'door' => ['dateCreated' => 'timeCreated'],
        'employee' => ['yearsExperience' => 'experience', 'teamID' => 'teamIDs'],
        'subscription' => ['dueDate' => 'nextService'],
    ];

    /**
     * Fields whose search value uses a different encoding than the record value.
     * customer.aPay is searched as 0/1/2 but returned as "No"/"CC"/"ACH".
     */
    public const VALUE_MAPS = [
        'customer' => ['aPay' => ['0' => 'No', '1' => 'CC', '2' => 'ACH']],
    ];

    /** customer search `phone` matches any phone field. */
    public const MULTI_FIELD = [
        'customer' => ['phone' => ['phone1', 'phone2', 'billingPhone'], 'additionalPhone' => ['phone2']],
    ];

    /**
     * Fields present in the data model but only returned when a flag is sent
     * (or computed on the fly). Omitted from records otherwise.
     */
    public const OPTIONAL_FIELDS = [
        'subscription' => ['initialAppointment', 'recurringTicket', 'addOns'],
        'customer' => ['subscriptions', 'customerFlags', 'cancellationNotes', 'additionalContacts', 'portalLogin', 'portalLoginExpires'],
    ];

    public static function all(): array
    {
        if (self::$schema === null) {
            $raw = file_get_contents(__DIR__ . '/schema.json');
            self::$schema = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        }
        return self::$schema;
    }

    public static function has(string $entity): bool
    {
        return isset(self::all()[$entity]);
    }

    public static function get(string $entity): array
    {
        return self::all()[$entity];
    }

    public static function pk(string $entity): string
    {
        return self::get($entity)['pk'];
    }

    public static function fields(string $entity): array
    {
        return self::get($entity)['fields'];
    }

    public static function fieldType(string $entity, string $field): ?string
    {
        return self::get($entity)['fields'][$field] ?? null;
    }

    public static function actions(string $entity): array
    {
        return self::get($entity)['actions'];
    }

    public static function isRead(string $action): bool
    {
        return in_array($action, self::READ_ACTIONS, true);
    }
}
