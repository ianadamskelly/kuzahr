<?php

namespace OrangeHRM\Attendance\Command;

use OrangeHRM\Attendance\Service\ZKTecoIntegrationService;
use OrangeHRM\Framework\Console\Command;
use OrangeHRM\Core\Traits\ORM\EntityManagerTrait;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class SyncZKTecoEmployeesCommand extends Command
{
    use EntityManagerTrait;

    // The name of the command (the part after "bin/console")
    public function getCommandName(): string
    {
        return 'attendance:sync-zkteco-employees';
    }
    protected static $defaultDescription = 'Synchronizes employees from ZKTeco BioTime API into OrangeHRM.';

    protected function configure(): void
    {
        $this
            ->setDescription(self::$defaultDescription)
            ->setHelp('This command allows you to sync employees from ZKTeco BioTime API directly to OrangeHRM.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln([
            'ZKTeco BioTime Employee Sync',
            '============================',
            '',
        ]);

        $output->writeln('Starting synchronization...');

        $bioTimeService = new ZKTecoIntegrationService($this->getEntityManager());
        [$successCount, $failureCount] = $bioTimeService->syncEmployees();

        $output->writeln("Sync completed.");
        $output->writeln("Successfully synced/verified: <info>{$successCount}</info> employees.");
        if ($failureCount > 0) {
            $output->writeln("Failed to sync: <error>{$failureCount}</error> employees.");
        }

        // Return successfully
        return Command::SUCCESS;
    }
}
