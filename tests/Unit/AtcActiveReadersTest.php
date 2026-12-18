<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * atc_active only says the inactivity check has not deactivated a row. Read
 * alone it is wrong for activity that no longer counts, so new code must go
 * through AtcActivityService. Each file below is reviewed and allowed.
 */
class AtcActiveReadersTest extends TestCase
{
    /**
     * @var array<string, string>
     */
    private const ALLOWED = [
        'app/Services/AtcActivityService.php' => 'owns the rules',
        'app/Models/AtcActivity.php' => 'fillable and cast',
        'app/Models/User.php' => 'fillable',
        'app/Console/Commands/UpdateAtcActivity.php' => 'writes rows the service judged lapsed',
        'app/Console/Commands/UpdateAtcHours.php' => 'log message only',
        'app/Console/Commands/SendAtcInactivityReminder.php' => 'query limited with whereCounted()',
        'app/Http/Controllers/API/UserController.php' => 'combined with countsIn()',
        'app/Http/Controllers/RosterController.php' => 'query limited with whereCounted()',
        'app/Http/Controllers/TrainingController.php' => 'applicants are in the division, where every row counts',
        'app/Services/TrainingService.php' => 'writes the grant for a training in the division',
    ];

    #[Test]
    public function only_reviewed_files_touch_atc_active(): void
    {
        $root = dirname(__DIR__, 2);
        $files = [];

        foreach (['app', 'resources/views'] as $directory) {
            foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/$directory")) as $file) {
                if ($file->isFile() && str_contains(file_get_contents($file->getPathname()), 'atc_active')) {
                    $files[] = substr($file->getPathname(), strlen($root) + 1);
                }
            }
        }

        $this->assertSame([], array_values(array_diff($files, array_keys(self::ALLOWED))), 'Read activity through AtcActivityService, or review the file and add it to ALLOWED.');
    }
}
