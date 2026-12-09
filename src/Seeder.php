<?php
declare(strict_types=1);

namespace Mock;

/**
 * Deterministic fake company data, generated relative to "now" (Pacific) so
 * incremental syncs ("dateUpdated in the last 2 days") always find something.
 *
 * Same seed + scale => same records and IDs. Timestamps shift with the clock.
 *
 * Shape of the default dataset (scale 1):
 *   3 offices (Denver/Chicago/Phoenix time zones), 1 global + 2 teams per office,
 *   ~16 employees per office (office staff, techs, sales reps incl. inactive and teamless reps),
 *   ~250 customers per office with 1-2 subscriptions each, initial + recurring appointments,
 *   payments, ~250 door knocks per rep, knocks, and one soft-deleted customer per office.
 */
final class Seeder
{
    private const FIRST = ['James', 'Mary', 'John', 'Patricia', 'Robert', 'Jennifer', 'Michael', 'Linda', 'William', 'Elizabeth', 'David', 'Barbara',
        'Richard', 'Susan', 'Joseph', 'Jessica', 'Thomas', 'Sarah', 'Charles', 'Karen', 'Daniel', 'Nancy', 'Matthew', 'Lisa', 'Anthony', 'Betty',
        'Mark', 'Margaret', 'Steven', 'Ashley', 'Andrew', 'Emily', 'Joshua', 'Kimberly', 'Kevin', 'Michelle', 'Brian', 'Amanda', 'Tyler', 'Melissa',
        'Brandon', 'Stephanie', 'Jacob', 'Rebecca', 'Ethan', 'Laura', 'Logan', 'Hannah', 'Caleb', 'Megan', 'Spencer', 'Kayla', 'Bryce', 'McKenzie'];
    private const LAST = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez',
        'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Perez', 'Thompson', 'White', 'Harris',
        'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson', 'Walker', 'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill',
        'Flores', 'Green', 'Adams', 'Nelson', 'Baker', 'Hall', 'Rivera', 'Campbell', 'Mitchell', 'Carter', "O'Brien", 'Jensen', 'Christensen',
        'Peterson Jr.', 'Larsen'];
    private const STREETS = ['Main St', 'Oak Ave', 'Maple Dr', 'Cedar Ln', 'Pine St', 'Elm St', 'Washington Blvd', 'Lake View Dr', 'Sunset Ave',
        'Hillcrest Rd', 'Park Ave', 'Ridge Rd', 'Canyon Way', 'Meadow Ln', 'Willow Ct', 'Juniper Cir', 'Aspen Way', 'Cottonwood Dr', 'Mesa Blvd', 'Desert Rose Ln'];

    private const OFFICES = [
        1 => ['Salt Lake City', 'UT', '84101', 'America/Denver', 40.7608, -111.8910, ['Salt Lake City', 'Sandy', 'West Jordan', 'Draper', 'Murray', 'Lehi']],
        2 => ['Dallas', 'TX', '75201', 'America/Chicago', 32.7767, -96.7970, ['Dallas', 'Plano', 'Irving', 'Garland', 'Frisco', 'Mesquite']],
        3 => ['Phoenix', 'AZ', '85004', 'America/Phoenix', 33.4484, -112.0740, ['Phoenix', 'Mesa', 'Chandler', 'Gilbert', 'Tempe', 'Scottsdale']],
    ];

    /** typeID => [description, frequency days, recurring charge, initial charge, weight] */
    private const SERVICES = [
        1 => ['Quarterly Pest Control', 90, 129.0, 199.0, 45],
        2 => ['Bi-Monthly Pest Control', 60, 99.0, 149.0, 20],
        3 => ['Monthly Pest Control', 30, 59.0, 99.0, 12],
        4 => ['Mosquito Service', 30, 79.0, 79.0, 8],
        5 => ['Termite Bait Monitoring', 360, 399.0, 899.0, 5],
        6 => ['Rodent Exclusion', 0, 0.0, 450.0, 4],
        7 => ['One Time Pest Service', 0, 0.0, 225.0, 6],
    ];

    private static int $now;
    private static int $seed = 0;
    private static array $ids = [];

    // ---- tiny deterministic helpers ----------------------------------------

    private static function r(int $min, int $max): int
    {
        return mt_rand($min, $max);
    }

    private static function chance(float $p): bool
    {
        return mt_rand() / mt_getrandmax() < $p;
    }

    private static function pick(array $a)
    {
        return $a[array_rand($a)];
    }

    private static function weighted(array $weights)
    {
        $total = array_sum($weights);
        $x = mt_rand(1, (int)$total);
        foreach ($weights as $k => $w) {
            $x -= $w;
            if ($x <= 0) {
                return $k;
            }
        }
        return array_key_first($weights);
    }

    private static function dt(int $ts): string
    {
        return date('Y-m-d H:i:s', $ts);
    }

    private static function d(int $ts): string
    {
        return date('Y-m-d', $ts);
    }

    /** Timestamp $daysAgo days back, during working hours. */
    private static function ago(float $daysAgo): int
    {
        $ts = self::$now - (int)($daysAgo * 86400);
        $day = strtotime(date('Y-m-d', $ts));
        $ts = $day + self::r(8 * 3600, 20 * 3600);
        return $ts < self::$now ? $ts : self::$now - self::r(60, 4 * 3600);
    }

    /** A recent-skewed "days ago" in [0, max]: more activity lately. */
    private static function skewedDays(int $max): float
    {
        $u = mt_rand() / mt_getrandmax();
        return $max * (1 - sqrt(1 - $u)) ;
    }

    private static function next(string $entity, int $start): int
    {
        self::$ids[$entity] = (self::$ids[$entity] ?? $start - 1) + 1;
        return self::$ids[$entity];
    }

    private static function phone(): string
    {
        return (string)self::r(201, 989) . (string)self::r(200, 999) . str_pad((string)self::r(0, 9999), 4, '0', STR_PAD_LEFT);
    }

    private static function put(string $entity, array $data): array
    {
        Db::save($entity, (int)$data[Schema::pk($entity)], $data);
        return $data;
    }

    // ---- entry points -------------------------------------------------------

    /**
     * @param bool $ifEmpty only seed when no API keys exist (first boot). BEGIN IMMEDIATE takes
     *                      SQLite's write lock first, so concurrent workers seed exactly once.
     */
    public static function run(int $seed, float $scale, bool $ifEmpty = false): array
    {
        $pdo = Db::pdo();
        $pdo->exec('BEGIN IMMEDIATE');
        if ($ifEmpty && (int)$pdo->query('SELECT COUNT(*) FROM api_keys')->fetchColumn() > 0) {
            $pdo->exec('COMMIT');
            return [];
        }
        mt_srand($seed);
        self::$seed = $seed;
        self::$now = time();
        self::$ids = [];
        $scale = max(0.05, $scale);

        try {
            $pdo->exec('DELETE FROM records; DELETE FROM api_keys; DELETE FROM request_log;');
            self::keys();
            self::reference();
            $reps = [];
            foreach (self::OFFICES as $officeID => $o) {
                self::office($officeID, $o);
                $reps[$officeID] = self::staff($officeID, $o, $scale);
            }
            foreach (self::OFFICES as $officeID => $o) {
                self::doors($officeID, $o, $reps[$officeID]);
                $customers = self::customers($officeID, $o, $reps[$officeID], $scale);
                // One soft-deleted customer per office (negative officeID on everything it owns).
                if ($customers) {
                    self::softDeleteCustomer($customers[intdiv(count($customers), 2)], false);
                }
            }
            Db::meta('seed', (string)$seed);
            Db::meta('scale', (string)$scale);
            Db::meta('seeded_at', self::dt(self::$now));
            $pdo->exec('COMMIT');
        } catch (\Throwable $e) {
            $pdo->exec('ROLLBACK');
            throw $e;
        }
        return array_map('intval', $pdo->query('SELECT entity, COUNT(*) FROM records GROUP BY entity')->fetchAll(\PDO::FETCH_KEY_PAIR));
    }

    /** Test credentials. Values are fake and documented in README.md. */
    private static function keys(): void
    {
        $yesterday = self::dt(self::$now - 86400);
        $keys = [
            ['authKey' => 'mock-key', 'authToken' => 'mock-token', 'name' => 'Standard key, offices 1-3 (documented default limits)', 'officeIDs' => [1, 2, 3]],
            ['authKey' => 'mock-unlimited-key', 'authToken' => 'mock-unlimited-token', 'name' => 'Standard key, offices 1-3, very high limits', 'officeIDs' => [1, 2, 3],
                'limits' => ['readPerMinute' => 100000, 'readPerDay' => 10000000, 'writePerMinute' => 100000, 'writePerDay' => 10000000]],
            ['authKey' => 'mock-global-key', 'authToken' => 'mock-global-token', 'name' => 'Global key, fallback office 1', 'type' => 'global', 'fallbackOffice' => 1,
                'limits' => ['readPerMinute' => 100, 'readPerDay' => 10000, 'writePerMinute' => 50, 'writePerDay' => 5000]],
            ['authKey' => 'mock-office2-key', 'authToken' => 'mock-office2-token', 'name' => 'Standard key, office 2 only', 'officeIDs' => [2], 'fallbackOffice' => 2],
            ['authKey' => 'mock-readonly-key', 'authToken' => 'mock-readonly-token', 'name' => 'Read-only key', 'officeIDs' => [1, 2, 3], 'readOnly' => true],
            ['authKey' => 'mock-customer-only-key', 'authToken' => 'mock-customer-only-token', 'name' => 'Key limited to the customer endpoint', 'officeIDs' => [1, 2, 3], 'endpoints' => ['customer']],
            ['authKey' => 'mock-expired-key', 'authToken' => 'mock-expired-token', 'name' => 'Expired key', 'officeIDs' => [1, 2, 3], 'expiresAt' => $yesterday],
            ['authKey' => 'mock-tiny-key', 'authToken' => 'mock-tiny-token', 'name' => 'Tiny limits (5 reads/min) for 429 testing', 'officeIDs' => [1, 2, 3],
                'limits' => ['readPerMinute' => 5, 'readPerDay' => 50, 'writePerMinute' => 2, 'writePerDay' => 10]],
        ];
        foreach ($keys as $k) {
            self::saveKey($k);
        }
    }

    public static function saveKey(array $k): void
    {
        $l = $k['limits'] ?? [];
        Db::pdo()->prepare('INSERT OR REPLACE INTO api_keys(auth_key, auth_token, name, key_type, office_ids, fallback_office, read_only, endpoints,
            expires_at, key_group, limit_read_minute, limit_read_day, limit_write_minute, limit_write_day) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([
                $k['authKey'], $k['authToken'], $k['name'] ?? '', $k['type'] ?? 'standard',
                json_encode(array_map('intval', $k['officeIDs'] ?? [])), (int)($k['fallbackOffice'] ?? 1), !empty($k['readOnly']) ? 1 : 0,
                isset($k['endpoints']) ? json_encode($k['endpoints']) : null, $k['expiresAt'] ?? null, $k['group'] ?? null,
                (int)($l['readPerMinute'] ?? 60), (int)($l['readPerDay'] ?? 3000), (int)($l['writePerMinute'] ?? 60), (int)($l['writePerDay'] ?? 3000),
            ]);
    }

    // ---- reference data -----------------------------------------------------

    private static function reference(): void
    {
        foreach (self::SERVICES as $id => [$desc, $freq, $charge, $initial]) {
            self::put('serviceType', [
                'typeID' => $id, 'officeID' => -1, 'description' => $desc, 'frequency' => $freq, 'defaultCharge' => $charge,
                'category' => $id === 5 ? 'TERMITE' : 'GENERAL', 'reservice' => 0, 'defaultLength' => 30, 'defaultInitialCharge' => $initial,
                'initialID' => 0, 'minimumRecurringCharge' => 0.0, 'minimumInitialCharge' => 0.0, 'regularService' => $freq > 0 ? 1 : 0,
                'initial' => 0, 'glAccountID' => 0, 'seasonStart' => '', 'seasonEnd' => '', 'sentricon' => $id === 5 ? 1 : 0, 'visible' => 1,
                'defaultFollowupDelay' => 14, 'salesVisible' => 1, 'billingFrequency' => $freq ?: -1, 'billingTermsDays' => 0, 'templateType' => 'SERVICE_TYPE',
            ]);
        }
        // A service plan template, which cannot be used to create a subscription directly.
        self::put('serviceType', ['typeID' => 8, 'officeID' => -1, 'description' => 'Home Protection Plan', 'frequency' => 30, 'defaultCharge' => 49.0,
            'category' => 'GENERAL', 'visible' => 1, 'templateType' => 'SERVICE_PLAN_TYPE']);

        foreach (['Moving', 'Price', 'Service Quality', 'Doing It Themselves', 'Went With Competitor', 'Never Scheduled', 'Deceased'] as $i => $reason) {
            self::put('cancellationReason', ['reasonID' => $i + 1, 'officeID' => -1, 'visible' => 1, 'systemReserved' => 0, 'reason' => $reason]);
        }
        foreach (['Door to Door', 'Web Lead', 'Referral', 'Google', 'Facebook', 'Repeat Customer'] as $i => $src) {
            self::put('customerSource', ['customerSourceID' => $i + 1, 'sourceID' => $i + 1, 'officeID' => -1, 'source' => $src,
                'salesRoutesDefault' => $i === 0 ? 1 : 0, 'visible' => 1, 'dealsSource' => 0, 'systemReserved' => $i === 0 ? 1 : 0,
                'subSourceRequired' => 0, 'subsources' => []]);
        }
        foreach (['VIP' => 'VIP customer', 'DOG' => 'Dog in yard', 'GATE' => 'Gate code required', 'NOSMS' => 'Do not text'] as $code => $desc) {
            $id = self::next('genericFlag', 1);
            self::put('genericFlag', ['genericFlagID' => $id, 'officeID' => -1, 'code' => $code, 'description' => $desc, 'status' => 1,
                'type' => 'CUSTOMER', 'dateCreated' => self::dt(self::ago(500)), 'dateUpdated' => self::dt(self::ago(400))]);
        }
        foreach ([['Bait Station', 35.0], ['Glue Boards (10pk)', 12.5], ['Exclusion Materials', 75.0], ['Termite Inspection', 0.0]] as $i => [$desc, $amt]) {
            self::put('product', ['productID' => $i + 1, 'officeID' => -1, 'description' => $desc, 'glAccountID' => 0, 'amount' => $amt,
                'taxable' => 1, 'code' => strtoupper(substr(str_replace(' ', '', $desc), 0, 6)), 'category' => 'GENERAL', 'visible' => 1, 'salesVisible' => 1, 'recurring' => 0]);
        }
    }

    private static function office(int $id, array $o): void
    {
        [$city, $state, $zip, $tz, $lat, $lng] = $o;
        self::put('office', [
            'officeID' => $id, 'officeName' => "Mock Pest {$city}", 'companyID' => 1, 'licenseNumber' => 100000 + $id,
            'contactNumber' => self::phone(), 'contactEmail' => strtolower(str_replace(' ', '', $city)) . '@mockpest.example.com',
            'website' => 'https://www.mockpest.example.com', 'timeZone' => $tz,
            'address' => self::r(100, 9999) . ' ' . self::pick(self::STREETS), 'city' => $city, 'state' => $state, 'zip' => $zip,
            'invoiceAddress' => 'PO Box ' . self::r(100, 9999), 'invoiceCity' => $city, 'invoiceState' => $state, 'invoiceZip' => $zip,
            'cautionStatements' => 'Keep children and pets off treated areas until dry.', 'officeLatitude' => $lat, 'officeLongitude' => $lng,
        ]);
    }

    /** Teams + employees. Returns sales rep records for the office. */
    private static function staff(int $officeID, array $o, float $scale): array
    {
        if ($officeID === 1) {
            self::put('team', ['teamID' => 1, 'officeID' => -1, 'name' => 'Roaming Reps (Global)', 'teamLeader' => null]);
        }
        $teamIDs = [];
        foreach (['Alpha', 'Bravo'] as $i => $label) {
            $tid = 10 * $officeID + $i + 1;
            $teamIDs[] = $tid;
            self::put('team', ['teamID' => $tid, 'officeID' => $officeID, 'name' => "{$o[0]} {$label}", 'teamLeader' => null]);
        }

        $mk = function (int $type, bool $active) use ($officeID): array {
            $f = self::pick(self::FIRST);
            $l = self::pick(self::LAST);
            $id = self::next('employee', 1001);
            $user = strtolower(preg_replace('/[^a-z]/i', '', $f) . '.' . preg_replace('/[^a-z]/i', '', $l)) . $id;
            $updated = $active ? self::ago(self::r(0, 200)) : self::ago(self::r(60, 500));
            return [
                'employeeID' => $id, 'officeID' => $officeID, 'active' => $active ? 1 : 0,
                // FieldRoutes data is hand-entered: names occasionally carry stray whitespace.
                'fname' => self::chance(0.05) ? $f . ' ' : $f, 'lname' => $l, 'initials' => $f[0] . $l[0], 'nickname' => '',
                'type' => $type, 'phone' => self::phone(), 'email' => strtolower(preg_replace('/[^a-z.]/i', '', "$f.$l")) . "{$id}@mockpest.example.com",
                'username' => $user, 'experience' => $type === 2 ? self::weighted([0 => 40, 1 => 25, 2 => 15, 3 => 10, 4 => 6, 5 => 4]) : self::r(0, 10),
                'skills' => $type === 1 ? ['1' => 'General Pest', '2' => 'Termite'] : [],
                'pic' => self::chance(0.7) ? "https://s3.amazonaws.com/mock-fieldroutes/employee-pics/{$id}.jpg" : '',
                'linkedEmployeeIDs' => '', 'employeeLink' => '', 'licenseNumber' => $type === 1 ? 'LIC' . self::r(10000, 99999) : '',
                'supervisorID' => 0, 'roamingRep' => 0, 'regionalManagerOfficeIDs' => '',
                'lastLogin' => $active ? self::dt(self::ago(self::r(0, 14))) : self::dt($updated),
                'teamIDs' => [], 'primaryTeam' => 0, 'accessControlProfileID' => $type === 0 ? 1 : ($type === 1 ? 2 : 3),
                'accessControlProfileDescription' => [0 => 'Office Staff', 1 => 'Technician', 2 => 'Sales Rep'][$type],
                'startAddress' => '', 'startCity' => '', 'startState' => '', 'startZip' => '', 'startLat' => 0.0, 'startLng' => 0.0,
                'endAddress' => '', 'endCity' => '', 'endState' => '', 'endZip' => '', 'endLat' => 0.0, 'endLng' => 0.0,
                'dateUpdated' => self::d($updated), 'twoFactorRequired' => 0, 'twoFactorConfigDueDate' => null,
                'commissionRate' => 0.0, 'salesCommissionRate' => $type === 2 ? 0.25 : 0.0, 'serviceCommissionRate' => 0.0, 'scheduleCommissionRate' => 0.0,
            ];
        };

        self::put('employee', $mk(0, true));
        for ($i = 0; $i < 3; $i++) {
            self::put('employee', $mk(1, $i < 2 || self::chance(0.5)));
        }
        $reps = [];
        $repCount = max(3, (int)round(12 * $scale));
        for ($i = 0; $i < $repCount; $i++) {
            $e = $mk(2, self::chance(0.85));
            $roll = self::r(1, 100);
            if ($roll <= 75) {          // on a team, primaryTeam set
                $t = self::pick($teamIDs);
                $e['teamIDs'] = [$t];
                $e['primaryTeam'] = $t;
            } elseif ($roll <= 85) {    // on a team but primaryTeam "0" (clients must fall back to teamIDs[0])
                $e['teamIDs'] = [self::pick($teamIDs)];
            } elseif ($roll <= 90 && $officeID === 1) { // roaming / global team member
                $e['teamIDs'] = [1];
                $e['primaryTeam'] = 1;
            }                           // else: no team at all
            $reps[] = self::put('employee', $e);
        }
        // Team leaders: an active rep on the team; one team per office has none.
        foreach ($teamIDs as $i => $tid) {
            $members = array_values(array_filter($reps, fn($r) => in_array($tid, $r['teamIDs'], true) && $r['active'] === 1));
            if ($members && $i === 0) {
                $team = Db::find('team', $tid);
                $team['teamLeader'] = $members[0]['employeeID'];
                self::put('team', $team);
            }
        }
        return $reps;
    }

    // ---- door to door -------------------------------------------------------

    private static function doors(int $officeID, array $o, array $reps): void
    {
        [, $state, , , $lat, $lng, $cities] = $o;
        foreach ($reps as $rep) {
            // Own RNG stream per rep: counts/IDs don't drift with the clock.
            mt_srand(self::$seed * 7919 + $rep['employeeID']);
            // Inactive reps stopped knocking a while ago.
            $minAgo = $rep['active'] ? 0 : self::r(45, 200);
            $count = (int)round(self::r(150, 350) * ($rep['active'] ? 1 : 0.5));
            for ($i = 0; $i < $count; $i++) {
                $id = self::next('door', 300001);
                $created = self::ago($minAgo + self::skewedDays(400 - $minAgo));
                $status = self::weighted([0 => 45, 4 => 20, 2 => 12, 1 => 10, 3 => 5, 5 => 3, -1 => 5]);
                $updated = $status === 1 && self::chance(0.5) ? min(self::$now - 60, $created + self::r(1, 10) * 86400) : $created;
                $f = self::pick(self::FIRST);
                self::put('door', [
                    'doorID' => $id, 'officeID' => $officeID,
                    'lat' => round($lat + (mt_rand() / mt_getrandmax() - 0.5) * 0.3, 6), 'lng' => round($lng + (mt_rand() / mt_getrandmax() - 0.5) * 0.3, 6),
                    'timeCreated' => self::dt($created), 'dateUpdated' => self::d($updated), 'employeeID' => $rep['employeeID'],
                    'name' => $status >= 1 && $status <= 3 ? $f . ' ' . self::pick(self::LAST) : '',
                    'address' => self::r(100, 9999) . ' ' . self::pick(self::STREETS), 'city' => self::pick($cities), 'state' => $state,
                    'zip' => (string)self::r(10000, 99999), 'phone' => in_array($status, [1, 3], true) ? self::phone() : '',
                    'status' => $status, 'notes' => $status === 1 ? 'Come back after 5pm' : '',
                    'email' => '', 'callbackTime' => $status === 1 ? self::dt($created + 2 * 86400) : null,
                    'knockCounter' => self::r(1, 3), 'countryID' => 'US',
                ]);
                if (in_array($status, [2, 4], true) && self::chance(0.4)) {
                    $kid = self::next('knock', 1);
                    $type = self::chance(0.6) ? 1 : 0;
                    self::put('knock', ['knockID' => $kid, 'type' => $type, 'doorID' => $id, 'serviceID' => self::r(1, 5),
                        'employeeID' => $rep['employeeID'], 'dateAdded' => self::d($created), 'dateUpdated' => self::d($created)]);
                }
            }
        }
    }

    // ---- customers, subscriptions, appointments, payments --------------------

    /** @return int[] customer IDs */
    private static function customers(int $officeID, array $o, array $reps, float $scale): array
    {
        [, $state, , , $lat, $lng, $cities] = $o;
        $techs = array_values(array_filter(Db::where('employee', 'officeID', $officeID), fn($e) => $e['type'] === 1));
        $count = max(10, (int)round(250 * $scale));
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            // Own RNG stream per customer (stable IDs/fields regardless of clock-dependent branches).
            mt_srand(self::$seed * 100003 + $officeID * 10007 + $i);
            $rep = self::pick($reps);
            $repStart = $rep['active'] ? 0 : 60;
            $added = self::ago($repStart + self::skewedDays(420 - $repStart));
            $f = self::pick(self::FIRST);
            $l = self::pick(self::LAST);
            $id = self::next('customer', 10001);
            $ids[] = $id;
            $aPay = self::weighted(['No' => 40, 'CC' => 45, 'ACH' => 15]);
            $owes = self::chance(0.3);
            $age = $owes ? self::r(1, 120) : 0;
            $balance = $owes ? round(self::r(3000, 40000) / 100, 2) : 0.0;
            $c = [
                'customerID' => $id, 'billToAccountID' => 0, 'officeID' => $officeID, 'fname' => $f, 'lname' => $l,
                'companyName' => self::chance(0.05) ? "{$l} Holdings LLC" : '', 'spouse' => self::chance(0.3) ? self::pick(self::FIRST) : '',
                'commercialAccount' => 0, 'status' => 1, 'email' => self::chance(0.85) ? strtolower(preg_replace('/[^a-z]/i', '', $f . $l)) . "{$id}@example.com" : '',
                'phone1' => self::phone(), 'ext1' => '', 'phone2' => self::chance(0.2) ? self::phone() : '', 'ext2' => '',
                'address' => self::r(100, 9999) . ' ' . self::pick(self::STREETS), 'city' => self::pick($cities), 'state' => $state,
                'zip' => (string)self::r(10000, 99999), 'lat' => round($lat + (mt_rand() / mt_getrandmax() - 0.5) * 0.3, 6),
                'lng' => round($lng + (mt_rand() / mt_getrandmax() - 0.5) * 0.3, 6), 'squareFeet' => self::r(900, 4500),
                'aPay' => $aPay, 'autoPayPaymentProfileID' => $aPay === 'No' ? 0 : self::r(1000, 99999),
                'balance' => $balance, 'balanceAge' => $age, 'responsibleBalance' => $balance, 'responsibleBalanceAge' => $age,
                'agingDate' => $owes ? self::d(self::$now - $age * 86400) : '0000-00-00', 'responsibleAgingDate' => $owes ? self::d(self::$now - $age * 86400) : '0000-00-00',
                'paidInFull' => 0, 'maxMonthlyCharge' => 0.0, 'preferredBillingDate' => self::r(1, 28),
                'addedByID' => $rep['employeeID'], 'dateAdded' => self::dt($added), 'dateCancelled' => '0000-00-00 00:00:00', 'dateUpdated' => self::dt($added),
                'sourceID' => 1, 'source' => 'Door to Door', 'customerSourceID' => '1', 'customerSource' => 'Door to Door',
                'preferredTechID' => 0, 'smsReminders' => 1, 'phoneReminders' => 0, 'emailReminders' => 1, 'isSMSOptedOut' => 0,
                'customerLink' => '', 'customerNumber' => (string)$id, 'masterAccount' => '0', 'regionID' => 0, 'divisionID' => 0,
                'pendingCancel' => 0, 'salesmanAPay' => 0, 'termiteMonitoring' => 0, 'purpleDragon' => 0,
                'customerFlags' => self::chance(0.1) ? [['genericFlagID' => '3', 'code' => 'GATE', 'description' => 'Gate code required']] : [],
            ];
            $subCount = self::chance(0.85) ? 1 : 2;
            $lastUpdate = $added;
            $anyActive = false;
            $cancelledAt = 0;
            for ($s = 0; $s < $subCount; $s++) {
                $sold = $s === 0 ? $added : $added + self::r(30, 200) * 86400;
                if ($sold >= self::$now) {
                    break; // second sale hasn't happened yet
                }
                [$sub] = self::subscription($c, $sold, $rep, $reps, $techs, $s);
                if ((int)$sub['active'] === 1) {
                    $anyActive = true;
                } elseif ($sub['dateCancelled'] !== '0000-00-00 00:00:00') {
                    $cancelledAt = max($cancelledAt, strtotime($sub['dateCancelled']));
                }
            }
            if (!$anyActive && $cancelledAt) {
                $c['status'] = 0;
                $c['dateCancelled'] = self::dt($cancelledAt);
                $lastUpdate = max($lastUpdate, $cancelledAt);
            } elseif (self::chance(0.3)) {
                $lastUpdate = max($lastUpdate, $added + self::r(0, max(0, self::$now - $added - 60)));
            }
            // A slice of records gets touched recently so incremental syncs have work to do.
            if (self::chance(0.06)) {
                $lastUpdate = self::ago(self::r(0, 1));
            }
            $c['dateUpdated'] = self::dt($lastUpdate);
            self::put('customer', $c);
        }
        return $ids;
    }

    /** @return array{0: array, 1: int} subscription + last update timestamp */
    private static function subscription(array $c, int $sold, array $rep, array $reps, array $techs, int $n): array
    {
        $serviceID = self::weighted(array_map(fn($s) => $s[4], self::SERVICES));
        [$desc, $freq, $charge, $initialCharge] = self::SERVICES[$serviceID];
        // Derived from the customer ID so it never shifts: customer 10001 -> 20001/20002.
        $id = 20001 + 2 * ((int)$c['customerID'] - 10001) + $n;
        $agreement = self::chance(0.6) ? 12 : 24;
        $discount = self::chance(0.3) ? round($initialCharge * 0.2, 2) : 0.0;
        $initialTotal = $initialCharge - $discount;
        $perYear = $freq > 0 ? (int)round(360 / $freq) : 0;
        $billing = $freq === 0 ? -1 : (self::chance(0.01) ? 'CUSTOM' : ($freq <= 30 ? 30 : $freq));
        $soldBy = self::chance(0.9) ? $rep['employeeID'] : self::pick($reps)['employeeID'];
        $tech = $techs ? self::pick($techs)['employeeID'] : 0;
        $updated = $sold;

        $sub = [
            'subscriptionID' => $id, 'customerID' => $c['customerID'], 'billToAccountID' => $c['customerID'], 'officeID' => $c['officeID'],
            'dateAdded' => self::dt($sold), 'contractAdded' => self::dt($sold), 'active' => 1,
            'initialQuote' => $initialCharge, 'initialDiscount' => $discount, 'initialServiceTotal' => $initialTotal, 'yifDiscount' => 0.0,
            'recurringCharge' => $charge, 'contractValue' => round($initialTotal + $charge * $perYear * $agreement / 12, 2),
            'annualRecurringValue' => round($charge * $perYear, 2), 'billingFrequency' => $billing, 'frequency' => $freq,
            'followupService' => 30, 'agreementLength' => $agreement, 'nextService' => null, 'lastCompleted' => null,
            'serviceID' => $serviceID, 'serviceType' => $desc, 'soldBy' => $soldBy, 'soldBy2' => 0, 'soldBy3' => 0, 'preferredTech' => 0,
            'addedBy' => $soldBy, 'initialAppointmentID' => 0, 'initialStatus' => null, 'dateCancelled' => '0000-00-00 00:00:00',
            'nextAppointmentDueDate' => null, 'cxlNotes' => '', 'cancelledBy' => 0, 'subscriptionLink' => '', 'poNumber' => '',
            'leadID' => 0, 'sourceID' => 1, 'source' => 'Door to Door', 'annualRecurringServices' => $perYear, 'regionID' => 0,
            'initialInvoice' => 'INITIAL_COMPLETION', 'renewalFrequency' => 360, 'sentriconConnected' => 0, 'seasonalStart' => '0000-00-00',
            'seasonalEnd' => '0000-00-00', 'duration' => 30, 'callAhead' => 0, 'autopayPaymentProfileID' => (int)$c['autoPayPaymentProfileID'],
            'onHold' => 0, 'autoSchedule' => 1, 'includedInitialOnCustomSchedule' => 1,
            'recurringTicket' => ['templateID' => (string)$id, 'serviceCharge' => number_format($charge, 2, '.', ''), 'items' => []],
        ];

        $kind = self::weighted(['lead' => 5, 'noappt' => 5, 'appt' => 90]);
        if ($kind === 'lead') {
            $sub['active'] = -3;
            $sub['leadID'] = 900000 + $id;
            $sub['leadDateAdded'] = self::dt($sold);
            $sub['leadUpdated'] = self::dt($sold);
            $sub['leadAddedBy'] = $soldBy;
            $sub['leadStatus'] = 0;
            $sub['leadStageID'] = self::r(1, 4);
            $sub['leadAssignedTo'] = $soldBy;
            $sub['leadValue'] = $sub['contractValue'];
            self::put('subscription', $sub);
            return [$sub, $updated];
        }
        if ($kind === 'appt') {
            $apptTs = $sold + self::r(1, 14) * 86400;
            $outcome = $apptTs > self::$now ? 0 : self::weighted([1 => 80, -1 => 8, 2 => 4, 0 => 8]);
            $aid = self::appointment($sub, $apptTs, $outcome, $tech, true);
            $sub['initialAppointmentID'] = $aid;
            $sub['initialStatus'] = $outcome;
            if ($apptTs < self::$now) {
                $updated = max($updated, $apptTs);
            }
            if ($outcome === 1) {
                $sub['lastCompleted'] = self::dt($apptTs);
                self::payment($c, $sub, $apptTs, $initialTotal);
                $cancel = self::chance(0.25) ? $apptTs + self::r(20, 300) * 86400 : 0;
                if ($cancel >= self::$now) {
                    $cancel = 0; // cancellation hasn't happened yet
                }
                $t = $apptTs;
                $n = 0;
                while ($freq > 0 && ($t += $freq * 86400) < self::$now && $n++ < 8 && (!$cancel || $t < $cancel)) {
                    self::appointment($sub, $t, self::chance(0.93) ? 1 : -1, $tech, false);
                    $sub['lastCompleted'] = self::dt($t);
                    $updated = max($updated, $t);
                }
                // Monthly autopay style payments.
                if ($freq > 0) {
                    for ($p = $apptTs + 30 * 86400; $p < self::$now && (!$cancel || $p < $cancel); $p += 30 * 86400) {
                        self::payment($c, $sub, $p, $charge);
                    }
                }
                if ($freq > 0 && !$cancel) {
                    $sub['nextService'] = self::dt($t);
                    $sub['nextAppointmentDueDate'] = self::d($t);
                }
                if ($cancel || $freq === 0) {
                    if ($freq === 0) {
                        $cancel = min(self::$now - 60, $apptTs + 86400);
                    }
                    $sub['active'] = 0;
                    $sub['dateCancelled'] = self::dt(min(self::$now - 60, $cancel));
                    $sub['cxlNotes'] = $freq === 0 ? '' : self::pick(['Moving', 'Price', 'Doing It Themselves', 'Went With Competitor']);
                    $sub['cancelledBy'] = $freq === 0 ? 0 : self::pick($reps)['employeeID'];
                    $updated = max($updated, $cancel);
                }
            } elseif (in_array($outcome, [-1, 2], true) && self::chance(0.5)) {
                $sub['active'] = 0;
                $sub['dateCancelled'] = self::dt(min(self::$now - 60, $apptTs + 86400));
                $sub['cxlNotes'] = 'Never Scheduled';
                $updated = max($updated, $apptTs + 86400);
            }
        }
        $sub['dateUpdated'] = self::dt(min(self::$now - 60, $updated));
        if (self::chance(0.05)) {
            $sub['dateUpdated'] = self::dt(self::ago(self::r(0, 1)));
        }
        self::put('subscription', $sub);
        return [$sub, strtotime($sub['dateUpdated'])];
    }

    private static function appointment(array $sub, int $ts, int $status, int $tech, bool $initial): int
    {
        $id = self::next('appointment', 50001);
        $start = self::r(8, 16);
        self::put('appointment', [
            'appointmentID' => $id, 'officeID' => $sub['officeID'], 'customerID' => $sub['customerID'], 'subscriptionID' => $sub['subscriptionID'],
            'subscriptionRegionID' => 0, 'routeID' => 0, 'spotID' => 0, 'date' => self::d($ts),
            'start' => sprintf('%02d:00:00', $start), 'end' => sprintf('%02d:00:00', $start + 1), 'duration' => 30, 'type' => $sub['serviceID'],
            'dateAdded' => $initial ? $sub['dateAdded'] : self::dt($ts - 14 * 86400), 'employeeID' => $tech, 'status' => $status,
            'callAhead' => 0, 'isInitial' => $initial ? 1 : 0, 'subscriptionPreferredTech' => 0,
            'completedBy' => $status === 1 ? $tech : 0, 'servicedBy' => $status === 1 ? $tech : 0,
            'dateCompleted' => $status === 1 ? self::dt($ts + 3600) : null, 'notes' => '', 'officeNotes' => '',
            'timeIn' => $status === 1 ? self::dt($ts) : null, 'timeOut' => $status === 1 ? self::dt($ts + 1800) : null,
            'amountCollected' => 0.0, 'servicedInterior' => 0, 'ticketID' => 0, 'dateCancelled' => $status === -1 ? self::dt($ts - 86400) : null,
            'cancellationReason' => $status === -1 ? 'Customer request' : '', 'appointmentNotes' => '', 'doInterior' => 0,
            'dateUpdated' => self::dt(min(self::$now - 60, $ts + 3600)), 'cancelledBy' => 0, 'assignedTech' => $tech,
            'timeWindow' => 'AM', 'autoScheduled' => $initial ? 0 : 1, 'productionValue' => $initial ? $sub['initialServiceTotal'] : $sub['recurringCharge'],
            'originalAppointmentID' => 0, 'dueDate' => self::d($ts),
        ]);
        return $id;
    }

    private static function payment(array $c, array $sub, int $ts, float $amount): void
    {
        if ($amount <= 0) {
            return;
        }
        $id = self::next('payment', 70001);
        $method = ['CC' => 3, 'ACH' => 4][$c['aPay']] ?? self::weighted([1 => 20, 2 => 30, 3 => 50]);
        $status = self::weighted([1 => 95, 0 => 4, 2 => 1]);
        $ts = min(self::$now - 60, $ts + self::r(0, 3) * 3600);
        self::put('payment', [
            'paymentID' => $id, 'officeID' => $c['officeID'], 'customerID' => $c['customerID'], 'date' => self::dt($ts),
            'paymentMethod' => $method, 'amount' => $amount, 'appliedAmount' => $status === 1 ? $amount : 0.0, 'unassignedAmount' => 0.0,
            'status' => $status, 'invoiceIDs' => '', 'paymentApplications' => [], 'employeeID' => 0, 'officePayment' => 0,
            'collectionPayment' => 0, 'writeOff' => 0, 'creditMemo' => 0, 'paymentOrigin' => 0, 'originalPaymentID' => 0,
            'lastFour' => in_array($method, [3, 4], true) ? str_pad((string)self::r(0, 9999), 4, '0', STR_PAD_LEFT) : '',
            'notes' => $status === 0 ? 'Declined: insufficient funds' : '', 'customerNotes' => '',
            'batchOpened' => self::dt($ts), 'batchClosed' => self::dt($ts + 3600), 'paymentSource' => $c['aPay'] === 'No' ? 'Manual' : 'Batch Process',
            'dateUpdated' => self::dt($ts), 'transactionID' => self::r(100000, 999999),
            // 30% applied to the customer's overall balance: subscriptionID 0.
            'subscriptionID' => self::chance(0.3) ? 0 : $sub['subscriptionID'],
            'cardType' => $method === 3 ? self::pick(['Visa', 'Mastercard', 'Amex', 'Discover']) : '',
        ]);
    }

    /**
     * FieldRoutes soft delete: negate officeID (5 -> -5) on the customer and every
     * record it owns, and bump dateUpdated. Returns affected counts.
     */
    public static function softDeleteCustomer(int $customerID, bool $ownTransaction = true): array
    {
        $c = Db::find('customer', $customerID);
        if ($c === null) {
            throw new ApiError("Customer {$customerID} not found", 404);
        }
        $now = $ownTransaction ? date('Y-m-d H:i:s') : self::dt(self::ago(1));
        $affected = [];
        foreach (['customer', 'subscription', 'appointment', 'payment', 'note', 'ticket'] as $entity) {
            $rows = $entity === 'customer' ? [$c] : Db::where($entity, 'customerID', $customerID);
            foreach ($rows as $row) {
                $row['officeID'] = -abs((int)$row['officeID']);
                if (array_key_exists('dateUpdated', $row) || isset(Schema::fields($entity)['dateUpdated'])) {
                    $row['dateUpdated'] = $now;
                }
                Db::save($entity, (int)$row[Schema::pk($entity)], $row);
                $affected[$entity] = ($affected[$entity] ?? 0) + 1;
            }
        }
        return $affected;
    }
}
