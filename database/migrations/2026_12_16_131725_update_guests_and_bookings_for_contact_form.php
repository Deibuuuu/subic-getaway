<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Static preferred activity names presented on the contact form.
     *
     * @var array<int, string>
     */
    private array $staticActivities = [
        'Swimming',
        'Surfing',
        'Kayaking',
        'Diving',
        'Zoobic Safari',
        'Ocean Adventure',
        'Inflatable Island',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('guests')) {
            if (! Schema::hasColumn('guests', 'location')) {
                Schema::table('guests', function (Blueprint $table): void {
                    $table->string('location', 150)->nullable()->after('full_name');
                });
            }

            if (Schema::hasColumn('guests', 'city') || Schema::hasColumn('guests', 'province')) {
                $guests = DB::table('guests')->select(['id', 'city', 'province'])->get();
                foreach ($guests as $guest) {
                    $combined = collect([$guest->city ?? null, $guest->province ?? null])
                        ->filter(fn (?string $value): bool => $value !== null && trim($value) !== '')
                        ->implode(', ');

                    if ($combined !== '') {
                        DB::table('guests')
                            ->where('id', $guest->id)
                            ->update(['location' => mb_substr($combined, 0, 150)]);
                    }
                }

                Schema::table('guests', function (Blueprint $table): void {
                    $columnsToDrop = array_values(array_filter([
                        Schema::hasColumn('guests', 'city') ? 'city' : null,
                        Schema::hasColumn('guests', 'province') ? 'province' : null,
                    ]));

                    if ($columnsToDrop !== []) {
                        $table->dropColumn($columnsToDrop);
                    }
                });
            }
        }

        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'room_id')) {
            Schema::table('bookings', function (Blueprint $table): void {
                if (DB::getDriverName() === 'mysql') {
                    $table->dropForeign('fk_bookings_room');
                    $table->dropIndex('idx_bookings_room_id');
                }
                $table->dropColumn('room_id');
            });
        }

        if (Schema::hasTable('activities')) {
            $now = now();
            foreach ($this->staticActivities as $activityName) {
                $exists = DB::table('activities')->where('name', $activityName)->exists();
                if (! $exists) {
                    DB::table('activities')->insert([
                        'name' => $activityName,
                        'category' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('guests')) {
            Schema::table('guests', function (Blueprint $table): void {
                if (! Schema::hasColumn('guests', 'city')) {
                    $table->string('city', 100)->nullable()->after('full_name');
                }
                if (! Schema::hasColumn('guests', 'province')) {
                    $table->string('province', 100)->nullable()->after('city');
                }
            });

            if (Schema::hasColumn('guests', 'location')) {
                $guests = DB::table('guests')->select(['id', 'location'])->get();
                foreach ($guests as $guest) {
                    if ($guest->location !== null && $guest->location !== '') {
                        DB::table('guests')
                            ->where('id', $guest->id)
                            ->update(['city' => mb_substr($guest->location, 0, 100)]);
                    }
                }

                Schema::table('guests', function (Blueprint $table): void {
                    $table->dropColumn('location');
                });
            }
        }

        if (Schema::hasTable('bookings') && ! Schema::hasColumn('bookings', 'room_id')) {
            Schema::table('bookings', function (Blueprint $table): void {
                $table->unsignedBigInteger('room_id')->nullable()->after('guest_id');
                if (DB::getDriverName() === 'mysql') {
                    $table->index('room_id', 'idx_bookings_room_id');
                    $table->foreign('room_id', 'fk_bookings_room')
                        ->references('id')
                        ->on('rooms')
                        ->onUpdate('cascade')
                        ->onDelete('set null');
                }
            });
        }
    }
};
