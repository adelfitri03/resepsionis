<?php

namespace App\Http\Controllers;

use App\Services\GoogleSheetService;
use Illuminate\Http\Request;

class ReceptionistController extends Controller
{
    protected GoogleSheetService $sheets;

    public function __construct(GoogleSheetService $sheets)
    {
        $this->sheets = $sheets;
    }

    public function login()
    {
        return view('receptionist.login', [
            'shift' => $this->getCurrentShift(),
        ]);
    }

    /**
     * Tentukan shift saat ini berdasarkan jam real-time.
     * Pagi  : 07:00 - 14:59
     * Sore  : 15:00 - 22:59
     * Malam : 23:00 - 06:59
     */
    protected function getCurrentShift(): string
    {
        $jam = now()->format('H:i');

        return match (true) {
            $jam >= '07:00' && $jam < '15:00' => 'Pagi',
            $jam >= '15:00' && $jam < '23:00' => 'Sore',
            default => 'Malam',
        };
    }

    public function loginAttempt(Request $request)
    {
        $credentials = $request->validate([
            'employee_id' => 'required|string',
            'password'    => 'required|string',
        ]);

        $staff = $this->sheets->findStaff($credentials['employee_id'], $credentials['password']);

        if (!$staff) {
            return back()->withErrors(['employee_id' => 'ID karyawan atau kata sandi salah.']);
        }

        session(['staff' => $staff]);

        return redirect()->route('dashboard');
    }

    public function loginPin()
{
    return view('receptionist.login-pin', [
        'shift' => $this->getCurrentShift(),
    ]);
}

public function loginPinAttempt(Request $request)
{
    $credentials = $request->validate([
        'pin' => 'required|string',
    ]);

    $staff = $this->sheets->findStaffByPin($credentials['pin']);

    if (!$staff) {
        return back()->withErrors(['pin' => 'PIN shift tidak valid.']);
    }

    session(['staff' => $staff]);

    return redirect()->route('dashboard');
}

    public function logout(Request $request)
    {
        $request->session()->forget('staff');
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $staff = session('staff');
        $staffName     = $staff['name'];
        $staffInitials = $staff['initials'];

        $stats = [
            'checkins_today'  => 12,
            'checkouts_today' => 8,
        ];

$allRoomsData = $this->sheets->getRooms();
$totalRooms = count($allRoomsData);

if ($totalRooms > 0) {
    $occupiedCount = count(array_filter($allRoomsData, fn ($r) => ($r['status'] ?? '') === 'occupied'));
    $cleaningCount = count(array_filter($allRoomsData, fn ($r) => ($r['status'] ?? '') === 'cleaning'));
    $availableCount = count(array_filter($allRoomsData, fn ($r) => ($r['status'] ?? '') === 'available'));

    $roomOverview = [
        'occupied_pct'  => round(($occupiedCount / $totalRooms) * 100),
        'cleaning_pct'  => round(($cleaningCount / $totalRooms) * 100),
        'available_pct' => round(($availableCount / $totalRooms) * 100),
    ];
} else {
    $roomOverview = ['occupied_pct' => 0, 'cleaning_pct' => 0, 'available_pct' => 0];
}
        $recentActivities = $this->sheets->getRecentActivities(5);

        $allGuests = $this->sheets->getGuests();
        $pendingReservations = array_slice(
            array_values(array_filter($allGuests, fn ($g) => ($g['status'] ?? '') === 'confirmed')),
            0, 3
        );

        return view('receptionist.dashboard', compact(
            'staffName', 'staffInitials', 'stats', 'roomOverview', 'recentActivities', 'pendingReservations'
        ));
    }

    public function checkin(Request $request)
    {
        $all = $this->sheets->searchGuests($request->query('q'));
        $reservations = array_values(array_filter($all, fn ($g) => ($g['status'] ?? '') === 'confirmed'));

        $allRooms = $this->sheets->getRooms();
        $availableRooms = array_values(array_filter($allRooms, fn ($r) => ($r['status'] ?? '') === 'available'));

        $availableRooms = array_map(fn ($r) => [
            'number' => $r['room_number'],
            'type'   => $r['type'],
        ], $availableRooms);

        return view('receptionist.checkin', compact('reservations', 'availableRooms'));
    }

