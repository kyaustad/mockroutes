<?php
declare(strict_types=1);

namespace Mock;

/**
 * Turns stored records into FieldRoutes-shaped output.
 *
 * - Fields appear in data-model order (Swagger, then newer KB fields).
 * - Every scalar is a string ("customerID": "101", "status": "1", "balance": "12.50"),
 *   matching FieldRoutes' PHP/MySQL output. null stays null. Nested arrays are
 *   stringified too (employee.teamIDs: ["12","15"]).
 * - Fields never stored get type defaults ("0", "0.00", "", "0000-00-00 00:00:00").
 * - Computed fields: statusText, activeText, initialStatusText, customer.subscriptionIDs,
 *   subscription.appointmentIDs / completedAppointmentIDs, team.employeeIDs.
 * - Flag-only fields: subscription.initialAppointment (includeInitialAppointments=1),
 *   customer.subscriptions (includeSubscriptions=1), etc.
 */
final class Render
{
    public static function many(Context $ctx, string $entity, array $rows): array
    {
        $rel = self::relations($entity, array_keys($rows));
        $out = [];
        foreach ($rows as $id => $row) {
            $out[] = self::one($ctx, $entity, $row, $rel);
        }
        return $out;
    }

    public static function one(Context $ctx, string $entity, array $data, ?array $rel = null): array
    {
        $pk = Schema::pk($entity);
        $id = (int)($data[$pk] ?? 0);
        $rel ??= self::relations($entity, [$id]);
        $optional = Schema::OPTIONAL_FIELDS[$entity] ?? [];

        $rec = [];
        foreach (Schema::fields($entity) as $field => $type) {
            if (in_array($field, $optional, true)) {
                continue;
            }
            if (array_key_exists($field, $data)) {
                $rec[$field] = $data[$field];
            } elseif ($type !== 'object') {
                $rec[$field] = self::default($type, $field);
            }
        }
        foreach ($data as $k => $v) { // extra stored keys not in the schema
            if (!array_key_exists($k, $rec) && !in_array($k, $optional, true) && $k[0] !== '_') {
                $rec[$k] = $v;
            }
        }

        switch ($entity) {
            case 'customer':
                $rec['statusText'] = ((int)$rec['status'] === 1) ? 'Active' : 'Inactive';
                $rec['subscriptionIDs'] = $rel['subs'][$id] ?? [];
                foreach (['billingFName' => 'fname', 'billingLName' => 'lname', 'billingAddress' => 'address', 'billingCity' => 'city',
                          'billingState' => 'state', 'billingZip' => 'zip', 'billingPhone' => 'phone1', 'billingEmail' => 'email',
                          'billingCompanyName' => 'companyName'] as $b => $src) {
                    if (array_key_exists($b, $rec) && ($rec[$b] === '' || $rec[$b] === null)) {
                        $rec[$b] = $rec[$src] ?? '';
                    }
                }
                if ($ctx->flag('includeSubscriptions')) {
                    $subs = Db::findMany('subscription', $rel['subs'][$id] ?? []);
                    $rec['subscriptions'] = self::many($ctx, 'subscription', $subs);
                }
                if ($ctx->flag('includeCustomerFlag')) {
                    $rec['customerFlags'] = $data['customerFlags'] ?? [];
                }
                if ($ctx->flag('includeCancellationReason')) {
                    $rec['cancellationNotes'] = array_values(array_filter(Db::where('note', 'customerID', $id),
                        fn($n) => ($n['type'] ?? '') === 'cancellation reason'));
                }
                if ($ctx->flag('includeAdditionalContacts')) {
                    $rec['additionalContacts'] = Db::where('additionalContact', 'customerID', $id);
                }
                if ($ctx->flag('includePortalLogin')) {
                    $rec['portalLogin'] = 'https://portal.fieldroutes.com/login?token=' . substr(hash('sha256', 'portal' . $id), 0, 32);
                    $rec['portalLoginExpires'] = date('Y-m-d H:i:s', strtotime('+3 days'));
                }
                break;

            case 'subscription':
                $active = (int)$rec['active'];
                $rec['activeText'] = $active === 1 ? 'Active' : ($active === -3 ? 'Lead' : 'Frozen');
                $initial = $rec['initialStatus'] ?? null;
                $rec['initialStatusText'] = $initial === null ? 'No Appointment'
                    : (['0' => 'Pending', '1' => 'Completed', '2' => 'No Show', '-1' => 'Cancelled'][(string)$initial] ?? 'Pending');
                $appts = $rel['appts'][$id] ?? [];
                $rec['appointmentIDs'] = implode(',', array_keys($appts));
                $rec['completedAppointmentIDs'] = implode(',', array_keys(array_filter($appts, fn($s) => $s === 1)));
                if ($ctx->flag('includeInitialAppointments')) {
                    $aid = (int)($data['initialAppointmentID'] ?? 0);
                    $appt = $aid ? Db::find('appointment', $aid) : null;
                    $rec['initialAppointment'] = $appt ? self::one($ctx, 'appointment', $appt) : null;
                }
                if ($ctx->flag('includeTicketTemplates')) {
                    $rec['recurringTicket'] = $data['recurringTicket'] ?? null;
                }
                break;

            case 'team':
                $rec['employeeIDs'] = $rel['members'][$id] ?? [];
                break;

            case 'appointment':
                $rec['statusText'] = ['0' => 'Pending', '1' => 'Completed', '2' => 'No Show', '-1' => 'Cancelled', '-2' => 'Rescheduled'][(string)($rec['status'] ?? 0)] ?? 'Pending';
                break;
        }
        return self::stringify($rec);
    }

