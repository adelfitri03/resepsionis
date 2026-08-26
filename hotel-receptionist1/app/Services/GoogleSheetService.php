<?php

namespace App\Services;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;

class GoogleSheetService
{
    protected Sheets $service;
    protected string $spreadsheetId;

    protected array $guestColumns = [
        'booking_code' => 'A', 'guest_name' => 'B', 'room' => 'C', 'arrival' => 'D',
        'departure'    => 'E', 'guest_count' => 'F', 'status' => 'G', 'nights' => 'H',
        'updated_at'   => 'I',
    ];
    protected array $roomColumns = [
    'room_number' => 'A', 'type' => 'B', 'status' => 'C', 'updated_at' => 'D',
];

public function __construct()
{
    $client = new Client();

    $jsonBase64 = env('GOOGLE_SERVICE_ACCOUNT_JSON_BASE64');

    if ($jsonBase64) {
        // Dipakai di Vercel — credential disimpan sebagai env var, bukan file
        $decoded = base64_decode($jsonBase64);
        $client->setAuthConfig(json_decode($decoded, true));
    } else {
        // Dipakai di lokal (XAMPP) — tetap baca dari file seperti biasa
        $client->setAuthConfig(config('google.service.file'));
    }

    $client->addScope(Sheets::SPREADSHEETS);

    $this->service = new Sheets($client);
    $this->spreadsheetId = env('GOOGLE_SHEETS_SPREADSHEET_ID');
}
    protected function getSheetRows(string $sheetName): array
    {
        $response = $this->service->spreadsheets_values->get($this->spreadsheetId, $sheetName);
        $rows = $response->getValues() ?? [];

        if (empty($rows)) {
            return [];
        }

        $header = array_map('trim', $rows[0]);
        $data = [];

        foreach (array_slice($rows, 1) as $row) {
            $row = array_pad($row, count($header), '');
            $data[] = array_combine($header, $row);
        }

        return $data;
    }

    public function getStaff(): array
    {
        return $this->getSheetRows('Karyawan');
    }

    public function findStaff(string $employeeId, string $password): ?array
    {
        foreach ($this->getStaff() as $staff) {
            if (($staff['employee_id'] ?? null) === $employeeId
                && ($staff['password'] ?? null) === $password) {
                return $staff;
            }
        }
        return null;
    }

    /**
 * Cari staff berdasarkan PIN shift.
 * Butuh kolom "pin" di sheet "Karyawan".
 */
public function findStaffByPin(string $pin): ?array
{
    foreach ($this->getStaff() as $staff) {
        if (($staff['pin'] ?? null) !== '' && ($staff['pin'] ?? null) === $pin) {
            return $staff;
        }
    }
    return null;
}

    public function getGuests(): array
    {
        return $this->getSheetRows('Tamu');
    }

    public function searchGuests(?string $keyword = null): array
    {
        $guests = $this->getGuests();

        if (!$keyword) {
            return $guests;
        }

        return array_values(array_filter($guests, function ($g) use ($keyword) {
            return str_contains(strtolower($g['guest_name'] ?? ''), strtolower($keyword))
                || str_contains(strtolower($g['booking_code'] ?? ''), strtolower($keyword))
                || str_contains(strtolower($g['room'] ?? ''), strtolower($keyword));
        }));
    }

    public function appendGuest(array $data): void
    {
        $values = [[
            $data['booking_code'],
            $data['guest_name'],
            $data['room'] ?? '',
            $data['arrival'],
            $data['departure'],
            $data['guest_count'],
            $data['status'] ?? 'confirmed',
            $data['nights'],
            now()->toDateTimeString(),
        ]];

        $body = new ValueRange(['values' => $values]);

        $this->service->spreadsheets_values->append(
            $this->spreadsheetId,
            'Tamu!A:I',
            $body,
            ['valueInputOption' => 'USER_ENTERED']
        );
    }

    public function updateGuestField(string $bookingCode, string $columnKey, string $value): bool
    {
        $guests = $this->getGuests();
        $rowNumber = null;

        foreach ($guests as $i => $g) {
            if (($g['booking_code'] ?? null) === $bookingCode) {
                $rowNumber = $i + 2;
                break;
            }
        }

        if (!$rowNumber || !isset($this->guestColumns[$columnKey])) {
            return false;
        }

        $column = $this->guestColumns[$columnKey];
        $body = new ValueRange(['values' => [[$value]]]);

        $this->service->spreadsheets_values->update(
            $this->spreadsheetId,
            "Tamu!{$column}{$rowNumber}",
            $body,
            ['valueInputOption' => 'USER_ENTERED']
        );

        return true;
    }

    /**
     * Tandai status tamu + catat waktu perubahan sekaligus (dipakai check-in/check-out).
     */
    public function markGuestStatus(string $bookingCode, string $status): void
    {
        $this->updateGuestField($bookingCode, 'status', $status);
        $this->updateGuestField($bookingCode, 'updated_at', now()->toDateTimeString());
    }

    /**
     * Ambil aktivitas terbaru: tamu yang statusnya checked_in / checked_out,
     * diurutkan dari yang paling baru diproses (kolom updated_at).
     */
    public function getRecentActivities(int $limit = 5): array
    {
        $guests = $this->getGuests();

        $relevant = array_filter($guests, function ($g) {
            return in_array($g['status'] ?? '', ['checked_in', 'checked_out'])
                && !empty($g['updated_at']);
        });

        usort($relevant, function ($a, $b) {
            return strtotime($b['updated_at']) <=> strtotime($a['updated_at']);
        });

        $relevant = array_slice(array_values($relevant), 0, $limit);

        return array_map(function ($g) {
            $isCheckedIn = $g['status'] === 'checked_in';
            return [
                'type'        => $isCheckedIn ? 'in' : 'out',
                'guest'       => $g['guest_name'],
                'room'        => $g['room'] ?: '-',
                'description' => $isCheckedIn ? 'Check-in selesai' : 'Check-out & pembayaran',
                'time'        => date('H:i', strtotime($g['updated_at'])),
            ];
        }, $relevant);
    }
    public function getRooms(): array
{
    return $this->getSheetRows('Kamar');
}

public function setRoomStatus(string $roomNumber, string $status): bool
{
    if (empty($roomNumber)) {
        return false;
    }

    $rooms = $this->getRooms();
    $rowNumber = null;

    foreach ($rooms as $i => $r) {
        if (($r['room_number'] ?? null) === $roomNumber) {
            $rowNumber = $i + 2;
            break;
        }
    }

    if (!$rowNumber) {
        return false;
    }

    $statusCol = $this->roomColumns['status'];
    $timeCol   = $this->roomColumns['updated_at'];

    $this->service->spreadsheets_values->update(
        $this->spreadsheetId,
        "Kamar!{$statusCol}{$rowNumber}",
        new ValueRange(['values' => [[$status]]]),
        ['valueInputOption' => 'USER_ENTERED']
    );

    $this->service->spreadsheets_values->update(
        $this->spreadsheetId,
        "Kamar!{$timeCol}{$rowNumber}",
        new ValueRange(['values' => [[now()->toDateTimeString()]]]),
        ['valueInputOption' => 'USER_ENTERED']
    );

    return true;
}
}