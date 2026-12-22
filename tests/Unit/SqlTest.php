<?php

namespace Tests\Unit;

use App\Services\Sql\Sql;
use Illuminate\Database\Connection;
use Illuminate\Database\Query\Grammars\MySqlGrammar;
use Illuminate\Database\Query\Grammars\PostgresGrammar;
use Illuminate\Database\Query\Grammars\SQLiteGrammar;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SqlTest extends TestCase
{
    #[Test]
    #[DataProvider('ilikeFormats')]
    public function ilike_formats_single_and_multiple_columns(string $grammarClass, string|array $columns, string $expected): void
    {
        $grammar = new $grammarClass(new Connection(null));
        DB::shouldReceive('getQueryGrammar')->andReturn($grammar);

        $this->assertSame($expected, Sql::ilike($columns));
    }

    public static function ilikeFormats(): array
    {
        return [
            'postgres single column' => [PostgresGrammar::class, 'users.id', 'CAST("users"."id" AS TEXT) ILIKE ?'],
            'postgres multiple columns' => [PostgresGrammar::class, ['first_name', 'last_name'], 'LOWER(("first_name" || \' \' || "last_name")) ILIKE ?'],
            'sqlite single column' => [SQLiteGrammar::class, 'users.id', 'LOWER("users"."id") LIKE LOWER(?)'],
            'sqlite multiple columns' => [SQLiteGrammar::class, ['first_name', 'last_name'], 'LOWER(("first_name" || \' \' || "last_name")) LIKE LOWER(?)'],
            'mysql single column' => [MySqlGrammar::class, 'users.id', 'LOWER(`users`.`id`) LIKE LOWER(?)'],
            'mysql multiple columns' => [MySqlGrammar::class, ['first_name', 'last_name'], 'LOWER(concat(`first_name`, \' \', `last_name`)) LIKE LOWER(?)'],
        ];
    }

    #[Test]
    public function ilike_matches_a_pattern_spanning_multiple_columns(): void
    {
        if (! in_array('sqlite', \PDO::getAvailableDrivers(), true)) {
            $this->markTestSkipped('The PDO SQLite driver is required.');
        }

        $connection = new Connection(new \PDO('sqlite::memory:'));
        DB::shouldReceive('getQueryGrammar')->andReturn(new SQLiteGrammar($connection));
        $query = $connection->getPdo()->prepare('SELECT ' . Sql::ilike(['first_name', 'last_name']) . ' AS matches FROM (SELECT ? AS first_name, ? AS last_name)');
        $query->execute(['%b t%', 'web', 'ten']);

        $this->assertSame(1, $query->fetchColumn());
    }
}
