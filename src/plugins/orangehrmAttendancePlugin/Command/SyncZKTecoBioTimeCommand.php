<?php

namespace OrangeHRM\Attendance\Command;

use OrangeHRM\Attendance\Service\ZKTecoIntegrationService;
use OrangeHRM\Framework\Console\Command;
use OrangeHRM\Core\Traits\ORM\EntityManagerTrait;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SyncZKTecoBioTimeCommand extends Command
{
    use EntityManagerTrait;

    // The name of the command (the part after "bin/console")
    public function getCommandName(): string
    {
        return 'attendance:sync-zkteco';
    }
    protected static $defaultDescription = 'Synchronizes attendance records from ZKTeco BioTime API into OrangeHRM.';



    protected function configure(): void
    {
        $this
            ->setDescription(self::$defaultDescription)
            ->setHelp('This command allows you to sync punches from ZKTeco BioTime API directly to OrangeHRM attendance records.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln([
            'ZKTeco BioTime Sync',
            '===================',
            '',
        ]);

        $output->writeln('Starting synchronization...');

        // In a real scenario, you might want to only sync records from the last X hours
        $bioTimeService = new ZKTecoIntegrationService($this->getEntityManager());
        [$successCount, $failureCount] = $bioTimeService->syncRecords();

        $output->writeln("Sync completed.");
        $output->writeln("Successfully synced: <info>{$successCount}</info> records.");
        if ($failureCount > 0) {
            $output->writeln("Failed to sync: <error>{$failureCount}</error> records.");
        }

        // Return successfully
        return Command::SUCCESS;
    }
}
