<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->deduplicateEmployees();
        $this->deduplicatePositions();

        // Departments UUID + ensure unique name is already handled elsewhere
        if (Schema::hasTable('departments')) {
            Schema::table('departments', function (Blueprint $table) {
                if (! Schema::hasColumn('departments', 'uuid')) {
                    $table->uuid('uuid')->default(DB::raw('(UUID())'))->unique()->after('id');
                }
            });
        }

        // Employees UUID and unique full name
        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table) {
                if (! Schema::hasColumn('employees', 'uuid')) {
                    $table->uuid('uuid')->default(DB::raw('(UUID())'))->unique()->after('id');
                }

                if (! $this->indexExists('employees', 'employees_full_name_unique')) {
                    $table->unique(['first_name', 'last_name'], 'employees_full_name_unique');
                }
            });
        }

        // Positions UUID and unique per department
        if (Schema::hasTable('positions')) {
            Schema::table('positions', function (Blueprint $table) {
                if (! Schema::hasColumn('positions', 'uuid')) {
                    $table->uuid('uuid')->default(DB::raw('(UUID())'))->unique()->after('id');
                }

                if (! $this->indexExists('positions', 'positions_name_department_unique')) {
                    $table->unique(['name', 'department_id'], 'positions_name_department_unique');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('departments')) {
            Schema::table('departments', function (Blueprint $table) {
                if (Schema::hasColumn('departments', 'uuid')) {
                    $table->dropColumn('uuid');
                }
            });
        }

        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table) {
                if (Schema::hasColumn('employees', 'uuid')) {
                    $table->dropColumn('uuid');
                }

                if ($this->indexExists('employees', 'employees_full_name_unique')) {
                    $table->dropUnique('employees_full_name_unique');
                }
            });
        }

        if (Schema::hasTable('positions')) {
            Schema::table('positions', function (Blueprint $table) {
                if (Schema::hasColumn('positions', 'uuid')) {
                    $table->dropColumn('uuid');
                }

                if ($this->indexExists('positions', 'positions_name_department_unique')) {
                    $table->dropUnique('positions_name_department_unique');
                }
            });
        }
    }

    private function indexExists(string $table, string $index): bool
    {
        $result = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$index]);

        return ! empty($result);
    }

    private function deduplicateEmployees(): void
    {
        if (! Schema::hasTable('employees')) {
            return;
        }

        $duplicates = DB::table('employees')
            ->select('first_name', 'last_name', DB::raw('MIN(id) as keeper_id'))
            ->groupBy('first_name', 'last_name')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            DB::table('employees')
                ->where('first_name', $duplicate->first_name)
                ->where('last_name', $duplicate->last_name)
                ->where('id', '!=', $duplicate->keeper_id)
                ->delete();
        }
    }

    private function deduplicatePositions(): void
    {
        if (! Schema::hasTable('positions')) {
            return;
        }

        $duplicates = DB::table('positions')
            ->select('name', 'department_id', DB::raw('MIN(id) as keeper_id'))
            ->groupBy('name', 'department_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            DB::table('positions')
                ->where('name', $duplicate->name)
                ->where('department_id', $duplicate->department_id)
                ->where('id', '!=', $duplicate->keeper_id)
                ->delete();
        }
    }
};
