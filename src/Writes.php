<?php
declare(strict_types=1);

namespace Mock;

/**
 * create / update / delete and the special per-entity actions.
 *
 * Writes target ONE office (officeID, singular). With a global key and no officeID,
 * the key's fallback office (usually 1) is used — a documented trap.
 * Successful writes return {"result": <id>, "propertyName": "result"}.
 * Every write bumps dateUpdated so incremental syncs (dateUpdated BETWEEN ...) see it.
 */
final class Writes
{
    private const NEVER_WRITABLE = ['authenticationKey', 'authenticationToken', 'httpStatusCodes', 'officeIDs'];

    public static function now(): string
    {
        return date('Y-m-d H:i:s');
    }

    /** Cast a param to the stored type of the field. */
    private static function cast(string $entity, string $field, $v)
    {
        $v = Query::decode($v);
        $type = Schema::fieldType($entity, $field);
        if (is_array($v) || $v === null) {
            return $v;
        }
        if ($type === 'int' && is_numeric($v)) {
            return (int)$v;
        }
        if ($type === 'decimal' && is_numeric($v)) {
            return (float)$v;
        }
        return (string)$v;
    }

    private static function applyParams(Context $ctx, string $entity, array &$data, array $skip = []): void
    {
        $fields = Schema::fields($entity);
        $pk = Schema::pk($entity);
        foreach ($ctx->params as $k => $v) {
            $k = (string)$k;
            if ($k === $pk || $k === 'officeID' || in_array($k, self::NEVER_WRITABLE, true) || in_array($k, $skip, true)) {
                continue;
            }
            if (isset($fields[$k])) {
                $data[$k] = self::cast($entity, $k, $v);
            }
        }
        // customer.aPay is written as 0/1/2 and stored/returned as "No"/"CC"/"ACH".
        if ($entity === 'customer' && isset($ctx->params['aPay'])) {
            $map = Schema::VALUE_MAPS['customer']['aPay'];
            $data['aPay'] = $map[(string)$ctx->params['aPay']] ?? (string)$ctx->params['aPay'];
        }
    }

    private static function touch(array &$data, string $entity): void
    {
        $fields = Schema::fields($entity);
        if (isset($fields['dateUpdated']) || array_key_exists('dateUpdated', $data)) {
            $data['dateUpdated'] = self::now();
        }
    }

    private static function load(Context $ctx, string $entity, ?int $id = null): array
    {
        $pk = Schema::pk($entity);
        $id ??= (int)($ctx->params[$pk] ?? 0);
        if ($id <= 0) {
            throw new ApiError("{$pk} is required.", 400);
        }
        $row = Db::find($entity, $id);
        $offices = Auth::keyOffices($ctx->key);
        if ($row === null) {
            throw new ApiError(ucfirst($entity) . " {$id} not found.", 404);
        }
        if (isset($row['officeID']) && (int)$row['officeID'] !== -1 && !in_array(abs((int)$row['officeID']), $offices, true)) {
            throw new ApiError(ucfirst($entity) . " {$id} does not belong to office " . implode(',', $offices) . '.', 403);
        }
        return $row;
    }

    private static function result($result): array
    {
        return ['count' => 1, 'result' => $result, 'propertyName' => 'result'];
    }

    // ---- create -------------------------------------------------------------

    public static function create(Context $ctx, string $entity): array
    {
        $pk = Schema::pk($entity);
        $fields = Schema::fields($entity);
        $office = Auth::writeOffice($ctx);
        $now = self::now();
        $data = [];
        foreach (['dateAdded', 'dateCreated', 'timeCreated', 'dateUpdated'] as $f) {
            if (isset($fields[$f])) {
                $data[$f] = $now;
            }
        }
        if (isset($fields['officeID'])) {
            $data['officeID'] = $office;
        }
        self::applyParams($ctx, $entity, $data);
        self::validateCreate($ctx, $entity, $data, $office);

        $id = Db::nextId($entity, Api::idFloor($entity));
        $data = [$pk => $id] + $data;
        Db::save($entity, $id, $data);
        self::afterCreate($ctx, $entity, $data);
        return self::result($id);
    }

