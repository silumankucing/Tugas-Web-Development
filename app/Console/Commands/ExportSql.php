<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDO;

class ExportSql extends Command
{
    /**
     * @var string
     */
    protected $signature = 'app:export-sql
        {--path= : Berkas tujuan (default: database/exports/[driver]-[tanggal].sql)}
        {--schema-only : Ekspor struktur tabel saja tanpa data}';

    /**
     * @var string
     */
    protected $description = 'Ekspor skema + data database aktif menjadi satu berkas .sql';

    public function handle(): int
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if (! in_array($driver, ['sqlite', 'mysql', 'mariadb'], true)) {
            $this->components->error("Driver [$driver] belum didukung. Gunakan mysqldump atau pg_dump.");

            return self::FAILURE;
        }

        $tables = $this->tables($connection, $driver);

        if ($tables === []) {
            $this->components->warn('Tidak ada tabel yang bisa diekspor.');

            return self::FAILURE;
        }

        $path = $this->option('path') ?: database_path(
            'exports/'.$driver.'-'.now()->format('Ymd-His').'.sql'
        );

        File::ensureDirectoryExists(dirname($path));

        $handle = fopen($path, 'wb');
        $withData = ! $this->option('schema-only');

        fwrite($handle, $this->header($connection, $driver));
        fwrite($handle, $driver === 'sqlite'
            ? "PRAGMA foreign_keys=OFF;\nBEGIN TRANSACTION;\n\n"
            : "SET FOREIGN_KEY_CHECKS=0;\nSET NAMES utf8mb4;\n\n");

        foreach ($tables as $table) {
            $this->dumpTable($handle, $connection, $driver, $table, $withData);
        }

        fwrite($handle, $driver === 'sqlite' ? "COMMIT;\n" : "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);

        $this->components->info(sprintf(
            'Ekspor %d tabel%s berhasil.',
            count($tables),
            $withData ? ' beserta data' : ' (tanpa data)'
        ));

        $this->components->twoColumnDetail('Berkas', $path);
        $this->components->twoColumnDetail('Ukuran', number_format(filesize($path) / 1024, 1).' KB');
        $this->line('Impor ke SQLite: sqlite3 database/database.sqlite < '.basename($path));

        return self::SUCCESS;
    }

    /**
     * Daftar nama tabel pada koneksi aktif.
     *
     * @return list<string>
     */
    private function tables(Connection $connection, string $driver): array
    {
        if ($driver === 'sqlite') {
            $rows = $connection->select(
                "select name from sqlite_master where type = 'table' and name not like 'sqlite_%' order by name"
            );

            return array_map(fn ($row) => $row->name, $rows);
        }

        return array_map(
            fn ($row) => array_values((array) $row)[0],
            $connection->select('SHOW TABLES')
        );
    }

    /**
     * Tulis DROP TABLE + CREATE TABLE + INSERT untuk satu tabel.
     *
     * @param  resource  $handle
     */
    private function dumpTable($handle, Connection $connection, string $driver, string $table, bool $withData): void
    {
        $buffer = sprintf(
            "-- ------------------------------------------------------------------\n-- Tabel: %s\n-- ------------------------------------------------------------------\nDROP TABLE IF EXISTS %s;\n",
            $table,
            $this->quoteIdentifier($table, $driver)
        );

        $buffer .= rtrim($this->createStatement($connection, $driver, $table), "; \n\r").";\n";

        if (! $withData) {
            fwrite($handle, $buffer."\n");

            return;
        }

        $columns = array_map(
            fn ($column) => $column['name'],
            $connection->getSchemaBuilder()->getColumns($table)
        );

        $pdo = $connection->getPdo();
        $quotedTable = $this->quoteIdentifier($table, $driver);
        $columnList = implode(', ', array_map(
            fn ($column) => $this->quoteIdentifier($column, $driver),
            $columns
        ));

        $rows = 0;

        foreach ($connection->cursor("SELECT * FROM $quotedTable") as $row) {
            $row = (array) $row;

            $values = array_map(
                fn ($column) => $this->sqlValue($pdo, $row[$column] ?? null),
                $columns
            );

            $buffer .= "INSERT INTO $quotedTable ($columnList) VALUES (".implode(', ', $values).");\n";
            $rows++;

            if (strlen($buffer) > 262144) {
                fwrite($handle, $buffer);
                $buffer = '';
            }
        }

        fwrite($handle, $buffer."-- $rows baris\n\n");
    }

    /**
     * Pernyataan CREATE TABLE sesuai driver.
     */
    private function createStatement(Connection $connection, string $driver, string $table): string
    {
        if ($driver === 'sqlite') {
            $row = $connection->selectOne(
                "select sql from sqlite_master where type = 'table' and name = ?",
                [$table]
            );

            return $row->sql;
        }

        $row = (array) $connection->selectOne(
            'SHOW CREATE TABLE '.$this->quoteIdentifier($table, $driver)
        );

        // Buang AUTO_INCREMENT agar id hasil insert tidak bentrok saat impor ulang.
        return preg_replace('/ AUTO_INCREMENT=\d+/', '', array_values($row)[1]);
    }

    /**
     * Kutip nama tabel/kolom sesuai driver.
     */
    private function quoteIdentifier(string $name, string $driver): string
    {
        return $driver === 'sqlite' ? '"'.$name.'"' : '`'.$name.'`';
    }

    /**
     * Ubah nilai PHP menjadi literal SQL.
     */
    private function sqlValue(PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return $pdo->quote((string) $value);
    }

    /**
     * Komentar pembuka berkas hasil ekspor.
     */
    private function header(Connection $connection, string $driver): string
    {
        return implode("\n", [
            '-- ==================================================================',
            '-- Ekspor database : '.$connection->getDatabaseName(),
            '-- Driver          : '.$driver,
            '-- Proyek          : '.config('site.name'),
            '-- Dibuat          : '.now()->toDateTimeString(),
            '-- Laravel         : '.app()->version().' | PHP '.PHP_VERSION,
            '--',
            '-- Impor (SQLite)  : sqlite3 database/database.sqlite < berkas.sql',
            '-- Impor (MySQL)   : mysql -u root -p nama_database < berkas.sql',
            '-- ==================================================================',
            '',
            '',
        ]);
    }
}