    public function checkinStore(Request $request)
    {
        $request->validate([
            'booking_code' => 'required|string',
            'room_number'  => 'required|string',
        ]);

        $this->sheets->updateGuestField($request->booking_code, 'room', $request->room_number);
        $this->sheets->markGuestStatus($request->booking_code, 'checked_in');
        $this->sheets->setRoomStatus($request->room_number, 'occupied');

        return redirect()->route('checkin')->with('success', 'Check-in berhasil diproses.');
    }

    public function checkinCreate(Request $request)
    {
        $data = $request->validate([
            'guest_name'  => 'required|string',
            'arrival'     => 'required|string',
            'departure'   => 'required|string',
            'guest_count' => 'required|integer|min:1',
            'nights'      => 'required|integer|min:1',
        ]);

        $data['booking_code'] = 'BKG-' . strtoupper(substr(uniqid(), -6));
        $data['status'] = 'confirmed';
        $data['room'] = '';

        $this->sheets->appendGuest($data);

        return redirect()->route('checkin')->with('success', 'Reservasi baru berhasil ditambahkan.');
    }

    public function checkout(Request $request)
    {
        $all = $this->sheets->getGuests();
        $checkedIn = array_values(array_filter($all, fn ($g) => ($g['status'] ?? '') === 'checked_in'));

        $keyword = $request->query('q');
        if ($keyword) {
            $checkedIn = array_values(array_filter($checkedIn, function ($g) use ($keyword) {
                return str_contains(strtolower($g['guest_name'] ?? ''), strtolower($keyword))
                    || str_contains(strtolower($g['room'] ?? ''), strtolower($keyword));
            }));
        }

        // Petakan nomor kamar -> data kamar (tipe & tarif), supaya bisa dicocokkan per tamu
        $roomsByNumber = collect($this->sheets->getRooms())->keyBy('room_number');

        $extraGuestFee = 150000; // biaya tambahan per tamu ekstra per malam
        $standardCapacity = 2;   // kapasitas standar sebelum kena biaya tambahan

        $checkedIn = array_map(function ($guest) use ($roomsByNumber, $extraGuestFee, $standardCapacity) {
            $room = $roomsByNumber->get($guest['room'] ?? '');

            $nights = (int) ($guest['nights'] ?: 1);
            $guestCount = (int) ($guest['guest_count'] ?: 1);
            $rate = (int) ($room['rate'] ?? 1240000); // fallback kalau kamar tidak ketemu di sheet
            $roomType = $room['type'] ?? '-';

            $baseTotal = $rate * $nights;
            $extraGuests = max(0, $guestCount - $standardCapacity);
            $extraTotal = $extraGuests * $extraGuestFee * $nights;

            $guest['room_type'] = $roomType;
            $guest['rate'] = $rate;
            $guest['extra_guests'] = $extraGuests;
            $guest['extra_fee_per_night'] = $extraGuestFee;
            $guest['bill_base'] = $baseTotal;
            $guest['bill_extra'] = $extraTotal;
            $guest['bill_total'] = $baseTotal + $extraTotal;

            return $guest;
        }, $checkedIn);

        return view('receptionist.checkout', compact('checkedIn'));
    }

    public function checkoutStore(Request $request)
    {
        $request->validate([
            'booking_code' => 'required|string',
            'room_number'  => 'nullable|string',
        ]);

        $this->sheets->markGuestStatus($request->booking_code, 'checked_out');

        if ($request->room_number) {
            $this->sheets->setRoomStatus($request->room_number, 'cleaning');
        }

        return redirect()->route('checkout')->with('success', 'Check-out berhasil diproses.');
    }

    public function rooms(Request $request)
    {
        $allRooms = $this->sheets->getRooms();

        $status = $request->query('status', 'semua');
        $map = ['terisi' => 'occupied', 'kosong' => 'available', 'kotor' => 'cleaning'];

        $rooms = $status !== 'semua' && isset($map[$status])
            ? array_values(array_filter($allRooms, fn ($r) => $r['status'] === $map[$status]))
            : $allRooms;

        return view('receptionist.rooms', compact('rooms', 'status'));
    }

    public function roomsData()
    {
        return response()->json($this->sheets->getRooms());
    }

    public function roomMarkClean(string $number)
    {
        $this->sheets->setRoomStatus($number, 'available');
        return redirect()->route('rooms')->with('success', "Kamar {$number} ditandai bersih & tersedia.");
    }

    public function activities()
    {
        $activities = $this->sheets->getRecentActivities(50);
        return view('receptionist.activities', compact('activities'));
    }
}