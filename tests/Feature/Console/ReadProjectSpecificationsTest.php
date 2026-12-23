<?php

namespace Tests\Feature\Console;

use Illuminate\Console\Command;
use Tests\TestCase;

class ReadProjectSpecificationsTest extends TestCase
{
    public function test_reads_the_selected_project_specification_file(): void
    {
        $this->artisan('spec:read', ['file' => 'erd.dbml'])
            ->expectsOutputToContain('=== erd.dbml ===')
            ->expectsOutputToContain('Table users')
            ->assertExitCode(Command::SUCCESS);
    }

    public function test_rejects_an_unknown_project_specification_file(): void
    {
        $this->artisan('spec:read', ['file' => '../.env'])
            ->expectsOutputToContain('Unknown file.')
            ->assertExitCode(Command::FAILURE);
    }
}
