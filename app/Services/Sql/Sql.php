<?php

namespace App\Services\Sql;

use Illuminate\Database\Query\Grammars\PostgresGrammar;
use Illuminate\Database\Query\Grammars\SQLiteGrammar;
use Illuminate\Support\Facades\DB;

/**
 * Extended SQL Grammar to ease vendor-agnostic raw SQL building.
 */
class Sql
{
    public static function as(string $query, string $alias): string
    {
        $grammar = DB::getQueryGrammar();
        $escapedAlias = $grammar->wrap($alias);

        return "$query as $escapedAlias";
    }

    public static function date(string $column, string $alias): string
    {
        $grammar = DB::getQueryGrammar();
        if ($grammar instanceof PostgresGrammar) {
            $sql = "date_trunc('day', $column)";
        } else {
            $sql = "DATE($column)";
        }

        return Sql::as($sql, $alias);
    }

    public static function month(string $column, string $alias): string
    {
        $grammar = DB::getQueryGrammar();
        if ($grammar instanceof PostgresGrammar) {
            $sql = "EXTRACT(MONTH FROM $column)";
        } elseif ($grammar instanceof SQLiteGrammar) {
            $sql = "strftime('%m', $column)";
        } else {
            $sql = "MONTH($column)";
        }

        return SQL::as($sql, $alias);
    }

    /**
     * Derive a text based case insensitive ILIKE equivalent across grammars
     *
     * @param  string|non-empty-array<string>  $columns  Column name or names to search.
     * @return string SQL expression containing one parameter placeholder.
     */
    public static function ilike(string|array $columns): string
    {
        $grammar = DB::getQueryGrammar();

        if (is_string($columns)) {
            $columns = $grammar->wrap($columns);
            if ($grammar instanceof PostgresGrammar) {
                // Postgres doesn't auto cast numeric columns like id to strings for like
                $expression = 'CAST(' . $columns . ' AS TEXT)';
            } else {
                $expression = 'LOWER(' . $columns . ')';
            }
        } else {
            $expressions = [];
            foreach ($columns as $column) {
                if ($expressions !== []) {
                    $expressions[] = "' '";
                }
                $expressions[] = $grammar->wrap($column);
            }
            $expression = 'LOWER(' . self::concat(...$expressions) . ')';
        }

        if ($grammar instanceof PostgresGrammar) {
            return $expression . ' ILIKE ?';

        } else {
            return $expression . ' LIKE LOWER(?)';
        }
    }

    /**
     * Build an ANSI-standard COALESCE expression over the given columns,
     * returning the first non-null value. Portable across sqlite/MySQL/Postgres.
     */
    public static function coalesce(string ...$columns): string
    {
        return 'COALESCE(' . implode(', ', $columns) . ')';
    }

    /**
     * Concatenate the given SQL expressions into a single string. Sqlite and
     * Postgres use the ANSI `||` operator; MySQL, where `||` means logical OR
     * by default, uses its `concat()` function. String literals must be quoted
     * by the caller, e.g. `Sql::concat('first_name', "' '", 'last_name')`.
     */
    public static function concat(string ...$expressions): string
    {
        $grammar = DB::getQueryGrammar();

        if ($grammar instanceof PostgresGrammar || $grammar instanceof SQLiteGrammar) {
            return '(' . implode(' || ', $expressions) . ')';
        }

        return 'concat(' . implode(', ', $expressions) . ')';
    }
}
