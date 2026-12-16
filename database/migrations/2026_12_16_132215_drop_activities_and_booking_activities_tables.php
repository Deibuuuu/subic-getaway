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
        if (Schema::hasTable('bookings') && ! Schema::hasColumn('bookings', 'preferred_activities')) {
            Schema::table('bookings', function (Blueprint $table): void {
                $table->json('preferred_activities')->nullable()->after('children_count');
            });
        }

        if (Schema::hasTable('bookings') && Schema::hasTable('booking_activities') && Schema::hasTable('activities')) {
            $rows = DB::table('booking_activities')
                ->join('activities', 'activities.id', '=', 'booking_activities.activity_id')
                ->select(['booking_activities.booking_id', 'activities.name'])
                ->orderBy('booking_activities.booking_id')
                ->get()
                ->groupBy('booking_id');

            foreach ($rows as $bookingId => $items) {
                DB::table('bookings')
                    ->where('id', $bookingId)
                    ->update([
                        'preferred_activities' => json_encode($items->pluck('name')->values()->all()),
                    ]);
            }
        }

        Schema::dropIfExists('booking_activities');
        Schema::dropIfExists('activities');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('activities')) {
            Schema::create('activities', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 100)->unique();
                $table->string('category', 80)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('booking_activities') && Schema::hasTable('bookings')) {
            Schema::create('booking_activities', function (Blueprint $table): void {
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->foreignId('activity_id')->constrained('activities');
                $table->primary(['booking_id', 'activity_id']);
            });
        }

        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'preferred_activities')) {
            $bookings = DB::table('bookings')
                ->whereNotNull('preferred_activities')
                ->select(['id', 'preferred_activities'])
                ->get();

            $now = now();
            foreach ($bookings as $booking) {
                $names = json_decode((string) $booking->preferred_activities, true);
                if (! is_array($names)) {
                    continue;
                }

                foreach ($names as $name) {
                    if (! is_string($name) || $name === '') {
                        continue;
                    }

                    $activityId = DB::table('activities')->where('name', $name)->value('id');
                    if (! $activityId) {
                        $activityId = DB::table('activities')->insertGetId([
                            'name' => $name,
                            'category' => null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    DB::table('booking_activities')->insertOrIgnore([
                        'booking_id' => $booking->id,
                        'activity_id' => $activityId,
                    ]);
                }
            }

            Schema::table('bookings', function (Blueprint $table): void {
                $table->dropColumn('preferred_activities');
            });
        }
    }
};
