<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('teacher_profiles')) {
            return;
        }

        $columns = [];
        foreach (['nrc_file', 'degree_file'] as $column) {
            if (Schema::hasColumn('teacher_profiles', $column) && Schema::getColumnType('teacher_profiles', $column) !== 'json') {
                $columns[$column] = $column.'_json';
            }
        }

        if ($columns === []) {
            return;
        }

        Schema::table('teacher_profiles', function (Blueprint $table) use ($columns): void {
            foreach ($columns as $temporaryColumn) {
                if (! Schema::hasColumn('teacher_profiles', $temporaryColumn)) {
                    $table->json($temporaryColumn)->nullable();
                }
            }
        });

        $selectedColumns = array_merge(['id'], array_keys($columns));
        DB::table('teacher_profiles')
            ->select($selectedColumns)
            ->orderBy('id')
            ->chunkById(500, function ($profiles) use ($columns): void {
                foreach ($profiles as $profile) {
                    $values = [];
                    foreach ($columns as $column => $temporaryColumn) {
                        $path = $profile->{$column};
                        $values[$temporaryColumn] = $path === null || $path === ''
                            ? null
                            : json_encode([$path], JSON_THROW_ON_ERROR);
                    }

                    DB::table('teacher_profiles')->where('id', $profile->id)->update($values);
                }
            });

        Schema::table('teacher_profiles', function (Blueprint $table) use ($columns): void {
            $table->dropColumn(array_keys($columns));
        });

        foreach ($columns as $column => $temporaryColumn) {
            Schema::table('teacher_profiles', function (Blueprint $table) use ($column, $temporaryColumn): void {
                $table->renameColumn($temporaryColumn, $column);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('teacher_profiles')) {
            return;
        }

        $columns = [];
        foreach (['nrc_file', 'degree_file'] as $column) {
            if (Schema::hasColumn('teacher_profiles', $column) && Schema::getColumnType('teacher_profiles', $column) === 'json') {
                $columns[$column] = $column.'_string';
            }
        }

        if ($columns === []) {
            return;
        }

        DB::table('teacher_profiles')
            ->select(array_merge(['id'], array_keys($columns)))
            ->orderBy('id')
            ->chunkById(500, function ($profiles) use ($columns): void {
                foreach ($profiles as $profile) {
                    foreach (array_keys($columns) as $column) {
                        if (count($this->decodePaths($profile->{$column}, $column)) > 1) {
                            throw new RuntimeException("Cannot revert {$column} to a single-file column while multiple files are stored.");
                        }
                    }
                }
            });

        Schema::table('teacher_profiles', function (Blueprint $table) use ($columns): void {
            foreach ($columns as $temporaryColumn) {
                if (! Schema::hasColumn('teacher_profiles', $temporaryColumn)) {
                    $table->string($temporaryColumn)->nullable();
                }
            }
        });

        DB::table('teacher_profiles')
            ->select(array_merge(['id'], array_keys($columns)))
            ->orderBy('id')
            ->chunkById(500, function ($profiles) use ($columns): void {
                foreach ($profiles as $profile) {
                    $values = [];
                    foreach ($columns as $column => $temporaryColumn) {
                        $paths = $this->decodePaths($profile->{$column}, $column);
                        $values[$temporaryColumn] = $paths[0] ?? null;
                    }

                    DB::table('teacher_profiles')->where('id', $profile->id)->update($values);
                }
            });

        Schema::table('teacher_profiles', function (Blueprint $table) use ($columns): void {
            $table->dropColumn(array_keys($columns));
        });

        foreach ($columns as $column => $temporaryColumn) {
            Schema::table('teacher_profiles', function (Blueprint $table) use ($column, $temporaryColumn): void {
                $table->renameColumn($temporaryColumn, $column);
            });
        }
    }

    private function decodePaths(?string $value, string $column): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        $paths = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        if (! is_array($paths)) {
            throw new RuntimeException("Unexpected JSON value in teacher_profiles.{$column}.");
        }

        return $paths;
    }
};