    /** Batch-load relations so get/includeData of 1,000 rows stays fast. */
    private static function relations(string $entity, array $ids): array
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        $rel = [];
        if (!$ids) {
            return $rel;
        }
        $pdo = Db::pdo();
        $in = implode(',', $ids);
        if ($entity === 'customer') {
            $st = $pdo->query("SELECT id, json_extract(data,'$.customerID') c FROM records WHERE entity='subscription'
                AND json_extract(data,'$.customerID') IN ($in) ORDER BY id");
            foreach ($st as $r) {
                $rel['subs'][(int)$r['c']][] = (int)$r['id'];
            }
        } elseif ($entity === 'subscription') {
            $st = $pdo->query("SELECT id, json_extract(data,'$.subscriptionID') s, json_extract(data,'$.status') st FROM records
                WHERE entity='appointment' AND json_extract(data,'$.subscriptionID') IN ($in) ORDER BY id");
            foreach ($st as $r) {
                $rel['appts'][(int)$r['s']][(int)$r['id']] = (int)$r['st'];
            }
        } elseif ($entity === 'team') {
            $st = $pdo->query("SELECT r.id, je.value t FROM records r, json_each(r.data, '$.teamIDs') je
                WHERE r.entity='employee' AND je.value IN ($in) ORDER BY r.id");
            foreach ($st as $r) {
                $rel['members'][(int)$r['t']][] = (int)$r['id'];
            }
        }
        return $rel;
    }

    private static function default(string $type, string $field)
    {
        return match ($type) {
            'int' => 0,
            'decimal' => '0.00',
            'datetime' => (str_starts_with($field, 'date') ? '0000-00-00 00:00:00' : null),
            'date' => '0000-00-00',
            'array' => [],
            default => (str_ends_with($field, 'ID') ? 0 : ''),
        };
    }

    /** PHP/MySQL style: every scalar becomes a string; floats keep up to 2 decimals. */
    public static function stringify($v)
    {
        if (is_array($v)) {
            return array_map([self::class, 'stringify'], $v);
        }
        if (is_int($v)) {
            return (string)$v;
        }
        if (is_float($v)) {
            return number_format($v, 2, '.', '');
        }
        if (is_bool($v)) {
            return $v ? '1' : '0';
        }
        return $v;
    }
}
