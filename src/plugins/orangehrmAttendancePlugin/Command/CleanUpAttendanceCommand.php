<?php

namespace OrangeHRM\Attendance\Command;

use DateTime;
use DateTimeZone;
use OrangeHRM\Entity\AttendanceRecord;
use OrangeHRM\Entity\Employee;
use OrangeHRM\Framework\Console\Command;
use OrangeHRM\Core\Traits\ORM\EntityManagerTrait;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CleanUpAttendanceCommand extends Command
{
    use EntityManagerTrait;

    public function getCommandName(): string
    {
        return 'attendance:cleanup-duplicates';
    }

    protected static $defaultDescription = 'Cleans up duplicate attendance records on the same day by merging in/out per employee.';

    protected function configure(): void
    {
        $this
            ->setDescription(self::$defaultDescription)
            ->setHelp('This command finds multiple attendance records for the same employee on the same day and merges them into one record spanning from the earliest punch in to the latest punch out.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln([
            'Attendance Duplicate Cleanup',
            '============================',
            '',
        ]);

        $output->writeln('Looking for duplicate records...');

        $em = $this->getEntityManager();

        // Find employees that have multiple records on the same day. Or just iterate all records, group by employee and day
        // For simplicity and safety, let's fetch all records, group them in memory, and clean them. 
        // If the database is huge, this might be slow, but it's safe and quick to write.

        /** @var AttendanceRecord[] $allRecords */
        $allRecords = $em->getRepository(AttendanceRecord::class)->findBy([], ['employee' => 'ASC', 'punchInUtcTime' => 'ASC']);

        $output->writeln("Fetched " . count($allRecords) . " total records. Processing...");

        $grouped = [];

        foreach ($allRecords as $record) {
            $empId = $record->getEmployee()->getEmpNumber();
            $inTime = $record->getPunchInUtcTime();

            if (!$inTime) {
                // Should not happen, but safe fallback
                $inTime = $record->getPunchOutUtcTime();
            }
            if (!$inTime)
                continue;

            // Assuming the punch time defines the "day"
            $dayString = $inTime->format('Y-m-d');

            $grouped[$empId][$dayString][] = $record;
        }

        $mergedCount = 0;
        $deletedCount = 0;

        foreach ($grouped as $empId => $days) {
            foreach ($days as $dayString => $records) {
                if (count($records) <= 1) {
                    continue; // No duplicates for this day
                }

                // We have multiple records. Find earliest In and latest Out.
                $earliestIn = null;
                $earliestInUser = null;
                $latestOut = null;
                $latestOutUser = null;

                foreach ($records as $record) {
                    $in = $record->getPunchInUtcTime();
                    if ($in) {
                        if ($earliestIn === null || $in < $earliestIn) {
                            $earliestIn = clone $in;
                            $earliestInUser = $record->getPunchInUserTime() ? clone $record->getPunchInUserTime() : clone $in;
                        }
                    }

                    $out = $record->getPunchOutUtcTime();
                    if ($out) {
                        if ($latestOut === null || $out > $latestOut) {
                            $latestOut = clone $out;
                            $latestOutUser = $record->getPunchOutUserTime() ? clone $record->getPunchOutUserTime() : clone $out;
                        }
                    }
                }

                // If there's no punch in somehow, fall back to earliest out
                if ($earliestIn === null && $latestOut !== null) {
                    // Try to find earliest out instead to use as "In" to satisfy DB layout if required
                    foreach ($records as $record) {
                        $out = $record->getPunchOutUtcTime();
                        if ($earliestIn === null || ($out && $out < $earliestIn)) {
                            $earliestIn = clone $out;
                            $earliestInUser = clone $out;
                        }
                    }
                }

                // Keep the first record as the master, update it, and delete the rest.
                $master = $records[0];

                $master->setPunchInUtcTime($earliestIn);
                $master->setPunchInUserTime($earliestInUser);

                if ($latestOut) {
                    $master->setPunchOutUtcTime($latestOut);
                    $master->setPunchOutUserTime($latestOutUser);
                    $master->setState(AttendanceRecord::STATE_PUNCHED_OUT);
                }
                else {
                    $master->setState(AttendanceRecord::STATE_PUNCHED_IN);
                }

                // Note that we changed it
                $master->setPunchInNote("Cleaned up & merged from duplicates");

                // Remove others
                for ($i = 1; $i < count($records); $i++) {
                    $em->remove($records[$i]);
                    $deletedCount++;
                }

                $mergedCount++;
            }
        }

        $output->writeln("Applying changes to the database...");
        $em->flush();

        $output->writeln("Cleanup completed.");
        $output->writeln("Merged <info>{$mergedCount}</info> days of duplicate punches.");
        $output->writeln("Deleted <info>{$deletedCount}</info> redundant records.");

        return Command::SUCCESS;
    }
}
