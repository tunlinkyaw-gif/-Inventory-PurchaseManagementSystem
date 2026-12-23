<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Console\Output\OutputInterface;

class ReadProjectSpecifications extends Command
{
    private const FILES = [
        '07-inventory-purchase.md',
        'erd.dbml',
        'workflow.drawio',
    ];

    protected $signature = 'spec:read
                            {file=all : File to read (all, 07-inventory-purchase.md, erd.dbml, or workflow.drawio)}';

    protected $description = 'Read the inventory and purchase project specification files';

    public function handle(Filesystem $files): int
    {
        $file = (string) $this->argument('file');

        if ($file !== 'all' && ! in_array($file, self::FILES, true)) {
            $this->components->error('Unknown file. Choose all, 07-inventory-purchase.md, erd.dbml, or workflow.drawio.');

            return self::FAILURE;
        }

        $selectedFiles = $file === 'all' ? self::FILES : [$file];

        foreach ($selectedFiles as $filename) {
            $path = base_path($filename);

            if (! $files->isFile($path)) {
                $this->components->error("File not found: {$filename}");

                return self::FAILURE;
            }

            $this->output->writeln("=== {$filename} ===", OutputInterface::OUTPUT_RAW);
            $this->output->writeln($files->get($path), OutputInterface::OUTPUT_RAW);
            $this->output->writeln('', OutputInterface::OUTPUT_RAW);
        }

        return self::SUCCESS;
    }
}
