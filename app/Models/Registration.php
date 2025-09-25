<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'registrations';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'registration_id';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true; // Changed to true

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'participant_id',
        'program_id',
        'registration_date',
        'status',
        'registration_number',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'registration_date' => 'datetime',
    ];

    /**
     * Get the participant that owns the registration.
     */
    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'participant_id', 'participant_id');
    }

    /**
     * Get the program that owns the registration.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id', 'program_id');
    }

    /**
     * Get the current progress step based on the status.
     *
     * @return array
     */
    public function getCurrentProgressStep(): array
    {
        $steps = [
            1 => 'Pendaftaran Selesai',
            2 => 'Menunggu Verifikasi Admin',
            3 => 'Proses Seleksi',
            4 => 'Lulus Seleksi & Pelatihan',
        ];

        $currentStep = 1;
        $statusText = 'Pendaftaran Selesai'; // Default for a new, completed registration form

        switch ($this->status) {
            case 'menunggu':
                $currentStep = 2;
                $statusText = 'Menunggu Verifikasi Admin';
                break;
            case 'disetujui':
                $currentStep = 3;
                $statusText = 'Proses Seleksi';
                break;
            case 'diterima':
                $currentStep = 4;
                $statusText = 'Lulus Seleksi & Pelatihan';
                break;
            case 'ditolak':
                $currentStep = 0; // Not part of the progressive steps
                $statusText = 'Pendaftaran Ditolak';
                break;
            case 'gagal':
                $currentStep = 0; // Not part of the progressive steps
                $statusText = 'Gagal Seleksi';
                break;
            case 'tidak diketahui':
                $currentStep = 0; // Not part of the progressive steps
                $statusText = 'Status Tidak Diketahui';
                break;
            default:
                $currentStep = 1;
                $statusText = 'Pendaftaran Selesai';
                break;
        }

        return [
            'current_step' => $currentStep,
            'status_text' => $statusText,
            'steps' => $steps,
        ];
    }
}