    private static function validateCreate(Context $ctx, string $entity, array &$data, int $office): void
    {
        switch ($entity) {
            case 'customer':
                $data += ['status' => 1, 'aPay' => 'No', 'balance' => 0.0, 'balanceAge' => 0, 'responsibleBalance' => 0.0,
                          'dateCancelled' => '0000-00-00 00:00:00', 'addedByID' => (int)($ctx->params['employeeID'] ?? 0)];
                if (isset($data['employeeID'])) {
                    self::employeeInOffice((int)$data['employeeID'], $office);
                }
                break;
            case 'employee':
                foreach (['fname' => 'First', 'lname' => 'Last'] as $f => $label) {
                    if (array_key_exists($f, $ctx->params) && trim((string)$ctx->params[$f]) === '') {
                        throw new ApiError("{$label} name cannot be empty.", 400);
                    }
                }
                if (!empty($ctx->params['systemUser'])) {
                    throw new ApiError('Can not create/update a System Admin employee from API!', 403);
                }
                if (!empty($data['username']) && Db::where('employee', 'username', $data['username'])) {
                    throw new ApiError('Username taken.', 409);
                }
                $data += ['active' => 1, 'type' => 1, 'experience' => 0, 'teamIDs' => [], 'primaryTeam' => 0];
                break;
            case 'subscription':
                $cid = (int)($data['customerID'] ?? 0);
                $customer = $cid ? Db::find('customer', $cid) : null;
                if (!$customer || abs((int)$customer['officeID']) !== $office) {
                    throw new ApiError("Customer {$cid} does not belong to office {$office}.", 400);
                }
                $sid = (int)($data['serviceID'] ?? 0);
                $service = $sid ? Db::find('serviceType', $sid) : null;
                if (!$service || !in_array((int)$service['officeID'], [$office, -1], true)) {
                    throw new ApiError("Service {$sid} does not belong to office {$office}.", 400);
                }
                if (($service['templateType'] ?? 'SERVICE_TYPE') !== 'SERVICE_TYPE') {
                    throw new ApiError("serviceID [{$sid}] is not the correct service type template for creating a subscription.", 400);
                }
                $data += ['active' => 1, 'serviceType' => $service['description'] ?? '', 'initialStatus' => null,
                          'dateCancelled' => '0000-00-00 00:00:00', 'billToAccountID' => $cid,
                          'soldBy' => (int)($ctx->params['soldBy'] ?? 0), 'agreementLength' => 12,
                          'frequency' => (int)($service['frequency'] ?? 90), 'billingFrequency' => 30];
                break;
            case 'appointment':
                $sid = (int)($data['subscriptionID'] ?? 0);
                if ($sid) {
                    $sub = Db::find('subscription', $sid);
                    if (!$sub) {
                        throw new ApiError("Subscription {$sid} not found.", 404);
                    }
                    $data += ['customerID' => $sub['customerID'], 'type' => $sub['serviceID']];
                }
                $data += ['status' => 0, 'dateCompleted' => null, 'dateCancelled' => null];
                break;
            case 'payment':
                $data += ['status' => 1, 'date' => self::now(), 'paymentSource' => 'API', 'subscriptionID' => 0];
                break;
        }
    }

    private static function employeeInOffice(int $employeeID, int $office): void
    {
        $emp = Db::find('employee', $employeeID);
        if (!$emp || (int)$emp['officeID'] !== $office) {
            throw new ApiError("Employee {$employeeID} does not belong to office {$office}.", 400);
        }
    }

    private static function afterCreate(Context $ctx, string $entity, array $data): void
    {
        if ($entity === 'appointment' && !empty($data['subscriptionID'])) {
            $sub = Db::find('subscription', (int)$data['subscriptionID']);
            if ($sub && empty($sub['initialAppointmentID'])) {
                $sub['initialAppointmentID'] = $data['appointmentID'];
                $sub['initialStatus'] = 0;
                self::touch($sub, 'subscription');
                Db::save('subscription', (int)$sub['subscriptionID'], $sub);
            }
        }
    }

    // ---- update -------------------------------------------------------------

    public static function update(Context $ctx, string $entity): array
    {
        $row = self::load($ctx, $entity);
        $before = $row;
        self::applyParams($ctx, $entity, $row);

        if ($entity === 'subscription') {
            $old = (int)$before['active'];
            $new = (int)$row['active'];
            if ($old === -3 && $new === 0) {
                throw new ApiError('A lead cannot be converted into an inactive subscription.', 400);
            }
            if ($old === 0 && $new === -3) {
                throw new ApiError('An inactive subscription cannot be reverted into a lead.', 400);
            }
            if ($old !== 0 && $new === 0 && ($row['dateCancelled'] ?? '0000-00-00 00:00:00') === '0000-00-00 00:00:00') {
                $row['dateCancelled'] = self::now();
                $row['cancelledBy'] = 0;
            }
            if ($old === 0 && $new === 1) {
                $row['dateCancelled'] = '0000-00-00 00:00:00';
            }
            if (isset($ctx->params['preferredStart']) && !preg_match('/^\d{2}:\d{2}:\d{2}$/', (string)$ctx->params['preferredStart'])) {
                throw new ApiError('Invalid format for preferredStart', 400);
            }
        }
        if ($entity === 'customer' && (int)$before['status'] !== (int)$row['status']) {
            $row['dateCancelled'] = (int)$row['status'] === 0 ? self::now() : '0000-00-00 00:00:00';
        }
        if ($entity === 'employee') {
            foreach (['fname' => 'First', 'lname' => 'Last'] as $f => $label) {
                if (array_key_exists($f, $ctx->params) && trim((string)$ctx->params[$f]) === '') {
                    throw new ApiError("{$label} name cannot be empty.", 400);
                }
            }
        }
        self::touch($row, $entity);
        Db::save($entity, (int)$row[Schema::pk($entity)], $row);
        return self::result((int)$row[Schema::pk($entity)]);
    }

    // ---- delete -------------------------------------------------------------

    public static function delete(Context $ctx, string $entity): array
    {
        $row = self::load($ctx, $entity);
        Db::delete($entity, (int)$row[Schema::pk($entity)]);
        return self::result(true);
    }

