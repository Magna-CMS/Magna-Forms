<?php

declare(strict_types=1);

namespace Magna\Forms\Console;

use Illuminate\Console\Command;
use Magna\Forms\Models\Form;
use Magna\Forms\Models\Submission;

/**
 * Deletes submissions older than their form's retention_days. Forms with no
 * retention set are never touched.
 */
final class PruneSubmissionsCommand extends Command
{
    protected $signature = 'forms:prune';

    protected $description = 'Delete form submissions older than each form\'s retention period.';

    public function handle(): int
    {
        $deleted = 0;

        Form::query()->whereNotNull('retention_days')->where('retention_days', '>', 0)->each(
            function (Form $form) use (&$deleted): void {
                $deleted += Submission::query()
                    ->where('form_id', $form->id)
                    ->where('created_at', '<', now()->subDays((int) $form->retention_days))
                    ->delete();
            },
        );

        $this->info("Pruned {$deleted} submission(s).");

        return self::SUCCESS;
    }
}
