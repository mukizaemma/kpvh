<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;
    protected $table='reservations';

    public static function ensureStorage(): void
    {
        static $ready = false;
        if ($ready || !Schema::hasTable('reservations')) {
            return;
        }

        $existing = Schema::getColumnListing('reservations');
        $definitions = [
            'channel' => fn (Blueprint $table) => $table->string('channel')->nullable(),
            'arrival_date' => fn (Blueprint $table) => $table->date('arrival_date')->nullable(),
            'date_in' => fn (Blueprint $table) => $table->date('date_in')->nullable(),
            'date_out' => fn (Blueprint $table) => $table->date('date_out')->nullable(),
            'guests' => fn (Blueprint $table) => $table->integer('guests')->nullable(),
            'nights' => fn (Blueprint $table) => $table->integer('nights')->nullable(),
            'message' => fn (Blueprint $table) => $table->longText('message')->nullable(),
            'facility_id' => fn (Blueprint $table) => $table->unsignedBigInteger('facility_id')->nullable(),
            'reference' => fn (Blueprint $table) => $table->string('reference', 20)->nullable()->unique(),
            'token' => fn (Blueprint $table) => $table->string('token', 64)->nullable()->unique(),
            'whatsapp_opened_at' => fn (Blueprint $table) => $table->timestamp('whatsapp_opened_at')->nullable(),
        ];

        foreach ($definitions as $column => $define) {
            if (in_array($column, $existing, true)) {
                continue;
            }

            try {
                Schema::table('reservations', function (Blueprint $table) use ($define) {
                    $define($table);
                });
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        try {
            $status = DB::selectOne("SHOW COLUMNS FROM reservations WHERE Field = 'status'");
            if ($status && stripos((string) $status->Type, 'enum') !== false) {
                DB::statement("ALTER TABLE reservations MODIFY status VARCHAR(50) NULL DEFAULT 'Pending'");
            }
        } catch (\Throwable $exception) {
            report($exception);
        }

        $ready = true;
    }

    public static function storeBooking(array $attributes): self
    {
        self::ensureStorage();

        $columns = array_flip(Schema::getColumnListing('reservations'));
        $data = array_intersect_key($attributes, $columns);

        if (isset($columns['status'])) {
            $data['status'] = $attributes['status'] ?? 'Pending';
        }

        try {
            return static::create($data);
        } catch (QueryException $exception) {
            if (($data['status'] ?? null) !== 'pending') {
                $data['status'] = 'pending';

                return static::create($data);
            }

            throw $exception;
        }
    }

    protected $fillable = [
        'names',
        'phone',
        'email',
        'channel',
        'arrival_date',
        'date_in',
        'date_out',
        'nights',
        'guests',
        'message',
        'status',
        'facility_id',
        'room_id',
    ];

    protected $hidden = ['token'];

    protected static function booted(): void
    {
        static::creating(function (self $booking) {
            $booking->reference ??= self::newReference();
            $booking->token ??= Str::random(40);
        });
    }

    /** Short code guests can read out, without look-alike characters. */
    private static function newReference(): string
    {
        $letters = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

        do {
            $code = 'KPV-';
            for ($i = 0; $i < 8; $i++) {
                $code .= $letters[random_int(0, strlen($letters) - 1)];
            }
        } while (static::where('reference', $code)->exists());

        return $code;
    }

    public function manageUrl(): string
    {
        return route('booking.show', $this->token);
    }

    public function emailMatches(?string $email): bool
    {
        return filled($this->email)
            && hash_equals(Str::lower(trim($this->email)), Str::lower(trim((string) $email)));
    }

    /** Guests can change or cancel up to and including the check-in day. */
    public function isEditable(): bool
    {
        return in_array(Str::lower((string) $this->status), ['pending', 'confirmed'], true)
            && (! $this->date_in || $this->date_in >= now(config('booking.timezone'))->toDateString());
    }

    public function isCancelled(): bool
    {
        return Str::lower((string) $this->status) === 'cancelled';
    }

    public function nightCount(): ?int
    {
        if (! $this->date_in || ! $this->date_out) {
            return null;
        }

        return (int) Carbon::parse($this->date_in)->diffInDays(Carbon::parse($this->date_out));
    }

    public function estimatedTotal(): ?float
    {
        $nights = $this->nightCount();

        return $nights && $this->room?->price > 0 ? $nights * $this->room->price : null;
    }

    /** @return array<string, string> What the guest booked, for pages and messages. */
    public function summary(): array
    {
        $date = fn ($value) => $value ? Carbon::parse($value)->format('D, j M Y') : null;
        $total = $this->estimatedTotal();

        return array_filter([
            'Reference' => $this->reference,
            'Name' => $this->names,
            'Phone' => $this->phone,
            'Email' => $this->email,
            'Room' => $this->room?->title,
            'Service' => $this->facility?->title,
            'Check-in' => $date($this->date_in),
            'Check-out' => $date($this->date_out),
            'Nights' => $this->nightCount(),
            'Guests' => $this->guests,
            'Estimated total' => $total ? '$'.number_format($total, 2) : null,
            'Request' => $this->message,
        ], fn ($value) => filled($value));
    }

    /** WhatsApp link to the hotel, with the booking already written out. */
    public function hotelWhatsappLink(string $event = 'created'): string
    {
        $intro = [
            'created' => 'Hello Kivu Peace View Hotel, I would like to book a stay.',
            'updated' => 'Hello Kivu Peace View Hotel, I have changed my booking. The new details are:',
            'cancelled' => 'Hello Kivu Peace View Hotel, I have cancelled this booking.',
        ][$event];

        $lines = [$intro, ''];
        foreach ($this->summary() as $label => $value) {
            $lines[] = "$label: $value";
        }
        if ($event !== 'cancelled') {
            array_push($lines, '', 'Change or cancel this booking:', $this->manageUrl());
        }

        return 'https://wa.me/'.config('booking.whatsapp').'?text='.rawurlencode(implode("\n", $lines));
    }

    public function guestWhatsappLink(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '250'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }

    public function room(){
        return $this->belongsTo(Room::class);
    }
    public function facility(){
        return $this->belongsTo(Facility::class);
    }
}
