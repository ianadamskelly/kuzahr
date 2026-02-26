<?php

namespace OrangeHRM\Attendance\Service;

use DateTime;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use OrangeHRM\Entity\AttendanceRecord;
use OrangeHRM\Entity\Employee;

/**
 * Service to handle integration with ZKTeco BioTime API
 */
class ZKTecoIntegrationService
{
    private EntityManagerInterface $entityManager;
    private Client $httpClient;

    // TODO: Move these to OrangeHRM system configuration or .env later
    private string $bioTimeApiUrl = 'http://192.168.2.40:8008/iclock/api/transactions/';
    private string $apiUsername = 'admin';
    private string $apiPassword = '38619202@Kelcy';

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
        $this->httpClient = new Client([
            'base_uri' => $this->bioTimeApiUrl,
            'timeout' => 30.0,
        ]);
    }

    /**
     * Synchronizes attendance records from BioTime
     * 
     * @param DateTime|null $startTime The start time to fetch records from
     * @param DateTime|null $endTime The end time to fetch records to
     * @return array [successCount, failureCount]
     */
    public function syncRecords(?DateTime $startTime = null, ?DateTime $endTime = null): array
    {
        // Prepare API request parameters
        $queryParams = [
            'format' => 'json'
        ];
        if ($startTime) {
            $queryParams['start_time'] = $startTime->format('Y-m-d H:i:s');
        }
        if ($endTime) {
            $queryParams['end_time'] = $endTime->format('Y-m-d H:i:s');
        }

        $successCount = 0;
        $failureCount = 0;

        try {
            $nextUrl = '';

            do {
                $options = [
                    'auth' => [$this->apiUsername, $this->apiPassword]
                ];

                if ($nextUrl === '') {
                    $options['query'] = $queryParams;
                }

                // Fetch transactions
                $response = $this->httpClient->get($nextUrl, $options);

                $data = json_decode($response->getBody()->getContents(), true);
                $transactions = $data['data'] ?? [];

                foreach ($transactions as $transaction) {
                    if ($this->processTransaction($transaction)) {
                        $successCount++;
                    }
                    else {
                        $failureCount++;
                    }
                }

                $this->entityManager->flush();

                $nextUrlRaw = $data['next'] ?? null;
                if ($nextUrlRaw) {
                    // Extract relative path + query so it uses the base_uri configured in Guzzle
                    $parsed = parse_url($nextUrlRaw);
                    $nextUrl = ($parsed['path'] ?? '') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');
                }
                else {
                    $nextUrl = null;
                }

            } while ($nextUrl !== null);

            return [$successCount, $failureCount];

        }
        catch (GuzzleException $e) {
            error_log("Error fetching BioTime transactions: " . $e->getMessage());
            return [$successCount, $failureCount]; // Return count of what we successfully synced so far
        }
    }

    /**
     * Processes a single BioTime transaction and creates an AttendanceRecord
     */
    private function processTransaction(array $transaction): bool
    {
        /*
         * Typical BioTime transaction array structure:
         * [
         *   'emp_code' => '001',
         *   'punch_time' => '2023-10-25 09:00:00',
         *   'punch_state' => '0' // 0=Check-in, 1=Check-out (Depending on device config)
         * ]
         */

        $empCode = $transaction['emp_code'] ?? null;
        $punchTimeStr = $transaction['punch_time'] ?? null;

        if (!$empCode || !$punchTimeStr) {
            return false;
        }

        // Assuming BioTime emp_code maps exactly to OrangeHRM Employee->empNumber
        /** @var Employee|null $employee */
        $employee = $this->entityManager->getRepository(Employee::class)->findOneBy(['empNumber' => $empCode]);

        if (!$employee) {
            error_log("Employee not found for BioTime emp_code: {$empCode}");
            return false;
        }

        $punchTime = new DateTime($punchTimeStr, new DateTimeZone('UTC')); // Adjust timezone as necessary

        $startOfDay = (clone $punchTime)->setTime(0, 0, 0);
        $endOfDay = (clone $punchTime)->setTime(23, 59, 59);

        // Find existing record for this employee on this date
        /** @var AttendanceRecord|null $existingRecord */
        $existingRecord = $this->entityManager->getRepository(AttendanceRecord::class)
            ->createQueryBuilder('a')
            ->where('a.employee = :employee')
            ->andWhere('a.punchInUtcTime >= :startOfDay')
            ->andWhere('a.punchInUtcTime <= :endOfDay')
            ->setParameter('employee', $employee)
            ->setParameter('startOfDay', $startOfDay)
            ->setParameter('endOfDay', $endOfDay)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($existingRecord) {
            $currentIn = $existingRecord->getPunchInUtcTime();
            $currentOut = $existingRecord->getPunchOutUtcTime();

            if ($currentIn && $punchTime < $currentIn) {
                $existingRecord->setPunchInUtcTime(clone $punchTime);
                $existingRecord->setPunchInUserTime(clone $punchTime);
            }

            if (!$currentOut && $punchTime > $currentIn) {
                $existingRecord->setPunchOutUtcTime(clone $punchTime);
                $existingRecord->setPunchOutUserTime(clone $punchTime);
                $existingRecord->setState(AttendanceRecord::STATE_PUNCHED_OUT);
                $existingRecord->setPunchOutNote("Synced from ZKTeco BioTime");
            }
            elseif ($currentOut && $punchTime > $currentOut) {
                $existingRecord->setPunchOutUtcTime(clone $punchTime);
                $existingRecord->setPunchOutUserTime(clone $punchTime);
                $existingRecord->setState(AttendanceRecord::STATE_PUNCHED_OUT);
                $existingRecord->setPunchOutNote("Synced from ZKTeco BioTime");
            }
        }
        else {
            // Create a new record
            $record = new AttendanceRecord();
            $record->setEmployee($employee);
            $record->setState(AttendanceRecord::STATE_PUNCHED_IN);
            $record->setPunchInUtcTime(clone $punchTime);
            $record->setPunchInUserTime(clone $punchTime);
            $record->setPunchInNote("Synced from ZKTeco BioTime");
            $this->entityManager->persist($record);
        }

        return true;
    }

    /**
     * Synchronizes employees from BioTime
     *
     * @return array [successCount, failureCount]
     */
    public function syncEmployees(): array
    {
        $queryParams = [
            'format' => 'json'
        ];

        $successCount = 0;
        $failureCount = 0;

        try {
            $nextUrl = str_replace('iclock/api/transactions/', 'personnel/api/employees/', $this->bioTimeApiUrl);

            do {
                $options = [
                    'auth' => [$this->apiUsername, $this->apiPassword]
                ];

                if (strpos($nextUrl, '?') === false) {
                    $options['query'] = $queryParams;
                }

                // Fetch employees
                $response = $this->httpClient->get($nextUrl, $options);

                $data = json_decode($response->getBody()->getContents(), true);
                $employees = $data['data'] ?? [];

                foreach ($employees as $employeeData) {
                    if ($this->processEmployee($employeeData)) {
                        $successCount++;
                    }
                    else {
                        $failureCount++;
                    }
                }

                $this->entityManager->flush();

                $nextUrlRaw = $data['next'] ?? null;
                if ($nextUrlRaw) {
                    // Extract relative path + query so it uses the base_uri
                    $parsed = parse_url($nextUrlRaw);
                    $nextUrl = ($parsed['path'] ?? '') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');
                }
                else {
                    $nextUrl = null;
                }

            } while ($nextUrl !== null);

            return [$successCount, $failureCount];

        }
        catch (GuzzleException $e) {
            error_log("Error fetching BioTime employees: " . $e->getMessage());
            return [$successCount, $failureCount];
        }
    }

    /**
     * Processes a single BioTime employee and creates an OrangeHRM Employee if not exists
     */
    private function processEmployee(array $employeeData): bool
    {
        $empCode = $employeeData['emp_code'] ?? null;
        if (!$empCode) {
            return false;
        }

        /** @var Employee|null $employee */
        $employee = $this->entityManager->getRepository(Employee::class)->findOneBy(['empNumber' => $empCode]);

        if ($employee) {
            // Already exists
            return true;
        }

        $employee = new Employee();

        // EmpNumber is typically auto-incremented or strictly managed, but for parity we force it to match BioTime's emp_code
        // Note: doctrine might ignore this if ID is generated automatically. 
        // In OrangeHRM, the visible ID is usually employeeId, and empNumber is the internal PK. 
        // We will set BOTH so the attendance sync finds it directly by empNumber
        $employee->setEmpNumber((int)$empCode);
        $employee->setEmployeeId($empCode);

        // Biometric system format is typically full name in first_name 
        $fullName = trim($employeeData['first_name'] ?? 'Unknown');
        $nameParts = explode(' ', $fullName);

        $firstName = array_shift($nameParts);
        $lastName = count($nameParts) > 0 ? implode(' ', $nameParts) : 'Doe'; // OrangeHRM requires lastName 

        $employee->setFirstName($firstName ?: 'Unknown');
        $employee->setLastName($lastName);

        if (!empty($employeeData['hire_date'])) {
            try {
                $employee->setJoinedDate(new DateTime($employeeData['hire_date']));
            }
            catch (\Exception $e) {
            // Ignore invalid dates
            }
        }

        // We persist it but bypass PK generation if possible, or mapping might be complex
        // We'll see if OrangeHRM auto-generator overrides this. 
        $this->entityManager->persist($employee);

        // We MUST force the ID to be $empCode for the current attendance logic to hold
        $metadata = $this->entityManager->getClassMetadata(Employee::class);
        $metadata->setIdGeneratorType(\Doctrine\ORM\Mapping\ClassMetadata::GENERATOR_TYPE_NONE);
        $metadata->setIdGenerator(new \Doctrine\ORM\Id\AssignedGenerator());

        return true;
    }
}