    // ---- special actions ----------------------------------------------------

    public static function special(Context $ctx, string $entity, string $action): array
    {
        switch ("$entity/$action") {
            case 'appointment/cancel':
            case 'appointment/complete':
            case 'appointment/reschedule':
                $appt = self::load($ctx, 'appointment');
                $now = self::now();
                if ($action === 'cancel') {
                    $appt['status'] = -1;
                    $appt['dateCancelled'] = $now;
                    $appt['cancellationReason'] = (string)($ctx->params['cancellationReason'] ?? $ctx->params['reason'] ?? '');
                } elseif ($action === 'complete') {
                    $appt['status'] = 1;
                    $appt['dateCompleted'] = $now;
                } else {
                    foreach (['date', 'start', 'end', 'routeID', 'spotID', 'employeeID'] as $f) {
                        if (isset($ctx->params[$f])) {
                            $appt[$f] = self::cast('appointment', $f, $ctx->params[$f]);
                        }
                    }
                }
                self::touch($appt, 'appointment');
                Db::save('appointment', (int)$appt['appointmentID'], $appt);
                self::syncSubscriptionFromAppointment($appt);
                return self::result((int)$appt['appointmentID']);

            case 'subscription/updateLeadStage':
                $sub = self::load($ctx, 'subscription');
                if (empty($sub['leadID'])) {
                    throw new ApiError('This subscriptionID is not a lead.', 400);
                }
                $sub['leadStageID'] = (int)($ctx->params['leadStageID'] ?? $ctx->params['stageID'] ?? 0);
                $sub['leadUpdated'] = self::now();
                self::touch($sub, 'subscription');
                Db::save('subscription', (int)$sub['subscriptionID'], $sub);
                return self::result((int)$sub['subscriptionID']);

            case 'payment/createRefund':
            case 'payment/createWriteoff':
                $orig = self::load($ctx, 'payment', (int)($ctx->params['paymentID'] ?? $ctx->params['originalPaymentID'] ?? 0));
                $id = Db::nextId('payment', Api::idFloor('payment'));
                $amount = isset($ctx->params['amount']) ? (float)$ctx->params['amount'] : (float)$orig['amount'];
                $new = array_merge($orig, [
                    'paymentID' => $id, 'date' => self::now(), 'dateUpdated' => self::now(), 'paymentSource' => 'API',
                    'amount' => $action === 'createRefund' ? -abs($amount) : abs($amount), 'originalPaymentID' => (int)$orig['paymentID'],
                    'writeOff' => $action === 'createWriteoff' ? 1 : 0, 'status' => 1,
                ]);
                Db::save('payment', $id, $new);
                return self::result($id);

            case 'employee/dealias':
                $emp = self::load($ctx, 'employee');
                return self::result((int)($emp['roamingRep'] ?: $emp['employeeID']));

            case 'review/summary':
                $ids = Query::search($ctx, 'review');
                $stars = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                $sum = 0;
                foreach (Db::findMany('review', $ids) as $r) {
                    $s = max(1, min(5, (int)($r['starRating'] ?? 5)));
                    $stars[$s]++;
                    $sum += $s;
                }
                return ['count' => count($ids), 'stars' => $stars, 'zips' => new \stdClass(), 'cities' => new \stdClass(),
                        'average' => $ids ? round($sum / count($ids), 2) : 0];

            case 'spot/reserve':
            case 'spot/release':
            case 'spot/block':
            case 'spot/unblock':
                $spot = self::load($ctx, 'spot');
                $map = ['reserve' => ['reserved' => 1], 'release' => ['reserved' => 0], 'block' => ['blockReason' => (string)($ctx->params['blockReason'] ?? 'Blocked')], 'unblock' => ['blockReason' => '']];
                $spot = array_merge($spot, $map[$action]);
                self::touch($spot, 'spot');
                Db::save('spot', (int)$spot['spotID'], $spot);
                return self::result(true);
        }

        // Documented action without bespoke behavior: accept it and echo the target ID.
        $pk = Schema::pk($entity);
        $id = $ctx->params[$pk] ?? null;
        if ($id !== null && ($row = Db::find($entity, (int)$id)) !== null) {
            self::touch($row, $entity);
            Db::save($entity, (int)$id, $row);
        }
        return self::result($id !== null ? (int)$id : true);
    }

    /** Keep subscription.initialStatus / lastCompleted consistent with its appointments. */
    private static function syncSubscriptionFromAppointment(array $appt): void
    {
        $sid = (int)($appt['subscriptionID'] ?? 0);
        $sub = $sid ? Db::find('subscription', $sid) : null;
        if (!$sub) {
            return;
        }
        if ((int)($sub['initialAppointmentID'] ?? 0) === (int)$appt['appointmentID']) {
            $sub['initialStatus'] = (int)$appt['status'];
        }
        if ((int)$appt['status'] === 1) {
            $sub['lastCompleted'] = $appt['dateCompleted'];
        }
        self::touch($sub, 'subscription');
        Db::save('subscription', $sid, $sub);
    }
}
